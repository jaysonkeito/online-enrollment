<?php
// Start the session to access logged-in user details
session_start();
include("../Connection.php");

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Fetch schedules for the logged-in student
$student_id = $_SESSION['user_id'];
$sql = "SELECT schedule_type, schedule_date, instructions, things_to_bring 
        FROM registered_students_schedules 
        WHERE registered_student_id = ?";
$stmt = $con->prepare($sql);
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();

// Store schedules in an associative array
$schedules = [];
while ($row = $result->fetch_assoc()) {
    $schedules[$row['schedule_type']] = $row;
}

$stmt->close();
$con->close();

// Temporary schedules for demonstration purposes

?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Schedules</title>
    <style>
        /* General Reset */
        .schedule-page * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Body and Container */
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
        }

        main {
            padding-top: 20px;
        }

        .schedule-page {
            padding: 20px;
        }

        /* Headings */
        .schedule-page h1 {
            text-align: center;
            color: #333;
            margin-bottom: 20px;
            font-size: 2rem;
        }

        .schedule-page h2 {
            color: #555;
            margin-bottom: 15px;
            font-size: 1.5rem;
        }

        /* Schedule Container */
        .schedule-container {
            margin: 0;
            padding: 0;
            width: 100%;
            display: flex;
            flex-wrap: wrap;
            justify-content: center;
            gap: 20px;
            margin: 0 auto;
            max-width: 1200px;
            margin-top: 20px;
            padding-top: 20px;
        }

        .schedule-item {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 30%;
            min-width: 300px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table th, table td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        table th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .no-schedule {
            color: red;
            font-style: italic;
            text-align: center;
        }
    </style>
</head>
<body>
    <main>
        <h1>Your Schedules</h1>
        <div class="schedule-container">
            <!-- Entrance Exam -->
            <div class="schedule-item">
                <h2>Entrance Exam Schedule</h2>
                <?php if (isset($schedules['Entrance Exam'])): ?>
                    <table>
                        <tr>
                            <th>Details</th>
                            <th>Information</th>
                        </tr>
                        <tr>
                            <td>Date & Time</td>
                            <td><?= date("F j, Y, g:i A", strtotime($schedules['Entrance Exam']['schedule_date'])) ?></td>
                        </tr>
                        <tr>
                            <td>Instructions</td>
                            <td><?= htmlspecialchars($schedules['Entrance Exam']['instructions']) ?></td>
                        </tr>
                        <tr>
                            <td>Things to Bring</td>
                            <td><?= htmlspecialchars($schedules['Entrance Exam']['things_to_bring']) ?></td>
                        </tr>
                    </table>
                <?php else: ?>
                    <p class="no-schedule">No schedule available at this time. Please wait for updates.</p>
                <?php endif; ?>
            </div>

            <!-- Interview -->
            <div class="schedule-item">
                <h2>Interview Schedule</h2>
                <?php if (isset($schedules['Interview'])): ?>
                    <table>
                        <tr>
                            <th>Details</th>
                            <th>Information</th>
                        </tr>
                        <tr>
                            <td>Date & Time</td>
                            <td><?= date("F j, Y, g:i A", strtotime($schedules['Interview']['schedule_date'])) ?></td>
                        </tr>
                        <tr>
                            <td>Instructions</td>
                            <td><?= htmlspecialchars($schedules['Interview']['instructions']) ?></td>
                        </tr>
                        <tr>
                            <td>Things to Bring</td>
                            <td><?= htmlspecialchars($schedules['Interview']['things_to_bring']) ?></td>
                        </tr>
                    </table>
                <?php else: ?>
                    <p class="no-schedule">No schedule available at this time. Please wait for updates.</p>
                <?php endif; ?>
            </div>

            <!-- Enrollment -->
            <div class="schedule-item">
                <h2>Enrollment Schedule</h2>
                <?php if (isset($schedules['Enrollment'])): ?>
                    <table>
                        <tr>
                            <th>Details</th>
                            <th>Information</th>
                        </tr>
                        <tr>
                            <td>Date & Time</td>
                            <td><?= date("F j, Y, g:i A", strtotime($schedules['Enrollment']['schedule_date'])) ?></td>
                        </tr>
                        <tr>
                            <td>Instructions</td>
                            <td><?= htmlspecialchars($schedules['Enrollment']['instructions']) ?></td>
                        </tr>
                        <tr>
                            <td>Things to Bring</td>
                            <td><?= htmlspecialchars($schedules['Enrollment']['things_to_bring']) ?></td>
                        </tr>
                    </table>
                <?php else: ?>
                    <p class="no-schedule">No schedule available at this time. Please wait for updates.</p>
                <?php endif; ?>
            </div>
        </div>
    </main>
</body>
</html>
