<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Formulaire Dossier</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<?php
$id = $_GET["id"] ?? null;
require_once "../cnx.php";
$d = null;
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM drive_dossiers WHERE id=?");
    $stmt->execute([$id]);
    $d = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h2 class="text-center mb-4">
    <?= $id ? "Modifier dossier" : "Ajouter dossier" ?>
</h2>

<form method="POST" action="traitement_dossier.php" class="w-50 mx-auto">
<input type="hidden" name="id" value="<?= $d['id'] ?? '' ?>">
<input class="form-control mb-2" name="titre" placeholder="Titre"
value="<?= $d['titre'] ?? '' ?>">
<textarea class="form-control mb-2" name="description"
placeholder="Description"><?= $d['description'] ?? '' ?></textarea>
<input class="form-control mb-2" name="lien_drive" placeholder="Lien Drive"
value="<?= $d['lien_drive'] ?? '' ?>">

<button class="btn btn-primary w-100" name="action" value="<?= $id ? 'update' : 'insert' ?>">
Valider
</button>

</form>

</div>

</body>
</html>