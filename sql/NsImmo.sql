drop database if exists NsImmo ; 
create database NsImmo; 
use NsImmo;

-- Table Client
CREATE TABLE IF NOT EXISTS Client (
    idclient INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(50) UNIQUE NOT NULL,
    adresse TEXT NOT NULL
);

-- Table Proprietaire
CREATE TABLE IF NOT EXISTS Proprietaire (
    idproprio INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(50) UNIQUE NOT NULL,
    adresse TEXT NOT NULL
);

-- Table Appartement
CREATE TABLE IF NOT EXISTS Appartement (
    idappart INT AUTO_INCREMENT PRIMARY KEY,
    adresse TEXT NOT NULL,
    surface DECIMAL(10, 2) NOT NULL,
    designation VARCHAR(50) NOT NULL,
    idproprio INT NOT NULL,
    FOREIGN KEY (idproprio) REFERENCES Proprietaire(idproprio) ON DELETE CASCADE
);

-- Table Location
CREATE TABLE IF NOT EXISTS Location (
    idlocation INT AUTO_INCREMENT PRIMARY KEY,
    dateDebut DATE NOT NULL,
    dateFin DATE,
    description TEXT,
    idappart INT NOT NULL,
    idclient INT NOT NULL,
    FOREIGN KEY (idappart) REFERENCES Appartement(idappart) ON DELETE CASCADE,
    FOREIGN KEY (idclient) REFERENCES Client(idclient) ON DELETE CASCADE
);

-- Table Utilisateur
CREATE TABLE IF NOT EXISTS Utilisateur (
    idutilisateur INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(50) UNIQUE NOT NULL,
    mdp VARCHAR(255) NOT NULL,
    role ENUM('admin', 'agent', 'client') DEFAULT 'client',
    date_creation DATETIME DEFAULT CURRENT_TIMESTAMP
);

-- Insertion des utilisateurs
INSERT INTO Utilisateur (nom, prenom, email, mdp, role) 
VALUES ("aylan", "saadi", "a@gmail.com", "azerty", "admin");

INSERT INTO Utilisateur (nom, prenom, email, mdp, role) 
VALUES ("ilyes", "saadi", "i@gmail.com", "azerty", "agent");

INSERT INTO Utilisateur (nom, prenom, email, mdp, role) 
VALUES ("nina", "saadi", "k@gmail.com", "azerty", "agent");



