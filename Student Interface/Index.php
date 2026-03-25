<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" type="text/css" href="Registered Student Interface/assets/Index.css">
    <title>Norsu Online Registration and Scheduling System</title>
</head>
<body>
    <header>
        <div class="container">
            <a href="Index.php" class="logo">
                <!-- Logo Image Container -->
                <div class="logo-img">
                    <img src="Registered Student Interface/assets/NORSU.png" alt="NORSU Logo">
                </div>
                <div class="logo-text">
                    <span>NORSU Online</span>
                    <p class="tagline">Registration and Scheduling System</p>
                </div>
            </a>
            <div class="header-actions">
                <a href="Registered Student Interface/views/Students_SignUp.php" class="btn-register">Register</a>
                <a href="Enrolled Student Interface/views/Students_Enrolled_SignIn.php" class="btn-login">Login</a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <main class="main">
        <section class="hero">
            <h1>Welcome to NORSU Online Registration and Scheduling System</h1>
            <p>Effortlessly manage registration, scheduling, and enrollment processes for first-year aspirants, transferees, and existing students.</p>
        </section>
        <section class="ctas">
            <h3>For Incoming Students:</h3>
            <a href="Registered Student Interface/views/Students_SignUp.php" class="btn register">Register as New Student</a>
            <a href="Registered Student Interface/views/Students_UnEnrolled_SignIn.php" class="btn login">Login for Registration</a>
            
            <h3>For Enrolled Students:</h3>
            <a href="Enrolled Student Interface/views/Students_Enrolled_SignIn.php" class="btn enrolled">Access Your Account</a>
        </section>
    </main>

    <!-- Footer -->
    <footer>
        <p>&copy; 2024 Negros Oriental State University - Bayawan-Sta. Catalina Campus. All rights reserved.</p>
    </footer>
</body>
</html>
