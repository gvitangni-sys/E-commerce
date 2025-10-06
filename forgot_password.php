<?php
session_start();
require_once 'config.php';

$step = 0;
$pseudo = $_POST['pseudo'] ?? '';
$answer = $_POST['answer'] ?? '';
$new_pass = $_POST['new_pass'] ?? '';
$security_question = '';
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!isset($_POST['step'])) {
        // Étape 1 : recherche de la question secrète
        $stmt = $pdo->prepare("SELECT security_question FROM users WHERE pseudo = ?");
        $stmt->execute([$pseudo]);
        $security_question = $stmt->fetchColumn();
        if ($security_question) {
            $step = 1;
        } else {
            $message = "Pseudo introuvable.";
        }
    } elseif ($_POST['step'] == '1') {
        // Étape 2 : vérification de la réponse
        $stmt = $pdo->prepare("SELECT security_answer FROM users WHERE pseudo = ?");
        $stmt->execute([$pseudo]);
        $row = $stmt->fetch();
        if ($row && password_verify($answer, $row['security_answer'])) {
            $step = 2;
        } else {
            $message = "Mauvaise réponse à la question secrète.";
            $step = 1;
            $stmt = $pdo->prepare("SELECT security_question FROM users WHERE pseudo = ?");
            $stmt->execute([$pseudo]);
            $security_question = $stmt->fetchColumn();
        }
    } elseif ($_POST['step'] == '2') {
        // Étape 3 : mise à jour du mot de passe
        if (strlen($new_pass) < 4) {
            $message = "Le mot de passe est trop court.";
            $step = 2;
        } else {
            $hashed = password_hash($new_pass, PASSWORD_DEFAULT);
            $update = $pdo->prepare("UPDATE users SET password = ? WHERE pseudo = ?");
            $update->execute([$hashed, $pseudo]);
            $message = "Votre mot de passe a été mis à jour avec succès.";
            $step = 3;
        }
    }
}
?>
<!doctype html>
<html class="no-js" lang="zxx">

<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>UrDesire - Connexion</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon-32x32.png">
  <link rel="stylesheet" href="assets/css/bootstrap.css">
  <link rel="stylesheet" href="assets/css/animate.css">
  <link rel="stylesheet" href="assets/css/swiper-bundle.css">
  <link rel="stylesheet" href="assets/css/slick.css">
  <link rel="stylesheet" href="assets/css/magnific-popup.css">
  <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
  <link rel="stylesheet" href="assets/css/flaticon_shofy.css">
  <link rel="stylesheet" href="assets/css/spacing.css">
  <link rel="stylesheet" href="assets/css/main.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>

