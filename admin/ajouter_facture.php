<?php
// Adds a new invoice to the database (Admin/Personnel)
session_start();
include("../config/db.php");

// Security check: Only admin and personnel allowed
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['admin', 'personnel'])) {
    header("Location: ../login.php");
    exit;
}

if($_POST){
    $client_id = $_POST['client_id'];
    $date_facture = $_POST['date_facture'];
    $statut = $_POST['statut'];
    
    // Get client email and last reservation to calculate montant
    $client_result = $conn->query("SELECT email FROM clients WHERE id = '$client_id'");
    $client = $client_result->fetch_assoc();
    
    if($client){
        $res_query = "SELECT r.date_arrivee, r.date_depart, ch.prix 
                      FROM reservations r 
                      JOIN chambres ch ON r.chambre_id = ch.id 
                      WHERE r.email = '" . $client['email'] . "' 
                      ORDER BY r.created_at DESC LIMIT 1";
        $res_result = $conn->query($res_query);
        $reservation = $res_result->fetch_assoc();
        
        if($reservation){
            $date1 = new DateTime($reservation['date_arrivee']);
            $date2 = new DateTime($reservation['date_depart']);
            $nb_jours = $date2->diff($date1)->days;
            $montant = $nb_jours * $reservation['prix'];
            
            $conn->query("INSERT INTO factures (client_id, montant, date_facture, statut)
                          VALUES ('$client_id','$montant','$date_facture','$statut')");
        }
    }
    header("Location: factures.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Facture - Hotel Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="admin-container">

<h2 style="text-align:center;" class="admin-title">Ajouter une facture</h2>

<form method="POST">
    Client:
    <select name="client_id" required>
        <?php
        $clients = $conn->query("SELECT c.id, c.nom, u.name, u.username FROM clients c LEFT JOIN users u ON u.email = c.email");
        while($c = $clients->fetch_assoc()){
            $displayName = !empty($c['name']) ? $c['name'] : $c['nom'];
            if (empty($displayName) && !empty($c['username'])) {
                $displayName = $c['username'];
            }
            echo "<option value='".$c['id']."'>".htmlspecialchars($displayName)."</option>";
        }
        ?>
    </select>

    <input type="date" name="date_facture" value="<?php echo date('Y-m-d'); ?>" required>
    
    Statut:
    <select name="statut">
        <option value="En attente">En attente</option>
        <option value="Payée">Payée</option>
        <option value="Annulée">Annulée</option>
    </select>

    <button class="btn-add">Ajouter</button>
</form>

</div>

</body>
</html>
