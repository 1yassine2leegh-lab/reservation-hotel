<?php
// Modifies details of an existing client (Admin/Personnel)
session_start();
include("../config/db.php");

// Security check: Only admin and personnel allowed
if (!isset($_SESSION['user']) || !in_array($_SESSION['role'], ['admin', 'personnel'])) {
    header("Location: ../login.php");
    exit;
}

$id = $_GET['id'];
$res = $conn->query("SELECT * FROM clients WHERE id=$id");
$data = $res->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Modifier Client - Hotel Admin</title>
    <link rel="stylesheet" href="../style.css">
</head>
<body>

<?php include("../includes/navbar.php"); ?>

<div class="admin-container">

<h2 style="text-align:center;" class="admin-title">Modifier le client</h2>

<form method="POST">
    <input type="text" name="nom" value="<?php echo htmlspecialchars($data['nom']); ?>" required>
    <input type="email" name="email" value="<?php echo htmlspecialchars($data['email']); ?>" required>
    <input type="text" name="tel" value="<?php echo htmlspecialchars($data['telephone']); ?>">
    <input type="text" name="nationalite" value="<?php echo htmlspecialchars($data['nationalite'] ?? ''); ?>" placeholder="Nationalité" required>
    <button class="btn">Modifier</button>
</form>

</div>

<?php
if($_POST){
    $nomEsc = $conn->real_escape_string($_POST['nom']);
    $emailEsc = $conn->real_escape_string($_POST['email']);
    $telEsc = $conn->real_escape_string($_POST['tel']);
    $nationaliteEsc = $conn->real_escape_string($_POST['nationalite']);

    $conn->query("UPDATE clients SET 
        nom='$nomEsc',
        email='$emailEsc',
        telephone='$telEsc',
        nationalite='$nationaliteEsc'
        WHERE id=$id");
        
    header("Location: clients.php");
}
?>

</body>
</html>