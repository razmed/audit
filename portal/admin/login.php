<?php
session_start();

// Si déjà connecté, rediriger
if (isset($_SESSION['admin']) && $_SESSION['admin'] === true) {
    header('Location: index.php');
    exit;
}

// Gestion du formulaire
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if ($username === 'admin' && $password === 'admin') {
        $_SESSION['admin'] = true;
        header('Location: index.php');
        exit;
    } else {
        $error = 'Identifiants incorrects';
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Connexion - Interface Employer</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
    /* Background flouté */
    body::before {
        content: "";
        position: fixed;
        top: 0; left: 0;
        width: 100%; height: 100%;
        background-image: url('background.jpg'); /* <- changez ici le nom de l'image */
        background-size: cover;
        background-position: center;
        filter: blur(8px);
        z-index: -1;
    }

    body {
        background-color: rgba(255,255,255,0.2);
        color: #212529;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        height: 100vh;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: flex-start;
        padding-top: 50px;
    }

    .logo {
        display: block;
        margin: 0 auto 15px auto;
        max-width: 120px;
        height: auto;
    }

    .company-title {
        font-size: 2.5rem;
        font-weight: 700;
        color: #ffffff;
        text-align: center;
        margin-bottom: 5px;
        text-shadow: 1px 1px 6px rgba(0,0,0,0.6);
    }

    .app-name {
        font-size: 1.2rem;
        font-weight: 500;
        color: #ffffff;
        text-align: center;
        margin-bottom: 40px;
        text-shadow: 1px 1px 6px rgba(0,0,0,0.6);
    }

    .card {
        background-color: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(5px);
        border: 1px solid #dee2e6;
        border-radius: 12px;
        padding: 30px;
        box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        width: 100%;
        max-width: 400px;
    }

    .card-body h3 {
        color: #212529;
        text-align: center;
        font-weight: 600;
        margin-bottom: 30px;
        font-size: 1.5rem;
    }

    .form-label { color: #495057; font-weight: 600; }

    .form-control {
        background-color: #f1f3f5;
        border: 1px solid #ced4da;
        color: #212529;
        transition: all 0.3s;
        height: 45px;
    }

    .form-control:focus {
        background-color: #ffffff;
        color: #212529;
        border-color: #ff4d4d;
        box-shadow: none;
    }

    .btn-primary {
        background-color: #ff4d4d;
        border: none;
        color: #ffffff;
        font-weight: 600;
        transition: background-color 0.3s;
        height: 45px;
    }

    .btn-primary:hover { background-color: #e63c3c; }

    .alert-danger {
        background-color: #f8d7da;
        border-color: #f5c2c7;
        color: #842029;
    }
</style>
</head>
<body>
    <!-- Logo -->
    <img src="logo.png" alt="Logo Société" class="logo">

    <div class="company-title">Société National des Travaux Publics</div>
    <div class="app-name">Interface Employer</div>
    
    <div class="container d-flex justify-content-center align-items-center">
        <div class="card shadow-sm">
            <div class="card-body">
                <h3>Connexion</h3>
                <?php if ($error): ?>
                    <div class="alert alert-danger"><?= $error ?></div>
                <?php endif; ?>

                <form method="post">
                    <div class="mb-3">
                        <input type="text" name="username" id="username" class="form-control" placeholder="Utilisateur" required>
                    </div>
                    <div class="mb-3">
                        <input type="password" name="password" id="password" class="form-control" placeholder="Mot de passe" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
