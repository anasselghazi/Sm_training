<?php

require_once 'User.php';

class Entreprise extends User {

    // Inscription Entreprise avec Transaction SQL
    public function register($nom_entreprise, $secteur_activite, $adresse, $telephone, $email, $password) {
        try {
            $this->pdo->beginTransaction();

            // 1. Insertion f la table Mère (user)
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmtUser = $this->pdo->prepare("INSERT INTO user (nom, email, password, role) VALUES (?, ?, ?, 'entreprise')");
            $stmtUser->execute([$nom_entreprise, $email, $hashedPassword]);
            
            $userId = $this->pdo->lastInsertId();

            // 2. Insertion f la table Enfant (entreprise)
            $stmtEntreprise = $this->pdo->prepare("INSERT INTO entreprise (user_id, secteur_activite, adresse, telephone) VALUES (?, ?, ?, ?)");
            $stmtEntreprise->execute([$userId, $secteur_activite, $adresse, $telephone]);

            $this->pdo->commit();
            return true;
            
        } catch (Exception $e) {
            $this->pdo->rollBack();
            return "Erreur d'inscription Entreprise : " . $e->getMessage();
        }
    }
}