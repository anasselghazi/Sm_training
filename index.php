<?php
// index.php (f root dyal smartstage/)
session_start();
require_once 'config/database.php';
require_once 'app/controllers/AuthController.php';

$authController = new AuthController($pdo);
$error = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action_login'])) {
        $error = $authController->handleLogin();
    } elseif (isset($_POST['action_register_etudiant'])) {
        $message = $authController->handleRegister();
    } elseif (isset($_POST['action_register_entreprise'])) {
        $message = $authController->handleEntrepriseRegister();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SmartStage - Plateforme de Stages</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f9fafb;
            color: #1f2937;
        }
        .navbar {
            background: rgba(255, 255, 255, 0.8) !important;
            backdrop-filter: blur(12px);
            border-bottom: 1px solid #e5e7eb;
        }
        .hero-section {
            padding: 120px 0 60px 0;
        }
        .stat-card {
            border: 1px solid #e5e7eb;
            border-radius: 16px;
            background: #ffffff;
            transition: transform 0.2s ease;
        }
        .action-card {
            border: 1px solid #e5e7eb;
            border-radius: 20px;
            background: #ffffff;
            transition: all 0.3s ease;
        }
        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
        }
        .btn-modern {
            border-radius: 10px;
            padding: 10px 20px;
            font-weight: 500;
        }
        .modal-content {
            border: none;
            border-radius: 24px;
            padding: 15px;
        }
        .form-control {
            border-radius: 10px;
            padding: 12px;
            border: 1px solid #d1d5db;
            background-color: #f9fafb;
        }
        .form-control:focus {
            background-color: #fff;
            border-color: #4f46e5;
            box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg fixed-top navbar-light py-3">
    <div class="container">
        <a class="navbar-brand fw-bold text-dark fs-4" href="index.php">
            SmartStage<span class="text-primary">.</span>
        </a>
        <button class="navbar-toggler border-0" type="button" data-bs-collapse="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center mt-3 mt-lg-0 g-2">
                <li class="nav-item me-lg-3 w-100 text-center text-lg-start">
                    <a class="nav-link fw-medium text-secondary" href="#stats">Statistiques</a>
                </li>
                <?php if(!isset($_SESSION['user_id'])): ?>
                    <li class="nav-item w-100 my-1 my-lg-0">
                        <button class="btn btn-light btn-modern text-dark border w-100" data-bs-toggle="modal" data-bs-target="#loginModal">Connexion</button>
                    </li>
                    <li class="nav-item w-100 my-1 my-lg-0 ms-lg-2">
                        <div class="dropdown">
                            <button class="btn btn-primary btn-modern w-100 dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                S'inscrire
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end shadow border-0 rounded-3 mt-2">
                                <li><button class="dropdown-item py-2 small fw-semibold" data-bs-toggle="modal" data-bs-target="#registerEtudiantModal"><i class="fa-solid fa-graduation-cap text-primary me-2"></i> Comme Étudiant</button></li>
                                <li><button class="dropdown-item py-2 small fw-semibold" data-bs-toggle="modal" data-bs-target="#registerEntrepriseModal"><i class="fa-solid fa-briefcase text-success me-2"></i> Comme Entreprise</button></li>
                            </ul>
                        </div>
                    </li>
                <?php else: ?>
                    <li class="nav-item w-100">
                        <a href="views/<?= htmlspecialchars($_SESSION['role']) ?>/dashboard.php" class="btn btn-primary btn-modern w-100">Mon Dashboard</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<section class="hero-section">
    <div class="container">
        
        <?php if (!empty($error)): ?>
            <div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
                <i class="fa-solid fa-circle-exclamation me-2"></i> <?= htmlspecialchars($error) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <?php if (!empty($message)): ?>
            <div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
                <i class="fa-solid fa-circle-check me-2"></i> <?= $message ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <div class="text-center my-5">
            <span class="badge bg-primary-subtle text-primary rounded-pill px-3 py-2 mb-3 fw-semibold">Version 2.0 Natif POO</span>
            <h1 class="display-5 fw-extrabold text-dark tracking-tight mb-3" style="font-weight: 800;">Trouvez votre Stage PFE intelligemment</h1>
            <p class="lead text-muted mx-auto" style="max-width: 650px; font-size: 1.15rem;">
                La plateforme exclusive connectant les talents de YouCode avec les meilleures entreprises tech via un matching basé sur les compétences.
            </p>
        </div>

        <div class="row g-4 justify-content-center">
            <div class="col-12 col-md-5">
                <div class="card action-card p-4 h-100 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-primary-subtle text-primary rounded-3 p-3 me-3">
                            <i class="fa-solid fa-graduation-cap fs-4"></i>
                        </div>
                        <h3 class="fw-bold m-0 fs-4">Espace Étudiant</h3>
                    </div>
                    <p class="text-secondary small mb-4">Créez votre profil, gérez vos compétences et postulez aux meilleures offres de stage informatique avec un matching automatique.</p>
                    <div class="mt-auto row g-2">
                        <div class="col-6">
                            <button class="btn btn-primary btn-modern w-100 py-25" data-bs-toggle="modal" data-bs-target="#loginModal">S'identifier</button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-outline-primary btn-modern w-100 py-25" data-bs-toggle="modal" data-bs-target="#registerEtudiantModal">S'inscrire</button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12 col-md-5">
                <div class="card action-card p-4 h-100 shadow-sm">
                    <div class="d-flex align-items-center mb-3">
                        <div class="bg-success-subtle text-success rounded-3 p-3 me-3">
                            <i class="fa-solid fa-briefcase fs-4"></i>
                        </div>
                        <h3 class="fw-bold m-0 fs-4">Espace Entreprise</h3>
                    </div>
                    <p class="text-secondary small mb-4">Publiez vos besoins de stage, accédez aux profils qualifiés et générez automatiquement vos conventions et évaluations de stage.</p>
                    <div class="mt-auto row g-2">
                        <div class="col-6">
                            <button class="btn btn-success btn-modern text-white w-100 py-25" data-bs-toggle="modal" data-bs-target="#loginModal">S'identifier</button>
                        </div>
                        <div class="col-6">
                            <button class="btn btn-outline-success btn-modern w-100 py-25" data-bs-toggle="modal" data-bs-target="#registerEntrepriseModal">S'inscrire</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div id="stats" class="row g-3 my-5 pt-4 text-center">
            <div class="col-6 col-md-3">
                <div class="card stat-card p-3 shadow-sm">
                    <h2 class="fw-bold text-primary m-0">140+</h2>
                    <span class="text-muted small fw-medium">Étudiants YouCode</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card p-3 shadow-sm">
                    <h2 class="fw-bold text-success m-0">45+</h2>
                    <span class="text-muted small fw-medium">Entreprises Partenaires</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card p-3 shadow-sm">
                    <h2 class="fw-bold text-dark m-0">88%</h2>
                    <span class="text-muted small fw-medium">Taux de Matching</span>
                </div>
            </div>
            <div class="col-6 col-md-3">
                <div class="card stat-card p-3 shadow-sm">
                    <h2 class="fw-bold text-warning m-0">120+</h2>
                    <span class="text-muted small fw-medium">Conventions Signées</span>
                </div>
            </div>
        </div>

    </div>
</section>

<div class="modal fade" id="loginModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header border-0 pb-0">
                <h4 class="fw-bold m-0">Content de vous revoir</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="index.php" method="POST">
                    <input type="hidden" name="action_login" value="1">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Email Professionnel / Étudiant</label>
                        <input type="email" name="email" class="form-control" placeholder="nom@exemple.com" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 btn-modern shadow-sm">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="registerEtudiantModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header border-0 pb-0">
                <h4 class="fw-bold m-0">Rejoindre comme Étudiant</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="index.php" method="POST">
                    <input type="hidden" name="action_register_etudiant" value="1">
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-secondary">Nom</label>
                            <input type="text" name="nom" class="form-control" placeholder="Elghazi" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-secondary">Prénom</label>
                            <input type="text" name="prenom" class="form-control" placeholder="Anass" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Email</label>
                        <input type="email" name="email" class="form-control" placeholder="anass@youcode.ma" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <div class="row g-2 mb-4">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-secondary">Filière</label>
                            <input type="text" name="filiere" class="form-control" placeholder="Full Stack" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-secondary">Niveau d'études</label>
                            <input type="text" name="niveau_etude" class="form-control" placeholder="Bac +2" required>
                        </div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 py-3 btn-modern shadow-sm">Créer mon compte étudiant</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="registerEntrepriseModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header border-0 pb-0">
                <h4 class="fw-bold m-0">Compte Entreprise Partenaire</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <form action="index.php" method="POST">
                    <input type="hidden" name="action_register_entreprise" value="1">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Nom de l'entreprise</label>
                        <input type="text" name="nom_entreprise" class="form-control" placeholder="Ex: OCP, Capgemini..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Secteur d'activité</label>
                        <input type="text" name="secteur_activite" class="form-control" placeholder="Ex: Développement Logiciel" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-secondary">Téléphone</label>
                            <input type="text" name="telephone" class="form-control" placeholder="+212..." required>
                        </div>
                        <div class="col-6">
                            <label class="form-label small fw-semibold text-secondary">Email Pro</label>
                            <input type="email" name="email" class="form-control" placeholder="contact@entreprise.com" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-secondary">Adresse</label>
                        <textarea name="adresse" class="form-control" rows="2" placeholder="Safi, Maroc" required></textarea>
                    </div>
                    <div class="mb-4">
                        <label class="form-label small fw-semibold text-secondary">Mot de passe</label>
                        <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                    </div>
                    <button type="submit" class="btn btn-success text-white w-100 py-3 btn-modern shadow-sm">Demander un accès partenaire</button>
                </form>
            </div>
        </div>
    </div>
</div>

<footer class="text-center py-4 border-top bg-white mt-5">
    <span class="text-muted small">© 2026 SmartStage. Fait pour YouCode. Tous droits réservés.</span>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>