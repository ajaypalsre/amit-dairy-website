<?php
session_start();
require_once __DIR__ . '/inc/config.php';

if (!isset($_SESSION['user_id'])) {
  header("Location: login");
  exit();
}

$user_id = $_SESSION['user_id'];
require_once 'inc/db.php';

// Fetch User Info for Sidebar
$userStmt = $conn->prepare("SELECT full_name, profile_image FROM users WHERE id = ?");
$userStmt->execute([$user_id]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);
$fullname = $user ? $user['full_name'] : 'Guest';
$profileImage = $user['profile_image'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Amit Dairy & Sweets | Order History</title>

  <!-- ✅ Restored All Original Links for Header/Footer Icons & Styling -->
  <link href="assets/img/logo.webp" rel="icon">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Inter:wght@400;500;600&display=swap"
    rel="stylesheet">

  <style>
    /* Isolated Dashboard Styles */
    .dashboard-content-area {
      background: #f8fafc;
      /* Specific background for dashboard */
      padding: 50px 0;
      min-height: 70vh;
    }

    .premium-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(0, 0, 0, 0.05);
      border-radius: 24px;
      box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.08);
      padding: 1.5rem;
    }

    .nav-menu .nav-item {
      display: flex;
      align-items: center;
      padding: 12px 18px;
      border-radius: 14px;
      color: #64748b;
      text-decoration: none;
      font-weight: 500;
      transition: 0.3s;
      margin-bottom: 5px;
    }

    .nav-menu .nav-item i {
      width: 30px;
      font-size: 1.1rem;
    }

    .nav-menu .nav-item:hover {
      background: rgba(124, 58, 237, 0.05);
      color: #7c3aed;
      transform: translateX(4px);
    }

    .nav-menu .nav-item.active {
      background: linear-gradient(135deg, #7c3aed 0%, #2563eb 100%);
      color: white;
      box-shadow: 0 10px 20px -5px rgba(124, 58, 237, 0.3);
    }

    .profile-circle {
      width: 80px;
      height: 80px;
      border-radius: 50%;
      border: 3px solid #fff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      margin: 0 auto;
      overflow: hidden;
    }

    .profile-circle img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .order-history-card {
      background: white;
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 24px;
      margin-bottom: 24px;
      transition: 0.3s;
    }

    .order-history-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.05);
    }

    .order-status-badge {
      padding: 6px 14px;
      border-radius: 10px;
      font-size: 0.75rem;
      font-weight: 700;
      text-transform: uppercase;
      letter-spacing: 0.5px;
    }

    .status-preparing {
      background: #fef3c7;
      color: #d97706;
    }

    .status-other {
      background: #f1f5f9;
      color: #475569;
    }

    .product-thumb {
      width: 70px;
      height: 70px;
      border-radius: 12px;
      object-fit: cover;
      border: 1px solid #f1f5f9;
    }

    .btn-reorder {
      background: #7c3aed;
      color: white;
      border: none;
      border-radius: 12px;
      padding: 8px 18px;
      font-weight: 600;
    }

    .btn-cancel-custom {
      background: #fff1f2;
      color: #e11d48;
      border: 1.5px solid #fecdd3;
      border-radius: 12px;
      padding: 8px 18px;
      font-weight: 600;
    }

    .logout-btn-custom {
      background: #fff;
      color: #ef4444;
      border: 2px solid #fee2e2;
      border-radius: 14px;
      padding: 10px;
      font-weight: 600;
      text-decoration: none;
      display: block;
      width: 100%;
      text-align: center;
    }

    .logout-btn-custom:hover {
      background: #ef4444;
      color: white;
    }

    .Outfit {
      font-family: 'Outfit', sans-serif;
      font-weight: 700;
    }

    .orders-list {
      max-height: 530px;
      overflow-y: auto;
      padding-right: 10px;
    }

    .orders-list::-webkit-scrollbar {
      width: 6px;
    }
    .orders-list::-webkit-scrollbar-track {
      background: #f8fafc;
      border-radius: 4px;
    }
    .orders-list::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }
    .orders-list::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
  </style>
</head>

