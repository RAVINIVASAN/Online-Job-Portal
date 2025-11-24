<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'vendor/autoload.php';
include 'db.php'; // Ensure db.php correctly connects to your MySQL database

// Get values from form and sanitize
$full_name = trim($_POST['full_name']);
$email = trim($_POST['email']);
$mobile = trim($_POST['mobile']);
$cover_letter = trim($_POST['cover_letter']);
$job_id = isset($_POST['job_id']) ? intval($_POST['job_id']) : 0;
$company_name = "";

// Fetch company name based on job_id
if ($job_id > 0) {
    $stmt = $conn->prepare("SELECT company FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $job_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $company_name = $row['company'];
    }
    $stmt->close();
}

// File upload settings
$uploadDir = "uploads/";
$resume = $_FILES['resume']['name'];
$tmp = $_FILES['resume']['tmp_name'];
$targetPath = $uploadDir . basename($resume);

// Ensure uploads folder exists
if (!is_dir($uploadDir)) {
    mkdir($uploadDir, 0755, true);
}

// Move uploaded file
if (move_uploaded_file($tmp, $targetPath)) {
    // Save to DB
    $stmt = $conn->prepare("INSERT INTO applications (full_name, email, mobile, cover_letter, resume) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $full_name, $email, $mobile, $cover_letter, $resume);
    $stmt->execute();

    // Send email to applicant including company name using PHPMailer
    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host = 'smtp.gmail.com';
        $mail->SMTPAuth = true;
        $mail->Username = 'e0323045@sriher.edu.in'; // TODO: Replace with your Gmail address
        $mail->Password = 'uwhn hslz tfkc dtzx'; // TODO: Replace with your Gmail password or app password
        $mail->SMTPSecure = 'tls';
        $mail->Port = 587;

        //Recipients
        $mail->setFrom('your_gmail_username@gmail.com', 'Company Team');
        $mail->addAddress($email, $full_name);

        // Content
        $mail->isHTML(false);
        $mail->Subject = "Application Received for " . $company_name;
        $mail->Body    = "Dear " . $full_name . ",\n\nThank you for applying to " . $company_name . ". We have received your application.\n\nBest regards,\nCompany Team";

        $mail->send();
    } catch (Exception $e) {
        error_log("Message could not be sent. Mailer Error: {$mail->ErrorInfo}");
    }

    // Redirect to success page
    header("Location: success.php");
    exit();
} else {
    echo "Error uploading file.";
}
?>
