<?php
// Handles user room reservations
session_start();
include("config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'client') {
    $roomId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    header("Location: login.php?redirect=reservation.php?id=$roomId");
    exit;
}

$clientName = !empty($_SESSION['name']) ? $_SESSION['name'] : $_SESSION['user'];
$clientEmail = !empty($_SESSION['email']) ? $_SESSION['email'] : $_SESSION['user'];
ensureClientExists($conn, $clientName, $clientEmail);
$roomId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $arrivee = $_POST['arrivee'];
    $depart = $_POST['depart'];
    $chambre_id = (int)$_POST['chambre_id'];

    $sql = "INSERT INTO reservations (nom_client, email, date_arrivee, date_depart, chambre_id, statut)
            VALUES ('$clientName', '$clientEmail', '$arrivee', '$depart', '$chambre_id', 'En attente')";

    if ($conn->query($sql)) {
        $message = "<h3 style='color:#f39c12;'>Réservation enregistrée ⏳ (En attente de confirmation)</h3>";
    } else {
        $message = "<h3 style='color:red;'>Erreur lors de la réservation.</h3>";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Réservation - Hotel Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="admin-container">
    <h2>Réservation de chambre</h2>
    <?php echo $message; ?>
    <form method="POST">
        <input type="text" name="nom" value="<?php echo htmlspecialchars($clientName); ?>" readonly>
        <input type="email" name="email" value="<?php echo htmlspecialchars($clientEmail); ?>" readonly>
        <input type="date" name="arrivee" required>
        <input type="date" name="depart" required>

        <input type="hidden" name="chambre_id" value="<?php echo $roomId; ?>">

        <button type="submit">Demande de réservation</button>
    </form>
</div>

</body>
</html>