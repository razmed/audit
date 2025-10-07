<?php
// Debug actif
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

echo "PHP marche dans index.php ✅<br>";

// Connexion simple sans db.php pour tester
try {
    $pdo = new PDO('mysql:host=localhost;dbname=portal;charset=utf8', 'root', '');
    echo "Connexion base de données réussie ✅<br>";
} catch (Exception $e) {
    echo "Erreur base de données ❌ : " . $e->getMessage();
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Portail Document</title>
</head>
<body>
    <h1>Bienvenue sur le Portail Document</h1>
</body>