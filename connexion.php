<?php
// Middleware/security file that ensures the user is logged in as an administrator
session_start();

if (!isset($_SESSION['admin'])) {
    header("Location: login.php");
    exit();
}
?>

