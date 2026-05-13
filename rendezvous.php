<?php 
require_once 'includes/header.php'; 
require_once 'config/db.php';

// 1. Enregistrement d'un nouveau rendez-vous
if (isset($_POST['ajouter_rdv'])) {
    $id_client = $_POST['id_client'];
    $date = $_POST['date_rdv'];
    $heure = $_POST['heure_rdv'];
    $objet = htmlspecialchars($_POST['objet_rdv']);
    $user_id = $_SESSION['id_utilisateur'];

    $ins = $pdo->prepare("INSERT INTO rendez_vous (id_client, id_utilisateur, date_rdv, heure_rdv, objet_rdv) VALUES (?, ?, ?, ?, ?)");
    $ins->execute([$id_client, $user_id, $date, $heure, $objet]);
    echo "<div class='alert alert-success'>Rendez-vous programmé !</div>";
}

// 2. Mise à jour du statut (Réalisé/Annulé)
if (isset($_GET['status']) && isset($_GET['id'])) {
    $upd = $pdo->prepare("UPDATE rendez_vous SET statut_rdv = ? WHERE id_rdv = ?");
    $upd->execute([$_GET['status'], $_GET['id']]);
    header("Location: rendezvous.php");
}

// 3. Récupération de la liste
$query = "SELECT r.*, c.nom_complet FROM rendez_vous r JOIN clients c ON r.id_client = c.id_client ORDER BY r.date_rdv ASC, r.heure_rdv ASC";
$rdvs = $pdo->query($query)->fetchAll();
$clients = $pdo->query("SELECT id_client, nom_complet FROM clients")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold text-dark"><i class="bi bi-calendar3"></i> Calendrier des Rendez-vous</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalRDV">Nouveau Rendez-vous</button>
</div>

<div class="table-responsive">
    <table class="table table-hover bg-white shadow-sm border">
        <thead class="table-primary">
            <tr>
                <th>Date & Heure</th>
                <th>Client</th>
                <th>Objet</th>
                <th>Statut</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($rdvs as $r): ?>
            <tr>
                <td><?php echo date('d/m/Y', strtotime($r['date_rdv'])) . " à " . substr($r['heure_rdv'], 0, 5); ?></td>
                <td><strong><?php echo $r['nom_complet']; ?></strong></td>
                <td><?php echo $r['objet_rdv']; ?></td>
                <td>
                    <?php if($r['statut_rdv'] == 'en_attente'): ?>
                        <span class="badge bg-warning text-dark">En attente</span>
                    <?php elseif($r['statut_rdv'] == 'realise'): ?>
                        <span class="badge bg-success">Effectué</span>
                    <?php else: ?>
                        <span class="badge bg-danger">Annulé</span>
                    <?php endif; ?>
                </td>
                <td>
                    <?php if($r['statut_rdv'] == 'en_attente'): ?>
                        <a href="rendezvous.php?status=realise&id=<?php echo $r['id_rdv']; ?>" class="btn btn-sm btn-success"><i class="bi bi-check"></i></a>
                        <a href="rendezvous.php?status=annule&id=<?php echo $r['id_rdv']; ?>" class="btn btn-sm btn-danger"><i class="bi bi-x"></i></a>
                    <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<div class="modal fade" id="modalRDV" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5>Programmer une rencontre</h5></div>
            <div class="modal-body">
                <label>Client</label>
                <select name="id_client" class="form-select mb-3" required>
                    <?php foreach($clients as $c): ?>
                        <option value="<?php echo $c['id_client']; ?>"><?php echo $c['nom_complet']; ?></option>
                    <?php endforeach; ?>
                </select>
                <div class="row">
                    <div class="col-6 mb-3"><label>Date</label><input type="date" name="date_rdv" class="form-control" required></div>
                    <div class="col-6 mb-3"><label>Heure</label><input type="time" name="heure_rdv" class="form-control" required></div>
                </div>
                <label>Objet du rendez-vous</label>
                <input type="text" name="objet_rdv" class="form-control" placeholder="ex: Signature contrat, Choix déco..." required>
            </div>
            <div class="modal-footer"><button type="submit" name="ajouter_rdv" class="btn btn-primary w-100">Enregistrer</button></div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>