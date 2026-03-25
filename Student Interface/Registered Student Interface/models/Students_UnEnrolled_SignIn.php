<?php
session_start();

include("../Connection.php");

if ($_SERVER['REQUEST_METHOD'] == "POST") {
    // Collect login data
    $username = $_POST['username'];
    $password = $_POST['password'];

    if (!empty($username) && !empty($password) && !is_numeric($username)) {
        // Check if username exists in the database
        $query = "SELECT * FROM registeredstudents WHERE Username = '$username' LIMIT 1";
        $result = mysqli_query($con, $query);

        if ($result && mysqli_num_rows($result) > 0) {
            $user_data = mysqli_fetch_assoc($result);

            // Validate the password
            if ($user_data['Password'] === $password) {
                // Set user session and success login message
                $_SESSION['user_id'] = $user_data['Id'];
                $_SESSION['FirstName'] = $user_data['FirstName'];
                $_SESSION['LastName'] = $user_data['Lastname'];

                // Redirect to Keito.php (index page)
                header("Location: ../MainDashboard.php");
                die;
            }
        }
        // Set unsuccessful login message
        $_SESSION['error_message'] = "Wrong username or password!";
    } else {
        $_SESSION['error_message'] = "Wrong username or password!";
    }

    // Redirect back to SignIn.php if login fails
    header("Location: ../views/Students_UnEnrolled_SignIn.php");
    die;
}

// Display notification message for successful registration
$registered = isset($_SESSION['registered']) ? $_SESSION['registered'] : '';
unset($_SESSION['registered']);

// Display logout message if applicable
$LogOut = isset($_SESSION['LogOut']) ? $_SESSION['LogOut'] : '';
unset($_SESSION['LogOut']);

// Display error message if login failed
$error_message = isset($_SESSION['error_message']) ? $_SESSION['error_message'] : '';
unset($_SESSION['error_message']);
?>