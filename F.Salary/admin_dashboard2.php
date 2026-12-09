<?php

session_start();
include("db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin")
{
    header("Location: login.php");
    exit();
}

/* Total Employees */

$result = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM employees"
);

$row = mysqli_fetch_assoc($result);

$total_employees = $row['total'];


/* Present Today */

$today = date("Y-m-d");

$result = mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM attendance
     WHERE attendance_date='$today'
     AND status='Present'"
);

$row = mysqli_fetch_assoc($result);

$present = $row['total'];


/* Absent Today */

$result = mysqli_query($conn,
    "SELECT COUNT(*) AS total
     FROM attendance
     WHERE attendance_date='$today'
     AND status='Absent'"
);

$row = mysqli_fetch_assoc($result);

$absent = $row['total'];


/* Total Salary */

$result = mysqli_query($conn,
    "SELECT SUM(net_salary) AS total
     FROM payroll"
);

$row = mysqli_fetch_assoc($result);

$total_salary = $row['total'] ?? 0;

?>

<!DOCTYPE html>

<html>

<head>

<title>Salary Management System</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="dashboard2.css">

</head>

<body>

<div class="sidebar">

    <h2>
        <i class="fa-solid fa-money-check-dollar"></i>
        Salary System
    </h2>

    <a class="active" href="admin_dashboard2.php">
        <i class="fa-solid fa-house"></i>
        Dashboard
    </a>

    <a href="employee_management.php">
        <i class="fa-solid fa-users"></i>
        Employees
    </a>

    <a href="attendance.php">
        <i class="fa-solid fa-calendar-check"></i>
        Attendance
    </a>

    <a href="salary_configuration.php">
        <i class="fa-solid fa-money-bill"></i>
        Salary
    </a>

    <a href="payroll.php">
        <i class="fa-solid fa-file-invoice-dollar"></i>
        Payroll
    </a>

    <a href="reports.php">
        <i class="fa-solid fa-chart-line"></i>
        Reports
    </a>

    <a href="logout.php" class="logout">
        <i class="fa-solid fa-right-from-bracket"></i>
        Logout
    </a>

</div>


<div class="main">

    <div class="topbar">

        <div>
            <h1>Admin Dashboard</h1>
            <p>Welcome to Salary Management System</p>
        </div>

        <div class="admin">
            <i class="fa-solid fa-user"></i>
            Admin
        </div>

    </div>


    <div class="content">

        <div class="welcome">

            <h2>Welcome Back, Admin 👋</h2>

            <p>
                Manage employees, attendance and salary easily.
            </p>

        </div>


        <div class="cards">

            <div class="card blue">

                <i class="fa-solid fa-users"></i>

                <div>
                    <h3><?php echo $total_employees; ?></h3>
                    <p>Total Employees</p>
                </div>

            </div>


            <div class="card green">

                <i class="fa-solid fa-user-check"></i>

                <div>
                    <h3><?php echo $present; ?></h3>
                    <p>Present Today</p>
                </div>

            </div>


            <div class="card red">

                <i class="fa-solid fa-user-xmark"></i>

                <div>
                    <h3><?php echo $absent; ?></h3>
                    <p>Absent Today</p>
                </div>

            </div>


            <div class="card orange">

                <i class="fa-solid fa-money-bill-wave"></i>

                <div>
                    <h3>
                        Rs. <?php echo number_format($total_salary,2); ?>
                    </h3>

                    <p>Total Salary</p>
                </div>

            </div>

        </div>


        <h2 class="title">
            Quick Actions
        </h2>


        <div class="actions">

            <a href="employee_management.php">
                <i class="fa-solid fa-user-plus"></i>
                Add Employee
            </a>

            <a href="attendance.php">
                <i class="fa-solid fa-calendar-check"></i>
                Mark Attendance
            </a>

            <a href="salary_configuration.php">
                <i class="fa-solid fa-calculator"></i>
                Calculate Salary
            </a>

            <a href="reports.php">
                <i class="fa-solid fa-file-pdf"></i>
                View Reports
            </a>

        </div>


        <div class="bottom">

            <div class="box">

                <h2>System Modules</h2>

                <p>
                    <i class="fa-solid fa-check"></i>
                    Employee Management
                </p>

                <p>
                    <i class="fa-solid fa-check"></i>
                    Attendance Management
                </p>

                <p>
                    <i class="fa-solid fa-check"></i>
                    Salary Calculation
                </p>

                <p>
                    <i class="fa-solid fa-check"></i>
                    Payroll Management
                </p>

            </div>


            <div class="box">

                <h2>Today's Date</h2>

                <h1>
                    <?php echo date("d M Y"); ?>
                </h1>

                <p>
                    Salary System is ready to use.
                </p>

            </div>

        </div>

    </div>

</div>

</body>

</html>