<?php
// Handles client registration
session_start();
include "config/db.php";

$redirectUrl = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

if (isset($_POST['register'])) {
    $user = trim($_POST['username']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $telephone = trim($_POST['telephone'] ?? '');
    $nationalite = trim($_POST['nationalite'] ?? '');
    $pass = md5($_POST['password']);
    $photo = '';

    // Traitement du upload de photo (optionnel)
    if (!empty($_FILES['photo']['name'])) {
        $allowed = array('jpg', 'jpeg', 'png', 'gif');
        $filename = $_FILES['photo']['name'];
        $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
        
        if (in_array($ext, $allowed)) {
            $new_filename = 'client_' . time() . '_' . uniqid() . '.' . $ext;
            $upload_path = 'images/' . $new_filename;
            
            if (move_uploaded_file($_FILES['photo']['tmp_name'], $upload_path)) {
                $photo = $new_filename;
            }
        }
    }

    $userEsc = $conn->real_escape_string($user);
    $nameEsc = $conn->real_escape_string($name);
    $emailEsc = $conn->real_escape_string($email);
    $nationaliteEsc = $conn->real_escape_string($nationalite);
    $photoEsc = $conn->real_escape_string($photo);

    $sql = "INSERT INTO users (username, password, role, name, email, nationalite, photo) VALUES ('$userEsc', '$pass', 'client', '$nameEsc', '$emailEsc', '$nationaliteEsc', '$photoEsc')";
    if ($conn->query($sql)) {
        ensureClientExists($conn, $name, $email, $telephone, $nationalite);
        $_SESSION['user'] = $user;
        $_SESSION['role'] = 'client';
        $_SESSION['name'] = $name;
        $_SESSION['email'] = $email;
        $_SESSION['nationalite'] = $nationalite;
        header("Location: $redirectUrl");
        exit;
    } else {
        $error = "Erreur lors de l'inscription.";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inscription - Hotel Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="admin-container">

<h2 class="admin-title" style="text-align:center;">Créer un compte</h2>

<?php if(isset($error)): ?>
    <div style="color:red; text-align:center; margin-bottom:15px;"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data" style="margin:auto;">
    <input name="name" placeholder="Nom complet" required><br>
    <input name="email" type="email" placeholder="Email" required><br>
    <input name="telephone" type="tel" placeholder="Téléphone" required><br>
    <input name="nationalite" placeholder="Nationalité" required><br>
    <input name="username" placeholder="Nom d'utilisateur" required><br>
    <input name="password" type="password" placeholder="Mot de passe" required><br>
    <input name="photo" type="file" accept="image/*" placeholder="Photo de profil (optionnel)"><br>
    <button name="register" class="btn-add">S'inscrire</button>
</form>

<p style="text-align:center; margin-top:15px;">
    Déjà un compte ? <a href="login.php">Connectez-vous ici</a>
</p>
<p style="text-align:center; margin-top:8px;">
    Vous êtes administrateur ? <a href="register_admin.php">Inscrivez-vous ici</a>
</p>

</div>

</body>
</html>
