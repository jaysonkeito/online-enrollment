<?php include("../models/Admin_View_Enrolled_Information.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrolled Student Information</title>
    <link rel="stylesheet" href="../assets/Admin_Header.css">
    <link rel="stylesheet" href="../assets/Admin_View_Enrolled_Information.css">

</head>
<body>
    <header>
        <div class="header">
            <h1>Manage Students</h1>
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
        <div class="container">
            <?php if ($student): ?>
                <h2>Enrolled Student Information</h2>
                <table class="student-info-table">
                    <thead>
                        <tr>
                            <th>Student ID</th>
                            <th>Full Name</th>
                            <th>College</th>
                            <th>Program</th>
                            <th>Year Level</th>
                            <th>Email</th>
                            <th>Province</th>
                            <th>City</th>
                            <th>Barangay</th>
                            <th>Entry Status</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td><?= htmlspecialchars($student['StudentID']) ?></td>
                            <td><?= htmlspecialchars($student['FirstName'] . ' ' . $student['MiddleInitial'] . ' ' . $student['LastName']) ?></td>
                            <td><?= htmlspecialchars($student['College']) ?></td>
                            <td><?= htmlspecialchars($student['Program']) ?></td>
                            <td><?= htmlspecialchars($student['YearLevel']) ?></td>
                            <td><?= htmlspecialchars($student['Email']) ?></td>
                            <td><?= htmlspecialchars($student['Province']) ?></td>
                            <td><?= htmlspecialchars($student['City']) ?></td>
                            <td><?= htmlspecialchars($student['Barangay']) ?></td>
                            <td><?= htmlspecialchars($student['EntryStatus']) ?></td>
                            
                        </tr>
                    </tbody>
                </table>
                <div class="button-container">
                    <button class="btn-back" onclick="window.history.back()">Back</button>
                </div>
            <?php else: ?>
                <div class="alert">
                    <p>Student not found or invalid ID.</p>
                    <div class="button-container">
                        <button class="btn-back" onclick="window.history.back()">Back</button>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
    </footer>
</body>
</html>
