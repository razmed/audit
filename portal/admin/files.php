<?php
session_start();
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) { 
    header('Location: login.php'); exit; 
}

try {
    $pdo = new PDO('mysql:host=localhost;dbname=portal;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur connexion MySQL : ' . $e->getMessage());
}

// --- Suppression de fichier ---
if (isset($_GET['delete'])) {
    $fileId = (int)$_GET['delete'];
    $stmt = $pdo->prepare("SELECT filepath FROM files WHERE id = ?");
    $stmt->execute([$fileId]);
    $file = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($file) {
        $serverPath = __DIR__ . '/../' . $file['filepath'];
        if (file_exists($serverPath)) unlink($serverPath);
        $pdo->prepare("DELETE FROM files WHERE id = ?")->execute([$fileId]);
    }
    header("Location: files.php"); exit;
}

// --- Renommer un fichier ---
if (isset($_POST['rename'])) {
    $fileId = (int)$_POST['file_id'];
    $newName = trim($_POST['new_name']);
    if ($newName !== '') {
        $stmt = $pdo->prepare("SELECT filename, filepath FROM files WHERE id = ?");
        $stmt->execute([$fileId]);
        $file = $stmt->fetch(PDO::FETCH_ASSOC);
        if ($file) {
            $oldPath = __DIR__ . '/../' . $file['filepath'];
            $ext = pathinfo($file['filename'], PATHINFO_EXTENSION);
            if (strtolower(pathinfo($newName, PATHINFO_EXTENSION)) !== strtolower($ext)) {
                $newName .= "." . $ext;
            }
            $newSafeName = preg_replace('/[^A-Za-z0-9_.-]/', '_', $newName);
            $newPathRel = 'uploads/' . time() . '_' . $newSafeName;
            $newPathAbs = __DIR__ . '/../' . $newPathRel;
            if (file_exists($oldPath)) rename($oldPath, $newPathAbs);
            $stmt = $pdo->prepare("UPDATE files SET filename = ?, filepath = ? WHERE id = ?");
            $stmt->execute([$newName, $newPathRel, $fileId]);
        }
    }
    header("Location: files.php"); exit;
}

// --- Upload ---
$uploadError = null;
if (isset($_POST['upload'])) {
    $folder_id = (int)$_POST['folder_id'];
    if (!empty($_FILES['file']['name'])) {
        $uploadDirServer = __DIR__ . '/../uploads/';
        if (!is_dir($uploadDirServer)) mkdir($uploadDirServer, 0775, true);
        $originalName = basename($_FILES['file']['name']);
        $safeName = preg_replace('/[^A-Za-z0-9_.-]/', '_', $originalName);
        $newFilename = time() . '_' . $safeName;
        $targetServerPath = $uploadDirServer . $newFilename;
        if (move_uploaded_file($_FILES['file']['tmp_name'], $targetServerPath)) {
            $webPath = 'uploads/' . $newFilename;
            $stmt = $pdo->prepare("INSERT INTO files (folder_id, filename, filepath) VALUES (?, ?, ?)");
            $stmt->execute([$folder_id, $originalName, $webPath]);
        } else {
            $uploadError = 'Impossible de déplacer le fichier sur le serveur.';
        }
    } else {
        $uploadError = 'Aucun fichier sélectionné.';
    }
    header('Location: files.php?folder_id=' . $folder_id); exit;
}

