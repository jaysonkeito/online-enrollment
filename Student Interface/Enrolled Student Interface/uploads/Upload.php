<?php
session_start();
require_once '../Connection.php'; // Make sure to include your database connection

// Check if a file is uploaded
if (isset($_FILES['profileUpload']) && $_FILES['profileUpload']['error'] == 0) {
    // Get the user ID from the session
    $userId = $_SESSION['StudentId'];  

    // Query to get the current profile picture path from the database
    $sql = "SELECT ProfilePicture FROM enrolled_students WHERE StudentID = ?";
    if ($stmt = $con->prepare($sql)) {
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->bind_result($currentProfilePic);
        $stmt->fetch();
        $stmt->close();
    } else {
        echo "Error retrieving profile picture from database.";
        exit();
    }

    // Check if the user already has a profile picture and if it's not the default one
    if ($currentProfilePic != 'uploads/default.jpg' && file_exists('../' . $currentProfilePic)) {
        // Delete the previous profile picture file
        unlink('../' . $currentProfilePic);
    }

    // Set the target directory for the new file
    $targetDir = "../uploads/"; // This is where the file will be uploaded
    $fileName = basename($_FILES["profileUpload"]["name"]);
    $targetFile = $targetDir . $fileName;
    $imageFileType = strtolower(pathinfo($targetFile, PATHINFO_EXTENSION));

    // Allow only certain image types
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (in_array($imageFileType, $allowedTypes)) {
        // Attempt to move the uploaded file to the target directory
        if (move_uploaded_file($_FILES["profileUpload"]["tmp_name"], $targetFile)) {
            // Save the relative path for the new profile picture
            $profilePicPath = "uploads/" . $fileName;

            // Update the profile picture in the database with the new path
            $sql = "UPDATE enrolled_students SET ProfilePicture = ? WHERE StudentID = ?";
            if ($stmt = $con->prepare($sql)) {
                $stmt->bind_param("si", $profilePicPath, $userId);
                if ($stmt->execute()) {
                    // Store the new profile picture path in the session
                    $_SESSION['profile_picture'] = $profilePicPath;

                    // Redirect to the main dashboard
                    header("Location: ../MainDashboard.php");
                    exit();
                } else {
                    echo "Error updating profile picture in the database.";
                }
            } else {
                echo "Error preparing SQL query.";
            }
        } else {
            echo "Error moving the uploaded file.";
        }
    } else {
        echo "Sorry, only JPG, JPEG, PNG, and GIF files are allowed.";
    }
} else {
    echo "Error during file upload. Error code: " . $_FILES['profileUpload']['error'];
}
?>
