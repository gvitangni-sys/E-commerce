<?php
session_start();
require_once 'config.php';

if (!isset($_SESSION['livreur_id'])) {
    header("Location: login-livreur.php");
    exit;
}

$livreur_id = $_SESSION['livreur_id'];
$nom_livreur = $_SESSION['livreur_nom'] ?? '';

// Récupérer les livraisons avec le numéro de commande
$stmt = $pdo->prepare("SELECT l.id, u.pseudo AS client_pseudo, l.date_heure_livraison, l.statut, a.street, a.city, o.order_number
                       FROM livraisons l
                       JOIN users u ON l.client_id = u.id
                       JOIN user_addresses a ON l.adresse_id = a.id
                       JOIN orders o ON o.id = l.order_id
                       WHERE l.livreur_id = ?
                       ORDER BY l.date_heure_livraison ASC");
$stmt->execute([$livreur_id]);
$livraisons = $stmt->fetchAll();

function getStatutBadgeClass($statut) {
    return match ($statut) {
        'livré' => 'bg-success',
        'en retard' => 'bg-warning text-dark',
        'prévu' => 'bg-info',
        default => 'bg-secondary'
    };
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Tableau de bord - Livreur</title>
  <link rel="stylesheet" href="assets/css/bootstrap.css">
  <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
  <link rel="stylesheet" href="assets/css/main.css">
   <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon-32x32.png">
   <link rel="stylesheet" href="assets/css/bootstrap.css">
   <link rel="stylesheet" href="assets/css/animate.css">
   <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
   <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>
<header>
  <div class="tp-header-area tp-header-style-primary tp-header-height">
    <div id="header-sticky" class="tp-header-bottom-2 tp-header-sticky" style="background-color: #030001;">
      <div class="container" style="background-color: black;">
        <div class="tp-mega-menu-wrapper p-relative">
          <div class="row align-items-center">
            <div class="col-xl-2 col-lg-5 col-md-5 col-sm-4 col-6">
              <div class="logo">
                <a href="dashboard-livreur.php">
                  <img src="assets/img/logo/logo/logo-noground.png" alt="logo" style="height: 80px; width: 80px;">
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</header>


<main>
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <h2>Bienvenue, <?= htmlspecialchars($nom_livreur) ?></h2>
      <a href="logout-livreur.php" class="btn btn-sm btn-danger">Se déconnecter</a>
    </div>

    <h4 class="mb-3">Livraisons à venir</h4>

    <?php if (empty($livraisons)) : ?>
      <div class="alert alert-info">Aucune livraison planifiée pour l'instant.</div>
    <?php else : ?>
      <table class="table table-bordered">
        <thead class="table-dark">
          <tr>
            <th>Date & Heure</th>
            <th>Commande</th>
            <th>Adresse</th>
            <th>Statut</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($livraisons as $livraison) : ?>
            <tr>
              <td><?= date('d/m/Y H:i', strtotime($livraison['date_heure_livraison'])) ?></td>
              <td>
                <strong><?= htmlspecialchars($livraison['order_number']) ?></strong><br>
                Client : <?= htmlspecialchars($livraison['client_pseudo']) ?>
              </td>
              <td><?= htmlspecialchars($livraison['street'] . ', ' . $livraison['city']) ?></td>
              <td>
                <form method="POST" action="includes/update_livraison_statut.php" class="d-flex">
                  <input type="hidden" name="livraison_id" value="<?= $livraison['id'] ?>">
                  <select name="statut" class="form-select form-select-sm me-2">
                    <option value="prévu" <?= $livraison['statut'] === 'prévu' ? 'selected' : '' ?>>Prévu</option>
                    <option value="en retard" <?= $livraison['statut'] === 'en retard' ? 'selected' : '' ?>>En retard</option>
                    <option value="livré" <?= $livraison['statut'] === 'livré' ? 'selected' : '' ?>>Livré</option>
                  </select>
                  <button class="btn btn-sm btn-secondary">Mettre à jour</button>
                </form>
              </td>
              <td>
                <a href="chat-livreur.php?livraison_id=<?= $livraison['id'] ?>" class="btn btn-sm btn-outline-primary">
                  <i class="fa-regular fa-comments"></i> Discuter
                </a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php endif; ?>
  </div>
  <?php include 'includes/footer-livreur.php'; ?>
</main>
</html>
