<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<title>Partitions sécurisées</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;500;700&display=swap" rel="stylesheet">

<style>
body{
    font-family: 'Poppins', sans-serif;

    background: url("partition.jpeg") no-repeat center center fixed;
    background-size: contain;

    background-color: black;
    min-height: 100vh;
    color: #f5f5f5;
}

h1{
    text-align:center;
    margin:40px 0;
    font-weight:700;
    letter-spacing:1px;
    color: gold;
    text-shadow: 0 0 10px rgba(255,215,0,0.5);
}

.card-box{
    background: rgba(255, 215, 0, 0.08);
    backdrop-filter: blur(10px);
    border-radius: 20px;
    padding: 20px;
    margin: 15px;
    transition: 0.3s;
    box-shadow: 0 8px 25px rgba(0,0,0,0.6);
    border: 1px solid rgba(255,215,0,0.2);
}

.card-box:hover{
    transform: translateY(-10px);
    background: rgba(255, 215, 0, 0.15);
    box-shadow: 0 10px 30px rgba(255,215,0,0.2);
}

.btn-drive{
    display:inline-block;
    padding:10px 20px;
    border-radius: 30px;
    background: linear-gradient(45deg, gold, #b8860b);
    color:black;
    text-decoration:none;
    font-weight:600;
    transition:0.3s;
    border: none;
}

.btn-drive:hover{
    background: linear-gradient(45deg, #ffd700, #ffb700);
    transform: scale(1.05);
    color:black;
}
</style>
</head>

<body>
<h1>Partitions sécurisées</h1>
<div style="text-align:left; margin:20px;">
    <a href="dashboard.php?id=<?= $_GET['id'] ?>" class="btn btn-light">
        ⬅ Retour au dashboard
    </a>
</div>
<div class="container">
<div class="row">
<?php
include "../cnx.php";
$sql = "SELECT * FROM drive_dossiers";
$result = $conn->query($sql);
?>
<?php while($row = $result->fetch()){ ?>

<div class="col-md-6 col-lg-4">
    <div class="card-box">
        <h4><?php echo $row['titre']; ?></h4>
        <p><?php echo $row['description']; ?></p>
        <a class="btn-drive" href="<?php echo $row['lien_drive']; ?>" target="_blank">
            Ouvrir le dossier 
        </a>
    </div>
</div>
<?php } ?>
</div>
</div>

</body>
</html>