<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();
if (!isset($_SESSION['pseudo'])) {
    exit;
}

require_once 'config.php';

// Récupération de la catégorie
$category_id = isset($_GET['category']) ? (int) $_GET['category'] : null;
$category_name = "Tous Nos Produits";

if ($category_id) {
    $stmtCat = $pdo->prepare("SELECT name FROM categories WHERE id = ?");
    $stmtCat->execute([$category_id]);
    $category_name = $stmtCat->fetchColumn() ?: $category_name;
}

// Filtres supplémentaires
$minPrice = isset($_GET['min_price']) ? (int) $_GET['min_price'] : 0;
$maxPrice = isset($_GET['max_price']) ? (int) $_GET['max_price'] : 999999;
$stockFilter = $_GET['stock'] ?? null;

// Construction de la requête
$sql = "SELECT * FROM products WHERE price BETWEEN ? AND ?";
$params = [$minPrice, $maxPrice];

if ($stockFilter === 'in') {
    $sql .= " AND stock > 0";
} elseif ($stockFilter === 'out') {
    $sql .= " AND stock <= 0";
}

if ($category_id) {
    $sql .= " AND category_id = ?";
    $params[] = $category_id;
}

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $produits = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Erreur base de données : " . $e->getMessage());
}
?>



<?php include 'includes/header.php'; ?>

<!-- Filtrage produits -->
<section class="tp-shop-area pb-120">
   <div class="container">
      <div class="row">
         <div class="col-xl-3 col-lg-4">
            <div class="tp-shop-sidebar mr-10">
               <!-- FILTRE PRIX -->
               <div class="tp-shop-widget mb-35">
                  <h3 class="tp-shop-widget-title">Filtre de Prix</h3>
                  <form method="get">
                     <input type="hidden" name="category" value="<?= $category_id ?? '' ?>">
                     <input type="number" name="min_price" placeholder="Min" value="<?= $minPrice ?>">
                     <input type="number" name="max_price" placeholder="Max" value="<?= $maxPrice ?>">
                     <button type="submit" class="btn btn-sm btn-dark mt-2">Filtrer</button>
                  </form>
               </div>

               <!-- FILTRE STOCK -->
               <div class="tp-shop-widget mb-50">
                  <h3 class="tp-shop-widget-title">Statut du Produit</h3>
                  <form method="get">
                     <input type="hidden" name="category" value="<?= $category_id ?? '' ?>">
                     <label><input type="radio" name="stock" value="in" <?= ($stockFilter === 'in') ? 'checked' : '' ?>> En stock</label><br>
                     <label><input type="radio" name="stock" value="out" <?= ($stockFilter === 'out') ? 'checked' : '' ?>> En rupture</label><br>
                     <button type="submit" class="btn btn-sm btn-dark mt-2">Filtrer</button>
                  </form>
               </div>

               <!-- CATEGORIES -->
               <div class="tp-shop-widget mb-50">
                  <h3 class="tp-shop-widget-title">Catégories</h3>
                  <ul>
                     <li><a href="shop.php">Tous les produits</a></li>
                     <?php foreach ($categories as $cat): ?>
                        <li>
                           <a href="shop.php?category=<?= $cat['id'] ?>">
                              <?= htmlspecialchars($cat['name']) ?> <span>(<?= $cat['total'] ?>)</span>
                           </a>
                        </li>
                     <?php endforeach; ?>
                  </ul>
               </div>
            </div>
         </div>

         <!-- PRODUITS -->
         <div class="col-xl-9 col-lg-8">
            <?php include 'products-grid.php'; ?>
         </div>
      </div>
   </div>
</section>

<?php include 'includes/footer.php'; ?>
