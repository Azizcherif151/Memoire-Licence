<?php 
require_once 'includes/header.php'; 
require_once 'config/db.php';

// Statistiques pour l'Évaluation
$total_ev = $pdo->query("SELECT COUNT(*) FROM evenements")->fetchColumn();
$clotures = $pdo->query("SELECT COUNT(*) FROM evenements WHERE statut_evenement = 'cloture'")->fetchColumn();
$en_cours = $total_ev - $clotures;

// Taux de réussite (tâches terminées vs total)
$taches_total = $pdo->query("SELECT COUNT(*) FROM planning")->fetchColumn();
$taches_done = $pdo->query("SELECT COUNT(*) FROM planning WHERE statut_tache = 'termine'")->fetchColumn();
$taux = ($taches_total > 0) ? round(($taches_done / $taches_total) * 100) : 0;
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h1 class="fw-bold">Tableau de Bord & Évaluation</h1>
        <p class="text-muted">Analyse de performance du système EventFlow.</p>
    </div>
</div>

<div class="row mb-4 text-center">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <h2 class="text-primary fw-bold"><?php echo $total_ev; ?></h2>
            <small class="text-uppercase fw-bold text-muted">Total Projets</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <h2 class="text-warning fw-bold"><?php echo $en_cours; ?></h2>
            <small class="text-uppercase fw-bold text-muted">En cours</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3">
            <h2 class="text-success fw-bold"><?php echo $clotures; ?></h2>
            <small class="text-uppercase fw-bold text-muted">Terminés</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm p-3 bg-primary text-white">
            <h2 class="fw-bold"><?php echo $taux; ?>%</h2>
            <small class="text-uppercase fw-bold">Efficacité (Tâches)</small>
        </div>
    </div>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <h5>Progression Globale des Missions</h5>
        <div class="progress" style="height: 30px;">
            <div class="progress-bar progress-bar-striped progress-bar-animated bg-success" 
                 role="progressbar" style="width: <?php echo $taux; ?>%">
                 <?php echo $taux; ?>% des tâches validées
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>