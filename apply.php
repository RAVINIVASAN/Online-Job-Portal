<?php
include("connection.php");
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize and collect input
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $mobile = isset($_POST['mobile']) ? trim($_POST['mobile']) : '';
    $coverLetter = isset($_POST['coverLetter']) ? trim($_POST['coverLetter']) : '';

    // Validate required fields
    if (empty($name) || empty($email) || empty($mobile) || empty($coverLetter)) {
        die("Please fill in all required fields.");
    }

    // Validate email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Invalid email format.");
    }

    // Handle resume upload
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] == 0) {
        $resume = $_FILES['resume'];
        $allowed = ['pdf'];
        $ext = strtolower(pathinfo($resume['name'], PATHINFO_EXTENSION));
        
        if (!in_array($ext, $allowed)) {
            die("Only PDF files are allowed.");
        }
        
        if ($resume['size'] > 5 * 1024 * 1024) {
            die("File too large. Max size: 5MB.");
        }

        $uploadDir = "uploads/";
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Sanitize file name
        $safeName = preg_replace("/[^a-zA-Z0-9_\.-]/", "_", basename($resume['name']));
        $resumePath = $uploadDir . uniqid() . "_" . $safeName;

        if (!move_uploaded_file($resume['tmp_name'], $resumePath)) {
            die("Failed to move uploaded file.");
        }
    } else {
        die("Resume upload failed.");
    }

    // Prepare and bind
    $stmt = mysqli_prepare($con, "INSERT INTO applications (name, email, mobile, cover_letter, resume_path) VALUES (?, ?, ?, ?, ?)");
    if ($stmt === false) {
        die("Prepare failed: " . mysqli_error($con));
    }
    mysqli_stmt_bind_param($stmt, "sssss", $name, $email, $mobile, $coverLetter, $resumePath);

    // Execute statement
    if (mysqli_stmt_execute($stmt)) {
        echo "Application submitted successfully!";
    } else {
        echo "Error: " . mysqli_stmt_error($stmt);
    }
    mysqli_stmt_close($stmt);

    include("apply1.php");
    mysqli_close($con);
} else {
    echo "Please submit the form.";
}
?>