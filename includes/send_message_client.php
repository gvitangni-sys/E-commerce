
<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
require_once(__DIR__ . '/../config.php'); 

session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'error' => 'Non autorisé']);
    exit;
}

$user_id = $_SESSION['user_id'];

$data = json_decode(file_get_contents("php://input"), true);
$message = $data['message'] ?? '';
$livraison_id = $data['livraison_id'] ?? null;
$receiver_livreur_id = $data['receiver_livreur_id'] ?? null;

if (!$message || !$livraison_id || !$receiver_livreur_id) {
    echo json_encode(['success' => false, 'error' => 'Paramètres manquants']);
    exit;
}

// Vérifier que la livraison appartient au client
$stmt = $pdo->prepare("SELECT id FROM livraisons WHERE id = ? AND client_id = ? AND livreur_id = ?");
$stmt->execute([$livraison_id, $user_id, $receiver_livreur_id]);
if (!$stmt->fetch()) {
    echo json_encode(['success' => false, 'error' => 'Livraison invalide']);
    exit;
}

// Enregistrer le message
$stmt = $pdo->prepare("INSERT INTO messages (sender_user_id, receiver_livreur_id, message_text, livraison_id, timestamp) VALUES (?, ?, ?, ?, NOW())");
$success = $stmt->execute([$user_id, $receiver_livreur_id, $message, $livraison_id]);

echo json_encode(['success' => $success]);
