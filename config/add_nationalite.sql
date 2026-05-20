-- Script pour ajouter la colonne nationalite aux tables users et clients
ALTER TABLE users ADD COLUMN nationalite VARCHAR(100) NULL;
ALTER TABLE clients ADD COLUMN nationalite VARCHAR(100) NULL;
