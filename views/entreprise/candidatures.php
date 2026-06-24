<?php

session_start();
require_once '../../config/database.php';

// Sécurité : Vérifier le rôle
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
    header('Location: ../../index.php');
    exit();
}

$entreprise_id = $_SESSION['user_id'];

// 1. Traitement du changement de statut (Accepter / Refuser)
if (isset($_GET['action']) && isset($_GET['candidature_id'])) {
    $candidature_id = (int)$_GET['candidature_id'];
    $action = $_GET['action'];
    
    // Vérification de sécurité pour s'assurer que l'offre appartient bien à cette entreprise
    $stmt_check = $pdo->prepare("
        SELECT c.id FROM candidatures c
        JOIN offres o ON c.offre_id = o.id
        WHERE c.id = ? AND o.entreprise_id = ?
    ");
    $stmt_check->execute([$candidature_id, $entreprise_id]);
    
    if ($stmt_check->fetch()) {
        $nouveau_statut = ($action === 'accepter') ? 'accepte' : 'refuse';
        $stmt_update = $pdo->prepare("UPDATE candidatures SET statut = ? WHERE id = ?");
        $stmt_update->execute([$nouveau_statut, $candidature_id]);
        header("Location: candidatures.php?msg=updated");
        exit();
    }
}

// 2. Récupérer toutes les candidatures reçues par cette entreprise
$stmt_list = $pdo->prepare("
    SELECT c.id AS candidature_id, c.statut, c.date_candidature, 
           o.titre AS titre_offre, 
           u.nom AS nom_etudiant, u.email AS email_etudiant
    FROM candidatures c
    JOIN offres o ON c.offre_id = o.id
    JOIN user u ON c.etudiant_id = u.id
    WHERE o.entreprise_id = ?
    ORDER BY c.date_candidature DESC
");
$stmt_list->execute([$entreprise_id]);
$candidatures = $stmt_list->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Candidatures - SmartStage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar { background-color: #ffffff; border-right: 1px solid #e2e8f0; min-height: 100vh; }
        .nav-link-custom { display: flex; align-items: center; padding: 12px 20px; color: #64748b; font-weight: 500; border-radius: 12px; margin-bottom: 5px; text-decoration: none; transition: all 0.2s; }
        .nav-link-custom:hover, .nav-link-custom.active { background-color: #f1f5f9; color: #4f46e5; }
        .nav-link-custom i { margin-right: 12px; font-size: 1.1rem; }
        .table-card { background: #ffffff; border-radius: 16px; border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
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
                <a href="poster_offre.php" class="nav-link-custom"><i class="fa-solid fa-plus"></i> Publier une offre</a>
                <a href="candidatures.php" class="nav-link-custom active"><i class="fa-solid fa-users-viewfinder"></i> Candidatures</a>
            </div>
            <div class="mt-auto pt-4">
                <a href="../../app/controllers/logout.php" class="nav-link-custom text-danger"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
            </div>
        </div>

        <div class="col-12 col-md-9 col-xl-10 p-4 p-md-5">
            <div class="mb-4">
                <h2 class="fw-bold text-dark m-0">Candidatures Reçues 🎯</h2>
                <p class="text-muted m-0">Gérez et traitez les demandes de stage envoyées par les étudiants.</p>
            </div>

            <?php if(isset($_GET['msg']) && $_GET['msg'] === 'updated'): ?>
                <div class="alert alert-success rounded-3">Le statut de la candidature a été mis à jour !</div>
            <?php endif; ?>

            <div class="card table-card p-4">
                <?php if(empty($candidatures)): ?>
                    <div class="text-center py-5">
                        <div class="text-muted mb-3"><i class="fa-solid fa-users-slash fs-1"></i></div>
                        <p class="text-secondary mb-0">Aucune candidature n'a été déposée pour le moment.</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-muted fw-semibold">
                                    <th>Candidat</th>
                                    <th>Offre visée</th>
                                    <th>Date de dépôt</th>
                                    <th>Statut actuel</th>
                                    <th class="text-end">Décision</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($candidatures as $c): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($c['nom_etudiant']) ?></div>
                                            <span class="text-muted small"><i class="fa-regular fa-envelope me-1"></i> <?= htmlspecialchars($c['email_etudiant']) ?></span>
                                        </td>
                                        <td class="fw-medium text-secondary"><?= htmlspecialchars($c['titre_offre']) ?></td>
                                        <td class="text-secondary small"><?= date('d M Y', strtotime($c['date_candidature'])) ?></td>
                                        <td>
                                            <?php if($c['statut'] === 'en_attente'): ?>
                                                <span class="badge bg-warning-subtle text-warning rounded-pill px-2.5 py-1.5 fw-medium small">En attente</span>
                                            <?php elseif($c['statut'] === 'accepte'): ?>
                                                <span class="badge bg-success-subtle text-success rounded-pill px-2.5 py-1.5 fw-medium small">Accepté</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger rounded-pill px-2.5 py-1.5 fw-medium small">Refusé</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="text-end">
                                            <?php if($c['statut'] === 'en_attente'): ?>
                                                <a href="candidatures.php?action=accepter&candidature_id=<?= $c['candidature_id'] ?>" class="btn btn-sm btn-success rounded-3 me-1">
                                                    <i class="fa-solid fa-check"></i> Accepter
                                                </a>
                                                <a href="candidatures.php?action=refuser&candidature_id=<?= $c['candidature_id'] ?>" class="btn btn-sm btn-outline-danger rounded-3">
                                                    <i class="fa-solid fa-xmark"></i> Refuser
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted small italic">Traité <i class="fa-solid fa-circle-check text-secondary ms-1"></i></span>
                                            <?php endif; ?>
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