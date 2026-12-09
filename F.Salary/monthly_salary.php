<?php
session_start();
include("db.php");

if($_SESSION['role']=="employee")
{
$employee_id=$_SESSION['id'];
}
else
{
$employee_id=$_GET['employee_id'];
}

$emp=mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT * FROM employees

WHERE id='$employee_id'")
);

$config=mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT * FROM salary_config

WHERE employee_id='$employee_id'

ORDER BY id DESC

LIMIT 1")
);

$basic=$emp['basic_salary'];

$bonus=$config['bonus'];

$facilities=$config['facilities'];

$loan=$config['loan'];

$advance=$config['advance_amount'];

$epf=$config['epf'];

$etf=$config['etf'];

$gross=

$basic+
$bonus+
$facilities;

$deduction=

$loan+
$advance+
$epf+
$etf;

$net=

$gross-
$deduction;

?>

<!DOCTYPE html>
<html>

<head>

<title>Monthly Salary</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<div class="container">

<h2>Monthly Salary</h2>

<table>

<tr>
<td>Name</td>
<td><?php echo $emp['name']; ?></td>
</tr>

<tr>
<td>Working Days</td>
<td><?php echo $config['working_days']; ?></td>
</tr>

<tr>
<td>Basic Salary</td>
<td><?php echo $basic; ?></td>
</tr>

<tr>
<td>Bonus</td>
<td><?php echo $bonus; ?></td>
</tr>

<tr>
<td>Facilities</td>
<td><?php echo $facilities; ?></td>
</tr>

<tr>
<td>Loan</td>
<td><?php echo $loan; ?></td>
</tr>

<tr>
<td>Advance</td>
<td><?php echo $advance; ?></td>
</tr>

<tr>
<td>EPF</td>
<td><?php echo $epf; ?></td>
</tr>

<tr>
<td>ETF</td>
<td><?php echo $etf; ?></td>
</tr>

<tr>

<th>Net Salary</th>

<th>

Rs.
<?php echo $net; ?>

</th>

</tr>

</table>

</div>

</body>

</html>