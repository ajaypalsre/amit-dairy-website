<?php
define('ADMIN_IMAGE_URL', 'http://localhost/Anuj-folder/amit-dairy/public/storage/');
// define('ADMIN_IMAGE_URL', 'https://amitdairy.wayone.ae/storage/');
ob_start();
?>


<?php
$headerProfileImage = '';

if (!empty($_SESSION['user_id'])) {
  include 'inc/db.php'; 

  $uid = $_SESSION['user_id'];
  $stmt = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
  $stmt->execute([$uid]);
  $userData = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!empty($userData['profile_image'])) {
    $headerProfileImage = $userData['profile_image'];
  }
}
?>



<header class="ad-header">
  <style>
    /* ===== GLOBAL HEADER ===== */
    .ad-header {
      position: sticky;
      top: 0;
      z-index: 9999;
      background: #fff;
      border-bottom: 1px solid #eee;
    }

    .ad-container {
      max-width: 1200px;
      margin: auto;
      padding: 0 16px;
    }

    .ad-navbar {
      display: flex;
      align-items: center;
      justify-content: space-between;
      height: 72px;
    }

    /* ===== LOGO ===== */
    .ad-logo {
      display: flex;
      align-items: center;
      gap: 10px;
      text-decoration: none;
    }

    .ad-logo img {
      height: 130px;
      margin-top: 10px;
    }

    .ad-logo span {
      font-size: 20px;
      font-weight: 700;
      color: #111;
    }

    .ad-logo span b {
      color: #e2b007;
    }

    /* ===== MENU ===== */
    .ad-menu {
      display: flex;
      gap: 22px;
      align-items: center;
    }

    .ad-menu a {
      text-decoration: none;
      font-size: 15px;
      color: #444;
      font-weight: 500;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .ad-menu a:hover {
      color: #e2b007;
    }

    /* ===== DROPDOWN ===== */
    .ad-dropdown {
      position: relative;
    }

    /* ===== NEW PREMIUM MEGA MENU ===== */

    .ad-dropdown {
      position: relative;
    }

    .ad-dropdown-menu {
      position: absolute;
      top: 180%;
      left: 50%;
      transform: translateX(-50%);
      width: 850px;
      background: #fff;
      border-radius: 16px;
      box-shadow: 0 25px 60px rgba(0, 0, 0, 0.08);
      padding: 30px;
      border-top: 4px solid #e2b007;

      display: flex;
      flex-wrap: wrap;
      gap: 15px;

      opacity: 0;
      visibility: hidden;
      transform: translateX(-50%) translateY(20px);
      transition: all 0.3s ease;
    }

    /* Show smoothly */
    .ad-dropdown:hover .ad-dropdown-menu {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }

    /* Category Item Style */
    .ad-cat-title {
      position: relative;
      flex: 1 1 180px;
      background: #f9f9f9;
      padding: 14px 18px;
      border-radius: 30px;
      font-size: 14px;
      font-weight: 600;
      color: #333;
      text-decoration: none;
      transition: all 0.25s ease;
      border: 1px solid transparent;
    }

    /* Left golden bar on hover */
    .ad-cat-title::before {
      content: "";
      position: absolute;
      left: 10px;
      top: 50%;
      transform: translateY(-50%);
      height: 60%;
      width: 4px;
      background: #e2b007;
      border-radius: 3px;
      opacity: 0;
      transition: all 0.3s ease;
    }

    /* Hover effect */
    .ad-cat-title:hover {
      background: #fff8e1;
      padding-left: 26px;
      color: #000;
      border: 1px solid #ffe9a8;
    }

    .ad-cat-title:hover::before {
      opacity: 1;
    }


    /* ===== PREMIUM MEGA MENU CLEAN VERSION ===== */

    .ad-dropdown {
      position: relative;
    }

    .ad-dropdown-menu {
      position: absolute;
      top: 120%;
      left: 50%;
      transform: translateX(-50%) translateY(15px);
      width: 800px;
      background: #ffffff;
      border-radius: 18px;
      box-shadow: 0 30px 70px rgba(0, 0, 0, 0.08);
      padding: 35px;
      border-top: 4px solid #e2b007;

      display: flex;
      flex-wrap: wrap;
      gap: 20px;

      opacity: 0;
      visibility: hidden;
      transition: all 0.35s ease;
    }

    /* Smooth open */
    .ad-dropdown:hover .ad-dropdown-menu {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) translateY(0);
    }

    /* Category Card Style */
    .ad-cat-title {
      flex: 1 1 180px;
      background: #f8f8f8;
      padding: 8px 10px;
      border-radius: 14px;
      font-size: 15px;
      font-weight: 600;
      color: #333;
      text-decoration: none;
      transition: all 0.3s ease;
      border: 1px solid transparent;
    }

    /* Hover Premium Effect */
    .ad-cat-title:hover {
      background: #fff8e1;
      color: #000;
      border: 1px solid #ffe9a8;
      transform: translateY(-4px);
      box-shadow: 0 12px 25px rgba(0, 0, 0, 0.06);
    }


    .ad-sub a {
      display: block;
      font-size: 14px;
      color: #555;
      text-decoration: none;
      margin-bottom: 6px;
    }

    .ad-sub a:hover {
      color: #e2b007;
    }

    /* ===== ICONS ===== */
    .ad-icons {
      display: flex;
      align-items: center;
      gap: 14px;
    }

    .ad-icon {
      width: 38px;
      height: 38px;
      border-radius: 50%;
      background: #f7f7f7;
      display: flex;
      align-items: center;
      justify-content: center;
      color: #333;
      position: relative;
      text-decoration: none;
    }

    .ad-icon:hover {
      background: #ffe9a8;
    }

    .ad-badge {
      position: absolute;
      top: -5px;
      right: -6px;
      background: red;
      color: #fff;
      font-size: 11px;
      padding: 2px 6px;
      border-radius: 50px;
    }

    /* ===== MOBILE ===== */
    .ad-toggle {
      display: none;
      background: none;
      border: none;
      font-size: 26px;
    }

    @media(max-width: 991px) {
      .ad-menu {
        display: none;
        position: absolute;
        top: 72px;
        left: 0;
        width: 100%;
        background: #fff;
        flex-direction: column;
        padding: 15px;
        border-top: 1px solid #eee;
      }

      .ad-menu.show {
        display: flex;
      }


      .ad-toggle {
        display: block;
      }
    }

    .ad-icons {
      display: flex;
      gap: 18px;
    }

    .ad-icon {
      position: relative;
      font-size: 20px;
      color: #333;
      text-decoration: none;
    }

    /* Tooltip text */
    .ad-icon::after {
      content: attr(data-title);
      position: absolute;
      bottom: -35px;
      left: 50%;
      transform: translateX(-50%);
      background: #000;
      color: #fff;
      padding: 4px 10px;
      font-size: 12px;
      border-radius: 4px;
      white-space: nowrap;
      opacity: 0;
      pointer-events: none;
      transition: all 0.25s ease;
    }

    /* Tooltip arrow */
    .ad-icon::before {
      content: "";
      position: absolute;
      bottom: -12px;
      left: 50%;
      transform: translateX(-50%);
      border: 6px solid transparent;
      border-bottom-color: #000;
      opacity: 0;
      transition: all 0.25s ease;
    }

    /* Hover effect */
    .ad-icon:hover::after,
    .ad-icon:hover::before {
      opacity: 1;
    }

    .ad-icon:hover {
      color: #0d6efd;
    }


    /* 🔥 FIX: SweetAlert toast above header */
    .swal2-container {
      z-index: 100000 !important;
    }

    .swal2-toast {
      margin-top: 80px !important;
      /* header height ke niche */
    }

    .ad-icons .header-profile-img {
      width: 38px !important;
      height: 38px !important;
      border-radius: 50% !important;
      object-fit: cover !important;
      border: 2px solid #e2b007 !important;
    }

    .profile-icon {
      padding: 0;
    }
  </style>

  <div class="ad-container">
    <div class="ad-navbar">

      <!-- LOGO -->
      <a href="index" class="ad-logo">
        <img src="assets/img/logo.png">
        <!-- <span>AMIT <b>DAIRY</b></span> -->
      </a>

      <!-- TOGGLE -->
      <button class="ad-toggle" onclick="document.querySelector('.ad-menu').classList.toggle('show')">
        <i class="bi bi-list"></i>
      </button>

      <!-- MENU -->
      <nav class="ad-menu">
        <a href="index"><i class="bi bi-house"></i> Home</a>
        <a href="about"><i class="bi bi-info-circle"></i> About</a>

        <div class="ad-dropdown">
          <a href="#"><i class="bi bi-grid"></i> Categories</a>
          <div class="ad-dropdown-menu">
            <?php
            include 'db.php';
            if (isset($conn)) {
              $stmt = $conn->prepare("SELECT id, name FROM categories ORDER BY name ASC");
              $stmt->execute();
              foreach ($stmt->fetchAll(PDO::FETCH_ASSOC) as $cat) {
                echo '<div>';
                // सिर्फ category link दिखाओ
                echo '<a class="ad-cat-title" href="subcategory.php?category_id=' . $cat['id'] . '">' . htmlspecialchars($cat['name']) . '</a>';

                // ====== यहाँ subcategories वाला code हटा दिया ======
                // अब category के नीचे कुछ भी नहीं दिखेगा
            
                echo '</div>'; // category div close
              }
            }
            ?>


          </div>
        </div>

        <a href="contact-us"><i class="bi bi-telephone"></i> Contact us</a>
        <a href="subscription"><i class="bi bi-star"></i> Subscription</a>
      </nav>

      <!-- ICONS -->
      <div class="ad-icons">
        <a class="ad-icon" href="search" data-title="Search">
          <i class="bi bi-search"></i>
        </a>

        <a class="ad-icon" href="wishlist" data-title="Wishlist">
          <i class="bi bi-heart"></i>
          <?php if (!empty($_SESSION['wishlist'])): ?>
            <span class="ad-badge">
              <?= count($_SESSION['wishlist']) ?>
            </span>
          <?php endif; ?>
        </a>

        <a class="ad-icon" href="cart" data-title="Cart">
          <i class="bi bi-cart"></i>
          <?php if (!empty($_SESSION['cart'])): ?>
            <span class="ad-badge">
              <?= count($_SESSION['cart']) ?>
            </span>
          <?php endif; ?>
        </a>

        <?php if (!empty($_SESSION['user_id'])): ?>
          <a class="ad-icon profile-icon" href="user-dashboard" data-title="My Account">

            <?php if (!empty($headerProfileImage) && file_exists("uploads/profile/" . $headerProfileImage)): ?>
              <img src="uploads/profile/<?= htmlspecialchars($headerProfileImage) ?>" class="header-profile-img">
            <?php else: ?>
              <i class="bi bi-person"></i>
            <?php endif; ?>

          </a>
        <?php else: ?>
          <a class="ad-icon" href="register" data-title="Login / Register">
            <i class="bi bi-box-arrow-in-right"></i>
          </a>
        <?php endif; ?>
      </div>

</header>