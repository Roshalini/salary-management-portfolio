<?php
session_start();
include("db.php");

if($_SESSION['role']!="admin")
{
header("Location:login.php");
}

if(isset($_POST['save']))
{
$employee_id=$_POST['employee_id'];
$bonus=$_POST['bonus'];
$facilities=$_POST['facilities'];
$loan=$_POST['loan'];
$advance_amount=$_POST['advance_amount'];
$epf=$_POST['epf'];
$etf=$_POST['etf'];

$current_month=date("Y-m");

$count=mysqli_query($conn,
"SELECT COUNT(*) AS total
FROM attendance
WHERE employee_id='$employee_id'
AND status='Present'
AND attendance_date LIKE '$current_month%'
");

$c=mysqli_fetch_assoc($count);

$working_days=$c['total'];

mysqli_query($conn,

"INSERT INTO salary_config

(
employee_id,
working_days,
bonus,
facilities,
loan,
advance_amount,
epf,
etf
)

VALUES

(
'$employee_id',
'$working_days',
'$bonus',
'$facilities',
'$loan',
'$advance_amount',
'$epf',
'$etf'
)");
}
?>

<!DOCTYPE html>

<html>

<head>

<title>Salary Configuration</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<div class="menu">

<a href="admin_dashboard.php">Dashboard</a>

<a href="employee_management.php">Employee</a>

<a href="salary_configuration.php">Salary Config</a>

<a href="logout.php">Logout</a>

</div>

<div class="container">

<h2>Salary Configuration</h2>

<form method="post">

Employee

<select name="employee_id">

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

Bonus

<input type="number"
name="bonus"
required>

<br><br>

Facilities

<input type="number"
name="facilities"
required>

<br><br>

Loan

<input type="number"
name="loan"
required>

<br><br>

Advance

<input type="number"
name="advance_amount"
required>

<br><br>

EPF

<input type="number"
name="epf"
required>

<br><br>

ETF

<input type="number"
name="etf"
required>

<br><br>

<button
name="save"
class="btn">

Save

</button>

</form>

<br>

<table>

<tr>

<th>Name</th>
<th>Working Days</th>
<th>Bonus</th>
<th>Facilities</th>
<th>Loan</th>
<th>Advance</th>

</tr>

<?php

$q=mysqli_query($conn,

"SELECT salary_config.*,

employees.name

FROM salary_config

INNER JOIN employees

ON salary_config.employee_id=

employees.id");

while($r=mysqli_fetch_assoc($q))
{
?>

<tr>

<td><?php echo $r['name']; ?></td>

<td><?php echo $r['working_days']; ?></td>

<td><?php echo $r['bonus']; ?></td>

<td><?php echo $r['facilities']; ?></td>

<td><?php echo $r['loan']; ?></td>

<td><?php echo $r['advance_amount']; ?></td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>