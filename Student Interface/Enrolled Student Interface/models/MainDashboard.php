<?php
include('Connection.php');

// Get the user_id from session
$StudentId = $_SESSION['StudentId'];

// Query the database to fetch the user's details
$query = "SELECT * FROM enrolled_students WHERE StudentID = '$StudentId' LIMIT 1";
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
    header('Location: ../SignIn.php');
    exit();
}
?>
