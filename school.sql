Create database if not exists Universite;

use Universite;

CREATE TABLE
    if not exists Utilisateurs (
        id INT PRIMARY KEY AUTO_INCREMENT,
        username VARCHAR(50) NOT NULL,        
        grade ENUM ('professeur', 'etudiant') NOT NULL,
        email VARCHAR(255) NOT NULL UNIQUE,
        profil VARCHAR(255) NOT NULL,
        create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

CREATE TABLE
    if not exists Seance (
        id INT PRIMARY KEY AUTO_INCREMENT,
        date_seance DATE NOT NULL,
        heure_debut TIME NOT NULL,
        heure_fin TIME NOT NULL,
        qr_code VARCHAR(255) NOT NULL,
        create_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
    );

CREATE TABLE
    if not exists Presence (
        id INT PRIMARY KEY AUTO_INCREMENT,
        statut ENUM ('present', 'absent') DEFAULT 'absent',
        utilisateur_id INT NOT NULL,
        seance_id INT NOT NULL,
        date_validation TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (utilisateur_id) REFERENCES Utilisateurs (id) ON DELETE CASCADE,
        FOREIGN KEY (seance_id) REFERENCES Seance (id) ON DELETE CASCADE
    );