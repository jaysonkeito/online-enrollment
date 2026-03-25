<?php
session_start();
session_destroy();
header("Location: Students_Enrolled_SignIn.php");
exit();
?>
