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




CREATE TABLE IF NOT EXISTS medecin (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    prenom VARCHAR(100) NOT NULL,
    specialite VARCHAR(100),
    telephone VARCHAR(30),
    email VARCHAR(150)
);


CREATE TABLE IF NOT EXISTS etablissement (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nom VARCHAR(150) NOT NULL,
    adresse VARCHAR(255),
    telephone VARCHAR(30)
);


CREATE TABLE IF NOT EXISTS consultation (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_patient INT NOT NULL,
    id_medecin INT NOT NULL,
    id_etablissement INT NOT NULL,
    date_consultation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    temperature DECIMAL(4,1),
    tension_systolique INT,
    tension_diastolique INT,
    poids DECIMAL(5,2),
    pouls INT,
    FOREIGN KEY (id_patient) REFERENCES patient(id),
    FOREIGN KEY (id_medecin) REFERENCES medecin(id),
    FOREIGN KEY (id_etablissement) REFERENCES etablissement(id)
);


CREATE TABLE IF NOT EXISTS ordonnance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_consultation INT NOT NULL UNIQUE,
    date_creation DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (id_consultation) REFERENCES consultation(id)
);

CREATE TABLE IF NOT EXISTS ligne_ordonnance (
    id INT PRIMARY KEY AUTO_INCREMENT,
    id_ordonnance INT NOT NULL,
    medicament VARCHAR(150) NOT NULL,
    posologie VARCHAR(255) NOT NULL,
    duree VARCHAR(100) NOT NULL,
    frequence VARCHAR(100) NOT NULL,
    FOREIGN KEY (id_ordonnance) REFERENCES ordonnance(id) ON DELETE CASCADE
);



USE patient;

CREATE TABLE IF NOT EXISTS utilisateur (
    id INT PRIMARY KEY AUTO_INCREMENT,
    email VARCHAR(150) NOT NULL UNIQUE,
    mot_de_passe_hash VARCHAR(255) NOT NULL,
    role VARCHAR(20) NOT NULL,
    id_medecin INT UNIQUE,
    id_patient INT UNIQUE,
    FOREIGN KEY (id_medecin) REFERENCES medecin(id),
    FOREIGN KEY (id_patient) REFERENCES patient(id),
    CHECK ((role = 'MEDECIN' AND id_medecin IS NOT NULL AND id_patient IS NULL) OR (role = 'PATIENT' AND id_patient IS NOT NULL AND id_medecin IS NULL))
);




INSERT INTO medecin (nom, prenom, specialite, telephone, email) VALUES
('RAKOTO', 'Hery', 'Cardiologie', '0341234567', 'hery.rakoto@gmail.com'),
('RABE', 'Mialy', 'Pédiatrie', '0342345678', 'mialy.rabe@gmail.com'),
('RANDRIA', 'Tiana', 'Médecine générale', '0343456789', 'tiana.randria@gmail.com');



INSERT INTO etablissement (nom, adresse, telephone) VALUES
('Clinique Saint Jean', 'Analamahitsy, Antananarivo', '0202212345'),
('Centre Médical Ankadifotsy', 'Ankadifotsy, Antananarivo', '0202223456'),
('Hôpital Universitaire', 'Ampefiloha, Antananarivo', '0202234567');




INSERT INTO utilisateur (email, mot_de_passe_hash, role, id_medecin, id_patient) VALUES
('hery.rakoto@gmail.com','HASH_BCRYPT_MEDECIN','MEDECIN',1,NULL),
('patient.jean@gmail.com','HASH_BCRYPT_PATIENT','PATIENT',NULL,1);



SELECT email,LENGTH(mot_de_passe_hash) AS longueur, LEFT(mot_de_passe_hash, 7) AS debut_hash FROM utilisateur;



UPDATE utilisateur
SET mot_de_passe_hash = CASE
    WHEN email = 'hery.rakoto@gmail.com'
        THEN '$2a$12$NCkdu0LrBue6/iw2V86BROF3TgVBZmjVEB4KUXFHkNzJbo0Eph7zq'
    WHEN email = 'patient.jean@gmail.com'
        THEN '$2a$12$By3S2t5p674clxWTtOle4urSNFUUgyEfLWhGzG54winn36dTPtDHW'
END
WHERE email IN (
    'hery.rakoto@gmail.com',
    'patient.jean@gmail.com'
);