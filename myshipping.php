<?php
require_once 'config.php'; // Connexion PDO
session_start();

$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    header("Location: login.php");
    exit();
}

// Récupérer les livraisons de l'utilisateur (client)
$stmt = $pdo->prepare("SELECT l.id, l.order_id, o.order_number, l.date_heure_livraison, l.statut
                       FROM livraisons l
                       JOIN orders o ON o.id = l.order_id
                       WHERE l.client_id = ?
                       ORDER BY l.date_heure_livraison DESC");
$stmt->execute([$user_id]);
$livraisons = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<body>
<main>
   <!-- Breadcrumb -->
   <section class="breadcrumb__area include-bg pt-95 pb-50">
      <div class="container">
         <div class="row">
            <div class="col-xxl-12">
               <div class="breadcrumb__content">
                  <h3 class="profile__notification-title">Mes Livraisons</h3>
               </div>
            </div>
         </div>
      </div>
   </section>

   <!-- Deliveries List -->
   <section class="tp-cart-area pb-120">
      <div class="container">
         <div class="row">
            <div class="col-xl-12">
               <div class="tp-cart-list mb-45">
                  <table class="table">
                     <thead>
                        <tr>
                           <th>Commande #</th>
                           <th>Date de Livraison</th>
                           <th>Statut</th>
                           <th>Discussion</th>
                        </tr>
                     </thead>
                     <tbody>
                        <?php if (count($livraisons) > 0): ?>
                           <?php foreach ($livraisons as $livraison): ?>
                              <tr>
                                 <td>#<?= htmlspecialchars($livraison['order_number']) ?></td>
                                 <td><?= date('d/m/Y H:i', strtotime($livraison['date_heure_livraison'])) ?></td>
                                 <td>
                                    <span class="badge bg-<?php
                                       switch ($livraison['statut']) {
                                          case 'livré': echo 'success'; break;
                                          case 'en retard': echo 'danger'; break;
                                          case 'prévu': default: echo 'warning'; break;
                                       }
                                    ?>">
                                       <?= ucfirst($livraison['statut']) ?>
                                    </span>
                                 </td>
                                 <td>
                                    <a href="chat-client.php?livraison_id=<?= $livraison['id'] ?>" class="btn btn-sm btn-outline-primary">
                                       <i class="fa-regular fa-comments"></i> Discuter
                                    </a>
                                 </td>
                              </tr>
                           <?php endforeach; ?>
                        <?php else: ?>
                           <tr>
                              <td colspan="4" class="text-center">Aucune livraison trouvée.</td>
                           </tr>
                        <?php endif; ?>
                     </tbody>
                  </table>
               </div>
            </div>
         </div>
      </div>
   </section>
</main>

<!-- JS here -->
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
<script src="https://unpkg.com/infinite-ajax-scroll@3/dist/infinite-ajax-scroll.min.js"></script>
<script src="assets/js/main.js"></script>
</body>
</html>
