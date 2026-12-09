<?php
session_start();
include("db.php");

if($_SESSION['role']!="admin")
{
header("Location:login.php");
}
?>

<!DOCTYPE html>
<html>
<head>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<div class="menu">

<a href="employee_management.php">
Employee
</a>

<a href="attendance.php">
Attendance
</a>

<a href="salary_configuration.php">
Salary Config
</a>

<a href="payroll.php">
Payroll
</a>

<a href="reports.php">
Reports
</a>

<a href="logout.php">
Logout
</a>

</div>

<div class="container">

<h2>Admin Dashboard</h2>

<table>

<tr>
<th>Staff Code</th>
<th>Name</th>
</tr>

<?php

$q=mysqli_query($conn,
"SELECT * FROM employees");

while($r=mysqli_fetch_assoc($q))
{
?>

<tr>

<td>
<?php echo $r['staff_code'];?>
</td>

<td>
<?php echo $r['name'];?>
</td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>