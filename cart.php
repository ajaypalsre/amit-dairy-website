<?php
session_start();
require_once 'inc/db.php';
require_once 'inc/config.php';

/* Banner image */
$cartBannerImage = '';
try {
  $stmt = $conn->prepare("SELECT image FROM banners WHERE page_name = ?");
  $stmt->execute(['cart']);
  $row = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($row && !empty($row['image']) && file_exists("admin/" . $row['image'])) {
    $cartBannerImage = "admin/" . $row['image'];
  }
} catch (PDOException $e) {
}

// Handle payment success redirect
if (isset($_GET['payment']) && $_GET['payment'] === 'success') {
  $order_code = $_GET['order_code'] ?? '';
  $amount = $_GET['amount'] ?? 0;
  $total = $_GET['total'] ?? $amount;
  $payment_method = $_GET['payment_method'] ?? '';

  $swalIcon = 'success';
  $swalTitle = 'Payment Successful!';
  $swalHtml = "<p>Your payment of ₹" . number_format($amount, 2) . " has been processed successfully.</p>";

  if ($payment_method === 'cod') {
    $swalTitle = 'Order Placed Successfully!';
    $swalHtml = "<p>Your order for ₹" . number_format($amount, 2) . " has been placed successfully.</p>
                 <p>Please pay the amount on delivery.</p>";
  } elseif (floatval($amount) < floatval($total)) {
    $remaining = floatval($total) - floatval($amount);
    $swalHtml = "<p>Your advance payment of ₹" . number_format($amount, 2) . " has been received.</p>
                 <p class='text-danger'><strong>Remaining Balance: ₹" . number_format($remaining, 2) . "</strong></p>
                 <p>The remaining amount will be paid during delivery.</p>";
  }

  echo "<script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: '$swalIcon',
                title: '$swalTitle',
                html: `
                    $swalHtml
                    <p><strong>Order Code:</strong> " . htmlspecialchars($order_code) . "</p>
                    <p>Your order will be delivered within 2 days.</p>
                `,
                confirmButtonText: 'Continue Shopping',
                allowOutsideClick: false
            }).then(() => {
                fetch('inc/clear_cart', {
                    method: 'POST'
                }).then(() => {
                    window.location.href = 'index';
                });
            });
        });
    </script>";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title>Cart - Amit Dairy & Sweets</title>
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

  <!-- SweetAlert2 CDN -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Flatpickr for date picker -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
  <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

  <style>
    /* CART HERO */
    .cart-hero {
      background: linear-gradient(rgba(0,0,0,.45), rgba(0,0,0,.45)),
        url('<?= $cartBannerImage ?: "assets/img/contact-banner.png" ?>') center/cover no-repeat;
      padding: 42px 0 80px;
      color: #fff;
    }

    .cart-hero .glass {
      backdrop-filter: blur(12px);
      border-radius: 22px;
      padding: 36px 40px;
      max-width: 700px;
      margin: auto;
      box-shadow: 0 20px 50px rgba(0,0,0,.3);
      text-align: center;
    }

    .cart-hero .glass h1 {
      font-weight: 800;
      font-size: 2.4rem;
      color: #fff;
      margin-bottom: 8px;
    }

    .cart-hero .glass p {
      color: rgba(255,255,255,.85);
      font-size: 1.05rem;
      margin: 0;
    }

    .cart-hero .glass .breadcrumb {
      justify-content: center;
      background: transparent;
      margin: 12px 0 0;
      padding: 0;
    }

    .cart-hero .glass .breadcrumb-item a {
      color: #ffe066;
      text-decoration: none;
      font-weight: 600;
    }

    .cart-hero .glass .breadcrumb-item.active {
      color: rgba(255,255,255,.75);
    }

    .cart-hero .glass .breadcrumb-item + .breadcrumb-item::before {
      color: rgba(255,255,255,.5);
    }

    @media(max-width:576px) {
      .cart-hero { padding: 80px 0 60px; }
      .cart-hero .glass h1 { font-size: 1.8rem; }
    }

    .cart-container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 0 15px;
    }

    .cart-header {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
      gap: 15px;
      font-weight: 600;
      padding: 15px;
      background-color: #d1a94a;
      border-radius: 8px;
      margin-bottom: 20px;
      justify-items: center;
    }

    .cart-item {
      display: grid;
      grid-template-columns: 2fr 1fr 1fr 1fr 1fr;
      gap: 15px;
      align-items: center;
      padding: 20px;
      border: 1px solid #e9ecef;
      border-radius: 8px;
      margin-bottom: 15px;
      background: white;
      transition: all 0.3s ease;
    }

    .cart-item:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
    }

    .product-info {
      display: flex;
      align-items: center;
      gap: 15px;
    }

    .product-info img {
      width: 80px;
      height: 80px;
      object-fit: cover;
      border-radius: 8px;
      border: 1px solid #e9ecef;
    }

    .product-details h6 {
      margin: 0 0 5px 0;
      font-weight: 600;
      color: #333;
    }

    .product-details .weight {
      font-size: 0.9rem;
      color: #666;
      margin-bottom: 5px;
    }

    .product-details .price {
      font-weight: 600;
      color: #d1a94a;
    }

    .remove-link {
      display: inline-block;
      padding: 4px 8px;
      background-color: #dc3545;
      color: white;
      font-size: 0.75rem;
      border-radius: 4px;
      text-decoration: none;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .remove-link:hover {
      background-color: #c82333;
      color: white;
    }

    .box-info {
      text-align: center;
    }

    .box-info img {
      width: 50px;
      height: 50px;
      object-fit: cover;
      border-radius: 6px;
      margin-bottom: 5px;
    }

    .box-info .box-name {
      font-weight: 500;
      margin-bottom: 3px;
    }

    .box-info .box-price {
      font-size: 0.9rem;
      color: #666;
    }

    .custom-text-box {
      background-color: #fff8e1;
      border-left: 3px solid #ffc107;
      padding: 10px;
      border-radius: 6px;
      font-size: 0.9rem;
      line-height: 1.4;
    }

    .quantity-controls {
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
    }

    .qty-btn {
      width: 35px;
      height: 35px;
      border: 1px solid #d1a94a;
      background: white;
      color: #d1a94a;
      font-size: 18px;
      cursor: pointer;
      border-radius: 6px;
      display: flex;
      align-items: center;
      justify-content: center;
      transition: all 0.3s ease;
    }

    .qty-btn:hover:not(:disabled) {
      background: #d1a94a;
      color: white;
    }

    .qty-btn:disabled {
      opacity: 0.5;
      cursor: not-allowed;
    }

    .qty-input {
      width: 60px;
      text-align: center;
      border: 1px solid #d1a94a;
      border-radius: 6px;
      padding: 8px;
      font-weight: 500;
      /* Remove numeric spinners */
      -moz-appearance: textfield !important;
    }

    .qty-input::-webkit-outer-spin-button,
    .qty-input::-webkit-inner-spin-button {
      -webkit-appearance: none !important;
      margin: 0 !important;
    }

    .item-subtotal {
      text-align: center;
      background: #f8f9fa;
      padding: 15px;
      border-radius: 10px;
      border: 1px solid #e9ecef;
    }

    .item-subtotal .total-price {
      font-weight: 700;
      font-size: 1.3rem;
      color: #d1a94a;
      margin-bottom: 8px;
    }

    .item-subtotal .breakdown {
      font-size: 0.85rem;
      color: #666;
      line-height: 1.4;
    }

    .item-subtotal .breakdown .product-line {
      color: #28a745;
      font-weight: 500;
    }

    .item-subtotal .breakdown .box-line {
      color: #ffc107;
      font-weight: 500;
    }

    .checkout-section {
      background: linear-gradient(135deg, #fff8e1 0%, #fff3cd 100%);
      padding: 30px;
      border-radius: 15px;
      border: 2px solid #d1a94a;
      margin-top: 30px;
      box-shadow: 0 5px 15px rgba(209, 169, 74, 0.1);
    }

    .subtotal-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px 0;
      border-bottom: 2px solid #d1a94a;
      font-size: 1.2rem;
      font-weight: 600;
      color: #333;
    }

    .calculation-breakdown {
      background: linear-gradient(135deg, #ffffff 0%, #f8f9fa 100%);
      padding: 25px;
      border-radius: 15px;
      margin: 20px 0;
      border: 2px solid #d1a94a;
      box-shadow: 0 5px 15px rgba(209, 169, 74, 0.1);
    }

    .calculation-row {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 8px 0;
      border-bottom: 1px solid #f8f9fa;
    }

    .calculation-row:last-child {
      border-bottom: none;
      font-weight: 700;
      font-size: 1.1rem;
      color: #d1a94a;
      border-top: 2px solid #d1a94a;
      padding-top: 15px;
      margin-top: 10px;
    }

    .calculation-label {
      color: #666;
      font-size: 0.95rem;
    }

    .calculation-value {
      font-weight: 600;
      color: #333;
    }

    .checkout-btn {
      background: linear-gradient(135deg, #d1a94a 0%, #c19a3a 100%);
      color: white;
      font-weight: 600;
      padding: 15px 40px;
      border: none;
      border-radius: 25px;
      cursor: pointer;
      transition: all 0.3s ease;
      width: 100%;
      margin-top: 20px;
      font-size: 1.1rem;
      box-shadow: 0 4px 15px rgba(209, 169, 74, 0.3);
    }

    .checkout-btn:hover:not(:disabled) {
      background: linear-gradient(135deg, #c19a3a 0%, #b08a2a 100%);
      transform: translateY(-2px);
      box-shadow: 0 6px 20px rgba(209, 169, 74, 0.4);
    }

    .checkout-btn:disabled {
      opacity: 0.6;
      cursor: not-allowed;
      transform: none;
      pointer-events: none;
      /* ← YEH IMPORTANT HAI */
    }

    /* SMS Style Success Popup */
    .sms-popup {
      position: fixed;
      top: 20px;
      right: 20px;
      background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
      color: white;
      padding: 20px 25px;
      border-radius: 15px;
      box-shadow: 0 10px 30px rgba(40, 167, 69, 0.3);
      z-index: 9999;
      max-width: 350px;
      transform: translateX(400px);
      transition: transform 0.3s ease;
      border-left: 5px solid #fff;
    }

    .sms-popup.show {
      transform: translateX(0);
    }

    .sms-popup .sms-header {
      display: flex;
      align-items: center;
      margin-bottom: 10px;
    }

    .sms-popup .sms-icon {
      width: 40px;
      height: 40px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-right: 15px;
      font-size: 1.2rem;
    }

    .sms-popup .sms-title {
      font-weight: 700;
      font-size: 1.1rem;
      margin: 0;
    }

    .sms-popup .sms-message {
      font-size: 0.95rem;
      line-height: 1.4;
      margin: 0;
      opacity: 0.95;
    }

    .sms-popup .sms-time {
      font-size: 0.8rem;
      opacity: 0.8;
      margin-top: 8px;
    }

    .empty-cart {
      text-align: center;
      padding: 60px 20px;
      color: #666;
    }

    .empty-cart i {
      font-size: 4rem;
      color: #ddd;
      margin-bottom: 20px;
    }

    /* Modal Styles */
    .modal-content {
      border-radius: 15px;
      border: none;
    }

    .modal-header {
      border-bottom: none;
      padding: 25px 25px 0 25px;
    }

    .modal-body {
      padding: 25px;
    }

    .modal-footer {
      border-top: none;
      padding: 0 25px 25px 25px;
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

    /* Checkout modal placeholder color for inputs */
    #checkoutModal .form-control::placeholder,
    #checkoutModal input::placeholder,
    #checkoutModal textarea::placeholder {
      color: #abb3bc !important;
      opacity: 1 !important;
    }
    /* Vendor prefixes */
    #checkoutModal .form-control:-ms-input-placeholder { color: #abb3bc !important; }
    #checkoutModal .form-control::-ms-input-placeholder { color: #abb3bc !important; }

    /* Show placeholder color when select is empty (invalid), keep dropdown options normal */
    #checkoutModal select.form-control {
      color: #333 !important;
    }
    #checkoutModal select.form-control:invalid {
      color: #abb3bc !important;
    }
    #checkoutModal select.form-control option {
      color: #333 !important;
    }

    .btn-save {
      border: 1px solid #d1a94a;
      background-color: transparent;
      color: #d1a94a;
      transition: all 0.3s ease;
      padding: 8px 16px;
      cursor: pointer;
      border-radius: 20px;
      font-size: 0.9rem;
    }

    .btn-check:checked+.btn-save {
      background-color: #d1a94a;
      color: white;
      border-color: #d1a94a;
    }

    .btn-save:hover {
      background-color: #f8f9fa;
    }

    /* Payment Methods Styles */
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

    /* Responsive */
    @media (max-width: 768px) {

      .cart-header,
      .cart-item {
        grid-template-columns: 1fr;
        gap: 10px;
      }

      .cart-header {
        display: none;
      }

      .product-info {
        flex-direction: column;
        text-align: center;
      }

      .quantity-controls {
        justify-content: center;
      }
    }

    .modal-dialog {
      margin-top: 80px;
    }

    @media (max-width: 768px) {
      .modal-dialog {
        margin-top: 50px;
      }
    }

    /* Extra safety for disabled button */
    .checkout-btn[disabled] {
      pointer-events: none !important;
      opacity: 0.6 !important;
    }
  </style>
</head>

<body class="index-page">
  <?php include('inc/header.php'); ?>

  <main class="main">
    <!-- HERO -->
    <section class="cart-hero">
      <div class="container">
        <div class="glass">
          <h1>🛒 Shopping Cart</h1>
          <p>Review your items and proceed to checkout</p>
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="index">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">Cart</li>
            </ol>
          </nav>
        </div>
      </div>
    </section>

    <?php
    $cartItems = $_SESSION['cart'] ?? [];
    $subtotal = 0;
    $totalItems = 0;

    // Calculate totals
    foreach ($cartItems as $key => $item) {
      $qty = (int) ($item['quantity'] ?? 1);
      $productPrice = floatval($item['product_price'] ?? 0);
      $boxPrice = floatval($item['box_price'] ?? 0);
      $productTotal = $productPrice * $qty;
      $boxTotal = $boxPrice * (int) ($item['box_qty'] ?? 1);
      $itemTotal = $productTotal + $boxTotal;
      $subtotal += $itemTotal;
      $totalItems += $qty;
    }

    // Get minimum order amount
    $stmt = $conn->query("SELECT value FROM settings ORDER BY id DESC LIMIT 1");
    $minAmount = (float) ($stmt->fetchColumn() ?? 300);

    // Get user info if logged in
    $receiver_name = '';
    $receiver_phone = '';
    if (isset($_SESSION['user_id'])) {
      $stmt = $conn->prepare("SELECT full_name, phone FROM users WHERE id = ?");
      $stmt->execute([$_SESSION['user_id']]);
      $user = $stmt->fetch(PDO::FETCH_ASSOC);
      if ($user) {
        $receiver_phone = $user['phone'];
      }

      // Fetch saved addresses
      $addrStmt = $conn->prepare("SELECT * FROM address WHERE user_id = ? ORDER BY id DESC");
      $addrStmt->execute([$_SESSION['user_id']]);
      $savedAddresses = $addrStmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // Get blocked dates and time slots
    $stmt = $conn->query("SELECT DISTINCT blocked_date FROM blocked_slots WHERE blocked_date IS NOT NULL AND blocked_date != ''");
    $blockedDates = json_encode($stmt->fetchAll(PDO::FETCH_COLUMN));

    $stmt = $conn->query("SELECT DISTINCT start_time, end_time FROM blocked_slots WHERE start_time IS NOT NULL AND end_time IS NOT NULL ORDER BY start_time");
    $timeSlots = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 🟢 Fetch Payment Slabs for Frontend
    $stmt = $conn->query("SELECT min_km, max_km, advance_percentage FROM payment_slabs WHERE status = 1");
    $paymentSlabs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // 🟢 Calculate Total Weight for Slab Logic
    $totalWeightKg = 0;
    foreach ($cartItems as $item) {
        $qty = (int)($item['quantity'] ?? 1);
        preg_match('/^([\d.]+)\s*([a-zA-Z]*)$/', $item['product_weight'] ?? '1kg', $matches);
        $wValue = isset($matches[1]) ? (float)$matches[1] : 1;
        $wUnit = strtolower($matches[2] ?? 'kg');
        if ($wUnit == 'g' || $wUnit == 'gram' || $wUnit == 'grams') $wValue /= 1000;
        $totalWeightKg += ($wValue * $qty);
    }
    ?>

    <div class="cart-container">
      <?php if (!empty($cartItems)): ?>
        <div class="cart-header">
          <div>Product</div>
          <div>Box</div>
          <div>Custom Text</div>
          <div>Quantity</div>
          <div>Subtotal</div>
        </div>

        <?php foreach ($cartItems as $cartKey => $item):
          $qty = (int) ($item['quantity'] ?? 1);
          $productPrice = floatval($item['product_price'] ?? 0);
          $boxPrice = floatval($item['box_price'] ?? 0);
          $productTotal = $productPrice * $qty;
          $boxTotal = $boxPrice * (int) ($item['box_qty'] ?? 1);
          $itemTotal = $productTotal + $boxTotal;

          // Get product limits
          $stmt = $conn->prepare("SELECT min_order, max_order, weight_type FROM products WHERE id = ?");
          $stmt->execute([$item['product_id']]);
          $productLimits = $stmt->fetch(PDO::FETCH_ASSOC);
          $minOrder = (int) ($productLimits['min_order'] ?? 1);
          $maxOrder = (int) ($productLimits['max_order'] ?? 999);
          $weightType = $productLimits['weight_type'] ?? 'kg';

          // Calculate weight
          $productWeight = $item['product_weight'] ?? '1kg';
          preg_match('/^([\d.]+)\s*([a-zA-Z]*)$/', $productWeight, $matches);
          $weightValue = isset($matches[1]) ? (float) $matches[1] : 1;
          $weightUnit = !empty($matches[2]) ? $matches[2] : $weightType;
          $totalWeight = $weightValue * $qty;
          ?>
          <div class="cart-item" data-cart-key="<?= htmlspecialchars($cartKey) ?>">
            <!-- Product Info -->
            <div class="product-info">
              <img src="<?= $base_url ?>storage/<?= htmlspecialchars($item['product_image']) ?>" alt="
              <?= htmlspecialchars($item['product_name']) ?>">
              <div class="product-details">
                <div style="margin-bottom: 5px;">
                  <h6 style="margin: 0;">
                    <?= htmlspecialchars($item['product_name']) ?>
                  </h6>
                </div>
                <div class="weight">
                  <?= $weightValue ?>
                  <?= $weightUnit ?> ×
                  <?= $qty ?> =
                  <?= $totalWeight ?>
                  <?= $weightUnit ?>
                </div>
                <div class="price">₹
                  <?= number_format($productPrice, 2) ?>
                </div>
              </div>
            </div>

            <!-- Box Info -->
            <div class="box-info">
              <?php if (!empty($item['box_image'])): ?>
                <img src="<?= $base_url ?>storage/<?= htmlspecialchars($item['box_image']) ?>"
                  alt="<?= htmlspecialchars($item['box_name']) ?>">
              <?php endif; ?>

              <div class="box-name">
                <?= htmlspecialchars($item['box_name'] ?: 'No Box') ?>
              </div>
              <div class="box-price">₹
                <?= number_format($boxPrice, 2) ?>
              </div>

              <?php if (!empty($item['box_qty'])): ?>
                <div class="box-qty">Number of Boxes:
                  <?= (int) $item['box_qty'] ?>
                </div>
              <?php endif; ?>
            </div>

            <!-- Custom Text -->
            <div>
              <?php if (!empty($item['custom_text'])): ?>
                <div class="custom-text-box">
                  <?= nl2br(htmlspecialchars($item['custom_text'])) ?>
                </div>
              <?php else: ?>
               <div class="text-muted text-center">—</div>
              <?php endif; ?>
            </div>

            <!-- Quantity Controls -->
            <div class="quantity-controls">
              <button type="button" class="qty-btn decrease-qty" data-cart-key="<?= htmlspecialchars($cartKey) ?>" <?= $qty <= $minOrder ? 'disabled' : '' ?>>−</button>
              <input type="number" class="qty-input" data-cart-key="<?= htmlspecialchars($cartKey) ?>"
                data-min="<?= $minOrder ?>" data-max="<?= $maxOrder ?>" value="<?= $qty ?>" min="<?= $minOrder ?>"
                max="<?= $maxOrder ?>" readonly>
              <button type="button" class="qty-btn increase-qty" data-cart-key="<?= htmlspecialchars($cartKey) ?>" <?= $qty >= $maxOrder ? 'disabled' : '' ?>>+</button>
            </div>

            <!-- Subtotal -->
            <div class="item-subtotal">
              <div class="total-price">₹
                <?= number_format($itemTotal, 2) ?>
              </div>
              <div class="breakdown">
                <div class="product-line">Product: ₹
                  <?= number_format($productPrice, 2) ?> ×
                  <?= $qty ?> =
                  ₹
                  <?= number_format($productTotal, 2) ?>
                </div>
                <?php if ($boxTotal > 0): ?>
                  <div class="box-line">Box: ₹
                    <?= number_format($boxPrice, 2) ?> ×
                    <?= (int) ($item['box_qty'] ?? 1) ?> =
                    ₹
                    <?= number_format($boxTotal, 2) ?>
                  </div>
                <?php endif; ?>
              </div>
              <a href="inc/remove_from_cart?key=<?= urlencode($cartKey) ?>" class="remove-link remove-item"
                title="Remove item">
                Remove
              </a>
            </div>
          </div>
        <?php endforeach; ?>

        <!-- Checkout Section -->
        <div class="checkout-section">
          <div class="subtotal-row d-flex justify-content-between align-items-center mb-3">
            <span>Total Items:
              <?= $totalItems ?>
            </span>
            <span>Subtotal: ₹
              <?= number_format($subtotal, 2) ?>
            </span>
          </div>

          <!-- Detailed Calculation Breakdown -->
          <div class="calculation-breakdown">
            <h6 class="mb-3 fw-bold text-center">Order Calculation Breakdown</h6>
            <?php 
            $deliveryCharges = 0; 
            foreach ($cartItems as $item):
              $qty = (int)($item['quantity'] ?? 1);
              $pPrice = floatval($item['product_price'] ?? 0);
              $pTotal = $pPrice * $qty;
              $weight = $item['product_weight'] ?? '';
            ?>
            <div class="calculation-row">
               <span class="calculation-label"><?= htmlspecialchars($item['product_name']) ?> (<?= $weight ?> x <?= $qty ?>):</span>
               <span class="calculation-value">₹<?= number_format($pTotal, 2) ?></span>
            </div>
            
            <?php 
              if (!empty($item['box_name']) && $item['box_name'] !== '-'):
                $bPrice = floatval($item['box_price'] ?? 0);
                $bQty = (int)($item['box_qty'] ?? 1);
                $bTotal = $bPrice * $bQty;
            ?>
            <div class="calculation-row">
               <span class="calculation-label"><?= htmlspecialchars($item['box_name']) ?> (x<?= $bQty ?>):</span>
               <span class="calculation-value">₹<?= number_format($bTotal, 2) ?></span>
            </div>
            <?php endif; endforeach; ?>

            <div class="calculation-row">
               <span class="calculation-label">Delivery Charges:</span>
               <span class="calculation-value"><?= $deliveryCharges == 0 ? 'Free' : '₹' . number_format($deliveryCharges, 2) ?></span>
            </div>

            <div class="calculation-row mt-3 pt-3" style="border-top: 2px solid #d1a94a;">
              <span class="calculation-label fw-bold" style="color: #333;">Total Payable Amount:</span>
              <span class="calculation-value fw-bold fs-5 text-success">₹<?= number_format($subtotal + $deliveryCharges, 2) ?></span>
            </div>

            <?php if ($subtotal < $minAmount): ?>
              <div class="alert alert-warning mt-3 mb-0">
                <i class="bi bi-exclamation-triangle me-2"></i>
                Minimum order amount is ₹
                <?= number_format($minAmount, 2) ?>. Add more items to proceed.
              </div>
            <?php endif; ?>
          </div>

          <div class="d-flex justify-content-end">
            <button type="button" class="checkout-btn w-auto" data-subtotal="<?= $subtotal ?>"
              data-minimum="<?= $minAmount ?>" <?= $subtotal < $minAmount ? 'disabled' : '' ?>>
              <i class="bi bi-cart-check me-2"></i>Proceed to Checkout
            </button>
          </div>
          <script>
            const isLoggedIn = <?= isset($_SESSION['user_id']) ? 'true' : 'false' ?>;
          </script>
        </div>

      <?php else: ?>
        <div class="empty-cart">
          <i class="bi bi-cart-x"></i>
          <h4>Your cart is empty</h4>
          <p>Add some delicious products to your cart to get started!</p>
          <a href="index#featured-categories" class="btn btn-warning">Continue Shopping</a>
        </div>
      <?php endif; ?>
    </div>

    <!-- SMS Style Success Popup -->
    <div id="smsPopup" class="sms-popup">
      <div class="sms-header">
        <div class="sms-icon">
          <i class="bi bi-check-circle"></i>
        </div>
        <h6 class="sms-title">Order Successful!</h6>
      </div>
      <p class="sms-message" id="smsMessage">Your order has been placed successfully.</p>
      <div class="sms-time" id="smsTime"></div>
    </div>

    <!-- Checkout Modal -->
    <div class="modal fade" id="checkoutModal" tabindex="-1" aria-labelledby="checkoutModalLabel" aria-hidden="true">
      <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <form id="placeOrderForm" method="post" class="modal-content border-0 shadow rounded-4 bg-white">
          <input type="hidden" name="address_id" id="modal_address_id" value="">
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

            <!-- Address Selection -->
            <?php if (!empty($savedAddresses)): ?>
              <div class="mb-4">
                <label class="form-label small fw-bold">Select Saved Address</label>
                <div class="d-flex flex-nowrap overflow-auto gap-3 pb-2 address-selection-container">
                  <?php foreach ($savedAddresses as $addr): ?>
                    <div class="address-card-lite p-3 rounded-3 border flex-shrink-0" 
                         style="min-width: 200px; cursor: pointer; transition: 0.3s;"
                         data-id="<?= $addr['id'] ?>"
                         data-house="<?= htmlspecialchars($addr['house_block']) ?>"
                         data-area="<?= htmlspecialchars($addr['area_road']) ?>"
                         data-city="<?= htmlspecialchars($addr['city']) ?>"
                         data-state="<?= htmlspecialchars($addr['state']) ?>"
                         data-pincode="<?= htmlspecialchars($addr['pincode']) ?>"
                         data-saveas="<?= htmlspecialchars($addr['save_as']) ?>"
                         data-name="<?= htmlspecialchars($addr['full_name']) ?>"
                         data-phone="<?= htmlspecialchars($addr['phone']) ?>"
                         onclick="selectSavedAddress(this)">
                      <div class="d-flex justify-content-between align-items-center mb-1">
                        <span class="badge bg-light text-dark border"><?= htmlspecialchars($addr['save_as']) ?></span>
                      </div>
                      <div class="small text-truncate"><?= htmlspecialchars($addr['house_block']) . ', ' . htmlspecialchars($addr['area_road']) ?></div>
                      <div class="small text-muted"><?= htmlspecialchars($addr['city']) . ', ' . htmlspecialchars($addr['state']) ?></div>
                    </div>
                  <?php endforeach; ?>
                </div>
              </div>
            <?php endif; ?>

            <!-- Address Fields -->
            <div class="row g-3 mb-3">
              <div class="col-6">
                <label class="form-label small">House/Flat/Block <span class="text-danger">*</span></label>
                <input type="text" class="form-control rounded-3" name="house_block" id="modal_house" 
                       placeholder="e.g. Flat 101" required autocapitalize="words">
              </div>
              <div class="col-6">
                <label class="form-label small">Apartment/Road/Area <span class="text-danger">*</span></label>
                <input type="text" class="form-control rounded-3" name="area_road" id="modal_area" 
                       placeholder="e.g. Sector 15" required autocapitalize="words">
              </div>
            </div>

            <div class="row g-3 mb-3">
              <div class="col-md-4">
                <label class="form-label small">City <span class="text-danger">*</span></label>
                <input type="text" class="form-control rounded-3" name="city" id="modal_city" 
                       placeholder="e.g. Mohali" required autocapitalize="words">
              </div>
              <div class="col-md-4">
                <label class="form-label small">State <span class="text-danger">*</span></label>
                <input type="text" class="form-control rounded-3" name="state" id="modal_state" 
                       placeholder="e.g. Punjab" required autocapitalize="words">
              </div>
              <div class="col-md-4">
                <label class="form-label small">Pincode <span class="text-danger">*</span></label>
                <input type="text" class="form-control rounded-3" name="pincode" id="modal_pincode" 
                       placeholder="e.g. 140301" required maxlength="6" pattern="[0-9]{6}"
                       oninput="this.value=this.value.replace(/[^0-9]/g,'')">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label small">Landmark / Extra Details</label>
              <input type="text" class="form-control rounded-3" name="address_details" id="modal_details"
                placeholder="e.g. Near City Mall" autocapitalize="words">
            </div>

            <!-- Save As Buttons -->
            <label class="form-label small d-block mb-2">Save As</label>
            <div class="mb-4 d-flex flex-wrap gap-2">
              <?php foreach (['Home', 'Work', 'Friends & Family', 'Others'] as $option): ?>
                <div>
                  <input type="radio" class="btn-check" name="save_as"
                    id="save_as_<?= strtolower(str_replace(' ', '_', $option)) ?>" value="<?= $option ?>" <?= $option === 'Home' ? 'checked' : '' ?>>
                  <label class="btn-save px-3" for="save_as_<?= strtolower(str_replace(' ', '_', $option)) ?>">
                    <?= $option ?>
                  </label>
                </div>
              <?php endforeach; ?>
            </div>

            <!-- Delivery Date & Time -->
            <div class="mb-3">
              <label class="form-label small">Delivery Date</label>
              <div class="position-relative">
                <input type="text" class="form-control rounded-3" name="delivery_date" id="delivery_date"
                  required placeholder="Select a delivery date">
                <i class="bi bi-chevron-down position-absolute top-50 end-0 translate-middle-y me-3" style="pointer-events: none; color: #6b4f10;"></i>
              </div>
            </div>

            <div class="mb-4">
              <label class="form-label small">Delivery Time</label>
              <div class="position-relative">
                <select class="form-control rounded-3" name="delivery_time" id="delivery_time" required>
                  <option value="">Select Delivery Time</option>
                    <?php foreach ($timeSlots as $time): ?>
                  <?php
                  $startFormatted = date("g:i A", strtotime($time['start_time']));
                  $endFormatted = date("g:i A", strtotime($time['end_time']));
                  $label = "$startFormatted - $endFormatted";
                  $value = $time['start_time'] . '-' . $time['end_time'];
                  ?>
                  <option value="<?= htmlspecialchars($value) ?>">
                    <?= $label ?>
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
                value="<?= htmlspecialchars($receiver_name) ?>" placeholder="Enter receiver's full name" required autocapitalize="words">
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
                  <input type="radio" class="btn-check" name="payment_method" id="cod_cart" value="cod" checked>
                  <label class="payment-method-card" for="cod_cart">
                    <div class="payment-icon">
                      <i class="bi bi-cash-coin text-success"></i>
                    </div>
                    <div class="payment-details">
                      <div class="payment-name">Cash on Delivery</div>
                      <div class="payment-desc">Pay when you receive your order</div>
                    </div>
                  </label>
                </div>

                <!-- Online Payment -->
                <div class="payment-option">
                  <input type="radio" class="btn-check" name="payment_method" id="online_cart" value="online">
                  <label class="payment-method-card" for="online_cart">
                    <div class="payment-icon">
                      <i class="bi bi-credit-card text-primary"></i>
                    </div>
                    <div class="payment-details">
                      <div class="payment-name">Online Payment</div>
                      <div class="payment-desc">Credit/Debit Card, UPI, Net Banking</div>
                    </div>
                  </label>
                </div>

                <!-- UPI Payment -->
                <!-- <div class="payment-option">
                  <input type="radio" class="btn-check" name="payment_method" id="upi_cart" value="upi">
                  <label class="payment-method-card" for="upi_cart">
                    <div class="payment-icon">
                      <i class="bi bi-phone text-warning"></i>
                    </div>
                    <div class="payment-details">
                      <div class="payment-name">UPI Payment</div>
                      <div class="payment-desc">Google Pay, PhonePe, Paytm, BHIM</div>
                    </div>
                  </label>
                </div> -->


              </div>
            </div>

            <!-- Payment Details (shown for online/UPI) -->
            <div id="paymentDetails" class="mb-4" style="display: none;">
              <div class="alert alert-warning">
                <h6><i class="bi bi-shield-check me-2"></i>Secure Payment</h6>
                <p class="mb-0 small">You will be redirected to the payment gateway after placing the order.</p>
              </div>
            </div>

            <!-- COD Details (shown for COD) -->
            <div id="codDetails" class="mb-4">
              <div class="alert alert-success">
                <h6><i class="bi bi-info-circle me-2"></i>Cash on Delivery</h6>
                <p class="mb-0 small">Pay when you receive your order.</p>
              </div>
            </div>

            <!-- Total Amount Display -->
            <div class="mb-4 p-3 bg-light rounded-3 border">
              <?php 
              $deliveryCharges = 0; 
              foreach ($cartItems as $item):
                $qty = (int)($item['quantity'] ?? 1);
                $pPrice = floatval($item['product_price'] ?? 0);
                $pTotal = $pPrice * $qty;
                $weight = $item['product_weight'] ?? '';
              ?>
              <div class="d-flex justify-content-between mb-1 small text-muted">
                 <span><?= htmlspecialchars($item['product_name']) ?> (<?= $weight ?> x <?= $qty ?>):</span>
                 <span>₹<?= number_format($pTotal, 2) ?></span>
              </div>
              
              <?php 
                if (!empty($item['box_name']) && $item['box_name'] !== '-'):
                  $bPrice = floatval($item['box_price'] ?? 0);
                  $bQty = (int)($item['box_qty'] ?? 1);
                  $bTotal = $bPrice * $bQty;
              ?>
              <div class="d-flex justify-content-between mb-1 small text-muted">
                 <span><?= htmlspecialchars($item['box_name']) ?> (x<?= $bQty ?>):</span>
                 <span>₹<?= number_format($bTotal, 2) ?></span>
              </div>
              <?php endif; endforeach; ?>

              <div class="d-flex justify-content-between mt-2 text-muted" style="font-size: 0.875rem;">
                 <span>Delivery Charges:</span>
                 <span><?= $deliveryCharges == 0 ? 'Free' : '₹' . number_format($deliveryCharges, 2) ?></span>
              </div>
              <hr class="my-2" style="border-top: 1px dashed #ccc; background: transparent;">
              <div class="d-flex justify-content-between align-items-center mt-2">
                <span class="fw-bold text-dark">Total Amount:</span>
                <span class="fw-bold fs-5 text-dark" id="cartTotalAmount">₹<?= number_format($subtotal + $deliveryCharges, 2) ?></span>
              </div>

              <!-- 🟡 Advance Payment Breakdown -->
              <div id="advanceBreakdown" style="display: none;">
                <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top">
                  <span class="fw-bold text-primary">Payable Now (<span id="advancePercentDisplay">0</span>%):</span>
                  <span class="fw-bold fs-5 text-primary" id="payableNowAmount">₹0.00</span>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-1">
                  <span class="text-muted small">Remaining at Delivery:</span>
                  <span class="text-muted small" id="remainingAmount">₹0.00</span>
                </div>
              </div>
              
              <div id="codNotice" class="mt-2 pt-2 border-top border-secondary-subtle">
                <div class="d-flex justify-content-between align-items-center">
                  <span class="fw-bold text-success">Total Payable at Delivery:</span>
                  <span class="fw-bold fs-5 text-success">₹<?= number_format($subtotal + $deliveryCharges, 2) ?></span>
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

    <script>
      function selectSavedAddress(elem) {
        // Toggle visual selection
        document.querySelectorAll('.address-card-lite').forEach(card => {
          card.classList.remove('border-warning', 'bg-light');
          card.style.borderColor = '#dee2e6';
        });
        elem.classList.add('border-warning', 'bg-light');
        elem.style.borderColor = '#ffc107';

        // Auto-fill form
        document.getElementById('modal_house').value = elem.dataset.house;
        document.getElementById('modal_area').value = elem.dataset.area;
        document.getElementById('modal_city').value = elem.dataset.city;
        document.getElementById('modal_state').value = elem.dataset.state;
        document.getElementById('modal_pincode').value = elem.dataset.pincode;
        document.getElementById('modal_address_id').value = elem.dataset.id;
        
        // Find and select save_as radio
        const saveAs = elem.dataset.saveas;
        const radio = document.querySelector(`input[name="save_as"][value="${saveAs}"]`);
        if (radio) radio.checked = true;

        // Optionally update receiver info if matched
        if (elem.dataset.name) document.querySelector('input[name="receiver_name"]').value = elem.dataset.name;
        if (elem.dataset.phone) document.querySelector('input[name="receiver_phone"]').value = elem.dataset.phone;
      }

      document.addEventListener('DOMContentLoaded', function () {
        // Autocapitalize first letter of all text fields in checkout form
        document.querySelectorAll('#placeOrderForm input[type="text"]:not([name="receiver_phone"]):not([name="delivery_date"])').forEach(input => {
          input.addEventListener('input', function () {
            if (this.value.length > 0) {
              this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1);
            }
          });
        });

        // Initialize date picker
        const blockedDates = <?= $blockedDates ?>;
        const today = new Date();
        const tomorrow = new Date(today);
        tomorrow.setDate(today.getDate() + 1);

        const formatDate = d => d.toISOString().split('T')[0];
        blockedDates.push(formatDate(today));
        blockedDates.push(formatDate(tomorrow));

        flatpickr("#delivery_date", {
          dateFormat: "Y-m-d",
          minDate: new Date(),
          disable: blockedDates,
          onDayCreate: function (_, __, ___, dayElem) {
            const dateObj = dayElem.dateObj;
            const dateStr = dateObj.getFullYear() + '-' +
              String(dateObj.getMonth() + 1).padStart(2, '0') + '-' +
              String(dateObj.getDate()).padStart(2, '0');

            if (blockedDates.includes(dateStr)) {
              dayElem.classList.add("blocked-date");
              dayElem.style.backgroundColor = "#f8d7da";
              dayElem.style.color = "#842029";
              dayElem.style.border = "1px solid #dc3545";
              dayElem.style.opacity = "0.6";
              dayElem.style.cursor = "not-allowed";
            }
          }
        });

        // Quantity controls functions
        function updateQuantity(cartKey, action) {
          const cartItem = document.querySelector(`[data-cart-key="${cartKey}"]`);
          const qtyInput = cartItem.querySelector('.qty-input');
          const decreaseBtn = cartItem.querySelector('.decrease-qty');
          const increaseBtn = cartItem.querySelector('.increase-qty');

          let currentQty = parseInt(qtyInput.value);
          const minQty = parseInt(qtyInput.dataset.min);
          const maxQty = parseInt(qtyInput.dataset.max);

          if (action === 'increase' && currentQty < maxQty) {
            currentQty++;
          } else if (action === 'decrease' && currentQty > minQty) {
            currentQty--;
          } else {
            return;
          }

          qtyInput.value = currentQty;
          decreaseBtn.disabled = currentQty <= minQty;
          increaseBtn.disabled = currentQty >= maxQty;
          updateCartItem(cartKey, currentQty);
        }

        function updateCartItem(cartKey, quantity) {
          const formData = new URLSearchParams();
          formData.append('cart_key', cartKey);
          formData.append('product_qty', quantity);

          fetch('inc/update_cart', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: formData.toString()
          })
            .then(res => res.json())
            .then(data => {
              if (data.success) {
                location.reload(); // Simple reload to update all totals
              }
            })
            .catch(error => console.error('Error:', error));
        }

        // Event listeners for quantity
        document.querySelectorAll('.decrease-qty').forEach(btn => {
          btn.addEventListener('click', function () {
            updateQuantity(this.dataset.cartKey, 'decrease');
          });
        });

        document.querySelectorAll('.increase-qty').forEach(btn => {
          btn.addEventListener('click', function () {
            updateQuantity(this.dataset.cartKey, 'increase');
          });
        });

        document.querySelectorAll('.qty-input').forEach(input => {
          input.addEventListener('change', function () {
            const cartKey = this.dataset.cartKey;
            let qty = parseInt(this.value);
            const minQty = parseInt(this.dataset.min);
            const maxQty = parseInt(this.dataset.max);

            if (isNaN(qty) || qty < minQty) qty = minQty;
            if (qty > maxQty) qty = maxQty;

            this.value = qty;
            updateCartItem(cartKey, qty);
          });
        });

        // CHECKOUT BUTTON - FIXED VERSION
        const checkoutBtn = document.querySelector('.checkout-btn');
        if (checkoutBtn) {
          checkoutBtn.addEventListener('click', function (e) {
            e.preventDefault();

            // IMPORTANT: Agar button disabled hai to kuch mat karo
            if (this.disabled) {
              console.log('Button is disabled - amount less than minimum');
              return false;
            }

            // Login check
            if (!isLoggedIn) {
              Swal.fire({
                icon: 'warning',
                title: 'Login Required',
                text: 'Please login first to proceed to checkout.',
                confirmButtonText: 'Go to Login',
                showCancelButton: true,
                cancelButtonText: 'Cancel'
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = 'login';
                }
              });
              return;
            }

            const subtotal = parseFloat(this.dataset.subtotal);
            const minimum = parseFloat(this.dataset.minimum);

            // Extra safety check
            if (subtotal < minimum) {
              Swal.fire({
                icon: 'warning',
                title: 'Minimum Order Required',
                html: `
                  <div style="text-align: center;">
                    <p style="font-size: 1.2rem; margin-bottom: 10px;">Your total: <strong style="color: #d33;">₹${subtotal.toFixed(2)}</strong></p>
                    <p style="font-size: 1.2rem; margin-bottom: 15px;">Minimum required: <strong style="color: #28a745;">₹${minimum.toFixed(2)}</strong></p>
                    <p style="color: #d1a94a; font-weight: 600; font-size: 1.1rem;">Need ₹${(minimum - subtotal).toFixed(2)} more</p>
                  </div>
                `,
                confirmButtonText: 'Continue Shopping',
                confirmButtonColor: '#d1a94a',
                allowOutsideClick: false
              }).then((result) => {
                if (result.isConfirmed) {
                  window.location.href = 'index';
                }
              });
              return;
            }

            // Open checkout modal
            const checkoutModal = document.getElementById('checkoutModal');
            if (checkoutModal) {
              const modal = new bootstrap.Modal(checkoutModal);
              modal.show();
              updateAdvanceDisplay();
            }
          });
        }

        // 🟢 Advance Payment Logic
        const paymentSlabs = <?= json_encode($paymentSlabs) ?>;
        const totalWeightKg = <?= $totalWeightKg ?>;
        const cartSubtotal = <?= $subtotal ?>;

        function getAdvancePercentage() {
          const slab = paymentSlabs.find(s => totalWeightKg >= parseFloat(s.min_km) && totalWeightKg <= parseFloat(s.max_km));
          return slab ? parseFloat(slab.advance_percentage) : 100;
        }

        function updateAdvanceDisplay() {
          const paymentMethod = document.querySelector('input[name="payment_method"]:checked').value;
          const advanceBreakdown = document.getElementById('advanceBreakdown');
          const codNotice = document.getElementById('codNotice');
          const advancePercent = getAdvancePercentage();
          
          if (paymentMethod === 'online') {
            const payableNow = (cartSubtotal * advancePercent) / 100;
            const remaining = cartSubtotal - payableNow;
            
            document.getElementById('advancePercentDisplay').textContent = advancePercent;
            document.getElementById('payableNowAmount').textContent = '₹' + payableNow.toLocaleString('en-IN', {minimumFractionDigits: 2});
            document.getElementById('remainingAmount').textContent = '₹' + remaining.toLocaleString('en-IN', {minimumFractionDigits: 2});
            
            advanceBreakdown.style.display = 'block';
            codNotice.style.display = 'none';
          } else {
            advanceBreakdown.style.display = 'none';
            codNotice.style.display = 'block';
          }
        }

        // Payment method selection
        document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
          radio.addEventListener('change', function () {
            updateAdvanceDisplay();
            const paymentMethod = this.value;
            const paymentDetails = document.getElementById('paymentDetails');
            const codDetails = document.getElementById('codDetails');

            if (paymentMethod === 'cod') {
              paymentDetails.style.display = 'none';
              codDetails.style.display = 'block';
            } else {
              paymentDetails.style.display = 'block';
              codDetails.style.display = 'none';
            }
          });
        });

        // Form submission
        document.getElementById('placeOrderForm').addEventListener('submit', function (e) {
          e.preventDefault();

          const formData = new FormData(this);
          const submitBtn = this.querySelector('button[type="submit"]');
          const subtotal = parseFloat(document.querySelector('.checkout-btn').dataset.subtotal);
          const minimum = parseFloat(document.querySelector('.checkout-btn').dataset.minimum);

          // Final minimum order check
          if (subtotal < minimum) {
            Swal.fire({
              icon: 'warning',
              title: 'Minimum Order Required',
              text: `Order total must be at least ₹${minimum.toFixed(2)}`,
              confirmButtonText: 'OK'
            });
            return;
          }

          submitBtn.disabled = true;
          submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Processing...';

          fetch('inc/place_order', {
            method: 'POST',
            body: formData
          })
            .then(res => res.json())
            .then(data => {
              submitBtn.disabled = false;
              submitBtn.innerHTML = 'Place Order';

              if (data.success) {
                if (data.payment_redirect) {
                  const paymentMethod = formData.get('payment_method');
                  if (paymentMethod === 'cod') {
                    Swal.fire({
                      icon: 'success',
                      title: 'Order Placed Successfully!',
                      text: data.message,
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
                        window.location.href = 'cart';
                      }
                    });
                  } else {
                    window.location.href = data.payment_redirect;
                  }
                } else {
                  Swal.fire({
                    icon: 'success',
                    title: '🎉 Order Placed Successfully!',
                    text: data.message,
                    confirmButtonText: 'Continue Shopping',
                    allowOutsideClick: false
                  }).then(() => {
                    window.location.href = 'cart?payment=success&order_code=' + data.order_code + '&amount=' + data.subtotal;
                  });
                }
              } else {
                Swal.fire({
                  icon: 'error',
                  title: 'Order Failed',
                  text: data.error || 'Something went wrong.',
                  confirmButtonText: 'OK'
                });
              }
            })
            .catch(error => {
              console.error('Error:', error);
              submitBtn.disabled = false;
              submitBtn.innerHTML = 'Place Order';
              Swal.fire({
                icon: 'error',
                title: 'Network Error',
                text: 'Please try again.',
                confirmButtonText: 'OK'
              });
            });
        });

        // Remove item confirmation
        document.querySelectorAll('.remove-item').forEach(link => {
          link.addEventListener('click', function (e) {
            e.preventDefault();
            const url = this.getAttribute('href');

            Swal.fire({
              title: 'Remove Item?',
              text: "Are you sure you want to remove this product?",
              icon: 'warning',
              showCancelButton: true,
              confirmButtonColor: '#d33',
              cancelButtonColor: '#6c757d',
              confirmButtonText: 'Yes, Remove It',
              cancelButtonText: 'Cancel'
            }).then((result) => {
              if (result.isConfirmed) {
                window.location.href = url;
              }
            });
          });
        });
      });
    </script>
  </main>

  <?php include('inc/footer.php'); ?>

  <!-- Vendor JS Files -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
</body>

</html>