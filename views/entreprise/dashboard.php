<?php

session_start();
require_once '../../config/database.php';

// Sécurité : Vérifier si l'utilisateur est connecté ET s'il est une entreprise
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
    header('Location: ../../index.php');
    exit();
}

$entreprise_id = $_SESSION['user_id'];
$nom_entreprise = $_SESSION['nom'] ?? 'Entreprise';

// 1. Récupérer les statistiques réelles de l'entreprise
// Nombre d'offres publiées
$stmt_offres = $pdo->prepare("SELECT COUNT(*) FROM offres WHERE entreprise_id = ?");
$stmt_offres->execute([$entreprise_id]);
$total_offres = $stmt_offres->fetchColumn();

// Nombre total de candidatures reçues
$stmt_cand = $pdo->prepare("
    SELECT COUNT(*) FROM candidatures c 
    JOIN offres o ON c.offre_id = o.id 
    WHERE o.entreprise_id = ?
");
$stmt_cand->execute([$entreprise_id]);
$total_candidatures = $stmt_cand->fetchColumn();

// Candidatures en attente de traitement
$stmt_attente = $pdo->prepare("
    SELECT COUNT(*) FROM candidatures c 
    JOIN offres o ON c.offre_id = o.id 
    WHERE o.entreprise_id = ? AND c.statut = 'en_attente'
");
$stmt_attente->execute([$entreprise_id]);
$total_attente = $stmt_attente->fetchColumn();

// 2. Récupérer les 5 dernières offres publiées
$stmt_list_offres = $pdo->prepare("
    SELECT * FROM offres 
    WHERE entreprise_id = ? 
    ORDER BY date_publication DESC LIMIT 5
");
$stmt_list_offres->execute([$entreprise_id]);
$recent_offres = $stmt_list_offres->fetchAll();

// Traitement de la suppression
if (isset($_GET['action']) && $_GET['action'] === 'delete' && isset($_GET['id'])) {
    require_once '../../app/models/Offre.php';
    $offreModel = new Offre($pdo);
    $offreModel->delete($_GET['id']);
    header('Location: dashboard.php'); // Refresh la page
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Entreprise - SmartStage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f8fafc;
        }
        .sidebar {
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            min-height: 100vh;
        }
        .nav-link-custom {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: #64748b;
            font-weight: 500;
            border-radius: 12px;
            margin-bottom: 5px;
            transition: all 0.2s;
            text-decoration: none;
        }
        .nav-link-custom:hover, .nav-link-custom.active {
            background-color: #f1f5f9;
            color: #4f46e5;
        }
        .nav-link-custom i {
            margin-right: 12px;
            font-size: 1.1rem;
        }
        .stat-card {
            border: none;
            border-radius: 16px;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
        .btn-modern {
            border-radius: 10px;
            font-weight: 500;
            padding: 10px 20px;
        }
        .table-card {
            background: #ffffff;
            border-radius: 16px;
            border: none;
            box-shadow: 0 1px 3px rgba(0,0,0,0.05);
        }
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
                <a href="dashboard.php" class="nav-link-custom active"><i class="fa-solid fa-chart-pie"></i> Vue générale</a>
                <a href="poster_offre.php" class="nav-link-custom"><i class="fa-solid fa-plus"></i> Publier une offre</a>
                <a href="candidatures.php" class="nav-link-custom"><i class="fa-solid fa-users-viewfinder"></i> Candidatures</a>
            </div>
            <div class="mt-auto pt-4">
                <a href="../../app/controllers/logout.php" class="nav-link-custom text-danger"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
            </div>
        </div>

        <div class="col-12 col-md-9 col-xl-10 p-4 p-md-5">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 pb-3 border-bottom">
                <div>
                    <h2 class="fw-bold text-dark m-0">Bonjour, <?= htmlspecialchars($nom_entreprise) ?> 👋</h2>
                    <p class="text-muted m-0">Voici l'état de vos recrutements aujourd'hui.</p>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="poster_offre.php" class="btn btn-primary btn-modern shadow-sm"><i class="fa-solid fa-plus me-2"></i> Nouvelle Offre PFE</a>
                </div>
            </div>

            <div class="row g-3 mb-5">
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card stat-card p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-1">Offres Actives</h6>
                                <h2 class="fw-bold m-0 text-dark"><?= $total_offres ?></h2>
                            </div>
                            <div class="bg-primary-subtle text-primary rounded-3 p-3">
                                <i class="fa-solid fa-file-invoice fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6 col-lg-4">
                    <div class="card stat-card p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-1">Total Candidats</h6>
                                <h2 class="fw-bold m-0 text-dark"><?= $total_candidatures ?></h2>
                            </div>
                            <div class="bg-success-subtle text-success rounded-3 p-3">
                                <i class="fa-solid fa-users fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="card stat-card p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-1">À traiter (En attente)</h6>
                                <h2 class="fw-bold m-0 text-warning"><?= $total_attente ?></h2>
                            </div>
                            <div class="bg-warning-subtle text-warning rounded-3 p-3">
                                <i class="fa-solid fa-hourglass-half fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card table-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold m-0 text-dark">Dernières Offres Publiées</h5>
                    <a href="candidatures.php" class="btn btn-light btn-sm text-primary fw-semibold border-0">Voir tout</a>
                </div>
                
                <?php if(empty($recent_offres)): ?>
                    <div class="text-center py-5">
                        <div class="text-muted mb-3"><i class="fa-regular fa-folder-open fs-1"></i></div>
                        <p class="text-secondary mb-0">Vous n'avez pas encore publié d'offres de stage.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-muted fw-semibold">
                                    <th>Titre du poste</th>
                                    <th>Technologies</th>
                                    <th>Date de dépôt</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($recent_offres as $offre): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($offre['titre']) ?></div>
                                            <span class="text-muted small"><i class="fa-solid fa-location-dot me-1"></i> <?= htmlspecialchars($offre['lieu']) ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-light text-secondary border rounded-pill px-2 py-1"><?= htmlspecialchars($offre['technologies']) ?></span>
                                        </td>
                                        <td class="text-secondary small"><?= date('d M Y', strtotime($offre['date_publication'])) ?></td>
                                        <td class="text-end">
                                            <a href="modifier_offre.php?id=<?= $offre['id'] ?>" class="btn btn-sm btn-light text-primary me-1" title="Modifier">
                                                <i class="fa-solid fa-pen-to-square"></i>
                                            </a>
                                            <a href="dashboard.php?action=delete&id=<?= $offre['id'] ?>" class="btn btn-sm btn-light text-danger" onclick="return confirm('Voulez-vous vraiment supprimer cette offre ?');" title="Supprimer">
                                                <i class="fa-solid fa-trash"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>