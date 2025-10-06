<?php
session_start();
require_once 'config.php';

$email = $_POST['email'] ?? '';
$password = $_POST['mot_de_passe'] ?? '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($email);
    $password = trim($password);

    if ($email === '' || $password === '') {
        $error = "Veuillez remplir tous les champs.";
    } else {
        $stmt = $pdo->prepare("SELECT id, mot_de_passe, nom FROM livreurs WHERE email = ?");
        $stmt->execute([$email]);
        $livreur = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($livreur && password_verify($password, $livreur['mot_de_passe'])) {
            $_SESSION['livreur_id'] = $livreur['id'];
            $_SESSION['livreur_nom'] = $livreur['nom'];
            header("Location: dashboard-livreur.php");
            exit;
        } else {
            $error = "Identifiants incorrects.";
        }
    }
}
?>

<!doctype html>
<html class="no-js" lang="fr">

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>Connexion Livreur - UrDesire</title>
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
            <h3 class="tp-login-title">Connexion Livreur</h3>
            <p>Pas encore inscrit ? <span><a href="register-livreur.php">Cliquez ici</a></span></p>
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
              <label for="email" class="form-label">Adresse Email</label>
              <input type="email" class="form-control" id="email" name="email" required value="<?= htmlspecialchars($email) ?>">
            </div>
            <div class="mb-3">
              <label for="mot_de_passe" class="form-label">Mot de passe</label>
              <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required>
            </div>
            <button type="submit" class="btn w-100" style="background-color: #E44C76; color: white;" onmouseover="this.style.backgroundColor='#C50E40'" onmouseout="this.style.backgroundColor='#E44C76'">Connexion</button>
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
</body>
</html>

