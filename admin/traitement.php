<?php
require_once "../cnx.php";
if($_POST["action"] == "insert"){
    if(!filter_var($_POST["email"], FILTER_VALIDATE_EMAIL)){
        header("Location: liste_membre.php?msg=Email invalide");
        exit();
    }
    $stmt = $conn->prepare("SELECT * FROM membres WHERE email=?");
    $stmt->execute([$_POST["email"]]);
    $exist = $stmt->fetch();
    if ($exist) {
        header("Location: liste_membre.php?msg=Email déjà utilisé");
        exit();
    }
    $stmt = $conn->prepare(
        "INSERT INTO membres(nom,email,mot_de_passe,instrument)
         VALUES(?,?,?,?)"
    );
    $stmt->execute([
        $_POST["nom"],
        $_POST["email"],
        password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT),
        $_POST["instrument"]
    ]);
}
if($_POST["action"] == "update"){
    if(!empty($_POST["mot_de_passe"])) {
        $password = password_hash($_POST["mot_de_passe"], PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            "UPDATE membres SET nom=?, email=?, mot_de_passe=?, instrument=? WHERE id=?"
        );
        $stmt->execute([
            $_POST["nom"],
            $_POST["email"],
            $password,
            $_POST["instrument"],
            $_POST["id"]
        ]);
    } else {
        $stmt = $conn->prepare(
            "UPDATE membres SET nom=?, email=?, instrument=? WHERE id=?"
        );
        $stmt->execute([
            $_POST["nom"],
            $_POST["email"],
            $_POST["instrument"],
            $_POST["id"]
        ]);
    }
}
if(isset($_GET["delete"])){
    $stmt = $conn->prepare("DELETE FROM membres WHERE id=?");
    $stmt->execute([$_GET["delete"]]);
}
header("Location: liste_membre.php?id=" . $id);
exit();
?>