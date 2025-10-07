<?php
require_once 'db.php';

if (!isset($_GET['id'])) {
    die("Aucun dossier spécifié.");
}

$folder_id = (int) $_GET['id'];

// Récupérer le dossier
$stmt = $pdo->prepare("SELECT * FROM folders WHERE id = ?");
$stmt->execute([$folder_id]);
$folder = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$folder) {
    die("Dossier introuvable.");
}

// Récupérer les fichiers
$stmt = $pdo->prepare("SELECT * FROM files WHERE folder_id = ? ORDER BY uploaded_at DESC");
$stmt->execute([$folder_id]);
$files = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Dossier - <?php echo htmlspecialchars($folder['name']); ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .btn-disabled {
            pointer-events: none; /* Empêche le clic */
            opacity: 0.6; /* Bouton grisé */
        }
    </style>
</head>
<body class="bg-light">
    <div class="container py-5">
        <h1 class="mb-4">📂 <?php echo htmlspecialchars($folder['name']); ?></h1>
        <a href="index.php" class="btn btn-secondary mb-4">⬅️ Retour</a>

        <?php if (count($files) > 0): ?>
            <div class="list-group">
                <?php foreach ($files as $file): ?>
                    <div class="list-group-item d-flex justify-content-between align-items-center">
                        <div>
                            📄 <?php echo htmlspecialchars($file['filename']); ?>
                        </div>
                        <div>
                            <?php
                            $filepath = $file['filepath'];
                            $ext = strtolower(pathinfo($filepath, PATHINFO_EXTENSION));

                            // Extensions Word, Excel, PowerPoint
                            $office_ext = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

                            // Déterminer si le bouton doit être désactivé
                            $is_disabled = in_array($ext, $office_ext);
                            $btn_class = 'btn btn-sm btn-primary' . ($is_disabled ? ' btn-disabled' : '');
                            $href = $is_disabled ? '#' : htmlspecialchars($filepath);
                            ?>
                            <a href="<?php echo $href; ?>" target="_blank" class="<?php echo $btn_class; ?>">
                                👁️ Voir
                            </a>

                            <!-- Bouton Télécharger pour tout fichier -->
                            <a href="download.php?id=<?php echo $file['id']; ?>" class="btn btn-sm btn-success">⬇️ Télécharger</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <p class="alert alert-warning">Aucun fichier dans ce dossier.</p>
        <?php endif; ?>
    </div>
</body>
</html>
