-- Ajouter la colonne photo à la table users
ALTER TABLE users ADD COLUMN photo VARCHAR(255) NULL DEFAULT '';
