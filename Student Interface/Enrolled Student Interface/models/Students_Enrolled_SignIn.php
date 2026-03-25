<?php
// Include database connection
include('../../Connection.php');

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = trim($_POST['student_id']); // Get Student ID from the form

    // Validate Student ID
    if (empty($student_id)) {
        echo "<script>alert('Please enter your Student ID.'); window.location.href='../views/Students_Enrolled_SignIn.php';</script>";
        exit();
    }

    // Check if the Student ID exists in the database
    $query = "SELECT * FROM enrolled_students WHERE StudentID = ?";
    $stmt = $con->prepare($query);
    $stmt->bind_param("s", $student_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        // Fetch student details
        $student = $result->fetch_assoc();
        
        // Check if the student is officially enrolled
        if ($student['StudentsStatus'] === 'Enrolled') {
            session_start();
            $_SESSION['StudentId'] = $student['StudentID'];
            $_SESSION['FirstName'] = $student['FirstName'];
            $_SESSION['LastName'] = $student['LastName'];
            echo "<script>
                    alert('You successfully logged in.');
                    window.location.href = '../MainDashboard.php';
                  </script>";
        } else {
            echo "<script>alert('You are registered but not officially enrolled. Please complete your enrollment.'); window.location.href='../views/Students_UnEnrolled_SignIn.php';</script>";
        }
    } else {
        echo "<script>alert('Student ID not found. Please try again.'); window.location.href='../views/Students_Enrolled_SignIn.php';</script>";
    }

    $stmt->close();
}
?>
