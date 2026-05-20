<?php
// Lists and manages all hotel reservations (Admin/Personnel)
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
    <title>Reservations - Hotel Admin</title>
    <link rel="stylesheet" href="../style.css">
    <style>
        /* ===== PAGE RESERVATIONS - BOOKING.COM STYLE ===== */
        .res-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 24px;
            margin-top: 30px;
        }

        .res-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(0,0,0,0.10);
            transition: transform 0.25s, box-shadow 0.25s;
            display: flex;
            flex-direction: column;
        }

        .res-card:hover {
            transform: translateY(-6px);
            box-shadow: 0 12px 32px rgba(0,0,0,0.15);
        }

        /* Image wrapper */
        .res-card-img {
            position: relative;
            height: 190px;
            overflow: hidden;
        }

        .res-card-img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .res-card-img .no-img {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, #003580, #0071c2);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 48px;
        }

        /* Status badge on image */
        .res-status-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 5px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.4px;
        }

        .res-status-badge.confirmed {
            background: #008009;
            color: white;
        }

        .res-status-badge.pending {
            background: #f0a500;
            color: white;
        }

        /* Reservation ID badge */
        .res-id-badge {
            position: absolute;
            top: 12px;
            right: 12px;
            background: rgba(0,0,0,0.55);
            color: white;
            font-size: 11px;
            padding: 4px 9px;
            border-radius: 20px;
            backdrop-filter: blur(4px);
        }

        /* Card body */
        .res-card-body {
            padding: 16px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .res-room-name {
            font-size: 1rem;
            font-weight: 700;
            color: #1a1a2e;
            margin-bottom: 2px;
        }

        .res-client-name {
            font-size: 17px;
            font-weight: 600;
            color: white;
            background-color: #34aa52ff;
            border-radius: 8px;
            padding: 8px;
            width: fit-content;
        }

        .res-info-row {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 13px;
            color: #555;
        }

        .res-info-row span.icon {
            font-size: 15px;
        }

        .res-divider {
            border: none;
            border-top: 1px solid #eee;
            margin: 8px 0;
        }

        /* Actions */
        .res-actions {
            margin-top: auto;
            padding-top: 12px;
            display: flex;
            gap: 8px;
        }

        .res-btn {
            flex: 1;
            padding: 9px 0;
            border: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: background 0.2s, transform 0.15s;
            text-align: center;
            text-decoration: none;
            display: inline-block;
        }

        .res-btn:hover {
            transform: scale(1.03);
        }

        .res-btn-confirm {
            background: #003580;
            color: white;
        }

        .res-btn-confirm:hover {
            background: #00276b;
        }

        .res-btn-cancel {
            background: #fff0f0;
            color: #cc0000;
            border: 1px solid #ffcccc;
        }

        .res-btn-cancel:hover {
            background: #ffe0e0;
        }

        /* Persons pill */
        .res-persons-pill {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: #eef4ff;
            color: #003580;
            border-radius: 20px;
            padding: 3px 10px;
            font-size: 12px;
            font-weight: 600;
        }
    </style>
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="admin-container">

<h2 style="text-align:center;" class="admin-title">Gestion des réservations</h2>

<div class="res-grid">

<?php
$sql = "SELECT r.*, c.nom as chambre_nom, c.image as chambre_image
        FROM reservations r
        JOIN chambres c ON r.chambre_id = c.id
        ORDER BY r.created_at DESC";

$result = $conn->query($sql);

while($row = $result->fetch_assoc()):
    $isConfirmed = ($row['statut'] === 'Confirmée');
    $nb = (int)($row['nombre_personnes'] ?? 1);
?>

<div class="res-card">

    <!-- Image -->
    <div class="res-card-img">
        <?php if (!empty($row['chambre_image'])): ?>
            <img src="../images/<?php echo htmlspecialchars($row['chambre_image']); ?>" alt="<?php echo htmlspecialchars($row['chambre_nom']); ?>">
        <?php else: ?>
            <div class="no-img">🛏️</div>
        <?php endif; ?>

        <span class="res-status-badge <?php echo $isConfirmed ? 'confirmed' : 'pending'; ?>">
            <?php echo $isConfirmed ? '✔ Confirmée' : '⏳ En attente'; ?>
        </span>
        <span class="res-id-badge">#<?php echo str_pad($row['id'], 4, '0', STR_PAD_LEFT); ?></span>
    </div>

    <!-- Body -->
    <div class="res-card-body">

        <div class="res-room-name"><?php echo htmlspecialchars($row['chambre_nom']); ?></div>
        <div class="res-client-name"><?php echo htmlspecialchars($row['nom_client']); ?></div>

        <div class="res-info-row">
            <span class="icon"></span>
            <span><?php echo htmlspecialchars($row['email']); ?></span>
        </div>

        <hr class="res-divider">

        <div class="res-info-row">
            <span class="icon"></span>
            <span><strong><?php echo $row['date_arrivee']; ?></strong> → <strong><?php echo $row['date_depart']; ?></strong></span>
        </div>

        <div>
            <span class="res-persons-pill">
                👥 <?php echo $nb; ?> personne<?php echo $nb > 1 ? 's' : ''; ?>
            </span>
        </div>

        <!-- Buttons -->
        <div class="res-actions">
            <?php if (!$isConfirmed): ?>
            <a href="confirmer_reservation.php?id=<?php echo $row['id']; ?>" class="res-btn res-btn-confirm">✔ Confirmer</a>
            <?php endif; ?>
            <a href="supprimer_reservation.php?id=<?php echo $row['id']; ?>" class="res-btn res-btn-cancel">✕ Annuler</a>
        </div>

    </div>
</div>

<?php endwhile; ?>

</div>
</div>

</body>
</html>
