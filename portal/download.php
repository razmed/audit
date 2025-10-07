<?php
require_once 'db.php';

if (!isset($_GET['id'])) {
    die("Fichier introuvable.");
}

$id = (int) $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM files WHERE id = ?");
$stmt->execute([$id]);
$file = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$file) {
    die("Fichier introuvable.");
}

// Construire le chemin serveur à partir du chemin web enregistré
$serverPath = __DIR__ . '/' . $file['filepath']; // __DIR__ = dossier portal/

if (!file_exists($serverPath)) {
    // debug utile si problème : afficher le chemin attendu
    die("Fichier introuvable. Chemin attendu : " . htmlspecialchars($serverPath));
}

$mime = mime_content_type($serverPath) ?: 'application/octet-stream';
header('Content-Description: File Transfer');
header('Content-Type: ' . $mime);
header('Content-Disposition: attachment; filename="' . basename($file['filename']) . '"');
header('Content-Length: ' . filesize($serverPath));
readfile($serverPath);
exit;
