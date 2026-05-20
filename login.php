<?php
// Handles authentication for admin, personnel and clients
session_start();
include "config/db.php";

$redirectUrl = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

if (isset($_POST['login'])) {
    $user = trim($_POST['username']);
    $pass = md5($_POST['password']);

    $sql = "SELECT * FROM users WHERE (username='$user' OR email='$user') AND password='$pass'";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $role = !empty($row['role']) ? $row['role'] : 'client';
        if ($row['username'] === 'admin') {
            $role = 'admin';
        }

        $_SESSION['user'] = $row['username'];
        $_SESSION['role'] = $role;
        $_SESSION['name'] = !empty($row['name']) ? $row['name'] : $row['username'];
        $_SESSION['email'] = !empty($row['email']) ? $row['email'] : $row['username'];
        $_SESSION['nationalite'] = !empty($row['nationalite']) ? $row['nationalite'] : '';

        if ($role === 'client') {
            ensureClientExists($conn, $_SESSION['name'], $_SESSION['email'], '', $_SESSION['nationalite']);
            header("Location: $redirectUrl");
        } else {
            header("Location: dashboard.php");
        }
        exit;
    }

    $sql_personnel = "SELECT * FROM personnel WHERE username='$user' AND password='$pass'";
    $result_p = $conn->query($sql_personnel);
    
    if ($result_p->num_rows > 0) {
        $row_p = $result_p->fetch_assoc();
        $_SESSION['user'] = $user;
        $_SESSION['role'] = 'personnel';
        $_SESSION['name'] = $row_p['nom'];
        $_SESSION['poste'] = $row_p['poste'];
        header("Location: dashboard.php");
        exit;
    }

    echo "<div style='color:red; text-align:center; margin-top:10px;'>Nom d'utilisateur ou mot de passe incorrect</div>";
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - Hotel Booking</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<?php include("includes/navbar.php"); ?>

<div class="admin-container">

<h2 class="admin-title" style="text-align:center;">Connexion</h2>

<?php if(isset($_SESSION['warning'])): ?>
    <div style="color:orange; text-align:center; margin-bottom:15px;"><?php echo $_SESSION['warning']; unset($_SESSION['warning']); ?></div>
<?php endif; ?>

<form method="POST" style="margin:auto;">
    <input name="username" placeholder="Nom d'utilisateur ou email"><br>
    <input name="password" type="password" placeholder="Mot de passe"><br>
    <button name="login" class="btn-add">Login</button>
</form>

</div>

</body>
</html>