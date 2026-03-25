<?php
session_start();
include("../Connection.php");

// Fetch the view parameter
$view = isset($_GET['view']) ? $_GET['view'] : '';

// Fetch registered students
function fetchRegisteredStudents($con) {
    $sql = "SELECT Id, FirstName, LastName, Email, 
            EnrollmentFinalStatus, 
            EntranceExamStatus, 
            InterviewStatus, 
            EnrollmentStatus 
            FROM registeredstudents";
    return $con->query($sql);
}

// Fetch enrolled students by college and year level
function fetchEnrolledStudents($con, $college, $year_level) {
    $stmt = $con->prepare("SELECT FirstName, LastName, EnrollmentStatus 
                           FROM enrolled_students 
                           WHERE College = ? AND YearLevel = ?");
    $stmt->bind_param("ss", $college, $year_level);
    $stmt->execute();
    return $stmt->get_result();
}
?>
