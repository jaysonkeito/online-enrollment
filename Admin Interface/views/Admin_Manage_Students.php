<?php include("../models/Admin_Manage_Students.php"); ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/Admin_Manage_Students.css">
    <link rel="stylesheet" href="../assets/Admin_Header.css">
    <title>Manage Students</title>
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
            <?php if (!$view): ?>
                <!-- Initial View: Display Options -->
                <div class="view-switch">
                    <a href="?view=registered" class="option">Registered Students</a>
                    <a href="?view=enrolled" class="option">Enrolled Students</a>
                </div>
            <?php elseif ($view === 'enrolled'): ?> 
                <!-- Enrolled Students Filters -->
                <?php if (!$collegeFilter || !$programFilter): ?>
                    <div class="filter-container">
                        <form method="GET" action="Admin_Manage_Students.php" id="filtersForm" class="form-container">
                            <input type="hidden" name="view" value="enrolled">

                            <!-- College Dropdown -->
                            <label for="college">Select College:</label>
                            <select name="college" id="college" onchange="this.form.submit()">
                                <option value="">-- Select College --</option>
                                <?php foreach ($colleges as $college): ?>
                                    <option value="<?= $college ?>" <?= $college === $collegeFilter ? 'selected' : '' ?>><?= $college ?></option>
                                <?php endforeach; ?>
                            </select>

                            <!-- Program Dropdown -->
                            <label for="program">Select Program:</label>
                            <select name="program" id="program" onchange="this.form.submit()">
                                <option value="">-- Select Program --</option>
                                <?php
                                if ($collegeFilter) {
                                    $programsQuery = "SELECT DISTINCT Program FROM enrolled_students WHERE College = '$collegeFilter'";
                                    $programsResult = $con->query($programsQuery);

                                    if ($programsResult->num_rows > 0) {
                                        while ($program = $programsResult->fetch_assoc()): ?>
                                            <option value="<?= $program['Program'] ?>" <?= $program['Program'] === $programFilter ? 'selected' : '' ?>><?= $program['Program'] ?></option>
                                        <?php endwhile;
                                    } else { ?>
                                        <option disabled>No programs available</option>
                                    <?php }
                                }
                                ?>
                            </select>
                        </form>

                        <?php if ($collegeFilter && !$programsResult->num_rows): ?>
                            <p class="info-text">No students are currently enrolled in any program in this college.</p>
                        <?php endif; ?>

                        <br>
                        <a href="Admin_Manage_Students.php" class="return-btn">Return</a>
                    </div>

                <!-- Display Students List -->
                <?php elseif ($collegeFilter && $programFilter): ?>
                    <script>
                        document.addEventListener('DOMContentLoaded', function () {
                            document.getElementById('filtersForm').style.display = 'none';
                        });
                    </script>

                    <h2 class="program"><?= $programFilter ?></h2>
                    <div class="year-level-table">
                        <?php
                        $yearLevels = ['First Year', 'Second Year', 'Third Year', 'Fourth Year'];
                        foreach ($yearLevels as $yearLevel):
                            $sql = "SELECT StudentId, LastName, FirstName, MiddleInitial FROM enrolled_students 
                                    WHERE College = '$collegeFilter' AND Program = '$programFilter' AND YearLevel = '$yearLevel' ORDER BY LastName ASC";
                            $result = $con->query($sql);
                        ?>
                            <div class="year-column">
                                <h3><?= $yearLevel ?></h3>
                                <?php if ($result->num_rows > 0): ?>
                                    <table class="student-table">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Student ID</th>
                                                <th>Full Name</th>
                                                <th>View Information</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php 
                                            $counter = 1; // Initialize counter for numbering
                                            while ($row = $result->fetch_assoc()): 
                                            ?>
                                                <tr>
                                                    <td><?= $counter++ ?></td> <!-- Increment counter -->
                                                    <td><?= $row['StudentId'] ?></td>
                                                    <td><?= $row['LastName'] . ', ' . $row['FirstName'] . ' ' . $row['MiddleInitial'] ?></td>
                                                    <td><a href="Admin_View_Enrolled_Information.php?id=<?= $row['StudentId'] ?>">View Information</a></td>
                                                </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                <?php else: ?>
                                    <p>No students found for <?= $yearLevel ?>.</p>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    <br>
                    <a href="Admin_Manage_Students.php?view=enrolled" class="return-btn">Return</a>
                <?php endif; ?>
            <?php elseif ($view === 'registered'): ?>
                <div class="register-container">
                    <h2>Registered Students</h2>
                    <?php
                    // Display students grouped by college and program
                    foreach ($studentData as $college => $programs):
                    ?>
                        <div class="register-college-section">
                            <h3><?= strtoupper($college) ?></h3>
                            
                            <?php foreach ($programs as $program => $students): ?>
                                <div class="register-program-section">
                                    <h4><?= $program ?> (<?= count($students) ?> students)</h4>
                                    
                                    <?php if (count($students) > 0): ?>
                                        <table class="register-student-table">
                                            <thead>
                                                <tr>
                                                    <th>#</th>
                                                    <th>Full Name</th>
                                                    <th>View Information</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php 
                                                $counter = 1;
                                                foreach ($students as $student): 
                                                ?>
                                                    <tr>
                                                        <td><?= $counter++ ?></td>
                                                        <td><?= $student['LastName'] . ', ' . $student['FirstName'] . ' ' . $student['MiddleInitial'] ?></td>
                                                        <td><a href="Admin_View_Registered_Information.php?id=<?= $student['Id'] ?>">View Information</a></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    <?php else: ?>
                                        <p>No students are registered for this program.</p>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>

                        </div>
                        <hr>
                    <?php endforeach; ?>
                </div>
                <a href="Admin_Manage_Students.php" class="return-btn">Return</a>
            <?php endif; ?>
        </div>
    </main>
    <?php if (!$view || $view === 'enrolled'): ?> 
        <div class="footer-container">
            <footer>
                <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
            </footer>
        </div>
    <?php elseif ($view === 'registered'): ?>
        <div class="register-footer">
            <footer>
                <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
            </footer>
        </div>
    <?php endif; ?>
    <script>
        // JavaScript for enhanced UI
        $(document).ready(function(){
            // Hide the search form on page load if there's no query
            if ('<?= $searchQuery ?>' === '') {
                $('.search-form').hide();
            }

            // Show search form if clicked on "Registered Students"
            $('.view-switch a').on('click', function() {
                if ($(this).hasClass('active')) {
                    $('.search-form').toggle();
                }
            });
        });
    </script>
</body>
</html>
