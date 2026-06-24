CREATE DATABASE IF NOT EXISTS `smartstage` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `smartstage`;

-- 1. Table Mère : user (Pour l'authentification)
CREATE TABLE `user` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) UNIQUE NOT NULL,
  `password` VARCHAR(255) NOT NULL,
  `role` ENUM('admin', 'etudiant', 'entreprise', 'superviseur') NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB;

-- 2. Table Enfant : etudiant
CREATE TABLE `etudiant` (
  `user_id` INT PRIMARY KEY,
  `prenom` VARCHAR(100) NOT NULL,
  `telephone` VARCHAR(20) NULL,
  `filiere` VARCHAR(150) NOT NULL,
  `niveau_etude` VARCHAR(100) NOT NULL,
  `cv` VARCHAR(255) NULL,
  `photo` VARCHAR(255) NULL,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 3. Table Enfant : entreprise
CREATE TABLE `entreprise` (
  `user_id` INT PRIMARY KEY,
  `secteur_activite` VARCHAR(150) NOT NULL,
  `adresse` TEXT NOT NULL,
  `telephone` VARCHAR(20) NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 4. Table Enfant : superviseur
CREATE TABLE `superviseur` (
  `user_id` INT PRIMARY KEY,
  `prenom` VARCHAR(100) NOT NULL,
  FOREIGN KEY (`user_id`) REFERENCES `user`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 5. Table : competence
CREATE TABLE `competence` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `nom` VARCHAR(100) UNIQUE NOT NULL
) ENGINE=InnoDB;

-- 6. Table : offre_stage
CREATE TABLE `offre_stage` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `entreprise_id` INT NOT NULL,
  `titre` VARCHAR(200) NOT NULL,
  `description` TEXT NOT NULL,
  `duree` VARCHAR(50) NOT NULL,
  `date_debut` DATE NOT NULL,
  `date_fin` DATE NOT NULL,
  `statut` ENUM('actif', 'archive') DEFAULT 'actif',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`entreprise_id`) REFERENCES `entreprise`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 7. Pivot : competence_etudiant
CREATE TABLE `competence_etudiant` (
  `etudiant_id` INT NOT NULL,
  `competence_id` INT NOT NULL,
  PRIMARY KEY (`etudiant_id`, `competence_id`),
  FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`competence_id`) REFERENCES `competence`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 8. Pivot : competence_offre
CREATE TABLE `competence_offre` (
  `offre_id` INT NOT NULL,
  `competence_id` INT NOT NULL,
  PRIMARY KEY (`offre_id`, `competence_id`),
  FOREIGN KEY (`offre_id`) REFERENCES `offre_stage`(`id`) ON DELETE CASCADE,
  FOREIGN KEY (`competence_id`) REFERENCES `competence`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;

-- 9. Table : candidature
CREATE TABLE `candidature` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `etudiant_id` INT NOT NULL,
  `offre_id` INT NOT NULL,
  `statut` ENUM('En attente', 'Acceptée', 'Refusée') DEFAULT 'En attente',
  `date_candidature` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (`etudiant_id`) REFERENCES `etudiant`(`user_id`) ON DELETE CASCADE,
  FOREIGN KEY (`offre_id`) REFERENCES `offre_stage`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB;
-- 1. Création de la table des Offres de Stage
CREATE TABLE IF NOT EXISTS offres (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entreprise_id INT NOT NULL,
    titre VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    technologies VARCHAR(255) NOT NULL, -- Ex: "React, Laravel, Node"
    lieu VARCHAR(255) NOT NULL,        -- Ex: "Safi (Hybride)"
    date_publication TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (entreprise_id) REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- 2. Création de la table des Candidatures (Pour éviter la prochaine erreur)
CREATE TABLE IF NOT EXISTS candidatures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    offre_id INT NOT NULL,
    etudiant_id INT NOT NULL,
    statut ENUM('en_attente', 'accepte', 'refuse') DEFAULT 'en_attente',
    date_candidature TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (offre_id) REFERENCES offres(id) ON DELETE CASCADE,
    FOREIGN KEY (etudiant_id) REFERENCES user(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insérer des compétences par défaut
INSERT INTO `competence` (`nom`) VALUES ('PHP'), ('Java'), ('Python'), ('SQL'), ('HTML/CSS'), ('JavaScript'), ('Laravel'), ('React.js');

-- Insérer un Admin par défaut (password: admin123)
INSERT INTO `user` (`nom`, `email`, `password`, `role`) VALUES ('Anass Admin', 'admin@smartstage.ma', '$2y$10$XmZ2XgO9VvL2XkE8B9m8Oux36pXU6wHh2P8.hFpExvOJy9A1b2c3d', 'admin');

