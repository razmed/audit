<?php
try {
    $pdo = new PDO('mysql:host=localhost;dbname=portal;charset=utf8', 'root', '');
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (Exception $e) {
    die('Erreur connexion MySQL : ' . $e->getMessage());
}
?>