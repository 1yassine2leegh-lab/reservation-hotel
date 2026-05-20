<?php
// Lists and manages all invoices (Admin/Personnel)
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
    <title>Factures - Hotel Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="admin-container">

<h2 class="admin-title">Gestion des factures</h2>

<a href="ajouter_facture.php" class="btn-add">+ Ajouter facture</a>

<div class="admin-cards">

<?php
$sql = "SELECT f.*, c.nom, c.email,
        (SELECT ch.image FROM reservations r
         JOIN chambres ch ON r.chambre_id = ch.id
         WHERE r.email = c.email
         ORDER BY r.created_at DESC LIMIT 1) as chambre_image,
        (SELECT ch.nom FROM reservations r
         JOIN chambres ch ON r.chambre_id = ch.id
         WHERE r.email = c.email
         ORDER BY r.created_at DESC LIMIT 1) as chambre_nom
        FROM factures f
        JOIN clients c ON f.client_id = c.id";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()){
    $statutClass = '';
    if($row['statut'] == 'Payée') $statutClass = 'badge-paid';
    elseif($row['statut'] == 'En attente') $statutClass = 'badge-pending';
    else $statutClass = 'badge-cancelled';
?>

<div class="admin-card">
    <?php if (!empty($row['chambre_image'])): ?>
    <img src="../images/<?php echo htmlspecialchars($row['chambre_image']); ?>" alt="Chambre" style="width:100%; height:140px; object-fit:cover; border-radius:8px 8px 0 0; margin-bottom:10px;">
    <span class="badge badge-poste"><?php echo htmlspecialchars($row['chambre_nom']); ?></span>
    <?php endif; ?>
    <h3><?php echo "Facture N°: #" . str_pad($row['id'], 5, "0", STR_PAD_LEFT); ?></h3>
    <?php if (!empty($row['chambre_nom'])): ?>
    <br>
    <?php endif; ?>
    client : <span class="badge badge-money"><?php echo $row['nom']; ?> </span><br>
    montant : <span class="badge badge-money"><?php echo $row['montant']; ?> DH</span><br>
    date : <span class="badge badge-date"><?php echo $row['date_facture']; ?></span><br>
    statut :<span class="badge <?php echo $statutClass; ?>"><?php echo $row['statut']; ?></span>

    <div class="admin-actions">
        <a href="modifier_facture.php?id=<?php echo $row['id']; ?>">
            <button class="btn">Modifier</button>
        </a>
        <a href="supprimer_facture.php?id=<?php echo $row['id']; ?>">
            <button class="btn">Supprimer</button>
        </a>
    </div>
</div>

<?php } ?>

</div>
</div>

</body>
</html>
