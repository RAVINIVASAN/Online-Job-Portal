<?php
session_start();

include("connection.php"); // Assuming this file exists and handles database connection
include("function.php"); // Assuming this file exists and contains random_num()

if($_SERVER['REQUEST_METHOD'] == "POST")
{
    $username = $_POST['name'];
    $usermail = $_POST['email'];
    $password = $_POST['password'];
    $conformpassword = $_POST['conformpassword'];
    
    // Password validation function
    function validatePassword($password) {
        // Check if password has at least one uppercase letter
        if (!preg_match('/[A-Z]/', $password)) {
            return "Password must contain at least one uppercase letter.";
        }
        
        // Check if password has at least one special character
        if (!preg_match('/[!@#$%^&*()_+\-=\[\]{};\':"\\|,.<>\/?]/', $password)) {
            return "Password must contain at least one special character.";
        }
        
        // Check minimum length
        if (strlen($password) < 8) {
            return "Password must be at least 8 characters long.";
        }
        
        return true; // Password is valid
    }
    
    if(!empty($username) && !empty($usermail) && !empty($password) && ($password == $conformpassword))
    {
        // Validate password
        $passwordValidation = validatePassword($password);
        
        if($passwordValidation === true) {
            $user_id = random_num(10); // Generates a random user ID
            
            // Hash the password for security
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            
            $query = "INSERT INTO userdetails (user_id, name, email, password) VALUES ('$user_id', '$username', '$usermail', '$hashed_password')";
            
            // Assuming $con is your mysqli connection from connection.php
            if (mysqli_query($con, $query)) {
                header("location:login.php");
                die;
            } else {
                $error_message = "Error: " . mysqli_error($con);
            }
        } else {
            $error_message = $passwordValidation;
        }
    }
    else
    {
        if(empty($username) || empty($usermail) || empty($password)) {
            $error_message = "Please fill in all fields.";
        } elseif($password != $conformpassword) {
            $error_message = "Passwords do not match.";
        } else {
            $error_message = "Please enter valid details.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />
<title>Sign Up - Your Business Name</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Segoe+UI:wght@400;600;700&display=swap" rel="stylesheet">
<style>
/* Global Resets & Variables (for consistency and easy theme changes) */
:root {
    --primary-color:rgb(255, 255, 255); /* A professional deep blue */
    --primary-hover:rgb(251, 253, 255);
    --secondary-color: #6c757d; /* A subtle grey for secondary elements */
    --accent-color: #28a745; /* Green for success/submit actions */
    --accent-hover: #218838;
    --text-color: #333;
    --light-text-color: #f8f9fa; /* For text on dark backgrounds */
    --error-color: #dc3545;
    --background-gradient-start:rgb(219, 53, 53);
    --background-gradient-end:rgb(255, 255, 255);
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
    max-width: 480px; /* Slightly wider form for more comfortable input */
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
input[type="email"],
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
input[type="email"]::placeholder,
input[type="password"]::placeholder {
    color: #a0a0a0; /* More subtle placeholder color */
    font-style: italic;
}

input[type="text"]:focus,
input[type="email"]:focus,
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
.error-message {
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

/* Password Requirements */
.password-requirements {
    font-size: 0.85em;
    color: var(--secondary-color);
    margin-top: -10px; /* Pull it closer to the password input */
    margin-bottom: 15px; /* Add space below it */
    padding-left: 5px;
    line-height: 1.4;
}

/* "Already Having An Account?" text */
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
    .error-message {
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
<h2><i>Sign Up</i></h2>
<form method="post">
    <?php if(isset($error_message)): ?>
        <div class="error-message"><?php echo $error_message; ?></div>
    <?php endif; ?>
    
    <!-- Using a simplified table structure, ideally for modern forms, use <div> elements instead of <table> -->
    <div class="form-group">
        <label for="name">Name :</label>
        <input type="text" id="name" placeholder="Enter Your First Name." name="name" value="<?php echo isset($username) ? htmlspecialchars($username) : ''; ?>" required/>
    </div>
    <div class="form-group">
        <label for="email">Email :</label>
        <input type="email" id="email" placeholder="Enter Your Email." name="email" value="<?php echo isset($usermail) ? htmlspecialchars($usermail) : ''; ?>" required/>
    </div>
    <div class="form-group">
        <label for="password">Password :</label>
        <input type="password" id="password" placeholder="Enter Your Password." minlength="8" maxlength="15" name="password" required/>
    </div>
    <div class="form-group">
        <label for="conformpassword">Confirm Password :</label>
        <input type="password" id="conformpassword" placeholder="Confirm Your Password." minlength="8" maxlength="15" name="conformpassword" required/>
    </div>
    
    <input type="submit" value="Sign Up" />
           
</form>
<p>Already Having An Account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
