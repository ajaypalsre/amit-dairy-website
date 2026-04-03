<?php
session_start();

require_once __DIR__ . '/inc/config.php';
require_once 'inc/db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>
    <?= htmlspecialchars($product['name'] ?? 'Product Details') ?> - Amit Dairy & Sweets
  </title>

  <!-- Favicons -->
  <link href="assets/img/logo.webp" rel="icon">
  <link href="assets/img/logo.webp" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Roboto:wght@100;300;400;500;700;900&family=Montserrat:wght@100;200;300;400;500;600;700;800;900&family=Raleway:wght@100;200;300;400;500;600;700;800;900&display=swap"
    rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet" />

  <!-- SweetAlert2 JS -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Main CSS File -->
  <link href="assets/css/main.css" rel="stylesheet">

  <style>
    /* Your existing styles here - copy from your code */
    .wishlist-active {
      color: red !important;
    }

    .wishlist-btn {
      cursor: pointer;
      transition: 0.18s ease;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background-color: #ffffff !important; /* force white background */
      width: 44px;
      height: 44px;
      padding: 0; /* use fixed size to keep perfect circle */
      border-radius: 50%; /* circle */
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
      -webkit-backdrop-filter: blur(2px);
      backdrop-filter: blur(2px);
      z-index: 6; /* sit above image */
    }

    .wishlist-btn .bi {
      color: #111 !important; /* dark icon for contrast on light bg */
      font-size: 1.15rem;
      line-height: 1;
    }

    .wishlist-btn .bi.text-danger {
      color: #d9534f !important; /* keep red when active */
    }

    .wishlist-btn.active {
      color: red;
    }

    .wishlist-btn.active i {
      color: red;
    }

    .btn-save {
      border: 1px solid #D6B669;
      background-color: transparent;
      color: #000;
      transition: all 0.2s ease-in-out;
      padding: 0.5rem 1rem;
      cursor: pointer;
      border-radius: 10px;
    }

    .btn-check:checked+.btn-save {
      background-color: #d4b160;
      color: #fff;
      border-color: #d4b160;
    }

    .btn-save:hover {
      background-color: #f5e6c9;
    }

    .form-control {
      background-color: #f8f9fa;
      border: 1px solid #e9ecef;
      border-radius: 8px;
      padding: 12px 15px;
      transition: all 0.3s ease;
    }

    .form-control:focus {
      background-color: white;
      border-color: #d1a94a;
      box-shadow: 0 0 0 4px rgba(209, 169, 74, 0.15); /* Slightly softer box shadow */
      outline: none;
    }

    .box-card {
      transition: all 0.3s ease;
      border: 2px solid #e9ecef;
    }

    .box-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 8px 25px rgba(209, 169, 74, 0.15);
      border-color: #d1a94a;
    }

    .box-card.selected {
      border-color: #d1a94a;
      background: linear-gradient(135deg, #fff8e1 0%, #fff3cd 100%);
      box-shadow: 0 8px 25px rgba(209, 169, 74, 0.2);
      transform: translateY(-5px);
    }

    .box-card img {
      transition: all 0.3s ease;
    }

    .box-card:hover img {
      transform: scale(1.05);
    }

    .modal-content {
      border: none;
      box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    }

    .modal-header {
      background: linear-gradient(135deg, #d1a94a 0%, #c19a3a 100%);
      color: white;
      border-bottom: none;
    }

    .btn-warning {
      background: linear-gradient(135deg, #d1a94a 0%, #c19a3a 100%);
      border: none;
      box-shadow: 0 4px 15px rgba(209, 169, 74, 0.3);
      transition: all 0.3s ease;
    }

    .btn-warning:hover {
      background: linear-gradient(135deg, #c19a3a 0%, #b08a2a 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(209, 169, 74, 0.4);
    }

    .buy-now-btn {
      cursor: pointer !important;
      pointer-events: auto !important;
      position: relative !important;
      z-index: 1 !important;
    }

    .payment-methods {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .payment-option {
      position: relative;
    }

    .payment-method-card {
      display: flex;
      align-items: center;
      gap: 15px;
      padding: 15px;
      border: 2px solid #e9ecef;
      border-radius: 10px;
      cursor: pointer;
      transition: all 0.3s ease;
      background: white;
    }

    .payment-method-card:hover {
      border-color: #d1a94a;
      background-color: #fff8e1;
    }

    .btn-check:checked+.payment-method-card {
      border-color: #d1a94a;
      background-color: #fff8e1;
      box-shadow: 0 0 0 0.2rem rgba(209, 169, 74, 0.25);
    }

    .payment-icon {
      width: 50px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #f8f9fa;
      border-radius: 10px;
      font-size: 1.5rem;
    }

    .payment-details {
      flex: 1;
    }

    .payment-name {
      font-weight: 600;
      color: #333;
      margin-bottom: 2px;
    }

    .payment-desc {
      font-size: 0.85rem;
      color: #666;
    }

    .payment-fee {
      font-weight: 600;
      color: #d1a94a;
      font-size: 1.1rem;
    }

    /* Modal z-index fix */
    .modal {
      z-index: 1050 !important;
    }

    .modal-backdrop {
      z-index: 1040 !important;
    }

    .modal-dialog {
      margin-top: 80px !important;
      z-index: 1055 !important;
    }

    @media (max-width: 768px) {
      .modal-dialog {
        margin-top: 60px !important;
      }
    }

    /* Ensure modal is above header */
    header,
    .header {
      z-index: 1030 !important;
    }
    /* Checkout modal placeholder color */
    #buyNowCheckoutModal .form-control::placeholder,
    #buyNowCheckoutModal input::placeholder,
    #buyNowCheckoutModal textarea::placeholder {
      color: #abb3bc !important;
      opacity: 1 !important;
    }
    #buyNowCheckoutModal .form-control:-ms-input-placeholder { color: #abb3bc !important; }
    #buyNowCheckoutModal .form-control::-ms-input-placeholder { color: #abb3bc !important; }
    /* Show placeholder color when select is empty (invalid), keep dropdown options normal */
    #buyNowCheckoutModal select.form-control {
      color: #333 !important;
    }
    #buyNowCheckoutModal select.form-control:invalid {
      color: #abb3bc !important;
    }
    #buyNowCheckoutModal select.form-control option {
      color: #333 !important;
    }
    /* Zepto-style thumbnail gallery */
    .product-gallery-wrapper {
      display: flex;
      gap: 16px;
      align-items: flex-start;
    }

    .product-thumbnails {
      display: flex;
      flex-direction: column;
      gap: 10px;
      max-height: 500px;
      overflow-y: auto;
      scrollbar-width: none;
      -ms-overflow-style: none;
      position: relative;
      min-width: 80px;
    }

    .product-thumbnails::-webkit-scrollbar {
      display: none;
    }

    .thumbnails-track {
      display: flex;
      flex-direction: column;
      gap: 10px;
    }

    .thumb-item {
      width: 70px;
      height: 70px;
      border-radius: 10px;
      overflow: hidden;
      border: 2px solid #e9ecef;
      cursor: pointer;
      flex-shrink: 0;
      transition: all 0.2s ease;
      background: #f8f9fa;
    }

    .thumb-item img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      display: block;
    }

    .thumb-item.active {
      border-color: #d1a94a;
      box-shadow: 0 0 0 2px rgba(209, 169, 74, 0.3);
      transform: scale(0.95);
    }

    .thumb-nav-btn {
      display: none !important; /* Removed as per user request */
    }

    .product-main-image-wrap {
      flex: 1;
      min-width: 0;
    }

    .product-main-image-wrap .product-image {
      position: relative;
      width: 100%;
      height: 500px; /* Fixed height for desktop */
      background: #fff;
      border-radius: 15px;
      border: 1px solid #f0f0f0;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(0,0,0,0.05);
      padding: 0 !important;
      margin: 0 !important;
    }

    .product-main-image-wrap .product-image img {
      position: absolute;
      top: 0;
      left: 0;
      width: 100% !important;
      height: 100% !important;
      object-fit: cover !important;
      object-position: center;
      transition: opacity 0.25s ease;
      max-width: none !important;
      max-height: none !important;
      padding: 0 !important;
      margin: 0 !important;
    }

    @media (max-width: 576px) {
      .product-gallery-wrapper {
        flex-direction: column-reverse;
      }
      .product-thumbnails {
        flex-direction: row;
        max-height: none;
        max-width: 100%;
        overflow: hidden;
        min-width: auto;
      }
      .thumbnails-track {
        flex-direction: row;
      }
      .thumb-nav-btn {
        width: 28px;
        height: 70px;
      }
      .thumb-item {
        width: 60px;
        height: 60px;
      }
      .product-main-image-wrap .product-image {
        height: auto;
        aspect-ratio: 1 / 1;
      }
    }

    /* Hide numeric spin buttons/arrows */
    input[type=number]::-webkit-inner-spin-button, 
    input[type=number]::-webkit-outer-spin-button { 
      -webkit-appearance: none; 
      margin: 0; 
    }
    input[type=number] {
      -moz-appearance: textfield;
    }
  </style>

  <script>
    window.productWeightType = <?= isset($product['weight_type']) ? json_encode(strtolower($product['weight_type'])) : 'null' ?>;
  </script>
