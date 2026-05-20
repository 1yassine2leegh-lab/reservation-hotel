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

<div style="display:flex; flex-wrap: wrap;    justify-content: space-around;
    gap: 10px; padding:15px; box-shadow:0 2px 5px rgba(0,0,0,0.1); margin-bottom:20px;">

<?php
$sql = "SELECT f.*, c.nom, c.email,
        (SELECT ch.image FROM reservations r
         JOIN chambres ch ON r.chambre_id = ch.id
         WHERE r.email = c.email
         ORDER BY r.created_at DESC LIMIT 1) as chambre_image,
        (SELECT ch.nom FROM reservations r
         JOIN chambres ch ON r.chambre_id = ch.id
         WHERE r.email = c.email
         ORDER BY r.created_at DESC LIMIT 1) as chambre_nom,
        (SELECT ch.prix FROM reservations r
         JOIN chambres ch ON r.chambre_id = ch.id
         WHERE r.email = c.email
         ORDER BY r.created_at DESC LIMIT 1) as prix_chambre,
        (SELECT DATEDIFF(r.date_depart, r.date_arrivee) FROM reservations r
         WHERE r.email = c.email
         ORDER BY r.created_at DESC LIMIT 1) as nb_jours
        FROM factures f
        JOIN clients c ON f.client_id = c.id";

$result = $conn->query($sql);
if(!$result) {
    die("Erreur SQL: " . $conn->error);
}

while($row = $result->fetch_assoc()){
    $total_calcule = ($row['nb_jours'] ?? 1) * ($row['prix_chambre'] ?? $row['montant']);
    $statutClass = '';
    if($row['statut'] == 'Payée') $statutClass = 'badge-paid';
    elseif($row['statut'] == 'En attente') $statutClass = 'badge-pending';
    else $statutClass = 'badge-cancelled';
?>

<div class="zzz">
<div style="padding:0;margin:0;">
    <?php if (!empty($row['chambre_image'])): ?>
    <img src="../images/<?php echo htmlspecialchars($row['chambre_image']); ?>" alt="Chambre" style="width:100%; height:140px; object-fit:cover; border-radius:8px 8px 0 0;">
    <?php endif; ?>
    </div>
<div  class="admin-card">
    <h3><?php echo "Facture N°: #" . str_pad($row['id'], 5, "0", STR_PAD_LEFT); ?></h3>
    <?php if (!empty($row['chambre_nom'])): ?>

    <?php endif; ?>
    client : <span class="badge badge-money"><?php echo htmlspecialchars($row['nom']); ?> </span><br>
    date : <span class="badge badge-date"><?php echo htmlspecialchars($row['date_facture']); ?></span><br>
    statut :<span class="badge <?php echo $statutClass; ?>"><?php echo htmlspecialchars($row['statut']); ?></span>

    <br/>
    <div style="font-weight:bold; margin-top:10px; font-size:2rem !important;">
        <span>
            montant : 
        </span>
        <span style="font-size:2rem !important;">
            <?php echo number_format($total_calcule, 2); ?> DH
        </span>
    </div>

    <span class="badge badge-money">
        Détails : <?php echo number_format($row['prix_chambre'] ?? 0, 2); ?> DH  <span style="font-weight:bold; color:red">x</span>  <?php echo $row['nb_jours'] ?? 1; ?> jours<br>
        </span>
        <div class="admin-actions">
            <a href="modifier_facture.php?id=<?php echo $row['id']; ?>">
                <button class="btn">Modifier</button>
            </a>
            <a href="supprimer_facture.php?id=<?php echo $row['id']; ?>">
                <button class="btn">Supprimer</button>
            </a>
        </div>
</div>
    </div>
<?php } ?>
</div>
</div>


</body>
</html>
