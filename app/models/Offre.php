<?php

class Offre {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // Insertion d'une nouvelle offre de stage
    public function create($entreprise_id, $titre, $description, $technologies, $lieu) {
        try {
            $stmt = $this->pdo->prepare("INSERT INTO offres (entreprise_id, titre, description, technologies, lieu) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$entreprise_id, $titre, $description, $technologies, $lieu]);
            return true;
        } catch (PDOException $e) {
            return "Erreur lors de la publication de l'offre : " . $e->getMessage();
        }
    }
    // Modifier une offre existente
public function update($id, $titre, $description, $technologies, $lieu) {
    try {
        $stmt = $this->pdo->prepare("UPDATE offres SET titre = ?, description = ?, technologies = ?, lieu = ? WHERE id = ?");
        $stmt->execute([$titre, $description, $technologies, $lieu, $id]);
        return true;
    } catch (PDOException $e) {
        return "Erreur lors de la modification : " . $e->getMessage();
    }
}

// Supprimer une offre
public function delete($id) {
    try {
        $stmt = $this->pdo->prepare("DELETE FROM offres WHERE id = ?");
        $stmt->execute([$id]);
        return true;
    } catch (PDOException $e) {
        return "Erreur lors de la suppression : " . $e->getMessage();
    }
}
}