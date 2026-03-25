<?php
session_start();
session_destroy();
header("Location: Students_UnEnrolled_SignIn.php");
exit();
?>
