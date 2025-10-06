<?php
session_start();

// Redirection si l'utilisateur n'est pas connecté
if (!isset($_SESSION['pseudo'])) {
    header('Location: login.html');
    exit;
}

// Déconnexion
if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.html');
    exit;
}
?>
<!doctype html>
<html class="no-js" lang="zxx">

<!-- Mirrored from html.weblearnbd.net/shofy-prv/shofy/index-5.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 15 Oct 2023 08:17:47 GMT -->

<head>
   <meta charset="utf-8">
   <meta http-equiv="x-ua-compatible" content="ie=edge">
   <title>UrDesire - Boutique pour adultes</title>
   <meta name="description" content="">
   <meta name="viewport" content="width=device-width, initial-scale=1">

   <!-- Place favicon.ico in the root directory -->
   <link rel="shortcut icon" type="image/x-icon" href="assets/img/logo/favicon-32x32.png">

   <!-- CSS here -->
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
   <!--[if lte IE 9]>
      <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="https://browsehappy.com/">upgrade your browser</a> to improve your experience and security.</p>
      <![endif]-->


   <!-- pre loader area start -->
   <div id="loading">
      <div id="loading-center">
         <div id="loading-center-absolute">
            <!-- loading content here -->
            <div class="tp-preloader-circle"
               style="position: relative; width: 190px; height: 190px; background-color: black; border-radius: 50%;">

               <!-- Cercle SVG décoratif par-dessus -->
               <svg width="190" height="190" viewBox="0 0 380 380" fill="none" xmlns="http://www.w3.org/2000/svg"
                  style="position: absolute; top: 0; left: 0; z-index: 2;">
                  <circle stroke="#D9D9D9" cx="190" cy="190" r="180" stroke-width="6" stroke-linecap="round" />
                  <circle stroke="red" cx="190" cy="190" r="180" stroke-width="6" stroke-linecap="round" />
               </svg>

               <!-- Image centrée -->
               <img src="assets/img/logo/preloader/preloader-icon-centered.svg" alt="logo" style="
                  position: absolute;
                  top: 50%;
                  left: 50%;
                  transform: translate(-50%, -50%);
                  width: 120px;
                  height: 120px;
                  z-index: 1;">
            </div>

            <h3 class="tp-preloader-title">UrDesire</h3>
            <p class="tp-preloader-subtitle">Loading</p>
         </div>
      </div>
   </div>
   </div>
   <!-- pre loader area end -->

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

   <!-- offcanvas area start -->
   <?php include 'includes/offcanvas1.php'; ?>
   <!-- offcanvas area end -->

   <!-- mobile menu area start -->
   <div id="tp-bottom-menu-sticky" class="tp-mobile-menu d-lg-none">
      <div class="container">
         <div class="row row-cols-5">
            <div class="col">
               <div class="tp-mobile-item text-center">
                  <a href="shop.php" class="tp-mobile-item-btn">
                     <i class="flaticon-store"></i>
                     <span>Store</span>
                  </a>
               </div>
            </div>
            <div class="col">
               <div class="tp-mobile-item text-center">
                  <button class="tp-mobile-item-btn tp-search-open-btn">
                     <i class="flaticon-search-1"></i>
                     <span>Chercher</span>
                  </button>
               </div>
            </div>
            <div class="col">
               <div class="tp-mobile-item text-center">
                  <a href="wishlist.php" class="tp-mobile-item-btn">
                     <i class="flaticon-love"></i>
                     <span>Wishlist</span>
                  </a>
               </div>
            </div>
            <div class="col">
               <div class="tp-mobile-item text-center">
                  <a href="profile-copy2.php" class="tp-mobile-item-btn">
                     <i class="flaticon-user"></i>
                     <span>Compte</span>
                  </a>
               </div>
            </div>
            <div class="col">
               <div class="tp-mobile-item text-center">
                  <button class="tp-mobile-item-btn tp-offcanvas-open-btn">
                     <i class="flaticon-menu-1"></i>
                     <span>Menu</span>
                  </button>
               </div>
            </div>
         </div>
      </div>
   </div>
   <!-- mobile menu area end -->

   <!-- search area start -->
   <section class="tp-search-area tp-search-style-green">
      <div class="container">
         <div class="row">
            <div class="col-xl-12">
               <div class="tp-search-form">
                  <div class="tp-search-close text-center mb-20">
                     <button class="tp-search-close-btn tp-search-close-btn"></button>
                  </div>
                  <form action="search.php" method="get">
                    <div class="tp-search-input mb-10">
                        <input type="text" name="q" placeholder="Recherche un produit...">
                        <button type="submit"><i class="flaticon-search-1"></i></button>
                    </div>
                  </form>
               </div>
            </div>
         </div>
      </div>
   </section>
   <!-- search area end -->

   <!-- cart mini area start -->
         <?php include 'includes/cartmini.php'; ?>

   <!-- cart mini area end -->

   <!-- header area start -->
    
       <!-- header area start -->
<?php include 'includes/header.php'; ?>

   <!-- header area end -->


   <!-- header area end -->


   <main>

      <!-- slider area start -->
      <section class="tp-slider-area p-relative z-index-1 fix">
         <div class="tp-slider-active-5s swiper-containers">
            <div class="swiper-wrappers">
               <div class="tp-slider-item-5 scene tp-slider-height-5 swiper-slide d-flex align-items-center"
                  data-bg-color="#F3F3F3">
                  <div class="tp-slider-shape-5 ">
                     <div class="tp-slider-shape-5-1">
                        <img class="layer" data-depth=".2" src="assets/img/slider/5/shape/shape-1.png" alt="">
                     </div>
                     <div class="tp-slider-shape-5-2">
                        <img class="layer" data-depth=".2" src="assets/img/slider/5/shape/shape-2.png" alt="">
                     </div>
                     <div class="tp-slider-shape-5-3">
                        <img class="layer" data-depth=".2" src="assets/img/slider/5/shape/shape-3.png" alt="">
                     </div>
                     <div class="tp-slider-shape-5-4">
                        <img class="layer" data-depth=".2" src="assets/img/slider/5/shape/shape-4.png" alt="">
                     </div>
                  </div>
                  <div class="container">
                     <div class="row align-items-center">
                        <div class="col-xxl-7 col-xl-7 col-lg-6">
                           <div class="tp-slider-content-5 p-relative z-index-1">
                              <div class="tp-slider-subtitle-img">
                                 <img src="assets/img/slider/5/subtitle.png" alt="">
                              </div>
                              <h3 class="tp-slider-title-5">Boutique <br>Intime</h3>

                              <div class="tp-slider-btn-5" >
                                 <a href="shop-category.php" class="tp-btn-green" style="background-color: #E44C76;" onmouseover="this.style.backgroundColor='#C50E40'" onmouseout="this.style.backgroundColor='#E44C76'">Commence ici</a>
                              </div>
                           </div>
                        </div>
                        <div class="col-xxl-5 col-xl-5 col-lg-6">
                           <div class="tp-slider-thumb-wrapper-5 p-relative">
                              <div class="tp-slider-thumb-shape-5 one d-none d-sm-block">
                                 <img data-depth="0.1" class="layer offer" src="assets/img/slider/5/shape/offer.png"
                                    alt="">
                              </div>
                              <div class="tp-slider-thumb-5 main-img">
                                 <img data-depth="0.2" class="layer" src="assets/img/slider/5/slider-2-final.png"
                                    alt="">
                                 <span class="tp-slider-thumb-5-gradient"></span>
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- slider area end -->

      <!-- category area start -->
      <?php include 'index-category.php'; ?>
      <!-- category area end -->

      <!-- product area start -->

      
