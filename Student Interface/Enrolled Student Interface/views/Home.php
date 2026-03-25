<?php
include("UserSession.php");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome, Unenrolled Student</title>
    <link rel="stylesheet" href="../assets/Home.css">
</head>
<body>
    <div class="welcome-container">
        <h1>Welcome, <?php echo htmlspecialchars($_SESSION['FirstName'] . ' ' . $_SESSION['LastName']); ?></h1>
        <p>We're excited to have you here. Please complete the enrollment process to access all features of the system.</p>
    </div>
</body>
</html>


