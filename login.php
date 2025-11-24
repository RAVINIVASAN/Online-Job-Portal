<?php
session_start();
include("connection.php"); // $con = new mysqli(...)

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Read and trim inputs
    $username = trim($_POST['name']);
    $password = trim($_POST['password']);

    // Server-side validation
    if (strpos($username, '@') === false) {
        $error = "Username must be an email address and contain '@'.";
    } elseif (!preg_match('/[A-Z]/', $password)) {
        $error = "Password must contain at least one uppercase letter.";
    } elseif (strlen($password) < 8) {
        $error = "Password must be at least 8 characters long.";
    } elseif (!preg_match('/[\W_]/', $password)) {
        $error = "Password must contain at least one special character.";
    } elseif (!empty($username) && !empty($password)) {
        // Secure query using prepared statement
        // NOTE: Your database schema for 'userdetails' table has a 'name' column
        // which you are using to store the email. It's recommended to rename
        // this to 'email' for clarity if it's indeed storing email addresses.
        $stmt = $con->prepare("SELECT user_id, password FROM userdetails WHERE name = ?");
        if (!$stmt) {
            // Handle database preparation error
            $error = "Database error: Unable to prepare statement.";
            // For debugging: echo "Prepare failed: (" . $con->errno . ") " . $con->error;
        } else {
            $stmt->bind_param("s", $username);
            $stmt->execute();
            $stmt->store_result();

            if ($stmt->num_rows > 0) {
                $stmt->bind_result($user_id, $hashed_password);
                $stmt->fetch();

                // Verify password
                if (password_verify($password, $hashed_password)) {
                    $_SESSION['user_id'] = $user_id;
                    header("Location: home.php");
                    exit;
                } else {
                    $error = "Invalid username or password.";
                }
            } else {
                $error = "Invalid username or password.";
            }
            $stmt->close();
        }
    } else {
        $error = "Please enter both username and password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Login - Your Business App</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
    <style>
        /* Global Resets & Variables (for consistency and easy theme changes) */
        :root {
            --primary-color: #0056b3; /* A professional deep blue */
            --primary-hover: #003d80;
            --secondary-color: #6c757d; /* A subtle grey for secondary elements */
            --accent-color: #007bff; /* Blue for login action, distinct from signup green */
            --accent-hover: #0056b3;
            --text-color: #333;
            --light-text-color: #f8f9fa; /* For text on dark backgrounds */
            --error-color: #dc3545;
            --background-gradient-start: #6a11cb;
            --background-gradient-end: #2575fc;
            --form-bg-color: #ffffff;
            --border-color: #e0e0e0;
            --shadow-light: rgba(0, 0, 0, 0.08);
            --shadow-medium: rgba(0, 0, 0, 0.15);
            --border-radius-sm: 6px;
            --border-radius-md: 10px;
        }

        body {
            font-family: 'Segoe UI', 'Helvetica Neue', Arial, sans-serif;
            background: linear-gradient(135deg, var(--background-gradient-start) 0%, var(--background-gradient-end) 100%);
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            color: var(--text-color);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden; /* Prevent horizontal scroll on small screens */
        }

        /* Container for the form */
        .container {
            padding: 30px 20px; /* More vertical padding */
            width: 100%;
            max-width: 450px; /* Slightly adjusted max-width for login form */
            box-sizing: border-box; /* Include padding in element's total width and height */
        }

        /* Heading Styles */
        h2 {
            text-align: center;
            color: var(--light-text-color);
            margin-bottom: 35px; /* More space below heading */
            font-size: 2.8em; /* Slightly larger for impact */
            font-weight: 700; /* Bolder */
            letter-spacing: 0.5px;
            text-shadow: 0 4px 8px rgba(0, 0, 0, 0.3); /* Deeper shadow for heading */
        }

        /* Form Styles */
        form {
            background-color: var(--form-bg-color);
            padding: 45px 35px; /* Increased padding inside the form */
            border-radius: var(--border-radius-md);
            box-shadow: 0 15px 40px var(--shadow-medium); /* More professional shadow */
            display: flex;
            flex-direction: column;
            gap: 20px; /* Increased space between form groups */
            position: relative; /* For potential future animations/overlays */
            overflow: hidden; /* Ensures any internal elements don't spill out */
        }

        /* Form Group Styling (for labels and inputs) */
        .form-group {
            display: flex;
            flex-direction: column;
            width: 100%;
        }

        .form-group label {
            font-weight: 600; /* Bolder labels */
            margin-bottom: 8px;
            color: var(--text-color);
            font-size: 0.98em;
        }

        /* Input Field Styles */
        input[type="text"],
        input[type="password"] {
            width: 100%;
            padding: 14px 15px; /* More generous padding */
            border: 1px solid var(--border-color);
            border-radius: var(--border-radius-sm);
            box-sizing: border-box;
            font-size: 1.0em;
            color: var(--text-color);
            transition: border-color 0.3s ease, box-shadow 0.3s ease;
            outline: none;
            background-color: #fcfcfc; /* Slightly off-white input background */
        }

        input[type="text"]::placeholder,
        input[type="password"]::placeholder {
            color: #a0a0a0; /* More subtle placeholder color */
            font-style: italic;
        }

        input[type="text"]:focus,
        input[type="password"]:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.2); /* Soft focus ring */
            background-color: #ffffff;
        }

        /* Submit Button Styles */
        input[type="submit"] {
            width: 70%; /* Wider, more prominent button */
            padding: 15px 25px;
            background-color: var(--accent-color);
            color: var(--light-text-color);
            border: none;
            border-radius: var(--border-radius-sm);
            cursor: pointer;
            font-size: 1.15em;
            font-weight: 700;
            transition: background-color 0.3s ease, transform 0.2s ease, box-shadow 0.3s ease;
            margin: 25px auto 0; /* Centered with more top margin */
            display: block;
            box-shadow: 0 5px 15px var(--shadow-light);
            letter-spacing: 0.5px;
        }

        input[type="submit"]:hover {
            background-color: var(--accent-hover);
            transform: translateY(-3px); /* More pronounced lift */
            box-shadow: 0 8px 20px var(--shadow-medium);
        }

        input[type="submit"]:active {
            transform: translateY(0);
            box-shadow: 0 2px 5px var(--shadow-light);
        }

        /* Error Message Styles */
        .error { /* Renamed from .error-message to match your PHP variable and class */
            color: var(--error-color);
            background-color: rgba(220, 53, 69, 0.1); /* Light red background for error */
            border: 1px solid var(--error-color);
            text-align: center;
            margin-bottom: 20px;
            padding: 12px;
            border-radius: var(--border-radius-sm);
            font-weight: 600;
            font-size: 0.9em;
            animation: fadeIn 0.5s ease-out; /* Fade in animation */
        }

        /* "Need an account?" text */
        p {
            text-align: center;
            font-size: 0.95em;
            color: var(--light-text-color);
            margin-top: 30px; /* More space above the link */
            text-shadow: 1px 1px 2px rgba(0, 0, 0, 0.15);
        }

        p a {
            color: var(--light-text-color); /* Link stands out on dark background */
            text-decoration: underline; /* Emphasize it's a link */
            font-weight: 600;
            transition: color 0.3s ease;
        }

        p a:hover {
            color: #ffffff; /* Brighter white on hover */
            text-decoration: none; /* Remove underline on hover for a cleaner look */
        }

        /* Animation for error message */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Adjustments */
        @media (max-width: 768px) {
            h2 {
                font-size: 2.4em;
                margin-bottom: 25px;
            }
            form {
                padding: 35px 25px;
                gap: 15px;
            }
            input[type="submit"] {
                width: 80%;
                padding: 14px 20px;
                font-size: 1.1em;
            }
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px 15px;
            }
            h2 {
                font-size: 2em;
                margin-bottom: 20px;
            }
            form {
                padding: 30px 20px;
            }
            input[type="submit"] {
                width: 90%;
                font-size: 1em;
            }
            .error {
                font-size: 0.85em;
                padding: 10px;
            }
        }

        /* Helper to remove table specific styles that interfere with flexbox */
        /* NOTE: For truly modern and flexible forms, it's recommended to replace the <table> structure for form layout with <div> elements.
           These styles attempt to make the table behave more like flexbox, but native <div>s are superior for form layout. */
        table {
            display: block; /* Treat table as a block element */
            width: 100%;
            margin-top: -10px; /* Adjust to remove gap due to original table margin */
        }

        tr {
            display: contents; /* Makes cells direct children of the table, allowing flex on cells if needed */
        }

        td {
            display: block; /* Treat table cells as block elements */
            padding: 0; /* Remove default cell padding */
        }

        td:first-child {
            text-align: left; /* Ensure labels are left-aligned */
            font-weight: 600; /* Bolder labels */
            margin-bottom: 8px;
            color: var(--text-color);
            font-size: 0.98em;
        }
    </style>
</head>
<body>
<div class="container">
    <h2>Login Page</h2>
    <?php if (!empty($error)): ?>
        <p class="error"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>
    <form method="post" action="index.php">
        <!-- Using a simplified table structure, ideally for modern forms, use <div> elements instead of <table> -->
        <div class="form-group">
            <label for="username">Username:</label>
            <input type="text" id="username" name="name" placeholder="Enter Your Username (Email)" required />
        </div>
        <div class="form-group">
            <label for="password">Password:</label>
            <input type="password" id="password" name="password" placeholder="Enter Your Password" required />
        </div>
        
        <input type="submit" value="LOGIN"/>
    </form>
    <p>Need an account? <a href="signin.php">Sign up</a></p>
</div>
</body>
</html>
