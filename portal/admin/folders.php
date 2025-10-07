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

// Créer la table si elle n'existe pas
$pdo->exec("
CREATE TABLE IF NOT EXISTS folders (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    parent_id INT DEFAULT NULL,
    FOREIGN KEY (parent_id) REFERENCES folders(id) ON DELETE CASCADE
) ENGINE=InnoDB;
");

// Vérifie si la colonne parent_id existe sinon l'ajoute
$columns = $pdo->query("SHOW COLUMNS FROM folders LIKE 'parent_id'")->fetch();
if (!$columns) {
    $pdo->exec("ALTER TABLE folders ADD parent_id INT DEFAULT NULL");
}

// Ajouter un dossier
if (isset($_POST['add'])) {
    $name = trim($_POST['name']);
    $parent_id = !empty($_POST['parent_id']) ? (int)$_POST['parent_id'] : NULL;
    if ($name !== '') {
        $stmt = $pdo->prepare("INSERT INTO folders (name, parent_id) VALUES (?, ?)");
        $stmt->execute([$name, $parent_id]);
    }
    header('Location: folders.php');
    exit;
}

// Supprimer un dossier
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM folders WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: folders.php');
    exit;
}

// Renommer un dossier
if (isset($_POST['rename'])) {
    $id = (int) $_POST['id'];
    $newName = trim($_POST['new_name']);
    if ($newName !== '') {
        $stmt = $pdo->prepare("UPDATE folders SET name = ? WHERE id = ?");
        $stmt->execute([$newName, $id]);
    }
    header('Location: folders.php');
    exit;
}

// Récupération des dossiers
$folders = $pdo->query("SELECT * FROM folders ORDER BY name ASC")->fetchAll(PDO::FETCH_ASSOC);

