<?php
session_start();
require_once 'config.php';

$nom = $_POST['nom'] ?? '';
$email = $_POST['email'] ?? '';
$password = $_POST['mot_de_passe'] ?? '';
$telephone = $_POST['telephone'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nom = trim($nom);
    $email = trim($email);
    $password = trim($password);
    $telephone = trim($telephone);

    if ($nom === '' || $email === '' || $password === '') {
        $error = "Veuillez remplir tous les champs obligatoires.";
    } else {
        $stmt = $pdo->prepare("SELECT id FROM livreurs WHERE email = ?");
        $stmt->execute([$email]);

        if ($stmt->fetch()) {
            $error = "Cette adresse email est déjà utilisée.";
        } else {
            $hashed = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO livreurs (nom, email, mot_de_passe, telephone) VALUES (?, ?, ?, ?)");
            $stmt->execute([$nom, $email, $hashed, $telephone]);

            $_SESSION['livreur_id'] = $pdo->lastInsertId();
            $_SESSION['livreur_nom'] = $nom;
            header("Location: dashboard-livreur.php");
            exit;
        }
    }
}
?>

<!doctype html>
<html class="no-js" lang="fr">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>Inscription Livreur - UrDesire</title>
   <meta name="viewport" content="width=device-width, initial-scale=1">
   <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon-32x32.png">
   <link rel="stylesheet" href="assets/css/bootstrap.css">
   <link rel="stylesheet" href="assets/css/animate.css">
   <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
   <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>
<header>
  <div class="tp-header-area tp-header-style-primary tp-header-height">
    <div id="header-sticky" class="tp-header-bottom-2 tp-header-sticky" style="background-color: #030001;">
      <div class="container" style="background-color: black;">
        <div class="tp-mega-menu-wrapper p-relative">
          <div class="row align-items-center">
            <div class="col-xl-2 col-lg-5 col-md-5 col-sm-4 col-6">
              <div class="logo">
                <a href="dashboard-livreur.php">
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

<section class="tp-login-area pb-140 p-relative z-index-1 fix">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-6 col-lg-8">
        <div class="tp-login-wrapper">
          <div class="tp-login-top text-center mb-30">
            <h3 class="tp-login-title">Inscription Livreur</h3>
            <p>Déjà inscrit ? <span><a href="login-livreur.php">Connexion ici</a></span></p>
          </div>

          <?php if (!empty($error)) : ?>
          <div class="tp-login-input-box">
            <div class="tp-login-input" style="background-color:#fff0f0; border: 1px solid #dc3545; padding: 12px; color: #dc3545; border-radius: 5px; text-align: center;">
              <?= htmlspecialchars($error) ?>
            </div>
          </div>
          <?php endif; ?>

          <form method="POST" action="">
            <div class="mb-3">
              <label for="nom" class="form-label">Nom</label>
              <input type="text" class="form-control" id="nom" name="nom" required value="<?= htmlspecialchars($nom) ?>">
            </div>
            <div class="mb-3">
              <label for="email" class="form-label">Adresse Email</label>
              <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($email) ?>">
            </div>
            <div class="mb-3">
              <label for="mot_de_passe" class="form-label">Mot de passe</label>
              <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            <div class="mb-3">
              <label for="telephone" class="form-label">Téléphone (facultatif)</label>
              <input type="text" class="form-control" id="telephone" name="telephone" value="<?= htmlspecialchars($telephone) ?>">
            </div>
            <button type="submit" class="btn w-100" style="background-color: #E44C76; color: white;" onmouseover="this.style.backgroundColor='#C50E40'" onmouseout="this.style.backgroundColor='#E44C76'">Créer mon compte livreur</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>

<?php include 'includes/footer.php'; ?>
<script src="assets/js/vendor/jquery.js"></script>
<script src="assets/js/bootstrap-bundle.js"></script>
<script src="assets/js/main.js"></script>

<script>
async function generateLivreurKeys() {
  const keyPair = await window.crypto.subtle.generateKey(
    {
      name: "RSA-OAEP",
      modulusLength: 2048,
      publicExponent: new Uint8Array([1, 0, 1]),
      hash: "SHA-256"
    },
    true,
    ["encrypt", "decrypt"]
  );

  const publicKey = await window.crypto.subtle.exportKey("spki", keyPair.publicKey);
  const privateKey = await window.crypto.subtle.exportKey("pkcs8", keyPair.privateKey);

  const publicPem = btoa(String.fromCharCode(...new Uint8Array(publicKey)));
  const privatePem = btoa(String.fromCharCode(...new Uint8Array(privateKey)));

  localStorage.setItem("rsa_public_key_livreur", publicPem);
  localStorage.setItem("rsa_private_key_livreur", privatePem);

  return publicPem;
}

document.addEventListener("DOMContentLoaded", async () => {
  const livreurId = <?= json_encode($_SESSION['livreur_id'] ?? null) ?>;
  if (!localStorage.getItem("rsa_public_key_livreur") && livreurId) {
    const publicKey = await generateLivreurKeys();

    fetch("storePublicKey.php", {
      method: "POST",
      headers: { "Content-Type": "application/json" },
      body: JSON.stringify({
        user_id: livreurId,
        public_key: publicKey,
        user_type: "livreur"
      })
    })
    .then(res => res.json())
    .then(data => {
      if (!data.success) {
        console.error("Erreur clé livreur :", data.error);
      }
    });
  }
});
</script>

</body>
</html>
