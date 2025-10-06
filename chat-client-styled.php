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
  <style>
    body { background-color: #f8f9fa; }
    .chat-header {
      background-color: #fcb900;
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
      background-color: #fff3cd;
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
      <button type="submit" class="btn btn-success">Envoyer</button>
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
