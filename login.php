<?php
session_start();
require_once 'config.php';

$error = '';
$pseudo = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pseudo = trim($_POST['pseudo'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($pseudo) || empty($password)) {
        $error = "Veuillez remplir tous les champs.";
    } else {
        try {
            $stmt = $pdo->prepare("SELECT id, password FROM users WHERE pseudo = ?");
            $stmt->execute([$pseudo]);
            $user = $stmt->fetch();

            if ($user && password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['pseudo'] = $pseudo;
                header("Location: index.php");
                exit;
            } else {
                $error = "Pseudo ou mot de passe incorrect.";
            }
        } catch (PDOException $e) {
            $error = "Erreur serveur : " . $e->getMessage();
        }
    }
}
?>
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
  <!-- header area end -->

  <main>
    <section class="tp-login-area pb-140 p-relative z-index-1 fix">
      <div class="container">
        <div class="row justify-content-center">
          <div class="col-xl-6 col-lg-8">
            <div class="tp-login-wrapper">
              <div class="tp-login-top text-center mb-30">
                <h3 class="tp-login-title">Connexion à UrDesire</h3>
                <p>Pas encore de compte ? <span><a href="register.php">Créer un compte gratuit</a></span></p>
              </div>

              <?php if (!empty($error)) : ?>
              <div class="alert alert-danger text-center">
                <?= htmlspecialchars($error) ?>
              </div>
              <?php endif; ?>

              <form action="login.php" method="POST">
                <div class="tp-login-input-wrapper">
                  <div class="tp-login-input-box">
                    <div class="tp-login-input">
                      <input id="pseudo" name="pseudo" type="text" placeholder="Votre pseudo" value="<?= htmlspecialchars($pseudo) ?>" required>
                    </div>
                    <div class="tp-login-input-title">
                      <label for="pseudo">Pseudo</label>
                    </div>
                  </div>
                  <div class="tp-login-input-box">
                    <div class="tp-login-input">
                      <input id="tp_password" name="password" type="password" placeholder="Mot de passe" required>
                    </div>
                    <div class="tp-login-input-title">
                      <label for="tp_password">Mot de passe</label>
                    </div>
                  </div>
                </div>
                <div class="tp-login-suggetions d-sm-flex align-items-center justify-content-between mb-20">
                  <div class="tp-login-remeber">
                    <input id="remember" type="checkbox">
                    <label for="remember">Se souvenir de moi</label>
                  </div>
                  <div class="tp-login-forgot">
                    <a href="forgot_password.php">Mot de passe oublié ?</a>
                  </div>
                </div>
                <div class="tp-login-bottom">
                  <button type="submit" class="tp-login-btn w-100" style="background-color: #E44C76; color: white;" onmouseover="this.style.backgroundColor='#C50E40'" onmouseout="this.style.backgroundColor='#E44C76'">Connexion</button>
                </div>
              </form>

            </div>
          </div>
        </div>
      </div>
    </section>
  </main>

  <?php include 'includes/footer.php'; ?>
<script>
    $(window).on('load', function () {
      $('#loading').fadeOut(500);
    });
  </script>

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
