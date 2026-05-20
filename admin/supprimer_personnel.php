<?php
// Deletes a staff member from the database
session_start();
include("../config/db.php");

// Security check: Only admin allowed
if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../login.php");
    exit;
}
$conn->query("DELETE FROM personnel WHERE id=".$_GET['id']);
header("Location: personnel.php");
?>
