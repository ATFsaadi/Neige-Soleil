drop database if exists ns ; 
create database ns; 
use ns;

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

-- Table Client (15 enregistrements)
INSERT INTO Client (nom, prenom, email, adresse) VALUES
('Dupont', 'Claire', 'claire.dupont@gmail.com', '12 Rue de la République, Paris, France'),
('Martin', 'Louis', 'louis.martin@gmail.com', '5 Avenue de l’Opéra, Lyon, France'),
('Durand', 'Julien', 'julien.durand@gmail.com', '22 Rue Victor Hugo, Marseille, France'),
('Bernard', 'Anne', 'anne.bernard@gmail.com', '8 Rue Lafayette, Toulouse, France'),
('Petit', 'Sophie', 'sophie.petit@gmail.com', '14 Boulevard Saint-Michel, Nice, France'),
('Moreau', 'Thomas', 'thomas.moreau@gmail.com', '3 Rue du Général Leclerc, Paris, France'),
('Benoit', 'Claire', 'claire.benoit@gmail.com', '11 Rue Jean Jaurès, Lille, France'),
('Leroy', 'Éric', 'eric.leroy@gmail.com', '7 Rue Nationale, Nantes, France'),
('Roux', 'Camille', 'camille.roux@gmail.com', '19 Rue de Metz, Strasbourg, France'),
('Faure', 'Lucas', 'lucas.faure@gmail.com', '25 Rue de Lyon, Bordeaux, France'),
('Benziane', 'Karim', 'karim.benziane@gmail.com', '10 Rue des Rosiers, Paris, France'),
('Aït Ahmed', 'Lamia', 'lamia.aitahmed@gmail.com', '6 Rue de l’Église, Lyon, France'),
('Cherifi', 'Sofia', 'sofia.cherifi@gmail.com', '14 Rue du Maréchal, Marseille, France'),
('Mammeri', 'Sami', 'sami.mammeri@gmail.com', '21 Rue Pasteur, Lille, France'),
('Aït Ouali', 'Meriem', 'meriem.aitouali@gmail.com', '3 Boulevard Carnot, Toulouse, France');

-- Table Proprietaire (15 enregistrements)
INSERT INTO Proprietaire (nom, prenom, email, adresse) VALUES
('Dupont', 'Pierre', 'pierre.dupont@gmail.com', '12 Rue de la République, Paris, France'),
('Martin', 'Marie', 'marie.martin@gmail.com', '5 Avenue de l’Opéra, Lyon, France'),
('Durand', 'Jean', 'jean.durand@gmail.com', '22 Rue Victor Hugo, Marseille, France'),
('Bernard', 'Lucie', 'lucie.bernard@gmail.com', '8 Rue Lafayette, Toulouse, France'),
('Petit', 'Antoine', 'antoine.petit@gmail.com', '14 Boulevard Saint-Michel, Nice, France'),
('Moreau', 'Claire', 'claire.moreau@gmail.com', '3 Rue du Général Leclerc, Paris, France'),
('Benoit', 'Éric', 'eric.benoit@gmail.com', '11 Rue Jean Jaurès, Lille, France'),
('Leroy', 'Sophie', 'sophie.leroy@gmail.com', '7 Rue Nationale, Nantes, France'),
('Roux', 'Julien', 'julien.roux@gmail.com', '19 Rue de Metz, Strasbourg, France'),
('Faure', 'Emma', 'emma.faure@gmail.com', '25 Rue de Lyon, Bordeaux, France'),
('Amrani', 'Ahmed', 'ahmed.amrani@gmail.com', '10 Rue des Rosiers, Paris, France'),
('Fellah', 'Imane', 'imane.fellah@gmail.com', '6 Rue de l’Église, Lyon, France'),
('Ziani', 'Omar', 'omar.ziani@gmail.com', '14 Rue du Maréchal, Marseille, France'),
('Benkirane', 'Rania', 'rania.benkirane@gmail.com', '21 Rue Pasteur, Lille, France'),
('Saidi', 'Noureddine', 'noureddine.saidi@gmail.com', '3 Boulevard Carnot, Toulouse, France');

-- Table Appartement (15 enregistrements)
INSERT INTO Appartement (adresse, surface, designation, idproprio) VALUES
('12 Rue de la République, Paris', 55.00, 'Appartement cosy', 1),
('5 Avenue de l’Opéra, Lyon', 80.50, 'Grand T2', 2),
('22 Rue Victor Hugo, Marseille', 65.25, 'Studio lumineux', 3),
('8 Rue Lafayette, Toulouse', 120.00, 'Appartement familial', 4),
('14 Boulevard Saint-Michel, Nice', 90.75, 'T3 moderne', 5),
('3 Rue du Général Leclerc, Paris', 45.50, 'Petit studio', 6),
('11 Rue Jean Jaurès, Lille', 110.00, 'T4 spacieux', 7),
('7 Rue Nationale, Nantes', 70.00, 'Appartement confortable', 8),
('19 Rue de Metz, Strasbourg', 95.00, 'T3 refait à neuf', 9),
('25 Rue de Lyon, Bordeaux', 60.00, 'Appartement charmant', 10),
('10 Rue des Rosiers, Paris', 75.00, 'Appartement moderne', 11),
('6 Rue de l’Église, Lyon', 85.50, 'T2 lumineux', 12),
('14 Rue du Maréchal, Marseille', 65.00, 'Studio pratique', 13),
('21 Rue Pasteur, Lille', 130.00, 'Grand T4', 14),
('3 Boulevard Carnot, Toulouse', 95.25, 'T3 moderne', 15);

