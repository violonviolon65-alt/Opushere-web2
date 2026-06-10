<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Connexion Membre</title>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">
    <link rel="stylesheet" href="login.css">
</head>

<body>

<?php
require_once "../cnx.php";
$erreur = "";
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST["email"]);
    $mdp = $_POST["mot_de_passe"];
    $stmt = $conn->prepare("SELECT * FROM membres WHERE email = ?");
    $stmt->execute([$email]);
    $m = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($m && password_verify($mdp, $m["mot_de_passe"])) {
        if (isset($m["role"]) && $m["role"] === "admin") {
            header("Location: ../admin/dashboard_admin.php?id=" . $m["id"]);
        } else {
            header("Location: dashboard.php?id=" . $m["id"]);
        }
        exit();
    } else {
        $erreur = "Email ou mot de passe incorrect";
    }
}
?>

<div class="login-hero">

    <div class="login-card text-center">

        <h2>Connexion Membre</h2>

        <form method="POST">

            <input class="form-control mb-2" type="email" name="email" placeholder="Email" required>

            <input class="form-control mb-2" type="password" name="mot_de_passe" placeholder="Mot de passe" required>

            <button class="btn btn-login w-100">Connexion</button>

        </form>
        <?php if ($erreur != "") { ?>
            <p class="text-danger mt-2"><?php echo $erreur; ?></p>
        <?php } ?>
        <a href="index.html" class="btn-retour mt-2 d-block">
            Retour à l'accueil
        </a>

<div class="d-flex justify-content-center gap-3 mt-3 social-buttons">
  <a href="https://www.facebook.com/share/g/1DGXpuFAwq/" target="_blank" class="btn btn-facebook d-flex align-items-center justify-content-center">
    <i class="bi bi-facebook"></i>
  </a>
  <a href="https://www.instagram.com/orchestre_de_sousse?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="btn btn-instagram d-flex align-items-center justify-content-center">
    <i class="bi bi-instagram"></i>
  </a>
  <a href="https://wa.me/97593287" target="_blank" class="btn btn-whatsapp d-flex align-items-center justify-content-center">
    <i class="bi bi-whatsapp"></i>
  </a>
</div>

    </div>

</div>

</body>
</html>