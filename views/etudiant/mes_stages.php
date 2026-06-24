<?php
// views/etudiant/mes_stages.php
session_start();
require_once '../../config/database.php';

// Sécurité : Vérifier si l'utilisateur est connecté ET s'il est un étudiant
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'etudiant') {
    header('Location: ../../index.php');
    exit();
}

$etudiant_id = $_SESSION['user_id'];
$nom_etudiant = $_SESSION['nom'] ?? 'Étudiant';

// Récupérer les candidatures de cet étudiant avec les détails de l'offre et de l'entreprise
$stmt = $pdo->prepare("
    SELECT c.statut, c.date_candidature, o.titre, o.lieu, u.nom AS nom_entreprise
    FROM candidatures c
    JOIN offres o ON c.offre_id = o.id
    JOIN user u ON o.entreprise_id = u.id
    WHERE c.etudiant_id = ?
    ORDER BY c.date_candidature DESC
");
$stmt->execute([$etudiant_id]);
$mes_candidatures = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mes Candidatures - SmartStage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar { background-color: #ffffff; border-right: 1px solid #e2e8f0; min-height: 100vh; }
        .nav-link-custom { display: flex; align-items: center; padding: 12px 20px; color: #64748b; font-weight: 500; border-radius: 12px; margin-bottom: 5px; transition: all 0.2s; text-decoration: none; }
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
                <small class="text-muted fw-semibold">Espace Étudiant</small>
            </div>
            <hr class="text-muted">
            <div class="nav flex-column col-12">
                <a href="dashboard.php" class="nav-link-custom"><i class="fa-solid fa-briefcase"></i> Offres de stages</a>
                <a href="mes_stages.php" class="nav-link-custom active"><i class="fa-solid fa-paper-plane"></i> Mes Candidatures</a>
            </div>
            <div class="mt-auto pt-4">
                <a href="../../app/controllers/logout.php" class="nav-link-custom text-danger"><i class="fa-solid fa-right-from-bracket"></i> Déconnexion</a>
            </div>
        </div>

        <div class="col-12 col-md-9 col-xl-10 p-4 p-md-5">
            <div class="mb-4">
                <h2 class="fw-bold text-dark m-0">Suivi de mes candidatures 🚀</h2>
                <p class="text-muted m-0">Consultez en temps réel les retours des recruteurs sur vos demandes.</p>
            </div>

            <div class="card table-card p-4">
                <?php if(empty($mes_candidatures)): ?>
                    <div class="text-center py-5">
                        <div class="text-muted mb-3"><i class="fa-regular fa-paper-plane fs-1"></i></div>
                        <p class="text-secondary mb-0">Vous n'avez pas encore postulé à des offres de stage.</p>
                        <a href="dashboard.php" class="btn btn-primary btn-sm mt-3" style="border-radius:8px;">Voir les offres</a>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr class="small text-uppercase text-muted fw-semibold">
                                    <th>Offre de Stage</th>
                                    <th>Entreprise</th>
                                    <th>Date de postulation</th>
                                    <th>Statut</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach($mes_candidatures as $c): ?>
                                    <tr>
                                        <td>
                                            <div class="fw-bold text-dark"><?= htmlspecialchars($c['titre']) ?></div>
                                            <span class="text-muted small"><i class="fa-solid fa-location-dot me-1"></i> <?= htmlspecialchars($c['lieu']) ?></span>
                                        </td>
                                        <td class="fw-medium text-secondary"><?= htmlspecialchars($c['nom_entreprise']) ?></td>
                                        <td class="text-secondary small"><?= date('d M Y à H:i', strtotime($c['date_candidature'])) ?></td>
                                        <td>
                                            <?php if($c['statut'] === 'en_attente'): ?>
                                                <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-2 fw-medium">En attente</span>
                                            <?php elseif($c['statut'] === 'accepte'): ?>
                                                <span class="badge bg-success-subtle text-success rounded-pill px-3 py-2 fw-medium">Accepté 🎉</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fw-medium">Refusé</span>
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