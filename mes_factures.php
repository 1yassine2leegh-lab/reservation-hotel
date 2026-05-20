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

$sql = "SELECT f.*, c.nom FROM factures f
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
    <h2 class="admin-title">Mes factures</h2>

    <?php if ($result && $result->num_rows > 0): ?>
        <div class="admin-cards">
            <?php while ($row = $result->fetch_assoc()): ?>
            <div class="admin-card">
                <h3><?php echo "Facture N°: #" . str_pad($row['id'], 5, "0", STR_PAD_LEFT); ?></h3>
                montant : <span class="badge badge-money"><?php echo $row['montant']; ?> DH</span><br>
                date : <span class="badge badge-date"><?php echo $row['date_facture']; ?></span><br>
                statut : <span class="badge <?php echo ($row['statut'] === 'Payée' ? 'badge-paid' : ($row['statut'] === 'En attente' ? 'badge-pending' : 'badge-cancelled')); ?>"><?php echo $row['statut']; ?></span>
            </div>
            <?php endwhile; ?>
        </div>
    <?php else: ?>
        <p>Aucune facture trouvée pour votre compte.</p>
    <?php endif; ?>
</div>

</body>
</html>