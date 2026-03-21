<?php
session_start();
require_once __DIR__ . '/inc/config.php';

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Products - Amit Dairy & Sweets</title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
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

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">
  <!-- SweetAlert2 CSS -->
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>



</head>

<body class="index-page">

  <?php include('inc/header.php');
  include_once('inc/contact_data.php');
  ?>

  <?php
  $subcategoryId = isset($_GET['subcategory_id']) ? (int) $_GET['subcategory_id'] : 0;
  $categoryId = isset($_GET['category_id']) ? (int) $_GET['category_id'] : 0;

  $params = [];

  $sql = "
    SELECT p.*, c.title AS category_name, s.title AS subcategory_name
    FROM products p
    LEFT JOIN categories c ON p.category_id = c.id
    LEFT JOIN subcategories s ON p.subcategory_id = s.id
    WHERE p.status = 1
";

  if ($subcategoryId > 0) {
    $sql .= " AND p.subcategory_id = ?";
    $params[] = $subcategoryId;
  } elseif ($categoryId > 0) {
    $sql .= " AND p.category_id = ?";
    $params[] = $categoryId;
  }

  $stmt = $conn->prepare($sql);
  $stmt->execute($params);
  $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

  $subcategoryName = '';
  $categoryName = '';

  if ($subcategoryId > 0) {
    $stmt = $conn->prepare("
        SELECT sc.title AS subcategory_title, c.title AS category_title
        FROM subcategories sc
        LEFT JOIN categories c ON sc.category_id = c.id
        WHERE sc.id = ?
    ");
    $stmt->execute([$subcategoryId]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
      $subcategoryName = $row['subcategory_title'];
      $categoryName = $row['category_title'];
    }
  }


  // Count total products in this subcategory
  $countSql = "SELECT COUNT(*) FROM products WHERE status = 1";
  $countParams = [];

  if ($subcategoryId > 0) {
    $countSql .= " AND subcategory_id = ?";
    $countParams[] = $subcategoryId;
  } elseif ($categoryId > 0) {
    $countSql .= " AND category_id = ?";
    $countParams[] = $categoryId;
  }

  $stmt = $conn->prepare($countSql);
  $stmt->execute($countParams);
  $totalProducts = $stmt->fetchColumn();

  // Banner image
  $productImage = '';

  $stmt = $conn->prepare("SELECT image FROM banners WHERE page_name = ?");
  $stmt->execute(['product']);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);

  if ($row && !empty($row['image'])) {
    $productImage = $base_url . "storage/" . $row['image'];
  } else {
    $productImage = $base_url . "assets/img/hero.png";
  }

  ?>



  <main class="main">
    <section class="product-bread" style="
  background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('<?= htmlspecialchars($productImage) ?>');
  background-size: cover;
  background-position: center;
  background-repeat: no-repeat;
  min-height: 512px; 
