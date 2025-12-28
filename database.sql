-- Database Schema for Car Rental Management System

CREATE DATABASE IF NOT EXISTS location_voiture;
USE location_voiture;

-- Table: admins (NEW)
CREATE TABLE IF NOT EXISTS admins (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: voitures
CREATE TABLE IF NOT EXISTS voitures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    marque VARCHAR(50) NOT NULL,
    modele VARCHAR(50) NOT NULL,
    annee INT NOT NULL,
    prix_jour DECIMAL(10, 2) NOT NULL,
    statut ENUM('Disponible', 'Louée') DEFAULT 'Disponible',
    image VARCHAR(255) DEFAULT '',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: clients
CREATE TABLE IF NOT EXISTS clients (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(100) NOT NULL,
    telephone VARCHAR(20) NOT NULL,
    cin VARCHAR(20) NOT NULL UNIQUE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Table: locations
CREATE TABLE IF NOT EXISTS locations (
    id INT AUTO_INCREMENT PRIMARY KEY,
    voiture_id INT NOT NULL,
    client_id INT NOT NULL,
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    prix_total DECIMAL(10, 2) NOT NULL,
    statut ENUM('En cours', 'Terminée', 'Annulée') DEFAULT 'En cours',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (voiture_id) REFERENCES voitures(id) ON DELETE CASCADE,
    FOREIGN KEY (client_id) REFERENCES clients(id) ON DELETE CASCADE
);

-- Default Admin User (password: password)
-- Hash generated via password_hash('password', PASSWORD_DEFAULT)
INSERT INTO admins (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Basic Seeding (Optional)
INSERT INTO voitures (marque, modele, annee, prix_jour, statut) VALUES
('Toyota', 'Yaris', 2022, 30.00, 'Disponible'),
('Dacia', 'Logan', 2021, 25.00, 'Disponible'),
('Peugeot', '208', 2023, 35.00, 'Louée'),
('Renault', 'Clio 5', 2024, 40.00, 'Disponible');

INSERT INTO clients (nom, telephone, cin) VALUES
('Ahmed Benali', '0611223344', 'AB123456'),
('Sarah Mansouri', '0655667788', 'CD789012');
