<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../assets/Students_UnEnrolled_SignIn.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="../assets/script.js" defer></script>
    <title>Login Page</title>
</head>
<body>
    <?php include('Students_Index_Header.php'); ?>
    <main>
        <div class="container">
            <div id="box">
                <form method="POST" action="../models/Students_UnEnrolled_SignIn.php">
                    <h2>Sign In</h2>
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>
                    <div class="form-group password-wrapper">
                        <label for="password">Password</label>
                        <div class="password-container">
                            <input id="password" type="password" name="password" required>
                            <!-- Eye Icon -->
                            <i id="togglePassword" class="fas fa-eye-slash toggle-btn"></i>
                        </div>
                    </div>
                    <div class="button-group">
                        <button type="submit">Submit</button>
                    </div>
                    <!-- Link for Already Enrolled students -->
                    <div class="enrolled-link">
                        <p>Already Enrolled? <a href="../../Enrolled Student Interface/views/Students_Enrolled_SignIn.php">Login with your Student ID</a></p>
                    </div>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
