<?php
session_start();
include("db.php");

if($_SESSION['role']!="employee")
{
 header("Location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Employee Dashboard</title>

<link rel="stylesheet"
href="rrr.css">

</head>

<body>

<div class="menu">

<a href="monthly_salary.php">
Monthly Salary
</a>

<a href="attendance.php">
Attendance
</a>

<a href="payroll.php">
Payroll
</a>

<a href="logout.php">
Logout
</a>

</div>

<div class="container">

<h2>Employee Dashboard</h2>

<h3>
Welcome :
<?php echo $_SESSION['name']; ?>
</h3>

<p>
View Salary Details,
Attendance,
Payroll Status
and Payslip.
</p>

</div>

</body>
</html>