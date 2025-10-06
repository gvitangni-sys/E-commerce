<?php
session_start();
require_once("config.php");

// Vérifie si l'utilisateur est connecté
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>

<!doctype html>
<html class="no-js" lang="fr">
<head>
  <meta charset="utf-8">
  <meta http-equiv="x-ua-compatible" content="ie=edge">
  <title>Mon Profil | UrDesire</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSS principaux -->
  <link rel="stylesheet" href="assets/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/css/animate.css">
  <link rel="stylesheet" href="assets/css/custom-animation.css">
  <link rel="stylesheet" href="assets/css/swiper-bundle.css">
  <link rel="stylesheet" href="assets/css/slick.css">
  <link rel="stylesheet" href="assets/css/nice-select.css">
  <link rel="stylesheet" href="assets/css/flaticon.css">
  <link rel="stylesheet" href="assets/css/meanmenu.css">
  <link rel="stylesheet" href="assets/css/font-awesome-pro.css">
  <link rel="stylesheet" href="assets/css/magnific-popup.css">
  <link rel="stylesheet" href="assets/css/spacing.css">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php include("includes/header.php"); ?>
<?php include("includes/cart-mini.php"); ?>

<main>
  <section class="profile-area pt-100 pb-100">
    <div class="container">
      <div class="row">
        <div class="col-lg-3">
          <div class="profile__tab mb-30">
            <nav>
              <div class="nav flex-column nav-pills" id="profile-tab" role="tablist" aria-orientation="vertical">
                <button class="nav-link active" id="profile-tab1" data-bs-toggle="pill" data-bs-target="#profile" type="button" role="tab" aria-controls="profile" aria-selected="true">
                  Profil
                </button>
                <button class="nav-link" id="infos-tab" data-bs-toggle="pill" data-bs-target="#infos" type="button" role="tab" aria-controls="infos" aria-selected="false">
                  Informations personnelles
                </button>
              </div>
            </nav>
          </div>
        </div>

        <div class="col-lg-9">
          <div class="tab-content" id="profile-tabContent">

            <!-- Onglet Profil -->
            <div class="tab-pane fade show active" id="profile" role="tabpanel" aria-labelledby="profile-tab1">
              <div class="profile__content">
                <h4 class="mb-4">Bienvenue, <?= htmlspecialchars($user['pseudo']) ?> !</h4>
                <p>Email : <?= htmlspecialchars($user['email'] ?? 'non défini') ?></p>
                <p>Date d'inscription : <?= htmlspecialchars($user['created_at']) ?></p>
              </div>
            </div>

            <!-- Onglet Informations personnelles -->
            <div class="tab-pane fade" id="infos" role="tabpanel" aria-labelledby="infos-tab">
              <div class="profile__content">
                <h4 class="mb-4">Modifier vos informations personnelles</h4>
                <form action="update_profile.php" method="POST">
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label for="pseudo" class="form-label">Pseudo</label>
                      <input type="text" name="pseudo" id="pseudo" class="form-control" value="<?= htmlspecialchars($user['pseudo']) ?>" required>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label for="email" class="form-label">Email</label>
                      <input type="email" name="email" id="email" class="form-control" value="<?= htmlspecialchars($user['email']) ?>" required>
                    </div>
                  </div>
                  <button type="submit" class="btn btn-primary">Mettre à jour</button>
                </form>
              </div>
            </div>

          </div>
        </div>
      </div>
    </div>
  </section>
</main>

<?php include("includes/footer.php"); ?>

<!-- JS de base -->
<script src="assets/js/vendor/jquery.js"></script>
<script src="assets/js/vendor/waypoints.js"></script>
<script src="assets/js/bootstrap-bundle.js"></script>
<script src="assets/js/meanmenu.js"></script>
<script src="assets/js/swiper-bundle.js"></script>
<script src="assets/js/slick.js"></script>
<script src="assets/js/magnific-popup.js"></script>
<script src="assets/js/parallax.js"></script>
<script src="assets/js/nice-select.js"></script>
<script src="assets/js/counterup.js"></script>
<script src="assets/js/wow.js"></script>
<script src="assets/js/isotope-pkgd.js"></script>
<script src="assets/js/imagesloaded-pkgd.js"></script>
<script src="assets/js/ajax-form.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
