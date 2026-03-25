<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="assets/header.css">
    <title>Admin Dashboard</title>
</head>
<body>
    <header>
        <div class="header">
            <h1>Admin Dashboard</h1>
            <nav>
                <ul>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="manage_students.php">Manage Students</a></li>
                    <li><a href="manage_schedules.php">Manage Schedules</a></li>
                    <li><a href="#">Notifications</a></li>
                    <li><a href="../logout.php" onclick="return confirm('Log out?')">Log Out</a></li>
                </ul>
            </nav>
        </div>
    </header>
</body>
</html>
