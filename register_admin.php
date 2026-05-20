<?php
session_start();
include "config/db.php";

if (isset($_POST['register'])) {
    $user = trim($_POST['username']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $pass = md5($_POST['password']);

    $check = $conn->query("SELECT * FROM users WHERE username='$user' OR email='$email'");
    if ($check->num_rows > 0) {
        $_SESSION['warning'] = 'Un compte existe peut-être déjà. Tentez de vous connecter.';
        header("Location: login.php");
        exit;
    } else {
        $sql = "INSERT INTO users (username, password, role, name, email) VALUES ('$user', '$pass', 'admin', '$name', '$email')";
        if ($conn->query($sql)) {
            $_SESSION['user'] = $user;
            $_SESSION['role'] = 'admin';
            $_SESSION['name'] = $name;
            $_SESSION['email'] = $email;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Erreur lors de l'inscription admin.";
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Inscription admin - Hotel Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="admin-container">

<h2 class="admin-title" style="text-align:center;">Inscription administrateur</h2>

<?php if(isset($error)): ?>
    <div style="color:red; text-align:center; margin-bottom:15px;"><?php echo $error; ?></div>
<?php endif; ?>

<form method="POST" style="margin:auto;">
    <input name="name" placeholder="Nom complet" required><br>
    <input name="email" type="email" placeholder="Email" required><br>
    <input name="username" placeholder="Nom d'utilisateur" required><br>
    <input name="password" type="password" placeholder="Mot de passe" required><br>
    <button name="register" class="btn-add">S'inscrire en tant qu'admin</button>
</form>

<p style="text-align:center; margin-top:15px;">
    Vous êtes client ? <a href="register.php">Inscription client</a>
</p>

</div>

</body>
</html>