<?php
session_start();
include("../Connection.php");
include("../models/Admin_Manage_Registered_Schedule.php");

if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../Admin_Login.php");
    exit();
}

$schedule_type = isset($_GET['schedule_type']) ? $_GET['schedule_type'] : '';
$view = isset($_GET['view']) ? $_GET['view'] : '';
$footer = '';

$result = getStudentsForSchedule($con, $schedule_type);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $selected_students = $_POST['students'] ?? [];
    $schedule_date = $_POST['schedule_date'];
    updateSchedule($con, $selected_students, $schedule_type, $schedule_date);
    header("Location: Admin_Manage_Schedules.php");
    exit();
}

$con->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <link rel="stylesheet" href="../assets/Admin_Manage_Registered_Schedule.css">
    <link rel="stylesheet" href="../assets/Admin_Header.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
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
            <!-- Return Button -->
            <?php if($view === 'registered'): ?>
                <a href="Admin_Manage_Schedules.php?schedule_type=Enrollment&view=registered" class="return-button">Return to Main Schedule Management</a>
                
                <form method="POST">
                    <label for="schedule_date">Schedule Date & Time</label>
                    <input type="datetime-local" name="schedule_date" id="schedule_date" required>

                    <h2>Student List</h2>
                    <button type="button" onclick="selectBatch(100)">Select Up to 100 Students</button>

                    <table class="student-table">
                        <thead>
                            <tr>
                                <th>#</th> <!-- Sequential Number -->
                                <th>Select</th>
                                <th>Name</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $counter = 1; ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $counter++ ?></td> <!-- Sequential Number -->
                                        <td><input type="checkbox" name="students[]" value="<?= $row['Id'] ?>"></td>
                                        <td><?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                                <?php $footer = 'Keito'; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="3">No registered students found.</td>
                                    <?php $footer = 'KeitoJay'; ?>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>

                    <button type="submit">Send Schedule</button>
                </form>
            <?php elseif($view === 'enrolled'): ?>
                <?php header("Location: Admin_Manage_Enrolled_Schedule.php?schedule_type=$schedule_type");?>
            <?php endif; ?>
        </div>
    </main>
    <?php if ($footer == 'KeitoJay'): ?> 
        <div class="footer-container">
            <footer>
                <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
            </footer>
        </div>
    <?php elseif ($footer == 'Keito'): ?>
        <div class="register-footer">
            <footer>
                <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
            </footer>
        </div>
    <?php endif; ?>

    <script>
        // Function to select up to a batch limit of students
        function selectBatch(limit) {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            let count = 0;
            for (const checkbox of checkboxes) {
                if (count < limit) {
                    checkbox.checked = true;
                    count++;
                } else {
                    break;
                }
            }
        }
    </script>
</body>
</html>
