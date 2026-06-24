<?php

session_start();
require_once '../../config/database.php';


if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
    header('Location: ../../index.php');
    exit();
}

$etudiant_id = $_SESSION['user_id'];
$nom_etudiant = $_SESSION['nom'] ?? 'Étudiant';

// 1. Récupérer les statistiques de l'étudiant
// Total candidatures envoyées
$stmt_total = $pdo->prepare("SELECT COUNT(*) FROM candidatures WHERE etudiant_id = ?");
$stmt_total->execute([$etudiant_id]);
$total_candidatures = $stmt_total->fetchColumn();

// Candidatures acceptées
$stmt_accepte = $pdo->prepare("SELECT COUNT(*) FROM candidatures WHERE etudiant_id = ? AND statut = 'accepte'");
$stmt_accepte->execute([$etudiant_id]);
$total_accepte = $stmt_accepte->fetchColumn();

// 2. Récupérer TOUTES les offres disponibles avec le nom de l'entreprise
$stmt_offres = $pdo->prepare("
    SELECT o.*, u.nom AS nom_entreprise 
    FROM offres o
    JOIN user u ON o.entreprise_id = u.id
    ORDER BY o.date_publication DESC
");
$stmt_offres->execute();
$offres = $stmt_offres->fetchAll();

// 3. Traitement de l'action Postuler direct
if (isset($_GET['action']) && $_GET['action'] === 'postuler' && isset($_GET['offre_id'])) {
    $offre_id = $_GET['offre_id'];

    // Vérifier si l'étudiant a déjà postulé à cette offre
    $stmt_check = $pdo->prepare("SELECT COUNT(*) FROM candidatures WHERE offre_id = ? AND etudiant_id = ?");
    $stmt_check->execute([$offre_id, $etudiant_id]);
    $deja_postule = $stmt_check->fetchColumn();

    if ($deja_postule == 0) {
        $stmt_postuler = $pdo->prepare("INSERT INTO candidatures (offre_id, etudiant_id, statut) VALUES (?, ?, 'en_attente')");
        $stmt_postuler->execute([$offre_id, $etudiant_id]);
        header("Location: dashboard.php?msg=success");
    } else {
        header("Location: dashboard.php?msg=exists");
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Étudiant - SmartStage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar { background-color: #ffffff; border-right: 1px solid #e2e8f0; min-height: 100vh; }
        .nav-link-custom { display: flex; align-items: center; padding: 12px 20px; color: #64748b; font-weight: 500; border-radius: 12px; margin-bottom: 5px; transition: all 0.2s; text-decoration: none; }
        .nav-link-custom:hover, .nav-link-custom.active { background-color: #f1f5f9; color: #4f46e5; }
        .nav-link-custom i { margin-right: 12px; font-size: 1.1rem; }
        .stat-card { border: none; border-radius: 16px; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .offre-card { border: none; border-radius: 16px; background: #ffffff; box-shadow: 0 1px 3px rgba(0,0,0,0.05); transition: transform 0.2s; }
        .offre-card:hover { transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-md-3 col-xl-2 sidebar p-3 d-flex flex-column">
            <div class="py-3 px-2">
                <h4 class="fw-bold text-dark m-0">SmartStage<span class="text-primary">.</span></h4>
                <small class="text-muted fw-semibold">Espace Étudiant</small>
            </div>
            <hr class="text-muted">
            <div class="nav flex-column col-12">
                <a href="dashboard.php" class="nav-link-custom active"><i class="fa-solid fa-briefcase"></i> Offres de stages</a>
                <a href="mes_stages.php" class="nav-link-custom"><i class="fa-solid fa-paper-plane"></i> Mes Candidatures</a>
            </div>
            <div class="mt-auto pt-4">
                <a href="../../app/controllers/logout.php" class="nav-link-custom text-danger"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
            </div>
        </div>

        <div class="col-12 col-md-9 col-xl-10 p-4 p-md-5">
            <div class="mb-4 pb-3 border-bottom">
                <h2 class="fw-bold text-dark m-0">Bienvenue, <?= htmlspecialchars($nom_etudiant) ?> 🎓</h2>
                <p class="text-muted m-0">Trouvez votre stage PFE de fin d'études parmi les meilleures offres.</p>
            </div>

            <?php if(isset($_GET['msg']) && $_GET['msg'] === 'success'): ?>
                <div class="alert alert-success rounded-3">Votre candidature a été envoyée avec succès !</div>
            <?php echo ''; endif; ?>
            <?php if(isset($_GET['msg']) && $_GET['msg'] === 'exists'): ?>
                <div class="alert alert-warning rounded-3">Vous avez déjà postulé à cette offre de stage.</div>
            <?php echo ''; endif; ?>

            <div class="row g-3 mb-5">
                <div class="col-12 col-sm-6">
                    <div class="card stat-card p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-1">Candidatures Envoyées</h6>
                                <h2 class="fw-bold m-0 text-dark"><?= $total_candidatures ?></h2>
                            </div>
                            <div class="bg-primary-subtle text-primary rounded-3 p-3">
                                <i class="fa-solid fa-paper-plane fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-12 col-sm-6">
                    <div class="card stat-card p-4">
                        <div class="d-flex justify-content-between align-items-center">
                            <div>
                                <h6 class="text-muted fw-semibold mb-1">Offres Acceptées</h6>
                                <h2 class="fw-bold m-0 text-success"><?= $total_accepte ?></h2>
                            </div>
                            <div class="bg-success-subtle text-success rounded-3 p-3">
                                <i class="fa-solid fa-circle-check fs-4"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <h4 class="fw-bold text-dark mb-4">Offres de Stage Disponibles</h4>

            <?php if(empty($offres)): ?>
                <div class="card text-center py-5 border-0 shadow-sm rounded-4">
                    <p class="text-muted mb-0">Aucune offre de stage n'est disponible pour le moment.</p>
                </div>
            <?php else: ?>
                <div class="row g-3">
                    <?php foreach($offres as $o): ?>
                        <div class="col-12">
                            <div class="card offre-card p-4">
                                <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center">
                                    <div>
                                        <span class="badge bg-primary-subtle text-primary mb-2 rounded-pill px-2.5 py-1.5 fw-medium small"><?= htmlspecialchars($o['nom_entreprise']) ?></span>
                                        <h4 class="fw-bold text-dark m-0 mb-1"><?= htmlspecialchars($o['titre']) ?></h4>
                                        <p class="text-secondary mb-3 small" style="max-width: 700px;"><?= nl2br(htmlspecialchars($o['description'])) ?></p>
                                        
                                        <div class="d-flex flex-wrap gap-2 align-items-center text-muted small">
                                            <span><i class="fa-solid fa-location-dot me-1"></i> <?= htmlspecialchars($o['lieu']) ?></span>
                                            <span class="text-dark-50">•</span>
                                            <span><i class="fa-solid fa-code me-1"></i> <?= htmlspecialchars($o['technologies']) ?></span>
                                            <span class="text-dark-50">•</span>
                                            <span><i class="fa-regular fa-calendar me-1"></i> <?= date('d M Y', strtotime($o['date_publication'])) ?></span>
                                        </div>
                                    </div>
                                    <div class="mt-4 mt-md-0 text-md-end">
                                        <a href="dashboard.php?action=postuler&offre_id=<?= $o['id'] ?>" class="btn btn-primary px-4 py-2 fw-semibold" style="border-radius:10px;">
                                            <i class="fa-solid fa-paper-plane me-2"></i> Postuler
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>