-- Table Location (15 enregistrements)
INSERT INTO Location (dateDebut, dateFin, description, idappart, idclient) VALUES
('2025-01-05', '2025-03-05', 'Location courte durée', 1, 1),
('2025-02-10', '2025-06-10', 'Location meublée', 2, 2),
('2025-03-01', '2025-05-01', 'Location étudiant', 3, 3),
('2025-04-15', '2025-07-15', 'Location familiale', 4, 4),
('2025-05-20', '2025-09-20', 'Location saisonnière', 5, 5),
('2025-06-01', '2025-08-01', 'Location courte durée', 6, 6),
('2025-07-10', '2025-12-10', 'Location longue durée', 7, 7),
('2025-08-05', '2025-11-05', 'Location meublée', 8, 8),
('2025-09-01', '2026-01-01', 'Location annuelle', 9, 9),
('2025-10-10', '2026-02-10', 'Location temporaire', 10, 10),
('2025-11-01', '2026-03-01', 'Location courte durée', 11, 11),
('2025-11-15', '2026-04-15', 'Location meublée', 12, 12),
('2025-12-01', '2026-02-28', 'Location étudiant', 13, 13),
('2025-12-15', '2026-05-15', 'Location familiale', 14, 14),
('2026-01-01', '2026-06-01', 'Location saisonnière', 15, 15);

-- Table Utilisateur (15 enregistrements)
INSERT INTO Utilisateur (nom, prenom, email, mdp, role) VALUES
('Dupont', 'Claire', 'claire.dupont@gmail.com', 'mdp123', 'admin'),
('Martin', 'Louis', 'louis.martin@gmail.com', 'mdp123', 'agent'),
('Durand', 'Julien', 'julien.durand@gmail.com', 'mdp123', 'client'),
('Bernard', 'Anne', 'anne.bernard@gmail.com', 'mdp123', 'client'),
('Petit', 'Sophie', 'sophie.petit@gmail.com', 'mdp123', 'agent'),
('Moreau', 'Thomas', 'thomas.moreau@gmail.com', 'mdp123', 'client'),
('Benoit', 'Claire', 'claire.benoit@gmail.com', 'mdp123', 'admin'),
('Leroy', 'Éric', 'eric.leroy@gmail.com', 'mdp123', 'client'),
('Roux', 'Camille', 'camille.roux@gmail.com', 'mdp123', 'agent'),
('Faure', 'Lucas', 'lucas.faure@gmail.com', 'mdp123', 'client'),
('Benziane', 'Karim', 'karim.benziane@gmail.com', 'mdp123', 'client'),
('Aït Ahmed', 'Lamia', 'lamia.aitahmed@gmail.com', 'mdp123', 'agent'),
('Cherifi', 'Sofia', 'sofia.cherifi@gmail.com', 'mdp123', 'client'),
('Mammeri', 'Sami', 'sami.mammeri@gmail.com', 'mdp123', 'client'),
('Aït Ouali', 'Meriem', 'meriem.aitouali@gmail.com', 'mdp123', 'agent');

ALTER TABLE appartement ADD COLUMN image VARCHAR(255);



UPDATE Appartement SET image = 'images/biens/appart1.jpg' WHERE idappart = 1;
UPDATE Appartement SET image = 'images/biens/appart2.jpg' WHERE idappart = 2;
UPDATE Appartement SET image = 'images/biens/appart3.jpg' WHERE idappart = 3;
UPDATE Appartement SET image = 'images/biens/appart4.jpg' WHERE idappart = 4;
UPDATE Appartement SET image = 'images/biens/appart5.jpg' WHERE idappart = 5;
UPDATE Appartement SET image = 'images/biens/appart6.jpg' WHERE idappart = 6;
UPDATE Appartement SET image = 'images/biens/appart7.jpg' WHERE idappart = 7;
UPDATE Appartement SET image = 'images/biens/appart8.jpg' WHERE idappart = 8;
UPDATE Appartement SET image = 'images/biens/appart9.jpg' WHERE idappart = 9;
UPDATE Appartement SET image = 'images/biens/appart10.jpg' WHERE idappart = 10;
UPDATE Appartement SET image = 'images/biens/appart11.jpg' WHERE idappart = 11;
UPDATE Appartement SET image = 'images/biens/appart12.jpg' WHERE idappart = 12;
UPDATE Appartement SET image = 'images/biens/appart13.jpg' WHERE idappart = 13;
UPDATE Appartement SET image = 'images/biens/appart14.jpg' WHERE idappart = 14;
UPDATE Appartement SET image = 'images/biens/appart15.jpg' WHERE idappart = 15;

