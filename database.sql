-- Active: 1793880052381@@127.0.0.1@3307@ajax_registration
-- Base de données pour l'application de gestion de contacts
-- Créer la base de données

DROP DATABASE IF EXISTS contact_manager;
CREATE DATABASE IF NOT EXISTS contact_manager CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;

-- Utiliser la base de données
USE contact_manager;

-- Table des contacts
CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL UNIQUE,
    telephone VARCHAR(20),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;


-- Table catégories
CREATE TABLE IF NOT EXISTS categories (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL
) ENGINE = InnoDB DEFAULT CHARSET = utf8mb4 COLLATE = utf8mb4_unicode_ci;

-- Insertion de quelques catégories de test
INSERT INTO
    categories (nom)
VALUES
    ('Famille'),
    ('Amis'),
    ('Travail');

-- Insertion de quelques données de test
INSERT INTO
    contacts (nom, prenom, email, telephone)
VALUES (
        'Dupont',
        'Jean',
        'jean.dupont@email.com',
        '0601020304'
    ),
    (
        'Martin',
        'Sophie',
        'sophie.martin@email.com',
        '0612345678'
    ),
    (
        'Durand',
        'Pierre',
        'pierre.durand@email.com',
        '0623456789'
    );