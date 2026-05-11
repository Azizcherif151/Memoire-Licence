<?php
session_start();
require_once 'config/db.php';

$erreur = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = htmlspecialchars($_POST['nom_utilisateur']);
    $pass = $_POST['mot_de_passe'];

    $stmt = $pdo->prepare("SELECT * FROM utilisateurs WHERE nom_utilisateur = ? AND mot_de_passe = ?");
    $stmt->execute([$user, $pass]);
    $resultat = $stmt->fetch();

    if ($resultat) {
        $_SESSION['id_utilisateur'] = $resultat['id_utilisateur'];
        $_SESSION['nom_utilisateur'] = $resultat['nom_utilisateur'];
        $_SESSION['role'] = $resultat['role'];
        header("Location: index.php");
        exit();
    } else {
        $erreur = "Identifiants incorrects.";
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion - GLORY IMPACT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .card { border: none; border-radius: 15px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    </style>
</head>
<body>
<div class="card p-4" style="width: 350px;">
    <h3 class="text-center text-primary fw-bold mb-4">GLORY IMPACT</h3>
    <?php if($erreur): ?> <div class="alert alert-danger small"><?php echo $erreur; ?></div> <?php endif; ?>
    <form method="POST">
        <div class="mb-3">
            <label class="form-label">Utilisateur</label>
            <input type="text" name="nom_utilisateur" class="form-control" required>
        </div>
        <div class="mb-4">
            <label class="form-label">Mot de passe</label>
            <input type="password" name="mot_de_passe" class="form-control" required>
        </div>
        <button type="submit" class="btn btn-primary w-100">Se connecter</button>
    </form>
</div>
</body>
</html>