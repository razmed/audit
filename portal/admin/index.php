<?php
session_start();

// Vérifier si admin connecté
if (!isset($_SESSION['admin']) || $_SESSION['admin'] !== true) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Admin - Tableau de Bord</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa; /* Blanc type NextCloud */
            color: #212529;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .navbar-custom {
            background-color: #000; /* Navbar noire */
        }

        .navbar-custom .navbar-brand {
            color: #ffffff;
            font-weight: 600;
        }

        .navbar-custom .navbar-brand:hover {
            color: #ff4d4d;
        }

        .btn-dashboard {
            background-color: #ff4d4d;
            color: #ffffff;
            font-weight: 600;
            font-size: 1.2rem;
            padding: 2rem 2.5rem;
            border-radius: 8px;
            transition: transform 0.2s, box-shadow 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-dashboard i {
            transition: text-shadow 0.3s;
        }

        .btn-dashboard:hover {
            background-color: #e63c3c;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        }

        .btn-dashboard:hover i {
            text-shadow: 0 0 8px rgba(255, 255, 255, 0.7);
        }

        .dashboard-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
            padding-top: 60px;
        }

        .dashboard-title {
            font-size: 2rem;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .dashboard-subtitle {
            font-size: 1.1rem;
            color: #495057;
            margin-bottom: 40px;
        }

        .dashboard-buttons {
            display: flex;
            gap: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-custom">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.php"><i class="bi bi-house-fill"></i> Accueil</a>
            <div class="d-flex">
                <a href="logout.php" class="btn btn-outline-light"><i class="bi bi-box-arrow-right"></i> Déconnexion</a>
            </div>
        </div>
    </nav>

    <div class="dashboard-container">
        <div class="dashboard-title">Bienvenue dans le panneau d'administration</div>
        <div class="dashboard-subtitle">Choisissez une action :</div>

        <div class="dashboard-buttons">
            <a href="folders.php" class="btn btn-dashboard">
                <i class="bi bi-folder-fill"></i> Gérer les Dossiers
            </a>
            <a href="files.php" class="btn btn-dashboard">
                <i class="bi bi-file-earmark-fill"></i> Gérer les Fichiers
            </a>
        </div>
    </div>
</body>
</html>
