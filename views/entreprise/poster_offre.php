<?php

session_start();
require_once '../../config/database.php';
require_once '../../app/models/Offre.php';

// Sécurité : Vérifier le rôle
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
    header('Location: ../../index.php');
    exit();
}

$message = '';
$status = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $technologies = trim($_POST['technologies']);
    $lieu = trim($_POST['lieu']);
    $entreprise_id = $_SESSION['user_id'];

    if (!empty($titre) && !empty($description) && !empty($technologies) && !empty($lieu)) {
        $offreModel = new Offre($pdo);
        $result = $offreModel->create($entreprise_id, $titre, $description, $technologies, $lieu);

        if ($result === true) {
            $message = "L'offre de stage a été publiée avec succès !";
            $status = "success";
        } else {
            $message = $result;
            $status = "danger";
        }
    } else {
        $message = "Veuillez remplir tous les champs obligatoires.";
        $status = "warning";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Publier une Offre - SmartStage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar { background-color: #ffffff; border-right: 1px solid #e2e8f0; min-height: 100vh; }
        .nav-link-custom { display: flex; align-items: center; padding: 12px 20px; color: #64748b; font-weight: 500; border-radius: 12px; margin-bottom: 5px; text-decoration: none; transition: all 0.2s; }
        .nav-link-custom:hover, .nav-link-custom.active { background-color: #f1f5f9; color: #4f46e5; }
        .nav-link-custom i { margin-right: 12px; font-size: 1.1rem; }
        .form-card { background: #ffffff; border-radius: 16px; border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .form-control { border-radius: 10px; padding: 12px; background-color: #f9fafb; border: 1px solid #d1d5db; }
        .form-control:focus { background-color: #fff; border-color: #4f46e5; box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-md-3 col-xl-2 sidebar p-3 d-flex flex-column">
            <div class="py-3 px-2">
                <h4 class="fw-bold text-dark m-0">SmartStage<span class="text-primary">.</span></h4>
                <small class="text-muted fw-semibold">Espace Recruteur</small>
            </div>
            <hr class="text-muted">
            <div class="nav flex-column col-12">
                <a href="dashboard.php" class="nav-link-custom"><i class="fa-solid fa-chart-pie"></i> Vue générale</a>
                <a href="poster_offre.php" class="nav-link-custom active"><i class="fa-solid fa-plus"></i> Publier une offre</a>
                <a href="candidatures.php" class="nav-link-custom"><i class="fa-solid fa-users-viewfinder"></i> Candidatures</a>
            </div>
            <div class="mt-auto pt-4">
                <a href="../../app/controllers/logout.php" class="nav-link-custom text-danger"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
            </div>
        </div>

        <div class="col-12 col-md-9 col-xl-10 p-4 p-md-5">
            <div class="mb-4">
                <h2 class="fw-bold text-dark m-0">Nouvelle Offre de Stage 💼</h2>
                <p class="text-muted m-0">Remplissez les détails pour attirer les meilleurs profils YouCode.</p>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?= $status ?> alert-dismissible fade show rounded-3" role="alert">
                    <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <div class="card form-card p-4 p-md-5">
                <form action="poster_offre.php" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Titre du poste / Intitulé du Stage</label>
                        <input type="text" name="titre" class="form-control" placeholder="Ex: Développeur Full Stack Laravel/React" required>
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-semibold text-secondary">Technologies clés (Séparées par des virgules)</label>
                            <input type="text" name="technologies" class="form-control" placeholder="Ex: PHP, Laravel, MySQL, Git" required>
                        </div>
                        <div class="col-12 col-sm-6">
                            <label class="form-label fw-semibold text-secondary">Lieu du Stage</label>
                            <input type="text" name="lieu" class="form-control" placeholder="Ex: Safi (Présentiel) / Hybride" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Description du poste & Missions</label>
                        <textarea name="description" class="form-control" rows="5" placeholder="Décrivez les projets, l'environnement technique et ce que le stagiaire va accomplir..." required></textarea>
                    </div>

                    <div class="d-flex justify-content-end gap-2">
                        <a href="dashboard.php" class="btn btn-light px-4 py-2 fw-semibold" style="border-radius:10px;">Annuler</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="border-radius:10px;">Publier l'offre</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>