">

      <div class="container text-center py-1">
        <div class="d-flex justify-content-center align-items-center mb-3">
          <img src="assets/img/Vector.png" class="text-warning display-6 me-2" alt="">
          <h2 class="m-0"><?= htmlspecialchars($categoryName) ?> </h2>
          <img src="assets/img/Vector (1).png" class="text-warning display-6 me-4" alt="">
        </div>
        <!-- ✅ Breadcrumb -->
        <nav aria-label="breadcrumb" class="d-flex justify-content-center flex-column align-items-center">
          <ol class="breadcrumb bg-transparent mb-1">
            <li class="breadcrumb-item">
              <a href="index" class="breadcrumb-link <?= ($currentPage == 'index') ? 'active' : '' ?>">
                Home
              </a>
            </li>

            <!-- <li class="breadcrumb-item text-light fw-semibold">
              All Products
            </li> -->
          </ol>
          <?php if (!empty($subcategoryName)): ?>
            <li class="breadcrumb-item active text-light fw-semibold" aria-current="page">
              <?= htmlspecialchars($subcategoryName) ?>
            </li>
          <?php endif; ?>
          <!-- ✅ Subcategory Names: New line, centered -->
          <?php if (!empty($subcategories)): ?>
            <div class="d-flex flex-wrap justify-content-center gap-2">
              <?php foreach ($subcategories as $subcat): ?>
                <span class="badge bg-light text-dark px-3 py-2">
                  <?= htmlspecialchars($subcat['title']) ?>
                </span>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </nav>



        <h5 class="fw-bold mt-4 mb-5">(<?= $totalProducts ?> Products)</h5>

        <div class="row breadcrumb-list justify-content-center text-center gy-3">
          <div class="col-6 col-sm-3">
            <div class="icon-circle mb-3 mx-auto">
              <i class="bi bi-box-seam-fill text-white fs-4"></i>
            </div>
            <p class="fw-semibold">Shipping after 2 Days</p>
          </div>
          <div class="col-6 col-sm-3">
            <div class="icon-circle mb-3 mx-auto">
              <i class="bi bi-stopwatch-fill text-white fs-4"></i>
            </div>
            <p class="fw-semibold">15 Days Shelf Life</p>
          </div>
          <div class="col-6 col-sm-3">
            <div class="icon-circle mb-3 mx-auto">
              <i class="bi bi-clock-fill text-white fs-4"></i>
            </div>
            <p class="fw-semibold">On Time Delivery</p>
          </div>
          <div class="col-6 col-sm-3">
            <div class="icon-circle mb-3 mx-auto">
              <i class="bi bi-leaf-fill text-white fs-4"></i>
            </div>
            <p class="fw-semibold">No Preservatives</p>
          </div>
        </div>
      </div>
    </section>
    <style>
      /* 🔥 Compact & Premium Product Search Bar */
      .product-filter-bar {
        padding: 1rem 1.5rem;
        gap: 1rem;
      }

      .product-search-input {
        max-width: 420px;
        /* 🔥 width control */
        height: 46px;
        /* 🔥 compact height */
        font-size: 15px;
        padding: 0.55rem 1rem;
        border-radius: 12px;
        background: #fffde7;
        border: 1.8px solid #ffe066;
        color: #7a5a10;
        box-shadow: 0 3px 10px rgba(214, 182, 105, 0.15);
      }

      /* Placeholder softer */
      .product-search-input::placeholder {
        color: #b08a2a;
        font-size: 14px;
      }

      /* Focus effect */
      .product-search-input:focus {
        border-color: #d4b160;
        box-shadow: 0 0 0 0.15rem rgba(214, 182, 105, 0.25);
      }

      /* Filter dropdown match search */
      .product-filter-bar select {
        height: 46px;
        font-size: 14px;
        border-radius: 12px;
        padding: 0.45rem 1rem;
      }

      /* 📱 Mobile fix */
      @media (max-width: 576px) {
        .product-search-input {
          max-width: 100%;
        }
      }





      .breadcrumb-link {
        color: #ffffff;
        font-weight: 700;
        font-size: 22px;
        /* ye font size bada karega */
        text-decoration: none;
        padding: 6px 14px;
        border-radius: 20px;
        transition: all 0.3s ease;
      }

      .breadcrumb-link:hover {
        background: rgba(255, 255, 255, 0.25);
        color: #fff;
      }

      .breadcrumb-link.active {
        background: #d4b158;
        color: #000;
      }





      .tag-badge {
        position: absolute;
        top: 10px;
        right: 10px;
        z-index: 2;
        display: flex;
        flex-direction: column;
        align-items: flex-end;
        gap: 4px;
      }

      .tag {
        background-color: #D6B669;
        color: white;
        font-size: 12px;
        padding: 2px 8px;
        border-radius: 12px;
        white-space: nowrap;
      }

      /* Yellow luxury search/filter bar */
      .product-filter-bar {
        background: transparent !important;
        border: 2px solid #ffe066;
        border-radius: 18px;
        box-shadow: 0 4px 18px rgba(214, 182, 105, 0.10);
        padding: 1.2rem 2rem;
        margin-bottom: 2.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 1.5rem;
        align-items: center;
        justify-content: center;
      }

      .product-filter-bar input[type="text"] {
        border-radius: 14px;
        background: #fffde7;
        color: #b08a2a;
        font-weight: 500;
        border: 2px solid #ffe066;
        box-shadow: 0 4px 18px rgba(214, 182, 105, 0.10);
        transition: border-color 0.2s, box-shadow 0.2s;
        min-width: 260px;
      }

      .product-filter-bar input[type="text"]:focus {
        border-color: #d4b160;
        box-shadow: 0 0 0 0.2rem rgba(214, 182, 105, 0.25);
        background-color: #fffbe6;
      }

      .product-filter-bar select {
        min-width: 180px;
        background: #fffde7;
        color: #b08a2a;
        font-weight: 500;
        border: 2px solid #ffe066;
        border-radius: 10px;
        box-shadow: none;
        padding: 0.5rem 1.2rem;
        transition: border-color 0.2s;
      }

      .product-filter-bar select:focus {
        border-color: #d4b160;
        background: #fffbe6;
      }

      .product-card {
        border-radius: 22px;
        border: none;
        box-shadow: 0 8px 32px rgba(214, 182, 105, 0.13);
        transition: transform 0.2s, box-shadow 0.2s;
        background: linear-gradient(135deg, #fffbe6 0%, #fff3cd 100%);
        position: relative;
        overflow: hidden;
      }

      .product-card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 16px 48px rgba(214, 182, 105, 0.22);
        border-color: #ffe066;
      }

      .product-card .product-img {
        height: auto;
        object-fit: cover;
        border-radius: 10px;
        border-bottom: 3px solid #ffe066;
        background: #fffbe6;
        width: 100%;
      }

      .product-card .fw-semibold {
        color: #b08a2a;
        font-weight: 700;
        font-size: 1.1rem;
        letter-spacing: 0.5px;
      }

      .product-card .btn-cart {
        background: linear-gradient(90deg, #ffe066 0%, #d4b160 100%);
        color: #7a5a10;
        font-weight: 600;
        border: none;
        border-radius: 12px;
        padding: 0.6rem 1.5rem;
        box-shadow: 0 2px 8px rgba(214, 182, 105, 0.13);
        transition: background 0.2s, color 0.2s;
      }

      .product-card .btn-cart:hover {
        background: linear-gradient(90deg, #d4b160 0%, #ffe066 100%);
        color: #fff;
      }

      #noProductResult {
        color: #b08a2a !important;
        font-size: 1.1rem;
        background: #fffbe6;
        border-radius: 10px;
        border: 1.5px solid #ffe066;
        padding: 0.7rem 1.2rem;
        margin-bottom: 1.5rem;
        display: none;
      }

      /* 🌿 Refined Search & Filter Bar */
      .refined-filter {
        background: transparent;
        border: none;
        padding: 0;
        margin-top: 1.5rem;
      }

      /* Slim container */
      .refined-filter-inner {
        display: flex;
        gap: 14px;
        justify-content: center;
        align-items: center;
        padding: 12px 16px;
        background: transparent;
        /* 👈 change here */
        border-radius: 16px;
        box-shadow: none;
        /* 👈 shadow bhi hata diya */
        max-width: 720px;
        margin: auto;
      }

      /* 🔍 Search input */
      .product-search-input {
        flex: 1;
        height: 44px;
        font-size: 14.5px;
        border-radius: 12px;
        border: 1.5px solid #ffe066;
        /* matches the bar */
        padding: 0 14px 0 40px;
        background: transparent;
        color: #6b4f10;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='18' height='18' fill='%23c9a64d' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85zm-5.242.656a5 5 0 1 1 0-10 5 5 0 0 1 0 10z'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: 12px center;
      }

      .product-search-input {
        background: transparent;
        /* remove the white background */
        border: 1.5px solid #ffe066;
        /* optional: match the bar border */
        color: #6b4f10;
      }

      /* Focus */
      .product-search-input:focus {
        outline: none;
        border-color: #d4af66;
        box-shadow: 0 0 0 0.15rem rgba(212, 175, 102, 0.25);
      }

      /* 🧰 Filter dropdown */
      .refined-filter select {
        height: 44px;
        min-width: 160px;
        border-radius: 12px;
        border: 1.5px solid #f1d27a;
        background: #fffdf6;
        font-size: 14px;
        color: #6b4f10;
      }

      /* 📱 Mobile */
      @media (max-width: 576px) {
        .refined-filter-inner {
          flex-direction: column;
        }

        .refined-filter select {
          width: 100%;
        }
      }

      .contact-card {
        background: #fffdf6;
        border: 1.5px solid #ffe066;
        transition: transform 0.2s, box-shadow 0.2s;
      }

      .contact-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 6px 18px rgba(214, 182, 105, 0.2);
      }

      .contact-card i {
        min-width: 40px;
        text-align: center;
      }

      .contact-card h6 {
        font-size: 0.95rem;
        color: #b08a2a;
      }

      .contact-card small {
        font-size: 0.85rem;
        color: #6b4f10;
      }

      @media (max-width: 576px) {
        .contact-card {
          flex-direction: row !important;
          justify-content: flex-start;
        }

      }



      /* ✅ Pincode Check Styles */
      .pincode-check-container {
        background: #fdfaf0;
        border: 1px solid #d1a94a66;
        border-radius: 12px;
        padding: 15px;
        margin-bottom: 25px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
      }

      .pincode-input-group {
        display: flex;
        gap: 10px;
        margin-bottom: 8px;
      }

      .pincode-input {
        flex: 1;
        border: 1px solid #d1a94a;
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 14px;
        outline: none;
      }

      .pincode-input:focus {
        box-shadow: 0 0 0 2px rgba(209, 169, 74, 0.2);
      }

      .btn-check-pincode {
        background: #d1a94a;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 8px 20px;
        font-weight: 600;
        transition: all 0.3s ease;
      }

      .btn-check-pincode:hover {
        background: #b08a2a;
      }

      .pincode-status {
        font-size: 13px;
        margin-top: 5px;
        display: none;
      }

      .pincode-status.success {
        color: #198754;
        display: block;
      }

      .pincode-status.error {
        color: #dc3545;
        display: block;
      }
    </style>

    <section class="product-list section py-5">
      <div class="container">
        <!-- Section Heading and Description -->
        <div class="text-center mb-4">
          <h2 style="color: #d1ae5e; font-weight: 800; letter-spacing: 1px;">Browse Our Delicious Products</h2>
          <p style="color: #b08a2a; font-size: 1.1rem;">Find your favorite sweets and dairy items. Use the search and
            filter below to quickly discover the perfect treat!</p>
        </div>

        <!-- Search & Filter -->
        <div class="row mb-4 align-items-center">
          <div class="col-lg-7">
            <div class="product-filter-bar refined-filter">
              <div class="refined-filter-inner">

                <input type="text" id="productSearchInput" class="form-control product-search-input"
                  placeholder="🔍 Search products..." onkeyup="filterProducts()">

                <select class="form-select">
                  <option value="all" selected>Filter</option>
                  <option value="hot">Hot</option>
                  <option value="new_arrival">New Arrival</option>
                  <option value="featured">Featured</option>
                </select>

              </div>
            </div>
          </div>

          <div class="col-lg-5">
            <!-- ✅ Persistent Pincode Delivery Availability Check -->
            <div class="pincode-check-container shadow-sm">
              <label class="form-label fw-bold mb-2 small text-muted">Delivery Check</label>
              <div class="pincode-input-group">
                <input type="text" class="pincode-input" id="deliveryPincode" placeholder="Enter Pincode" maxlength="6"
                  value="<?= $_SESSION['delivery_pincode'] ?? '' ?>">
                <button type="button" class="btn-check-pincode" id="checkPincodeBtn">Check</button>
              </div>
              <div id="pincodeStatusMsg"
                class="pincode-status <?= isset($_SESSION['delivery_pincode']) ? 'success' : '' ?>">
                <?php if (isset($_SESSION['delivery_pincode'])): ?>
                  <i class="bi bi-check-circle-fill me-1"></i>Delivery available to <?= $_SESSION['delivery_pincode'] ?>
                <?php endif; ?>
              </div>
            </div>
          </div>
        </div>


        <!-- No result message -->
        <div id="noProductResult" class="text-center fw-semibold mb-4">
          No matching products found.
        </div>

        <!-- Product Grid -->
        <div class="row g-4" id="productGrid">
          <?php
          $isPincodeVerified = isset($_SESSION['delivery_pincode']) ? 'true' : 'false';
          $verifiedPincode = $_SESSION['delivery_pincode'] ?? '';
          ?>
          <script>
            window.isPincodeVerified = <?= $isPincodeVerified ?>;
            window.verifiedPincode = "<?= $verifiedPincode ?>";
          </script>

          <?php foreach ($products as $product): ?>
            <div class="col-md-4 product-wrapper" data-name="<?= strtolower($product['name']) ?>"
              data-tags="<?= strtolower($product['tags']) ?>">

              <div class="product-card position-relative h-100 d-flex flex-column">

                <!-- Tags -->
                <div class="tag-badge">
                  <?php
                  if (!empty($product['tags'])):
                    $tags = explode(',', $product['tags']);
                    foreach ($tags as $tag): ?>
                      <span class="tag"><?= htmlspecialchars(trim($tag)) ?></span>
                    <?php endforeach; endif; ?>
                </div>

                <!-- Image -->
                <a href="product-details?product_id=<?= htmlspecialchars($product['id']) ?>">
                  <?php
                  $productImg = !empty($product['product_image'])
                    ? $base_url . "storage/" . $product['product_image']
                    : $base_url . "assets/img/no-image.png";
                  ?>

                  <img src="<?= htmlspecialchars($productImg) ?>" alt="Product" class="product-img">
                </a>

                <!-- Card Body -->
                <div class="p-3 d-flex flex-column h-100">
                  <div>
                    <div class="d-flex justify-content-between align-items-center mb-1">
                      <h6 class="mb-0 fw-semibold"><?= htmlspecialchars($product['name']) ?></h6>
                      <div class="price-tag">
                        <del>₹ <?= htmlspecialchars($product['price']) ?></del>
                        <span class="fw-normal">/</span> ₹ <?= htmlspecialchars($product['discount_price']) ?>
                      </div>
                    </div>
                  </div>

                  <div class="mt-auto">
                    <div class="d-flex justify-content-between align-items-center mt-3">
                      <div class="qty-box d-flex align-items-center">
                        <button class="btn btn-sm p-0 border-0 minus-btn">−</button>
                        <input type="number" class="qty-val mx-2" value="<?= $product['min_order'] ?>"
                          min="<?= $product['min_order'] ?>" max="<?= $product['max_order'] ?>"
                          style="width: 40px; border: none; text-align: center;" data-min="<?= $product['min_order'] ?>"
                          data-max="<?= $product['max_order'] ?>">
                        <button class="btn btn-sm p-0 border-0 plus-btn">+</button>


                      </div>

                      <button class="btn btn-cart px-4 py-2 add-to-cart-btn" data-product-id="<?= $product['id']; ?>"
                        data-category-id="<?= $product['category_id']; ?>"
                        data-product-name="<?= htmlspecialchars($product['name']) ?>"
                        data-product-price="<?= htmlspecialchars($product['price']) ?>"
                        data-product-image="<?= htmlspecialchars($product['product_image']) ?>"
                        data-product-weight="<?= htmlspecialchars($product['weight']) ?>">
                        Add to Cart
                      </button>
                    </div>
                  </div>
                </div>

              </div>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <script>
      let currentFilter = 'all';

      function onDropdownFilter(select) {
        currentFilter = select.value;
        filterProducts();
      }

      function filterProducts() {
        const input = document.getElementById('productSearchInput').value.toLowerCase();
        const cards = document.querySelectorAll('.product-wrapper');
        let anyVisible = false;

        cards.forEach(card => {
          const name = card.getAttribute('data-name') || '';
          const tags = card.getAttribute('data-tags') || '';
          const matchesSearch = name.includes(input);
          const matchesTag = currentFilter === 'all' || tags.includes(currentFilter);

          if (matchesSearch && matchesTag) {
            card.style.display = '';
            anyVisible = true;
          } else {
            card.style.display = 'none';
          }
        });

        const noResult = document.getElementById('noProductResult');
        noResult.style.display = anyVisible ? 'none' : 'block';
      }
    </script>


    <!-- ✅ Box Selection Modal -->
    <div class="modal fade" id="boxSelectModal" tabindex="-1">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content p-2">
          <div id="box-options"></div>
        </div>
      </div>
    </div>

    <!-- ✅ Product Card Script -->
    <script>
      document.querySelectorAll('.product-card').forEach(function (card) {
        const minusBtn = card.querySelector('.minus-btn');
        const plusBtn = card.querySelector('.plus-btn');
        const qtyInput = card.querySelector('.qty-val');
        const addToCartBtn = card.querySelector('.add-to-cart-btn');
        const minOrder = parseInt(qtyInput.dataset.min) || 1;
        const maxOrder = parseInt(qtyInput.dataset.max) || 999;

        function updateButtonState() {
          let qty = parseInt(qtyInput.value) || minOrder;
          qtyInput.value = Math.max(minOrder, Math.min(maxOrder, qty));
          minusBtn.disabled = qty <= minOrder;
          plusBtn.disabled = qty >= maxOrder;
          addToCartBtn.disabled = qty < minOrder || qty > maxOrder;
        }

        minusBtn.addEventListener('click', () => {
          let qty = parseInt(qtyInput.value) || minOrder;
          qtyInput.value = Math.max(minOrder, qty - 1);
          updateButtonState();
        });


        plusBtn.addEventListener('click', () => {
          let qty = parseInt(qtyInput.value) || minOrder;
          qtyInput.value = Math.min(maxOrder, qty + 1);
          updateButtonState();
        });

        qtyInput.addEventListener('input', updateButtonState);
        updateButtonState();

        addToCartBtn.addEventListener('click', () => {
          const qty = parseInt(qtyInput.value) || 1;
          const productId = addToCartBtn.dataset.productId;
          const categoryId = addToCartBtn.dataset.categoryId;
          const productWeightStr = addToCartBtn.dataset.productWeight || '';
          const selectedType = parseFloat(productWeightStr.replace(/[^0-9.]/g, '')) || 0;

          if (!window.isPincodeVerified) {
            const pinModal = new bootstrap.Modal(document.getElementById('pincodeModal'));
            window.pendingCartAction = { productId, categoryId, qty };
            pinModal.show();
            return;
          }

          fetch('inc/fetch_boxes', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `category_id=${categoryId}`
          })
            .then(res => res.json())
            .then(boxes => {
              const boxOptions = document.getElementById('box-options');
              boxOptions.innerHTML = `
        <div class="text-center mb-1">
          <h5 class="fw-bold text-dark">Select a Sweet Box</h5>
          <p class="text-muted mb-2">Choose from our pre-made boxes or create your own custom box</p>
        </div>
        <div class="row g-3 justify-content-center">
          ${boxes.map(box => `
            <div class="col-md-3 col-sm-4 col-6">
              <div class="box-card text-center rounded border p-2 h-100" style="cursor: pointer; transition: all 0.3s ease;" data-box-id="${box.id}" data-box-name="${box.box_name}" data-box-price="${box.box_price}">
                <img src="<?= $base_url ?>storage/${box.box_image}" alt="${box.box_name}" class="img-fluid rounded mb-1" style="height: 60px; width: 60px; object-fit: cover; border-radius: 0;">
                <div class="box_title fw-semibold" title="${box.box_name}">${box.box_name}</div>
                <div class="box_price mt-1" style="background-color: #fef3c7; border-radius: 6px; padding: 4px 8px; display: inline-block; font-size: 12px;">₹ ${box.box_price}</div>
              </div>
            </div>
          `).join('')}
          <div class="col-md-3 col-sm-4 col-6">
            <div class="box-card text-center rounded border border-warning p-2 h-100" style="cursor: pointer; background: #fff8e1; transition: all 0.3s ease;" data-box-id="custom">
              <div class="d-flex align-items-center justify-content-center mb-2" style="height: 60px; background: #fffde7; border-radius: 8px;">
                <i class="bi bi-pencil-square text-warning fs-3"></i>
              </div>
              <div class="box_title text-warning fw-semibold">Custom Box</div>
              <div class="box_price text-muted" style="font-size: 12px;">Write your own</div>
            </div>
          </div>
        </div>
        <div class="text-center mt-2">
          <button id="confirmBoxBtn" class="btn btn-warning px-4 py-2 fw-semibold me-3" disabled>
            <i class="bi bi-cart-plus me-2"></i>Continue Shopping
          </button>
          <button id="skipBoxBtn" class="btn btn-outline-secondary px-4 py-2">
            <i class="bi bi-x-circle me-2"></i>Skip
          </button>
        </div>
      `;

              const modal = new bootstrap.Modal(document.getElementById('boxSelectModal'));
              modal.show();

              let selectedBoxId = null;
              let selectedBoxQty = 1;
              let customBoxText = '';
              let selectedBoxName = '';
              let selectedBoxPrice = 0;

              setTimeout(() => {
                document.querySelectorAll('.box-card').forEach(option => {
                  option.addEventListener('click', async () => {
                    // Remove previous selections
                    document.querySelectorAll('.box-card').forEach(o => {
                      o.classList.remove('border-primary', 'border-3', 'shadow');
                      o.style.transform = 'scale(1)';
                    });

                    // Highlight selected option
                    option.classList.add('border-primary', 'border-3', 'shadow');
                    option.style.transform = 'scale(1.05)';

                    selectedBoxId = option.dataset.boxId;
                    selectedBoxName = option.dataset.boxName || '';
                    selectedBoxPrice = parseFloat(option.dataset.boxPrice) || 0;

                    if (selectedBoxId === 'custom') {
                      // Show custom box modal
                      const boxModal = bootstrap.Modal.getInstance(document.getElementById('boxSelectModal'));
                      boxModal.hide();

                      setTimeout(() => {
                        const customModal = new bootstrap.Modal(document.getElementById('customBoxModal'));
                        customModal.show();

                        // Handle custom box form submission
                        document.getElementById('customBoxForm').onsubmit = (e) => {
                          e.preventDefault();
                          const customText = document.getElementById('customBoxText').value.trim();

                          if (customText) {
                            customBoxText = customText;
                            customModal.hide();

                            setTimeout(() => {
                              boxModal.show();
                              document.getElementById('confirmBoxBtn').disabled = false;
                              document.getElementById('confirmBoxBtn').innerHTML = '<i class="bi bi-cart-plus me-2"></i>Add to Cart';
                            }, 300);
                          }
                        };
                      }, 300);
                    } else {
                      // Show quantity modal for sweet boxes
                      const boxModal = bootstrap.Modal.getInstance(document.getElementById('boxSelectModal'));
                      boxModal.hide();

                      setTimeout(() => {
                        const qtyModal = new bootstrap.Modal(document.getElementById('sweetBoxQtyModal'));
                        qtyModal.show();

                        // Handle quantity form submission
                        document.getElementById('sweetBoxQtyForm').onsubmit = (e) => {
                          e.preventDefault();
                          const qty = parseInt(document.getElementById('sweetBoxQty').value);

                          if (qty > 0) {
                            selectedBoxQty = qty;
                            qtyModal.hide();

                            setTimeout(() => {
                              boxModal.show();
                              document.getElementById('confirmBoxBtn').disabled = false;
                              document.getElementById('confirmBoxBtn').innerHTML = '<i class="bi bi-cart-plus me-2"></i>Add to Cart';
                            }, 300);
                          }
                        };
                      }, 300);
                    }
                  });
                });

                document.getElementById('confirmBoxBtn').onclick = () => {
                  submitToCart(productId, qty, selectedBoxId, modal, customBoxText, selectedBoxQty, selectedBoxName, selectedBoxPrice, selectedType);
                };

                document.getElementById('skipBoxBtn').onclick = () => {
                  submitToCart(productId, qty, 'none', modal, '', 0, '', 0, selectedType);
                };
              }, 100);
            });
        });
      });

      function submitToCart(productId, qty, boxId, modal, customText = '', boxQty = 1, boxName = '', boxPrice = 0, selectedType = 0) {
        const payload = `product_id=${productId}&quantity=${qty}&box_id=${boxId}&custom_text=${encodeURIComponent(customText)}&box_qty=${boxQty}&box_name=${encodeURIComponent(boxName)}&box_price=${boxPrice}&selected_type=${selectedType}`;

        fetch('inc/add_to_cart', {
          method: 'POST',
          headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
          body: payload
        })
          .then(res => res.text())
          .then(data => {
            const trimmed = data.trim();
            if (trimmed === 'success') {
              Swal.fire({
                icon: 'success',
                title: '🎉 Product added to cart!',
                text: boxId === 'custom' ? 'Your custom box has been added!' : 'Product with sweet box added successfully!',
                toast: true,
                timer: 3000,
                position: 'top-end',
                showConfirmButton: false,
                didClose: () => location.reload()
              });
              modal.hide();
            } else if (trimmed === 'not_logged_in') {
              Swal.fire({
                icon: 'warning',
                title: 'Login Required',
                text: 'You need to be logged in to add items to your cart.',
                showCancelButton: true,
                showDenyButton: true,
                confirmButtonText: 'Login Now',
                denyButtonText: 'Use as Guest'
              }).then(result => {
                if (result.isConfirmed) {
                  window.location.href = 'login';
                } else if (result.isDenied) {
                  fetch('inc/add_to_cart', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                    body: `${payload}&as_guest=1`
                  })
                    .then(res => res.text())
                    .then(guestData => {
                      const guestTrimmed = guestData.trim();
                      if (guestTrimmed === 'success') {
                        Swal.fire({
                          icon: 'success',
                          title: 'Added to cart as guest!',
                          text: boxId === 'custom' ? 'Your custom box has been added!' : 'Product with sweet box added successfully!',
                          toast: true,
                          timer: 3000,
                          position: 'top-end',
                          showConfirmButton: false,
                          didClose: () => location.reload()
                        });
                        modal.hide();
                      } else {
                        Swal.fire({ icon: 'error', title: 'Oops...', text: guestTrimmed });
                      }
                    });
                }
              });
            } else {
              Swal.fire({ icon: 'error', title: 'Oops...', text: trimmed });
            }
          });
      }
    </script>


    <!-- Enhanced Box Selection Modal -->
    <div class="modal fade" id="boxSelectModal" tabindex="-1" aria-labelledby="boxSelectModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
          <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-box-seam me-2"></i>
              Choose Your Sweet Box
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-2" id="box-options">
            <!-- Box options will be injected here -->
          </div>
        </div>
      </div>
    </div>

    <!-- Custom Box Modal -->
    <div class="modal fade" id="customBoxModal" tabindex="-1" aria-labelledby="customBoxModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
          <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-pencil-square me-2"></i>
              Customize Your Box
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <form id="customBoxForm">
              <div class="mb-3">
                <label class="form-label fw-semibold">Describe your custom box preferences:</label>
                <textarea class="form-control" id="customBoxText" rows="4"
                  placeholder="E.g. 4 ladoos, 2 barfis, sugar-free if possible, special packaging for gift..."
                  maxlength="250" required></textarea>
                <div class="form-text text-muted">
                  <small>Maximum 250 characters</small>
                </div>
              </div>
              <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning fw-semibold">Save Custom Box</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>

    <!-- Sweet Box Quantity Modal -->
    <div class="modal fade" id="sweetBoxQtyModal" tabindex="-1" aria-labelledby="sweetBoxQtyModalLabel"
      aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
          <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title fw-bold">
              <i class="bi bi-box-seam me-2"></i>
              Sweet Box Quantity
            </h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <form id="sweetBoxQtyForm">
              <div class="mb-3">
                <label class="form-label fw-semibold">How many boxes do you need?</label>
                <input type="number" class="form-control" id="sweetBoxQty" min="1" value="1" required>
              </div>
              <div class="d-flex gap-2 justify-content-end">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-warning fw-semibold">Confirm Quantity</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
    </section>

    <?php


    $stmt = $conn->query("SELECT customer_name AS name, customer_image AS image, rating, testimonial AS comment FROM testimonials WHERE is_active = 1 ORDER BY sort_order ASC, id DESC");
    $testimonials = $stmt->fetchAll(PDO::FETCH_ASSOC);
    ?>



    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section">

      <!-- Section Title -->
      <div class="container section-title-2" data-aos="fade-up">
        <h2 style="text-align: center; color: #D6B669;">Testimonials</h2>
        <p style="text-align: center;">Necessitatibus eius consequatur ex aliquid fuga eum quidem sint consectetur velit
        </p>
      </div><!-- End Section Title -->

      <div class="container" data-aos="fade-up" data-aos-delay="100">

        <div class="swiper init-swiper">
          <script type="application/json" class="swiper-config">
              {
                "loop": true,
                "speed": 600,
                "autoplay": {
                  "delay": 5000
                },
                "slidesPerView": "auto",
                "pagination": {
                  "el": ".swiper-pagination",
                  "type": "bullets",
                  "clickable": true
                },
                "breakpoints": {
                  "320": {
                    "slidesPerView": 1,
                    "spaceBetween": 40
                  },
                  "1200": {
                    "slidesPerView": 3,
                    "spaceBetween": 10
                  }
                }
              }
            </script>
          <div class="swiper-wrapper">

            <?php foreach ($testimonials as $testimonial): ?>
              <div class="swiper-slide">
                <div class="testimonial-item">
                  <p>
                    <span><?= htmlspecialchars($testimonial['comment']) ?></span>
                  </p>

                  <div class="d-flex align-items-center">
                    <!-- Image -->
                    <?php
                    $testimonialImg = !empty($testimonial['image'])
                      ? $base_url . "storage/" . $testimonial['image']
                      : $base_url . "assets/img/no-image.png";
                    ?>

                    <img src="<?= htmlspecialchars($testimonialImg) ?>" class="testimonial-img"
                      alt="<?= htmlspecialchars($testimonial['name']) ?>">

                    <!-- Name and rating -->
                    <div>
                      <h3><?= htmlspecialchars($testimonial['name']) ?></h3>
                      <div class="stars d-flex align-items-center gap-1">
                        <i class="bi bi-star-fill text-warning"></i>
                        <h5 class="mb-0"><?= number_format($testimonial['rating'], 1) ?></h5>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>

          </div>
        </div>

      </div>

    </section><!-- /Testimonials Section -->

    <section class="contact section py-5" style="background: #fff8e1;">
      <div class="container">
        <div class="row align-items-center">

          <!-- Left Column: Contact Info -->
          <div class="col-lg-6 mb-4 mb-lg-0">
            <h2 class="fw-bold text-warning mb-3">Get in Touch with Amit Dairy & Sweets</h2>
            <p class="text-dark mb-4" style="font-size: 1.05rem;">
              At Amit Dairy & Sweets, we are committed to serving fresh, pure, and delicious dairy products every day.
              Reach out to us for orders, queries, or special requests!
            </p>

            <div class="row g-3">
              <div class="col-12">
                <div class="contact-card d-flex align-items-center p-3 rounded shadow-sm">
                  <i class="bi bi-house-fill text-warning fs-3 me-3"></i>
                  <div>
                    <h6 class="mb-0 fw-semibold">Shop Address</h6>
                    <small class="text-muted"><?= htmlspecialchars($contact['address']) ?></small>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="contact-card d-flex align-items-center p-3 rounded shadow-sm">
                  <i class="bi bi-telephone-fill text-warning fs-3 me-3"></i>
                  <div>
                    <h6 class="mb-0 fw-semibold">Phone Number</h6>
                    <small class="text-muted"><?= htmlspecialchars($contact['phone']) ?></small>
                  </div>
                </div>
              </div>

              <div class="col-12">
                <div class="contact-card d-flex align-items-center p-3 rounded shadow-sm">
                  <i class="bi bi-envelope-fill text-warning fs-3 me-3"></i>
                  <div>
                    <h6 class="mb-0 fw-semibold">Email Address</h6>
                    <small class="text-muted"><?= htmlspecialchars($contact['email']) ?></small>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Right Column: Image / CTA -->
          <div class="col-lg-6 text-center">
            <img src="assets/img/contact.png" alt="Contact Banner" class="img-fluid shadow-sm"
              style="max-width: 600px; height: auto;">
          </div>

        </div>
      </div>
    </section>



  </main>

  <!-- ✅ Pincode Modal -->
  <div class="modal fade" id="pincodeModal" tabindex="-1" aria-labelledby="pincodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow-lg rounded-4 border-0">
        <form id="pincodeForm" class="needs-validation" novalidate>
          <div class="modal-header text-white rounded-top-4" style="background-color: #D6B669;">
            <h5 class="modal-title mx-auto" id="pincodeModalLabel">🚚 Delivery Check</h5>
            <button type="button" class="btn-close btn-close-white ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <p class="text-center mb-3 text-muted">Please enter your 6-digit pincode to check delivery availability in
              your area.</p>
            <div class="mb-3">
              <input type="text" class="form-control form-control-lg text-center fw-semibold border-primary shadow-sm"
                id="pincodeInput" placeholder="e.g. 110001" required maxlength="6" pattern="\d{6}">
              <div class="invalid-feedback text-center">
                Please enter a valid 6-digit pincode.
              </div>
            </div>
          </div>
          <div class="modal-footer px-4 pb-4 pt-0 border-0">
            <button type="submit" class="btn  w-100 btn-lg rounded-pill shadow-sm"
              style="background-color: #D6B669;">Check Availability</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      // ✅ Persistent Pincode Check Logic
      const checkBtn = document.getElementById('checkPincodeBtn');
      const deliveryPincodeInput = document.getElementById('deliveryPincode');
      const statusMsg = document.getElementById('pincodeStatusMsg');

      if (checkBtn && deliveryPincodeInput && statusMsg) {
        checkBtn.addEventListener('click', function () {
          const pincode = deliveryPincodeInput.value.trim();

          if (!pincode || pincode.length !== 6 || isNaN(pincode)) {
            statusMsg.innerHTML = '<i class="bi bi-exclamation-triangle-fill me-1"></i>Invalid pincode';
            statusMsg.className = 'pincode-status error';
            return;
          }

          checkBtn.disabled = true;
          checkBtn.innerHTML = '<span class="spinner-border spinner-border-sm"></span>';

          const formData = new FormData();
          formData.append('pincode', pincode);

          fetch('inc/verify_pincode', {
            method: 'POST',
            body: formData
          })
            .then(res => res.json())
            .then(data => {
              checkBtn.disabled = false;
              checkBtn.innerHTML = 'Check';

              if (data.status) {
                statusMsg.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i>' + data.message;
                statusMsg.className = 'pincode-status success';
                window.isPincodeVerified = true;
                window.verifiedPincode = pincode;

                // If there was a pending modal open, we might want to hide it, but it's fine
              } else {
                statusMsg.innerHTML = '<i class="bi bi-x-circle-fill me-1"></i>' + data.message;
                statusMsg.className = 'pincode-status error';
                window.isPincodeVerified = false;
              }
            })
            .catch(err => {
              checkBtn.disabled = false;
              checkBtn.innerHTML = 'Check';
              console.error('Pincode check error:', err);
            });
        });
      }

      const modalEl = document.getElementById('pincodeModal');
      const pincodeInput = document.getElementById('pincodeInput');
      const pincodeForm = document.getElementById('pincodeForm');

      if (pincodeForm) {
        pincodeForm.addEventListener('submit', function (e) {
          e.preventDefault();
          const pin = pincodeInput.value.trim();

          if (!/^\d{6}$/.test(pin)) {
            pincodeInput.classList.add('is-invalid');
            return;
          }

          pincodeInput.classList.remove('is-invalid');

          const formData = new FormData();
          formData.append('pincode', pin);

          fetch('inc/verify_pincode', {
            method: 'POST',
            body: formData
          })
            .then(res => res.json())
            .then(data => {
              if (data.status) {
                window.isPincodeVerified = true;
                window.verifiedPincode = pin;
                bootstrap.Modal.getInstance(modalEl).hide();

                Swal.fire({
                  icon: 'success',
                  title: 'Available!',
                  text: 'Delivery is available to ' + pin,
                  toast: true,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 3000
                });

                if (window.pendingCartAction) {
                  const { productId, categoryId, qty } = window.pendingCartAction;
                  triggerBoxSelection(productId, categoryId, qty);
                  window.pendingCartAction = null;
                }
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Oops!',
                  text: data.message || 'We do not deliver to this pincode.',
                  confirmButtonColor: '#d33'
                });
              }
            })
            .catch(err => {
              console.error('Error:', err);
              Swal.fire({
                icon: 'error',
                title: 'Error',
                text: 'Something went wrong while checking the pincode.',
                confirmButtonColor: '#d33'
              });
            });
        });

        pincodeInput.addEventListener('input', () => {
          pincodeInput.classList.remove('is-invalid');
        });
      }
    });

    function triggerBoxSelection(productId, categoryId, qty) {
      fetch('inc/fetch_boxes', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `category_id=${categoryId}`
      })
        .then(res => res.json())
        .then(boxes => {
          const boxOptions = document.getElementById('box-options');
          boxOptions.innerHTML = `
          <div class="text-center mb-1">
            <h5 class="fw-bold text-dark">Select a Sweet Box</h5>
            <p class="text-muted mb-2">Choose from our pre-made boxes or create your own custom box</p>
          </div>
          <div class="row g-3 justify-content-center">
            ${boxes.map(box => `
              <div class="col-md-3 col-sm-4 col-6">
                <div class="box-card text-center rounded border p-2 h-100" style="cursor: pointer;" data-box-id="${box.id}" data-box-name="${box.box_name}" data-box-price="${box.box_price}">
                  <img src="storage/${box.box_image}" class="img-fluid rounded mb-1" style="height: 60px; width: 60px; object-fit: cover;">
                  <div class="box_title fw-semibold">${box.box_name}</div>
                  <div class="box_price mt-1">₹ ${box.box_price}</div>
                </div>
              </div>
            `).join('')}
            <div class="col-md-3 col-sm-4 col-6">
              <div class="box-card text-center rounded border border-warning p-2 h-100" style="cursor: pointer; background: #fff8e1;" data-box-id="custom">
                <div class="d-flex align-items-center justify-content-center mb-2" style="height: 60px; background: #fffde7;">
                  <i class="bi bi-pencil-square text-warning fs-3"></i>
                </div>
                <div class="box_title text-warning fw-semibold">Custom Box</div>
              </div>
            </div>
          </div>
          <div class="text-center mt-2">
            <button id="confirmBoxBtn" class="btn btn-warning px-4 py-2 fw-semibold me-3" disabled>Add to Cart</button>
            <button id="skipBoxBtn" class="btn btn-outline-secondary px-4 py-2">Skip</button>
          </div>
        `;
          const modal = new bootstrap.Modal(document.getElementById('boxSelectModal'));
          modal.show();

          let selectedBoxId = null;
          let selectedBoxQty = 1;
          let customBoxText = '';
          let selectedBoxName = '';
          let selectedBoxPrice = 0;

          document.querySelectorAll('.box-card').forEach(option => {
            option.addEventListener('click', () => {
              document.querySelectorAll('.box-card').forEach(o => o.classList.remove('border-primary', 'shadow'));
              option.classList.add('border-primary', 'shadow');
              selectedBoxId = option.dataset.boxId;
              selectedBoxName = option.dataset.boxName || '';
              selectedBoxPrice = parseFloat(option.dataset.boxPrice) || 0;
              document.getElementById('confirmBoxBtn').disabled = false;
            });
          });

          document.getElementById('confirmBoxBtn').onclick = () => {
            submitToCart(productId, qty, selectedBoxId, modal, customBoxText, selectedBoxQty, selectedBoxName, selectedBoxPrice);
          };
          document.getElementById('skipBoxBtn').onclick = () => {
            submitToCart(productId, qty, 'none', modal);
          };
        });
    }
  </script>

  <?php include('inc/footer.php'); ?>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>

  <!-- Main JS File -->
  <script src="assets/js/main.js"></script>

</body>

</html>