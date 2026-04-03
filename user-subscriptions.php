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
  <title>Amit Dairy & Sweets | Subscriptions</title>

  <link href="assets/img/logo.webp" rel="icon">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="assets/css/main.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Inter:wght@400;500;600&display=swap"
    rel="stylesheet">

  <style>
    .dashboard-content-area {
      background: #f8fafc;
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

    .status-active { background: #dcfce7; color: #166534; }
    .status-pending { background: #fef3c7; color: #d97706; }
    .status-other { background: #f1f5f9; color: #475569; }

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

    .Outfit { font-family: 'Outfit', sans-serif; font-weight: 700; }

    .sub-list {
      max-height: 530px;
      overflow-y: auto;
      padding-right: 10px;
    }

    .sub-list::-webkit-scrollbar {
      width: 6px;
    }
    .sub-list::-webkit-scrollbar-track {
      background: #f8fafc;
      border-radius: 4px;
    }
    .sub-list::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }
    .sub-list::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }
  </style>
</head>

<body>

  <?php include('inc/header.php'); ?>

  <div class="dashboard-content-area">
    <div class="container">
      <div class="row g-4 lg:g-5">

        <!-- LEFT SIDEBAR -->
        <div class="col-lg-4">
          <div class="premium-card text-center">
            <div class="text-center mb-4">
              <form method="POST" enctype="multipart/form-data">
                <label style="cursor:pointer; position:relative; display:inline-block;">
                  <div class="rounded-circle overflow-hidden" style="width:90px;height:90px; margin: 0 auto; border: 3px solid #fff; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);">
                    <?php if (!empty($profileImage) && file_exists("uploads/profile/" . $profileImage)): ?>
                      <img src="uploads/profile/<?= htmlspecialchars($profileImage) ?>" style="width:100%;height:100%;object-fit:cover;">
                    <?php else: ?>
                      <img src="assets/img/default-user2.jpg" style="width:100%;height:100%;object-fit:cover;">
                    <?php endif; ?>
                  </div>
                  <input type="file" name="profile_image" hidden onchange="this.form.submit()">
                </label>
              </form>
            </div>
            <h5 class="fw-bold mb-1 Outfit"><?= htmlspecialchars($fullname) ?></h5>

            <div class="nav-menu text-start shadow-none p-0 mt-4">
              <a href="user-dashboard" class="nav-item">
                <i class="fa-solid fa-location-dot"></i> Saved Address
              </a>
              <a href="order-history" class="nav-item">
                <i class="fa-solid fa-clock-rotate-left"></i> Order History
              </a>
              <a href="user-subscriptions" class="nav-item active">
                <i class="fa-solid fa-calendar-check"></i> Subscriptions
              </a>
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
            <h2 class="Outfit mb-1">My Subscriptions</h2>
            <p class="text-muted small">Manage your active subscription plans</p>
          </div>

          <div class="sub-list">
            <?php
            try {
                $stmt = $conn->prepare("SELECT * FROM subscription_orders WHERE user_id = :user_id ORDER BY created_at DESC");
                $stmt->execute(['user_id' => $user_id]);
                $subscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (empty($subscriptions)):
            ?>
              <div class="premium-card text-center py-5">
                <i class="fa-solid fa-calendar-times fa-3x text-muted opacity-25 mb-3"></i>
                <h5>No subscriptions yet</h5>
                <p class="text-muted">Your active subscriptions will appear here.</p>
                <a href="subscription" class="btn btn-primary mt-3 border-0" style="background: linear-gradient(135deg, #D6B669 0%, #f4d03f 100%); color: #000; font-weight: 600;">Explore Plans</a>
              </div>
            <?php
                else:
                  foreach ($subscriptions as $sub):
                    $statusClass = ($sub['status'] === 'active') ? 'status-active' : (($sub['status'] === 'pending') ? 'status-pending' : 'status-other');
            ?>

                <div class="order-history-card">
                  <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                      <span class="text-muted small">Subscription Order</span>
                      <h6 class="fw-bold mb-0">#<?= htmlspecialchars($sub['order_code']) ?></h6>
                    </div>
                    <span class="order-status-badge <?= $statusClass ?>">
                      <?= htmlspecialchars(str_replace('_', ' ', $sub['status'])) ?>
                    </span>
                  </div>

                  <div class="d-flex flex-wrap gap-4 text-muted small mb-4">
                    <span><i class="fa fa-calendar-check me-1"></i> Start: <?= date('d M Y', strtotime($sub['delivery_date'])) ?></span>
                    <span><i class="fa fa-clock me-1"></i> Expires: <?= date('d M Y', strtotime($sub['expiry_date'])) ?></span>
                  </div>

                  <div class="p-3 bg-light rounded-4 mb-4">
                      <div class="d-flex align-items-center gap-3">
                        <div class="flex-grow-1">
                          <div class="fw-bold mb-1">
                            <?= htmlspecialchars($sub['subscription_title']) ?>
                          </div>
                          <div class="text-muted small">
                            <i class="fa-regular fa-calendar-days me-1"></i> Validity: <?= $sub['valid_days'] ?> Days
                          </div>
                          <div class="text-muted small mt-1">
                            <i class="fa-solid fa-truck me-1"></i> Delivery Time: <?= htmlspecialchars($sub['delivery_time']) ?>
                          </div>
                        </div>
                        <div class="text-end">
                            <div class="fw-bold text-primary fs-5">₹<?= number_format(floatval($sub['subscription_price']), 2) ?></div>
                        </div>
                      </div>
                  </div>

                  <div class="d-flex justify-content-between align-items-center">
                      <div class="small text-muted">
                          Delivering to: <span class="fw-medium text-dark"><?= htmlspecialchars($sub['save_as']) ?> (<?= htmlspecialchars($sub['receiver_name']) ?>)</span>
                      </div>

                      <?php if ($sub['status'] === 'pending'): ?>
                          <a href="subscription_payment?order_code=<?= urlencode($sub['order_code']) ?>" class="btn btn-sm" style="background: linear-gradient(45deg, #28a745, #20c997); color: white; border-radius: 8px;">
                              Complete Payment
                          </a>
                      <?php endif; ?>
                  </div>
                </div>

            <?php 
                  endforeach; 
                endif; 
            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">Error fetching subscriptions. The table may not exist yet.</div>';
            }
            ?>
          </div>
        </div>

      </div>
    </div>
  </div>

  <?php include('inc/footer.php'); ?>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>

</body>
</html>
