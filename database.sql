CREATE DATABASE IF NOT EXISTS tp_php CHARACTER SET utf8mb4;
USE tp_php;

CREATE TABLE IF NOT EXISTS etudiants (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50) NOT NULL,
    prenom VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    filiere VARCHAR(50) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT IGNORE INTO etudiants (nom, prenom, email, filiere) VALUES
('El Amrani', 'Salma', 'salma.elamrani@example.test', 'Développement web'),
('Benali', 'Youssef', 'youssef.benali@example.test', 'Réseaux et télécoms'),
('Berrada', 'Imane', 'imane.berrada@example.test', 'Data science'),
('Tazi', 'Amine', 'amine.tazi@example.test', 'Génie logiciel'),
('Alaoui', 'Khadija', 'khadija.alaoui@example.test', 'Cybersécurité'),
('Chraibi', 'Omar', 'omar.chraibi@example.test', 'Systèmes embarqués');