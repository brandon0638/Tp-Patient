DROP DATABASE IF EXISTS patient;
CREATE DATABASE patient;

use patient;

CREATE TABLE patient (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    date_naissance DATE,
    sexe VARCHAR(20),
    adresse VARCHAR(255),
    telephone VARCHAR(30)
);


INSERT INTO patient (nom, prenom, date_naissance, sexe, adresse, telephone) VALUES
('RAKOTO', 'Jean', '1998-05-12', 'Homme', 'Antananarivo', '0341234567'),
('RABE', 'Marie', '2001-09-20', 'Femme', 'Ambohimangakely', '0327654321'),
('RANDRIA', 'Paul', '1995-02-15', 'Homme', 'Anosizato', '0339876543'),
('ANDRIANINA', 'Sarah', '2003-11-08', 'Femme', 'Andoharanofotsy', '0345566778');