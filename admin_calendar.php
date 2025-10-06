<?php
// admin_calendar.php
session_start();
require_once("config.php");
if (!isset($_SESSION['admin_id'])) {
  header("Location: admin_login.php");
  exit;
}

$stmt = $pdo->query("SELECT lv.*, l.nom AS livreur_nom, u.pseudo AS client_nom, o.order_number
  FROM livraisons lv
  JOIN orders o ON lv.order_id = o.id
  JOIN users u ON o.user_id = u.id
  LEFT JOIN livreurs l ON lv.livreur_id = l.id");
$livraisons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Calendrier des livraisons - Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.css" rel="stylesheet">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon-32x32.png">
   <link rel="stylesheet" href="assets/css/bootstrap.css">
   <link rel="stylesheet" href="assets/css/animate.css">
   <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
   <link rel="stylesheet" href="assets/css/main.css">
</head>
  <style>
    .container {
      margin-left: 220px;
      padding: 10px;
    }
    .sidebar.collapsed + .container {
      margin-left: 60px;
    }
  </style>
</head>
<body>
<?php include('sidebar.php'); ?>

<div class="container">
  <h1 class="mb-4" style='margin-top: 150px;'>Calendrier des livraisons</h1>
  <div id='calendar'></div>
</div>

<!-- Modal de détails -->
<div class="modal fade" id="eventModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Détails de la livraison</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p><strong>Commande :</strong> <span id="modalOrder"></span></p>
        <p><strong>Client :</strong> <span id="modalClient"></span></p>
        <p><strong>Livreur :</strong> <span id="modalLivreur"></span></p>
        <p><strong>Date de livraison :</strong> <span id="modalDate"></span></p>
        <p><strong>Statut :</strong> <span id="modalStatut"></span></p>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js"></script>
<script>
  const livraisons = <?php echo json_encode($livraisons); ?>;

  document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    const calendar = new FullCalendar.Calendar(calendarEl, {
      initialView: 'dayGridMonth',
      headerToolbar: {
        left: 'prev,next today',
        center: 'title',
        right: 'dayGridMonth,timeGridWeek,timeGridDay'
      },
      events: livraisons.map(l => ({
        id: l.id,
        title: `Commande #${l.order_number} (${l.livreur_nom || 'Non assigné'})`,
        start: l.date_heure_livraison,
        color: l.statut === 'livré' ? '#198754' : (l.statut === 'en retard' ? '#dc3545' : '#ffc107')
      })),
      eventClick: function(info) {
        const livraison = livraisons.find(l => l.id == info.event.id);
        if (livraison) {
          document.getElementById('modalOrder').textContent = `#${livraison.order_number}`;
          document.getElementById('modalClient').textContent = livraison.client_nom;
          document.getElementById('modalLivreur').textContent = livraison.livreur_nom || 'Non assigné';
          document.getElementById('modalDate').textContent = livraison.date_heure_livraison;
          document.getElementById('modalStatut').textContent = livraison.statut;
          new bootstrap.Modal(document.getElementById('eventModal')).show();
        }
      }
    });
    calendar.render();
  });
</script>
</body>
</html>
