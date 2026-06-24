<?php

session_start();
require_once '../../config/database.php';
require_once '../../app/models/Offre.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'entreprise') {
    header('Location: ../../index.php');
    exit();
}

$offreModel = new Offre($pdo);
$message = '';
$status = '';

// 1. Récupérer l'offre à modifier
if (!isset($_GET['id'])) {
    header('Location: dashboard.php');
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM offres WHERE id = ? AND entreprise_id = ?");
$stmt->execute([$_GET['id'], $_SESSION['user_id']]);
$offre = $stmt->fetch();

if (!$offre) {
    header('Location: dashboard.php');
    exit();
}

// 2. Traitement du formulaire d'édition
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titre = trim($_POST['titre']);
    $description = trim($_POST['description']);
    $technologies = trim($_POST['technologies']);
    $lieu = trim($_POST['lieu']);

    if (!empty($titre) && !empty($description) && !empty($technologies) && !empty($lieu)) {
        $result = $offreModel->update($offre['id'], $titre, $description, $technologies, $lieu);
        if ($result === true) {
            header('Location: dashboard.php'); // Redirection vers dashboard après succès
            exit();
        } else {
            $message = $result; $status = "danger";
        }
    } else {
        $message = "Tous les champs sont obligatoires."; $status = "warning";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'offre - SmartStage</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; }
        .sidebar { background-color: #ffffff; border-right: 1px solid #e2e8f0; min-height: 100vh; }
        .nav-link-custom { display: flex; align-items: center; padding: 12px 20px; color: #64748b; font-weight: 500; border-radius: 12px; margin-bottom: 5px; text-decoration: none; }
        .nav-link-custom.active { background-color: #f1f5f9; color: #4f46e5; }
        .nav-link-custom i { margin-right: 12px; font-size: 1.1rem; }
        .form-card { background: #ffffff; border-radius: 16px; border: none; box-shadow: 0 1px 3px rgba(0,0,0,0.05); }
        .form-control { border-radius: 10px; padding: 12px; background-color: #f9fafb; border: 1px solid #d1d5db; }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <div class="col-12 col-md-3 col-xl-2 sidebar p-3 d-flex flex-column">
            <div class="py-3 px-2">
                <h4 class="fw-bold text-dark m-0">SmartStage<span class="text-primary">.</span></h4>
            </div>
            <hr class="text-muted">
            <div class="nav flex-column col-12">
                <a href="dashboard.php" class="nav-link-custom active"><i class="fa-solid fa-chart-pie"></i> Vue générale</a>
            </div>
        </div>

        <div class="col-12 col-md-9 col-xl-10 p-4 p-md-5">
            <div class="mb-4">
                <h2 class="fw-bold text-dark m-0">Modifier l'Offre 📝</h2>
            </div>

            <?php if (!empty($message)): ?>
                <div class="alert alert-<?= $status ?> rounded-3"><?= htmlspecialchars($message) ?></div>
            <?php endif; ?>

            <div class="card form-card p-4 p-md-5">
                <form action="" method="POST">
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Titre du poste</label>
                        <input type="text" name="titre" class="form-control" value="<?= htmlspecialchars($offre['titre']) ?>" required>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-6">
                            <label class="form-label fw-semibold text-secondary">Technologies</label>
                            <input type="text" name="technologies" class="form-control" value="<?= htmlspecialchars($offre['technologies']) ?>" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold text-secondary">Lieu</label>
                            <input type="text" name="lieu" class="form-control" value="<?= htmlspecialchars($offre['lieu']) ?>" required>
                        </div>
                    </div>
                    <div class="mb-4">
                        <label class="form-label fw-semibold text-secondary">Description</label>
                        <textarea name="description" class="form-control" rows="5" required><?= htmlspecialchars($offre['description']) ?></textarea>
                    </div>
                    <div class="d-flex justify-content-end gap-2">
                        <a href="dashboard.php" class="btn btn-light px-4 py-2 fw-semibold" style="border-radius:10px;">Annuler</a>
                        <button type="submit" class="btn btn-primary px-4 py-2 fw-semibold" style="border-radius:10px;">Enregistrer les modifications</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>