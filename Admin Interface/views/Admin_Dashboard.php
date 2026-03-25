<?php
session_start();
include("../Connection.php");
include("../models/Admin_Dashboard.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../Admin_Login.php");
    exit();
}

// Fetch data for dashboard
$totalRegistered = getTotalRegistered($con);
$totalEnrolled = getTotalEnrolled($con);
$totalPending = getTotalPending($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/Admin_Dashboard.css">
    <link rel="stylesheet" type="text/css" href="../assets/Admin_Header.css">
    <script src="assets/script.js" defer></script>
    <title>Admin Dashboard</title>
</head>
<body>
    <header>
        <div class="header">
            <h1>Admin Dashboard</h1>
            <nav>
                <ul>
                    <li><a href="Admin_Dashboard.php">Dashboard</a></li>
                    <li><a href="Admin_Manage_Students.php">Manage Students</a></li>
                    <li><a href="Admin_Manage_Schedules.php">Manage Schedules</a></li>
                    <li><a href="#">Notifications</a></li>
                    <li><a href="../Admin_LogOut.php" onclick="return confirm('Log out?')">Log Out</a></li>
                </ul>
            </nav>
        </div>
    </header>
    <main>
        <div class="dashboard-cards">
            <div class="card">
                <h2>Total Registered</h2>
                <p><?php echo $totalRegistered; ?></p>
            </div>
            <div class="card">
                <h2>Total Enrolled</h2>
                <p><?php echo $totalEnrolled; ?></p>
            </div>
            <div class="card">
                <h2>Pending Students</h2>
                <p><?php echo $totalPending; ?></p>
            </div>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
    </footer>
</body>
</html>
