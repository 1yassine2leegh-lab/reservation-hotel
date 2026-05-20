<?php
// Deletes an invoice from the database
include("../config/db.php");
$conn->query("DELETE FROM factures WHERE id=".$_GET['id']);
header("Location: factures.php");
?>
