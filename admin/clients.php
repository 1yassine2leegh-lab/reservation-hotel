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

<h2 style="text-align:center;"  class="admin-title">Gestion des clients</h2>

<!-- <a href="ajouter_client.php" class="btn-add">+ Ajouter client</a> -->

<div class="admin-cards">

<?php
$result = $conn->query("SELECT u.*, c.telephone FROM users u 
                       LEFT JOIN clients c ON u.email = c.email 
                       WHERE u.role = 'client'");

while($row = $result->fetch_assoc()){
    // Déterminer l'image à afficher
    $image_path = '';
    if (!empty($row['photo']) && file_exists("../images/" . $row['photo'])) {
        $image_path = "../images/" . $row['photo'];
    } else {
        $image_path = "../images/default-avatar.svg";
    }
?>

<div class="admin-card">
    <?php if (file_exists($image_path)): ?>
        <img src="<?php echo htmlspecialchars($image_path); ?>" style="width:100%; height:140px; object-fit:cover; border-radius:8px 8px 0 0; margin-bottom:10px;" />
    <?php else: ?>
        <div style="width:100%; height:140px; background-color:#e0e0e0; border-radius:8px 8px 0 0; margin-bottom:10px; display:flex; align-items:center; justify-content:center; font-size:14px; color:#999;">
            Pas de photo
        </div>
    <?php endif; ?>
    <h3><?php echo htmlspecialchars($row['name'] ?: $row['username']); ?></h3>

    <span class="badge badge-email">Email : <?php echo htmlspecialchars($row['email']); ?></span><br>
    <span class="badge badge-phone">Tel : <?php echo htmlspecialchars($row['telephone'] ?? 'Non renseigné'); ?></span><br>
    <?php if(!empty($row['nationalite'])): ?>
        <span class="badge badge-nationalite">Nationalité : <?php echo htmlspecialchars($row['nationalite']); ?></span>
    <?php else: ?>
        <span class="badge badge-nationalite" style="opacity: 0.6;">Nationalité : Non spécifiée</span>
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