create or replace database patient;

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