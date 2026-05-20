<?php
// Deletes an invoice from the database
session_start();
include("../config/db.php");

// Security check: Only admin and personnel allowed
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['admin', 'personnel'])) {
    header("Location: ../login.php");
    exit;
}
$conn->query("DELETE FROM factures WHERE id=".$_GET['id']);
header("Location: factures.php");
?>
