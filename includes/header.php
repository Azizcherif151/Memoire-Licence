<?php
session_start();
// Si l'utilisateur n'est pas connecté et n'est pas sur la page login, on le redirige
if (!isset($_SESSION['id_utilisateur']) && basename($_SERVER['PHP_SELF']) != 'login.php') {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>GLORY IMPACT - Gestion</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
</head>
<body class="bg-light">
<nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4 shadow">
    <div class="container">
        <a class="navbar-brand fw-bold" href="index.php">GLORY IMPACT</a>
       <div class="collapse navbar-collapse" id="navbarNav">
    <ul class="navbar-nav me-auto">
        <li class="nav-item">
            <a class="nav-link text-white" href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="clients.php"><i class="bi bi-people"></i> Clients</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="evenements.php"><i class="bi bi-calendar-event"></i> Événements</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="prestataires.php"><i class="bi bi-truck"></i> Prestataires</a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="archives.php"><i class="bi bi-archive"></i> Archives</a>
        </li>
    </ul>
    <div class="d-flex align-items-center">
        <span class="navbar-text text-white me-3 small">
             <i class="bi bi-person-badge"></i> <?php echo $_SESSION['nom_utilisateur']; ?> (<?php echo $_SESSION['role']; ?>)
        </span>
        <a href="logout.php" class="btn btn-outline-light btn-sm">Déconnexion</a>
    </div>
</div>
    </div>
</nav>
<div class="container">