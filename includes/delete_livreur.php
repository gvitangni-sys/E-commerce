<?php
// delete_livreur.php
require_once(__DIR__ . '/../config.php');

$id = $_GET['id'] ?? null;

if ($id) {
    $stmt = $pdo->prepare("DELETE FROM livreurs WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: ../admin_livreurs.php");
exit;
