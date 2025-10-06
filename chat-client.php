<?php
require_once 'config.php';
session_start();

$isClient = true; // Client

$session_key = $isClient ? 'user_id' : 'livreur_id';
$my_id = $_SESSION[$session_key] ?? null;
if (!$my_id) {
  header("Location: login.php");
  exit;
}

$livraison_id = $_GET['livraison_id'] ?? null;
if (!$livraison_id) {
  echo "Livraison non spécifiée.";
  exit;
}

$stmt = $pdo->prepare("SELECT * FROM livraisons WHERE id = ?");
$stmt->execute([$livraison_id]);
$livraison = $stmt->fetch();
if (!$livraison) {
  echo "Livraison introuvable.";
  exit;
}

if (($isClient && $livraison['client_id'] != $my_id) || (!$isClient && $livraison['livreur_id'] != $my_id)) {
  echo "Accès refusé.";
  exit;
}

$other_id = $isClient ? $livraison['livreur_id'] : $livraison['client_id'];

$stmt = $pdo->prepare("SELECT * FROM messages WHERE livraison_id = ? ORDER BY timestamp ASC");
$stmt->execute([$livraison_id]);
$messages = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->prepare("SELECT public_key FROM rsa_keys WHERE user_id = ? AND user_type = ?");
$stmt->execute([$other_id, $isClient ? 'livreur' : 'client']);
$public_key = $stmt->fetchColumn();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Discussion avec le livreur</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon-32x32.png">
      <link rel="stylesheet" href="assets/css/bootstrap.css">
      <link rel="stylesheet" href="assets/css/animate.css">
      <link rel="stylesheet" href="assets/css/swiper-bundle.css">
      <link rel="stylesheet" href="assets/css/slick.css">
      <link rel="stylesheet" href="assets/css/magnific-popup.css">
      <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
  <script src="https://cdn.jsdelivr.net/npm/crypto-js@4.1.1/crypto-js.min.js"></script>
  <style>
    body {
      background-color: #f8f9fa;
      margin-top: 120px;
    }
    .tp-header-area {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      z-index: 1000;
    }
    .chat-header {
      background-color: #E44C76;
      color: #000;
      padding: 12px 20px;
      border-radius: 8px 8px 0 0;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }
    .chat-box {
      max-height: 400px;
      overflow-y: auto;
      border: 1px solid #ddd;
      border-top: none;
      padding: 15px;
      background: #fff;
      display: flex;
      flex-direction: column;
      gap: 8px;
    }
    .message {
      padding: 10px 15px;
      border-radius: 10px;
      max-width: 80%;
      display: inline-block;
    }
    .sent {
      background-color: #F5C4D3;
      align-self: flex-end;
      text-align: right;
    }
    .received {
      background-color: #e9ecef;
      align-self: flex-start;
      text-align: left;
    }
  </style>
</head>
<body class="p-4">
  <header>
    <div class="tp-header-area tp-header-style-primary tp-header-height">
      <div id="header-sticky" class="tp-header-bottom-2 tp-header-sticky" style="background-color: #030001;">
        <div class="container" style="background-color: black;">
          <div class="tp-mega-menu-wrapper p-relative">
            <div class="row align-items-center">
              <div class="col-xl-2 col-lg-5 col-md-5 col-sm-4 col-6">
                <div class="logo">
                  <a href="index.php">
                    <img src="assets/img/logo/logo/logo-noground.png" alt="logo" style="height: 80px; width: 80px;">
                  </a>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>
  <div class="container">
    <div class="chat-header mb-0">
      <h5>Discussion avec le livreur</h5>
      <a href="profile.php" class="btn btn-sm btn-outline-dark">Fermer</a>
    </div>
    <div class="chat-box mb-3" id="chat-box">
      <?php foreach ($messages as $msg): ?>
        <div class="message <?= $msg['sender_user_id'] == $my_id ? 'sent' : 'received' ?>">
          <span class="encrypted" data-msg="<?= htmlspecialchars($msg['message_text']) ?>"></span><br>
          <small class="text-muted"><?= date('d/m/Y H:i', strtotime($msg['timestamp'])) ?></small>
        </div>
      <?php endforeach; ?>
    </div>
    <form id="chat-form" class="d-flex flex-column gap-2">
      <input type="hidden" name="livraison_id" value="<?= $livraison_id ?>">
      <input type="hidden" name="receiver_livreur_id" value="<?= $other_id ?>">
      <input type="text" name="message" class="form-control" placeholder="Votre message..." required>
      <button type="submit" class="btn " style="margin-top: 10px; padding: 10px 20px; border-radius: 5px; border: none; background-color: #E44C76; color: white;"
              onmouseover="this.style.backgroundColor='#C50E40'" onmouseout="this.style.backgroundColor='#E44C76'">Envoyer</button>
    </form>
  </div>
  <script>
    const publicKey = `<?= $public_key ?>`;
    if (!publicKey) alert("Clé publique manquante.");
    document.querySelectorAll('.encrypted').forEach(span => {
      try { span.textContent = atob(span.dataset.msg); }
      catch (e) { span.textContent = "(Message illisible)"; }
    });
    document.getElementById("chat-form").addEventListener("submit", function (e) {
      e.preventDefault();
      const message = e.target.message.value.trim();
      const livraisonId = e.target.livraison_id.value;
      const receiverId = e.target.receiver_livreur_id.value;
      const encrypted = btoa(message);
      fetch("includes/send_message_client.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ message: encrypted, livraison_id: livraisonId, receiver_livreur_id: receiverId })
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          const now = new Date().toLocaleString();
          document.getElementById("chat-box").innerHTML += `
            <div class="message sent">
              <span>${message}</span><br><small class="text-muted">${now}</small>
            </div>`;
          e.target.message.value = "";
        } else alert("Erreur : " + data.error);
      });
    });
  </script>
  
</body>
</html>
