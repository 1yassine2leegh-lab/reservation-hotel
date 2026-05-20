<?php
// Destroys the current user session and redirects to the login page
session_start();
session_destroy();
header("Location: login.php");
?>