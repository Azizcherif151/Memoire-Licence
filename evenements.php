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
    if($_SESSION['role'] == 'agent') {
        echo "<div class='alert alert-danger'>Erreur : Vos droits ne vous permettent pas de créer un projet.</div>";
    } else {
        // TOUT le code de création doit être à l'intérieur du ELSE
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
    } // FIN du ELSE
}

// 3. Récupérer la liste des événements
$query = "SELECT e.*, c.nom_complet FROM evenements e JOIN clients c ON e.id_client = c.id_client ORDER BY e.id_evenement DESC";
$evenements = $pdo->query($query)->fetchAll();

// 4. Récupérer la liste des clients
$tous_clients = $pdo->query("SELECT id_client, nom_complet FROM clients")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark">Projets & Événements</h2>
    <?php if($_SESSION['role'] != 'agent'): ?>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalEvent">
            <i class="bi bi-plus-circle"></i> Nouveau Projet
        </button>
    <?php endif; ?> 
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
                    <a href="planning.php?id=<?php echo $ev['id_evenement']; ?>" class="btn btn-sm btn-outline-primary">
                        <i class="bi bi-calendar-check"></i> Planning
                    </a>

                    <?php if($_SESSION['role'] != 'agent'): ?>
                        <a href="imprimer_recu.php?id=<?php echo $ev['id_evenement']; ?>" target="_blank" class="btn btn-sm btn-dark">
                            <i class="bi bi-printer"></i> Reçu
                        </a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>