<body>

  <?php include('inc/header.php'); ?>

  <!-- ✅ Content wrapped in a div to isolate dashboard styles from header/footer -->
  <div class="dashboard-content-area">
    <div class="container">
      <div class="row g-4 lg:g-5">

        <!-- LEFT SIDEBAR -->
        <div class="col-lg-4">
          <div class="premium-card text-center">
            <div class="text-center mb-4">

              <form method="POST" enctype="multipart/form-data">
                <label style="cursor:pointer; position:relative; display:inline-block;">

                  <div class="rounded-circle overflow-hidden" style="width:90px;height:90px;">

                    <?php if (!empty($profileImage) && file_exists("uploads/profile/" . $profileImage)): ?>
                      <img src="uploads/profile/<?= htmlspecialchars($profileImage) ?>"
                        style="width:100%;height:100%;object-fit:cover;">
                    <?php else: ?>
                      <img src="assets/img/default-user2.jpg" style="width:100%;height:100%;object-fit:cover;">
                    <?php endif; ?>

                  </div>

                  <!-- ✅ Edit Icon -->
                  <span style="
        position:absolute;
        bottom:5px;
        right:5px;
        background:#ffc107;
        width:28px;
        height:28px;
        border-radius:50%;
        display:flex;
        align-items:center;
        justify-content:center;
        font-size:14px;
        color:#000;
        box-shadow:0 2px 6px rgba(0,0,0,0.2);
      ">
                    <i class="fa fa-pen"></i>
                  </span>

                  <input type="file" name="profile_image" hidden onchange="this.form.submit()">
                </label>
              </form>



            </div>
            <h5 class="fw-bold mb-1 Outfit">
              <?= htmlspecialchars($fullname) ?>
            </h5>
            <!-- <p class="text-muted small mb-4">Premium Member</p> -->

            <div class="nav-menu text-start shadow-none p-0">
              <a href="user-dashboard" class="nav-item">
                <i class="fa-solid fa-location-dot"></i> Saved Address
              </a>
              <a href="order-history" class="nav-item active">
                <i class="fa-solid fa-clock-rotate-left"></i> Order History
              </a>
              <a href="user-subscriptions" class="nav-item">
                <i class="fa-solid fa-calendar-check"></i> Subscriptions
              </a>
              <!-- <a href="#" class="nav-item">
                <i class="fa-solid fa-truck-fast"></i> Track Orders
              </a> -->
              <!-- <a href="contact-us" class="nav-item">
                <i class="fa-solid fa-headset"></i> Contact Us
              </a>
              <a href="terms-and-conditions" class="nav-item">
                <i class="fa-solid fa-file-shield"></i> Terms & Conditions
              </a>
              <a href="privacy-policy" class="nav-item">
                <i class="fa-solid fa-user-shield"></i> Privacy Policy
              </a>
              <a href="refund-policy" class="nav-item">
                <i class="fa-solid fa-money-bill-transfer"></i> Refund Policy
              </a> -->
            </div>

            <a href="logout" class="logout-btn-custom mt-4">Sign Out Account</a>
          </div>
        </div>

        <!-- RIGHT CONTENT -->
        <div class="col-lg-8">
          <div class="mb-4">
            <h2 class="Outfit mb-1">Order History</h2>
            <p class="text-muted small">Review and manage your past orders</p>
          </div>

          <?php if (isset($_SESSION['error'])): ?>
            <div class="alert alert-danger alert-dismissible fade show mb-4 rounded-4" role="alert">
              <?= htmlspecialchars($_SESSION['error']) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
            <?php unset($_SESSION['error']); ?>
          <?php endif; ?>

          <div class="orders-list">
            <?php
            $stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = :user_id AND order_status != 'address' ORDER BY created_at DESC");
            $stmt->execute(['user_id' => $user_id]);
            $orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if (empty($orders)): ?>
              <div class="premium-card text-center py-5">
                <i class="fa-solid fa-box-open fa-3x text-muted opacity-25 mb-3"></i>
                <h5>No orders yet</h5>
                <p class="text-muted">Orders will appear here.</p>
              </div>
              <?php
            else:
              foreach ($orders as $order):
                $cartItems = json_decode($order['cart_data'], true) ?? [];
                $statusClass = ($order['order_status'] === 'start_preparing') ? 'status-preparing' : 'status-other';
                ?>

                <div class="order-history-card">
                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                      <span class="text-muted small">Order ID</span>
                      <h6 class="fw-bold mb-0">#
                        <?= htmlspecialchars($order['order_code']) ?>
                      </h6>
                    </div>
                    <span class="order-status-badge <?= $statusClass ?>">
                      <?= htmlspecialchars(str_replace('_', ' ', $order['order_status'])) ?>
                    </span>
                  </div>

                  <div class="d-flex flex-wrap gap-4 text-muted small mb-4">
                    <span><i class="fa fa-calendar-check me-1"></i>
                      <?= date('d M Y', strtotime($order['created_at'])) ?>
                    </span>
                    <span><i class="fa fa-truck me-1"></i> Delivery:
                      <?= date('d M Y', strtotime($order['delivery_date'])) ?>
                    </span>
                    <span><i class="fa fa-credit-card me-1"></i> Payment:
                      <span class="text-uppercase"><?= htmlspecialchars($order['payment_method'] ?? 'N/A') ?></span>
                    </span>
                  </div>

                  <div class="p-3 bg-light rounded-4 mb-4">
                    <?php
                    $orderTotal = 0;
                    foreach ($cartItems as $item):
                      $productPrice = floatval($item['product_price'] ?? 0);
                      $boxPrice = floatval($item['box_price'] ?? 0);
                      $quantity = intval($item['quantity'] ?? 1);
                      $boxQty = intval($item['box_qty'] ?? 0);
                      $boxName = trim($item['box_name'] ?? '-');
                      $customText = trim($item['custom_text'] ?? '');

                      $lineTotal = ($productPrice * $quantity) + ($boxPrice * $boxQty);
                      $orderTotal += $lineTotal;
                      ?>
                      <div class="d-flex align-items-center gap-3 mb-3">
                        <img src="<?= htmlspecialchars((string) ($base_url ?? '')) ?>storage/<?= htmlspecialchars((string) ($item['product_image'] ?? '')) ?>"
                          class="product-thumb">
                        <div class="flex-grow-1">
                          <div class="fw-bold small">
                            <?= htmlspecialchars((string) ($item['product_name'] ?? '')) ?>
                          </div>
                          <div class="text-muted small">Qty:
                            <?= $quantity ?> |
                            <?= htmlspecialchars((string) ($item['product_weight'] ?? '')) ?>
                            (₹<?= number_format($productPrice, 2) ?> x <?= $quantity ?>)
                          </div>
                          <?php if ($boxName !== '-' && !empty($boxName)): ?>
                            <div class="text-muted small mt-1">
                              <i class="fa-solid fa-box fa-sm me-1"></i> Box: <?= htmlspecialchars($boxName) ?> 
                              <?php if ($boxPrice > 0): ?>
                                <span class="ms-1">(₹<?= number_format($boxPrice, 2) ?> x <?= $boxQty ?>)</span>
                              <?php endif; ?>
                            </div>
                            <?php if (!empty($customText)): ?>
                              <div class="text-muted small fst-italic">
                                <i class="fa-solid fa-quote-left fa-xs me-1 text-light-muted"></i>"<?= htmlspecialchars($customText) ?>"
                              </div>
                            <?php endif; ?>
                          <?php endif; ?>
                        </div>
                        <div class="text-end">
                          <div class="text-muted" style="font-size: 0.75rem;">Item: ₹<?= number_format($productPrice * $quantity, 2) ?></div>
                          <?php if ($boxPrice > 0): ?>
                            <div class="text-muted" style="font-size: 0.75rem;">Box: ₹<?= number_format($boxPrice * $boxQty, 2) ?></div>
                          <?php endif; ?>
                          <div class="fw-bold small text-primary">₹<?= number_format($lineTotal, 2) ?></div>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>

                  <div class="d-flex flex-column gap-2 border-top pt-3">
                    <div class="d-flex justify-content-between align-items-center">
                      <div class="Outfit text-muted small">Subtotal:</div>
                      <div class="fw-bold small">₹<?= number_format(floatval($order['subtotal']), 2) ?></div>
                    </div>

                    <?php if (floatval($order['advance_amount']) > 0 && floatval($order['advance_amount']) < floatval($order['subtotal'])): ?>
                      <?php if ($order['payment_status'] === 'paid'): ?>
                        <div class="d-flex justify-content-between align-items-center">
                          <div class="Outfit text-primary small">Advance Paid:</div>
                          <div class="fw-bold text-primary small">₹<?= number_format(floatval($order['advance_amount']), 2) ?></div>
                        </div>
                      <?php else: ?>
                        <div class="d-flex justify-content-between align-items-center">
                          <div class="Outfit text-warning small">Advance Payment (Pending):</div>
                          <div class="fw-bold text-warning small">₹<?= number_format(floatval($order['advance_amount']), 2) ?></div>
                        </div>
                        <div class="d-grid mt-1">
                          <a href="payment_gateway.php?order_code=<?= urlencode($order['order_code']) ?>&amount=<?= $order['advance_amount'] ?>" class="btn btn-sm btn-outline-warning rounded-pill py-1 fw-bold"> <i class="fa fa-credit-card me-1"></i> Pay Now (₹<?= number_format($order['advance_amount'], 2) ?>)</a>
                        </div>
                      <?php endif; ?>
                      
                      <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded-3 mt-1">
                        <div class="Outfit text-danger small">Remaining (At Delivery):</div>
                        <div class="fw-bold text-danger">₹<?= number_format(floatval($order['subtotal']) - floatval($order['advance_amount']), 2) ?></div>
                      </div>
                    <?php elseif (floatval($order['advance_amount']) == 0 && $order['payment_method'] == 'cod'): ?>
                      <div class="d-flex justify-content-between align-items-center bg-light p-2 rounded-3 mt-1">
                        <div class="Outfit text-success small">Payable at Delivery:</div>
                        <div class="fw-bold text-success">₹<?= number_format(floatval($order['subtotal']), 2) ?></div>
                      </div>
                    <?php else: ?>
                      <?php if ($order['payment_method'] !== 'cod' && $order['payment_status'] !== 'paid'): ?>
                        <div class="d-flex justify-content-between align-items-center">
                          <div class="Outfit text-warning small">Total Amount (Pending):</div>
                          <div class="fw-bold text-warning small">₹<?= number_format(floatval($order['subtotal']), 2) ?></div>
                        </div>
                        <div class="d-grid mt-1">
                          <a href="payment_gateway.php?order_code=<?= urlencode($order['order_code']) ?>&amount=<?= $order['subtotal'] ?>" class="btn btn-sm btn-outline-warning rounded-pill py-1 fw-bold"> <i class="fa fa-credit-card me-1"></i> Pay Now (₹<?= number_format($order['subtotal'], 2) ?>)</a>
                        </div>
                      <?php else: ?>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                          <div class="Outfit text-success small">Total Paid:</div>
                          <div class="fw-bold text-success">₹<?= number_format(floatval($order['subtotal']), 2) ?></div>
                        </div>
                      <?php endif; ?>
                    <?php endif; ?>

                    <div class="d-flex justify-content-between align-items-center mt-2">
                      <form method="POST" action="inc/reorder" class="w-100 d-flex gap-2">
                        <input type="hidden" name="cart_data" value="<?= htmlspecialchars($order['cart_data']) ?>">
                        <button class="btn btn-reorder flex-grow-1">Reorder</button>
                        <button type="button" class="btn btn-cancel-custom cancel-btn" data-id="<?= $order['id'] ?>"
                          <?= ($order['order_status'] === 'start_preparing' || $order['order_status'] === 'cancelled') ? 'disabled' : '' ?>>
                          Cancel
                        </button>
                      </form>
                    </div>
                  </div>
                </div>

              <?php endforeach; endif; ?>
          </div>
        </div>

      </div>
    </div>
  </div>

  <?php include('inc/footer.php'); ?>

  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

  <?php
  $isPincodeVerified = isset($_SESSION['delivery_pincode']) ? 'true' : 'false';
  ?>

  <!-- ✅ Pincode Modal for Reorder -->
  <div class="modal fade" id="pincodeModal" tabindex="-1" aria-labelledby="pincodeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content shadow-lg rounded-4 border-0">
        <form id="pincodeForm">
          <div class="modal-header text-white rounded-top-4" style="background-color: #D6B669;">
            <h5 class="modal-title mx-auto">🚚 Delivery Check</h5>
            <button type="button" class="btn-close btn-close-white ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
          </div>
          <div class="modal-body p-4">
            <p class="text-center mb-3 text-muted">Please verify your pincode to reorder items.</p>
            <input type="text" class="form-control form-control-lg text-start fw-semibold border-primary" id="pincodeInput" maxlength="6" pattern="\d{6}" required>
          </div>
          <div class="modal-footer border-0">
            <button type="submit" class="btn w-100 btn-lg rounded-pill" style="background-color: #D6B669;">Verify & Continue</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    window.isPincodeVerified = <?= $isPincodeVerified ?>;

    document.querySelectorAll('.btn-reorder').forEach(btn => {
      btn.addEventListener('click', function (e) {
        if (!window.isPincodeVerified) {
          e.preventDefault();
          window.pendingForm = this.closest('form');
          new bootstrap.Modal(document.getElementById('pincodeModal')).show();
        }
      });
    });

    document.getElementById('pincodeForm').addEventListener('submit', function (e) {
      e.preventDefault();
      const pin = document.getElementById('pincodeInput').value.trim();
      
      const formData = new FormData();
      formData.append('pincode', pin);

      fetch('inc/verify_pincode', { method: 'POST', body: formData })
        .then(res => res.json())
        .then(data => {
          if (data.status) {
            window.isPincodeVerified = true;
            bootstrap.Modal.getInstance(document.getElementById('pincodeModal')).hide();
            if (window.pendingForm) window.pendingForm.submit();
          } else {
            Swal.fire('Oops!', data.message || 'Delivery not available.', 'error');
          }
        });
    });

    document.querySelectorAll('.cancel-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const orderId = this.dataset.id;
        Swal.fire({
          title: 'Cancel Order?', text: "Are you sure?", icon: 'warning',
          showCancelButton: true, confirmButtonColor: '#e11d48', confirmButtonText: 'Yes, Cancel'
        }).then(result => {
          if (result.isConfirmed) {
            fetch('inc/cancel_order', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'order_id=' + orderId })
              .then(res => res.json()).then(data => {
                Swal.fire('Done!', 'Order cancelled.', 'success').then(() => location.reload());
              });
          }
        });
      });
    });
  </script>

</body>

</html>