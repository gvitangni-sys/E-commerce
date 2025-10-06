<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<!-- HEADER FIXE EN HAUT -->
<header>
  <div class="tp-header-area tp-header-style-primary tp-header-height" style="background-color: #030001;">
    <div id="header-sticky" class="tp-header-bottom-2 tp-header-sticky" style="background-color: #030001;">
      <div class="container d-flex justify-content-between align-items-center" style="background-color: black;">
        <div class="tp-mega-menu-wrapper p-relative d-flex align-items-center">
          <div class="logo" style="margin-left: 200px;">
            <a href="admin_dashboard.php">
              <img src="assets/img/logo/logo/logo-noground.png" alt="logo" style="height: 80px; width: 80px;">
            </a>
          </div>
        </div>
        <div>
          <a href="admin_logout.php" class="btn btn-danger btn-sm" style="margin-right: 100px;">
            <i class="fas fa-sign-out-alt"></i> Déconnexion
          </a>
        </div>
      </div>
    </div>
  </div>
</header>

<style>
  body {
    margin: 0;
    font-family: Arial, sans-serif;
    display: flex;
  }
  .tp-header-area {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;
    z-index: 1000;
    background-color: #030001;
  }
  .sidebar {
    width: 60px;
    background-color: #030001;
    height: 100vh;
    overflow-x: hidden;
    position: fixed;
    z-index: 1000;
    transition: width 0.3s;
  }
  .sidebar.expanded {
    width: 220px;
  }
  .sidebar ul {
    list-style: none;
    padding: 0;
    margin-top: 100px;
  }
  .sidebar ul li {
    display: flex;
    align-items: center;
    padding: 15px 20px;
    color: white;
    cursor: pointer;
    transition: background 0.2s;
  }
  .sidebar ul li i {
    margin-right: 15px;
    font-size: 18px;
    min-width: 20px;
    text-align: center;
  }
  .sidebar ul li span {
    display: none;
    white-space: nowrap;
  }
  .sidebar.expanded ul li span {
    display: inline;
  }
  .sidebar ul li:hover,
  .sidebar ul li.active {
    background-color: #E44C76;
  }
  .toggle-btn {
    position: fixed;
    top: 20px;
    left: 70px;
    background: #C50E40;
    border: none;
    color: white;
    padding: 5px 10px;
    cursor: pointer;
    z-index: 1100;
    border-radius: 5px;
  }
  .sidebar.expanded + .toggle-btn {
    left: 230px;
  }
  .main-content {
    margin-left: 60px;
    padding: 20px;
    transition: margin-left 0.3s;
    width: 100%;
  }
  .sidebar.expanded ~ .main-content {
    margin-left: 220px;
  }
</style>

<div class="sidebar" id="sidebar">
  <ul>
    <li class="<?= basename($_SERVER['PHP_SELF']) == 'admin_orders.php' ? 'active' : '' ?>" onclick="location.href='admin_orders.php'">
      <i class="fas fa-receipt"></i><span> Commandes</span>
    </li>
    <li class="<?= basename($_SERVER['PHP_SELF']) == 'admin_users.php' ? 'active' : '' ?>" onclick="location.href='admin_users.php'">
      <i class="fas fa-users"></i><span> Utilisateurs</span>
    </li>
    <li class="<?= basename($_SERVER['PHP_SELF']) == 'admin_livreurs.php' ? 'active' : '' ?>" onclick="location.href='admin_livreurs.php'">
      <i class="fas fa-truck"></i><span> Livreurs</span>
    </li>
    <li class="<?= basename($_SERVER['PHP_SELF']) == 'admin_calendar.php' ? 'active' : '' ?>" onclick="location.href='admin_calendar.php'">
      <i class="fas fa-calendar-alt"></i><span> Calendrier</span>
    </li>
    <li class="<?= basename($_SERVER['PHP_SELF']) == 'admin_products.php' ? 'active' : '' ?>" onclick="location.href='admin_products.php'">
      <i class="fas fa-box"></i><span> Produits</span>
    </li>
  </ul>
</div>

<button class="toggle-btn" onclick="toggleSidebar()">☰</button>

<script>
  function toggleSidebar() {
    const sidebar = document.getElementById('sidebar');
    sidebar.classList.toggle('expanded');
  }
</script>
