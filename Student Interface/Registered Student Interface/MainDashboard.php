<?php 
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: views/Students_UnEnrolled_SignIn.php');
    exit();
}
require_once 'models/MainDashboard.php';

$sql = "SELECT ProfilePicture FROM registeredstudents WHERE Id = ?";
if ($stmt = $con->prepare($sql)) {
    $stmt->bind_param("i", $userId);
    $stmt->execute();
    $stmt->bind_result($profilePic);
    $stmt->fetch();
    $stmt->close();
} else {
    echo "Error retrieving profile picture.";
}

// Default profile picture will be automatically handled by the database
$profilePic = isset($profilePic) && !empty($profilePic) ? $profilePic : 'uploads/default.jpg';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="assets/MainDashboard.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <script src="assets/script.js" defer></script>
    <title>Norsu Online Registration and Scheduling System</title>
</head>
<body>
    <header>
        <div class="container">
            <div title="Open SideBar" class="hamburger-icon" onclick="toggleSidebar()">☰</div>
            <a href="MainDashboard.php" class="logo">
                <!-- Logo Image Container -->
                <div class="logo-img">
                    <img src="assets/NORSU.png" alt="NORSU Logo">
                </div>
                <div class="logo-text">
                    <span>NORSU Online</span>
                    <p class="tagline">Registration and Scheduling System</p>
                </div>
            </a>
            <div class="profile-section">
                <div class="profile-pic-container" onclick="toggleProfileMenu()">
                    <img src="<?php echo $profilePic; ?>" alt="Profile Picture" class="profile-pic" 
                         onerror="this.style.display='none'; document.getElementById('defaultProfile').style.display='block';">
                    <i id="defaultProfile" class="fa fa-user profile-icon" style="display: none;"></i>
                </div>
                <div class="profile-menu" id="profileMenu">
                    <ul>
                        <li title="Profile" onclick="navigate('views/Profile.php')">
                            <a >
                                <i class="fa fa-user"></i> <span><?php echo htmlspecialchars($FirstName . ' ' . $LastName); ?></span>
                            </a>
                        </li>
                        <li title="Settings" onclick="navigate('views/Settings.php')">
                            <a href="settings.php">
                                <i class="fa fa-cog"></i> <span>Settings</span>
                            </a>
                        </li>
                        <li>
                            <a href="views/SignOut.php" onclick="return confirm('Are you sure you want to log out?')">
                                <i class="fa fa-sign-out-alt"></i> <span>Log Out</span>
                            </a>
                        </li>
                        <li>
                            <form action="uploads/Upload.php" method="post" enctype="multipart/form-data">
                                <label for="profileUpload" style="cursor: pointer;">
                                    <i class="fa fa-upload"></i> <span>Upload Picture</span>
                                </label>
                                <input type="file" id="profileUpload" name="profileUpload" style="display: none;" onchange="this.form.submit()">
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <div id="main-container" class="main">
        <div id="sidebar" class="sidebar">
            <ul>
                <li title="Profile" onclick="navigate('views/Profile.php')">
                    <i class="fa fa-user"></i>
                    <span class="sidebar-title"><?php echo htmlspecialchars($FirstName . ' ' . $LastName); ?></span>
                </li>
                <li title="Home" onclick="navigate('views/Home.php')">
                    <i class="fa fa-home "></i>
                    <span class="sidebar-title">Home</span>
                </li>
                <li title="Schedule" onclick="navigate('views/Schedule.php')">
                    <i class="fa fa-calendar-alt "></i>
                    <span class="sidebar-title">Schedule</span>
                </li>
                <li title="Settings">
                    <i class="fa fa-cog "></i>
                    <span class="sidebar-title">Settings</span>
                </li>
            </ul>
        </div>
        <div id="main-content" class="content-area">
            <div class="welcome-container">
                <h1>Welcome, <?php echo htmlspecialchars($FirstName . " " . $LastName); ?>!</h1>
                <p>We're excited to have you here. Please complete the enrollment process to access all features of the system.</p>
            </div>
        </div>
    </div>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
    </footer>
</body>
</html>