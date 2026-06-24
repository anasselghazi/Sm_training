<?php
// app/controllers/AuthController.php

require_once __DIR__ . '/../models/User.php';
require_once __DIR__ . '/../models/Etudiant.php';
require_once __DIR__ . '/../models/Entreprise.php';

class AuthController {
    private $pdo;

    public function __construct($pdo) {
        $this->pdo = $pdo;
    }

    // 1. Traitement du Login Unique
    public function handleLogin() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_login'])) {
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            if (!empty($email) && !empty($password)) {
                $user = User::login($this->pdo, $email, $password);
                if ($user) {
                    $_SESSION['user_id'] = $user['id'];
                    $_SESSION['nom'] = $user['nom'];
                    $_SESSION['role'] = $user['role'];

                    // Redirection selon le rôle
                    header("Location: views/" . $user['role'] . "/dashboard.php");
                    exit;
                } else {
                    return "Email ou mot de passe incorrect.";
                }
            } else {
                return "Veuillez remplir tous les champs.";
            }
        }
        return '';
    }

    // 2. Traitement d'inscription Étudiant
    public function handleRegister() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_register_etudiant'])) {
            $nom = trim($_POST['nom']);
            $prenom = trim($_POST['prenom']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];
            $filiere = trim($_POST['filiere']);
            $niveau_etude = trim($_POST['niveau_etude']);

            if (!empty($nom) && !empty($prenom) && !empty($email) && !empty($password) && !empty($filiere) && !empty($niveau_etude)) {
                $etudiantModel = new Etudiant($this->pdo);
                $result = $etudiantModel->register($nom, $prenom, $email, $password, $filiere, $niveau_etude);

                if ($result === true) {
                    return "Inscription réussie ! Vous pouvez maintenant vous connecter.";
                } else {
                    return $result;
                }
            } else {
                return "Veuillez remplir tous les champs.";
            }
        }
        return '';
    }

    // 3. Traitement d'inscription Entreprise (La méthode li naqsa)
    public function handleEntrepriseRegister() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action_register_entreprise'])) {
            $nom_entreprise = trim($_POST['nom_entreprise']);
            $secteur_activite = trim($_POST['secteur_activite']);
            $adresse = trim($_POST['adresse']);
            $telephone = trim($_POST['telephone']);
            $email = trim($_POST['email']);
            $password = $_POST['password'];

            if (!empty($nom_entreprise) && !empty($secteur_activite) && !empty($adresse) && !empty($telephone) && !empty($email) && !empty($password)) {
                $entrepriseModel = new Entreprise($this->pdo);
                $result = $entrepriseModel->register($nom_entreprise, $secteur_activite, $adresse, $telephone, $email, $password);

                if ($result === true) {
                    return "Compte Entreprise créé avec succès !";
                } else {
                    return $result;
                }
            } else {
                return "Veuillez remplir tous les champs.";
            }
        }
        return '';
    }
}