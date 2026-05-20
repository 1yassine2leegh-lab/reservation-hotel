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
        <a href="<?php echo $prefix; ?>index.php" class="<?= $current_page === 'index.php' ? 'active' : '' ?>">Accueil</a>
        <a href="<?php echo $prefix; ?>chambres.php" class="<?= $current_page === 'chambres.php' ? 'active' : '' ?>">Chambres</a>
        
        <?php if (isset($_SESSION['user'])): ?>
            <?php if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'personnel'])): ?>
                <a href="<?php echo $prefix; ?>admin/clients.php" class="<?= $current_page === 'clients.php' ? 'active' : '' ?>">Clients</a>
                <a href="<?php echo $prefix; ?>admin/reservations.php" class="<?= $current_page === 'reservations.php' ? 'active' : '' ?>">Réservations</a>
                <a href="<?php echo $prefix; ?>admin/factures.php" class="<?= $current_page === 'factures.php' ? 'active' : '' ?>">Factures</a>
                <a href="<?php echo $prefix; ?>dashboard.php" class="<?= $current_page === 'dashboard.php' ? 'active' : '' ?>">Dashboard</a>
            <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'client'): ?>
                <a href="<?php echo $prefix; ?>mes_factures.php" class="<?= $current_page === 'mes_factures.php' ? 'active' : '' ?>">Mes factures</a>
            <?php endif; ?>
            <a href="<?php echo $prefix; ?>logout.php" style="color:#ff4d4d;">Déconnexion</a>
        <?php else: ?>
            <a href="<?php echo $prefix; ?>login.php" class="<?= $current_page === 'login.php' ? 'active' : '' ?>">Connexion</a>
            <a href="<?php echo $prefix; ?>register.php" class="<?= $current_page === 'register.php' ? 'active' : '' ?>">Inscription</a>
        <?php endif; ?>
    </nav>
</header>
