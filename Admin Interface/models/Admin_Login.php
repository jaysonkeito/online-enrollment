<?php
session_start();
include("../Connection.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Query to verify admin credentials
    $stmt = $con->prepare("SELECT * FROM admin WHERE Username = ? AND Password = ?");
    $stmt->bind_param("ss", $username, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: ../views/Admin_Dashboard.php");
        exit();
    } else {
        $error = "Invalid username or password!";
    }
}
?>
