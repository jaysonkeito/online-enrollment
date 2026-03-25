<?php
session_start();
include("../Connection.php");
include("../models/Admin_Manage_Enrolled_Schedule.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../Admin_Login.php");
    exit();
}

$schedule_type = isset($_GET['schedule_type']) ? $_GET['schedule_type'] : '';
$status_column = 'EnrollmentStatus';
$students_by_year = getStudentsByYear($con, $status_column);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_students = $_POST['students'] ?? [];
    $schedule_date = $_POST['schedule_date'];
    handleFormSubmission($con, $selected_students, $schedule_type, $schedule_date);
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/Admin_Manage_Enrolled_Schedule.css">
    <link rel="stylesheet" href="../assets/Admin_Header.css">
    <title>Manage <?= htmlspecialchars($schedule_type) ?> Schedule</title>
</head>
<body>
<header>
    <div class="header">
        <h1>Manage <?= htmlspecialchars($schedule_type) ?> Schedule</h1>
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
        <a href="Admin_Manage_Schedules.php?schedule_type=Enrollment&view=enrolled" class="return-button">Return to Main Schedule Management</a>
        <form method="POST">
            <label for="schedule_date">Schedule Date & Time:</label>
            <input type="datetime-local" name="schedule_date" id="schedule_date" required>
            <h2>Enrolled Students</h2>
            <table class="student-table">
                <thead>
                    <tr>
                        <?php foreach (['First Year', 'Second Year', 'Third Year', 'Fourth Year'] as $year): ?>
                            <th><?= $year ?></th>
                        <?php endforeach; ?>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <?php foreach (['First Year', 'Second Year', 'Third Year', 'Fourth Year'] as $year): ?>
                            <td>
                                <div class="year-section" id="year-<?= str_replace(' ', '', strtolower($year)) ?>">
                                    <div class="year-controls">
                                        <button type="button" onclick="selectAll('year-<?= str_replace(' ', '', strtolower($year)) ?>')">Select All</button>
                                        <button type="button" onclick="clearAll('year-<?= str_replace(' ', '', strtolower($year)) ?>')">Clear All</button>
                                    </div>
                                    <?php 
                                    $year_students = $students_by_year[$year] ?? [];
                                    $Id = 1;
                                    foreach ($year_students as $student): ?>
                                        <div>
                                            <input type="checkbox" name="students[]" value="<?= $student['StudentId'] ?>">
                                            <?= $Id++ ?>
                                            <?= htmlspecialchars($student['FirstName'] . ' ' . $student['LastName']) ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </td>
                        <?php endforeach; ?>
                    </tr>
                </tbody>
            </table>
            <button type="submit">Submit Schedule</button>
        </form>
    </div>
</main>
<script>
    // Select all checkboxes in a specific year section
    function selectAll(sectionId) {
        document.querySelectorAll(`#${sectionId} input[type="checkbox"]`).forEach(checkbox => checkbox.checked = true);
    }

    // Clear all checkboxes in a specific year section
    function clearAll(sectionId) {
        document.querySelectorAll(`#${sectionId} input[type="checkbox"]`).forEach(checkbox => checkbox.checked = false);
    }
</script>
</body>
</html>
