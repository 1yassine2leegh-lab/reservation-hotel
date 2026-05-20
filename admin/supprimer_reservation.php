<?php
// Deletes a reservation from the database
session_start();
include("../config/db.php");

// Security check: Only admin and personnel allowed
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['admin', 'personnel'])) {
    header("Location: ../login.php");
    exit;
}
$id = $_GET['id'];
$conn->query("DELETE FROM reservations WHERE id=$id");
header("Location: reservations.php");
?>
