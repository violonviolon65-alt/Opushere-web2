<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Formulaire Membre</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<div class="container mt-5">

<?php
$id = $_GET["id"] ?? null;
require_once "../cnx.php";
if ($id) {
    $stmt = $conn->prepare("SELECT * FROM membres WHERE id=?");
    $stmt->execute([$id]);
    $m = $stmt->fetch(PDO::FETCH_ASSOC);
}
?>

<h2 class="text-center mb-4">
    <?= $id ? "Modifier membre" : "Ajouter membre" ?>
</h2>

<form method="POST" action="traitement.php" class="w-50 mx-auto">
<input type="hidden" name="id" value="<?= $m['id'] ?? '' ?>">
<input class="form-control mb-2" name="nom" placeholder="Nom" value="<?= $m['nom'] ?? '' ?>">
<input class="form-control mb-2" name="email" placeholder="Email" value="<?= $m['email'] ?? '' ?>">
<input class="form-control mb-2" name="instrument" placeholder="Instrument" value="<?= $m['instrument'] ?? '' ?>">

<?php if(!$id): ?>
<input class="form-control mb-2" type="password" name="mot_de_passe" placeholder="Mot de passe">
<?php endif; ?>

<button class="btn btn-primary w-100" name="action" value="<?= $id ? 'update' : 'insert' ?>">
Valider
</button>

</form>

</div>

</body>
</html>