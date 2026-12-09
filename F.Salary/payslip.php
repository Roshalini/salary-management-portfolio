<?php

require('fpdf.php');

include("db.php");

$id=isset($_GET['id']) ? $_GET['id'] : 0;

if ($id == 0) {
    die("Invalid ID");
}

$data=mysqli_fetch_assoc(

mysqli_query($conn,

"SELECT payroll.*,

employees.name

FROM payroll

INNER JOIN employees

ON payroll.employee_id=
employees.id

WHERE payroll.id='$id'")
);

$pdf=new FPDF();

$pdf->AddPage();

$pdf->SetFont('Arial','B',16);

$pdf->Cell(
190,
10,
'ATI Nawalapitiya Salary Slip',
0,
1,
'C'
);

$pdf->Cell(
100,
10,
'Employee : '.$data['name'],
0,
1
);

$pdf->Cell(
100,
10,
'Month : '.$data['month'],
0,
1
);

$pdf->Cell(
100,
10,
'Net Salary : Rs.'.$data['net_salary'],
0,
1
);

$pdf->Output();

?>