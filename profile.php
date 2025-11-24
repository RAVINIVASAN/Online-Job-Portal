<?php
session_start();
if (!isset($_SESSION['user_name']) || !isset($_SESSION['user_email'])) {
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>User Profile</title>
    <style>
        body {
            font-family: Arial;
            background: linear-gradient(to right, #8360c3, #2ebf91);
            display: flex;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
        }

        .profile-box {
            background: white;
            border-radius: 12px;
            padding: 30px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            text-align: center;
        }

        .profile-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #e0e0e0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 50px;
            color: #555;
            margin: 0 auto 20px;
        }

        .profile-info {
            font-size: 18px;
        }

        .logout-btn {
            margin-top: 20px;
            padding: 8px 20px;
            background-color: #3f51b5;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="profile-box">
    <div class="profile-icon">👤</div>
    <div class="profile-info">
        <p><strong>Name:</strong> <?= htmlspecialchars($_SESSION['user_name']) ?></p>
        <p><strong>Email:</strong> <?= htmlspecialchars($_SESSION['user_email']) ?></p>
    </div>
    <form method="post" action="logout.php">
        <button class="logout-btn">Logout</button>
    </form>
</div>

</body>
</html>
