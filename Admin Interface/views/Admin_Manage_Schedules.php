<?php
include("../models/Admin_Manage_Schedules.php");

$colleges = [
    "College of Agriculture and Forestry",
    "College of Arts and Sciences",
    "College of Business Administration",
    "College of Criminal Justice Education",
    "College of Industrial Technology",
    "College of Teacher Education"
];

$result = fetchRegisteredStudents($con);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/Admin_Header.css">
    <link rel="stylesheet" href="../assets/Admin_Manage_Schedules.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <title>Manage Schedules</title>
</head>
<body>
    <header>
        <div class="header">
            <h1>Manage Schedules</h1>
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
        <div>
            <div class="container">
                <?php if (!$view): ?>
                    <div class="view-switch">
                        <a href="?view=registered" class="option">Registered Students</a>
                        <a href="?view=enrolled" class="option">Enrolled Students</a>
                    </div>
                <?php elseif ($view === 'registered'): ?>
                    <div class="view-switch">
                        <a href="Admin_Manage_Schedules.php" class="option">Return</a>
                        <a href="Admin_Manage_Registered_Schedule.php?schedule_type=Entrance Exam&view=registered" class="option">Manage Entrance Exam Schedule</a>
                        <a href="Admin_Manage_Registered_Schedule.php?schedule_type=Interview&view=registered" class="option">Manage Interview Schedule</a>
                        <a href="Admin_Manage_Registered_Schedule.php?schedule_type=Enrollment&view=registered" class="option">Manage Enrollment Schedule</a>
                    </div>

                    <h2>Student List</h2>
                    <table class="register-student-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Full Name</th>
                                <th>Final Enrollment Status</th>
                                <th colspan="3">Scheduling Status</th>
                            </tr>
                            <tr>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th>Entrance Exam</th>
                                <th>Interview</th>
                                <th>Enrollment</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($result->num_rows > 0): ?>
                                <?php $counter = 1; ?>
                                <?php while ($row = $result->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= $counter++ ?></td>
                                        <td><?= htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']) ?></td>
                                        <td><?= htmlspecialchars($row['EnrollmentFinalStatus']) ?></td>
                                        <td><?= htmlspecialchars($row['EntranceExamStatus']) ?></td>
                                        <td><?= htmlspecialchars($row['InterviewStatus']) ?></td>
                                        <td><?= htmlspecialchars($row['EnrollmentStatus']) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="6">No students found.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>
            <div class="enrolled-container">
                <?php if ($view === 'enrolled'): ?>
                    <div class="enrolled-view-switch">
                        <a href="Admin_Manage_Schedules.php" class="option">Return</a>
                        <a href="Admin_Manage_Registered_Schedule.php?schedule_type=Enrollment&view=enrolled" class="option">Manage Enrollment Schedule</a>
                    </div>
                    <h2>Enrolled Students by College</h2>

                    <?php foreach ($colleges as $college): ?>
                        <table class="enrolled-student-table">
                            <thead>
                                <tr>
                                    <th colspan="12"><?= htmlspecialchars($college) ?></th>
                                </tr>
                                <tr>
                                    <th>#</th><th>First Year</th><th>Status</th>
                                    <th>#</th><th>Second Year</th><th>Status</th>
                                    <th>#</th><th>Third Year</th><th>Status</th>
                                    <th>#</th><th>Fourth Year</th><th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                // Define year levels
                                $year_levels = ['First Year', 'Second Year', 'Third Year', 'Fourth Year'];

                                // Prepare group data
                                $group_data = [];
                                $max_rows = 0;

                                foreach ($year_levels as $year_level) {
                                    $stmt = $con->prepare("SELECT FirstName, LastName, EnrollmentStatus FROM enrolled_students WHERE College = ? AND YearLevel = ?");
                                    $stmt->bind_param("ss", $college, $year_level);
                                    $stmt->execute();
                                    $result = $stmt->get_result();

                                    $students = [];
                                    while ($row = $result->fetch_assoc()) {
                                        $students[] = [
                                            'name' => htmlspecialchars($row['FirstName'] . ' ' . $row['LastName']),
                                            'status' => htmlspecialchars($row['EnrollmentStatus']),
                                        ];
                                    }
                                    $group_data[$year_level] = $students;
                                    $max_rows = max($max_rows, count($students));
                                }

                                // Render rows with empty placeholders for missing data
                                for ($row = 0; $row < $max_rows; $row++): ?>
                                    <tr>
                                        <td><?= isset($group_data['First Year'][$row]) ? $row + 1 : '' ?></td>
                                        <td><?= isset($group_data['First Year'][$row]) ? $group_data['First Year'][$row]['name'] : '' ?></td>
                                        <td><?= isset($group_data['First Year'][$row]) ? $group_data['First Year'][$row]['status'] : '' ?></td>

                                        <td><?= isset($group_data['Second Year'][$row]) ? $row + 1 : '' ?></td>
                                        <td><?= isset($group_data['Second Year'][$row]) ? $group_data['Second Year'][$row]['name'] : '' ?></td>
                                        <td><?= isset($group_data['Second Year'][$row]) ? $group_data['Second Year'][$row]['status'] : '' ?></td>

                                        <td><?= isset($group_data['Third Year'][$row]) ? $row + 1 : '' ?></td>
                                        <td><?= isset($group_data['Third Year'][$row]) ? $group_data['Third Year'][$row]['name'] : '' ?></td>
                                        <td><?= isset($group_data['Third Year'][$row]) ? $group_data['Third Year'][$row]['status'] : '' ?></td>

                                        <td><?= isset($group_data['Fourth Year'][$row]) ? $row + 1 : '' ?></td>
                                        <td><?= isset($group_data['Fourth Year'][$row]) ? $group_data['Fourth Year'][$row]['name'] : '' ?></td>
                                        <td><?= isset($group_data['Fourth Year'][$row]) ? $group_data['Fourth Year'][$row]['status'] : '' ?></td>
                                    </tr>
                                <?php endfor; ?>
                            </tbody>
                        </table>
                        <br>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <?php if (!$view || $view === 'registered'): ?> 
        <div class="footer-container">
            <footer>
                <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
            </footer>
        </div>
    <?php elseif ($view === 'enrolled'): ?>
        <div class="register-footer">
            <footer>
                <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
            </footer>
        </div>
    <?php endif; ?>
</body>
</html>
