<?php
// Establishes connection to the MySQL database
$conn = new mysqli("localhost", "root", "", "hotel_db");

if ($conn->connect_error) {
    die("Erreur connexion");
}

// Vérifie que la table users contient les colonnes nécessaires pour les rôles et les clients.
function ensureUsersSchema($conn) {
    $columns = [
        'role' => "ALTER TABLE users ADD COLUMN role VARCHAR(20) NOT NULL DEFAULT 'client'",
        'email' => "ALTER TABLE users ADD COLUMN email VARCHAR(100) NULL",
        'name' => "ALTER TABLE users ADD COLUMN name VARCHAR(100) NULL",
        'nationalite' => "ALTER TABLE users ADD COLUMN nationalite VARCHAR(100) NULL"
    ];

    foreach ($columns as $column => $alterQuery) {
        $result = $conn->query("SHOW COLUMNS FROM users LIKE '$column'");
        if ($result && $result->num_rows === 0) {
            $conn->query($alterQuery);
        }
    }
}

function ensureClientsSchema($conn) {
    $tables = $conn->query("SHOW TABLES LIKE 'clients'");
    if ($tables && $tables->num_rows > 0) {
        $result = $conn->query("SHOW COLUMNS FROM clients LIKE 'nationalite'");
        if ($result && $result->num_rows === 0) {
            $conn->query("ALTER TABLE clients ADD COLUMN nationalite VARCHAR(100) NULL");
        }
    }
}

function ensureClientExists($conn, $name, $email, $telephone = '', $nationalite = '') {
    if (empty($email)) {
        return;
    }

    $tables = $conn->query("SHOW TABLES LIKE 'clients'");
    if (!$tables || $tables->num_rows === 0) {
        return;
    }

    $emailEsc = $conn->real_escape_string($email);
    $check = $conn->query("SELECT id FROM clients WHERE email='$emailEsc' LIMIT 1");
    if ($check && $check->num_rows === 0) {
        $nameEsc = $conn->real_escape_string($name);
        $telephoneEsc = $conn->real_escape_string($telephone);
        $nationaliteEsc = $conn->real_escape_string($nationalite);
        $conn->query("INSERT INTO clients (nom, email, telephone, nationalite) VALUES ('$nameEsc', '$emailEsc', '$telephoneEsc', '$nationaliteEsc')");
    }
}

function ensureReservationsSchema($conn) {
    $tables = $conn->query("SHOW TABLES LIKE 'reservations'");
    if ($tables && $tables->num_rows > 0) {
        $result = $conn->query("SHOW COLUMNS FROM reservations LIKE 'nombre_personnes'");
        if ($result && $result->num_rows === 0) {
            $conn->query("ALTER TABLE reservations ADD COLUMN nombre_personnes INT NOT NULL DEFAULT 1");
        }
    }
}

if ($conn->query("SHOW TABLES LIKE 'users'")->num_rows > 0) {
    ensureUsersSchema($conn);
}
ensureClientsSchema($conn);
ensureReservationsSchema($conn);
?>