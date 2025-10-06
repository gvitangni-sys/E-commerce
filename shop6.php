<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);
session_start();

if (!isset($_SESSION['pseudo'])) {
    exit;
}

require_once 'config.php';

// Filtres GET
$category_id = isset($_GET['category']) ? (int) $_GET['category'] : null;
$minPrice = isset($_GET['min_price']) ? (int) $_GET['min_price'] : 0;
$maxPrice = isset($_GET['max_price']) ? (int) $_GET['max_price'] : 999999;
$stockFilter = $_GET['stock'] ?? null;

// Ces filtres seront utilisés dans products-grid.php
?>
<?php include 'includes/header.php'; ?>

<main>
   <section class="breadcrumb__area include-bg pt-95 pb-50">
      <div class="container">
         <div class="row">
            <div class="col-xxl-12">
               <div class="breadcrumb__content p-relative z-index-1">
                  <h3 class="breadcrumb__title">Boutique</h3>
                  <div class="breadcrumb__list">
                     <span><a href="index.php">Accueil</a></span>
                     <span> / </span>
                     <span>Boutique</span>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </section>

   <section class="tp-shop-area pb-120">
      <div class="container">
         <div class="row">
            <!-- Sidebar -->
            <div class="col-xl-3 col-lg-4">
               <div class="tp-shop-sidebar mr-10">
                  <div class="tp-shop-widget mb-35">
                     <h3 class="tp-shop-widget-title">Filtrer par prix</h3>
                     <form method="get">
                        <input type="hidden" name="category" value="<?= $category_id ?? '' ?>">
                        <input type="number" name="min_price" placeholder="Prix min" value="<?= $minPrice ?>">
                        <input type="number" name="max_price" placeholder="Prix max" value="<?= $maxPrice ?>">
                        <button type="submit" class="btn btn-sm btn-dark mt-2">Appliquer</button>
                     </form>
                  </div>

                  <div class="tp-shop-widget mb-35">
                     <h3 class="tp-shop-widget-title">Statut du produit</h3>
                     <form method="get">
                        <input type="hidden" name="category" value="<?= $category_id ?? '' ?>">
                        <label><input type="radio" name="stock" value="in" <?= ($stockFilter === 'in') ? 'checked' : '' ?>> En stock</label><br>
                        <label><input type="radio" name="stock" value="out" <?= ($stockFilter === 'out') ? 'checked' : '' ?>> En rupture</label><br>
                        <button type="submit" class="btn btn-sm btn-dark mt-2">Filtrer</button>
                     </form>
                  </div>

                  <div class="tp-shop-widget mb-35">
                     <h3 class="tp-shop-widget-title">Catégories</h3>
                     <ul>
                        <li><a href="shop.php">Tous les produits</a></li>
                        <?php
                        $stmt = $pdo->query("SELECT id, name FROM categories");
                        while ($cat = $stmt->fetch()) {
                           echo '<li><a href="shop.php?category=' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</a></li>';
                        }
                        ?>
                     </ul>
                  </div>
               </div>
            </div>

            <!-- Zone produits -->
            <div class="col-xl-9 col-lg-8">
               <?php include 'products-grid.php'; ?>
            </div>
         </div>
      </div>
   </section>
</main>

<?php include 'includes/footer.php'; ?>
