<?php
session_start();
include("db.php");

if($_SESSION['role']!="admin")
{
 header("Location:login.php");
}

if(isset($_POST['save']))
{
 $staff_code=$_POST['staff_code'];
 $name=$_POST['name'];
 $position=$_POST['position'];
 $join_date=$_POST['join_date'];
 $basic_salary=$_POST['basic_salary'];
 $username=$_POST['username'];
 $password=$_POST['password'];

 $sql= "INSERT INTO employees
 (
 staff_code,
 name,
 position,
 join_date,
 basic_salary,
 username,
 password,
 role
 )
 VALUES
 (
 '$staff_code',
 '$name',
 '$position',
 '$join_date',
 '$basic_salary',
 '$username',
 '$password',
 'employee')";

 if(mysqli_query($conn,$sql))
{
   echo "Saved Successfully";
}
else
{
   echo mysqli_error($conn);
}

}

if(isset($_GET['delete']))
{
 $id=$_GET['delete'];

 mysqli_query($conn,
 "DELETE FROM employees WHERE id='$id'");
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Employee Management</title>

<link rel="stylesheet"
href="style.css">

</head>

<body>

<div class="menu">

<a href="admin_dashboard.php">Dashboard</a>

<a href="employee_management.php">Employee</a>

<a href="salary_configuration.php">Salary Config</a>

<a href="reports.php">Reports</a>

<a href="logout.php">Logout</a>

</div>

<div class="container">

<h2>Employee Management</h2>

<form method="post">

<table>

<tr>
<td>Staff Code</td>
<td>
<input type="text"
name="staff_code"
required>
</td>
</tr>

<tr>
<td>Name</td>
<td>
<input type="text"
name="name"
required>
</td>
</tr>

<tr>
<td>Position</td>
<td>
<input type="text"
name="position"
required>
</td>
</tr>

<tr>
<td>Join Date</td>
<td>
<input type="date"
name="join_date"
required>
</td>
</tr>

<tr>
<td>Basic Salary</td>
<td>
<input type="number"
name="basic_salary"
required>
</td>
</tr>

<tr>
<td>Username</td>
<td>
<input type="text"
name="username"
required>
</td>
</tr>

<tr>
<td>Password</td>
<td>
<input type="text"
name="password"
required>
</td>
</tr>

<tr>
<td colspan="2">

<button
name="save"
class="btn">

Save Employee

</button>

</td>
</tr>

</table>

</form>

<br>

<h2>Employee List</h2>

<table>

<tr>

<th>ID</th>
<th>Code</th>
<th>Name</th>
<th>Position</th>
<th>Salary</th>
<th>Username</th>
<th>Action</th>

</tr>

<?php

$q=mysqli_query($conn,
"SELECT * FROM employees
WHERE role='employee'");

while($row=mysqli_fetch_assoc($q))
{
?>

<tr>

<td><?php echo $row['id']; ?></td>

<td><?php echo $row['staff_code']; ?></td>

<td><?php echo $row['name']; ?></td>

<td><?php echo $row['position']; ?></td>

<td><?php echo $row['basic_salary']; ?></td>

<td><?php echo $row['username']; ?></td>

<td>

<a href="?delete=<?php echo $row['id']; ?>"
onclick="return confirm('Delete Employee?')">

Delete

</a>

</td>

</tr>

<?php
}
?>

</table>

</div>

</body>
</html>