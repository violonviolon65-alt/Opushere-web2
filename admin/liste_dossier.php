<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Liste Membres</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php
$id = $_GET["id"] ?? null;
require_once "../cnx.php";
?>

<div class="container mt-4">

<?php if(isset($_GET["msg"])): ?>
    <div class="alert alert-warning text-center">
        <?= $_GET["msg"] ?>
    </div>
<?php endif; ?>

<h2 class="text-center mb-4">Gestion des Membres</h2>

<a href="dashboard_admin.php?id=<?= $id ?>" class="btn btn-secondary">
    ← Retour au dashboard admin
</a>

<?php
$search = $_GET["search"] ?? "";
if ($search != "") {
    $stmt = $conn->prepare("SELECT * FROM membres WHERE nom LIKE ?");
    $stmt->execute(["%$search%"]);
} else {
    $stmt = $conn->query("SELECT * FROM membres");
}
$membres = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<form method="GET" class="mb-3">
    <input type="text" name="search" class="form-control" placeholder="Rechercher...">
</form>

<a href="formulaire_membre.php?id=<?= $id ?>" class="btn btn-success mb-3">+ Ajouter membre</a>

<table class="table table-bordered text-center">

<tr class="table-dark">
    <th>Nom</th>
    <th>Email</th>
    <th>Instrument</th>
    <th>Actions</th>
</tr>

<?php foreach($membres as $m): ?>
<tr>
    <td><?= $m["nom"] ?></td>
    <td><?= $m["email"] ?></td>
    <td><?= $m["instrument"] ?></td>
    <td>
        <a href="formulaire_dossier.php?id=<?= $m["id"] ?>&admin_id=<?= $id ?>" class="btn btn-warning btn-sm">
            Modifier
        </a>
        <a href="traitement.php?delete=<?= $m["id"] ?>&admin_id=<?= $id ?>" class="btn btn-danger btn-sm">
            Supprimer
        </a>

    </td>
</tr>
<?php endforeach; ?>

</table>

</div>

<div class="mt-5">
    <a href="../membre/logout.php" class="btn btn-danger">
        <i class="bi bi-box-arrow-right"></i> Déconnexion
    </a>
</div>

</body>
</html>