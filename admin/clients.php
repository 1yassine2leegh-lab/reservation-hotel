<?php
// Lists and manages all hotel clients (Admin/Personnel)
session_start();
include("../config/db.php");

// Security check: Only admin and personnel allowed
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['admin', 'personnel'])) {
    header("Location: ../login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Clients - Hotel Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="admin-container">

<h2 class="admin-title">Gestion des clients</h2>

<a href="ajouter_client.php" class="btn-add">+ Ajouter client</a>

<div class="admin-cards">

<?php
$result = $conn->query("SELECT * FROM clients");

while($row = $result->fetch_assoc()){
?>

<div class="admin-card">
    <h3><?php echo htmlspecialchars($row['nom']); ?></h3>

    <span class="badge badge-email">📧 <?php echo htmlspecialchars($row['email']); ?></span><br>
    <span class="badge badge-phone">📞 <?php echo htmlspecialchars($row['telephone']); ?></span><br>
    <?php if(!empty($row['nationalite'])): ?>
        <span class="badge badge-nationalite">🌍 <?php echo htmlspecialchars($row['nationalite']); ?></span>
    <?php else: ?>
        <span class="badge badge-nationalite" style="opacity: 0.6;">🌍 Non spécifiée</span>
    <?php endif; ?>

    <div class="admin-actions">
        <a href="modifier_client.php?id=<?php echo $row['id']; ?>">
            <button class="btn">Modifier</button>
        </a>
        <a href="supprimer_client.php?id=<?php echo $row['id']; ?>">
            <button class="btn">Supprimer</button>
        </a>
    </div>
</div>

<?php } ?>

</div>
</div>

</body>
</html>