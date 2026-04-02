<?php
session_start();
require_once __DIR__ . '/inc/config.php';

// Count cart items
$cartCount = isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0;

// Check login status
$isLoggedIn = isset($_SESSION['user_id']);
?>


<?php
$headerProfileImage = '';

if (!empty($_SESSION['user_id'])) {
  include 'inc/db.php'; // agar pehle se included nahi hai

  $uid = $_SESSION['user_id'];
  $stmt = $conn->prepare("SELECT profile_image FROM users WHERE id = ?");
  $stmt->execute([$uid]);
  $userData = $stmt->fetch(PDO::FETCH_ASSOC);

  if (!empty($userData['profile_image'])) {
    $headerProfileImage = $userData['profile_image'];
  }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="assets/img/logo.webp" rel="icon">
  <link href="assets/img/logo.webp" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Montserrat:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <title>Amit Dairy & Sweets</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
      font-family: 'Inter', sans-serif;
    }

    body {
      background-color: #fff;
      color: #000;
    }

    .top-banner {
      background-color: #d8b66c;
      text-align: center;
      padding: 10px;
      font-size: 16px;
      font-weight: 600;
    }

    .header {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      justify-content: space-between;
      padding: 6px 25px;
      border-bottom: 1px solid #eee;
    }

    .logo-container img {
      width: 200px;
      transform: scale(1.05);
    }

    .search-container {
      flex: 1 1 300px;
      margin: 10px 20px;
    }

    .search-box {
      width: 100%;
      display: flex;
      align-items: center;
      background: #f3f3f3;
      padding: 18px 22px;
      /* bigger */
      border-radius: 18px;
      /* smoother */
      height: 65px;
      /* fixed height */
    }

    .search-box input {
      font-size: 18px;
      /* bigger text */
    }

    .search-box input {
      border: none;
      outline: none;
      background: transparent;
      font-size: 16px;
      width: 100%;
      margin-left: 10px;
      text-align: left; /* ensure caret and placeholder start from left */
    }

    .icons {
      display: flex;
      gap: 12px; /* reduced gap between icons */
      font-size: 22px;
      color: #111;
      margin-top: 10px;
      margin-right: 20px; /* push icons a bit left so tooltips aren't clipped by scrollbar */
    }

    /* Header-like icon tooltips (copied from inc/header.php) */
    .ad-icons {
      display: flex;
      gap: 18px;
    }

    .ad-icon {
      position: relative;
      font-size: 20px;
      color: #333;
      text-decoration: none;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 8px;
      border-radius: 8px;
      transition: all 0.2s ease;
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

    .products {
      display: flex;
      justify-content: center;
      flex-wrap: wrap;
      gap: 24px;
      padding: 40px 20px;
    }

    .category-card {
      flex: 1 1 200px;
      max-width: 240px;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      border-radius: 15px;
      padding: 10px;
      background: #fffdf5; /* Match theme color */
      border: 1px solid #ffe066;
    }

    .category-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(214, 182, 105, 0.15);
    }

    .category-card img {
      width: 100%;
      border-radius: 10px;
      object-fit: cover;
      height: 200px; /* Standardized height */
    }

    .product-name {
      margin-top: 12px;
      font-size: 16px;
      font-weight: 700;
      color: #7a5a10;
      min-height: 42px; /* Consistency with multiline names */
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    /* Responsive adjustments */
    @media screen and (max-width: 768px) {
      .category-card {
        flex: 1 1 45%;
        max-width: 45%;
        margin-top: 20px;
      }
      .category-card img {
        height: 160px;
      }
    }

    @media screen and (max-width: 480px) {
      .search-box input {
        font-size: 14px;
      }

      .category-card {
        flex: 1 1 100%;
        max-width: 100%;
      }

      .product-name {
        font-size: 16px;
      }

      .logo-container img {
        width: 120px;
      }
    }

    .header-profile-img {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      object-fit: cover;
      border: 2px solid #e2b007;
    }

    .profile-icon {
      padding: 0;
    }

    @media screen and (max-width: 768px) {
      .header {
        flex-direction: column;
        align-items: center;
        padding: 20px;
      }

      .icons {
        margin-top: 15px;
        justify-content: center;
      }
    }
  </style>

</head>

<body>

  <?php
  require 'inc/db.php';

  $searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

  if ($searchTerm !== '') {
    $stmt = $conn->prepare("SELECT id, name as slug, product_image FROM products WHERE name LIKE ? ORDER BY id ASC");
    $stmt->execute(["%$searchTerm%"]);
  } else {
    $stmt = $conn->prepare("SELECT id, name as slug, product_image FROM products ORDER BY id ASC");
    $stmt->execute();
  }

  $products = $stmt->fetchAll(PDO::FETCH_ASSOC);
  ?>



  <header class="header">
    <div class="logo-container">
      <a href="index" class="logo d-flex align-items-center me-auto">
        <!-- Uncomment the line below if you also wish to use an image logo -->
        <img src="assets/img/logo.png" alt="">
      </a>
    </div>

    <div class="search-container">
      <form method="GET" action="" class="search-container">
        <div class="search-box">
          <span style="font-size: 26px;">🔍</span>
          <input type="text" id="searchInput" name="search" placeholder="Search Sweets by name"
            value="<?= htmlspecialchars($searchTerm) ?>">
        </div>
      </form>


    </div>

    <div class="icons d-flex header-icons align-items-end order-3 order-xl-2 ms-3">

      <a class="ad-icon" href="cart" data-title="Cart">
        <i class="bi bi-cart"></i>
        <?php if ($cartCount > 0): ?>
          <span class="ad-badge">
            <?= $cartCount ?>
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



  <section class="products">
    <?php if (!empty($products)): ?>
      <?php foreach ($products as $product): ?>
        <div class="category-card">
          <a style="text-decoration: none; color: #000;" href="product-details.php?product_id=<?= $product['id'] ?>">
            <img src="<?= $base_url ?>storage/<?= htmlspecialchars($product['product_image']) ?>"
              alt="<?= htmlspecialchars($product['slug']) ?>">
            <div class="product-name"><?= htmlspecialchars($product['slug']) ?></div>
          </a>
        </div>
      <?php endforeach; ?>
    <?php else: ?>
      <div class="text-center" style="width: 100%;">
        <h5 class="text-danger mt-5">No product found for "<?= htmlspecialchars($searchTerm) ?>"</h5>
      </div>
    <?php endif; ?>
  </section>

  <script>
    // AJAX live search: debounced fetch to api/search.php and update product grid
    (function () {
      const input = document.getElementById('searchInput');
      const productsContainer = document.querySelector('.products');
      const noResultHtml = '<div class="text-center" style="width:100%;"><h5 class="text-danger mt-5">No product found</h5></div>';
      const baseUrl = '<?= rtrim($base_url, "\/") ?>';

      function renderProducts(items) {
        if (!items || items.length === 0) {
          productsContainer.innerHTML = noResultHtml;
          return;
        }

        const html = items.map(p => {
          const img = p.product_image ? (baseUrl + '/storage/' + p.product_image) : (baseUrl + '/assets/img/no-image.png');
          const name = (p.name || p.slug || '').replace(/</g, '&lt;');
          return `
            <div class="category-card">
              <a style="text-decoration: none; color: #000;" href="product-details.php?product_id=${p.id}">
                <img src="${img}" alt="${name}">
                <div class="product-name">${name}</div>
              </a>
            </div>
          `;
        }).join('');

        productsContainer.innerHTML = html;
      }

      if (!input || !productsContainer) return;

      let timer = null;
      input.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
          const q = input.value.trim();
          const url = 'api/search.php?search=' + encodeURIComponent(q);

          fetch(url, { method: 'GET', headers: { 'Accept': 'application/json' } })
            .then(res => res.json())
            .then(data => {
              if (data && data.status !== false && Array.isArray(data.data)) {
                renderProducts(data.data);
              } else {
                productsContainer.innerHTML = noResultHtml;
              }
            }).catch(err => {
              console.error('Search error', err);
              productsContainer.innerHTML = noResultHtml;
            });

        }, 300);
      });
    })();
  </script>

</body>

</html>