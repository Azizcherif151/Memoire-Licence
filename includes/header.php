<?php
session_start();
// Sécurité : Si l'utilisateur n'est pas connecté, retour au login
if (!isset($_SESSION['id_utilisateur']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GLORY IMPACT - Gestion Événementielle</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <style>
        .navbar { background-color: #0d6efd !important; }
        .nav-link:hover { background: rgba(255,255,255,0.1); border-radius: 5px; }
    </style>
</head>
<body class="bg-light">

<nav class="navbar navbar-expand-lg navbar-dark shadow-sm mb-4">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">GLORY IMPACT</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link text-white" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-white" href="evenements.php"><i class="bi bi-calendar-event"></i> Événements</a>
                </li>

                <?php if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'responsable'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="clients.php"><i class="bi bi-people"></i> Clients</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="prestataires.php"><i class="bi bi-truck"></i> Prestataires</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="archives.php"><i class="bi bi-archive"></i> Archives</a>
                    </li>
                <?php endif; ?>

                <?php if($_SESSION['role'] == 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link text-white" href="utilisateurs.php"><i class="bi bi-gear-fill"></i> Utilisateurs</a>
                    </li>
                <?php endif; ?>
            </ul>

            <div class="d-flex align-items-center">
                <span class="navbar-text text-white me-3 small">
                    <i class="bi bi-person-circle"></i> 
                    <strong><?php echo htmlspecialchars($_SESSION['nom_utilisateur']); ?></strong> 
                    <span class="badge bg-dark ms-1"><?php echo ucfirst($_SESSION['role']); ?></span>
                </span>
                <a href="logout.php" class="btn btn-outline-light btn-sm fw-bold">Déconnexion</a>
            </div>
        </div>
    </div>
</nav>

<div class="container">