<?php 
require_once 'includes/header.php'; 
require_once 'config/db.php';

// 1. Vérifier l'ID de l'événement
if (!isset($_GET['id'])) {
    header("Location: evenements.php");
    exit();
}

$id_ev = $_GET['id'];
// Dans la partie PHP de planning.php
if (isset($_POST['cloturer'])) {
    
    // SÉCURITÉ : Bloquer si c'est un agent qui tente de forcer l'envoi
    if($_SESSION['role'] == 'agent') {
        echo "<div class='alert alert-danger'>Action interdite pour votre profil.</div>";
    } else {
        $obs = htmlspecialchars($_POST['observations']);
        // ... Ton code de mise à jour SQL ici ...
    }
}
// 2. Action : Valider une tâche (Mise à jour du statut)
if (isset($_GET['action']) && $_GET['action'] == 'valider' && isset($_GET['tache_id'])) {
    $t_id = $_GET['tache_id'];
    $update = $pdo->prepare("UPDATE planning SET statut_tache = 'termine' WHERE id_tache = ?");
    $update->execute([$t_id]);
    header("Location: planning.php?id=$id_ev");
}

// 3. Action : Ajouter une tâche (E6 / E8)
if (isset($_POST['ajouter_tache'])) {
    $libelle = htmlspecialchars($_POST['libelle_tache']);
    $acteur = $_POST['acteur'];
    $ins = $pdo->prepare("INSERT INTO planning (id_evenement, libelle_tache, acteur_concerne, statut_tache) VALUES (?, ?, ?, 'a_faire')");
    $ins->execute([$id_ev, $libelle, $acteur]);
}

// 4. Action : Clôturer l'événement (E10)
if (isset($_POST['cloturer'])) {
    $obs = htmlspecialchars($_POST['observations']);
    // On ferme l'événement
    $upd = $pdo->prepare("UPDATE evenements SET statut_evenement = 'cloture' WHERE id_evenement = ?");
    $upd->execute([$id_ev]);
    // On archive l'observation finale dans le planning
    $ins_obs = $pdo->prepare("INSERT INTO planning (id_evenement, libelle_tache, acteur_concerne, statut_tache, observations) VALUES (?, 'BILAN FINAL', 'Responsable', 'termine', ?)");
    $ins_obs->execute([$id_ev, $obs]);
}

// 5. Récupération des données
$stmt = $pdo->prepare("SELECT e.*, c.nom_complet FROM evenements e JOIN clients c ON e.id_client = c.id_client WHERE e.id_evenement = ?");
$stmt->execute([$id_ev]);
$event = $stmt->fetch();

$taches = $pdo->prepare("SELECT * FROM planning WHERE id_evenement = ?");
$taches->execute([$id_ev]);
$liste_taches = $taches->fetchAll();
?>

<div class="row mb-4">
    <div class="col-md-8">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="evenements.php">Événements</a></li>
                <li class="breadcrumb-item active">Planning</li>
            </ol>
        </nav>
        <h2 class="fw-bold">Projet : <?php echo $event['libelle_evenement']; ?></h2>
        <p class="text-muted">Client : <strong><?php echo $event['nom_complet']; ?></strong> | Code : <span class="badge bg-dark"><?php echo $event['num_suivi_unique']; ?></span></p>
    </div>
    <div class="col-md-4 text-end">
        <?php if($_SESSION['role'] != 'agent' && $event['statut_evenement'] != 'cloture'): ?>
            <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTache">
                <i class="bi bi-plus"></i> Ajouter une mission
            </button>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white fw-bold">Checklist d'exécution</div>
            <div class="card-body p-0">
                <table class="table mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Mission</th>
                            <th>Responsable</th>
                            <th>Statut</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($liste_taches as $t): ?>
                        <tr class="<?php echo ($t['statut_tache'] == 'termine') ? 'table-success text-muted' : ''; ?>">
                            <td><?php echo $t['libelle_tache']; ?></td>
                            <td><span class="badge bg-light text-dark border"><?php echo $t['acteur_concerne']; ?></span></td>
                            <td>
                                <?php if($t['statut_tache'] == 'a_faire' && $event['statut_evenement'] != 'cloture'): ?>
                                    <a href="planning.php?id=<?php echo $id_ev; ?>&action=valider&tache_id=<?php echo $t['id_tache']; ?>" class="btn btn-sm btn-warning">Valider</a>
                                <?php else: ?>
                                    <span class="text-success fw-bold"><i class="bi bi-check-all"></i> Terminé</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card bg-info text-white mb-3 border-0 shadow-sm">
            <div class="card-body">
                <h6>Logistique</h6>
                <small><i class="bi bi-geo-alt"></i> <?php echo $event['lieu']; ?></small><br>
                <small><i class="bi bi-calendar-event"></i> <?php echo date('d/m/Y', strtotime($event['date_evenement'])); ?></small>
            </div>
        </div>

        <?php if($event['statut_evenement'] != 'cloture'): ?>
    
    <?php if($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'responsable'): ?>
        <div class="card border-danger shadow-sm">
            <div class="card-body">
                <h6 class="text-danger fw-bold">Clôture du projet (E10)</h6>
                <form method="POST">
                    <textarea name="observations" class="form-control form-control-sm mb-2" placeholder="Observations finales (E7)..." required></textarea>
                    <button type="submit" name="cloturer" class="btn btn-danger btn-sm w-100">Clôturer & Archiver</button>
                </form>
            </div>
        </div>
    <?php endif; ?>

<?php else: ?>
    <div class="alert alert-secondary text-center fw-bold">ÉVÉNEMENT ARCHIVÉ</div>
<?php endif; ?>
    </div>
</div>

<div class="modal fade" id="modalTache" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5>Nouvelle Tâche</h5></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Libellé</label>
                    <input type="text" name="libelle_tache" class="form-control" placeholder="Ex: Livraison sono" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Acteur</label>
                    <select name="acteur" class="form-select">
                        <option value="Equipe Technique">Équipe Technique</option>
                        <option value="Prestataire">Prestataire Externe</option>
                        <option value="Secrétariat">Secrétariat</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="ajouter_tache" class="btn btn-primary">Attribuer</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>