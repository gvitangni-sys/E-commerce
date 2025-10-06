<?php
$api_key = "366351404681fd277e11d54.67559621";
$site_id = "105894736";

$data = [
  "transaction_id" => uniqid("TX_"),
  "amount" => 1000,
  "currency" => "XOF",
  "description" => "Paiement test",
  "apikey" => $api_key,
  "site_id" => $site_id,
  "notify_url" => "https://oseille-app.com/urdesire1/cinetpay_callback.php",
  "return_url" => "https://oseille-app.com/urdesire1/merci.php",
  "channels" => "ALL",
  "customer_name" => "Testeur",
  "customer_email" => "test@urdesire.com"
];

$curl = curl_init("https://api-checkout.cinetpay.com/v2/payment");
curl_setopt($curl, CURLOPT_RETURNTRANSFER, true);
curl_setopt($curl, CURLOPT_HTTPHEADER, ["Content-Type: application/json"]);
curl_setopt($curl, CURLOPT_POST, true);
curl_setopt($curl, CURLOPT_POSTFIELDS, json_encode($data));

$response = curl_exec($curl);
$http_code = curl_getinfo($curl, CURLINFO_HTTP_CODE);
curl_close($curl);

echo "<h3>Code HTTP : $http_code</h3>";
echo "<pre>";
var_dump(json_decode($response, true));
echo "</pre>";
