<?php
session_start();
require_once 'config.php';

$pseudo = $_POST['pseudo'] ?? '';
$password = $_POST['mot_de_passe'] ?? '';
$question = $_POST['security_question'] ?? '';
$answer = $_POST['security_answer'] ?? '';
$error = '';

// Soumission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($pseudo);
    $password = trim($password);
    $answer = trim($answer);

    if ($pseudo === '' || $password === '' || $question === '' || $answer === '') {
        $error = "Veuillez remplir tous les champs.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id FROM users WHERE pseudo = ?");
            $stmt->execute([$pseudo]);
            if ($stmt->fetch()) {
                $error = "Ce pseudo est déjà utilisé.";
            } else {
                $hashed = password_hash($password, PASSWORD_DEFAULT);
                $hashed_answer = password_hash($answer, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (pseudo, password, security_question, security_answer) VALUES (?, ?, ?, ?)");
                $stmt->execute([$pseudo, $hashed, $question, $hashed_answer]);

                $_SESSION['user_id'] = $pdo->lastInsertId();
                $_SESSION['pseudo'] = $pseudo;
                header("Location: index.php");
                exit;
            }
        } catch (PDOException $e) {
            $error = "Erreur serveur : " . $e->getMessage();
        }
    }
}
?>
<!doctype html>
<html class="no-js" lang="zxx">

<!-- Mirrored from html.weblearnbd.net/shofy-prv/shofy/login.php by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 15 Oct 2023 08:15:36 GMT -->

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>UrDesire - Boutique pour adultes</title>
   <meta name="description" content="">
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <!-- Place favicon.ico in the root directory -->
   <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon-32x32.png">

   <!-- CSS here -->
   <link rel="stylesheet" href="assets/css/bootstrap.css">
   <link rel="stylesheet" href="assets/css/animate.css">
   <link rel="stylesheet" href="assets/css/swiper-bundle.css">
   <link rel="stylesheet" href="assets/css/slick.css">
   <link rel="stylesheet" href="assets/css/magnific-popup.css">
   <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
   <link rel="stylesheet" href="assets/css/flaticon_shofy.css">
   <link rel="stylesheet" href="assets/css/spacing.css">
   <link rel="stylesheet" href="assets/css/main.css">
</head>

<body>
   <!--[if lte IE 9]>
      <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
      <![endif]-->




   <!-- back to top start -->
   <div class="back-to-top-wrapper">
      <button id="back_to_top" type="button" class="back-to-top-btn">
         <svg width="12" height="7" viewBox="0 0 12 7" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M11 6L6 1L1 6" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
               stroke-linejoin="round" />
         </svg>
      </button>
   </div>
   <!-- back to top end -->

   <!-- header area start -->
   <header>
      <div class="tp-header-area tp-header-style-primary tp-header-height">

         <!-- header bottom start -->
         <div id="header-sticky" class="tp-header-bottom-2 tp-header-sticky" style="background-color: #030001;">
            <div class="container" style="background-color: black;">
               <div class="tp-mega-menu-wrapper p-relative">
                  <div class="row align-items-center">
                     <div class="col-xl-2 col-lg-5 col-md-5 col-sm-4 col-6">
                        <div class="logo">
                           <a href="index.php">
                              <img src="assets/img/logo/logo/logo-noground.png" alt="logo"
                                 style="height: 80px; width: 80px;">
                           </a>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
   </header>
   <!-- header area end -->


