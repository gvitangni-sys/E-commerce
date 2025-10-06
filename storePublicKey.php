<?php
header('Content-Type: application/json');
require_once 'config.php';

$data = json_decode(file_get_contents("php://input"), true);
$user_id = $data['user_id'] ?? null;
$public_key = $data['public_key'] ?? null;
$user_type = $data['user_type'] ?? 'client'; // 🆕 Ajout : client par défaut

if (!$user_id || !$public_key || !in_array($user_type, ['client', 'livreur'])) {
  echo json_encode(['success' => false, 'error' => 'Paramètres manquants ou invalides']);
  exit;
}

// Vérifie si une clé existe déjà
$stmt = $pdo->prepare("SELECT id FROM rsa_keys WHERE user_id = ? AND user_type = ?");
$stmt->execute([$user_id, $user_type]);
$key = $stmt->fetch();

if ($key) {
  $stmt = $pdo->prepare("UPDATE rsa_keys SET public_key = ? WHERE user_id = ? AND user_type = ?");
  $stmt->execute([$public_key, $user_id, $user_type]);
} else {
  $stmt = $pdo->prepare("INSERT INTO rsa_keys (user_type, user_id, public_key) VALUES (?, ?, ?)");
  $stmt->execute([$user_type, $user_id, $public_key]);
}

echo json_encode(['success' => true]);