<!-- Section Produits UrDesire (avec boutons complets) -->
<section class="tp-product-area pb-70">
  <div class="container">
    <div class="row align-items-end">
      <div class="col-xl-6 col-lg-5">
        <div class="tp-section-title-wrapper-5 mb-45 text-center text-lg-start">
          <span class="tp-section-title-pre-5">
            Boutique
            <svg width="82" height="22" viewBox="0 0 82 22" fill="none" xmlns="http://www.w3.org/2000/svg">
              <path d="M81 14.5798C0.890564 -8.05914 -5.81154 0.0503902 5.00322 21" stroke="currentColor" stroke-opacity="0.3" stroke-width="2" stroke-miterlimit="3.8637" stroke-linecap="round"/>
            </svg>
          </span>
          <h3 class="tp-section-title-5">Produits Phares</h3>
        </div>
      </div>
    </div>
    <div class="row">

      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">
          
          <!-- Badge nouveau -->
          
          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=1">
              <img src="assets/img/product/kit.png" alt="Kit détente intime">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">
                
                <!-- Panier -->
                <button type="button" 
                        class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                        onclick="addToCart(this)" 
                        title="Ajouter au panier"
                        data-id="1">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" 
                        class="tp-product-action-btn-2 tp-product-add-wishlist-btn" 
                        onclick="addToWishlist(this)" 
                        title="Ajouter à la wishlist" 
                        data-id="1">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <a href="product-details.php">Kit détente intime</a>
            </h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">12 500 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">
          
         
          
          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=2">
              <img src="assets/img/product/6.png" alt="Livre : L’art du plaisir">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">
                
                <!-- Panier -->
                <button type="button" 
                    class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                    title="Ajouter au panier" 
                    onclick="addToCart(this)"
                    data-id="2">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" 
                        class="tp-product-action-btn-2 tp-product-add-wishlist-btn" 
                        title="Ajouter à la wishlist" 
                        onclick="addToWishlist(this)" 
                        data-id="2">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <a href="product-details.php">Livre : L’art du plaisir</a>
            </h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">7 000 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">
          
          <!-- Badge nouveau -->
          <div class="tp-product-badge">
            <span class="product-new">Nouveau</span>
          </div>
          
          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=3">
              <img src="assets/img/product/vibro.jpg" alt="Stimulateur discret">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">
                
                <!-- Panier -->
                <button type="button" 
                class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                title="Ajouter au panier" 
                onclick="addToCart(this)"
                data-id="3">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" 
                        class="tp-product-action-btn-2 tp-product-add-wishlist-btn" 
                        title="Ajouter à la wishlist" 
                        onclick="addToWishlist(this)" 
                        data-id="3">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <h3 class="tp-product-title-5"><a href="product-details.php?id=3">Stimulateur discret</a></h3>
            </h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">18 000 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">

          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=4">
              <img src="assets/img/product/Huile chaude.png" alt="Huile chaude parfumée">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">

                <!-- Panier -->
                <button type="button" 
                class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                title="Ajouter au panier" 
                onclick="addToCart(this)"
                data-id="4">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" 
                        class="tp-product-action-btn-2 tp-product-add-wishlist-btn" 
                        title="Ajouter à la wishlist" 
                        onclick="addToWishlist(this)" 
                        data-id="4">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <h3 class="tp-product-title-5"><a href="product-details.php?id=4">Huile chaude parfumée</a></h3>
            </h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">5 500 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">
          
          
          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=5">
              <img src="assets/img/product/menottes-de-bandes-de-lits-a-main-cuffs-ankle-cuff.webp" alt="Bracelets pour jeux">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">
                
                <!-- Panier -->
                <button type="button" 
                class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                title="Ajouter au panier" 
                onclick="addToCart(this)"
                data-id="5">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" class="tp-product-action-btn-2 tp-product-add-wishlist-btn" title="Ajouter à la wishlist" onclick="addToWishlist(this)" data-id="5">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <h3 class="tp-product-title-5"><a href="product-details.php?id=5">Bracelets pour jeux</a></h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">6 000 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">
          
          <!-- Badge nouveau -->
          <div class="tp-product-badge">
            <span class="product-new">Nouveau</span>
          </div>
          
          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=6">
              <img src="assets/img/product/bougie.png" alt="Bougie massage vanille">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">
                
                <!-- Panier -->
                <button type="button" 
                class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                title="Ajouter au panier" 
                onclick="addToCart(this)"
                data-id="6">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" class="tp-product-action-btn-2 tp-product-add-wishlist-btn" title="Ajouter à la wishlist" onclick="addToWishlist(this)" data-id="6">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <a href="product-details.php?id=6">Bougie massage vanille</a>
            </h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">9 500 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">
          
          <!-- Badge nouveau -->
          <div class="tp-product-badge">
            <span class="product-new">Nouveau</span>
          </div>
          
          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=7">
              <img src="assets/img/product/Vibrator-Woman-Clitoris-Stimulator-Sex-Toys-Sucker-G-Spot-Vibrator-Nipple-Clitoris-Sucker-Clitoral-Sucking-Vibrator-Vagina-Sucker-Air-Pulse-Stimulator.avif" alt="Mini masseur connecté">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">
                
                <!-- Panier -->
                <button type="button" 
                class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                title="Ajouter au panier" 
                onclick="addToCart(this)"
                data-id="7">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" class="tp-product-action-btn-2 tp-product-add-wishlist-btn" title="Ajouter à la wishlist" onclick="addToWishlist(this)" data-id="7">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <a href="product-details.php?id=7">Mini masseur connecté</a>
            </h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">27 000 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">
          
          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=8">
              <img src="assets/img/product/lingerie1.webp" alt="Lingerie en dentelle noire">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">
                
                <!-- Panier -->
                <button type="button" 
                class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                title="Ajouter au panier" 
                onclick="addToCart(this)"
                data-id="8">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" class="tp-product-action-btn-2 tp-product-add-wishlist-btn" title="Ajouter à la wishlist" onclick="addToWishlist(this)" data-id="8">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <a href="product-details.php?id=8">Lingerie en dentelle noire</a>
            </h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">14 000 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">
          
          
          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=9">
              <img src="assets/img/product/trousse-toilette.png" alt="Trousse de voyage intime">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">
                
                <!-- Panier -->
                <button type="button" 
                class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                title="Ajouter au panier" 
                onclick="addToCart(this)"
                data-id="9">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" 
                        class="tp-product-action-btn-2 tp-product-add-wishlist-btn" 
                        title="Ajouter à la wishlist" 
                        onclick="addToWishlist(this)" 
                        data-id="9">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <a href="product-details.php?id=9">Trousse de voyage intime</a>
            </h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">11 000 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
      <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6">
        <div class="tp-product-item-5 p-relative white-bg mb-30">
          
          <!-- Badge nouveau -->
          <div class="tp-product-badge">
            <span class="product-new">Nouveau</span>
          </div>
          
          <div class="tp-product-thumb-5 w-img fix mb-15">
            <a href="product-details.php?id=10">
              <img src="assets/img/product/lingerie3.avif" alt="Ensemble rouge passion">
            </a>
            <div class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
              <div class="tp-product-action-item-2 d-flex flex-column">
                
                <!-- Panier -->
                <button type="button" 
                class="tp-product-action-btn-2 tp-product-add-cart-btn" 
                title="Ajouter au panier" 
                onclick="addToCart(this)"
                data-id="10">
                  <i class="fa fa-shopping-cart"></i>
                </button>
                
                <!-- Wishlist -->
                <button type="button" class="tp-product-action-btn-2 tp-product-add-wishlist-btn" title="Ajouter à la wishlist" onclick="addToWishlist(this)" data-id="10">
                  <i class="fa fa-heart"></i>
                </button>
                
                <!-- Vue rapide -->
                <!-- <button type="button" class="tp-product-action-btn-2 tp-product-quick-view-btn" title="Vue rapide" data-bs-toggle="modal" data-bs-target="#productQuickViewModal">
                  <i class="fa fa-eye"></i>
                </button> -->
              </div>
            </div>
          </div>
          
          <div class="tp-product-content-5">
            <h3 class="tp-product-title-5">
              <a href="product-details.php?id=10">Ensemble rouge passion</a>
            </h3>
            <div class="tp-product-price-wrapper-5">
              <span class="tp-product-price-5 new-price">16 500 FCFA</span>
            </div>
          </div>
        </div>
      </div>
    
    </div>
  </div>
