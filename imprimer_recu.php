<?php 
require_once 'config/db.php';

if (!isset($_GET['id'])) { die("ID manquant"); }
if($_SESSION['role'] == 'agent') { die("Accès refusé : Droits insuffisants pour générer des documents."); }
$stmt = $pdo->prepare("SELECT e.*, c.nom_complet, c.telephone FROM evenements e JOIN clients c ON e.id_client = c.id_client WHERE e.id_evenement = ?");
$stmt->execute([$_GET['id']]);
$ev = $stmt->fetch();

if (!$ev) { die("Événement introuvable"); }
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>REÇU - <?php echo $ev['num_suivi_unique']; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .ticket { max-width: 500px; margin: 20px auto; border: 2px solid #000; padding: 20px; font-family: 'Courier New', Courier, monospace; }
        .header-recu { border-bottom: 1px dashed #000; margin-bottom: 15px; padding-bottom: 10px; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body onload="window.print()">

<div class="ticket">
    <div class="header-recu text-center">
        <h4 class="fw-bold">GLORY IMPACT</h4>
        <p class="small mb-0">Agence de Gestion Événementielle</p>
        <p class="small">Contact: +225 XX XX XX XX</p>
    </div>

    <div class="text-center mb-3">
        <h5 class="fw-bold">REÇU DE VALIDATION (E12)</h5>
        <p>Code de suivi : <strong><?php echo $ev['num_suivi_unique']; ?></strong></p>
    </div>

    <div class="content mb-4">
        <p><strong>Client :</strong> <?php echo $ev['nom_complet']; ?></p>
        <p><strong>Événement :</strong> <?php echo $ev['libelle_evenement']; ?></p>
        <p><strong>Type :</strong> <?php echo $ev['type_evenement']; ?></p>
        <p><strong>Date :</strong> <?php echo date('d/m/Y', strtotime($ev['date_evenement'])); ?></p>
        <p><strong>Lieu :</strong> <?php echo $ev['lieu']; ?></p>
        <hr>
        <h5 class="text-end">Budget : <?php echo number_format($ev['budget_total'], 0, ',', ' '); ?> FCFA</h5>
    </div>

    <div class="footer-recu text-center small mt-5">
        <p>Validé le <?php echo date('d/m/Y à H:i'); ?></p>
        <p>Merci de votre confiance !</p>
    </div>
</div>

<div class="text-center mt-3 no-print">
    <button onclick="window.print()" class="btn btn-primary">Imprimer le reçu</button>
    <a href="evenements.php" class="btn btn-secondary">Retour</a>
</div>

</body>
</html>