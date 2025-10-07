<?php
require_once 'db.php';

// Récupérer les dossiers
$stmt = $pdo->query("SELECT * FROM folders ORDER BY created_at DESC");
$folders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Portail Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f8f9fa;
        }
        .folder-card {
            transition: transform 0.2s;
        }
        .folder-card:hover {
            transform: scale(1.05);
        }
    </style>
</head>
<body>
    <div class="container py-5">
        <h1 class="text-center mb-4">📂 Portail Document</h1>

        <?php if (count($folders) > 0): ?>
            <div class="row g-4">
                <?php foreach ($folders as $folder): ?>
                    <div class="col-md-3">
                        <div class="card folder-card shadow-sm">
                            <div class="card-body text-center">
                                <h5 class="card-title">📁 <?php echo htmlspecialchars($folder['name']); ?></h5>
                                <a href="folder.php?id=<?php echo $folder['id']; ?>" class="btn btn-primary mt-2">Ouvrir</a>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="alert alert-warning text-center">Aucun dossier disponible.</p>
        <?php endif; ?>
    </div>
</body>
</html>