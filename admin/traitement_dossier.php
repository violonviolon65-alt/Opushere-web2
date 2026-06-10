<?php
require_once "../cnx.php";
if(isset($_POST["action"]) && $_POST["action"] == "insert") {
    $stmt = $conn->prepare(
        "INSERT INTO drive_dossiers(titre, description, lien_drive)
         VALUES(?,?,?)"
    );
    $stmt->execute([
        $_POST["titre"],
        $_POST["description"],
        $_POST["lien_drive"]
    ]);
}

if(isset($_POST["action"]) && $_POST["action"] == "update") {
    $stmt = $conn->prepare(
        "UPDATE drive_dossiers
         SET titre=?, description=?, lien_drive=?
         WHERE id=?"
    );
    $stmt->execute([
        $_POST["titre"],
        $_POST["description"],
        $_POST["lien_drive"],
        $_POST["id"]
    ]);
}

if(isset($_GET["delete"])) {
    $stmt = $conn->prepare("DELETE FROM drive_dossiers WHERE id=?");
    $stmt->execute([$_GET["delete"]]);
}
header("Location: liste_dossier.php?id=" . $id);
exit();
?>