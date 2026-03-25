<?php
session_start();

include("../../Connection.php");

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Collect data from the form
    $LastName = $_POST['last_name'];
    $FirstName = $_POST['first_name'];
    $MiddleInitial = $_POST['middle_initial'];
    $Suffix = $_POST['suffix'];
    $Email = $_POST['email'];
    $Province = $_POST['province'];
    $City = $_POST['city'];
    $Barangay = $_POST['barangay'];
    $EntryStatus = $_POST['status'];
    $College = $_POST['college'];
    $Program = $_POST['program'];
    $Username = $_POST['username'];
    $Password = $_POST['password'];

    // Validate required fields
    if (!empty($Username) && !empty($Password) && !empty($Email) && !is_numeric($Username)) {
        // Check if the username already exists
        $query = "SELECT * FROM registeredstudents WHERE Username = '$Username' LIMIT 1";
        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $_SESSION['error_message'] = "Username already exists. Please use a different username.";
        } else {
            // Insert data into registeredstudents
            $query_check = "INSERT INTO registeredstudents (LastName, FirstName, MiddleInitial, Suffix, Email, Province, City, Barangay, EntryStatus, College, Program, Username, Password)
                            VALUES ('$LastName', '$FirstName', '$MiddleInitial', '$Suffix', '$Email', '$Province', '$City', '$Barangay', '$EntryStatus', '$College', '$Program', '$Username', '$Password')";
            mysqli_query($con, $query_check);

            // Get the last inserted student ID
            $student_id = mysqli_insert_id($con);

            $_SESSION['registered'] = "Account successfully registered!";
            header("Location: ../views/Students_UnEnrolled_SignIn.php"); // Redirect to refresh page
            exit();
        }
    }

    else
    {
        $_SESSION['error_message'] = "Please enter all required fields!";
    }
}

// Notification Variables
$registered = isset($_SESSION['registered']) ? $_SESSION['registered'] : '';
unset($_SESSION['registered']);
$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['error_message']);
?>