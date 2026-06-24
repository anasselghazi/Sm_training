<?php

require_once 'User.php';

class Etudiant extends User {
    private $prenom;
    private $filiere;
    private $niveau_etude;

    // Inscription Étudiant avec Héritage de Table
    public function register($nom, $prenom, $email, $password, $filiere, $niveau_etude) {
        try {
            // Début de la transaction bach hta haja ma t'tkhwreq
            $this->pdo->beginTransaction();

            // 1. Insertion dans la table Mère (user)
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $stmtUser = $this->pdo->prepare("INSERT INTO user (nom, email, password, role) VALUES (?, ?, ?, 'etudiant')");
            $stmtUser->execute([$nom, $email, $hashedPassword]);
            
            // Récupérer l'ID généré par la table user
            $userId = $this->pdo->lastInsertId();

            // 2. Insertion dans la table Enfant (etudiant)
            $stmtEtudiant = $this->pdo->prepare("INSERT INTO etudiant (user_id, prenom, filiere, niveau_etude) VALUES (?, ?, ?, ?)");
            $stmtEtudiant->execute([$userId, $prenom, $filiere, $niveau_etude]);

            // Si tout est bon, on valide la transaction
            $this->pdo->commit();
            return true;
            
        } catch (Exception $e) {
            
            $this->pdo->rollBack();
            return "Erreur d'inscription : " . $e->getMessage();
        }
    }
}