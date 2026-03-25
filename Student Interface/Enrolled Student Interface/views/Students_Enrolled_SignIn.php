<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" type="text/css" href="../assets/Students_Enrolled_SignIn.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="../assets/script.js" defer></script>
    <title>Login Page</title>
</head>
<body>
    <?php include('Students_Index_Header.php'); ?>
    <main>
        <div class="container">
            <div id="box">
                <form method="POST" action="../models/Students_Enrolled_SignIn.php">
                    <h2>Sign In</h2>
                    <div class="form-group">
                        <label for="student_id">Student ID</label>
                        <input type="text" id="student_id" name="student_id" required>
                    </div>
                    <div class="button-group">
                        <button type="submit">Submit</button>
                    </div>
                    <div class="enrolled-link">
                        <p>Not officially enrolled yet? <a href="../../Registered Student Interface/views/Students_UnEnrolled_SignIn.php">Click here to complete your registration</a></p>
                    </div>
                    
                </form>
            </div>
        </div>
    </main>
</body>
</html>
