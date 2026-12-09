<?php
session_start();
include("db.php");

$total_emp=mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT COUNT(*) total
FROM employees
WHERE role='employee'")
);

$total_salary=mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT SUM(net_salary) total
FROM payroll")
);

$total_epf=mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT SUM(epf) total
FROM salary_config")
);

$total_etf=mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT SUM(etf) total
FROM salary_config")
);

?>

<!DOCTYPE html>
<html>

<head>

<title>Reports</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<div class="container">

<h2>Reports Summary</h2>

<table>

<tr>

<td>Total Employees</td>

<td>

<?php
echo $total_emp['total'];
?>

</td>

</tr>

<tr>

<td>Total Salary Paid</td>

<td>

Rs.

<?php
echo $total_salary['total'];
?>

</td>

</tr>

<tr>

<td>Total EPF</td>

<td>

Rs.

<?php
echo $total_epf['total'];
?>

</td>

</tr>

<tr>

<td>Total ETF</td>

<td>

Rs.

<?php
echo $total_etf['total'];
?>

</td>

</tr>

</table>

</div>

</body>

</html>