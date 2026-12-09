<?php
session_start();
include("db.php");

if(!isset($_SESSION['role']))
{
    header("Location:login.php");
    exit();
}

if($_SESSION['role']=="employee")
{
    $employee_id=$_SESSION['id'];
}
else
{
    $employee_id=isset($_GET['employee_id']) ? $_GET['employee_id'] : 0;
}

if(isset($_POST['save']))
{
    $employee_id=$_POST['employee_id'];
    $attendance_date=$_POST['attendance_date'];
    $status=$_POST['status'];

    mysqli_query($conn,"
    INSERT INTO attendance
    (
    employee_id,
    attendance_date,
    status
    )
    VALUES
    (
    '$employee_id',
    '$attendance_date',
    '$status'
    )
    ");
}
?>

<!DOCTYPE html>
<html>
<head>

<title>Attendance</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<div class="menu">

<?php if($_SESSION['role']=="admin"){ ?>

<a href="admin_dashboard.php">Dashboard</a>

<?php } ?>

<a href="attendance.php">Attendance</a>

<a href="logout.php">Logout</a>

</div>

<div class="container">

<h2>Attendance Management</h2>

<?php
if($_SESSION['role']=="admin")
{
?>

<form method="post">

Employee

<select name="employee_id" required>

<?php

$emp=mysqli_query($conn,
"SELECT * FROM employees
WHERE role='employee'");

while($e=mysqli_fetch_assoc($emp))
{
?>

<option value="<?php echo $e['id']; ?>">

<?php echo $e['name']; ?>

</option>

<?php
}
?>

</select>

<br><br>

Date

<input type="date"
name="attendance_date"
required>

<br><br>

Status

<select name="status">

<option>Present</option>

<option>Absent</option>

</select>

<br><br>

<button
name="save"
class="btn">

Save Attendance

</button>

</form>

<?php
}
?>

<br>

<table>

<tr>

<th>Name</th>
<th>Date</th>
<th>Status</th>

</tr>

<?php

$current_month = date("Y-m");

if($_SESSION['role']=="employee")
{

$employee_id = $_SESSION['id'];

$q=mysqli_query($conn,
"SELECT attendance.*, employees.name
FROM attendance
INNER JOIN employees
ON attendance.employee_id = employees.id
WHERE attendance.employee_id='$employee_id'
AND attendance.attendance_date LIKE '$current_month%'
ORDER BY attendance.attendance_date DESC
");
}
else
    {
        $q=mysqli_query($conn,
        "SELECT attendance.*,
        employees.name
        FROM attendance
        INNER JOIN employees
        ON attendance.employee_id=employees.id

        ORDER BY attendance_date DESC
        ");

    }

while($row=mysqli_fetch_assoc($q))
{
?>

<tr>

<td>

<?php echo $row['name']; ?>

</td>

<td>

<?php echo $row['attendance_date']; ?>

</td>

<td

<?php

if($row['status']=="Present")
{
echo "style='background:green;color:white'";
}
else
    {
         echo "style='background:#003366;color:white;'";
    }

?>

>

<?php echo $row['status']; ?>

</td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>

