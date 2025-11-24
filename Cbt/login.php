<?php
session_start();

include("connection.php");
include("function.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    $username = $_POST['name'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password)) {
        $query = "SELECT * FROM userdetails WHERE name='$username' AND password='$password'";
        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $userdata = mysqli_fetch_assoc($result);
            if ($userdata['password'] === $password) {
                $_SESSION['user_id'] = $userdata['user_id'];
                header("Location: home.php");
                die;
            }
        }
        // Show alert if login fails
        echo "<script>alert('Wrong username or password');</script>";
    } else {
        echo "<script>alert('Please enter both username and password');</script>";
    }
}
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Login Page</title>
<style>
  /* style.css */

body {
  margin: 0;
  padding: 0;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  background: linear-gradient(to right, #6a11cb,rgb(254, 254, 254));
  height: 100vh;
  display: flex;
  align-items: center;
  justify-content: center;
}

.container {
  background-color: #ffffff;
  padding: 40px 30px;
  border-radius: 15px;
  box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
  width: 400px;
  text-align: center;
}

h2 {
  margin-bottom: 30px;
  color: #333;
}

form table {
  margin: 0 auto;
}

input[type="text"],
input[type="password"] {
  width: 100%;
  padding: 12px;
  margin: 8px 0;
  box-sizing: border-box;
  border: 1px solid #ccc;
  border-radius: 8px;
  transition: 0.3s;
}

input[type="text"]:focus,
input[type="password"]:focus {
  border-color: #2575fc;
  outline: none;
}

input[type="submit"] {
  background-color: #2575fc;
  color: white;
  padding: 12px 20px;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  width: 100%;
  font-size: 16px;
  margin-top: 15px;
  transition: background-color 0.3s ease;
}

input[type="submit"]:hover {
  background-color: #1b5fd4;
}

p {
  margin-top: 20px;
  font-size: 14px;
}

a {
  color: #2575fc;
  text-decoration: none;
}

a:hover {
  text-decoration: underline;
}

</style>
</head>
<body>
<div class="container">
  <h2>Login Page</h2>
  <form method="post">
    <table border="0">
      <tr>
        <td align="right">Username:</td>
        <td></td>
        <td><input type="text" placeholder="Enter Your UserName" name="name" required/></td>
      </tr>
      <tr>
        <td align="right">PASSWORD:</td>
        <td></td>
        <td><input type="password" placeholder="Enter Your Password" name="password" required/></td>
      </tr>
      <th> 
        <td colspan="3"><input type="submit"  value="LOGIN" /></td>
        </th>
    </table>
  </form>
  <p style="text-align:center; color:#000000; font-family:Geneva, Arial, Helvetica, sans-serif; ">Need An Account? <a href="signin.php">Signup</a></p>
</div>
</body>
</html>