<body>
  <!-- pre loader area start -->
  <div id="loading">
    <div id="loading-center">
      <div id="loading-center-absolute">
        <div class="tp-preloader-circle" style="position: relative; width: 190px; height: 190px; background-color: black; border-radius: 50%;">
          <svg width="190" height="190" viewBox="0 0 380 380" fill="none" xmlns="http://www.w3.org/2000/svg" style="position: absolute; top: 0; left: 0; z-index: 2;">
            <circle stroke="#D9D9D9" cx="190" cy="190" r="180" stroke-width="6" stroke-linecap="round" />
            <circle stroke="red" cx="190" cy="190" r="180" stroke-width="6" stroke-linecap="round" />
          </svg>
          <img src="assets/img/logo/preloader/preloader-icon-centered.svg" alt="logo" style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 120px; height: 120px; z-index: 1;">
        </div>
        <h3 class="tp-preloader-title">UrDesire</h3>
        <p class="tp-preloader-subtitle">Loading</p>
      </div>
    </div>
  </div>
  <!-- pre loader area end -->

  <!-- header area start -->
  <header>
    <div class="tp-header-area tp-header-style-primary tp-header-height">
      <div id="header-sticky" class="tp-header-bottom-2 tp-header-sticky" style="background-color: #030001;">
        <div class="container" style="background-color: black;">
          <div class="tp-mega-menu-wrapper p-relative">
            <div class="row align-items-center">
              <div class="col-xl-2 col-lg-5 col-md-5 col-sm-4 col-6">
                <div class="logo">
                    <img src="assets/img/logo/logo/logo-noground.png" alt="logo" style="height: 80px; width: 80px;">
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </header>

      <main>

         <!-- breadcrumb area start -->
         <section class="breadcrumb__area include-bg text-center pt-95 pb-50">
            <div class="container">
               <div class="row">
                  <div class="col-xxl-12">
                     <div class="breadcrumb__content p-relative z-index-1">
                        <h3 class="breadcrumb__title">Mot de passe oublié</h3>
                        <div class="breadcrumb__list">
                           <span><a href="#">Accueil</a></span>
                           <span>Réinitialiser le mot de passe</span>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- breadcrumb area end -->

         <!-- login area start -->
         <section class="tp-login-area pb-140 p-relative z-index-1 fix">
            <div class="tp-login-shape">
               <img class="tp-login-shape-1" src="assets/img/login/login-shape-1.png" alt="">
               <img class="tp-login-shape-2" src="assets/img/login/login-shape-2.png" alt="">
               <img class="tp-login-shape-3" src="assets/img/login/login-shape-3.png" alt="">
               <img class="tp-login-shape-4" src="assets/img/login/login-shape-4.png" alt="">
            </div>
            <div class="container">
               <div class="row justify-content-center">
                  <div class="col-xl-6 col-lg-8">
                     <div class="tp-login-wrapper">
                        <div class="tp-login-top text-center mb-30">
                           <h3 class="tp-login-title">Réinitialiser</h3>
                           <p>Entrez votre pseudo pour demander la réinitialisation du mot de passe.</p>
                        </div>
                        <div class="tp-login-option">
                           <?php if ($step === 0): ?>
              <form method="POST">
                <div class="mb-3">
                  <label class="form-label">Pseudo</label>
                  <input type="text" name="pseudo" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">Suivant</button>
              </form>

            <?php elseif ($step === 1): ?>
              <form method="POST">
                <input type="hidden" name="step" value="1">
                <input type="hidden" name="pseudo" value="<?= htmlspecialchars($pseudo) ?>">
                <div class="mb-3">
                  <label class="form-label"><?= htmlspecialchars($security_question) ?></label>
                  <input type="text" name="answer" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-success w-100">Valider la réponse</button>
              </form>

            <?php elseif ($step === 2): ?>
              <form method="POST">
                <input type="hidden" name="step" value="2">
                <input type="hidden" name="pseudo" value="<?= htmlspecialchars($pseudo) ?>">
                <div class="mb-3">
                  <label class="form-label">Nouveau mot de passe</label>
                  <input type="password" name="new_pass" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-dark w-100">Réinitialiser</button>
              </form>

            <?php elseif ($step === 3): ?>
              <div class="alert alert-success text-center"><?= $message ?></div>
              <a href="login.php" class="tp-login-btn w-100" style="background-color: #E44C76; color: white;" onmouseover="this.style.backgroundColor='#C50E40'" onmouseout="this.style.backgroundColor='#E44C76'">Se connecter</a>
            <?php endif; ?>

            <?php if (!empty($message) && $step !== 3): ?>
              <div class="alert alert-danger mt-3"><?= $message ?></div>
            <?php endif; ?>
                           <div class="tp-login-suggetions d-sm-flex align-items-center justify-content-center">
                              <div class="tp-login-forgot">
                                 <span>Vous vous souvenez du mot de passe ? <a href="login.php"> Connexion</a></span>

                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </section>
         <!-- login area end -->

      </main>
      





      <!-- JS here -->
      <script data-cfasync="false" src="../../cdn-cgi/scripts/5c5dd728/cloudflare-static/email-decode.min.js"></script><script src="assets/js/vendor/jquery.js"></script>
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
   </body>

</html>

