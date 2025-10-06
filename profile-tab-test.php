<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();
require_once 'config.php';

$user_id = $_SESSION['user_id'] ?? null;
$pseudo = $_SESSION['pseudo'] ?? 'Utilisateur';

// Commandes
$stmt_orders = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt_orders->execute([$user_id]);
$orders = $stmt_orders->fetchAll();

// Livraisons
$stmt = $pdo->prepare("SELECT l.id AS livraison_id, o.order_number, l.date_heure_livraison, l.statut
                       FROM livraisons l
                       JOIN orders o ON o.id = l.order_id
                       WHERE l.client_id = ?
                       ORDER BY l.date_heure_livraison DESC");
$stmt->execute([$user_id]);
$livraisons = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Profil - UrDesire</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="p-5">

<div class="container">
  <div class="row">
    <div class="col-md-4">
      <div class="nav flex-column nav-tabs" id="profile-tab" role="tablist" aria-orientation="vertical">
        <button class="nav-link active" id="nav-profile-tab" data-bs-toggle="tab" data-bs-target="#nav-profile" type="button" role="tab" aria-controls="nav-profile" aria-selected="true">Profil</button>
        <button class="nav-link" id="nav-order-tab" data-bs-toggle="tab" data-bs-target="#nav-order" type="button" role="tab" aria-controls="nav-order" aria-selected="false">Mes Commandes</button>
        <button class="nav-link" id="nav-livraison-tab" data-bs-toggle="tab" data-bs-target="#nav-livraison" type="button" role="tab" aria-controls="nav-livraison" aria-selected="false">Mes Livraisons</button>
      </div>
    </div>

    <div class="col-md-8">
      <div class="tab-content" id="profile-tabContent">
        <div class="tab-pane fade show active" id="nav-profile" role="tabpanel" aria-labelledby="nav-profile-tab">
          <h5>Bienvenue, <?= htmlspecialchars($pseudo) ?></h5>
          <p>Ici s'affichera le formulaire de modification du profil.</p>
        </div>

        <div class="tab-pane fade" id="nav-order" role="tabpanel" aria-labelledby="nav-order-tab">
          <h5 class="mb-3">Mes Commandes</h5>
          <?php if (empty($orders)): ?>
            <p class="text-muted">Aucune commande enregistrée.</p>
          <?php else: ?>
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Numéro</th>
                  <th>Statut</th>
                  <th>Total</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($orders as $order): ?>
                  <tr>
                    <td>#<?= htmlspecialchars($order['order_number']) ?></td>
                    <td><?= ucfirst(htmlspecialchars($order['status'])) ?></td>
                    <td><?= number_format($order['total_amount'], 0, ',', ' ') ?> FCFA</td>
                    <td><?= date('d/m/Y', strtotime($order['created_at'])) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>

        <div class="tab-pane fade" id="nav-livraison" role="tabpanel" aria-labelledby="nav-livraison-tab">
          <h5 class="mb-3">Mes Livraisons</h5>
          <?php if (empty($livraisons)): ?>
            <p class="text-muted">Aucune livraison enregistrée.</p>
          <?php else: ?>
            <table class="table table-striped">
              <thead>
                <tr>
                  <th>Commande</th>
                  <th>Date prévue</th>
                  <th>Statut</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($livraisons as $l): ?>
                  <tr>
                    <td><?= htmlspecialchars($l['order_number']) ?></td>
                    <td><?= date('d/m/Y H:i', strtotime($l['date_heure_livraison'])) ?></td>
                    <td><span class="badge bg-secondary"><?= htmlspecialchars($l['statut']) ?></span></td>
                    <td>
                      <a href="chat-client.php?livraison_id=<?= $l['livraison_id'] ?>" class="btn btn-sm btn-outline-primary">
                        <i class="fa fa-comments"></i> Discuter
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
