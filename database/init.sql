SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS iot_platform CHARACTER SET utf8mb4;
USE iot_platform;

CREATE TABLE location (
id INT PRIMARY KEY AUTO_INCREMENT,
Nom VARCHAR(50) NOT NULL ,
Adresse  VARCHAR(300) NOT NULL,
description TEXT NOT NULL
 );


CREATE TABLE Devices (
id INT PRIMARY KEY AUTO_INCREMENT,
NOM VARCHAR(50)NOT NULL  ,
Numero_de_serie VARCHAR(300)NOT NULL UNIQUE ,

Etat VARCHAR(20) NOT NULL DEFAULT 'Hors ligne'
CHECK (Etat IN ('Hors ligne', 'En maintenance', 'En ligne')),
location_id INT NOT NULL ,
FOREIGN KEY (location_id) REFERENCES location(id)
 );

CREATE TABLE Sensors (
id INT PRIMARY KEY AUTO_INCREMENT,
NOM VARCHAR(50) NOT NULL ,
Type VARCHAR(50) NOT NULL,
Unite_de_mesure VARCHAR(10) NOT NULL,
Devices_id INT NOT NULL ,
FOREIGN KEY (Devices_id) REFERENCES Devices(id));

CREATE TABLE Measurements (
id INT PRIMARY KEY AUTO_INCREMENT,
valeur_mesuree DECIMAL(10,2) NOT NULL ,
date_de_mesure DATETIME NOT NULL ,
capteur_id INT NOT NULL ,
FOREIGN KEY (capteur_id) REFERENCES Sensors(id));

CREATE TABLE groups_Devices(
id INT PRIMARY KEY AUTO_INCREMENT ,
Nom VARCHAR(50) ,
Description TEXT
);

CREATE TABLE groups_Membres_devices (
groups_id INT NOT NULL ,
Devices_id INT NOT NULL,
PRIMARY KEY (Devices_id, groups_id),
FOREIGN KEY (groups_id) REFERENCES groups_Devices(id) ,
FOREIGN KEY (Devices_id) REFERENCES Devices(id)

);

START TRANSACTION;
INSERT INTO location (Nom,Adresse,Description)
VALUES
('Salle A','Marrakech','Sall informatique'),
('Sall B','Casablanca','Salle de reunion'),
('Laboratoir','Rabat','Laboratoire IoT'),
('Bureau', 'Agadir','Bureau administratif'),
('Salle C','Fes','Salle de formation');

INSERT INTO Devices (NOM,Numero_de_serie,Etat,location_id)
VALUES
('Camera IP','SN001','En ligne','1'),
('Climatiseur','SN002','En ligne','1'),
('Routeur','SN003','Hors ligne','2'),
('Detecteur de fumée','SN004','En ligne','3'),
('Station météo','SN005','En maintenance','4');

INSERT INTO Sensors (NOM, Type, Unite_de_mesure, Devices_id)
VALUES
('Sensor Mouvement', 'Mouvement', 'bool', 1),
('Sensor Temperature', 'Temperature', '°C', 2),
('Sensor Humidite', 'Humidite', '%', 2),
('Sensor Debit', 'Debit', 'Mbps', 3),
('Sensor Fumee', 'Fumee', 'ppm', 4),
('Sensor Temperature Ext', 'Temperature', '°C', 5),
('Sensor Humidite Ext', 'Humidite', '%', 5),
('Sensor Pression', 'Pression', 'hPa', 5),
('Sensor Vent', 'Vitesse', 'km/h', 5);


INSERT INTO Measurements(valeur_mesuree, date_de_mesure, capteur_id)
VALUES
(1.00, '2026-12-14 08:00:00', 1),
(0.00, '2026-12-14 10:00:00', 1),
(1.00, '2026-12-14 12:00:00', 1),

(22.50, '2026-12-14 08:00:00', 2),
(25.30, '2026-12-14 10:00:00', 2),
(30.80, '2026-12-14 12:00:00', 2),
(32.50, '2026-12-14 14:00:00', 2),

(45.00, '2026-12-14 08:00:00', 3),
(55.00, '2026-12-14 10:00:00', 3),
(60.00, '2026-12-14 12:00:00', 3),

(95.50, '2026-12-13 08:00:00', 4),
(80.20, '2026-12-13 10:00:00', 4),
(75.30, '2026-12-13 12:00:00', 4),

(10.50, '2026-12-14 08:00:00', 5),
(15.20, '2026-12-14 10:00:00', 5),
(20.00, '2026-12-14 12:00:00', 5),

(18.50, '2026-12-13 08:00:00', 6),
(24.70, '2026-12-13 10:00:00', 6),
(33.40, '2026-12-13 12:00:00', 6),

(65.00, '2026-12-13 08:00:00', 7),
(70.00, '2026-12-13 10:00:00', 7),
(75.00, '2026-12-13 12:00:00', 7),

(1013.25, '2026-12-13 08:00:00', 8),
(1015.50, '2026-12-13 10:00:00', 8),
(1012.80, '2026-12-13 12:00:00', 8),

(15.50, '2026-12-13 08:00:00', 9),
(22.30, '2026-12-13 10:00:00', 9),
(35.00, '2026-12-13 12:00:00', 9);


INSERT INTO groups_Devices (Nom, Description)
VALUES
('Securite', 'Equipements de surveillance'),
('Climatisation', 'Gestion de temperature'),
('Reseau', 'Equipements de communication'),
('Environnement', 'Surveillance environnementale'),
('Prioritaire', 'Equipements importants'),
('Maintenance', 'Equipements a verifier');

INSERT INTO groups_Membres_devices(Devices_id, groups_id)
VALUES
(1, 1),
(1, 5),
(2, 2),
(2, 5),
(3, 3),
(3, 5),
(4, 1),
(4, 5),
(5, 4),
(5, 6);
COMMIT;
