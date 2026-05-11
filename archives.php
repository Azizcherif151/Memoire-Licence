<?php 
require_once 'includes/header.php'; 
require_once 'config/db.php';

// On récupère uniquement les événements dont le statut est 'cloture' (Processus E10-E9)
$query = "SELECT e.*, c.nom_complet 
          FROM evenements e 
          JOIN clients c ON e.id_client = c.id_client 
          WHERE e.statut_evenement = 'cloture' 
          ORDER BY e.date_evenement DESC";

$stmt = $pdo->query($query);
$archives = $stmt->fetchAll();
?>

<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="fw-bold text-secondary">
            <i class="bi bi-archive-fill"></i> Archives des Projets (E9)
        </h2>
        <span class="badge bg-secondary"><?php echo count($archives); ?> Dossier(s) archivé(s)</span>
    </div>

    <?php if (empty($archives)): ?>
        <div class="alert alert-light border text-center shadow-sm">
            <i class="bi bi-info-circle fs-2 text-muted"></i>
            <p class="mt-2">Aucun projet n'a encore été clôturé et archivé.</p>
            <a href="evenements.php" class="btn btn-primary btn-sm">Voir les projets en cours</a>
        </div>
    <?php else: ?>
        <div class="row">
            <?php foreach ($archives as $arch): ?>
                <div class="col-md-6 mb-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                            <span class="small fw-bold">Code : <?php echo $arch['num_suivi_unique']; ?></span>
                            <i class="bi bi-file-earmark-lock2"></i>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title fw-bold text-primary"><?php echo $arch['libelle_evenement']; ?></h5>
                            <p class="card-text mb-1"><strong>Client :</strong> <?php echo $arch['nom_complet']; ?></p>
                            <p class="card-text mb-1"><strong>Date :</strong> <?php echo date('d/m/Y', strtotime($arch['date_evenement'])); ?></p>
                            <p class="card-text"><strong>Budget final :</strong> <?php echo number_format($arch['budget_total'], 0, ',', ' '); ?> FCFA</p>
                            
                            <div class="mt-3 p-2 bg-light rounded border">
                                <small class="text-muted fw-bold"><i class="bi bi-chat-left-dots"></i> Observations finales :</small>
                                <p class="small mb-0 italic">
                                    <?php 
                                    // On récupère la dernière observation (E7/E10) saisie dans le planning
                                    $obs_stmt = $pdo->prepare("SELECT observations FROM planning WHERE id_evenement = ? AND libelle_tache = 'BILAN FINAL' LIMIT 1");
                                    $obs_stmt->execute([$arch['id_evenement']]);
                                    $obs = $obs_stmt->fetch();
                                    echo $obs ? $obs['observations'] : "Aucune observation enregistrée.";
                                    ?>
                                </p>
                            </div>
                        </div>
                        <div class="card-footer bg-white border-0">
                            <a href="planning.php?id=<?php echo $arch['id_evenement']; ?>" class="btn btn-outline-secondary w-100 btn-sm">
                                Consulter le dossier complet
                            </a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

<?php require_once 'includes/footer.php'; ?>