<?php
session_start();
require_once(__DIR__ . '/../config.php');

// Vérification de l'authentification du livreur
if (!isset($_SESSION['livreur_id'])) {
    header("Location: login-livreur.php");
    exit;
}

$livraison_id = $_POST['livraison_id'] ?? null;
$statut = $_POST['statut'] ?? null;
$livreur_id = $_SESSION['livreur_id'];

if (!$livraison_id || !$statut) {
    header("Location: dashboard-livreur.php");
    exit;
}

// Mise à jour du statut de la livraison
$stmt = $pdo->prepare("UPDATE livraisons SET statut = ? WHERE id = ? AND livreur_id = ?");
$stmt->execute([$statut, $livraison_id, $livreur_id]);

// Récupérer order_id pour synchroniser
$stmt2 = $pdo->prepare("SELECT order_id FROM livraisons WHERE id = ?");
$stmt2->execute([$livraison_id]);
$order_id = $stmt2->fetchColumn();

if ($order_id) {
    if ($statut === 'livré') {
        $pdo->prepare("UPDATE orders SET status = 'livrée' WHERE id = ?")->execute([$order_id]);
    } elseif ($statut === 'prévu') {
        $pdo->prepare("UPDATE orders SET status = 'expédiée' WHERE id = ?")->execute([$order_id]);
    }
    // Si statut "en retard" → on ne modifie pas la commande
}

header("Location: ../dashboard-livreur.php");
exit;
