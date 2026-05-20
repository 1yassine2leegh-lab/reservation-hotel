<?php
// Deletes a room from the database
session_start();
include("../config/db.php");

// Security check: Only admin allowed
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
$conn->query("DELETE FROM chambres WHERE id=".$_GET['id']);
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../chambres.php';
header("Location: $redirect");
?>
