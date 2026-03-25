<?php 
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: Students_Unrolled_SignIn.php');
    exit();
}

// Include the database connection
require_once '../Connection.php';

// Fetch student details from the database
$studentId = $_SESSION['user_id'];
$sql = "SELECT LastName, FirstName, MiddleInitial, Suffix, Email, Province, City, Barangay, EntryStatus, StudentStatus, College, Program, EntranceExamStatus, InterviewStatus, EnrollmentStatus, EnrollmentFinalStatus
        FROM registeredstudents WHERE Id = ?";
if ($stmt = $con->prepare($sql)) {
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $stmt->bind_result($lastName, $firstName, $middleInitial, $suffix, $email, $province, $city, $barangay, $entryStatus, $StudentStatus, $college, $program, $EntranceExamStatus, $InterviewStatus, $EnrollmentStatus, $EnrollmentFinalStatus);
    $stmt->fetch();
    $stmt->close();
} else {
    die("Error fetching profile information.");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../assets/Students_Enrolled_Profile_View.css">
    <title>Student Profile</title>
    <style type="text/css">
        /* General Styles */
        body {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
            color: #333;
        }

        /* Profile Container */
        .profile-container {
            max-width: 800px;
            margin: 50px auto;
            background: white;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            border-radius: 8px;
            padding: 20px;
        }

        /* Profile Header */
        .profile-container h2 {
            text-align: center;
            font-size: 28px;
            color: #0056b3;
            margin-bottom: 20px;
        }

        /* Profile Table */
        .profile-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }

        .profile-table th,
        .profile-table td {
            text-align: left;
            padding: 12px;
            border-bottom: 1px solid #ddd;
        }

        .profile-table th {
            background-color: #f1f1f1;
            color: #0056b3;
            font-weight: bold;
        }

        .profile-table td {
            color: #555;
        }

        .profile-table tr:hover {
            background-color: #f9f9f9;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .profile-container {
                padding: 15px;
            }

            .profile-table th,
            .profile-table td {
                padding: 10px;
            }
        }
    </style>
</head>
<body>
    <main>
        <div class="profile-container">
            <h2>Profile Details</h2>
            <table class="profile-table">
                <tr>
                    <th>Last Name:</th>
                    <td><?php echo htmlspecialchars($lastName); ?></td>
                </tr>
                <tr>
                    <th>First Name:</th>
                    <td><?php echo htmlspecialchars($firstName); ?></td>
                </tr>
                <tr>
                    <th>Middle Initial:</th>
                    <td><?php echo htmlspecialchars($middleInitial); ?></td>
                </tr>
                <tr>
                    <th>Suffix:</th>
                    <td><?php echo htmlspecialchars($suffix); ?></td>
                </tr>
                <tr>
                    <th>Email:</th>
                    <td><?php echo htmlspecialchars($email); ?></td>
                </tr>
                <tr>
                    <th>Province:</th>
                    <td><?php echo htmlspecialchars($province); ?></td>
                </tr>
                <tr>
                    <th>City:</th>
                    <td><?php echo htmlspecialchars($city); ?></td>
                </tr>
                <tr>
                    <th>Barangay:</th>
                    <td><?php echo htmlspecialchars($barangay); ?></td>
                </tr>
                <tr>
                    <th>Entry Status:</th>
                    <td><?php echo htmlspecialchars($entryStatus); ?></td>
                </tr>
                <tr>
                    <th>Student Status:</th>
                    <td><?php echo htmlspecialchars($StudentStatus); ?></td>
                </tr>
                <tr>
                    <th>College:</th>
                    <td><?php echo htmlspecialchars($college); ?></td>
                </tr>
                <tr>
                    <th>Program:</th>
                    <td><?php echo htmlspecialchars($program); ?></td>
                </tr>
                <tr>
                    <th>Entrance Exam Status:</th>
                    <td><?php echo htmlspecialchars($EntranceExamStatus); ?></td>
                </tr>
                <tr>
                    <th>Interview Status:</th>
                    <td><?php echo htmlspecialchars($InterviewStatus); ?></td>
                </tr>
                <tr>
                    <th>Enrollment Status:</th>
                    <td><?php echo htmlspecialchars($EnrollmentStatus); ?></td>
                </tr>
                <tr>
                    <th>Enrollment Final Status:</th>
                    <td><?php echo htmlspecialchars($EnrollmentFinalStatus); ?></td>
                </tr>
            </table>
        </div>
    </main>
</body>
</html>
