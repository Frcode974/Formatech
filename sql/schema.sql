CREATE DATABASE IF NOT EXISTS formatech
  CHARACTER SET utf8mb4
  COLLATE utf8mb4_general_ci;

USE formatech;

-- Formations
CREATE TABLE IF NOT EXISTS formations (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(150) NOT NULL,
  abreviation VARCHAR(20) NOT NULL UNIQUE,
  duree_mois INT NOT NULL,
  niveau_rncp VARCHAR(50) NOT NULL,
  is_public TINYINT(1) NOT NULL DEFAULT 0,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Modules
CREATE TABLE IF NOT EXISTS modules (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(150) NOT NULL,
  duree_heures INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- Association Formation <-> Module (N-N)
CREATE TABLE IF NOT EXISTS formation_module (
  formation_id INT NOT NULL,
  module_id INT NOT NULL,
  PRIMARY KEY (formation_id, module_id),
  CONSTRAINT fk_fm_formation FOREIGN KEY (formation_id) REFERENCES formations(id) ON DELETE CASCADE,
  CONSTRAINT fk_fm_module FOREIGN KEY (module_id) REFERENCES modules(id) ON DELETE CASCADE
) ENGINE=InnoDB;

-- Salles (FP6 début)
CREATE TABLE IF NOT EXISTS salles (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(50) NOT NULL UNIQUE,
  batiment VARCHAR(50) NOT NULL,
  capacite INT NOT NULL,
  created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;