// Fonction récursive pour afficher l’arborescence avec flèche
function displayFolders($folders, $parent_id = null, $level = 0) {
    foreach ($folders as $folder) {
        if (($folder['parent_id'] ?? null) == $parent_id) {
            $indent = str_repeat('<span style="display:inline-block;width:'.($level*20).'px"></span>', 1);
            $hasChildren = false;
            foreach ($folders as $f) {
                if (($f['parent_id'] ?? null) == $folder['id']) { $hasChildren = true; break; }
            }

            $rowClass = $level === 0 ? '' : 'child-folder';
            echo "<tr class='folder-row {$rowClass}' data-parent='{$parent_id}' data-id='{$folder['id']}'>";
            echo "<td>$indent";
            if ($hasChildren) {
                echo "<i class='bi bi-caret-right-fill toggle-arrow' style='cursor:pointer;' data-id='{$folder['id']}'></i> ";
            } else {
                echo "<span style='display:inline-block;width:12px'></span> ";
            }
            echo "<span class='folder-name' data-id='{$folder['id']}' style='cursor:pointer;'>{$folder['name']}</span></td>";
            echo "<td class='table-actions'>
                    <a href='?delete={$folder['id']}' class='btn btn-dashboard btn-sm' onclick=\"return confirm('Supprimer ce dossier ?')\">
                        <i class='bi bi-trash-fill'></i> Supprimer
                    </a>
                    <button type='button' class='btn btn-dashboard btn-sm' data-bs-toggle='modal' data-bs-target='#renameModal{$folder['id']}'>
                        <i class='bi bi-pencil-fill'></i> Renommer
                    </button>
                    <button type='button' class='btn btn-dashboard btn-sm btn-new-subfolder' data-id='{$folder['id']}' data-bs-toggle='modal' data-bs-target='#addModal'>
                        <i class='bi bi-plus-circle-fill'></i> Nouveau
                    </button>
                </td>";
            echo "</tr>";

            // Modal renommer dossier
            echo "
            <div class='modal fade' id='renameModal{$folder['id']}' tabindex='-1' aria-hidden='true'>
              <div class='modal-dialog'>
                <div class='modal-content'>
                  <form method='post'>
                      <div class='modal-header'>
                        <h5 class='modal-title'>Renommer le dossier</h5>
                        <button type='button' class='btn-close' data-bs-dismiss='modal'></button>
                      </div>
                      <div class='modal-body'>
                        <input type='hidden' name='id' value='{$folder['id']}'>
                        <input type='text' name='new_name' class='form-control' value='".htmlspecialchars($folder['name'])."' required>
                      </div>
                      <div class='modal-footer'>
                        <button type='button' class='btn btn-secondary' data-bs-dismiss='modal'>Annuler</button>
                        <button type='submit' name='rename' class='btn btn-dashboard'><i class='bi bi-check-lg'></i> Enregistrer</button>
                      </div>
                  </form>
                </div>
              </div>
            </div>
            ";

            displayFolders($folders, $folder['id'], $level + 1);
        }
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Admin - Gérer les Dossiers</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
<style>
body { background-color: #f8f9fa; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
.navbar-custom { background-color: #000; }
.navbar-custom .btn-outline-light { color: #fff; font-weight: 600; }
.navbar-custom .btn-outline-light:hover { color: #ff4d4d; }
.dashboard-container { max-width: 1000px; margin: 40px auto; }
.dashboard-title { font-size: 2rem; font-weight: 600; text-align: center; margin-bottom: 25px; }
.btn-dashboard { background-color: #ff4d4d; color: #fff; font-weight: 600; border-radius: 6px; display: flex; align-items: center; gap: 5px; transition: all 0.2s; }
.btn-dashboard:hover { background-color: #e63c3c; transform: translateY(-2px); }
.table-modern { width: 100%; border-collapse: separate; border-spacing: 0; border: 1px solid #dee2e6; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 8px rgba(0,0,0,0.05); }
.table-modern th { background-color: #000; color: #fff; font-weight: 600; text-align: left; padding: 12px; }
.table-modern td { padding: 12px; vertical-align: middle; }
.table-actions { display: flex; justify-content: flex-end; gap: 5px; }
.modal-content { border-radius: 8px; border: 1px solid #dee2e6; background-color: #ffffff; }
.modal-header { background-color: #f1f3f5; border-bottom: 1px solid #dee2e6; }
.modal-title { font-weight: 600; color: #212529; }
.modal-footer { border-top: 1px solid #dee2e6; }
.modal-footer .btn-dashboard { min-width: 100px; }
.folder-row[data-parent] { transition: all 0.3s ease; }
.child-folder { display: none; }
.toggle-arrow { transition: transform 0.3s ease; margin-right: 4px; display:inline-block; }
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
    <div class="dashboard-title"><i class="bi bi-folder-fill"></i> Gérer les Dossiers</div>

    <!-- Bouton "Nouveau" global pour la racine -->
    <button type="button" class="btn btn-dashboard mb-3" data-bs-toggle="modal" data-bs-target="#addModal" onclick="document.getElementById('modal_parent_id').value = '';">
        <i class="bi bi-plus-circle-fill"></i> Nouveau
    </button>

    <!-- Modal pour ajouter un dossier -->
    <div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form method="post">
              <div class="modal-header">
                <h5 class="modal-title">Créer un nouveau dossier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
              </div>
              <div class="modal-body">
                <input type="hidden" name="parent_id" id="modal_parent_id">
                <input type="text" name="name" class="form-control" placeholder="Nom du dossier" required>
              </div>
              <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Annuler</button>
                <button type="submit" name="add" class="btn btn-dashboard"><i class="bi bi-check-lg"></i> Créer</button>
              </div>
          </form>
        </div>
      </div>
    </div>

    <table class="table-modern">
        <thead>
            <tr>
                <th>Nom</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            <?php displayFolders($folders); ?>
        </tbody>
    </table>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Boutons "Nouveau" pour sous-dossiers
document.querySelectorAll('.btn-new-subfolder').forEach(btn => {
    btn.addEventListener('click', function() {
        document.getElementById('modal_parent_id').value = this.getAttribute('data-id');
    });
});

// Clic simple pour ouvrir/fermer les sous-dossiers avec flèche animée
document.querySelectorAll('.folder-name, .toggle-arrow').forEach(el => {
    el.addEventListener('click', function() {
        const id = this.getAttribute('data-id');
        const arrow = document.querySelector(`.toggle-arrow[data-id='${id}']`);
        const children = document.querySelectorAll(`.folder-row[data-parent='${id}']`);

        children.forEach(child => {
            if (child.style.display === 'none' || child.style.display === '') {
                child.style.display = 'table-row';
            } else {
                child.style.display = 'none';
                const subId = child.getAttribute('data-id');
                document.querySelectorAll(`.folder-row[data-parent='${subId}']`).forEach(sub => sub.style.display='none');
            }
        });

        if (arrow) {
            if (arrow.style.transform === 'rotate(90deg)') {
                arrow.style.transform = 'rotate(0deg)';
            } else {
                arrow.style.transform = 'rotate(90deg)';
            }
        }
    });
});
</script>
</body>
</html>
