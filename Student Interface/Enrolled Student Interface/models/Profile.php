<?php
session_start();
include("../Connection.php");

// Redirect if the user is not logged in
if (!isset($_SESSION['StudentId'])) {
    header('Location: views/Students_Enrolled_SignIn.php');
    exit();
}

// Get the logged-in student's ID from the session
$id = $_SESSION['StudentId'];

// Fetch student details based on the logged-in student's ID
$student = null; // Default to null if no student is found
if ($con) {
    $stmt = $con->prepare("SELECT * FROM enrolled_students WHERE StudentID = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        $result = $stmt->get_result();
        $student = $result->fetch_assoc();
    }
    $stmt->close();
} else {
    // Handle connection errors
    echo "Database connection error.";
    exit();
}

// You can now use the $student array for further processing
?>
