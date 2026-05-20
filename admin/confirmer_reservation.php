<?php
// Confirms a reservation by updating its status in the database (Admin/Personnel)
session_start();
include("../config/db.php");

// Security check: Only admin and personnel are allowed
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['admin', 'personnel'])) {
    header("Location: ../login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int)$_GET['id'];
    $conn->query("UPDATE reservations SET statut = 'Confirmée' WHERE id = $id");
}

header("Location: reservations.php");
exit;
?>
