<?php
include("../Connection.php");

function getTotalRegistered($con) {
    $query = "SELECT COUNT(*) AS total FROM registeredstudents";
    return $con->query($query)->fetch_assoc()['total'];
}

function getTotalEnrolled($con) {
    $query = "SELECT COUNT(*) AS total FROM enrolled_students WHERE StudentsStatus = 'Enrolled'";
    return $con->query($query)->fetch_assoc()['total'];
}

function getTotalPending($con) {
    $query = "SELECT COUNT(*) AS total FROM registeredstudents WHERE StudentStatus = 'UnEnrolled'";
    return $con->query($query)->fetch_assoc()['total'];
}
?>