</section>


      <!-- product area end -->

      <!-- deal area end -->

   

      <!-- testimonial area start -->
      <section class="tp-testimonial-area">
         <div class="container">
            <div class="row justify-content-center">
               <div class="col-xl-12">
                  <div class="tp-testimonial-slider-wrapper-5">
                     <div class="row">
                        <div class="col-xl-7 offset-xl-3">
                           <div class="tp-section-title-wrapper-5 mb-45">
                              <span class="tp-section-title-pre-5">
                                 Avis
                                 <svg width="82" height="22" viewBox="0 0 82 22" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M81 14.5798C0.890564 -8.05914 -5.81154 0.0503902 5.00322 21"
                                       stroke="currentColor" stroke-opacity="0.3" stroke-width="2"
                                       stroke-miterlimit="3.8637" stroke-linecap="round" />
                                 </svg>
                              </span>
                              <h3 class="tp-section-title-5">Nos clients satisfaits</h3>
                           </div>
                        </div>
                     </div>
                     <div class="tp-testimonial-slider-5 p-relative">
                        <div class="tp-testimonial-slider-active-5 swiper-container pb-15">
                           <div class="swiper-wrapper">
                              <div class="tp-testimonial-item-5 d-md-flex swiper-slide white-bg">
                                 <div class="tp-testimonial-avater-wrapper-5 p-relative">
                                    <div class="tp-avater-rounded mr-60">
                                       <div class="tp-testimonial-avater-5 " style="height: fit-content;">
                                          <img src="assets/img/users/avatar3.jpg" alt="">
                                       </div>
                                    </div>
                                    <span class="quote-icon">
                                       <img src="assets/img/testimonial/testimonial-quote-2.png" alt="">
                                    </span>
                                 </div>

                                 <div class="tp-testimonial-content-5">
                                    <div class="tp-testimonial-rating tp-testimonial-rating-5">
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                    </div>

                                    <p>J'adore cette boutique ; les produits sont de qualité et la discrètion est au rendez-vous.</p>

                                    <div class="tp-testimonial-user-5-info">
                                       <h3 class="tp-testimonial-user-5-title">@super_woman</h3>
                                       <span class="tp-testimonial-user-5-designation">Angré, Abidjan</span>
                                    </div>
                                 </div>
                              </div>
                              <div class="tp-testimonial-item-5 d-md-flex swiper-slide white-bg">
                                 <div class="tp-testimonial-avater-wrapper-5 p-relative">
                                    <div class="tp-avater-rounded mr-60">
                                       <div class="tp-testimonial-avater-5 ">
                                          <img src="assets/img/users/avatar2.webp" alt="">
                                       </div>
                                    </div>
                                    <span class="quote-icon">
                                       <img src="assets/img/testimonial/testimonial-quote-2.png" alt="">
                                    </span>
                                 </div>

                                 <div class="tp-testimonial-content-5">
                                    <div class="tp-testimonial-rating tp-testimonial-rating-5">
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                    </div>

                                    <p>Généralement, j'ai une expérience client incroyable avec cette entreprise, y compris pour un achat, un retour ou une simple conversation avec le service client.</p>

                                    <div class="tp-testimonial-user-5-info">
                                       <h3 class="tp-testimonial-user-5-title">yoro_chinois</h3>
                                       <span class="tp-testimonial-user-5-designation">Yopougon, Abidjan</span>
                                    </div>
                                 </div>
                              </div>
                              <div class="tp-testimonial-item-5 d-md-flex swiper-slide white-bg">
                                 <div class="tp-testimonial-avater-wrapper-5 p-relative">
                                    <div class="tp-avater-rounded mr-60">
                                       <div class="tp-testimonial-avater-5 ">
                                          <img src="assets/img/users/avatar1.png" alt="">
                                       </div>
                                    </div>
                                    <span class="quote-icon">
                                       <img src="assets/img/testimonial/testimonial-quote-2.png" alt="">
                                    </span>
                                 </div>

                                 <div class="tp-testimonial-content-5">
                                    <div class="tp-testimonial-rating tp-testimonial-rating-5">
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                       <span><i class="fa-solid fa-star"></i></span>
                                    </div>

                                    <p>Enfin une boutique qui respecte la confidentialité. Merci à vous !</p>

                                    <div class="tp-testimonial-user-5-info">
                                       <h3 class="tp-testimonial-user-5-title">@zahia_marcory</h3>
                                       <span class="tp-testimonial-user-5-designation">Zone 4, Abidjan</span>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="tp-testimonial-arrow-5">
                           <button type="button" class="tp-testimonial-slider-5-button-prev">
                              <svg width="33" height="16" viewBox="0 0 33 16" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                 <path d="M2.10059 7.97559L32.1006 7.97559" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M8.15039 0.999999L1.12076 7.99942L8.15039 15" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </button>
                           <button type="button" class="tp-testimonial-slider-5-button-next">
                              <svg width="33" height="16" viewBox="0 0 33 16" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                 <path d="M31.1006 7.97559L1.10059 7.97559" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M25.0508 0.999999L32.0804 7.99942L25.0508 15" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                              </svg>
                           </button>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- testimonial area end -->

      <!-- best seller area start -->
      <section class="tp-best-seller-area pt-110 pb-60">
         <div class="container">
            <div class="row">
               <div class="col-xl-3 col-lg-4 col-md-5 col-sm-7">
                  <div class="tp-best-banner-5 p-relative mr-20">
                     <div class="tp-best-banner-slider-active-5 swiper-container">
                        <div class="swiper-wrapper">
                           <div class="tp-best-banner-item-5 p-relative fix swiper-slide">
                              <a href="shop.php">
                                 <div class="tp-best-banner-thumb-5 include-bg grey-bg"
                                    data-background="assets/img/slider/5/slider-2-cropped.png"></div>
                              </a>
                           </div>
                           <div class="tp-best-banner-item-5 p-relative fix swiper-slide">
                              <a href="shop.php">
                                 <div class="tp-best-banner-thumb-5 include-bg grey-bg"
                                    data-background="assets/img/product/menottes-de-bandes-de-lits-a-main-cuffs-ankle-cuff.webp"></div>
                              </a>
                           </div>
                           <div class="tp-best-banner-item-5 p-relative fix swiper-slide">
                              <a href="shop.php">
                                 <div class="tp-best-banner-thumb-5 include-bg grey-bg"
                                    data-background="assets/img/product/6.png"></div>
                              </a>
                           </div>
                        </div>
                     </div>
                     <div class="tp-best-banner-slider-dot-5 tp-swiper-dot"></div>
                  </div>
               </div>
               <div class="col-xl-9 col-lg-8 col-md-7">
                  <div class="tp-best-slider-wrapper-5">
                     <div class="tp-section-title-wrapper-5 mb-35">
                        <span class="tp-section-title-pre-5 has-mb-0">
                           Découvre plus
                           <svg width="82" height="22" viewBox="0 0 82 22" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path d="M81 14.5798C0.890564 -8.05914 -5.81154 0.0503902 5.00322 21"
                                 stroke="currentColor" stroke-opacity="0.3" stroke-width="2" stroke-miterlimit="3.8637"
                                 stroke-linecap="round" />
                           </svg>
                        </span>
                        <h3 class="tp-section-title-5">Meilleures ventes de la semaine</h3>
                     </div>
                     <div class="tp-best-slider-5 p-relative">
                        <div class="tp-best-slider-active-5 swiper-container">
                           <div class="swiper-wrapper">
                              <div class="tp-best-item-5 swiper-slide">
                                 <div class="tp-product-item-5 p-relative white-bg mb-40">
                                    <div class="tp-product-thumb-5 w-img fix mb-15">
                                       <a href="product-details.php?id=2">
                                          <img src="assets/img/product/6.png" alt="">
                                       </a>

                                       <!-- product action -->
                                       <div
                                          class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
                                          <div class="tp-product-action-item-2 d-flex flex-column">
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-add-cart-btn">
                                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M3.34706 4.53799L3.85961 10.6239C3.89701 11.0923 4.28036 11.4436 4.74871 11.4436H4.75212H14.0265H14.0282C14.4711 11.4436 14.8493 11.1144 14.9122 10.6774L15.7197 5.11162C15.7384 4.97924 15.7053 4.84687 15.6245 4.73995C15.5446 4.63218 15.4273 4.5626 15.2947 4.54393C15.1171 4.55072 7.74498 4.54054 3.34706 4.53799ZM4.74722 12.7162C3.62777 12.7162 2.68001 11.8438 2.58906 10.728L1.81046 1.4837L0.529505 1.26308C0.181854 1.20198 -0.0501969 0.873587 0.00930333 0.526523C0.0705036 0.17946 0.406255 -0.0462578 0.746256 0.00805037L2.51426 0.313534C2.79901 0.363599 3.01576 0.5995 3.04042 0.888012L3.24017 3.26484C15.3748 3.26993 15.4139 3.27587 15.4726 3.28266C15.946 3.3514 16.3625 3.59833 16.6464 3.97849C16.9303 4.35779 17.0493 4.82535 16.9813 5.29376L16.1747 10.8586C16.0225 11.9177 15.1011 12.7162 14.0301 12.7162H14.0259H4.75402H4.74722Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M12.6629 7.67446H10.3067C9.95394 7.67446 9.66919 7.38934 9.66919 7.03804C9.66919 6.68673 9.95394 6.40161 10.3067 6.40161H12.6629C13.0148 6.40161 13.3004 6.68673 13.3004 7.03804C13.3004 7.38934 13.0148 7.67446 12.6629 7.67446Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M4.38171 15.0212C4.63756 15.0212 4.84411 15.2278 4.84411 15.4836C4.84411 15.7395 4.63756 15.9469 4.38171 15.9469C4.12501 15.9469 3.91846 15.7395 3.91846 15.4836C3.91846 15.2278 4.12501 15.0212 4.38171 15.0212Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M4.38082 15.3091C4.28477 15.3091 4.20657 15.3873 4.20657 15.4833C4.20657 15.6763 4.55592 15.6763 4.55592 15.4833C4.55592 15.3873 4.47687 15.3091 4.38082 15.3091ZM4.38067 16.5815C3.77376 16.5815 3.28076 16.0884 3.28076 15.4826C3.28076 14.8767 3.77376 14.3845 4.38067 14.3845C4.98757 14.3845 5.48142 14.8767 5.48142 15.4826C5.48142 16.0884 4.98757 16.5815 4.38067 16.5815Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M13.9701 15.0212C14.2259 15.0212 14.4333 15.2278 14.4333 15.4836C14.4333 15.7395 14.2259 15.9469 13.9701 15.9469C13.7134 15.9469 13.5068 15.7395 13.5068 15.4836C13.5068 15.2278 13.7134 15.0212 13.9701 15.0212Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M13.9692 15.3092C13.874 15.3092 13.7958 15.3874 13.7958 15.4835C13.7966 15.6781 14.1451 15.6764 14.1443 15.4835C14.1443 15.3874 14.0652 15.3092 13.9692 15.3092ZM13.969 16.5815C13.3621 16.5815 12.8691 16.0884 12.8691 15.4826C12.8691 14.8767 13.3621 14.3845 13.969 14.3845C14.5768 14.3845 15.0706 14.8767 15.0706 15.4826C15.0706 16.0884 14.5768 16.5815 13.969 16.5815Z"
                                                      fill="currentColor" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Ajouter à Carte</span>
                                             </button>
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-quick-view-btn"
                                                data-bs-toggle="modal" data-bs-target="#producQuickViewModal">
                                                <svg width="18" height="15" viewBox="0 0 18 15" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M8.99948 5.06828C7.80247 5.06828 6.82956 6.04044 6.82956 7.23542C6.82956 8.42951 7.80247 9.40077 8.99948 9.40077C10.1965 9.40077 11.1703 8.42951 11.1703 7.23542C11.1703 6.04044 10.1965 5.06828 8.99948 5.06828ZM8.99942 10.7482C7.0581 10.7482 5.47949 9.17221 5.47949 7.23508C5.47949 5.29705 7.0581 3.72021 8.99942 3.72021C10.9407 3.72021 12.5202 5.29705 12.5202 7.23508C12.5202 9.17221 10.9407 10.7482 8.99942 10.7482Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M1.41273 7.2346C3.08674 10.9265 5.90646 13.1215 8.99978 13.1224C12.0931 13.1215 14.9128 10.9265 16.5868 7.2346C14.9128 3.54363 12.0931 1.34863 8.99978 1.34773C5.90736 1.34863 3.08674 3.54363 1.41273 7.2346ZM9.00164 14.4703H8.99804H8.99714C5.27471 14.4676 1.93209 11.8629 0.0546754 7.50073C-0.0182251 7.33091 -0.0182251 7.13864 0.0546754 6.96883C1.93209 2.60759 5.27561 0.00288103 8.99714 0.000185582C8.99894 -0.000712902 8.99894 -0.000712902 8.99984 0.000185582C9.00164 -0.000712902 9.00164 -0.000712902 9.00254 0.000185582C12.725 0.00288103 16.0676 2.60759 17.945 6.96883C18.0188 7.13864 18.0188 7.33091 17.945 7.50073C16.0685 11.8629 12.725 14.4676 9.00254 14.4703H9.00164Z"
                                                      fill="currentColor" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Vue Rapide</span>
                                             </button>
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-add-to-wishlist-btn">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M1.60355 7.98635C2.83622 11.8048 7.7062 14.8923 9.0004 15.6565C10.299 14.8844 15.2042 11.7628 16.3973 7.98985C17.1806 5.55102 16.4535 2.46177 13.5644 1.53473C12.1647 1.08741 10.532 1.35966 9.40484 2.22804C9.16921 2.40837 8.84214 2.41187 8.60476 2.23329C7.41078 1.33952 5.85105 1.07778 4.42936 1.53473C1.54465 2.4609 0.820172 5.55014 1.60355 7.98635ZM9.00138 17.0711C8.89236 17.0711 8.78421 17.0448 8.68574 16.9914C8.41055 16.8417 1.92808 13.2841 0.348132 8.3872C0.347252 8.3872 0.347252 8.38633 0.347252 8.38633C-0.644504 5.30321 0.459792 1.42874 4.02502 0.284605C5.69904 -0.254635 7.52342 -0.0174044 8.99874 0.909632C10.4283 0.00973263 12.3275 -0.238878 13.9681 0.284605C17.5368 1.43049 18.6446 5.30408 17.6538 8.38633C16.1248 13.2272 9.59485 16.8382 9.3179 16.9896C9.21943 17.0439 9.1104 17.0711 9.00138 17.0711Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M14.203 6.67473C13.8627 6.67473 13.5743 6.41474 13.5462 6.07159C13.4882 5.35202 13.0046 4.7445 12.3162 4.52302C11.9689 4.41097 11.779 4.04068 11.8906 3.69666C12.0041 3.35175 12.3724 3.16442 12.7206 3.27297C13.919 3.65901 14.7586 4.71561 14.8615 5.96479C14.8905 6.32632 14.6206 6.64322 14.2575 6.6721C14.239 6.67385 14.2214 6.67473 14.203 6.67473Z"
                                                      fill="currentColor" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Ajouter à
                                                   Wishlist</span>
                                             </button>
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-add-to-compare-btn">
                                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path d="M11.4144 6.16828L14 3.58412L11.4144 1" stroke="currentColor"
                                                      stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                   <path d="M1.48883 3.58374L14 3.58374" stroke="currentColor"
                                                      stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                   <path d="M4.07446 8.32153L1.48884 10.9057L4.07446 13.4898"
                                                      stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                   <path d="M14 10.9058H1.48883" stroke="currentColor"
                                                      stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Ajouter à
                                                   Compare</span>
                                             </button>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="tp-product-content-5">
                                       <div class="tp-product-tag-5">
                                          <span><a href="#">Accessoires, </a></span>
                                          <span><a href="#">Bien-Être</a></span>
                                       </div>
                                       <h3 class="tp-product-title-5">
                                          <a href="product-details.php?id=2">Livre : L’art du plaisir</a>
                                       </h3>
                                       <div class="tp-product-rating-5">
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star-half-stroke"></i></span>
                                       </div>
                                       <div class="tp-product-price-wrapper-5">
                                          <span class="tp-product-price-5 new-price">7 000 FCFA</span>
                                          <span class="tp-product-price-5 old-price">10 000 FCFA</span>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="tp-best-item-5 swiper-slide">
                                 <div class="tp-product-item-5 p-relative white-bg mb-40">
                                    <div class="tp-product-thumb-5 w-img fix mb-15">
                                       <a href="product-details.php?id=5">
                                          <img src="assets/img/product/menottes-de-bandes-de-lits-a-main-cuffs-ankle-cuff.webp" alt="">
                                       </a>

                                       <!-- product action -->
                                       <div
                                          class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
                                          <div class="tp-product-action-item-2 d-flex flex-column">
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-add-cart-btn">
                                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M3.34706 4.53799L3.85961 10.6239C3.89701 11.0923 4.28036 11.4436 4.74871 11.4436H4.75212H14.0265H14.0282C14.4711 11.4436 14.8493 11.1144 14.9122 10.6774L15.7197 5.11162C15.7384 4.97924 15.7053 4.84687 15.6245 4.73995C15.5446 4.63218 15.4273 4.5626 15.2947 4.54393C15.1171 4.55072 7.74498 4.54054 3.34706 4.53799ZM4.74722 12.7162C3.62777 12.7162 2.68001 11.8438 2.58906 10.728L1.81046 1.4837L0.529505 1.26308C0.181854 1.20198 -0.0501969 0.873587 0.00930333 0.526523C0.0705036 0.17946 0.406255 -0.0462578 0.746256 0.00805037L2.51426 0.313534C2.79901 0.363599 3.01576 0.5995 3.04042 0.888012L3.24017 3.26484C15.3748 3.26993 15.4139 3.27587 15.4726 3.28266C15.946 3.3514 16.3625 3.59833 16.6464 3.97849C16.9303 4.35779 17.0493 4.82535 16.9813 5.29376L16.1747 10.8586C16.0225 11.9177 15.1011 12.7162 14.0301 12.7162H14.0259H4.75402H4.74722Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M12.6629 7.67446H10.3067C9.95394 7.67446 9.66919 7.38934 9.66919 7.03804C9.66919 6.68673 9.95394 6.40161 10.3067 6.40161H12.6629C13.0148 6.40161 13.3004 6.68673 13.3004 7.03804C13.3004 7.38934 13.0148 7.67446 12.6629 7.67446Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M4.38171 15.0212C4.63756 15.0212 4.84411 15.2278 4.84411 15.4836C4.84411 15.7395 4.63756 15.9469 4.38171 15.9469C4.12501 15.9469 3.91846 15.7395 3.91846 15.4836C3.91846 15.2278 4.12501 15.0212 4.38171 15.0212Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M4.38082 15.3091C4.28477 15.3091 4.20657 15.3873 4.20657 15.4833C4.20657 15.6763 4.55592 15.6763 4.55592 15.4833C4.55592 15.3873 4.47687 15.3091 4.38082 15.3091ZM4.38067 16.5815C3.77376 16.5815 3.28076 16.0884 3.28076 15.4826C3.28076 14.8767 3.77376 14.3845 4.38067 14.3845C4.98757 14.3845 5.48142 14.8767 5.48142 15.4826C5.48142 16.0884 4.98757 16.5815 4.38067 16.5815Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M13.9701 15.0212C14.2259 15.0212 14.4333 15.2278 14.4333 15.4836C14.4333 15.7395 14.2259 15.9469 13.9701 15.9469C13.7134 15.9469 13.5068 15.7395 13.5068 15.4836C13.5068 15.2278 13.7134 15.0212 13.9701 15.0212Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M13.9692 15.3092C13.874 15.3092 13.7958 15.3874 13.7958 15.4835C13.7966 15.6781 14.1451 15.6764 14.1443 15.4835C14.1443 15.3874 14.0652 15.3092 13.9692 15.3092ZM13.969 16.5815C13.3621 16.5815 12.8691 16.0884 12.8691 15.4826C12.8691 14.8767 13.3621 14.3845 13.969 14.3845C14.5768 14.3845 15.0706 14.8767 15.0706 15.4826C15.0706 16.0884 14.5768 16.5815 13.969 16.5815Z"
                                                      fill="currentColor" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Ajouter à
                                                   Cart</span>
                                             </button>
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-quick-view-btn"
                                                data-bs-toggle="modal" data-bs-target="#producQuickViewModal">
                                                <svg width="18" height="15" viewBox="0 0 18 15" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M8.99948 5.06828C7.80247 5.06828 6.82956 6.04044 6.82956 7.23542C6.82956 8.42951 7.80247 9.40077 8.99948 9.40077C10.1965 9.40077 11.1703 8.42951 11.1703 7.23542C11.1703 6.04044 10.1965 5.06828 8.99948 5.06828ZM8.99942 10.7482C7.0581 10.7482 5.47949 9.17221 5.47949 7.23508C5.47949 5.29705 7.0581 3.72021 8.99942 3.72021C10.9407 3.72021 12.5202 5.29705 12.5202 7.23508C12.5202 9.17221 10.9407 10.7482 8.99942 10.7482Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M1.41273 7.2346C3.08674 10.9265 5.90646 13.1215 8.99978 13.1224C12.0931 13.1215 14.9128 10.9265 16.5868 7.2346C14.9128 3.54363 12.0931 1.34863 8.99978 1.34773C5.90736 1.34863 3.08674 3.54363 1.41273 7.2346ZM9.00164 14.4703H8.99804H8.99714C5.27471 14.4676 1.93209 11.8629 0.0546754 7.50073C-0.0182251 7.33091 -0.0182251 7.13864 0.0546754 6.96883C1.93209 2.60759 5.27561 0.00288103 8.99714 0.000185582C8.99894 -0.000712902 8.99894 -0.000712902 8.99984 0.000185582C9.00164 -0.000712902 9.00164 -0.000712902 9.00254 0.000185582C12.725 0.00288103 16.0676 2.60759 17.945 6.96883C18.0188 7.13864 18.0188 7.33091 17.945 7.50073C16.0685 11.8629 12.725 14.4676 9.00254 14.4703H9.00164Z"
                                                      fill="currentColor" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Vue Rapide</span>
                                             </button>
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-add-to-wishlist-btn">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M1.60355 7.98635C2.83622 11.8048 7.7062 14.8923 9.0004 15.6565C10.299 14.8844 15.2042 11.7628 16.3973 7.98985C17.1806 5.55102 16.4535 2.46177 13.5644 1.53473C12.1647 1.08741 10.532 1.35966 9.40484 2.22804C9.16921 2.40837 8.84214 2.41187 8.60476 2.23329C7.41078 1.33952 5.85105 1.07778 4.42936 1.53473C1.54465 2.4609 0.820172 5.55014 1.60355 7.98635ZM9.00138 17.0711C8.89236 17.0711 8.78421 17.0448 8.68574 16.9914C8.41055 16.8417 1.92808 13.2841 0.348132 8.3872C0.347252 8.3872 0.347252 8.38633 0.347252 8.38633C-0.644504 5.30321 0.459792 1.42874 4.02502 0.284605C5.69904 -0.254635 7.52342 -0.0174044 8.99874 0.909632C10.4283 0.00973263 12.3275 -0.238878 13.9681 0.284605C17.5368 1.43049 18.6446 5.30408 17.6538 8.38633C16.1248 13.2272 9.59485 16.8382 9.3179 16.9896C9.21943 17.0439 9.1104 17.0711 9.00138 17.0711Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M14.203 6.67473C13.8627 6.67473 13.5743 6.41474 13.5462 6.07159C13.4882 5.35202 13.0046 4.7445 12.3162 4.52302C11.9689 4.41097 11.779 4.04068 11.8906 3.69666C12.0041 3.35175 12.3724 3.16442 12.7206 3.27297C13.919 3.65901 14.7586 4.71561 14.8615 5.96479C14.8905 6.32632 14.6206 6.64322 14.2575 6.6721C14.239 6.67385 14.2214 6.67473 14.203 6.67473Z"
                                                      fill="currentColor" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Ajouter à
                                                   Wishlist</span>
                                             </button>
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-add-to-compare-btn">
                                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path d="M11.4144 6.16828L14 3.58412L11.4144 1" stroke="currentColor"
                                                      stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                   <path d="M1.48883 3.58374L14 3.58374" stroke="currentColor"
                                                      stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                   <path d="M4.07446 8.32153L1.48884 10.9057L4.07446 13.4898"
                                                      stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                   <path d="M14 10.9058H1.48883" stroke="currentColor"
                                                      stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Ajouter à
                                                   Compare</span>
                                             </button>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="tp-product-content-5">
                                       <div class="tp-product-tag-5">
                                          <span><a href="#">Accessoires </a></span>
                                       </div>
                                       <h3 class="tp-product-title-5">
                                          <a href="product-details.php?id=5">Bracelets pour jeux</a>
                                       </h3>
                                       <div class="tp-product-rating-5">
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star-half-stroke"></i></span>
                                       </div>
                                       <div class="tp-product-price-wrapper-5">
                                          <span class="tp-product-price-5 new-price">6 000 FCFA</span>
                                          <span class="tp-product-price-5 old-price">9 000 FCFA</span>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                              <div class="tp-best-item-5 swiper-slide">
                                 <div class="tp-product-item-5 p-relative white-bg mb-40">
                                    <div class="tp-product-thumb-5 w-img fix mb-15">
                                       <a href="product-details.php?id=5">
                                          <img src="assets/img/product/5/product-11.jpg" alt="">
                                       </a>

                                       <!-- product action -->
                                       <div
                                          class="tp-product-action-2 tp-product-action-5 tp-product-action-greenStyle">
                                          <div class="tp-product-action-item-2 d-flex flex-column">
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-add-cart-btn">
                                                <svg width="17" height="17" viewBox="0 0 17 17" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M3.34706 4.53799L3.85961 10.6239C3.89701 11.0923 4.28036 11.4436 4.74871 11.4436H4.75212H14.0265H14.0282C14.4711 11.4436 14.8493 11.1144 14.9122 10.6774L15.7197 5.11162C15.7384 4.97924 15.7053 4.84687 15.6245 4.73995C15.5446 4.63218 15.4273 4.5626 15.2947 4.54393C15.1171 4.55072 7.74498 4.54054 3.34706 4.53799ZM4.74722 12.7162C3.62777 12.7162 2.68001 11.8438 2.58906 10.728L1.81046 1.4837L0.529505 1.26308C0.181854 1.20198 -0.0501969 0.873587 0.00930333 0.526523C0.0705036 0.17946 0.406255 -0.0462578 0.746256 0.00805037L2.51426 0.313534C2.79901 0.363599 3.01576 0.5995 3.04042 0.888012L3.24017 3.26484C15.3748 3.26993 15.4139 3.27587 15.4726 3.28266C15.946 3.3514 16.3625 3.59833 16.6464 3.97849C16.9303 4.35779 17.0493 4.82535 16.9813 5.29376L16.1747 10.8586C16.0225 11.9177 15.1011 12.7162 14.0301 12.7162H14.0259H4.75402H4.74722Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M12.6629 7.67446H10.3067C9.95394 7.67446 9.66919 7.38934 9.66919 7.03804C9.66919 6.68673 9.95394 6.40161 10.3067 6.40161H12.6629C13.0148 6.40161 13.3004 6.68673 13.3004 7.03804C13.3004 7.38934 13.0148 7.67446 12.6629 7.67446Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M4.38171 15.0212C4.63756 15.0212 4.84411 15.2278 4.84411 15.4836C4.84411 15.7395 4.63756 15.9469 4.38171 15.9469C4.12501 15.9469 3.91846 15.7395 3.91846 15.4836C3.91846 15.2278 4.12501 15.0212 4.38171 15.0212Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M4.38082 15.3091C4.28477 15.3091 4.20657 15.3873 4.20657 15.4833C4.20657 15.6763 4.55592 15.6763 4.55592 15.4833C4.55592 15.3873 4.47687 15.3091 4.38082 15.3091ZM4.38067 16.5815C3.77376 16.5815 3.28076 16.0884 3.28076 15.4826C3.28076 14.8767 3.77376 14.3845 4.38067 14.3845C4.98757 14.3845 5.48142 14.8767 5.48142 15.4826C5.48142 16.0884 4.98757 16.5815 4.38067 16.5815Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M13.9701 15.0212C14.2259 15.0212 14.4333 15.2278 14.4333 15.4836C14.4333 15.7395 14.2259 15.9469 13.9701 15.9469C13.7134 15.9469 13.5068 15.7395 13.5068 15.4836C13.5068 15.2278 13.7134 15.0212 13.9701 15.0212Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M13.9692 15.3092C13.874 15.3092 13.7958 15.3874 13.7958 15.4835C13.7966 15.6781 14.1451 15.6764 14.1443 15.4835C14.1443 15.3874 14.0652 15.3092 13.9692 15.3092ZM13.969 16.5815C13.3621 16.5815 12.8691 16.0884 12.8691 15.4826C12.8691 14.8767 13.3621 14.3845 13.969 14.3845C14.5768 14.3845 15.0706 14.8767 15.0706 15.4826C15.0706 16.0884 14.5768 16.5815 13.969 16.5815Z"
                                                      fill="currentColor" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Ajouter à
                                                   Cart</span>
                                             </button>
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-quick-view-btn"
                                                data-bs-toggle="modal" data-bs-target="#producQuickViewModal">
                                                <svg width="18" height="15" viewBox="0 0 18 15" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M8.99948 5.06828C7.80247 5.06828 6.82956 6.04044 6.82956 7.23542C6.82956 8.42951 7.80247 9.40077 8.99948 9.40077C10.1965 9.40077 11.1703 8.42951 11.1703 7.23542C11.1703 6.04044 10.1965 5.06828 8.99948 5.06828ZM8.99942 10.7482C7.0581 10.7482 5.47949 9.17221 5.47949 7.23508C5.47949 5.29705 7.0581 3.72021 8.99942 3.72021C10.9407 3.72021 12.5202 5.29705 12.5202 7.23508C12.5202 9.17221 10.9407 10.7482 8.99942 10.7482Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M1.41273 7.2346C3.08674 10.9265 5.90646 13.1215 8.99978 13.1224C12.0931 13.1215 14.9128 10.9265 16.5868 7.2346C14.9128 3.54363 12.0931 1.34863 8.99978 1.34773C5.90736 1.34863 3.08674 3.54363 1.41273 7.2346ZM9.00164 14.4703H8.99804H8.99714C5.27471 14.4676 1.93209 11.8629 0.0546754 7.50073C-0.0182251 7.33091 -0.0182251 7.13864 0.0546754 6.96883C1.93209 2.60759 5.27561 0.00288103 8.99714 0.000185582C8.99894 -0.000712902 8.99894 -0.000712902 8.99984 0.000185582C9.00164 -0.000712902 9.00164 -0.000712902 9.00254 0.000185582C12.725 0.00288103 16.0676 2.60759 17.945 6.96883C18.0188 7.13864 18.0188 7.33091 17.945 7.50073C16.0685 11.8629 12.725 14.4676 9.00254 14.4703H9.00164Z"
                                                      fill="currentColor" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Vue Rapide</span>
                                             </button>
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-add-to-wishlist-btn">
                                                <svg width="18" height="18" viewBox="0 0 18 18" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M1.60355 7.98635C2.83622 11.8048 7.7062 14.8923 9.0004 15.6565C10.299 14.8844 15.2042 11.7628 16.3973 7.98985C17.1806 5.55102 16.4535 2.46177 13.5644 1.53473C12.1647 1.08741 10.532 1.35966 9.40484 2.22804C9.16921 2.40837 8.84214 2.41187 8.60476 2.23329C7.41078 1.33952 5.85105 1.07778 4.42936 1.53473C1.54465 2.4609 0.820172 5.55014 1.60355 7.98635ZM9.00138 17.0711C8.89236 17.0711 8.78421 17.0448 8.68574 16.9914C8.41055 16.8417 1.92808 13.2841 0.348132 8.3872C0.347252 8.3872 0.347252 8.38633 0.347252 8.38633C-0.644504 5.30321 0.459792 1.42874 4.02502 0.284605C5.69904 -0.254635 7.52342 -0.0174044 8.99874 0.909632C10.4283 0.00973263 12.3275 -0.238878 13.9681 0.284605C17.5368 1.43049 18.6446 5.30408 17.6538 8.38633C16.1248 13.2272 9.59485 16.8382 9.3179 16.9896C9.21943 17.0439 9.1104 17.0711 9.00138 17.0711Z"
                                                      fill="currentColor" />
                                                   <path fill-rule="evenodd" clip-rule="evenodd"
                                                      d="M14.203 6.67473C13.8627 6.67473 13.5743 6.41474 13.5462 6.07159C13.4882 5.35202 13.0046 4.7445 12.3162 4.52302C11.9689 4.41097 11.779 4.04068 11.8906 3.69666C12.0041 3.35175 12.3724 3.16442 12.7206 3.27297C13.919 3.65901 14.7586 4.71561 14.8615 5.96479C14.8905 6.32632 14.6206 6.64322 14.2575 6.6721C14.239 6.67385 14.2214 6.67473 14.203 6.67473Z"
                                                      fill="currentColor" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Ajouter à
                                                   Wishlist</span>
                                             </button>
                                             <button type="button"
                                                class="tp-product-action-btn-2 tp-product-add-to-compare-btn">
                                                <svg width="15" height="15" viewBox="0 0 15 15" fill="none"
                                                   xmlns="http://www.w3.org/2000/svg">
                                                   <path d="M11.4144 6.16828L14 3.58412L11.4144 1" stroke="currentColor"
                                                      stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                   <path d="M1.48883 3.58374L14 3.58374" stroke="currentColor"
                                                      stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                   <path d="M4.07446 8.32153L1.48884 10.9057L4.07446 13.4898"
                                                      stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                   <path d="M14 10.9058H1.48883" stroke="currentColor"
                                                      stroke-width="1.5" stroke-linecap="round"
                                                      stroke-linejoin="round" />
                                                </svg>
                                                <span class="tp-product-tooltip tp-product-tooltip-right">Ajouter à
                                                   Compare</span>
                                             </button>
                                          </div>
                                       </div>
                                    </div>
                                    <div class="tp-product-content-5">
                                       <div class="tp-product-tag-5">
                                          <span><a href="#">Fruits, </a></span>
                                          <span><a href="#">Natural</a></span>
                                       </div>
                                       <h3 class="tp-product-title-5">
                                          <a href="product-details.php">Grapefruit fun facts</a>
                                       </h3>
                                       <div class="tp-product-rating-5">
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star"></i></span>
                                          <span><i class="fa-solid fa-star-half-stroke"></i></span>
                                       </div>
                                       <div class="tp-product-price-wrapper-5">
                                          <span class="tp-product-price-5 new-price">$42.00</span>
                                          <span class="tp-product-price-5 old-price">$54.00</span>
                                       </div>
                                    </div>
                                 </div>
                              </div>
                           </div>
                        </div>
                        <div class="tp-best-slider-arrow-5 d-none d-sm-block">
                           <button type="submit" class="tp-best-slider-5-button-prev">
                              <svg width="8" height="14" viewBox="0 0 8 14" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                 <path d="M7 13L1 7L7 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                              </svg>
                           </button>
                           <button type="button" class="tp-best-slider-5-button-next">
                              <svg width="8" height="14" viewBox="0 0 8 14" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                 <path d="M1 13L7 7L1 1" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                              </svg>
                           </button>
                        </div>
                     </div>
                     <div class="tp-best-slider-dot-5 tp-swiper-dot mt-15 text-center d-sm-none"></div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- best seller area end -->

      <!-- features area start -->
      <section class="tp-feature-area tp-feature-border-5 pb-55">
         <div class="container">
            <div class="tp-feature-inner-5">
               <div class="row">
                  <div class="col-xl-3 col-lg-3 col-sm-6">
                     <div class="tp-feature-item-5 d-flex align-items-center">
                        <div class="tp-feature-icon-5">
                           <span>
                              <svg width="28" height="24" viewBox="0 0 28 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                 <path d="M18.7273 1H1V16.8893H18.7273V1Z" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M18.7266 7.11133H23.4538L26.9993 10.7781V16.8894H18.7266V7.11133Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                 <path
                                    d="M6.3188 22.9999C7.95055 22.9999 9.27335 21.6319 9.27335 19.9443C9.27335 18.2567 7.95055 16.8887 6.3188 16.8887C4.68705 16.8887 3.36426 18.2567 3.36426 19.9443C3.36426 21.6319 4.68705 22.9999 6.3188 22.9999Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                 <path
                                    d="M21.6811 22.9999C23.3129 22.9999 24.6357 21.6319 24.6357 19.9443C24.6357 18.2567 23.3129 16.8887 21.6811 16.8887C20.0494 16.8887 18.7266 18.2567 18.7266 19.9443C18.7266 21.6319 20.0494 22.9999 21.6811 22.9999Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                              </svg>
                           </span>
                        </div>
                        <div class="tp-feature-content-5">
                           <h3 class="tp-feature-title-5">Livraison discrète</h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-3 col-lg-3 col-sm-6">
                     <div class="tp-feature-item-5 d-flex align-items-center">
                        <div class="tp-feature-icon-5">
                           <span>
                              <svg width="16" height="28" viewBox="0 0 16 28" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                 <path d="M8 1.5V26.5" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                 <path
                                    d="M13.8333 6.0459H5.08333C4.00037 6.0459 2.96175 6.46493 2.19598 7.21081C1.43021 7.9567 1 8.96833 1 10.0232C1 11.078 1.43021 12.0896 2.19598 12.8355C2.96175 13.5814 4.00037 14.0004 5.08333 14.0004H10.9167C11.9996 14.0004 13.0382 14.4195 13.804 15.1654C14.5698 15.9112 15 16.9229 15 17.9777C15 19.0326 14.5698 20.0442 13.804 20.7901C13.0382 21.536 11.9996 21.955 10.9167 21.955H1"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                              </svg>
                           </span>
                        </div>
                        <div class="tp-feature-content-5">
                           <h3 class="tp-feature-title-5">100% Remboursé</h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-3 col-lg-3 col-sm-6">
                     <div class="tp-feature-item-5 d-flex align-items-center">
                        <div class="tp-feature-icon-5">
                           <span>
                              <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                 <path d="M3.12305 16.2651L16.268 3.12012" stroke="currentColor" stroke-width="1.5"
                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M11.0117 18.9055L12.3317 17.5854" stroke="currentColor" stroke-width="1.5"
                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                 <path d="M13.9727 15.9464L16.6017 13.3174" stroke="currentColor" stroke-width="1.5"
                                    stroke-miterlimit="10" stroke-linecap="round" stroke-linejoin="round" />
                                 <path
                                    d="M2.7614 10.0613L10.0654 2.75729C12.3974 0.425289 13.5634 0.414289 15.8734 2.72429L21.2744 8.12529C23.5844 10.4353 23.5734 11.6013 21.2414 13.9333L13.9374 21.2373C11.6054 23.5693 10.4394 23.5803 8.1294 21.2703L2.7284 15.8693C0.418397 13.5593 0.418397 12.4043 2.7614 10.0613Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                 <path d="M1 22.9971H23" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                              </svg>
                           </span>
                        </div>
                        <div class="tp-feature-content-5">
                           <h3 class="tp-feature-title-5">Paiement Sûr</h3>
                        </div>
                     </div>
                  </div>
                  <div class="col-xl-3 col-lg-3 col-sm-6">
                     <div class="tp-feature-item-5 d-flex align-items-center">
                        <div class="tp-feature-icon-5">
                           <span>
                              <svg width="22" height="22" viewBox="0 0 22 22" fill="none"
                                 xmlns="http://www.w3.org/2000/svg">
                                 <path
                                    d="M1 17.6673V11.0004C1 8.34811 2.05361 5.80448 3.92904 3.92904C5.80448 2.05361 8.34811 1 11.0004 1C13.6526 1 16.1963 2.05361 18.0717 3.92904C19.9471 5.80448 21.0008 8.34811 21.0008 11.0004V17.6673"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                                 <path
                                    d="M21.0008 18.7774C21.0008 19.3668 20.7666 19.9321 20.3499 20.3489C19.9331 20.7656 19.3678 20.9997 18.7785 20.9997H17.6673C17.0779 20.9997 16.5127 20.7656 16.0959 20.3489C15.6791 19.9321 15.445 19.3668 15.445 18.7774V15.444C15.445 14.8546 15.6791 14.2893 16.0959 13.8726C16.5127 13.4558 17.0779 13.2217 17.6673 13.2217H21.0008V18.7774ZM1 18.7774C1 19.3668 1.23414 19.9321 1.6509 20.3489C2.06766 20.7656 2.63291 20.9997 3.22231 20.9997H4.33346C4.92285 20.9997 5.4881 20.7656 5.90487 20.3489C6.32163 19.9321 6.55577 19.3668 6.55577 18.7774V15.444C6.55577 14.8546 6.32163 14.2893 5.90487 13.8726C5.4881 13.4558 4.92285 13.2217 4.33346 13.2217H1V18.7774Z"
                                    stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round" />
                              </svg>
                           </span>
                        </div>
                        <div class="tp-feature-content-5">
                           <h3 class="tp-feature-title-5">Service client 24/24</h3>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </section>
      <!-- features area end -->

      <!-- cta area start -->
      <section class="tp-cta-area fix pt-50 p-relative z-index-1">
         <div class="tp-cta-inner p-relative pt-80 pb-55" data-bg-color="#E44C76">
            <div class="tp-cta-shape">
               <img class="tp-cta-shape-1" src="assets/img/cta/shape/cta-shape-1.png" alt="">
               <img class="tp-cta-shape-2" src="assets/img/cta/shape/cta-shape-2.png" alt="">
            </div>
            <div class="container">
               <div class="row">
                  <div class="col-xl-6 col-lg-6 col-md-7">
                     <div class="tp-cta-wrapper p-relative z-index-1">
                        <h3 class="tp-cta-title">Télécharge l'appli</h3>
                        <div class="tp-cta-btn-wrapper d-flex flex-wrap">
                           <div class="tp-app-btn mb-30">
                              <a href="#" class="d-flex align-items-center google-btn">
                                 <div class="app-icon mr-10">
                                    <span>
                                       <svg width="22" height="24" viewBox="0 0 22 24" fill="none"
                                          xmlns="http://www.w3.org/2000/svg">
                                          <path
                                             d="M16.0244 7.91774L13.4801 10.6447L3.16459 0.187162C6.21506 2.0179 11.0875 4.95113 11.0875 4.95113L16.0244 7.91774ZM21.6008 11.2727C21.2282 11.0666 18.6192 9.48973 17.2574 8.66061L14.4692 11.6465L17.5887 14.8096C18.9737 13.9756 21.1591 12.6626 21.5641 12.4181C22.1667 12.0538 22.1116 11.5603 21.6008 11.2727ZM13.5076 12.6768L3.72583 23.1488C6.83156 21.2797 11.0875 18.7205 11.0875 18.7205L16.3464 15.5574L13.5076 12.6768ZM1.20276 0.210599C0.753662 -0.244648 0 0.0868497 0 0.739721V23.2604C0 23.9228 0.772922 24.25 1.21644 23.7751L12.5176 11.6765L1.20276 0.210599Z"
                                             fill="currentColor" />
                                       </svg>
                                    </span>
                                 </div>
                                 <div class="app-content">
                                    <span>Get it on</span>
                                    <p>Google Play</p>
                                 </div>
                              </a>
                           </div>
                           <div class="tp-app-btn mb-30">
                              <a href="#" class="d-flex align-items-center apple-btn">
                                 <div class="app-icon mr-10">
                                    <span>
                                       <svg width="20" height="24" viewBox="0 0 20 24" fill="none"
                                          xmlns="http://www.w3.org/2000/svg">
                                          <path fill-rule="evenodd" clip-rule="evenodd"
                                             d="M18.4945 20.5917C19.1995 19.5117 19.4623 18.9598 20 17.7478C16.0332 16.2358 15.4 10.5599 19.319 8.38794C18.1241 6.87597 16.4394 6 14.8503 6C13.7033 6 12.9147 6.30001 12.2098 6.576C11.6124 6.804 11.0747 7.00798 10.4056 7.00798C9.68874 7.00798 9.05548 6.78 8.38638 6.54C7.65754 6.27601 6.89286 6 5.93701 6C4.15673 6 2.25698 7.09198 1.05021 8.96394C-0.646428 11.6039 -0.347721 16.5478 2.38841 20.7717C3.36816 22.2837 4.68245 23.9756 6.39104 23.9996C7.10793 24.0116 7.57391 23.7957 8.08768 23.5677C8.67314 23.3037 9.30639 23.0157 10.4176 23.0157C11.5287 23.0037 12.1501 23.3037 12.7355 23.5677C13.2373 23.7957 13.6914 24.0116 14.3963 23.9996C16.1288 23.9756 17.5148 22.1037 18.4945 20.5917Z"
                                             fill="currentColor" />
                                          <path fill-rule="evenodd" clip-rule="evenodd"
                                             d="M14.6006 0C14.7918 1.31997 14.2541 2.62796 13.5492 3.53994C12.7964 4.52393 11.4821 5.29189 10.2156 5.24389C9.98862 3.97192 10.5741 2.66394 11.291 1.78795C12.0915 0.827972 13.4416 0.0839983 14.6006 0Z"
                                             fill="currentColor" />
                                       </svg>
                                    </span>
                                 </div>
                                 <div class="app-content">
                                    <span>Télécharge sur</span>
                                    <p>App Store</p>
                                 </div>
                              </a>
                           </div>
                        </div>
                     </div>
                  </div>
                  <!-- <div class="col-lg-6">
                     <div class="tp-cta-thumb">
                        <span class="tp-cta-thumb-mobile"></span>
                        <img src="assets/img/cta/cta-thumb-1.jpg" alt="">
                     </div>
                     <span class="tp-cta-thumb-gradient"></span>
                  </div> -->
               </div>
            </div>
         </div>
      </section>
      <!-- cta area end -->

      <div class="modal fade tp-product-modal tp-product-modal-styleGreen" id="producQuickViewModal" tabindex="-1"
         aria-labelledby="producQuickViewModal" aria-hidden="true">
         <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
               <div class="tp-product-modal-content d-lg-flex align-items-start">
                  <button type="button" class="tp-product-modal-close-btn" data-bs-toggle="modal"
                     data-bs-target="#producQuickViewModal"><i class="fa-regular fa-xmark"></i></button>
                  <div class="tp-product-details-thumb-wrapper tp-tab d-sm-flex">
                     <nav>
                        <div class="nav nav-tabs flex-sm-column " id="productDetailsNavThumb" role="tablist">
                           <button class="nav-link active" id="nav-1-tab" data-bs-toggle="tab" data-bs-target="#nav-1"
                              type="button" role="tab" aria-controls="nav-1" aria-selected="true">
                              <img src="assets/img/product/details/5/nav/product-details-nav-1.jpg" alt="">
                           </button>
                           <button class="nav-link" id="nav-2-tab" data-bs-toggle="tab" data-bs-target="#nav-2"
                              type="button" role="tab" aria-controls="nav-2" aria-selected="false">
                              <img src="assets/img/product/details/5/nav/product-details-nav-2.jpg" alt="">
                           </button>
                           <button class="nav-link" id="nav-3-tab" data-bs-toggle="tab" data-bs-target="#nav-3"
                              type="button" role="tab" aria-controls="nav-3" aria-selected="false">
                              <img src="assets/img/product/details/5/nav/product-details-nav-3.jpg" alt="">
                           </button>
                           <button class="nav-link" id="nav-4-tab" data-bs-toggle="tab" data-bs-target="#nav-4"
                              type="button" role="tab" aria-controls="nav-4" aria-selected="false">
                              <img src="assets/img/product/details/4/nav/product-details-nav-4.jpg" alt="">
                           </button>
                        </div>
                     </nav>
                     <div class="tab-content m-img" id="productDetailsNavContent">
                        <div class="tab-pane fade show active" id="nav-1" role="tabpanel" aria-labelledby="nav-1-tab"
                           tabindex="0">
                           <div class="tp-product-details-nav-main-thumb">
                              <img src="assets/img/product/details/5/main/product-details-main-1.jpg" alt="">
                           </div>
                        </div>
                        <div class="tab-pane fade" id="nav-2" role="tabpanel" aria-labelledby="nav-2-tab" tabindex="0">
                           <div class="tp-product-details-nav-main-thumb">
                              <img src="assets/img/product/details/5/main/product-details-main-2.jpg" alt="">
                           </div>
                        </div>
                        <div class="tab-pane fade" id="nav-3" role="tabpanel" aria-labelledby="nav-3-tab" tabindex="0">
                           <div class="tp-product-details-nav-main-thumb">
                              <img src="assets/img/product/details/5/main/product-details-main-3.jpg" alt="">
                           </div>
                        </div>
                        <div class="tab-pane fade" id="nav-4" role="tabpanel" aria-labelledby="nav-4-tab" tabindex="0">
                           <div class="tp-product-details-nav-main-thumb">
                              <img src="assets/img/product/details/5/main/product-details-main-4.jpg" alt="">
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="tp-product-details-wrapper">
                     <div class="tp-product-details-category">
                        <span>Grocery, Fruits</span>
                     </div>
                     <h3 class="tp-product-details-title">Ergonomic Linen Pants</h3>

                     <!-- inventory details -->
                     <div class="tp-product-details-inventory d-flex align-items-center mb-10">
                        <div class="tp-product-details-stock mb-10">
                           <span>In Stock</span>
                        </div>
                        <div class="tp-product-details-rating-wrapper d-flex align-items-center mb-10">
                           <div class="tp-product-details-rating">
                              <span><i class="fa-solid fa-star"></i></span>
                              <span><i class="fa-solid fa-star"></i></span>
                              <span><i class="fa-solid fa-star"></i></span>
                              <span><i class="fa-solid fa-star"></i></span>
                              <span><i class="fa-solid fa-star"></i></span>
                           </div>
                           <div class="tp-product-details-reviews">
                              <span>(36 Reviews)</span>
                           </div>
                        </div>
                     </div>
                     <p>A Screen Everyone Will Love: Whether your family is streaming or video chatting with friends
                        tablet A8... <span>See more</span></p>

                     <!-- price -->
                     <div class="tp-product-details-price-wrapper mb-20">
                        <span class="tp-product-details-price old-price">$320.00</span>
                        <span class="tp-product-details-price new-price">$236.00</span>
                     </div>

                     <!-- variations -->
                     <div class="tp-product-details-variation">
                        <!-- single item -->
                        <div class="tp-product-details-variation-item">
                           <h4 class="tp-product-details-variation-title">Color :</h4>
                           <div class="tp-product-details-variation-list">
                              <button type="button" class="color tp-color-variation-btn">
                                 <span data-bg-color="#F8B655"></span>
                                 <span class="tp-color-variation-tootltip">Yellow</span>
                              </button>
                              <button type="button" class="color tp-color-variation-btn active">
                                 <span data-bg-color="#CBCBCB"></span>
                                 <span class="tp-color-variation-tootltip">Gray</span>
                              </button>
                              <button type="button" class="color tp-color-variation-btn">
                                 <span data-bg-color="#494E52"></span>
                                 <span class="tp-color-variation-tootltip">Black</span>
                              </button>
                              <button type="button" class="color tp-color-variation-btn">
                                 <span data-bg-color="#B4505A"></span>
                                 <span class="tp-color-variation-tootltip">Brown</span>
                              </button>
                           </div>
                        </div>
                     </div>

                     <!-- actions -->
                     <div class="tp-product-details-action-wrapper">
                        <h3 class="tp-product-details-action-title">Quantity</h3>
                        <div class="tp-product-details-action-item-wrapper d-sm-flex align-items-center">
                           <div class="tp-product-details-quantity">
                              <div class="tp-product-quantity mb-15 mr-15">
                                 <span class="tp-cart-minus">
                                    <svg width="11" height="2" viewBox="0 0 11 2" fill="none"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path d="M1 1H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round" />
                                    </svg>
                                 </span>
                                 <input class="tp-cart-input" type="text" value="1" />
                                 <span class="tp-cart-plus">
                                    <svg width="11" height="12" viewBox="0 0 11 12" fill="none"
                                       xmlns="http://www.w3.org/2000/svg">
                                       <path d="M1 6H10" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                                          stroke-linejoin="round" />
                                       <path d="M5.5 10.5V1.5" stroke="currentColor" stroke-width="1.5"
                                          stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                 </span>
                              </div>
                           </div>
                           <div class="tp-product-details-add-to-cart mb-15 w-100">
                              <button class="tp-product-details-add-to-cart-btn w-100">Ajouter à Cart</button>
                           </div>
                        </div>
                        <button class="tp-product-details-buy-now-btn w-100">Buy Now</button>
                     </div>
                     <div class="tp-product-details-action-sm">
                        <button type="button" class="tp-product-details-action-sm-btn">
                           <svg width="14" height="16" viewBox="0 0 14 16" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path d="M1 3.16431H10.8622C12.0451 3.16431 12.9999 4.08839 12.9999 5.23315V7.52268"
                                 stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                 stroke-linejoin="round" />
                              <path d="M3.25177 0.985168L1 3.16433L3.25177 5.34354" stroke="currentColor"
                                 stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                 stroke-linejoin="round" />
                              <path d="M12.9999 12.5983H3.13775C1.95486 12.5983 1 11.6742 1 10.5295V8.23993"
                                 stroke="currentColor" stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                 stroke-linejoin="round" />
                              <path d="M10.748 14.7774L12.9998 12.5983L10.748 10.4191" stroke="currentColor"
                                 stroke-width="1.5" stroke-miterlimit="10" stroke-linecap="round"
                                 stroke-linejoin="round" />
                           </svg>
                           Compare
                        </button>
                        <button type="button" class="tp-product-details-action-sm-btn">
                           <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path fill-rule="evenodd" clip-rule="evenodd"
                                 d="M2.33541 7.54172C3.36263 10.6766 7.42094 13.2113 8.49945 13.8387C9.58162 13.2048 13.6692 10.6421 14.6635 7.5446C15.3163 5.54239 14.7104 3.00621 12.3028 2.24514C11.1364 1.8779 9.77578 2.1014 8.83648 2.81432C8.64012 2.96237 8.36757 2.96524 8.16974 2.81863C7.17476 2.08487 5.87499 1.86999 4.69024 2.24514C2.28632 3.00549 1.68259 5.54167 2.33541 7.54172ZM8.50115 15C8.4103 15 8.32018 14.9784 8.23812 14.9346C8.00879 14.8117 2.60674 11.891 1.29011 7.87081C1.28938 7.87081 1.28938 7.8701 1.28938 7.8701C0.462913 5.33895 1.38316 2.15812 4.35418 1.21882C5.7492 0.776121 7.26952 0.97088 8.49895 1.73195C9.69029 0.993159 11.2729 0.789057 12.6401 1.21882C15.614 2.15956 16.5372 5.33966 15.7115 7.8701C14.4373 11.8443 8.99571 14.8088 8.76492 14.9332C8.68286 14.9777 8.592 15 8.50115 15Z"
                                 fill="currentColor" />
                              <path
                                 d="M8.49945 13.8387L8.42402 13.9683L8.49971 14.0124L8.57526 13.9681L8.49945 13.8387ZM14.6635 7.5446L14.5209 7.4981L14.5207 7.49875L14.6635 7.5446ZM12.3028 2.24514L12.348 2.10211L12.3478 2.10206L12.3028 2.24514ZM8.83648 2.81432L8.92678 2.93409L8.92717 2.9338L8.83648 2.81432ZM8.16974 2.81863L8.25906 2.69812L8.25877 2.69791L8.16974 2.81863ZM4.69024 2.24514L4.73548 2.38815L4.73552 2.38814L4.69024 2.24514ZM8.23812 14.9346L8.16727 15.0668L8.16744 15.0669L8.23812 14.9346ZM1.29011 7.87081L1.43266 7.82413L1.39882 7.72081H1.29011V7.87081ZM1.28938 7.8701L1.43938 7.87009L1.43938 7.84623L1.43197 7.82354L1.28938 7.8701ZM4.35418 1.21882L4.3994 1.36184L4.39955 1.36179L4.35418 1.21882ZM8.49895 1.73195L8.42 1.85949L8.49902 1.90841L8.57801 1.85943L8.49895 1.73195ZM12.6401 1.21882L12.6853 1.0758L12.685 1.07572L12.6401 1.21882ZM15.7115 7.8701L15.5689 7.82356L15.5686 7.8243L15.7115 7.8701ZM8.76492 14.9332L8.69378 14.8011L8.69334 14.8013L8.76492 14.9332ZM2.19287 7.58843C2.71935 9.19514 4.01596 10.6345 5.30013 11.744C6.58766 12.8564 7.88057 13.6522 8.42402 13.9683L8.57487 13.709C8.03982 13.3978 6.76432 12.6125 5.49626 11.517C4.22484 10.4185 2.97868 9.02313 2.47795 7.49501L2.19287 7.58843ZM8.57526 13.9681C9.12037 13.6488 10.4214 12.8444 11.7125 11.729C12.9999 10.6167 14.2963 9.17932 14.8063 7.59044L14.5207 7.49875C14.0364 9.00733 12.7919 10.4 11.5164 11.502C10.2446 12.6008 8.9607 13.3947 8.42364 13.7093L8.57526 13.9681ZM14.8061 7.59109C15.1419 6.5613 15.1554 5.39131 14.7711 4.37633C14.3853 3.35729 13.5989 2.49754 12.348 2.10211L12.2576 2.38816C13.4143 2.75381 14.1347 3.54267 14.4905 4.48255C14.8479 5.42648 14.8379 6.52568 14.5209 7.4981L14.8061 7.59109ZM12.3478 2.10206C11.137 1.72085 9.72549 1.95125 8.7458 2.69484L8.92717 2.9338C9.82606 2.25155 11.1357 2.03494 12.2577 2.38821L12.3478 2.10206ZM8.74618 2.69455C8.60221 2.8031 8.40275 2.80462 8.25906 2.69812L8.08043 2.93915C8.33238 3.12587 8.67804 3.12163 8.92678 2.93409L8.74618 2.69455ZM8.25877 2.69791C7.225 1.93554 5.87527 1.71256 4.64496 2.10213L4.73552 2.38814C5.87471 2.02742 7.12452 2.2342 8.08071 2.93936L8.25877 2.69791ZM4.64501 2.10212C3.39586 2.49722 2.61099 3.35688 2.22622 4.37554C1.84299 5.39014 1.85704 6.55957 2.19281 7.58826L2.478 7.49518C2.16095 6.52382 2.15046 5.42513 2.50687 4.48154C2.86175 3.542 3.58071 2.7534 4.73548 2.38815L4.64501 2.10212ZM8.50115 14.85C8.43415 14.85 8.36841 14.8341 8.3088 14.8023L8.16744 15.0669C8.27195 15.1227 8.38645 15.15 8.50115 15.15V14.85ZM8.30897 14.8024C8.19831 14.7431 6.7996 13.9873 5.26616 12.7476C3.72872 11.5046 2.07716 9.79208 1.43266 7.82413L1.14756 7.9175C1.81968 9.96978 3.52747 11.7277 5.07755 12.9809C6.63162 14.2373 8.0486 15.0032 8.16727 15.0668L8.30897 14.8024ZM1.29011 7.72081C1.31557 7.72081 1.34468 7.72745 1.37175 7.74514C1.39802 7.76231 1.41394 7.78437 1.42309 7.8023C1.43191 7.81958 1.43557 7.8351 1.43727 7.84507C1.43817 7.8504 1.43869 7.85518 1.43898 7.85922C1.43913 7.86127 1.43923 7.8632 1.43929 7.865C1.43932 7.86591 1.43934 7.86678 1.43936 7.86763C1.43936 7.86805 1.43937 7.86847 1.43937 7.86888C1.43937 7.86909 1.43937 7.86929 1.43938 7.86949C1.43938 7.86959 1.43938 7.86969 1.43938 7.86979C1.43938 7.86984 1.43938 7.86992 1.43938 7.86994C1.43938 7.87002 1.43938 7.87009 1.28938 7.8701C1.13938 7.8701 1.13938 7.87017 1.13938 7.87025C1.13938 7.87027 1.13938 7.87035 1.13938 7.8704C1.13938 7.8705 1.13938 7.8706 1.13938 7.8707C1.13938 7.8709 1.13938 7.87111 1.13938 7.87131C1.13939 7.87173 1.13939 7.87214 1.1394 7.87257C1.13941 7.87342 1.13943 7.8743 1.13946 7.8752C1.13953 7.87701 1.13962 7.87896 1.13978 7.88103C1.14007 7.88512 1.14059 7.88995 1.14151 7.89535C1.14323 7.90545 1.14694 7.92115 1.15585 7.93861C1.16508 7.95672 1.18114 7.97896 1.20762 7.99626C1.2349 8.01409 1.26428 8.02081 1.29011 8.02081V7.72081ZM1.43197 7.82354C0.623164 5.34647 1.53102 2.26869 4.3994 1.36184L4.30896 1.0758C1.23531 2.04755 0.302663 5.33142 1.14679 7.91665L1.43197 7.82354ZM4.39955 1.36179C5.7527 0.932384 7.22762 1.12136 8.42 1.85949L8.57791 1.60441C7.31141 0.820401 5.74571 0.619858 4.30881 1.07585L4.39955 1.36179ZM8.57801 1.85943C9.73213 1.14371 11.2694 0.945205 12.5951 1.36192L12.685 1.07572C11.2763 0.632908 9.64845 0.842602 8.4199 1.60447L8.57801 1.85943ZM12.5948 1.36184C15.4664 2.27018 16.3769 5.34745 15.5689 7.82356L15.8541 7.91663C16.6975 5.33188 15.7617 2.04893 12.6853 1.07581L12.5948 1.36184ZM15.5686 7.8243C14.9453 9.76841 13.2952 11.4801 11.7526 12.7288C10.2142 13.974 8.80513 14.7411 8.69378 14.8011L8.83606 15.0652C8.9555 15.0009 10.3826 14.2236 11.9413 12.9619C13.4957 11.7037 15.2034 9.94602 15.8543 7.91589L15.5686 7.8243ZM8.69334 14.8013C8.6337 14.8337 8.56752 14.85 8.50115 14.85V15.15C8.61648 15.15 8.73201 15.1217 8.83649 15.065L8.69334 14.8013Z"
                                 fill="currentColor" />
                              <path fill-rule="evenodd" clip-rule="evenodd"
                                 d="M12.8384 6.93209C12.5548 6.93209 12.3145 6.71865 12.2911 6.43693C12.2427 5.84618 11.8397 5.34743 11.266 5.1656C10.9766 5.07361 10.8184 4.76962 10.9114 4.48718C11.0059 4.20402 11.3129 4.05023 11.6031 4.13934C12.6017 4.45628 13.3014 5.32371 13.3872 6.34925C13.4113 6.64606 13.1864 6.90622 12.8838 6.92993C12.8684 6.93137 12.8538 6.93209 12.8384 6.93209Z"
                                 fill="currentColor" />
                              <path
                                 d="M12.8384 6.93209C12.5548 6.93209 12.3145 6.71865 12.2911 6.43693C12.2427 5.84618 11.8397 5.34743 11.266 5.1656C10.9766 5.07361 10.8184 4.76962 10.9114 4.48718C11.0059 4.20402 11.3129 4.05023 11.6031 4.13934C12.6017 4.45628 13.3014 5.32371 13.3872 6.34925C13.4113 6.64606 13.1864 6.90622 12.8838 6.92993C12.8684 6.93137 12.8538 6.93209 12.8384 6.93209"
                                 stroke="currentColor" stroke-width="0.3" />
                           </svg>
                           Add Wishlist
                        </button>
                        <button type="button" class="tp-product-details-action-sm-btn">
                           <svg width="17" height="16" viewBox="0 0 17 16" fill="none"
                              xmlns="http://www.w3.org/2000/svg">
                              <path
                                 d="M8.575 12.6927C8.775 12.6927 8.94375 12.6249 9.08125 12.4895C9.21875 12.354 9.2875 12.1878 9.2875 11.9907C9.2875 11.7937 9.21875 11.6275 9.08125 11.492C8.94375 11.3565 8.775 11.2888 8.575 11.2888C8.375 11.2888 8.20625 11.3565 8.06875 11.492C7.93125 11.6275 7.8625 11.7937 7.8625 11.9907C7.8625 12.1878 7.93125 12.354 8.06875 12.4895C8.20625 12.6249 8.375 12.6927 8.575 12.6927ZM8.55625 5.0638C8.98125 5.0638 9.325 5.17771 9.5875 5.40553C9.85 5.63335 9.98125 5.92582 9.98125 6.28294C9.98125 6.52924 9.90625 6.77245 9.75625 7.01258C9.60625 7.25272 9.3625 7.5144 9.025 7.79763C8.7 8.08087 8.44063 8.3795 8.24688 8.69352C8.05313 9.00754 7.95625 9.29385 7.95625 9.55246C7.95625 9.68792 8.00938 9.79567 8.11563 9.87572C8.22188 9.95576 8.34375 9.99578 8.48125 9.99578C8.63125 9.99578 8.75625 9.94653 8.85625 9.84801C8.95625 9.74949 9.01875 9.62635 9.04375 9.47857C9.08125 9.23228 9.16562 9.0137 9.29688 8.82282C9.42813 8.63195 9.63125 8.42568 9.90625 8.20402C10.2812 7.89615 10.5531 7.58829 10.7219 7.28042C10.8906 6.97256 10.975 6.62775 10.975 6.246C10.975 5.59333 10.7594 5.06996 10.3281 4.67589C9.89688 4.28183 9.325 4.0848 8.6125 4.0848C8.1375 4.0848 7.7 4.17716 7.3 4.36187C6.9 4.54659 6.56875 4.81751 6.30625 5.17463C6.20625 5.31009 6.16563 5.44863 6.18438 5.59025C6.20313 5.73187 6.2625 5.83962 6.3625 5.91351C6.5 6.01202 6.64688 6.04281 6.80313 6.00587C6.95937 5.96892 7.0875 5.88272 7.1875 5.74726C7.35 5.5256 7.54688 5.35627 7.77813 5.23929C8.00938 5.1223 8.26875 5.0638 8.55625 5.0638ZM8.5 15.7775C7.45 15.7775 6.46875 15.5897 5.55625 15.2141C4.64375 14.8385 3.85 14.3182 3.175 13.6532C2.5 12.9882 1.96875 12.2062 1.58125 11.3073C1.19375 10.4083 1 9.43547 1 8.38873C1 7.35431 1.19375 6.38762 1.58125 5.48866C1.96875 4.58969 2.5 3.80772 3.175 3.14273C3.85 2.47775 4.64375 1.95438 5.55625 1.57263C6.46875 1.19088 7.45 1 8.5 1C9.5375 1 10.5125 1.19088 11.425 1.57263C12.3375 1.95438 13.1313 2.47775 13.8063 3.14273C14.4813 3.80772 15.0156 4.58969 15.4094 5.48866C15.8031 6.38762 16 7.35431 16 8.38873C16 9.43547 15.8031 10.4083 15.4094 11.3073C15.0156 12.2062 14.4813 12.9882 13.8063 13.6532C13.1313 14.3182 12.3375 14.8385 11.425 15.2141C10.5125 15.5897 9.5375 15.7775 8.5 15.7775ZM8.5 14.6692C10.2625 14.6692 11.7656 14.0534 13.0094 12.822C14.2531 11.5905 14.875 10.1128 14.875 8.38873C14.875 6.6647 14.2531 5.18695 13.0094 3.95549C11.7656 2.72404 10.2625 2.10831 8.5 2.10831C6.7125 2.10831 5.20312 2.72404 3.97188 3.95549C2.74063 5.18695 2.125 6.6647 2.125 8.38873C2.125 10.1128 2.74063 11.5905 3.97188 12.822C5.20312 14.0534 6.7125 14.6692 8.5 14.6692Z"
                                 fill="currentColor" stroke="currentColor" stroke-width="0.3" />
                           </svg>
                           Ask a question
                        </button>
                     </div>
                  </div>
               </div>
            </div>
         </div>
      </div>
   </main>


   <!-- footer area start -->
     <?php include 'includes/footer.php'; ?>
   <!-- footer area end -->


