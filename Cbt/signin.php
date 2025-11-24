<?php
session_start();

include("connection.php");
include("function.php");

if($_SERVER['REQUEST_METHOD'] == "POST")

{
$username=$_POST['name'];
$usermail=$_POST['email'];
$password=$_POST['password'];
$conformpassword=$_POST['conformpassword'];

if(!empty($username) && !empty($usermail) && !empty($password) == ($conformpassword))
{
$user_id = random_num(10);
$query=("insert into userdetails (user_id,name,email,password,conformpassword) values ('$user_id','$username','$usermail','$password','$conformpassword')");

mysqli_query($con, $query);

header("location:login.php");
die;
}
else
{
echo"please enter a valid details";
}
}

?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<title>Sign Up</title>
<style>
body{
font-family:Geneva, Arial, Helvetica, sans-serif;
background: linear-gradient(to right, #6a11cb,rgb(254, 254, 254));
}
.container{
padding-top:40px;
}
h2{
text-align:center;
}
table{
border-spacing:10px;
}
form{
background-color:#ffffff;
margin:50px auto;
padding:20px;
width:400px;
border-radius:10px;
box-shadow:0px 0px 20px #000000;
}
input{
width:100%;
padding:5px;
margin:5px 0px;
border-radius:5px;
box-shadow:0px opx 20px #888888;
}
input[type="submit"]{
width:50%;
background-color:#0099FF;
}
input[type="submit"]:hover{
background-color:#000000;
color:#FFFFFF;
margin:5px 0px;
border-radius:5px;
box-shadow:0px 0px 20px #0099FF;
}
</style>
</head>

<body>
<div class="container">
<h2><i>Sign Up</i></h2>
<form method="post">
<table border="0" align="center" >
          <tr>
            <td align="right"> Name :</td>
            <td align="left"><input type="text" placeholder="Enter Your First Name." name="name" required/></td>
          </tr>
		  <tr>
            <td align="right">Email :</td>
            <td align="left"><input type="email" placeholder="Enter Your Email." name="email" required/></td>
          </tr>
		  <tr>
            <td align="right">Password :</td>
            <td align="left"><input type="password" placeholder="Enter Your Password." min="5" maxlength="15" name="password" required/></td>
          </tr>
		  <tr>
            <td align="right">Confirm Password :</td>
            <td align="left"><input type="password" placeholder="Confirm Your Password." min="5" maxlength="15" name="conformpassword" required/></td>
          </tr>
		  <th align="center">
		  <td><input type="submit" value="Sign Up" /></td>
		  </th>
</table>		   
</form>
<p style="text-align:center; font-size:16px; font-family:Verdana, Arial, Helvetica, sans-serif;">Already Having An Account? <a href="login.php">Login here</a></p>
</div>
</body>
</html>
