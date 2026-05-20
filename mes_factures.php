<?php
session_start();
include("config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'client') {
    header("Location: login.php?redirect=mes_factures.php");
    exit;
}

$clientName = !empty($_SESSION['name']) ? $_SESSION['name'] : $_SESSION['user'];
$clientEmail = !empty($_SESSION['email']) ? $_SESSION['email'] : $_SESSION['user'];
ensureClientExists($conn, $clientName, $clientEmail);

$sql = "SELECT f.*, c.nom,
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
        JOIN clients c ON f.client_id = c.id
        WHERE c.email = '" . $conn->real_escape_string($clientEmail) . "'";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Mes factures - Hotel Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="admin-container">
    <h2 style="text-align:center;" class="admin-title">Mes factures</h2>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="admin-cards">
            <?php while ($row = $result->fetch_assoc()): 
                $total_calcule = ($row['nb_jours'] ?? 1) * ($row['prix_chambre'] ?? $row['montant']);
            ?>
            <div class="admin-card" style="padding:0;">
                <?php if (!empty($row['chambre_image'])): ?>
                    <img src="images/<?php echo htmlspecialchars($row['chambre_image']); ?>" alt="Chambre" style="width:100%; height:140px; object-fit:cover; border-radius:8px 8px 0 0; margin-bottom:10px;">
                    <span class="badge badge-poste"><?php echo htmlspecialchars($row['chambre_nom']); ?></span>
                <?php endif; ?>
                <div style="padding:10px;">
                <h3><?php echo "Facture N°: #" . str_pad($row['id'], 5, "0", STR_PAD_LEFT); ?></h3>
                <div style="font-weight:bold; margin-top:10px; font-size:2rem !important;">montant : <span><?php echo number_format($total_calcule, 2); ?> DH</span></div>
                <span class="badge badge-money">Détails :  <?php echo number_format($row['prix_chambre'] ?? 0, 2); ?> DH <span style="font-weight:bold; color:red">x</span> <?php echo $row['nb_jours'] ?? 1; ?> jours </span><br>
                date : <span class="badge badge-date"><?php echo $row['date_facture']; ?></span><br>
                statut : <span class="badge <?php echo ($row['statut'] === 'Payée' ? 'badge-paid' : ($row['statut'] === 'En attente' ? 'badge-pending' : 'badge-cancelled')); ?>"><?php echo $row['statut']; ?></span>
                    </div>  
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>Aucune facture trouvée pour votre compte.</p>
    <?php endif; ?>
</div>

</body>
</html>