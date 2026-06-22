CREATE DATABASE IF NOT EXISTS atc_services
DEFAULT CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE atc_services;

DROP TABLE IF EXISTS reservation;
DROP TABLE IF EXISTS utilisateur;
DROP TABLE IF EXISTS vehicule;

CREATE TABLE utilisateur (
  id_utilisateur INT(11) NOT NULL AUTO_INCREMENT,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  mot_de_passe VARCHAR(255) NOT NULL,
  role ENUM('user','admin','chauffeur') NOT NULL DEFAULT 'user',
  PRIMARY KEY (id_utilisateur),
  UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE vehicule (
  id_vehicule INT(11) NOT NULL AUTO_INCREMENT,
  type VARCHAR(50) NOT NULL,
  nb_places TINYINT(4) NOT NULL,
  tarif_base_km DECIMAL(8,2) NOT NULL,
  tarif_base_heure DECIMAL(8,2) NOT NULL,
  PRIMARY KEY (id_vehicule),
  UNIQUE KEY type (type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE reservation (
  id_reservation INT(11) NOT NULL AUTO_INCREMENT,
  id_utilisateur INT(11) NOT NULL,
  id_vehicule INT(11) NOT NULL,
  nom VARCHAR(100) NOT NULL,
  prenom VARCHAR(100) NOT NULL,
  email VARCHAR(255) NOT NULL,
  telephone VARCHAR(30) NOT NULL,
  date_prise DATETIME NOT NULL,
  lieu_depart VARCHAR(255) NOT NULL,
  lieu_arrivee VARCHAR(255) NOT NULL,
  nb_passagers TINYINT(4) NOT NULL,
  commentaire TEXT DEFAULT NULL,
  statut ENUM('en_attente','confirme','annule') NOT NULL DEFAULT 'en_attente',
  id_chauffeur INT(11) DEFAULT NULL,
  PRIMARY KEY (id_reservation),
  KEY fk_res_veh (id_vehicule),
  KEY fk_res_user (id_utilisateur),
  KEY fk_res_chauffeur (id_chauffeur),
  CONSTRAINT fk_res_chauffeur FOREIGN KEY (id_chauffeur) REFERENCES utilisateur (id_utilisateur),
  CONSTRAINT fk_res_user FOREIGN KEY (id_utilisateur) REFERENCES utilisateur (id_utilisateur),
  CONSTRAINT fk_res_veh FOREIGN KEY (id_vehicule) REFERENCES vehicule (id_vehicule)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;