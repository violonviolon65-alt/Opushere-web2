<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Dashboard</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

<link rel="stylesheet" href="dashboard.css">
</head>

<body>

<?php
require_once("../cnx.php");
$id = $_GET["id"] ?? null;
if (!$id) {
    echo "<h1>Aucun utilisateur connecté</h1>";
    exit();
}
$stmt = $conn->prepare("SELECT * FROM membres WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$user) {
    echo "<h1>Utilisateur introuvable</h1>";
    exit();
}
$nom = $user["nom"];
$instrument = $user["instrument"];
$role = $user["role"] ?? "user";
?>

<div class="container text-center py-5">
    <h1 class="text-warning">
        Bienvenue <?= $nom ?>
    </h1>
    <p class="mb-2">
        Instrument : <strong><?= $instrument ?></strong>
    </p>
    <p class="mb-5">
        Rôle : <strong><?= $role ?></strong>
    </p>
    <div class="row justify-content-center g-4">

        <div class="col-md-3">
            <div class="card card-custom p-4">
                <i class="bi bi-music-note-beamed fs-1 text-warning"></i>
                <h4>Partitions</h4>
                <a href="partition.php?id=<?= $id ?>" class="btn btn-warning mt-2">Accéder</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-custom p-4">
                <i class="bi bi-calendar-event fs-1 text-warning"></i>
                <h4>Calendrier</h4>
                <a href="Evenement.php?id=<?= $id ?>" class="btn btn-warning mt-2">Voir</a>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-custom p-4">
                <i class="bi bi-person-circle fs-1 text-warning"></i>
                <h4>Profil</h4>
                <a href="profil.php?id=<?= $id ?>" class="btn btn-warning mt-2">Mon profil</a>
            </div>
        </div>

    </div>

    <div class="mt-5">
        <a href="logout.php" class="btn btn-danger">
            <i class="bi bi-box-arrow-right"></i> Déconnexion
        </a>
    </div>

</div>

</body>
</html>