// Récupération dossiers et fichiers
$folder_id = isset($_GET['folder_id']) ? (int)$_GET['folder_id'] : 0;
$folders = $pdo->query("SELECT * FROM folders ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);
$filesStmt = $pdo->prepare("SELECT f.*, fo.name AS folder_name, fo.id AS folder_id FROM files f JOIN folders fo ON f.folder_id = fo.id ORDER BY f.id DESC");
$filesStmt->execute();
$allFiles = $filesStmt->fetchAll(PDO::FETCH_ASSOC);

// Extensions non visualisables
$blockedExt = ['doc', 'docx', 'xls', 'xlsx', 'ppt', 'pptx'];

// --- Fonctions utilitaires ---
function buildFolderOptions($folders, $parent_id = null, $level = 0, $selected = 0) {
    foreach ($folders as $folder) {
        if (($folder['parent_id'] ?? null) == $parent_id) {
            $indent = str_repeat('&nbsp;&nbsp;&nbsp;', $level);
            $sel = ($folder['id'] == $selected) ? 'selected' : '';
            echo "<option value='{$folder['id']}' $sel>$indent" . htmlspecialchars($folder['name']) . "</option>";
            buildFolderOptions($folders, $folder['id'], $level + 1, $selected);
        }
    }
}

// Fonction pour construire le chemin complet d'un dossier
function getFolderPath($folders, $folderId) {
    $map = [];
    foreach ($folders as $f) $map[$f['id']] = $f;

    $path = [];
    while (isset($map[$folderId])) {
        array_unshift($path, $map[$folderId]['name']);
        $folderId = $map[$folderId]['parent_id'];
    }
    return implode('/', $path);
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Admin - Gérer les fichiers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }

.navbar-custom { background-color: #000; }
.navbar-custom .btn-outline-light { color: #fff; font-weight: 600; }
.navbar-custom .btn-outline-light:hover { color: #ff4d4d; }

.dashboard-container { max-width: 1000px; margin: 40px auto; }
.dashboard-title { font-size: 2rem; font-weight: 600; text-align: center; margin-bottom: 25px; }

.form-upload { display: flex; gap: 10px; margin-bottom: 20px; flex-wrap: wrap; }
.form-upload select { width: 250px; }
.form-upload input[type="file"] { flex: 1; }

.btn-dashboard { background-color: #ff4d4d; color: #fff; font-weight: 600; border-radius: 6px; display: flex; align-items: center; gap: 5px; transition: all 0.2s; }
.btn-dashboard:hover { background-color: #e63c3c; transform: translateY(-2px); }

.table-modern { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
.table-modern th { background-color: #000; color: #fff; font-weight: 600; text-align: left; padding: 12px; }
.table-modern td { padding: 12px; vertical-align: middle; }
.table-modern tbody tr { transition: background 0.2s; }
.table-modern tbody tr:hover { background-color: #f1f3f5; }
.table-actions { display: flex; justify-content: flex-end; gap: 5px; }
.table-actions .btn-sm { padding: 0.25rem 0.5rem; font-size: 0.85rem; }

.modal-content { border-radius: 8px; border: 1px solid #dee2e6; background-color: #ffffff; }
.modal-header { background-color: #f1f3f5; border-bottom: 1px solid #dee2e6; }
.modal-title { font-weight: 600; color: #212529; }
.modal-footer { border-top: 1px solid #dee2e6; }
.modal-footer .btn-dashboard { min-width: 100px; }
</style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom p-2">
    <div class="container-fluid">
        <a class="btn btn-outline-light" href="index.php"><i class="bi bi-arrow-left"></i> Retour</a>
        <a href="logout.php" class="btn btn-outline-light ms-auto"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
    </div>
</nav>

<div class="dashboard-container">
    <div class="dashboard-title"><i class="bi bi-file-earmark-fill"></i> Gérer les Fichiers</div>

    <form method="post" enctype="multipart/form-data" class="form-upload w-100">
        <select name="folder_id" class="form-select" required>
            <option value="">-- Choisir un dossier --</option>
            <?php buildFolderOptions($folders, null, 0, $folder_id); ?>
        </select>
        <input type="file" name="file" class="form-control" required>
        <button type="submit" name="upload" class="btn btn-dashboard"><i class="bi bi-upload"></i> Uploader</button>
    </form>

    <?php if ($uploadError): ?><div class="alert alert-danger"><?= htmlspecialchars($uploadError) ?></div><?php endif; ?>

    <table class="table-modern">
        <thead>
            <tr>
                <th>Nom</th>
                <th>Dossier</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        <?php foreach ($allFiles as $file):
            $ext = strtolower(pathinfo($file['filename'], PATHINFO_EXTENSION));
            $isBlocked = in_array($ext, $blockedExt);
            $folderPath = getFolderPath($folders, $file['folder_id']);
        ?>
            <tr>
                <td><?= htmlspecialchars($file['filename']) ?></td>
                <td><?= htmlspecialchars($folderPath) ?></td>
                <td class="table-actions">
                    <?php if ($isBlocked): ?>
                        <button class="btn btn-dashboard btn-sm" disabled><i class="bi bi-eye-slash-fill"></i> Voir</button>
                    <?php else: ?>
                        <a class="btn btn-dashboard btn-sm" href="../<?= $file['filepath'] ?>" target="_blank"><i class="bi bi-eye-fill"></i> Voir</a>
                    <?php endif; ?>
                    <a href="files.php?delete=<?= $file['id'] ?>" class="btn btn-dashboard btn-sm" onclick="return confirm('Supprimer ce fichier ?')"><i class="bi bi-trash-fill"></i> Supprimer</a>
                    <button type="button" class="btn btn-dashboard btn-sm" data-bs-toggle="modal" data-bs-target="#renameModal<?= $file['id'] ?>"><i class="bi bi-pencil-fill"></i> Renommer</button>

                    <div class="modal fade" id="renameModal<?= $file['id'] ?>" tabindex="-1" aria-hidden="true">
                      <div class="modal-dialog">
                        <div class="modal-content">
                          <form method="post">
                              <div class="modal-header">
                                <h5 class="modal-title">Renommer le fichier</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                              </div>
                              <div class="modal-body">
                                <input type="hidden" name="file_id" value="<?= $file['id'] ?>">
                                <input type="text" name="new_name" class="form-control" value="<?= htmlspecialchars($file['filename']) ?>" required>
                              </div>
                              <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                                <button type="submit" name="rename" class="btn btn-dashboard"><i class="bi bi-check-lg"></i> Enregistrer</button>
                              </div>
                          </form>
                        </div>
                      </div>
                    </div>

                </td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
