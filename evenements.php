<?php 
require_once 'includes/header.php'; 
require_once 'config/db.php';

// 1. Logique pour générer un code de suivi unique (Processus E11)
function genererCodeSuivi($pdo) {
    $caracteres = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ';
    $code = 'GLORY-' . substr(str_shuffle($caracteres), 0, 6);
    return $code;
}

// 2. Traitement du formulaire d'ajout
if (isset($_POST['creer_evenement'])) {
    $libelle = htmlspecialchars($_POST['libelle']);
    $type = $_POST['type_ev'];
    $date = $_POST['date_ev'];
    $lieu = htmlspecialchars($_POST['lieu']);
    $budget = $_POST['budget'];
    $client_id = $_POST['client_id'];
    $code_suivi = genererCodeSuivi($pdo);

    $sql = "INSERT INTO evenements (libelle_evenement, type_evenement, date_evenement, lieu, budget_total, num_suivi_unique, id_client, statut_evenement) 
            VALUES (?, ?, ?, ?, ?, ?, ?, 'en_cours')";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$libelle, $type, $date, $lieu, $budget, $code_suivi, $client_id]);
    
    echo "<div class='alert alert-success'>Événement créé avec succès ! Code de suivi : <strong>$code_suivi</strong></div>";
}

// 3. Récupérer la liste des événements avec le nom du client
$query = "SELECT e.*, c.nom_complet FROM evenements e JOIN clients c ON e.id_client = c.id_client ORDER BY e.id_evenement DESC";
$evenements = $pdo->query($query)->fetchAll();

// 4. Récupérer la liste des clients pour le formulaire (le sélecteur)
$tous_clients = $pdo->query("SELECT id_client, nom_complet FROM clients")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Projets & Événements</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEvent">
        <i class="bi bi-plus-circle"></i> Nouveau Projet
    </button>
</div>

<div class="table-responsive">
    <table class="table table-bordered bg-white shadow-sm">
        <thead class="table-dark">
            <tr>
                <th>Code Suivi</th>
                <th>Événement</th>
                <th>Client</th>
                <th>Date</th>
                <th>Budget</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($evenements as $ev): ?>
            <tr>
                <td><span class="badge bg-info text-dark"><?php echo $ev['num_suivi_unique']; ?></span></td>
                <td><strong><?php echo $ev['libelle_evenement']; ?></strong><br><small class="text-muted"><?php echo $ev['type_evenement']; ?></small></td>
                <td><?php echo $ev['nom_complet']; ?></td>
                <td><?php echo date('d/m/Y', strtotime($ev['date_evenement'])); ?></td>
                <td><?php echo number_format($ev['budget_total'], 0, ',', ' '); ?> FCFA</td>
                <td>
                    <?php if($ev['statut_evenement'] == 'en_cours'): ?>
                        <span class="badge bg-warning">En cours</span>
                    <?php else: ?>
                        <span class="badge bg-success">Clôturé</span>
                    <?php endif; ?>
                </td>
                <td>
                    <a href="planing.php?id=<?php echo $ev['id_evenement']; ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-calendar-check"></i> Planning
                    </a>
                     <a href="imprimer_recu.php?id=<?php echo $ev['id_evenement']; ?>" target="_blank" class="btn btn-sm btn-dark">
    <i class="bi bi-printer"></i> Reçu
</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalEvent" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title">Lancer un nouveau projet</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Nom de l'événement</label>
                        <input type="text" name="libelle" class="form-control" placeholder="ex: Mariage de M. Koné" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Client</label>
                        <select name="client_id" class="form-select" required>
                            <?php foreach($tous_clients as $cl): ?>
                                <option value="<?php echo $cl['id_client']; ?>" <?php if(isset($_GET['client_id']) && $_GET['client_id'] == $cl['id_client']) echo 'selected'; ?>>
                                    <?php echo $cl['nom_complet']; ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Type</label>
                        <select name="type_ev" class="form-select">
                            <option>Mariage</option>
                            <option>Conférence</option>
                            <option>Anniversaire</option>
                            <option>Concert / Festival</option>
                        </select>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Date</label>
                        <input type="date" name="date_ev" class="form-control" required>
                    </div>
                    <div class="col-md-4 mb-3">
                        <label class="form-label">Budget Prévu (FCFA)</label>
                        <input type="number" name="budget" class="form-control" required>
                    </div>
                    <div class="col-md-12 mb-3">
                        <label class="form-label">Lieu</label>
                        <input type="text" name="lieu" class="form-control" placeholder="Hôtel, Salle, Ville...">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="creer_evenement" class="btn btn-primary px-4">Valider et Générer le Reçu </button>
               
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>