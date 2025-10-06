<?php
session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: admin_login.php");
  exit;
}
?>


<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Gestion des Produits - Admin</title>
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
    table {
      background: white;
    }
    th, td {
      vertical-align: middle !important;
    }
  </style>
</head>
<body>

<?php include('sidebar.php'); ?>

<div class="container">
  <h1 class="mb-4" style='margin-top: 150px;'>Liste des produits</h1>

  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addProductModal">
    <i class="fas fa-plus"></i> Ajouter un produit
  </button>

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Catégorie</th>
        <th>Prix</th>
        <th>Stock</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php
      require_once("config.php");
      $stmt = $pdo->query("SELECT p.id, p.name, p.price, p.stock, c.name AS category FROM products p LEFT JOIN categories c ON p.category_id = c.id ORDER BY p.id DESC");
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>";
        echo "<td>{$row['id']}</td>";
        echo "<td>{$row['name']}</td>";
        echo "<td>{$row['category']}</td>";
        echo "<td>{$row['price']} FCFA</td>";
        echo "<td>{$row['stock']}</td>";
        echo "<td>
          <a href='includes/delete_product.php?id={$row['id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Supprimer ce produit ?');\">
            <i class='fas fa-trash'></i>
          </a>
        </td>";
        echo "</tr>";
      }
      ?>
    </tbody>
  </table>
</div>

<!-- Modal d'ajout -->
<div class="modal fade" id="addProductModal" tabindex="-1" aria-labelledby="addProductLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="includes/add_product.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addProductLabel">Ajouter un nouveau produit</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="name" class="form-label">Nom du produit</label>
          <input type="text" name="name" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="description" class="form-label">Description </label>
          <input type="text" name="description" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="price" class="form-label">Prix (FCFA)</label>
          <input type="number" name="price" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="stock" class="form-label">Stock</label>
          <input type="number" name="stock" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="category_id" class="form-label">Catégorie</label>
          <select name="category_id" class="form-select" required>
            <?php
            $cats = $pdo->query("SELECT * FROM categories ORDER BY name");
            while ($cat = $cats->fetch(PDO::FETCH_ASSOC)) {
              echo "<option value='{$cat['id']}'>{$cat['name']}</option>";
            }
            ?>
          </select>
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
