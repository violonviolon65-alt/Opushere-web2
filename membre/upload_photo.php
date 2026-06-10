<?php
require_once("../cnx.php");
$id = $_POST["id"];
if (!empty($_FILES["image"]["name"])) {
    $imageName = uniqid() . "_" . basename($_FILES["image"]["name"]);
    $target = "../uploads/" . $imageName;
    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target)) {
        $stmt = $conn->prepare("UPDATE membres SET image=? WHERE id=?");
        $stmt->execute([$imageName, $id]);
    } else {
        echo "Erreur upload image";
    }
}
header("Location: profil.php?id=" . $id);
exit();
?>