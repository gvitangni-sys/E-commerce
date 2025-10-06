<?php
session_start();
require_once("config.php");
require_once 'includes/livraison.php';

if (!isset($_SESSION['user_id'])) {
    exit("Utilisateur non connecté.");
}

// Clés fournies par CinetPay
$api_key = "366351404681fd277e11d54.67559621";
$site_id = "105894736";
$total = (int) $_POST['total'];
$transaction_id = uniqid("TX_", true);
$description = "Paiement UrDesire - Commande utilisateur";
$notify_url = "https://oseille-app.com/urdesire1/cinetpay_callback.php";
$return_url = "https://oseille-app.com/urdesire1/merci.php";

// Préparation des données pour l'API CinetPay

$data = [
    "transaction_id" => $transaction_id,
    "amount" => $total,
    "currency" => "XOF",
    "description" => $description,
    "apikey" => $api_key,
    "site_id" => $site_id,
    "notify_url" => $notify_url,
    "return_url" => $return_url,
    "channels" => "ALL",
    "customer_name" => $_SESSION['pseudo'] ?? 'Client',
    "customer_email" => "client@urdesire.com"
];

$curl = curl_init("https://api-checkout.cinetpay.com/v2/payment");

curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($curl);

if (curl_errno($curl)) {
    echo "Erreur cURL : " . curl_error($curl);
    exit;
}

$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

$result = json_decode($response, true);

if (!headers_sent()) {
    // Redirige uniquement si aucun contenu n’a été envoyé
    header("Location: " . $result['data']['payment_url']);
    exit;
} else {
    echo "Impossible de rediriger, des données ont déjà été envoyées.";
}

if ($http_code === 200 && isset($result['data']['payment_url'])) {
    header("Location: " . $result['data']['payment_url']);
    exit;
} else {
    // uniquement en cas d’échec
    echo "Erreur CinetPay : ";
    var_dump($result);
}
?>
