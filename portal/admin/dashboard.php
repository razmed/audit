<?php
session_start();
require_once '../db.php';
require_once '../functions.php';
if (!is_logged_in()) redirect('login.php');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-4">
        <h1 class="mb-4">⚙️ Panneau Admin</h1>
        <a href="logout.php" class="btn btn-danger mb-3">Se déconnecter</a>
        <h2>Dossiers</h2>
        <a href="folder_create.php" class="btn btn-success mb-3">➕ Nouveau Dossier</a>
        <table class="table table-bordered">
            <tr><th>ID</th><th>Nom</th><th>Actions</th></tr>
            <?php
            $stmt = $pdo->query("SELECT * FROM folders");
            while ($f = $stmt->fetch(PDO::FETCH_ASSOC)) {
                echo '<tr>';
                echo '<td>'.$f['id'].'</td>';
                echo '<td>'.htmlspecialchars($f['name']).'</td>';
                echo '<td>';
                echo '<a class="btn btn-sm btn-primary" href="files.php?folder_id='.$f['id'].'">📂 Gérer</a> ';
                echo '<a class="btn btn-sm btn-warning" href="folder_edit.php?id='.$f['id'].'">✏️ Modifier</a> ';
                echo '<a class="btn btn-sm btn-danger" href="folder_delete.php?id='.$f['id'].'" onclick="return confirm(\'Supprimer ?\')">🗑️ Supprimer</a>';
                echo '</td>';
                echo '</tr>';
            }
            ?>
        </table>
    </div>
</body>
</html>
