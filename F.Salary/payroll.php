<?php
session_start();
include("db.php");

if(isset($_POST['process']))
{

$employee_id=$_POST['employee_id'];

$month=$_POST['month'];

$year=$_POST['year'];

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

$gross=
$emp['basic_salary']
+
$config['bonus']
+
$config['facilities'];

$deduction=
$config['loan']
+
$config['advance_amount']
+
$config['epf']
+
$config['etf'];

$net=
$gross-$deduction;

$check=mysqli_query($conn,"
SELECT * FROM payroll
WHERE employee_id='$employee_id'
AND month='$month'
AND year='$year'
");

if(mysqli_num_rows($check)==0)
{

mysqli_query($conn,

"INSERT INTO payroll
(
employee_id,
month,
year,
gross_salary,
total_deduction,
net_salary,
payment_status
)

VALUES
(
'$employee_id',
'$month',
'$year',
'$gross',
'$deduction',
'$net',
'Paid'
)");

header("Location: payroll.php");
exit();

}
else
{
echo "<script>alert('Payroll already processed for this month');</script>";
}
}
?>

<!DOCTYPE html>
<html>

<head>

<title>Payroll</title>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<div class="container">

<h2>Payroll Processing</h2>



<form method="post">

Employee

<select name="employee_id">

<?php

$q=mysqli_query($conn,

"SELECT * FROM employees

WHERE role='employee'");

while($e=mysqli_fetch_assoc($q))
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

Month

<input type="text"
name="month"
required>

<br><br>

Year

<input type="text"
name="year"
required>

<br><br>

<button
name="process"
class="btn"
onclick="processPayroll()">

Process Payroll

</button>

</form>



<br>

<table>

<tr>

<th>Name</th>
<th>Month</th>
<th>Gross</th>
<th>Deduction</th>
<th>Net</th>
<th>Status</th>
<th>Download</th>

</tr>

<?php

include("db.php");

$id=isset($_GET['id']) ? $_GET['id'] :0;

if($_SESSION['role']=="employee")
{
$empid=$_SESSION['id'];

$sql="SELECT payroll.*,
employees.name
FROM payroll
INNER JOIN employees
ON payroll.employee_id = employees.id
WHERE payroll.employee_id = '$empid'";
}
else
{
$sql="SELECT payroll.*,
employees.name
FROM payroll
INNER JOIN employees
ON payroll.employee_id=employees.id";
}

$result = mysqli_query($conn, $sql);

if (!$result) {
    die(mysqli_error($conn));
}

$data=mysqli_fetch_assoc($result);

if(!$data)
{
die("Invalid Salary Slip");
}

while($row=mysqli_fetch_assoc($result))
{
?>

<tr>

<td><?php echo $row['name']; ?></td>
<td><?php echo $row['month']; ?></td>
<td><?php echo $row['gross_salary']; ?></td>
<td><?php echo $row['total_deduction']; ?></td>
<td><?php echo $row['net_salary']; ?></td>
<td><?php echo $row['payment_status']; ?></td>
<td><span class="download" onclick="downloadPDF(this)">Download PDF</td>
</tr>

<?php
}
?>

</table>

<script>
function processPayroll(){
    alert("Payroll Processed!");
}

function downloadPDF(element){
    const { jsPDF } = window.jspdf;
    const doc = new jsPDF();

    let row = element.parentElement.parentElement;
    let cells = row.getElementsByTagName("td");

    let name = cells[0].innerText;
    let month = cells[1].innerText;
    let gross = cells[2].innerText;
    let deduction = cells[3].innerText;
    let net = cells[4].innerText;
    let status = cells[5].innerText;

    doc.setFontSize(18);
    doc.text("Payroll Slip", 70, 20);

    doc.setFontSize(12);
    doc.text("Employee Name: " + name, 20, 40);
    doc.text("Month: " + month, 20, 50);
    doc.text("Gross Salary: Rs. " + gross, 20, 60);
    doc.text("Deduction: Rs. " + deduction, 20, 70);
    doc.text("Net Salary: Rs. " + net, 20, 80);
    doc.text("Status: " + status, 20, 90);
    doc.text("Date: " + new Date().toLocaleDateString(), 20, 100);

    doc.save(name + "_" + month + "_Payroll.pdf");
}
</script>

</div>

</body>

</html>