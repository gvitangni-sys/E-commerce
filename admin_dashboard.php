<?php
// admin_dashboard.php
session_start();
require_once("config.php");

$filtre = $_GET['filtre'] ?? 'tout';

switch ($filtre) {
  case 'semaine':
    $stmt = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE YEARWEEK(created_at, 1) = YEARWEEK(NOW(), 1)");
    break;
  case 'mois':
    $stmt = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE MONTH(created_at) = MONTH(CURDATE()) AND YEAR(created_at) = YEAR(CURDATE())");
    break;
  case 'annee':
    $stmt = $pdo->prepare("SELECT SUM(total_amount) FROM orders WHERE YEAR(created_at) = YEAR(CURDATE())");
    break;
  default:
    $stmt = $pdo->prepare("SELECT SUM(total_amount) FROM orders");
    break;
}

$stmt->execute();
$totalRecettes = $stmt->fetchColumn() ?? 0;

$totalCommandes = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalUtilisateurs = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$totalProduits = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$livraisonsDuJour = $pdo->prepare("SELECT COUNT(*) FROM livraisons WHERE DATE(date_heure_livraison) = CURDATE()");
$livraisonsDuJour->execute();
$livraisonsAujourdhui = $livraisonsDuJour->fetchColumn();
$totalRecettes = $pdo->query("SELECT SUM(total_amount) FROM orders")->fetchColumn() ?? 0;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Dashboard Admin</title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon-32x32.png">
   <link rel="stylesheet" href="assets/css/bootstrap.css">
   <link rel="stylesheet" href="assets/css/animate.css">
   <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
   <link rel="stylesheet" href="assets/css/main.css">
</head>
  <style>
    body {
      background: #f8f9fa;
      font-family: 'Segoe UI', sans-serif;
      margin: 0;
    }
    .container {
      margin-left: 220px;
      padding: 10px;
    }
    .dashboard-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
      gap: 20px;
      margin-bottom: 40px;
    }
    .card-stat {
      background: #fff;
      border-radius: 10px;
      padding: 25px 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .card-stat h3 {
      font-size: 28px;
      font-weight: bold;
      margin: 0;
    }
    .card-stat span {
      color: #6c757d;
      font-size: 14px;
    }
    .badge-success {
      background-color: #198754;
    }
    .badge-danger {
      background-color: #dc3545;
    }
    .charts-container {
      display: flex;
      flex-wrap: wrap;
      gap: 40px;
      align-items: flex-start;
    }
    .chart-box {
      background: #fff;
      border-radius: 10px;
      padding: 20px;
      box-shadow: 0 2px 8px rgba(0,0,0,0.05);
      flex: 1;
      min-width: 300px;
    }
    canvas {
      width: 100% !important;
      height: auto !important;
    }
  </style>
</head>
<body>
<?php include('sidebar.php'); ?>

<div class="container">
  <h1 class="mb-4" style='margin-top: 150px;'>Tableau de bord</h1>

  <div class="dashboard-cards">
    <div class="card-stat">
      <h3><?= number_format($totalRecettes, 0, ',', ' ') ?> FCFA</h3>
      <span>Bénéfice total</span>
      <span class="badge bg-success" style='color:white';>+2,8%</span>
    </div>
    <div class="card-stat">
      <h3><?= $totalCommandes ?></h3>
      <span>Total des commandes</span>
      <span class="badge bg-danger" style='color:white';>-7,8%</span>
    </div>
    <div class="card-stat">
      <h3><?= $livraisonsAujourdhui ?></h3>
      <span>Livraisons aujourd’hui</span>
      <span class="badge bg-success" style='color:white';>+4,6%</span>
    </div>
    <div class="card-stat">
      <h3><?= $totalProduits ?></h3>
      <span>Produits disponibles</span>
      <span class="badge bg-success" style='color:white';>+23%</span>
    </div>
  </div>

  <div class="charts-container">
    <div class="chart-box">
      <h5 class="mb-3">Répartition générale</h5>
      <canvas id="statsChart"></canvas>
    </div>
    <div class="chart-box">
      <h5 class="mb-3">Total des recettes</h5>
      <form method="GET" class="mb-3">
  <label for="filtre" class="form-label">Période :</label>
  <select name="filtre" id="filtre" class="form-select form-select-sm" onchange="this.form.submit()" style="max-width: 180px;">
    <option value="semaine" <?= ($_GET['filtre'] ?? '') === 'semaine' ? 'selected' : '' ?>>Cette semaine</option>
    <option value="mois" <?= ($_GET['filtre'] ?? '') === 'mois' ? 'selected' : '' ?>>Ce mois</option>
    <option value="annee" <?= ($_GET['filtre'] ?? '') === 'annee' ? 'selected' : '' ?>>Cette année</option>
    <option value="tout" <?= ($_GET['filtre'] ?? '') === 'tout' ? 'selected' : '' ?>>Tout</option>
  </select>
</form>

      <canvas id="recetteChart"></canvas>
      
    </div>
  </div>
</div>

<script>
  new Chart(document.getElementById('statsChart'), {
    type: 'bar',
    data: {
      labels: ['Commandes', 'Utilisateurs', 'Produits', 'Livraisons'],
      datasets: [{
        label: 'Valeurs',
        data: [<?= $totalCommandes ?>, <?= $totalUtilisateurs ?>, <?= $totalProduits ?>, <?= $livraisonsAujourdhui ?>],
        backgroundColor: ['#0d6efd', '#198754', '#ffc107', '#dc3545']
      }]
    },
    options: {
      plugins: {
        legend: { display: false },
        title: {
          display: true,
          text: 'Indicateurs clés'
        }
      },
      responsive: true
    }
  });

  new Chart(document.getElementById('recetteChart'), {
    type: 'doughnut',
    data: {
      labels: ['Recettes totales'],
      datasets: [{
        data: [<?= $totalRecettes ?>],
        backgroundColor: ['#6610f2']
      }]
    },
    options: {
      plugins: {
        legend: { display: false },
        title: {
          display: true,
          text: 'Total des recettes (FCFA)'
        }
      },
      responsive: true
    }
  });
</script>
</body>
</html>