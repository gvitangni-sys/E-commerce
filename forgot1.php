<?php
session_start();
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
                           <h3 class="tp-login-title">Réinitialiser le mot de passe</h3>
                           <p>Entrez votre adresse e-mail pour demander la réinitialisation du mot de passe.</p>
                        </div>
                        <div class="tp-login-option">
                           <div class="tp-login-input-wrapper">
                              <div class="tp-login-input-box">
                                 <div class="tp-login-input">
                                    <input id="email" type="email" placeholder="shofy@mail.com">
                                 </div>
                                 <div class="tp-login-input-title">
                                    <label for="email">Votre E-mail</label>
                                 </div>
                              </div>
                           </div>
                           <div class="tp-login-bottom mb-15">
                              <button type="submit" class="tp-login-btn w-100">Envoyer le mail</button>
                           </div>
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
      

      <!-- footer area start -->
      
      <!-- footer area end -->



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

<!-- Mirrored from html.weblearnbd.net/shofy-prv/shofy/forgot.html by HTTrack Website Copier/3.x [XR&CO'2014], Sun, 15 Oct 2023 08:19:24 GMT -->
</html>
