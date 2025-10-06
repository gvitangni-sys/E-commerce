<?php
session_start();
require_once("config.php");

// Simple message de remerciement
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Merci pour votre commande</title>
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
</head>
<body>
  <div class="container py-5">
    <div class="text-center">
      <h1 class="mb-4 text-success">✅ Paiement réussi !</h1>
      <p class="lead">Merci pour votre commande. Nous vous contacterons bientôt pour la livraison.</p>
      <a href="index.php" class="btn btn-primary mt-3">Retour à l'accueil</a>
    </div>
  </div>
</body>
</html>