</head>

<body class="index-page">

  <?php
  include('inc/header.php');
  include_once('inc/contact_data.php');

  require_once 'inc/db.php';

  $productId = isset($_GET['product_id']) ? (int) $_GET['product_id'] : 0;
  if ($productId <= 0) {
    die("Invalid product ID.");
  }

  try {
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
      die("Product not found.");
    }

    $categoryName = 'Unknown';
    if (!empty($product['category_id'])) {
      $catStmt = $conn->prepare("SELECT name FROM categories WHERE id = ?");
      $catStmt->execute([$product['category_id']]);
      $category = $catStmt->fetch(PDO::FETCH_ASSOC);
      if ($category) {
        $categoryName = $category['name'];
      }
    }
  } catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
  }

  $receiver_name = '';
  $receiver_phone = '';
  if (isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $stmt = $conn->prepare("SELECT full_name, phone FROM users WHERE id = :id");
    $stmt->execute(['id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) {
      $receiver_name = $user['full_name'];
      $receiver_phone = $user['phone'];
    }
  }

  // Fetch blocked dates
  $blockedDates = [];
  $stmt = $conn->query("SELECT DISTINCT blocked_date FROM blocked_slots");
  while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $blockedDates[] = $row['blocked_date'];
  }

  // Fetch time slots
  $timeSlots = $conn->query("SELECT DISTINCT start_time, end_time FROM blocked_slots WHERE start_time IS NOT NULL AND end_time IS NOT NULL ORDER BY start_time")->fetchAll(PDO::FETCH_ASSOC);

  // 🟢 Fetch Payment Slabs for Buy Now modal
  $stmt = $conn->query("SELECT min_km, max_km, advance_percentage FROM payment_slabs WHERE status = 1");
  $paymentSlabs = $stmt->fetchAll(PDO::FETCH_ASSOC);
  ?>

  <main class="main">
    <section class="product-details section">
      <div class="container">
        <div class="row align-items-center">
          <div class="col-lg-6 mb-4 mb-lg-0">
            <?php
              $subImagesArr = [];
              if (!empty($product['sub_images'])) {
                $subImagesArr = json_decode($product['sub_images'], true) ?: [];
              }
              // Resolve paths from Laravel storage
              $allImages = array_map(fn($p) => $base_url . 'storage/' . $p, array_merge([$product['product_image']], $subImagesArr));
            ?>

            <div class="product-gallery-wrapper">
              <?php if (count($allImages) > 1): ?>
              <!-- Vertical thumbnail sidebar -->
              <div class="product-thumbnails" id="productThumbSidebar">
                <div class="thumbnails-track" id="thumbTrack">
                  <?php foreach ($allImages as $idx => $imgUrl): ?>
                    <div class="thumb-item <?= $idx === 0 ? 'active' : '' ?>" 
                         onclick="switchMainImage(this, '<?= htmlspecialchars($imgUrl) ?>')"
                         data-src="<?= htmlspecialchars($imgUrl) ?>">
                      <img src="<?= htmlspecialchars($imgUrl) ?>" alt="Product view <?= $idx + 1 ?>" loading="lazy">
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
              <?php endif; ?>

              <!-- Main image -->
              <div class="product-main-image-wrap">
                <div class="product-image position-relative">
                  <img id="mainProductImage" src="<?= htmlspecialchars($allImages[0]) ?>"
                    alt="<?= htmlspecialchars($product['name']) ?>">

                  <form method="post" action="inc/add_to_wishlist" class="wishlist-form position-absolute"
                    style="top: 5px; left: 5px; margin: 0;">
                    <input type="hidden" name="product_id" value="<?= $product['id'] ?>">
                    <?php $inWishlist = isset($_SESSION['wishlist'][$product['id']]); ?>
                    <button type="submit" class="btn p-0 border-0 bg-transparent wishlist-btn" title="Add to Wishlist"
                      data-id="<?= $product['id'] ?>">
                      <i class="bi <?= $inWishlist ? 'bi-heart-fill text-danger' : 'bi-heart text-black' ?> fs-3"></i>
                    </button>
                  </form>
                </div>
              </div>
            </div>
          </div>

          <div class="col-lg-6">
            <div class="product-info">
              <h2>
                <?= htmlspecialchars($product['name']) ?>
              </h2>
              <div class="product-spec mb-3">
                <h4>Product Code:
                  <?= htmlspecialchars($product['product_code']) ?>
                </h4>
                <h4>Price: <del class="original-price">₹
                    <?= htmlspecialchars($product['price']) ?>
                  </del></h4>
                <h4>Discounted Price: ₹<span class="dynamic-price">
                    <?= htmlspecialchars($product['discount_price']) ?>
                  </span></h4>
                <h4>Quantity:
                  <?= htmlspecialchars($product['weight']) ?>
                  <?= !empty($product['weight_type']) ? ' (' . htmlspecialchars($product['weight_type']) . ')' : '' ?>
                </h4>
                <h4>Category:
                  <?= htmlspecialchars($categoryName) ?>
                </h4>
              </div>
              <p>
                <?= nl2br(htmlspecialchars($product['description'])) ?>
              </p>

              <div class="d-flex align-items-start mb-3 gap-3 flex-wrap">
                <div class="qty-box d-flex align-items-center">
                  <button class="btn btn-sm p-0 border-0 minus-btn">−</button>
                  <input type="number" name="sweetBoxQty" class="qty-val mx-2" value="1" min="1" max="99"
                    style="width: 40px; border: none; text-align: center;" data-min="1" data-max="99" readonly>
                  <button class="btn btn-sm p-0 border-0 plus-btn">+</button>
                </div>

                <?php if (!empty($product['types'])):
                  $typesArr = json_decode($product['types'], true);
                  if (!is_array($typesArr))
                    $typesArr = [];
                  ?>
                  <div class="type-box d-flex align-items-center">
                    <select class="form-select form-select-sm type-select"
                      style="width: 140px; height: 32px; padding: 2px 6px; font-size: 0.875rem;">
                      <?php foreach ($typesArr as $type): ?>
                        <option value="<?= (int) $type ?>">
                          <?= (int) $type ?> gram
                          <?= ((int) $type == 1000) ? ' (1kg)' : '' ?>
                        </option>
                      <?php endforeach; ?>
                    </select>
                  </div>
                <?php endif; ?>
              </div>

              <div class="container d-flex gap-4 mt-4 px-0">
                <button class="btn-heritage btn-primary add-to-cart-btn" data-product-id="<?= $product['id']; ?>"
                  data-category-id="<?= $product['category_id']; ?>"
                  data-product-discount-price="<?= htmlspecialchars($product['discount_price']) ?>"
                  data-product-weight="<?= htmlspecialchars($product['weight']) ?>">
                  <i class="bi bi-cart-plus me-2"></i>Add to Cart
                </button>

                <button type="button" class="btn-heritage btn-success buy-now-btn"
                  data-product-id="<?= $product['id']; ?>" data-category-id="<?= $product['category_id']; ?>"
                  data-product-discount-price="<?= htmlspecialchars($product['discount_price']) ?>"
                  data-product-weight="<?= htmlspecialchars($product['weight']) ?>">
                  <i class="bi bi-lightning me-2"></i>Buy Now
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Modals -->
    <div class="modal fade" id="boxSelectModal" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow rounded-4">
          <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title fw-bold"><i class="bi bi-box-seam me-2"></i>Choose Your Sweet Box</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4" id="box-options"></div>
        </div>
      </div>
    </div>

    <div class="modal fade" id="customBoxModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
          <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Customize Your Box</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <form id="customBoxForm">
              <div class="mb-3">
                <label class="form-label fw-semibold">If you want any custom text on box:</label>
                <textarea class="form-control" id="customBoxText" rows="4" maxlength="250" required></textarea>
                <div class="form-text text-muted"><small>Maximum 250 characters</small></div>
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

    <!-- Sweet Box Quantity Modal - UPDATED with manual input -->
    <div class="modal fade" id="sweetBoxQtyModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
          <div class="modal-header bg-warning text-dark">
            <h5 class="modal-title fw-bold"><i class="bi bi-box-seam me-2"></i>Sweet Box Quantity</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <form id="sweetBoxQtyForm">
              <div class="mb-3">
                <label class="form-label fw-semibold">How many boxes do you need?</label>
                <input type="number" class="form-control" id="sweetBoxQty" min="1" value="1" required
                  style="background-color: white; border: 2px solid #d1a94a; padding: 10px; font-size: 16px;">
                <small class="text-muted">You can type directly or use + / - buttons</small>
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

    <!-- BUY NOW CHECKOUT MODAL (CART PAGE STYLE) -->
    <div class="modal fade" id="buyNowCheckoutModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <form id="buyNowPlaceOrderForm" method="post" class="modal-content border-0 shadow rounded-4 bg-white">
          <input type="hidden" id="buynow_product_id" name="product_id">
          <input type="hidden" id="buynow_box_id" name="box_id">
          <input type="hidden" id="buynow_box_name" name="box_name">
          <input type="hidden" id="buynow_box_price" name="box_price">
          <input type="hidden" id="buynow_box_image" name="box_image">
          <input type="hidden" id="buynow_custom_box_text" name="custom_box_text">
          <input type="hidden" id="buynow_quantity" name="quantity">
          <input type="hidden" name="box_qty" id="buynow_number_of_boxes" value="1">
          <input type="hidden" name="selected_type" id="buynow_selected_type" value="1000">

          <div class="modal-body p-4">
            <div class="mb-4">
              <div class="d-flex align-items-start">
                <div class="me-2"><i class="bi bi-geo-alt-fill text-warning fs-4"></i></div>
                <div>
                  <div class="fw-bold">Buy Now - Add Address</div>
                  <div class="text-muted small">Please add your delivery details below</div>
                </div>
              </div>
            </div>

            <!-- Address Fields -->
            <div class="mb-3">
              <input type="text" class="form-control rounded-3" name="address_details"
                placeholder="e.g. Landmark, Near City Mall" required>
            </div>

            <div class="mb-3">
              <label class="form-label small">House / Flat / Block No.</label>
              <input type="text" class="form-control rounded-3" name="house_block" placeholder="e.g. Flat 101, B-Block" required autocapitalize="words">
            </div>

            <div class="mb-3">
              <label class="form-label small">Apartment / Road / Area</label>
              <input type="text" class="form-control rounded-3" name="area_road" placeholder="e.g. Sector 15, MG Road" required autocapitalize="words">
            </div>

            <!-- Save As Buttons -->
            <label class="form-label small d-block mb-2">Save As</label>
            <div class="mb-4 d-flex flex-wrap gap-2">
              <?php foreach (['Home', 'Work', 'Friends & Family', 'Others'] as $option): ?>
                <div>
                  <input type="radio" class="btn-check" name="save_as"
                    id="buynow_<?= strtolower(str_replace(' ', '_', $option)) ?>" value="<?= $option ?>"
                    <?= $option === 'Home' ? 'checked' : '' ?>>
                  <label class="btn-save px-3" for="buynow_<?= strtolower(str_replace(' ', '_', $option)) ?>">
                    <?= $option ?>
                  </label>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Delivery Date & Time -->
            <div class="mb-3">
              <label class="form-label small">Delivery Date</label>
              <div class="position-relative">
                <input type="text" class="form-control rounded-3" name="delivery_date" id="buynow_delivery_date"
                  required placeholder="Select a delivery date">
                <i class="bi bi-chevron-down position-absolute top-50 end-0 translate-middle-y me-3" style="pointer-events: none; color: #6b4f10;"></i>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label small">Delivery Time</label>
              <div class="position-relative">
                <select class="form-control rounded-3" name="delivery_time" id="buynow_delivery_time" required>
                  <option value="">Select Delivery Time</option>
                  <?php foreach ($timeSlots as $time):
                    $startFormatted = date("g:i A", strtotime($time['start_time']));
                    $endFormatted = date("g:i A", strtotime($time['end_time']));
                    $value = $time['start_time'] . '-' . $time['end_time'];
                    ?>
                    <option value="<?= htmlspecialchars($value) ?>">
                      <?= $startFormatted ?> -
                      <?= $endFormatted ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <i class="bi bi-chevron-down position-absolute top-50 end-0 translate-middle-y me-3" style="pointer-events: none; color: #6b4f10;"></i>
              </div>
            </div>

            <!-- Receiver Info -->
            <div class="mb-3">
              <label class="form-label small">Receiver's Name</label>
              <input type="text" class="form-control rounded-3" name="receiver_name"
                value="<?= htmlspecialchars($receiver_name) ?>" placeholder="Enter receiver's full name" required>
            </div>

            <div class="mb-4">
              <label class="form-label small">Receiver's Phone Number</label>
              <input type="text" class="form-control rounded-3" name="receiver_phone"
                value="<?= htmlspecialchars($receiver_phone) ?>" required maxlength="10" pattern="[6-9][0-9]{9}"
                placeholder="Enter 10-digit mobile number" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
              <small class="text-muted">Enter valid 10-digit Indian mobile number</small>
            </div>

            <!-- Payment Method -->
            <div class="mb-4">
              <label class="form-label fw-bold">Payment Method</label>
              <div class="payment-methods">
                <!-- Cash on Delivery -->
                <div class="payment-option">
                  <input type="radio" class="btn-check" name="payment_method" id="buynow_cod" value="cod" checked>
                  <label class="payment-method-card" for="buynow_cod">
                    <div class="payment-icon"><i class="bi bi-cash-coin text-success"></i></div>
                    <div class="payment-details">
                      <div class="payment-name">Cash on Delivery</div>
                      <div class="payment-desc">Pay when you receive your order</div>
                    </div>
                  </label>
                </div>

                <!-- Online Payment -->
                <div class="payment-option">
                  <input type="radio" class="btn-check" name="payment_method" id="buynow_online" value="online">
                  <label class="payment-method-card" for="buynow_online">
                    <div class="payment-icon"><i class="bi bi-credit-card text-primary"></i></div>
                    <div class="payment-details">
                      <div class="payment-name">Online Payment</div>
                      <div class="payment-desc">Credit/Debit Card, UPI, Net Banking</div>
                    </div>
                  </label>
                </div>

                <!-- UPI Payment -->
                <!-- <div class="payment-option">
                  <input type="radio" class="btn-check" name="payment_method" id="buynow_upi" value="upi">
                  <label class="payment-method-card" for="buynow_upi">
                    <div class="payment-icon"><i class="bi bi-phone text-warning"></i></div>
                    <div class="payment-details">
                      <div class="payment-name">UPI Payment</div>
                      <div class="payment-desc">Google Pay, PhonePe, Paytm, BHIM</div>
                    </div>
                  </label>
                </div> -->


              </div>
            </div>

            <!-- Payment Details (shown for online/UPI) -->
            <div id="buynowPaymentDetails" class="mb-4" style="display: none;">
              <div class="alert alert-warning">
                <h6><i class="bi bi-shield-check me-2"></i>Secure Payment</h6>
                <p class="mb-0 small">You will be redirected to the payment gateway after placing the order.</p>
              </div>
            </div>

            <!-- COD Details (shown for COD) -->
            <div id="buynowCodDetails" class="mb-4">
              <div class="alert alert-success">
                <h6><i class="bi bi-info-circle me-2"></i>Cash on Delivery</h6>
                <p class="mb-0 small">Pay the exact amount when your order is delivered. No additional charges.</p>
              </div>
            </div>

            <!-- Total Amount Display -->
            <div class="mb-4 p-3 bg-light rounded-3 border">
              <div class="d-flex justify-content-between mb-2 small text-muted">
                 <span id="buynowProductBreakdownLabel">Product:</span>
                 <span id="buynowProductBreakdownPrice">₹0.00</span>
              </div>
              <div class="d-flex justify-content-between mb-2 small text-muted" id="buynowBoxBreakdownRow" style="display: none;">
                 <span id="buynowBoxBreakdownLabel">Box Option:</span>
                 <span id="buynowBoxBreakdownPrice">₹0.00</span>
              </div>
              <hr class="my-2" style="border-top: 1px dashed #ccc; background: transparent;">
              <div class="d-flex justify-content-between align-items-center mt-2">
                <span class="fw-bold text-dark">Total Amount:</span>
                <span class="fw-bold fs-5 text-dark" id="buynowTotalAmount">₹0.00</span>
              </div>

              <!-- 🟡 Advance Payment Breakdown -->
              <div id="buynowAdvanceBreakdown" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                  <span class="fw-bold text-primary">Payable Now (<span id="buynowAdvancePercentDisplay">0</span>%):</span>
                  <span class="fw-bold fs-5 text-primary" id="buynowPayableNowAmount">₹0.00</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-1">
                  <span class="text-muted small">Remaining at Delivery:</span>
                  <span class="text-muted small" id="buynowRemainingAmount">₹0.00</span>
                </div>
              </div>
              
              <div id="buynowCodNotice" class="mt-2 pt-2 border-top border-secondary-subtle">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="fw-bold text-success">Total Payable at Delivery:</span>
                  <span class="fw-bold fs-5 text-success" id="buynowCodTotalAmount">₹0.00</span>
                </div>
              </div>
            </div>

            <!-- Submit Button -->
            <div class="d-grid">
              <button type="submit" class="btn rounded-pill text-white fw-semibold" style="background-color: #d1ae5e;">
                Place Order
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>

    <!-- Regular Checkout Modal (for Add to Cart) -->
    <div class="modal fade" id="checkoutModal" tabindex="-1" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered">
        <form id="placeOrderForm" method="post" class="modal-content border-0 shadow rounded-4 bg-white">
          <input type="hidden" id="modal_product_id" name="product_id">
          <input type="hidden" id="modal_box_id" name="box_id">
          <input type="hidden" id="modal_box_name" name="box_name">
          <input type="hidden" id="modal_box_price" name="box_price">
          <input type="hidden" id="modal_box_image" name="box_image">
          <input type="hidden" id="modal_custom_box_text" name="custom_box_text">
          <input type="hidden" id="modal_quantity" name="quantity">
          <input type="hidden" name="box_qty" id="modal_number_of_boxes" value="1">

          <div class="modal-body p-4">
            <div class="mb-4">
              <div class="d-flex align-items-start">
                <div class="me-2"><i class="bi bi-geo-alt-fill text-warning fs-4"></i></div>
                <div>
                  <div class="fw-bold" id="modal-title">Add Address</div>
                  <div class="text-muted small">Please add your delivery details below</div>
                </div>
              </div>
            </div>

            <div class="mb-3">
              <input type="text" class="form-control rounded-3" name="address_details"
                placeholder="e.g. Landmark, Near City Mall" required>
            </div>

            <div class="mb-3">
              <label class="form-label small">House / Flat / Block No.</label>
              <input type="text" class="form-control rounded-3" name="house_block" placeholder="e.g. Flat 101, B-Block" required>
            </div>

            <div class="mb-3">
              <label class="form-label small">Apartment / Road / Area</label>
              <input type="text" class="form-control rounded-3" name="area_road" placeholder="e.g. Sector 15, MG Road" required>
            </div>

            <label class="form-label small d-block mb-2">Save As</label>
            <div class="mb-4 d-flex flex-wrap gap-2">
              <?php foreach (['Home', 'Work', 'Friends & Family', 'Others'] as $option): ?>
                <div>
                  <input type="radio" class="btn-check" name="save_as"
                    id="<?= strtolower(str_replace(' ', '_', $option)) ?>" value="<?= $option ?>" <?= $option === 'Home' ? 'checked' : '' ?>>
                  <label class="btn-save px-3" for="<?= strtolower(str_replace(' ', '_', $option)) ?>">
                    <?= $option ?>
                  </label>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="mb-3">
              <label class="form-label small">Delivery Date</label>
              <input type="text" class="form-control rounded-3" name="delivery_date" id="delivery_date"
                required placeholder="Select a delivery date">
            </div>

            <div class="mb-4">
              <label class="form-label small">Delivery Time</label>
              <select class="form-control rounded-3" name="delivery_time" id="delivery_time" required>
                <option value="">Select Delivery Time</option>
                <?php foreach ($timeSlots as $time):
                  $startFormatted = date("g:i A", strtotime($time['start_time']));
                  $endFormatted = date("g:i A", strtotime($time['end_time']));
                  $value = $time['start_time'] . '-' . $time['end_time'];
                  ?>
                  <option value="<?= htmlspecialchars($value) ?>">
                    <?= $startFormatted ?> -
                    <?= $endFormatted ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="mb-3">
              <label class="form-label small">Receiver's Name</label>
              <input type="text" class="form-control rounded-3" name="receiver_name"
                value="<?= htmlspecialchars($receiver_name) ?>" placeholder="Enter receiver's full name" required>
            </div>

            <div class="mb-4">
              <label class="form-label small">Receiver's Phone Number</label>
              <input type="text" class="form-control rounded-3" name="receiver_phone"
                value="<?= htmlspecialchars($receiver_phone) ?>" required maxlength="10" pattern="[6-9][0-9]{9}"
                placeholder="Enter 10-digit mobile number" oninput="this.value = this.value.replace(/[^0-9]/g, '')">
              <small class="text-muted">Enter valid 10-digit Indian mobile number</small>
            </div>

            <div class="d-grid">
              <button type="submit" class="btn rounded-pill text-white fw-semibold"
                style="background-color: #d1ae5e;">Place Order</button>
            </div>
          </div>
        </form>
      </div>
    </div>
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
            <p class="text-center mb-3 text-muted">Please enter your 6-digit pincode to check delivery availability in your area.</p>
            <div class="mb-3">
              <input type="text" class="form-control form-control-lg text-start fw-semibold border-primary shadow-sm"
                id="pincodeInput" placeholder="e.g. 110001" required maxlength="6" pattern="\d{6}">
              <div class="invalid-feedback text-center">
                Please enter a valid 6-digit pincode.
              </div>
            </div>
          </div>
          <div class="modal-footer px-4 pb-4 pt-0 border-0">
            <button type="submit" class="btn w-100 btn-lg rounded-pill shadow-sm"
              style="background-color: #D6B669;">Check Availability</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <?php include('inc/footer.php'); ?>

  <!-- Vendor JS Files -->
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="assets/vendor/php-email-form/validate.js"></script>
  <script src="assets/vendor/aos/aos.js"></script>
  <script src="assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="assets/js/main.js"></script>

  <!-- Flatpickr -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

  <!-- Gallery thumbnail JS -->
  <script>
    (function() {
      var currentThumbOffset = 0;
      var THUMB_STEP = 80;
      var maxVisible = 5;

      window.switchMainImage = function(thumbEl, src) {
        var mainImg = document.getElementById('mainProductImage');
        if (mainImg) {
          mainImg.style.opacity = '0';
          setTimeout(function() {
            mainImg.src = src;
            mainImg.style.opacity = '1';
          }, 200);
        }
        document.querySelectorAll('.thumb-item').forEach(function(el) {
          el.classList.remove('active');
        });
        thumbEl.classList.add('active');
      };

      window.scrollThumbs = function(dir) {
        var track = document.getElementById('thumbTrack');
        var thumbItems = track ? track.querySelectorAll('.thumb-item') : [];
        var total = thumbItems.length;
        if (total <= maxVisible) return;

        currentThumbOffset += dir;
        var maxOffset = total - maxVisible;
        if (currentThumbOffset < 0) currentThumbOffset = 0;
        if (currentThumbOffset > maxOffset) currentThumbOffset = maxOffset;

        if (track) {
          track.style.transform = 'translateY(-' + (currentThumbOffset * THUMB_STEP) + 'px)';
        }

        var upBtn = document.getElementById('thumbUpBtn');
        var downBtn = document.getElementById('thumbDownBtn');
        if (upBtn) upBtn.disabled = (currentThumbOffset === 0);
        if (downBtn) downBtn.disabled = (currentThumbOffset >= maxOffset);
      };

      document.addEventListener('DOMContentLoaded', function() {
        var track = document.getElementById('thumbTrack');
        var thumbItems = track ? track.querySelectorAll('.thumb-item') : [];
        var downBtn = document.getElementById('thumbDownBtn');
        if (downBtn && thumbItems.length <= maxVisible) {
          downBtn.disabled = true;
        }
      });
    })();
  </script>

  <script>
    // ========== SINGLE SOURCE OF TRUTH ==========
    (function () {
      'use strict';

      console.log('✅ PRODUCT DETAILS SCRIPT LOADED - User logged in: <?= isset($_SESSION['user_id']) ? "YES" : "NO" ?>');

      // ========== GLOBAL VARIABLES ==========
      let customBoxText = '';
      let isBuyNow = false;
      let buyNowProductId = null;
      let buyNowBoxId = null;
      let selectedBoxName = '';
      let selectedBoxPrice = 0;
      let selectedBoxImage = '';
      let buyNowBoxQty = 1;
      let minAmount = 300;

      // ========== PRICE CALCULATION ==========
      function initPriceCalculation() {
        const qtyInput = document.querySelector('.qty-val');
        const minusBtn = document.querySelector('.minus-btn');
        const plusBtn = document.querySelector('.plus-btn');

        if (!qtyInput) return;

        if (minusBtn) {
          minusBtn.addEventListener('click', function () {
            let qty = parseInt(qtyInput.value, 10) || 1;
            qtyInput.value = Math.max(1, qty - 1);
          });
        }

        if (plusBtn) {
          plusBtn.addEventListener('click', function () {
            let qty = parseInt(qtyInput.value, 10) || 1;
            qtyInput.value = Math.min(99, qty + 1);
          });
        }
      }

      // ========== PINCODE MODAL HANDLER ==========
      function initPincodeModal() {
        window.isPincodeVerified = <?= isset($_SESSION['delivery_pincode']) ? 'true' : 'false' ?>;

        const pincodeForm = document.getElementById('pincodeForm');
        if (!pincodeForm) return;

        pincodeForm.addEventListener('submit', function(e) {
          e.preventDefault();
          const pin = document.getElementById('pincodeInput').value.trim();

          if (!/^\d{6}$/.test(pin)) {
            document.getElementById('pincodeInput').classList.add('is-invalid');
            return;
          }
          document.getElementById('pincodeInput').classList.remove('is-invalid');

          const formData = new FormData();
          formData.append('pincode', pin);

          fetch('inc/verify_pincode', { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
              if (data.status) {
                window.isPincodeVerified = true;
                bootstrap.Modal.getInstance(document.getElementById('pincodeModal')).hide();

                Swal.fire({
                  icon: 'success',
                  title: 'Available!',
                  text: 'Delivery is available to ' + pin,
                  toast: true,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 3000
                }).then(() => {
                  // Re-trigger the pending action
                  if (window.pendingAction === 'addToCart') {
                    document.querySelector('.add-to-cart-btn')?.click();
                  } else if (window.pendingAction === 'buyNow') {
                    document.querySelector('.buy-now-btn')?.click();
                  }
                  window.pendingAction = null;
                });
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Oops!',
                  text: data.message || 'We do not deliver to this pincode.',
                  confirmButtonColor: '#d33'
                });
              }
            })
            .catch(() => {
              Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong while checking the pincode.' });
            });
        });

        document.getElementById('pincodeInput')?.addEventListener('input', () => {
          document.getElementById('pincodeInput').classList.remove('is-invalid');
        });
      }

      // ========== ADD TO CART ==========
      function initAddToCart() {
        const addToCartBtn = document.querySelector('.add-to-cart-btn');
        if (!addToCartBtn) return;

        const newBtn = addToCartBtn.cloneNode(true);
        addToCartBtn.parentNode.replaceChild(newBtn, addToCartBtn);

        newBtn.addEventListener('click', function (e) {
          e.preventDefault();

          if (!window.isPincodeVerified) {
            const pinModal = new bootstrap.Modal(document.getElementById('pincodeModal'));
            window.pendingAction = 'addToCart';
            pinModal.show();
            return;
          }

          const productId = this.dataset.productId;
          const categoryId = this.dataset.categoryId;
          const qtyInput = document.querySelector('.qty-val');
          const typeSelect = document.querySelector('.type-select');

          let productQty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
          let selectedType = typeSelect ? parseInt(typeSelect.value, 10) || 1000 : 1000;

          fetch('inc/fetch_boxes', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: `category_id=${categoryId}`
          })
            .then(res => res.json())
            .then(boxes => {
              if (!boxes || boxes.length === 0) {
                addToCart(productId, productQty, 'none', selectedType);
              } else {
                showBoxModal(boxes, productId, productQty, selectedType, false);
              }
            })
            .catch(err => {
              console.error(err);
              Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong' });
            });
        });
      }

      // ========== BUY NOW ==========
      // ========== BUY NOW ==========
      // ========== BUY NOW ==========
      function initBuyNow() {
        const buyNowBtn = document.querySelector('.buy-now-btn');
        if (!buyNowBtn) return;

        const newBtn = buyNowBtn.cloneNode(true);
        buyNowBtn.parentNode.replaceChild(newBtn, buyNowBtn);

        newBtn.addEventListener('click', function (e) {
          e.preventDefault();
          e.stopPropagation(); // Stop event bubbling

          if (!window.isPincodeVerified) {
            const pinModal = new bootstrap.Modal(document.getElementById('pincodeModal'));
            window.pendingAction = 'buyNow';
            pinModal.show();
            return;
          }

          // LOGIN CHECK
          const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
          if (!isLoggedIn) {
            Swal.fire({
              icon: 'warning',
              title: 'Login Required',
              text: 'Please login first to proceed to Buy Now.',
              confirmButtonText: 'Go to Login',
              showCancelButton: true, // Add cancel button
              cancelButtonText: 'Cancel',
              allowOutsideClick: false, // Prevent outside click
              allowEscapeKey: false // Prevent escape key
            }).then((result) => {
              if (result.isConfirmed) {
                window.location.href = 'login';
              }
              // If cancelled, do nothing - stay on same page
            });
            return;
          }

          const productId = this.dataset.productId;
          const categoryId = this.dataset.categoryId;
          const price = parseFloat(this.dataset.productDiscountPrice || 0);
          const qtyInput = document.querySelector('.qty-val');
          const typeSelect = document.querySelector('.type-select');

          let productQty = qtyInput ? parseInt(qtyInput.value, 10) || 1 : 1;
          let selectedType = typeSelect ? parseInt(typeSelect.value, 10) || 1000 : 1000;
          
          let baseWeightStr = '<?= htmlspecialchars($product['weight']) ?>';
          let baseWeight = parseFloat(baseWeightStr.replace(/[^0-9.]/g, '')) || 1000;
          if(baseWeight === 0) baseWeight = 1;

          // Calculate total price
          let totalPrice = (selectedType / baseWeight) * price * productQty;

          // MINIMUM ORDER CHECK
          fetch('inc/fetch_settings.php?type=min_order')
            .then(res => res.json())
            .then(settings => {
              const minimum = parseFloat(settings.min_order_amount || 300);

              if (totalPrice < minimum) {
                Swal.fire({
                  icon: 'warning',
                  title: 'Minimum Order Required',
                  html: `
              <p>Your total: ₹${totalPrice.toFixed(2)}</p>
              <p>Minimum required: ₹${minimum.toFixed(2)}</p>
              <p>Please increase quantity.</p>
            `,
                  confirmButtonText: 'OK',
                  allowOutsideClick: false,
                  allowEscapeKey: false
                });
                return Promise.reject('MINIMUM_ORDER_NOT_MET');
              }

              return fetch('inc/fetch_boxes', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: `category_id=${categoryId}`
              });
            })
            .then(res => res ? res.json() : null)
            .then(boxes => {
              if (boxes && boxes.length > 0) {
                showBuyNowBoxModal(boxes, productId, productQty, selectedType);
              } else {
                openBuyNowCheckoutModal(productId, productQty, 'none', selectedType, '', 0, '', 0);
              }
            })
            .catch(err => {
              if (err === 'MINIMUM_ORDER_NOT_MET') {
                console.log('Buy Now cancelled - minimum order not met');
              } else {
                console.error('Error:', err);
                Swal.fire({
                  icon: 'error',
                  title: 'Error',
                  text: 'Something went wrong',
                  allowOutsideClick: false,
                  allowEscapeKey: false
                });
              }
            });
        });
      }

      // ========== BUY NOW BOX MODAL ==========
      function showBuyNowBoxModal(boxes, productId, productQty, selectedType) {
        const modalEl = document.getElementById('boxSelectModal');
        const boxOptions = document.getElementById('box-options');
        if (!modalEl || !boxOptions) return;

        let html = '<div class="row g-3 justify-content-center">';

        boxes.forEach(box => {
          html += `<div class="col-md-3 col-sm-4 col-6">
            <div class="box-card text-center rounded border p-3" 
                data-box-id="${box.id}" 
                data-box-name="${box.box_name}" 
                data-box-price="${box.box_price}" 
                data-box-image="${box.box_image}">
              <img src="<?= $base_url ?>storage/${box.box_image}" alt="${box.box_name}" 
                  class="img-fluid rounded mb-2" style="height: 80px; width: 80px; object-fit: cover;">
              <div class="fw-semibold">${box.box_name}</div>
              <div class="mt-1" style="background-color: #fef3c7; border-radius: 6px; padding: 4px 8px;">
                ₹ ${box.box_price}
              </div>
            </div>
          </div>`;
        });

        html += `<div class="col-md-3 col-sm-4 col-6">
          <div class="box-card text-center rounded border border-warning p-3" data-box-id="custom">
            <div class="d-flex align-items-center justify-content-center mb-2" style="height: 80px; background: #fffde7; border-radius: 8px;">
              <i class="bi bi-pencil-square text-warning fs-3"></i>
            </div>
            <div class="text-warning fw-semibold">Custom Box</div>
          </div>
        </div>
        </div>
        <div class="text-center mt-4">
          <button id="confirmBoxBtn" class="btn btn-warning px-4 py-2 fw-semibold me-3" disabled>Continue to Checkout</button>
          <button id="skipBoxBtn" class="btn btn-outline-secondary px-4 py-2">Skip Box</button>
        </div>`;

        boxOptions.innerHTML = html;

        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        let selectedBoxId = null;
        let selBoxName = '';
        let selBoxPrice = 0;
        let selBoxImage = '';
        let customTxt = '';
        let boxQtyVal = 1;

        document.querySelectorAll('.box-card').forEach(card => {
          card.addEventListener('click', function () {
            document.querySelectorAll('.box-card').forEach(c => c.classList.remove('border-primary', 'border-3', 'shadow', 'selected'));
            this.classList.add('border-primary', 'border-3', 'shadow', 'selected');
            selectedBoxId = this.dataset.boxId;

            if (selectedBoxId === 'custom') {
              const bModal = bootstrap.Modal.getInstance(modalEl);
              if (bModal) bModal.hide();

              Swal.fire({
                title: 'Custom Box',
                input: 'textarea',
                inputLabel: 'Enter your custom message (max 250 chars)',
                inputAttributes: { maxlength: 250 },
                showCancelButton: true,
                confirmButtonText: 'Save',
                inputValidator: value => !value.trim() ? 'Please enter something!' : null
              }).then(result => {
                if (result.isConfirmed && result.value) {
                  customTxt = result.value.trim();
                  document.getElementById('confirmBoxBtn').disabled = false;
                } else {
                  this.classList.remove('border-primary', 'border-3', 'shadow', 'selected');
                  selectedBoxId = null;
                  document.getElementById('confirmBoxBtn').disabled = true;
                }
                if (bModal) bModal.show();
              });
            } else {
              selBoxName = this.dataset.boxName || '';
              selBoxPrice = parseFloat(this.dataset.boxPrice) || 0;
              selBoxImage = this.dataset.boxImage || '';

              const bModal = bootstrap.Modal.getInstance(modalEl);
              if (bModal) bModal.hide();

              Swal.fire({
                title: 'Box Quantity',
                html: '<input type="number" id="boxQty" class="swal2-input" min="1" value="1">',
                showCancelButton: true,
                confirmButtonText: 'Confirm',
                preConfirm: () => {
                  const qty = parseInt(document.getElementById('boxQty').value);
                  if (!qty || qty < 1) {
                    Swal.showValidationMessage('Please enter valid quantity');
                    return false;
                  }
                  return qty;
                }
              }).then(result => {
                if (result.isConfirmed) {
                  boxQtyVal = result.value;
                  document.getElementById('confirmBoxBtn').disabled = false;
                } else {
                  this.classList.remove('border-primary', 'border-3', 'shadow', 'selected');
                  selectedBoxId = null;
                  document.getElementById('confirmBoxBtn').disabled = true;
                }
                if (bModal) bModal.show();
              });
            }
          });
        });

        document.getElementById('confirmBoxBtn').onclick = () => {
          modal.hide();
          openBuyNowCheckoutModal(productId, productQty, selectedBoxId || 'none', selectedType,
            customTxt, boxQtyVal, selBoxName, selBoxPrice);
        };

        document.getElementById('skipBoxBtn').onclick = () => {
          modal.hide();
          openBuyNowCheckoutModal(productId, productQty, 'none', selectedType, '', 0, '', 0);
        };
      }

      // ========== OPEN BUY NOW CHECKOUT MODAL ==========
      function openBuyNowCheckoutModal(productId, productQty, boxId, selectedType, customText, boxQty, boxName, boxPrice) {
        // Set hidden fields
        document.getElementById('buynow_product_id').value = productId;
        document.getElementById('buynow_box_id').value = boxId;
        document.getElementById('buynow_box_name').value = (boxId === 'custom') ? 'Custom Box' : boxName;
        document.getElementById('buynow_box_price').value = boxPrice;
        document.getElementById('buynow_box_image').value = '';
        document.getElementById('buynow_custom_box_text').value = customText;
        document.getElementById('buynow_quantity').value = productQty;
        document.getElementById('buynow_number_of_boxes').value = boxQty || 1;
        document.getElementById('buynow_selected_type').value = selectedType;

        // Calculate and set total amount
        let baseWeightStr = '<?= htmlspecialchars($product['weight']) ?>';
        let baseWeight = parseFloat(baseWeightStr.replace(/[^0-9.]/g, '')) || 1000;
        if(baseWeight === 0) baseWeight = 1;

        let basePrice = parseFloat('<?= htmlspecialchars($product['discount_price']) ?>') || 0;
        let adjustedPrice = (selectedType / baseWeight) * basePrice;

        let productTotal = adjustedPrice * productQty;
        let actualBoxQty = boxQty || 1;
        let boxTotal = boxPrice * actualBoxQty;
        let totalAmount = productTotal + boxTotal;

        let totalElement = document.getElementById('buynowTotalAmount');
        if (totalElement) {
          totalElement.textContent = '₹' + totalAmount.toFixed(2);
        }

        let pLabel = document.getElementById('buynowProductBreakdownLabel');
        let pPrice = document.getElementById('buynowProductBreakdownPrice');
        if (pLabel && pPrice) {
          let typeLabel = selectedType === 1000 ? '1kg' : selectedType + 'g';
          pLabel.textContent = `Product (${typeLabel} x ${productQty}):`;
          pPrice.textContent = '₹' + productTotal.toFixed(2);
        }

        let bRow = document.getElementById('buynowBoxBreakdownRow');
        let bLabel = document.getElementById('buynowBoxBreakdownLabel');
        let bPrice = document.getElementById('buynowBoxBreakdownPrice');
        if (bRow && bLabel && bPrice) {
          if (boxId !== 'none' || boxPrice > 0) {
            bRow.style.display = 'flex';
            let bNameDisplay = boxName;
            if (boxId === 'custom') bNameDisplay = 'Custom Box';
            bLabel.textContent = `${bNameDisplay} (x${actualBoxQty}):`;
            bPrice.textContent = '₹' + boxTotal.toFixed(2);
          } else {
            bRow.style.display = 'none';
          }
        }

        // Show modal
        const modal = new bootstrap.Modal(document.getElementById('buyNowCheckoutModal'));
        modal.show();
        updateBuyNowAdvanceDisplay();
      }

      // ========== BUY NOW PLACE ORDER FORM ==========
      function initBuyNowPlaceOrderForm() {
        const form = document.getElementById('buyNowPlaceOrderForm');
        if (!form) return;

        form.addEventListener('submit', function (e) {
          e.preventDefault();

          const submitBtn = this.querySelector('button[type="submit"]');
          const originalText = submitBtn.innerHTML;
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

          if (window.buyNowOrderSubmitting) return;
          window.buyNowOrderSubmitting = true;

          const formData = new FormData(this);
          fetch('inc/place_order', {
            method: 'POST',
            body: formData
          })
            .then(res => res.json())
            .then(data => {
              submitBtn.disabled = false;
              submitBtn.innerHTML = originalText;
              window.buyNowOrderSubmitting = false;

              if (data.success) {
                // Hide modal
                const modal = bootstrap.Modal.getInstance(document.getElementById('buyNowCheckoutModal'));
                if (modal) modal.hide();

                if (data.payment_redirect) {
                  const paymentMethod = formData.get('payment_method');
                  if (paymentMethod === 'cod') {
                    // COD - Show success with Cancel button
                    Swal.fire({
                      icon: 'success',
                      title: 'Order Placed Successfully!',
                      html: `<p>Order Code: <strong>${data.order_code || ''}</strong></p><p>Delivery: Within 2 days</p>`,
                      confirmButtonText: 'Continue Shopping',
                      showCancelButton: true,
                      cancelButtonText: 'Cancel',
                      confirmButtonColor: '#d1a94a',
                      cancelButtonColor: '#6c757d',
                      allowOutsideClick: false
                    }).then((result) => {
                      if (result.isConfirmed) {
                        window.location.href = data.payment_redirect;
                      } else {
                        window.scrollTo(0, 0);
                        window.location.href = window.location.pathname + window.location.search;
                      }
                    });
                  } else {
                    // Online payment - redirect directly without popup
                    window.location.href = data.payment_redirect;
                  }
                } else {
                  // COD - Show success and redirect to home
                  Swal.fire({
                    icon: 'success',
                    title: '🎉 Order Placed Successfully!',
                    html: `<p>Order Code: <strong>${data.order_code || ''}</strong></p><p>Delivery: Within 2 days</p>`,
                    confirmButtonText: 'Continue Shopping'
                  }).then(() => {
                    window.location.href = 'index';
                  });
                }
              } else {
                Swal.fire({ icon: 'error', title: 'Order Failed', text: data.message || 'Something went wrong' });
              }
            })
            .catch(err => {
              submitBtn.disabled = false;
              submitBtn.innerHTML = originalText;
              window.buyNowOrderSubmitting = false;
              Swal.fire({ icon: 'error', title: 'Request Failed', text: err.message });
            });
        });
      }

      // ========== BUY NOW PAYMENT METHOD HANDLER ==========
      const paymentSlabs = <?= json_encode($paymentSlabs) ?>;
      
      function getAdvancePercentage(weight) {
        const slab = paymentSlabs.find(s => weight >= parseFloat(s.min_km) && weight <= parseFloat(s.max_km));
        return slab ? parseFloat(slab.advance_percentage) : 100;
      }

      function updateBuyNowAdvanceDisplay() {
        const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
        const advanceBreakdown = document.getElementById('buynowAdvanceBreakdown');
        const codNotice = document.getElementById('buynowCodNotice');
        
        // Dynamic calc for Buy Now
        const productWeightStr = '<?= htmlspecialchars($product['weight']) ?>';
        const baseWeight = parseFloat(productWeightStr.replace(/[^0-9.]/g, '')) || 1000;
        const selectedType = parseInt(document.getElementById('buynow_selected_type').value) || 1000;
        const productQty = parseInt(document.getElementById('buynow_quantity').value) || 1;
        
        const totalWeightKg = (selectedType / 1000) * productQty;
        const advancePercent = getAdvancePercentage(totalWeightKg);

        const basePrice = parseFloat('<?= htmlspecialchars($product['discount_price']) ?>') || 0;
        const adjustedPrice = (selectedType / baseWeight) * basePrice;
        const productTotal = adjustedPrice * productQty;
        const boxPrice = parseFloat(document.getElementById('buynow_box_price').value) || 0;
        const boxQty = parseInt(document.getElementById('buynow_number_of_boxes').value) || 1;
        const boxTotal = boxPrice * boxQty;
        const totalAmount = productTotal + boxTotal;

        document.getElementById('buynowTotalAmount').textContent = '₹' + totalAmount.toFixed(2);
        document.getElementById('buynowCodTotalAmount').textContent = '₹' + totalAmount.toFixed(2);
        
        if (paymentMethod !== 'cod') {
          const payableNow = (totalAmount * advancePercent) / 100;
          const remaining = totalAmount - payableNow;
          
          document.getElementById('buynowAdvancePercentDisplay').textContent = advancePercent;
          document.getElementById('buynowPayableNowAmount').textContent = '₹' + payableNow.toLocaleString('en-IN', {minimumFractionDigits: 2});
          document.getElementById('buynowRemainingAmount').textContent = '₹' + remaining.toLocaleString('en-IN', {minimumFractionDigits: 2});
          
          advanceBreakdown.style.display = 'block';
          codNotice.style.display = 'none';
        } else {
          advanceBreakdown.style.display = 'none';
          codNotice.style.display = 'block';
        }
      }

      function initBuyNowPaymentMethods() {
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
          radio.addEventListener('change', function () {
            updateBuyNowAdvanceDisplay();
            const paymentMethod = this.value;
            const paymentDetails = document.getElementById('buynowPaymentDetails');
            const codDetails = document.getElementById('buynowCodDetails');

            if (paymentMethod === 'cod') {
              paymentDetails.style.display = 'none';
              codDetails.style.display = 'block';
            } else {
              paymentDetails.style.display = 'block';
              codDetails.style.display = 'none';
            }
          });
        });
      }

      // ========== BUY NOW FLATPICKR ==========
      function initBuyNowFlatpickr() {
        const deliveryDate = document.getElementById('buynow_delivery_date');
        if (!deliveryDate) return;

        const blockedDates = <?= json_encode($blockedDates) ?>;
        const today = new Date();
        const plusOne = new Date(today);
        plusOne.setDate(today.getDate() + 1);

        const formatDate = d => d.toISOString().split('T')[0];
        const allBlocked = [...blockedDates, formatDate(today), formatDate(plusOne)];

        flatpickr("#buynow_delivery_date", {
          dateFormat: "Y-m-d",
          minDate: new Date(),
          disable: allBlocked,
          onDayCreate: function (_, __, ___, dayElem) {
            const dateStr = dayElem.dateObj.getFullYear() + '-' +
              String(dayElem.dateObj.getMonth() + 1).padStart(2, '0') + '-' +
              String(dayElem.dateObj.getDate()).padStart(2, '0');

            if (allBlocked.includes(dateStr)) {
              dayElem.classList.add("blocked-date");
              dayElem.style.backgroundColor = "#f8d7da";
              dayElem.style.color = "#842029";
              dayElem.style.border = "1px solid #dc3545";
              dayElem.style.opacity = "0.6";
              dayElem.style.cursor = "not-allowed";
            }
          }
        });
      }

      // ========== ADD TO CART FUNCTION ==========
      function addToCart(productId, qty, boxId, selectedType, customText = '', boxQty = 0, boxName = '', boxPrice = 0) {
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
                title: 'Added to cart!',
                timer: 2000,
                showConfirmButton: false,
                toast: true,
                position: 'top-end'
              }).then(() => {
                window.location.href = 'cart';
              });
            } else if (trimmed === 'not_logged_in') {
              handleNotLoggedIn(payload);
            } else {
              Swal.fire({ icon: 'error', title: 'Error', text: trimmed });
            }
          });
      }

      // ========== HANDLE NOT LOGGED IN ==========
      function handleNotLoggedIn(payload) {
        Swal.fire({
          icon: 'warning',
          title: 'Login Required',
          text: 'You need to be logged in to add items to your cart.',
          showCancelButton: true,
          confirmButtonText: 'Login Now',
          cancelButtonText: 'Use as Guest'
        }).then(result => {
          if (result.isConfirmed) {
            window.location.href = 'login';
          } else {
            fetch('inc/add_to_cart', {
              method: 'POST',
              headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
              body: payload + '&as_guest=1'
            })
              .then(res => res.text())
              .then(guestData => {
                if (guestData.trim() === 'success') {
                  Swal.fire({
                    icon: 'success',
                    title: 'Added as guest!',
                    timer: 1500,
                    toast: true,
                    position: 'top-end'
                  }).then(() => location.reload());
                }
              });
          }
        });
      }

      // ========== SHOW BOX MODAL ==========
      function showBoxModal(boxes, productId, productQty, selectedType, isBuyNowMode) {
        const modalEl = document.getElementById('boxSelectModal');
        const boxOptions = document.getElementById('box-options');
        if (!modalEl || !boxOptions) return;

        let html = '<div class="row g-3 justify-content-center">';

        boxes.forEach(box => {
          html += `<div class="col-md-3 col-sm-4 col-6">
            <div class="box-card text-center rounded border p-3" data-box-id="${box.id}" data-box-name="${box.box_name}" data-box-price="${box.box_price}" data-box-image="${box.box_image}">
              <img src="<?= $base_url ?>storage/${box.box_image}" alt="${box.box_name}" class="img-fluid rounded mb-2" style="height: 80px; width: 80px; object-fit: cover;">
              <div class="fw-semibold">${box.box_name}</div>
              <div class="mt-1" style="background-color: #fef3c7; border-radius: 6px; padding: 4px 8px;">₹ ${box.box_price}</div>
            </div>
          </div>`;
        });

        html += `<div class="col-md-3 col-sm-4 col-6">
          <div class="box-card text-center rounded border border-warning p-3" data-box-id="custom">
            <div class="d-flex align-items-center justify-content-center mb-2" style="height: 80px; background: #fffde7; border-radius: 8px;">
              <i class="bi bi-pencil-square text-warning fs-3"></i>
            </div>
            <div class="text-warning fw-semibold">Custom Box</div>
          </div>
        </div>
        </div>
        <div class="text-center mt-4">
          <button id="confirmBoxBtn" class="btn btn-warning px-4 py-2 fw-semibold me-3" disabled>${isBuyNowMode ? 'Continue to Checkout' : 'Add to Cart'}</button>
          <button id="skipBoxBtn" class="btn btn-outline-secondary px-4 py-2">Skip Box</button>
        </div>`;

        boxOptions.innerHTML = html;

        const modal = new bootstrap.Modal(modalEl);
        modal.show();

        let selectedBoxId = null;
        let selBoxName = '';
        let selBoxPrice = 0;
        let selBoxImage = '';
        let customTxt = '';
        let boxQtyVal = 1;

        document.querySelectorAll('.box-card').forEach(card => {
          card.addEventListener('click', function () {
            document.querySelectorAll('.box-card').forEach(c => c.classList.remove('border-primary', 'border-3', 'shadow', 'selected'));
            this.classList.add('border-primary', 'border-3', 'shadow', 'selected');
            selectedBoxId = this.dataset.boxId;

            const bModal = bootstrap.Modal.getInstance(modalEl);
            if (bModal) bModal.hide();

            if (selectedBoxId === 'custom') {
              Swal.fire({
                title: 'Custom Box',
                input: 'textarea',
                inputLabel: 'Enter your custom message (max 250 chars)',
                inputAttributes: { maxlength: 250 },
                showCancelButton: true,
                confirmButtonText: 'Save',
                inputValidator: value => !value.trim() ? 'Please enter something!' : null
              }).then(result => {
                if (result.isConfirmed && result.value) {
                  customTxt = result.value.trim();
                  document.getElementById('confirmBoxBtn').disabled = false;
                } else {
                  this.classList.remove('border-primary', 'border-3', 'shadow', 'selected');
                  selectedBoxId = null;
                  document.getElementById('confirmBoxBtn').disabled = true;
                }
                if (bModal) bModal.show();
              });
            } else {
              selBoxName = this.dataset.boxName || '';
              selBoxPrice = parseFloat(this.dataset.boxPrice) || 0;
              selBoxImage = this.dataset.boxImage || '';

              Swal.fire({
                title: 'Box Quantity',
                html: '<input type="number" id="boxQtyInput" class= "form-control text-center" value="1" min="1" step="1" inputmode="numeric" pattern="[0-9]*" style="font-size:18px;"> ',
                showCancelButton: true,
                confirmButtonText: 'Confirm',
                preConfirm: () => {
                  const qty = parseInt(document.getElementById('boxQtyInput').value);
                  if (!qty || qty < 1) {
                    Swal.showValidationMessage('Please enter valid quantity');
                    return false;
                  }
                  return qty;
                }
              }).then(result => {
                if (result.isConfirmed) {
                  boxQtyVal = result.value;
                  document.getElementById('confirmBoxBtn').disabled = false;
                } else {
                  this.classList.remove('border-primary', 'border-3', 'shadow', 'selected');
                  selectedBoxId = null;
                  document.getElementById('confirmBoxBtn').disabled = true;
                }
                if (bModal) bModal.show();
              });
            }
          });
        });

        document.getElementById('confirmBoxBtn').onclick = () => {
          modal.hide();

          if (isBuyNowMode) {
            window.location.href = `checkout?product_id=${productId}&qty=${productQty}&box_id=${selectedBoxId || 'none'}&custom_text=${encodeURIComponent(customTxt)}&box_qty=${boxQtyVal}&box_name=${encodeURIComponent(selBoxName)}&box_price=${selBoxPrice}&type=${selectedType}`;
          } else {
            addToCart(productId, productQty, selectedBoxId || 'none', selectedType, customTxt, boxQtyVal, selBoxName, selBoxPrice);
          }
        };

        document.getElementById('skipBoxBtn').onclick = () => {
          modal.hide();

          if (isBuyNowMode) {
            window.location.href = `checkout?product_id=${productId}&qty=${productQty}&box_id=none&type=${selectedType}`;
          } else {
            addToCart(productId, productQty, 'none', selectedType);
          }
        };
      }

      // ========== PLACE ORDER FORM ==========
      function initPlaceOrderForm() {
        const form = document.getElementById('placeOrderForm');
        if (!form) return;

        form.addEventListener('submit', function (e) {
          e.preventDefault();

          const submitBtn = this.querySelector('button[type="submit"]');
          const originalText = submitBtn.innerHTML;
          submitBtn.disabled = true;
          submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

          if (window.orderSubmitting) return;
          window.orderSubmitting = true;

          fetch('inc/place_order', {
            method: 'POST',
            body: new FormData(this)
          })
            .then(res => res.json())
            .then(data => {
              submitBtn.disabled = false;
              submitBtn.innerHTML = originalText;
              window.orderSubmitting = false;

              if (data.success) {
                Swal.fire({
                  icon: 'success',
                  title: 'Order Placed!',
                  html: `<p>Your order has been placed successfully!</p><strong>Order Code: ${data.order_code || ''}</strong><br>Delivery: Within 2 days`,
                  toast: true,
                  position: 'top-end',
                  showConfirmButton: false,
                  timer: 3500
                });
                setTimeout(() => window.location.href = 'index', 1800);
              } else {
                Swal.fire({ icon: 'error', title: 'Order Failed', text: data.message || 'Something went wrong' });
              }
            })
            .catch(err => {
              submitBtn.disabled = false;
              submitBtn.innerHTML = originalText;
              window.orderSubmitting = false;
              Swal.fire({ icon: 'error', title: 'Request Failed', text: err.message });
            });
        });
      }

      // ========== FLATPICKR ==========
      function initFlatpickr() {
        const deliveryDate = document.getElementById('delivery_date');
        if (!deliveryDate) return;

        const blockedDates = <?= json_encode($blockedDates) ?>;
        const today = new Date();
        const plusOne = new Date(today);
        plusOne.setDate(today.getDate() + 1);

        const formatDate = d => d.toISOString().split('T')[0];
        const allBlocked = [...blockedDates, formatDate(today), formatDate(plusOne)];

        flatpickr("#delivery_date", {
          dateFormat: "Y-m-d",
          minDate: new Date(),
          disable: allBlocked,
          onDayCreate: function (_, __, ___, dayElem) {
            const dateStr = dayElem.dateObj.getFullYear() + '-' +
              String(dayElem.dateObj.getMonth() + 1).padStart(2, '0') + '-' +
              String(dayElem.dateObj.getDate()).padStart(2, '0');

            if (allBlocked.includes(dateStr)) {
              dayElem.classList.add("blocked-date");
              dayElem.style.backgroundColor = "#f8d7da";
              dayElem.style.color = "#842029";
              dayElem.style.border = "1px solid #dc3545";
              dayElem.style.opacity = "0.6";
              dayElem.style.cursor = "not-allowed";

              dayElem.addEventListener('click', function (e) {
                e.preventDefault();
                Swal.fire({ icon: 'error', title: 'Unavailable Date', text: 'This date is unavailable for delivery' });
              });
            }
          },
          onChange: function (selectedDates, dateStr) {
            if (allBlocked.includes(dateStr)) {
              Swal.fire({ icon: 'warning', title: 'Blocked Date', text: 'Please choose another date' });
              this.clear();
            }
          }
        });
      }

      // ========== WISHLIST ==========
      function initWishlist() {
        $(document).on('click', '.wishlist-btn', function (e) {
          e.preventDefault();
          const button = $(this);
          const productId = button.data('id');
          const icon = button.find('i');

          $.ajax({
            url: 'inc/add_to_wishlist.php',
            type: 'POST',
            data: { product_id: productId },
            success: function (response) {
              const data = JSON.parse(response);
              if (data.status === 'added') {
                icon.removeClass('bi-heart').addClass('bi-heart-fill text-danger');
              } else if (data.status === 'removed') {
                icon.removeClass('bi-heart-fill text-danger').addClass('bi-heart');
              }
            }
          });
        });
      }

      // ========== MODAL CLEANUP ==========
      function initModalCleanup() {
        document.querySelectorAll('.modal').forEach(modalEl => {
          modalEl.addEventListener('hidden.bs.modal', function () {
            document.querySelectorAll('.modal-backdrop').forEach(el => el.remove());
            document.body.classList.remove('modal-open');
            document.body.style.overflow = '';
          });
        });
      }

      // ========== INITIALIZE EVERYTHING ==========
      function init() {
        initPincodeModal();
        initPriceCalculation();
        initAddToCart();
        initBuyNow();
        initBuyNowPlaceOrderForm();
        initBuyNowPaymentMethods();
        initBuyNowFlatpickr();
        initPlaceOrderForm();
        initFlatpickr();
        initWishlist();
        initModalCleanup();

        // Autocapitalize first letter of all text fields in modals
        document.querySelectorAll('.modal input[type="text"]:not([name="receiver_phone"]):not([name="delivery_date"]):not([name="area_code"])').forEach(input => {
          input.addEventListener('input', function () {
            if (this.value.length > 0) {
              this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1);
            }
          });
        });

        console.log('✅ All components initialized successfully!');
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
      } else {
        init();
      }

    })();
  </script>
</body>

</html>