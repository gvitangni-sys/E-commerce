<?php
// admin_login.php
session_start();
require_once("config.php");

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username']);
  $password = trim($_POST['password']);

  $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
  $stmt->execute([$username]);
  $admin = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($admin && password_verify($password, $admin['password'])) {
    $_SESSION['admin_id'] = $admin['id'];
    $_SESSION['admin_username'] = $admin['username'];
    header("Location: admin_dashboard.php");
    exit;
  } else {
    $error = "Nom d'utilisateur ou mot de passe incorrect";
  }
}
?>
<!doctype html>
<html class="no-js" lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Connexion Admin | UrDesire</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon-32x32.png">
   <link rel="stylesheet" href="assets/css/bootstrap.css">
   <link rel="stylesheet" href="assets/css/animate.css">
   <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
   <link rel="stylesheet" href="assets/css/main.css">
</head>
<body>
  <main>
    <header>
        <div class="tp-header-area tp-header-style-primary tp-header-height">
            <div id="header-sticky" class="tp-header-bottom-2 tp-header-sticky" style="background-color: #030001;">
            <div class="container" style="background-color: black;">
                <div class="tp-mega-menu-wrapper p-relative">
                <div class="row align-items-center">
                    <div class="col-xl-2 col-lg-5 col-md-5 col-sm-4 col-6">
                    <div class="logo">
                        <a href="login.php">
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
          <div class="col-lg-6col-lg-8">
            <div class="tp-login-wrapper">
             <div class="tp-login-top text-center mb-30">
                <h3 class="tp-login-title">Connexion Admin</h3>
                <p>Pas encore inscrit ? <span><a href="admin_register.php">Cliquez ici</a></span></p>
            </div>
              <?php if ($error): ?>
                <div class="alert alert-danger text-center"><?= $error ?></div>
              <?php endif; ?>
              <form method="POST">
                <label for="username">Nom d'utilisateur <span>*</span></label>
                <input id="username" name="username" type="text" placeholder="Nom admin" required>
                <label for="password">Mot de passe <span>*</span></label>
                <input id="password" name="password" type="password" placeholder="********" required>
                <button type="submit" class="btn w-100" style="background-color: #E44C76; color: white;" onmouseover="this.style.backgroundColor='#C50E40'" onmouseout="this.style.backgroundColor='#E44C76'">Connexion</button>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
</body>
</html>