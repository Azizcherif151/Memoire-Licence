<?php 
require_once 'includes/header.php'; 
require_once 'config/db.php';

if (isset($_POST['ajouter_p'])) {
    $nom = htmlspecialchars($_POST['nom_societe']);
    $domaine = $_POST['domaine'];
    $tel = $_POST['telephone'];
    
    $ins = $pdo->prepare("INSERT INTO prestataires (nom_societe, domaine, telephone) VALUES (?, ?, ?)");
    $ins->execute([$nom, $domaine, $tel]);
}

$liste = $pdo->query("SELECT * FROM prestataires")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2><i class="bi bi-truck"></i> Annuaire des Prestataires</h2>
    <button class="btn btn-dark" data-bs-toggle="modal" data-bs-target="#modalP">Nouveau Prestataire</button>
</div>

<div class="row">
    <?php foreach($liste as $p): ?>
    <div class="col-md-4 mb-3">
        <div class="card shadow-sm">
            <div class="card-body">
                <h5 class="fw-bold"><?php echo $p['nom_societe']; ?></h5>
                <span class="badge bg-secondary mb-2"><?php echo $p['domaine']; ?></span>
                <p class="mb-0 small"><i class="bi bi-telephone"></i> <?php echo $p['telephone']; ?></p>
            </div>
        </div>
    </div>
    <?php endforeach; ?>
</div>

<div class="modal fade" id="modalP" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header"><h5>Ajouter un partenaire</h5></div>
            <div class="modal-body">
                <input type="text" name="nom_societe" class="form-control mb-2" placeholder="Nom de l'entreprise" required>
                <select name="domaine" class="form-select mb-2">
                    <option>Traiteur</option>
                    <option>Décoration</option>
                    <option>Logistique / Sono</option>
                    <option>Photographe</option>
                </select>
                <input type="text" name="telephone" class="form-control" placeholder="Téléphone" required>
            </div>
            <div class="modal-footer"><button type="submit" name="ajouter_p" class="btn btn-primary">Enregistrer</button></div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>