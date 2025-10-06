<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: application/json');
require_once(__DIR__ . '/../config.php');
session_start();

if (!isset($_SESSION['livreur_id'])) {
  echo json_encode(['success' => false, 'error' => 'Non autorisé']);
  exit;
}

$data = json_decode(file_get_contents("php://input"), true);
$message = $data['message'] ?? '';
$livraison_id = $data['livraison_id'] ?? null;
$receiver_id = $data['receiver_user_id'] ?? null;

if (!$message || !$livraison_id || !$receiver_id) {
  echo json_encode(['success' => false, 'error' => 'Paramètres manquants']);
  exit;
}

$livreur_id = $_SESSION['livreur_id'];

// Vérification que la livraison correspond bien
$stmt = $pdo->prepare("SELECT id FROM livraisons WHERE id = ? AND livreur_id = ? AND client_id = ?");
$stmt->execute([$livraison_id, $livreur_id, $receiver_id]);
if (!$stmt->fetch()) {
  echo json_encode(['success' => false, 'error' => 'Livraison invalide']);
  exit;
}

// Enregistrement
$stmt = $pdo->prepare("INSERT INTO messages (sender_livreur_id, receiver_user_id, message_text, livraison_id, timestamp) VALUES (?, ?, ?, ?, NOW())");
$success = $stmt->execute([$livreur_id, $receiver_id, $message, $livraison_id]);

echo json_encode (['success' => $success, 'error' => $success ? null : 'Échec de l\'envoi du message']);