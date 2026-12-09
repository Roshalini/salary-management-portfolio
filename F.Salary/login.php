<?php
session_start();
include("db.php");

if(isset($_POST['login']))
{

$username=$_POST['username'];

$password=$_POST['password'];

$q=mysqli_query($conn,
"SELECT * FROM employees
WHERE username='$username'
AND password='$password'");

if(mysqli_num_rows($q)>0)
{
$row=mysqli_fetch_assoc($q);

$_SESSION['id']=$row['id'];

$_SESSION['name']=$row['name'];

$_SESSION['role']=$row['role'];

if($row['role']=="admin")
{
header("Location:admin_dashboard2.php");
}
else
{
header("Location:employee_dashboard.php");
}
}
else
{
echo "Invalid Login";
}
}
?>

<!DOCTYPE html>

<html>

<head>

<title>Login</title>

<link rel="stylesheet"
href="style1.css">

</head>

<body>

<div class="login-container">

<h2>Login</h2>
<br>

<form method="post">

<div class="input-group">
Username
<input type="text" name="username" required>
</div>

<div class="input-group">
Password
<input type="password" name="password" required>
</div>

<button name="login" class="btn">
Login</button>

<div class="footer-text">
    <a href="#">Forgot Password?</a>
</div>
</form>

</div>

</body>
</html>