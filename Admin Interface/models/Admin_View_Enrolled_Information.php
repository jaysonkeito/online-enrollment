<?php
session_start();
include("../Connection.php");

// Fetch student details based on the student ID passed in the URL
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $studentId = intval($_GET['id']);
    $stmt = $con->prepare("SELECT * FROM enrolled_students WHERE StudentID = ?");
    $stmt->bind_param("i", $studentId);
    $stmt->execute();
    $result = $stmt->get_result();
    $student = $result->fetch_assoc();
    $stmt->close();
} else {
    $student = null;
}
?>
