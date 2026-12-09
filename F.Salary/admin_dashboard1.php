<?php
session_start();
include("db.php");

if(!isset($_SESSION['role']) || $_SESSION['role'] != "admin")
{
    header("Location: login.php");
    exit();
}

/* Total Employees */
$employee_query = mysqli_query($conn, "SELECT COUNT(*) AS total FROM employees");
$employee_data = mysqli_fetch_assoc($employee_query);
$total_employees = $employee_data['total'];

/* Present Today */
$today = date("Y-m-d");

$present_query = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM attendance
     WHERE attendance_date='$today'
     AND status='Present'"
);

$present_data = mysqli_fetch_assoc($present_query);
$present_today = $present_data['total'];

/* Absent Today */
$absent_query = mysqli_query($conn,
    "SELECT COUNT(*) AS total FROM attendance
     WHERE attendance_date='$today'
     AND status='Absent'"
);

$absent_data = mysqli_fetch_assoc($absent_query);
$absent_today = $absent_data['total'];

/* Current Month Payroll */
$current_month = date("m");
$current_year = date("Y");

$payroll_query = mysqli_query($conn,
    "SELECT SUM(net_salary) AS total
     FROM payroll
     WHERE month='$current_month'
     AND year='$current_year'"
);

$payroll_data = mysqli_fetch_assoc($payroll_query);
$total_payroll = $payroll_data['total'] ?? 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Salary Management Dashboard</title>

<link rel="stylesheet"
href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<link rel="stylesheet" href="dashboard.css">

</head>

<body>

<div class="dashboard-container">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="logo">
            <i class="fa-solid fa-money-check-dollar"></i>
            <span>Salary System</span>
        </div>

        <ul class="menu">

            <li class="active">
                <a href="admin_dashboard.php">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="employee_management.php">
                    <i class="fa-solid fa-users"></i>
                    Employees
                </a>
            </li>

            <li>
                <a href="attendance.php">
                    <i class="fa-solid fa-calendar-check"></i>
                    Attendance
                </a>
            </li>

            <li>
                <a href="salary_configuration.php">
                    <i class="fa-solid fa-money-bill-wave"></i>
                    Salary
                </a>
            </li>

            <li>
                <a href="payroll.php">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                    Payroll
                </a>
            </li>

            <li>
                <a href="reports.php">
                    <i class="fa-solid fa-chart-line"></i>
                    Reports
                </a>
            </li>

            <li>
                <a href="settings.php">
                    <i class="fa-solid fa-gear"></i>
                    Settings
                </a>
            </li>

            <li class="logout">
                <a href="logout.php">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Logout
                </a>
            </li>

        </ul>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <h2>Dashboard</h2>
                <p>Welcome back, Admin 👋</p>
            </div>

            <div class="admin-profile">
                <div class="profile-icon">
                    <i class="fa-solid fa-user"></i>
                </div>

                <div>
                    <strong>Administrator</strong>
                    <small>Admin</small>
                </div>
            </div>

        </header>


        <!-- DASHBOARD CONTENT -->
        <section class="content">

            <div class="welcome-box">

                <div>
                    <h1>Welcome to Salary Management System</h1>
                    <p>Manage employees, attendance and monthly salary easily.</p>
                </div>

                <i class="fa-solid fa-chart-pie"></i>

            </div>


            <!-- STATISTICS CARDS -->
            <div class="cards">

                <div class="card employee-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div>
                        <h3><?php echo $total_employees; ?></h3>
                        <p>Total Employees</p>
                    </div>

                </div>


                <div class="card present-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-user-check"></i>
                    </div>

                    <div>
                        <h3><?php echo $present_today; ?></h3>
                        <p>Present Today</p>
                    </div>

                </div>


                <div class="card absent-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-user-xmark"></i>
                    </div>

                    <div>
                        <h3><?php echo $absent_today; ?></h3>
                        <p>Absent Today</p>
                    </div>

                </div>


                <div class="card salary-card">

                    <div class="card-icon">
                        <i class="fa-solid fa-money-bill"></i>
                    </div>

                    <div>
                        <h3>Rs. <?php echo number_format($total_payroll, 2); ?></h3>
                        <p>Monthly Payroll</p>
                    </div>

                </div>

            </div>


            <!-- QUICK ACTIONS -->
            <div class="section-title">
                <h2>Quick Actions</h2>
            </div>

            <div class="quick-actions">

                <a href="employee_management.php" class="action-box">
                    <i class="fa-solid fa-user-plus"></i>
                    <span>Add Employee</span>
                </a>

                <a href="attendance.php" class="action-box">
                    <i class="fa-solid fa-calendar-check"></i>
                    <span>Mark Attendance</span>
                </a>

                <a href="salary_configuration.php" class="action-box">
                    <i class="fa-solid fa-calculator"></i>
                    <span>Generate Salary</span>
                </a>

                <a href="reports.php" class="action-box">
                    <i class="fa-solid fa-file-lines"></i>
                    <span>View Reports</span>
                </a>

            </div>


            <!-- BOTTOM SECTION -->
            <div class="bottom-grid">

                <div class="dashboard-box">

                    <div class="box-header">
                        <h2>System Overview</h2>
                        <i class="fa-solid fa-chart-simple"></i>
                    </div>

                    <div class="progress-item">

                        <div class="progress-title">
                            <span>Attendance</span>
                            <span>85%</span>
                        </div>

                        <div class="progress">
                            <div class="progress-bar attendance-progress"></div>
                        </div>

                    </div>


                    <div class="progress-item">

                        <div class="progress-title">
                            <span>Salary Processing</span>
                            <span>70%</span>
                        </div>

                        <div class="progress">
                            <div class="progress-bar salary-progress"></div>
                        </div>

                    </div>


                    <div class="progress-item">

                        <div class="progress-title">
                            <span>Employee Records</span>
                            <span>90%</span>
                        </div>

                        <div class="progress">
                            <div class="progress-bar employee-progress"></div>
                        </div>

                    </div>

                </div>


                <div class="dashboard-box">

                    <div class="box-header">
                        <h2>Today</h2>
                        <i class="fa-solid fa-calendar-day"></i>
                    </div>

                    <div class="today-info">

                        <h3>
                            <?php echo date("d M Y"); ?>
                        </h3>

                        <p>
                            <i class="fa-solid fa-circle-check"></i>
                            Attendance Management
                        </p>

                        <p>
                            <i class="fa-solid fa-money-check"></i>
                            Salary Management
                        </p>

                        <p>
                            <i class="fa-solid fa-file-invoice"></i>
                            Payroll Management
                        </p>

                    </div>

                </div>

            </div>

        </section>

    </main>

</div>

</body>
</html>