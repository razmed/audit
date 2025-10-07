<?php
require_once '../db.php';

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // Récupérer le fichier
    $stmt = $pdo->prepare("SELECT * FROM files WHERE id = ?");
    $stmt->execute([$id]);
    $file = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($file) {
        $filePath = '../uploads/' . $file['filename'];
        if (file_exists($filePath)) {
            unlink($filePath); // supprime le fichier physique
        }

        // Supprimer de la BDD
        $delete = $pdo->prepare("DELETE FROM files WHERE id = ?");
        $delete->execute([$id]);
    }
}

header("Location: files.php?success=1");
exit;
?>