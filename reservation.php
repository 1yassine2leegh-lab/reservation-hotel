<?php
// Handles user room reservations
session_start();
include("config/db.php");

if (!isset($_SESSION['user']) || $_SESSION['role'] !== 'client') {
    $roomId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
    header("Location: login.php?redirect=reservation.php?id=$roomId");
    exit;
}

$clientName       = !empty($_SESSION['name'])       ? $_SESSION['name']       : $_SESSION['user'];
$clientEmail      = !empty($_SESSION['email'])      ? $_SESSION['email']      : '';
$clientNationalite = !empty($_SESSION['nationalite']) ? $_SESSION['nationalite'] : '';
ensureClientExists($conn, $clientName, $clientEmail, '', $clientNationalite);
$roomId = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$message = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $arrivee         = $_POST['arrivee'];
    $depart          = $_POST['depart'];
    $chambre_id      = (int)$_POST['chambre_id'];
    $nb_personnes    = max(1, (int)($_POST['nombre_personnes'] ?? 1));

    // Mise à jour de la nationalité si l'utilisateur l'a saisie
    if (!empty($_POST['nationalite'])) {
        $clientNationalite = trim($_POST['nationalite']);
        $_SESSION['nationalite'] = $clientNationalite;
        $natEsc  = $conn->real_escape_string($clientNationalite);
        $mailEsc = $conn->real_escape_string($clientEmail);
        $conn->query("UPDATE clients SET nationalite='$natEsc' WHERE email='$mailEsc'");
        $userEsc = $conn->real_escape_string($_SESSION['user']);
        $conn->query("UPDATE users SET nationalite='$natEsc' WHERE username='$userEsc'");
    }

    $sql = "INSERT INTO reservations (nom_client, email, date_arrivee, date_depart, chambre_id, nombre_personnes, statut)
            VALUES ('$clientName', '$clientEmail', '$arrivee', '$depart', '$chambre_id', '$nb_personnes', 'En attente')";

    if ($conn->query($sql)) {
        $message = "<h3 style='color:#f39c12; text-align:center;'>Réservation enregistrée ⏳ (En attente de confirmation)</h3>";
    } else {
        $message = "<h3 style='color:red; text-align:center;'>Erreur lors de la réservation.</h3>";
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
    <h2 style="text-align:center;">Réservation de chambre</h2>
    <?php echo $message; ?>
    <form method="POST" style="margin:auto;">
        <input type="text" name="nom" value="<?php echo htmlspecialchars($clientName); ?>" readonly placeholder="Nom complet">
        <input type="email" name="email" value="<?php echo htmlspecialchars($clientEmail); ?>" readonly placeholder="Email">
        <?php if (!empty($clientNationalite)): ?>
        <input type="text" name="nationalite" value="<?php echo htmlspecialchars($clientNationalite); ?>" readonly placeholder="Nationalité">
        <?php else: ?>
        <input type="text" name="nationalite" placeholder="Nationalité" required>
        <?php endif; ?>
        <input type="number" name="nombre_personnes" placeholder="Nombre de personnes" min="1" required>
        <input type="date" name="arrivee" required>
        <input type="date" name="depart" required>

        <input type="hidden" name="chambre_id" value="<?php echo $roomId; ?>">

        <button type="submit">Demande de réservation</button>
    </form>
</div>

</body>
</html>