<script>
window.addEventListener("load", function () {
  const loader = document.getElementById("loading");
  if (loader) loader.style.display = "none";
});
</script>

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
   <script src="assets/js/parallax.js"></script>
   <script src="assets/js/countdown.js"></script>
   <script src="assets/js/wow.js"></script>
   <script src="assets/js/isotope-pkgd.js"></script>
   <script src="assets/js/imagesloaded-pkgd.js"></script>
   <script src="assets/js/ajax-form.js"></script>
         <script src="assets/js/main.js"></script>

</body>
<script>
  function addToCart(button) {
    const id = button.getAttribute('data-id');
    fetch(`add_to_cart.php?id=${id}`)
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          document.querySelector('.cart-count').innerText = data.total;
        }
      })
    .catch(error => {
      console.error("Erreur lors de l'ajout au panier :", error);
      });
  }

  function addToWishlist(button) {
    const id = button.getAttribute('data-id');
    fetch(`add_to_wishlist.php?id=${id}`)
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          document.querySelector('.wishlist-count').innerText = data.total;
        }
      })
        .catch(error => {
          console.error("Erreur lors de l'ajout à la wishlist :", error);
        });
  }

  const myModal = document.getElementById('myModal');
if (myModal) {
    const modalInstance = bootstrap.Modal.getOrCreateInstance(myModal);
    modalInstance.show();
}

  </script>
  <script src="assets/js/rsa_helper.js"></script>
  <script>
  const userId = <?= json_encode($_SESSION['user_id'] ?? null) ?>;
  if (userId) {
    ensureRSAKeysAndSend(userId, "client");
    console.log("🔐 Clé RSA vérifiée pour client depuis index.php");
  }
</script>

</body>

</html>


