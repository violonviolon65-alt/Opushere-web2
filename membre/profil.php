<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Mon Profil</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="profil.css">
</head>
<body>

<?php
require_once("../cnx.php");
$id = $_GET["id"];
$stmt = $conn->prepare("SELECT * FROM membres WHERE id = ?");
$stmt->execute([$id]);
$membre = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$membre) {
    echo "<h1>Utilisateur introuvable</h1>";
    exit();
}
?>
<div class="profile-section">
    <?php if (!empty($membre)): ?>
        <?php
        $img = !empty($membre["image"])
            ? "../uploads/" . $membre["image"]
            : "../images/user.png";
        ?>
        <div class="profile-image">
            <img src="<?= $img ?>">
        </div>
        <div class="profile-text">
            <h1>Hi, c'est <span><?= $membre["nom"] ?></span></h1>
            <h2><?= $membre["instrument"] ?></h2>
            <p>
                Membre de l'orchestre symphonique, passionné par la musique et la performance collective.
            </p>
            <p><strong>Email :</strong> <?= $membre["email"] ?></p>
            <form method="POST" action="upload_photo.php" enctype="multipart/form-data">
                <input type="hidden" name="id" value="<?= $membre["id"] ?>">
                <input type="file" name="image" class="form-control w-75">
                <button class="btn btn-warning mt-3">Modifier photo</button>
            </form>
            <a href="dashboard.php?id=<?= $membre["id"] ?>" class="btn btn-outline-warning mt-4">
                ← Retour
            </a>
        </div>
    <?php endif; ?>
</div>
</body>
</html>