<section class="tp-login-area pb-140 p-relative z-index-1 fix">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-xl-6 col-lg-8">
        <div class="tp-login-wrapper">
          <div class="tp-login-top text-center mb-30">
            <h3 class="tp-login-title">Créer un compte UrDesire</h3>
            <p>Vous avez déjà un compte ? <span><a href="login.php">Connectez-vous ici</a></span></p>
          </div>

          <?php if (!empty($error)) : ?>
          <div class="tp-login-input-box">
            <div class="tp-login-input" style="background-color:#fff0f0; border: 1px solid #dc3545; padding: 12px; color: #dc3545; border-radius: 5px; text-align: center;">
              <?= htmlspecialchars($error) ?>
            </div>
          </div>
          <?php endif; ?>

          <form method="POST" action="register.php">
            <div class="mb-3">
              <label for="pseudo" class="form-label">Pseudo</label>
              <input type="text" class="form-control" id="pseudo" name="pseudo" required value="<?= htmlspecialchars($pseudo) ?>">
            </div>
            <div class="mb-3">
              <label for="mot_de_passe" class="form-label">Mot de passe</label>
              <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            <div class="mb-3">
              <label for="security_question" class="form-label">Question de sécurité</label>
              <select class="form-select" name="security_question" id="security_question" required>
                <option value="">-- Choisissez une question --</option>
                <option value="Quel est le prénom de votre mère ?">Quel est le prénom de votre mère ?</option>
                <option value="Quel est votre film préféré ?">Quel est votre film préféré ?</option>
                <option value="Quel est le nom de votre premier animal ?">Quel est le nom de votre premier animal ?</option>
                <option value="Quel est le nom de votre école primaire ?">Quel est le nom de votre école primaire ?</option>
              </select>
            </div>
            <div class="mb-3">
              <label for="security_answer" class="form-label">Réponse</label>
              <input type="text" class="form-control" id="security_answer" name="security_answer" required>
            </div>
            <button type="submit" class="btn w-100" style="background-color: #E44C76; color: white;" onmouseover="this.style.backgroundColor='#C50E40'" onmouseout="this.style.backgroundColor='#E44C76'">Créer mon compte</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>


<?php include 'includes/footer.php'; ?>

 <!-- JS here -->
      <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script>
      <script src="assets/js/vendor/jquery.js"></script>
      <script src="assets/js/vendor/waypoints.js"></script>
      <script src="assets/js/bootstrap-bundle.js"></script>
      <script src="assets/js/meanmenu.js"></script>
      <script src="assets/js/swiper-bundle.js"></script>
      <script src="assets/js/slick.js"></script>
      <script src="assets/js/range-slider.js"></script>
      <script src="assets/js/magnific-popup.js"></script>
      <script src="assets/js/nice-select.js"></script>
      <script src="assets/js/purecounter.js"></script>
      <script src="assets/js/countdown.js"></script>
      <script src="assets/js/wow.js"></script>
      <script src="assets/js/isotope-pkgd.js"></script>
      <script src="assets/js/imagesloaded-pkgd.js"></script>
      <script src="assets/js/ajax-form.js"></script>
      <script src="assets/js/main.js"></script>
      
      <script>
        async function generateKeyPair() {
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

          // Export des clés
          const publicKey = await window.crypto.subtle.exportKey("spki", keyPair.publicKey);
          const privateKey = await window.crypto.subtle.exportKey("pkcs8", keyPair.privateKey);

          // Conversion base64
          const publicPem = btoa(String.fromCharCode(...new Uint8Array(publicKey)));
          const privatePem = btoa(String.fromCharCode(...new Uint8Array(privateKey)));

          // Stockage local
          localStorage.setItem("rsa_public_key", publicPem);
          localStorage.setItem("rsa_private_key", privatePem);

          return publicPem;
        }

        document.addEventListener("DOMContentLoaded", async () => {
          const userId = <?= json_encode($_SESSION['user_id'] ?? null) ?>;
          if (!localStorage.getItem("rsa_public_key") && userId) {
            const publicKey = await generateKeyPair();

            // Envoi au serveur
            fetch("storePublicKey.php", {
              method: "POST",
              headers: { "Content-Type": "application/json" },
              body: JSON.stringify({
                user_id: userId,
                public_key: publicKey,
                user_type: "client"
              })
            }).then(res => res.json()).then(data => {
              if (data.success) {
                console.log("Clé publique stockée avec succès");
              } else {
                console.error("Erreur stockage clé publique:", data.error);
              }
            });
          }
        });
      </script>

</body>
</html>

