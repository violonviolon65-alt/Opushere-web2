<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Calendrier | Orchestre Symphonique</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600&display=swap" rel="stylesheet">
<style>
@import url('https://fonts.googleapis.com/css2?family=Cinzel:wght@400;500;600;700&family=Cormorant+Garamond:wght@300;400;500;600&display=swap');

body.events-page {
  font-family: 'Cormorant Garamond', serif;
  background: url('chef.jpg') no-repeat center center fixed;
  background-size: cover;
  color: #e6d8a8;
  margin: 0;
  padding: 0;
}
body.events-page::before {
  content: "";
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.55);
  z-index: -1;
  pointer-events: none;
}
h1, h2, h3, .page-title {
  font-family: 'Cinzel', serif;
  color: #d4af37;
  letter-spacing: 2px;
}
p {
  font-family: 'Cormorant Garamond', serif;
  font-size: 1.2rem;
  color: #e8dcc2;
  line-height: 1.8;
}
.navbar {
  background-color: #1e1e1e;
  border-bottom: 1px solid rgba(212,175,55,0.3);
  font-family: 'Cinzel', serif;
}
.calendar-box {
  background: rgba(0, 0, 0, 0.45);
  backdrop-filter: blur(10px);
  border-radius: 20px;
  padding: 18px;
  max-width: 780px;
  margin: 0 auto;
  border: 1px solid rgba(212,175,55,0.4);
  box-shadow: 0 0 20px rgba(212,175,55,0.15);
}
.fc-toolbar-title {
  color: #d4af37;
  font-family: 'Cinzel', serif;
}
.fc-button {
  background: transparent !important;
  border: 1px solid #d4af37 !important;
  color: #d4af37 !important;
  font-family: 'Cinzel', serif;
}
.fc-button:hover {
  background: #d4af37 !important;
  color: #000 !important;
}
.event-concert {
  background: linear-gradient(135deg, #b8860b, #ffd700);
  color: #000;
}
.event-repetition {
  background: linear-gradient(135deg, #0d6efd, #4a6cf7);
  color: #fff;
}
.orchestre-box {
  background: rgba(0,0,0,0.6);
  padding: 25px;
  border-radius: 20px;
  border: 1px solid rgba(212,175,55,0.4);
  max-width: 800px;
  margin: auto;
}
.footer {
  text-align: center;
  padding: 20px;
  color: #e6d8a8;
  background: #1a1a1a;
  font-family: 'Cormorant Garamond', serif;
}
</style>
  
</head>

<body class="events-page">
<?php $id = $_GET['id'] ?? ''; ?>
<nav class="navbar navbar-dark navbar-expand-lg">
  <div class="container">
    <?php if ($id != ''): ?>
        <a href="dashboard.php?id=<?= $id ?>" class="text-warning text-decoration-none">
            ⬅ Retour dashboard
        </a>
    <?php else: ?>
        <a href="index.html" class="text-warning text-decoration-none">
            ⬅ Retour accueil
        </a>
    <?php endif; ?>
  </div>
</nav>

<?php
include "../cnx.php";
$events = [];
$stmt = $conn->query("SELECT * FROM events");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $events[] = [
        "title" => $row["title"],
        "start" => $row["date_event"],
        "extendedProps" => [
            "place" => $row["place"],
            "description" => $row["description"],
            "type" => $row["type"]
        ]
    ];
}
$start = new DateTime("2026-01-01");
$end = new DateTime("2026-12-30");
while ($start <= $end) {
    if ($start->format("N") == 6) {
        $events[] = [
            "title" => "Répétition",
            "start" => $start->format("Y-m-d"),
            "extendedProps" => [
                "place" => "Conservatoire",
                "description" => "Répétition hebdomadaire",
                "type" => "repetition"
            ]
        ];
    }
    $start->modify("+1 day");
}
?>

<div class="container my-5">
  <h1 class="text-center page-title mb-4">Calendrier de l'Orchestre</h1>

  <div class="calendar-box">
    <div id="calendar"></div>
  </div>
</div>

<section class="my-5">
  <div class="container">
    <h2 class="text-center page-title mb-4">L'Orchestre Symphonique</h2>

    <div class="orchestre-box mb-5">
      <p class="text-center">
Un orchestre symphonique est une grande formation musicale regroupant plusieurs familles d'instruments qui collaborent pour créer une harmonie riche et expressive.
Chaque groupe — cordes, bois, cuivres et percussions — apporte sa propre couleur sonore et contribue à l'équilibre de l'ensemble.
Les musiciens interprètent des œuvres variées, allant de la musique classique aux compositions modernes, en transmettant des émotions profondes et nuancées.
Sous la direction du chef d'orchestre, tous les instruments se coordonnent avec précision pour transformer une partition en une expérience musicale vivante et captivante.
L'orchestre symphonique représente ainsi une véritable harmonie collective où chaque note a son importance.
</p>
    </div>
  </div>
</section>

<div class="footer">
  © Orchestre Symphonique
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>

<script>
const events = <?= json_encode($events); ?>;
document.addEventListener('DOMContentLoaded', function () {
  const calendar = new FullCalendar.Calendar(document.getElementById('calendar'), {
    initialView: 'dayGridMonth',
    locale: 'fr',
    events: events
  });
  calendar.render();
});
</script>

</body>
</html>