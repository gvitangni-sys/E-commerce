<?php
// admin_orders.php
session_start();
require_once("config.php");

if (!isset($_SESSION['admin_id'])) {
  header("Location: admin_login.php");
  exit;
}

// Récupération des commandes avec info client et livreur
$stmt = $pdo->query("SELECT o.*, u.pseudo AS client_name, l.nom AS livreur_name, lv.date_heure_livraison AS date_livraison
  FROM orders o
  JOIN users u ON o.user_id = u.id
  LEFT JOIN livraisons lv ON lv.order_id = o.id
  LEFT JOIN livreurs l ON lv.livreur_id = l.id
  ORDER BY o.id DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Commandes - Admin</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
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
  <h1 class="mb-4" style='margin-top: 150px;'>Liste des commandes</h1>
  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addUserModal">
    <i class="fas fa-plus"></i> Ajouter une commande
  </button>
  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>#Commande</th>
        <th>Client</th>
        <th>Total</th>
        <th>Date achat</th>
        <th>Date livraison</th>
        <th>Livreur</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $order): ?>
        <tr>
          <td><?= htmlspecialchars($order['order_number']) ?></td>
          <td><?= htmlspecialchars($order['client_name']) ?></td>
          <td><?= number_format($order['total_amount'], 0, ',', ' ') ?> FCFA</td>
          <td><?= htmlspecialchars($order['created_at']) ?></td>
          <td><?= htmlspecialchars($order['date_livraison'] ?? 'Non définie') ?></td>
          <td><?= htmlspecialchars($order['livreur_name'] ?? 'Non assigné') ?></td>
          <td>
            <button class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#detailsModal<?= $order['id'] ?>">
              <i class="fas fa-eye"></i> Voir détails
            </button>
            <?php if (!$order['livreur_name']): ?>
            <button class="btn btn-sm btn-warning mt-1" data-bs-toggle="modal" data-bs-target="#assignModal<?= $order['id'] ?>">
                <i class="fas fa-truck"></i> Assigner livreur
            </button>
            <?php endif; ?>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Modales générées après le tableau -->
<?php foreach ($orders as $order): ?>
  <div class="modal fade" id="detailsModal<?= $order['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Détails de la commande #<?= $order['order_number'] ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <p><strong>Client :</strong> <?= htmlspecialchars($order['client_name']) ?></p>
          <p><strong>Date achat :</strong> <?= htmlspecialchars($order['created_at']) ?></p>
          <p><strong>Date livraison :</strong> <?= htmlspecialchars($order['date_livraison'] ?? 'Non définie') ?></p>
          <p><strong>Livreur :</strong> <?= htmlspecialchars($order['livreur_name'] ?? 'Non assigné') ?></p>
          <hr>
          <h6>Produits commandés :</h6>
          <table class="table">
            <thead>
              <tr>
                <th>Produit</th>
                <th>Quantité</th>
                <th>Prix unitaire</th>
                <th>Total</th>
              </tr>
            </thead>
            <tbody>
              <?php
              $details = $pdo->prepare("SELECT oi.quantity, oi.price, p.description 
                FROM order_items oi 
                JOIN products p ON oi.product_id = p.id 
                WHERE oi.order_id = ?");
              $details->execute([$order['id']]);
              while ($item = $details->fetch(PDO::FETCH_ASSOC)) {
                $total = $item['price'] * $item['quantity'];
                echo "<tr>
                  <td>" . htmlspecialchars($item['description']) . "</td>
                  <td>{$item['quantity']}</td>
                  <td>" . number_format($item['price'], 0, ',', ' ') . " FCFA</td>
                  <td>" . number_format($total, 0, ',', ' ') . " FCFA</td>
                </tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal d'assignation du livreur -->
  <div class="modal fade" id="assignModal<?= $order['id'] ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
      <form action="includes/assign_livreur.php" method="POST" class="modal-content">
        <input type="hidden" name="order_id" value="<?= $order['id'] ?>">
        <div class="modal-header">
          <h5 class="modal-title">Assigner un livreur à la commande #<?= $order['order_number'] ?></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label for="livreur_id" class="form-label">Choisir un livreur</label>
            <select name="livreur_id" class="form-select" required>
              <?php
              $res = $pdo->query("SELECT id, nom FROM livreurs ORDER BY nom");
              while ($livreur = $res->fetch(PDO::FETCH_ASSOC)) {
                echo "<option value='{$livreur['id']}'>{$livreur['nom']}</option>";
              }
              ?>
            </select>
          </div>
          <div class="mb-3">
            <label for="date_livraison" class="form-label">Date et heure de livraison prévue</label>
            <input type="datetime-local" name="date_livraison" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Assigner</button>
        </div>
      </form>
    </div>
  </div>
<?php endforeach; ?>
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="includes/add_user.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addUserLabel">Ajouter une c</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="pseudo" class="form-label">Pseudo</label>
          <input type="text" name="pseudo" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="password" class="form-label">Mot de passe</label>
          <input type="password" name="password" class="form-control" required>
        </div>
      </div>
      <div class="modal-footer">
        <button type="submit" class="btn btn-primary">Ajouter</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>