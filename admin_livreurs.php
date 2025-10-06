<?php
// admin_livreurs.php
session_start();
require_once("config.php");

if (!isset($_SESSION['admin_id'])) {
  header("Location: admin_login.php");
  exit;
}

// Récupération des livreurs avec statistiques de livraison
$stmt = $pdo->query("SELECT l.id, l.nom, l.telephone, l.created_at,
  COUNT(CASE WHEN lv.statut = 'prévu' THEN 1 END) AS livraisons_prevues,
  COUNT(CASE WHEN lv.statut = 'livré' THEN 1 END) AS livraisons_livrees,
  COUNT(CASE WHEN lv.statut = 'en retard' THEN 1 END) AS livraisons_retard
  FROM livreurs l
  LEFT JOIN livraisons lv ON lv.livreur_id = l.id
  GROUP BY l.id, l.nom, l.telephone, l.created_at
  ORDER BY l.id DESC");
$livreurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Livreurs - Admin</title>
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
  <h1 class="mb-4"style='margin-top: 150px;'>Liste des livreurs</h1>

  <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addLivreurModal">
    <i class="fas fa-plus"></i> Ajouter un livreur
  </button>

  <table class="table table-bordered">
    <thead class="table-dark">
      <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Téléphone</th>
        <th>Prévu</th>
        <th>Livré</th>
        <th>En retard</th>
        <th>Date d'ajout</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($livreurs as $livreur): ?>
        <tr>
          <td><?= $livreur['id'] ?></td>
          <td><?= htmlspecialchars($livreur['nom']) ?></td>
          <td><?= htmlspecialchars($livreur['telephone']) ?></td>
          <td><?= $livreur['livraisons_prevues'] ?></td>
          <td><?= $livreur['livraisons_livrees'] ?></td>
          <td><?= $livreur['livraisons_retard'] ?></td>
          <td><?= $livreur['created_at'] ?></td>
          <td>
            <a href="includes/delete_livreur.php?id=<?= $livreur['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Supprimer ce livreur ?');">
              <i class="fas fa-trash"></i>
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
</div>

<!-- Modal d'ajout -->
<div class="modal fade" id="addLivreurModal" tabindex="-1" aria-labelledby="addLivreurLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form action="includes/add_livreur.php" method="POST" class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="addLivreurLabel">Ajouter un livreur</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label for="nom" class="form-label">Nom</label>
          <input type="text" name="nom" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="telephone" class="form-label">Téléphone</label>
          <input type="text" name="telephone" class="form-control" required>
        </div>
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="text" name="email" class="form-control" required>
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
