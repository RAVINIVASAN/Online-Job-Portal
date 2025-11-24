<?php
session_start();

require_once "db.php";

$uploadDir = 'uploads/';
$maxFileSize = 5 * 1024 * 1024;
$allowedFileType = 'application/pdf';
$allowedFileExtension = '.pdf';

$fullName = $email = $mobile = $coverLetter = "";
$errors = [];
$successMessage = "";
$companyName = "";

if (!is_dir($uploadDir)) {
    if (!mkdir($uploadDir, 0755, true)) {
        die("Failed to create uploads directory. Please check permissions.");
    }
}

// Fetch company name based on job_id from GET parameter
if (isset($_GET['job_id'])) {
    $jobId = $_GET['job_id'];
    $stmt = $conn->prepare("SELECT company FROM jobs WHERE id = ?");
    $stmt->bind_param("i", $jobId);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        $companyName = htmlspecialchars($row['company']);
    }
    $stmt->close();
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['submitApplication'])) {
    if (empty(trim($_POST["fullName"]))) {
        $errors[] = "Full Name is required.";
    } else {
        $fullName = htmlspecialchars(trim($_POST["fullName"]));
    }

    if (empty(trim($_POST["email"]))) {
        $errors[] = "Email Address is required.";
    } elseif (!filter_var(trim($_POST["email"]), FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } else {
        $email = htmlspecialchars(trim($_POST["email"]));
    }

    if (!empty(trim($_POST["mobile"]))) {
        $mobile = htmlspecialchars(trim($_POST["mobile"]));
        if (!preg_match('/^[0-9]{10,15}$/', $mobile)) {
            $errors[] = "Mobile number must be 10-15 digits and contain numbers only.";
        }
    }

    $coverLetter = htmlspecialchars(trim($_POST["coverLetter"]));

    if (isset($_FILES["resume"]) && $_FILES["resume"]["error"] == UPLOAD_ERR_OK) {
        $fileName = $_FILES["resume"]["name"];
        $fileTmpName = $_FILES["resume"]["tmp_name"];
        $fileSize = $_FILES["resume"]["size"];
        $fileType = mime_content_type($fileTmpName);
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));

        if ($fileSize > $maxFileSize) {
            $errors[] = "Resume file is too large. Maximum size is 5MB.";
        }

        if ($fileType !== $allowedFileType || $fileExtension !== ltrim($allowedFileExtension, '.')) {
            $errors[] = "Invalid file type. Only PDF files are allowed.";
        }

        if (empty($errors)) {
            $safeOriginalName = preg_replace("/[^a-zA-Z0-9\._-]/", "", basename($fileName));
            $uniqueFileName = uniqid() . '_' . time() . '_' . $safeOriginalName;
            $targetFilePath = $uploadDir . $uniqueFileName;

            if (move_uploaded_file($fileTmpName, $targetFilePath)) {
                $resumeFileName = $uniqueFileName;
            } else {
                $errors[] = "Sorry, there was an error uploading your resume.";
            }
        }
    } elseif (isset($_FILES["resume"]) && $_FILES["resume"]["error"] != UPLOAD_ERR_NO_FILE) {
        $errors[] = "Error uploading resume: " . getUploadErrorMessage($_FILES["resume"]["error"]);
    } else {
        $errors[] = "Resume is required.";
    }

    if (empty($errors)) {
        $successMessage = "Thank you, {$fullName}! Your application has been submitted successfully.";
        $fullName = $email = $mobile = $coverLetter = "";
    }
}

function getUploadErrorMessage($errorCode) {
    switch ($errorCode) {
        case UPLOAD_ERR_INI_SIZE:
            return "The uploaded file exceeds the upload_max_filesize directive in php.ini.";
        case UPLOAD_ERR_FORM_SIZE:
            return "The uploaded file exceeds the MAX_FILE_SIZE directive that was specified in the HTML form.";
        case UPLOAD_ERR_PARTIAL:
            return "The uploaded file was only partially uploaded.";
        case UPLOAD_ERR_NO_FILE:
            return "No file was uploaded.";
        case UPLOAD_ERR_NO_TMP_DIR:
            return "Missing a temporary folder for uploads.";
        case UPLOAD_ERR_CANT_WRITE:
            return "Failed to write file to disk.";
        case UPLOAD_ERR_EXTENSION:
            return "A PHP extension stopped the file upload.";
        default:
            return "An unknown error occurred during file upload.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Careers - Apply Now</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 700px;
            margin: 40px auto;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
            padding: 40px 50px;
        }

        header h1 {
            text-align: center;
            color: #1e3a5f;
            font-size: 32px;
            margin-bottom: 10px;
        }

        header p {
            text-align: center;
            font-size: 16px;
            color: #555;
            margin-bottom: 30px;
        }

        h2 {
            font-size: 22px;
            color: #333;
            margin-bottom: 20px;
        }

        input[type="text"],
        input[type="email"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 14px;
            box-sizing: border-box;
        }

        textarea {
            height: 100px;
            resize: vertical;
        }

        button {
            background-color: #1e3a5f;
            color: white;
            border: none;
            padding: 12px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background-color: #16314d;
        }

        .message {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .success-message {
            background-color: #e6ffed;
            color: #256029;
            border: 1px solid #b7eb8f;
        }

        .error-message {
            background-color: #ffe6e6;
            color: #a94442;
            border: 1px solid #ebccd1;
        }

        footer {
            text-align: center;
            font-size: 14px;
            color: #888;
            margin-top: 40px;
        }
    </style>
</head>
<body>
<div class="container">
    <header>
        <h1>Join Our Team</h1>
        <p>We're looking for talented individuals to grow with us. Fill out the form below to apply.</p>
    </header>

    <main>
        <?php if (!empty($successMessage)): ?>
            <div class="message success-message">
                <?php echo $successMessage; ?>
            </div>
        <?php endif; ?>

        <?php if (!empty($errors)): ?>
            <div class="message error-message">
                <strong>Please correct the following errors:</strong>
                <ul>
                    <?php foreach ($errors as $error): ?>
                        <li><?php echo $error; ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <h2>Job Application Form</h2>
        <?php if (!empty($companyName)): ?>
            <p><strong>Applying to Company:</strong> <?php echo $companyName; ?></p>
        <?php endif; ?>
       <form action="upload.php" method="POST" enctype="multipart/form-data">
       <input type="hidden" name="job_id" value="<?php echo isset($_GET['job_id']) ? htmlspecialchars($_GET['job_id']) : ''; ?>">

      
    <label>Full Name:</label>
    <input type="text" name="full_name" required><br><br>

    <label>Email:</label>
    <input type="email" name="email" required><br><br>

    <label>Mobile:</label>
    <input type="text" name="mobile"><br><br>

    <label>Message:</label>
    <textarea name="cover_letter"></textarea><br><br>

    <label>Resume (PDF only):</label>
    <input type="file" name="resume" accept=".pdf" required><br><br>

    <button type="submit">Submit</button>
</form>

    </main>

    <footer>
        <p>© <?php echo date("Y"); ?> Your Company Name. All rights reserved.</p>
    </footer>
</div>
</body>
</html>
