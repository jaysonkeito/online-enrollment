<?php
// Start the session to access logged-in user details
session_start();
include("../Connection.php");

if (!isset($_SESSION['StudentId'])) {
    header('Location: Students_Enrolled_SignIn.php');
    exit();
}

// Fetch schedules for the logged-in student
$student_id = $_SESSION['StudentId'];
$sql = "SELECT schedule_type, schedule_date, instructions, things_to_bring 
        FROM enrolled_students_schedules 
        WHERE enrolled_student_id = ?";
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
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .schedule {
            background: #fff;
            padding: 20px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            text-align: center;
            width: 90%;
            max-width: 1200px;
        }

        .schedule h1 {
            font-size: 30px;
            margin-bottom: 15px;
            color: #333;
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
            margin-top: 10px;
        }

        .schedule-item {
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            width: 50%;
            min-width: 300px;
            justify-content: center;
            text-align: center;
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
        <div class="schedule" >
            <h1>Your Schedule</h1>
            <div class="schedule-container">
                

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
                        <br>
                        <p class="no-schedule">No schedule available at this time. Please wait for updates.</p>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
