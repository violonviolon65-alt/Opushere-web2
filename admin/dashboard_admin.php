<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard Admin</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

<?php
$id = $_GET["id"] ?? null;
require_once "../cnx.php";
if (!$id) {
    echo "<h1>Aucun accès autorisé</h1>";
    exit();
}
$stmt = $conn->prepare("SELECT * FROM membres WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user || $user["role"] !== "admin") {
    echo "<h1>Accès refusé</h1>";
    exit();
}
$nom = $user["nom"];
?>
<div class="container text-center mt-5">
    <h1>Dashboard Admin </h1>
    <p>Bienvenue <?= $nom ?></p>
    <hr>
    <div class="mb-3">
        <a href="liste_membre.php?id=<?= $id ?>" class="btn btn-primary w-50">
            Liste des membres
        </a>
    </div>
    <div class="mb-3">
        <a href="liste_dossier.php?id=<?= $id ?>" class="btn btn-success w-50">
            Liste des partitions
        </a>
    </div>
    <div class="mt-4">
        <a href="../membre/logout.php" class="btn btn-danger w-50">
            Déconnexion
        </a>
    </div>

</div>

</body>
</html>