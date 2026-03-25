<?php
session_start();
include("../Connection.php");

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: ../Admin_Login.php");
    exit();
}

// Determine the category to display
$view = isset($_GET['view']) ? $_GET['view'] : '';

// Initialize filters for college and program
$collegeFilter = isset($_GET['college']) ? $_GET['college'] : '';
$programFilter = isset($_GET['program']) ? $_GET['program'] : '';

// Define colleges
$colleges = [
    "College of Agriculture and Forestry",
    "College of Arts and Sciences",
    "College of Business Administration",
    "College of Criminal Justice Education",
    "College of Industrial Technology",
    "College of Teacher Education"
];

// Fetch registered students grouped by college and program
$studentsQuery = "SELECT College, Program, Id, LastName, FirstName, MiddleInitial 
                  FROM registeredstudents 
                  ORDER BY College, Program, LastName ASC";
$studentsResult = $con->query($studentsQuery);

// Organize student data by college and program
$studentData = [];
while ($row = $studentsResult->fetch_assoc()) {
    $studentData[$row['College']][$row['Program']][] = $row;
}

// Fetch programs dynamically for enrolled students
if ($collegeFilter) {
    $programsQuery = "SELECT DISTINCT Program FROM enrolled_students WHERE College = '$collegeFilter'";
    $programsResult = $con->query($programsQuery);
    $programs = $programsResult->num_rows > 0 ? $programsResult->fetch_all(MYSQLI_ASSOC) : [];
}

// Fetch enrolled students by year level
function fetchEnrolledStudentsByYear($con, $college, $program, $yearLevel) {
    $sql = "SELECT StudentId, LastName, FirstName, MiddleInitial 
            FROM enrolled_students 
            WHERE College = '$college' AND Program = '$program' AND YearLevel = '$yearLevel' 
            ORDER BY LastName ASC";
    return $con->query($sql);
}
?>
