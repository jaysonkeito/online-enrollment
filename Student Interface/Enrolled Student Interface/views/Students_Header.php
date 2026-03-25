<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="../assets/Students_Header.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <script src="../assets/script.js"></script>
    <title>Norsu Online Registration and Scheduling System</title>
</head>
<body>
    <?php
        if (!isset($profilePic) || empty($profilePic)) {
            $profilePic = '../assets/default-profile.png';
        }
    ?>
    
    <header>
        <div class="header-container">
            <!-- Logo Section -->
            <div>
                <a href="Home.php" class="logo">
                    <div class="logo-img">
                        <img src="../assets/NORSU.png" alt="NORSU Logo">
                    </div>
                    <div class="logo-text">
                        <span>NORSU Online</span>
                        <p class="tagline">Registration and Scheduling System</p>
                    </div>
                </a>
            </div>

            <div>
                
            </div>
            
            <!-- Navigation Links -->
            <nav class="nav-menu">
                <ul>
                    <li><a href="Home.php">Home</a></li>
                    <li><a href="Schedule.php">Scheduling</a></li>
                    <li><a href="#about">About</a></li>
                    <li><a href="#contact">Contact</a></li>
                </ul>
            </nav>

            <!-- Profile Section (aligned right) -->
            <div class="profile-section">
                <div class="profile-pic-container" onclick="toggleProfileMenu()">
                    <img src="<?php echo $profilePic; ?>" alt="Profile Picture" class="profile-pic"
                         onerror="this.style.display='none'; document.getElementById('defaultProfile').style.display='block';">
                    <i id="defaultProfile" class="fa fa-user profile-icon" style="display: none;"></i>
                </div>
                <div class="profile-menu" id="profileMenu">
                    <ul>
                        <li>
                            <a href="Profile.php">

                                <i class="fa fa-user"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a href="settings.php">
                                <i class="fa fa-cog"></i> Settings
                            </a>
                        </li>
                        <li>
                            <a href="SignOut.php" onclick="return confirm('Are you sure you want to log out?')">
                                <i class="fa fa-sign-out-alt"></i> Log Out
                            </a>
                        </li>
                        <li>
                            <form action="uploads/Upload.php" method="post" enctype="multipart/form-data">
                                <label for="profileUpload" style="cursor: pointer;">
                                    <i class="fa fa-upload"></i> Upload Picture
                                </label>
                                <input type="file" id="profileUpload" name="profileUpload" style="display: none;" onchange="this.form.submit()">
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </header>
</body>
</html>
