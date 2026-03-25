<?php
include('../Connection.php');

// Check if the user is logged in by verifying if the session variable is set
if (!isset($_SESSION['user_id'])) {
    header('Location: ../views/Students_UnEnrolled_SignIn.php');
    exit();
}

// Get the user_id from session
$user_id = $_SESSION['user_id'];

// Query the database to fetch the user's details
$query = "SELECT * FROM registeredstudents WHERE Id = '$user_id' LIMIT 1";
$result = mysqli_query($con, $query);

// Check if the user exists
if ($result && mysqli_num_rows($result) > 0) {
    $user_data = mysqli_fetch_assoc($result);
    // Get the first name, last name, and profile picture from the user data
    $FirstName = $user_data['FirstName'];
    $LastName = $user_data['LastName'];
    $profilePic = $user_data['ProfilePicture']; // Fetch profile picture path
} else {
    // Handle error if user data is not found
    $_SESSION['error_message'] = "User not found!";
    header('Location: ../views/Students_UnEnrolled_SignIn.php');
    exit();
}
?>
