<?php 
require_once 'includes/header.php'; 
require_once 'config/db.php';

// Traitement de l'ajout
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajouter_client'])) {
    $nom = htmlspecialchars($_POST['nom_complet']);
    $tel = htmlspecialchars($_POST['telephone']);
    $adr = htmlspecialchars($_POST['adresse']);

    $stmt = $pdo->prepare("INSERT INTO clients (nom_complet, telephone, adresse) VALUES (?, ?, ?)");
    $stmt->execute([$nom, $tel, $adr]);
    echo "<div class='alert alert-success'>Client ajouté avec succès !</div>";
}

$clients = $pdo->query("SELECT * FROM clients ORDER BY id_client DESC")->fetchAll();
?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="fw-bold">Gestion des Clients</h2>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalClient">
        <i class="bi bi-person-plus"></i> Nouveau Client
    </button>
</div>

<table class="table table-hover bg-white shadow-sm rounded">
    <thead class="table-primary">
        <tr>
            <th>Nom Complet</th>
            <th>Téléphone</th>
            <th>Adresse</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($clients as $c): ?>
        <tr>
            <td><strong><?php echo $c['nom_complet']; ?></strong></td>
            <td><?php echo $c['telephone']; ?></td>
            <td><?php echo $c['adresse']; ?></td>
            <td>
                <a href="evenements.php?client_id=<?php echo $c['id_client']; ?>" class="btn btn-sm btn-warning">
                    Créer Événement
                </a>
            </td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>

<div class="modal fade" id="modalClient" tabindex="-1">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Enregistrer un client</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Nom et Prénoms</label>
                    <input type="text" name="nom_complet" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Téléphone</label>
                    <input type="text" name="telephone" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Adresse</label>
                    <input type="text" name="adresse" class="form-control">
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" name="ajouter_client" class="btn btn-primary">Enregistrer</button>
            </div>
        </form>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>