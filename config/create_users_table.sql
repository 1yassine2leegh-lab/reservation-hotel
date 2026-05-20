-- Création de la table users pour les administrateurs
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    password VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL DEFAULT 'client',
    name VARCHAR(100) NULL,
    email VARCHAR(100) NULL,
    nationalite VARCHAR(100) NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insertion d'un admin par défaut si nécessaire
-- INSERT INTO users (username, password, role) VALUES ('admin', MD5('1234'), 'admin');
