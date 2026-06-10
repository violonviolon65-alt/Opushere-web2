<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Orchestre interactif</title>

<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
body {
  font-family: 'Playfair Display', serif;
  margin: 0;
  color: #e6d8a8;
  background-image: url("bj.jpeg");
  background-repeat: no-repeat;
  background-position: center;
  background-size: 60% auto;
  background-color: black;
  text-align: center;
}

.pupitres-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: center;
  gap: 20px;
  margin: 30px;
}

.pupitre {
  width: 150px;
  padding: 15px;
  background: rgba(0,0,0,0.5);
  border: 2px solid #d4af37;
  border-radius: 12px;
  cursor: pointer;
}
</style>
</head>
<body>
<a href="index.html" class="btn btn-outline-warning" style="position:absolute;top:15px;left:15px;">
← Retour
</a>
<h1>Carte interactive des pupitres</h1>
<div class="pupitres-container">
<?php
include "../cnx.php";
$sql = "SELECT * FROM instruments";
$stmt = $conn->prepare($sql);
$stmt->execute();
$instruments = $stmt->fetchAll(PDO::FETCH_ASSOC);
foreach($instruments as $row){
?>
  <div class="pupitre"
       data-bs-toggle="modal"
       data-bs-target="#instrumentModal"
       data-title="<?= $row['nom'] ?>"
       data-img="<?= $row['image'] ?>"
       data-desc="<?= $row['description'] ?>">

    <img src="<?= $row['image'] ?>" width="80">
    <br>
    <?= $row['nom'] ?>

  </div>
<?php } ?>
</div>
<div class="modal fade" id="instrumentModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content bg-dark text-warning">
      <div class="modal-header">
        <h5 class="modal-title"></h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body text-center">
        <img style="width:150px; margin-bottom:15px;">
        <p></p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

<script>
const modal = document.getElementById('instrumentModal');
modal.addEventListener('show.bs.modal', function(event) {
  const card = event.relatedTarget;
  modal.querySelector('.modal-title').innerText = card.dataset.title;
  modal.querySelector('img').src = card.dataset.img;
  modal.querySelector('p').innerText = card.dataset.desc;
});
</script>

</body>
</html>