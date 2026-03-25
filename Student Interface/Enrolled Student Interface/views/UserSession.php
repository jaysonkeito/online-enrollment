<?php
session_start();

if (!isset($_SESSION['StudentId'])) {
    header('Location: views/Students_Enrolled_SignIn.php');
    exit();
}
include("../Connection.php");

$StudentId = $_SESSION['StudentId'];

if (!isset($_SESSION['FirstName']) || !isset($_SESSION['LastName'])) {
    $query = "SELECT * FROM enrolled_students WHERE StudentID = '$StudentId' LIMIT 1";
    $result = mysqli_query($con, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $user_data = mysqli_fetch_assoc($result);

        // Assign all fields to session variables
        $_SESSION['FirstName'] = $user_data['FirstName'];
        $_SESSION['LastName'] = $user_data['LastName'];
        $_SESSION['MiddleInitial'] = $user_data['MiddleInitial'] ?? ''; // Use null coalescing operator
        $_SESSION['Suffix'] = $user_data['Suffix'] ?? '';
        $_SESSION['Email'] = $user_data['Email'];
        $_SESSION['Barangay'] = $user_data['Barangay'] ?? '';
        $_SESSION['City'] = $user_data['City'] ?? '';
        $_SESSION['Province'] = $user_data['Province'] ?? '';
        $_SESSION['Username'] = $user_data['Username'] ?? '';
        $_SESSION['EntryStatus'] = $user_data['EntryStatus'];
        $_SESSION['EnrollmentStatus'] = $user_data['EnrollmentStatus'];
        $_SESSION['College'] = $user_data['College'];
        $_SESSION['Program'] = $user_data['Program'];
    } else {
        $_SESSION['error_message'] = "User not found!";
        header('Location: SignIn.php');
        exit();
    }
}
