<?php
// Header navigation bar component
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Détection du chemin de base et de la page actuelle
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$current_page = basename($_SERVER['PHP_SELF']);
$prefix = ($current_dir == 'admin') ? '../' : '';
?>

<header>
    <div class="logo">HotelBooking</div>
    <nav>
        <a href="<?php echo $prefix; ?>index.php" style="<?= $current_page === 'index.php' ? 'font-size: 13px; font-weight: bold' : '' ?>">Accueil</a>
        <a href="<?php echo $prefix; ?>chambres.php" style="<?= $current_page === 'chambres.php' ? 'font-size: 13px; font-weight: bold' : '' ?>">Chambres</a>
        
        <?php if (isset($_SESSION['user'])): ?>
            <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'personnel'])): ?>
                <a href="<?php echo $prefix; ?>admin/clients.php" style="<?= $current_page === 'clients.php' ? 'font-size: 13px; font-weight: bold;' : '' ?>">Clients</a>
                <a href="<?php echo $prefix; ?>admin/reservations.php" style="<?= $current_page === 'reservations.php' ? 'font-size: 13px; font-weight: bold' : '' ?>">Réservations</a>
                <a href="<?php echo $prefix; ?>admin/factures.php" style="<?= $current_page === 'factures.php' ? 'font-size: 13px; font-weight: bold' : '' ?>">Factures</a>
                <a href="<?php echo $prefix; ?>dashboard.php" style="<?= $current_page === 'dashboard.php' ? 'font-size: 13px; font-weight: bold' : '' ?>">Dashboard</a>
            <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'client'): ?>
                <a href="<?php echo $prefix; ?>mes_factures.php" style="<?= $current_page === 'mes_factures.php' ? 'font-size: 13px; font-weight: bold' : '' ?>">Mes factures</a>
            <?php endif; ?>
            <a href="<?php echo $prefix; ?>logout.php" style="color:#ff4d4d;">Déconnexion</a>
        <?php else: ?>
            <a href="<?php echo $prefix; ?>login.php" style="<?= $current_page === 'login.php' ? 'font-size: 13px; font-weight: bold' : '' ?>">Connexion</a>
            <a href="<?php echo $prefix; ?>register.php" style="<?= $current_page === 'register.php' ? 'font-size: 13px; font-weight: bold' : '' ?>">Inscription</a>
        <?php endif; ?>
    </nav>
</header>
