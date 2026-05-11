<?php 
require_once 'config/db.php';
$projet = null;
$taches = [];

if (isset($_POST['code_suivi'])) {
    $code = htmlspecialchars($_POST['code_suivi']);
    $stmt = $pdo->prepare("SELECT * FROM evenements WHERE num_suivi_unique = ?");
    $stmt->execute([$code]);
    $projet = $stmt->fetch();
    
    if ($projet) {
        $st = $pdo->prepare("SELECT * FROM planning WHERE id_evenement = ?");
        $st->execute([$projet['id_evenement']]);
        $taches = $st->fetchAll();
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Suivi de mon Projet - GLORY IMPACT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <div class="text-center mb-5">
        <h1 class="fw-bold text-primary">Espace Suivi Client</h1>
        <p>Entrez votre code de reçu pour voir l'évolution de votre événement.</p>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <form method="POST" class="input-group mb-4 shadow-sm">
                <input type="text" name="code_suivi" class="form-control" placeholder="Ex: GLORY-XXXXXX" required>
                <button class="btn btn-primary" type="submit">Rechercher</button>
            </form>

            <?php if ($projet): ?>
                <div class="card shadow border-0">
                    <div class="card-header bg-dark text-white fw-bold">
                        Projet : <?php echo $projet['libelle_evenement']; ?>
                    </div>
                    <div class="card-body">
                        <p>Statut global : <strong><?php echo strtoupper($projet['statut_evenement']); ?></strong></p>
                        <ul class="list-group list-group-flush">
                            <?php foreach($taches as $t): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <?php echo $t['libelle_tache']; ?>
                                    <?php if($t['statut_tache'] == 'termine'): ?>
                                        <span class="badge bg-success">Terminé</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">En cours</span>
                                    <?php endif; ?>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php elseif (isset($_POST['code_suivi'])): ?>
                <div class="alert alert-danger text-center">Code invalide ou projet introuvable.</div>
            <?php endif; ?>
        </div>
    </div>
</div>
</body>
</html>