<?php
session_start();
require_once __DIR__ . '/inc/db.php';
require_once __DIR__ . '/inc/config.php';

/* ✅ Logic remains same */
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_address_id'])) {
  $addressId = (int) $_POST['delete_address_id'];
  $userId = $_SESSION['user_id'] ?? 0;
  if ($addressId > 0 && $userId > 0) {
    $del = $conn->prepare("DELETE FROM orders WHERE id = ? AND user_id = ?");
    $del->execute([$addressId, $userId]);
  }
  echo json_encode(['status' => true]);
  exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_image'])) {
  $userId = $_SESSION['user_id'] ?? 0;
  if ($userId > 0 && $_FILES['profile_image']['error'] === 0) {
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];
    $fileName = $_FILES['profile_image']['name'];
    $fileTmp = $_FILES['profile_image']['tmp_name'];
    $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
    if (in_array($ext, $allowed)) {
      $newName = "user_" . $userId . "_" . time() . "." . $ext;
      $uploadPath = "uploads/profile/" . $newName;
      move_uploaded_file($fileTmp, $uploadPath);
      $stmt = $conn->prepare("UPDATE users SET profile_image = ? WHERE id = ?");
      $stmt->execute([$newName, $userId]);
      header("Location: user-dashboard");
      exit;
    }
  }
}

$userId = $_SESSION['user_id'];
$userStmt = $conn->prepare("SELECT full_name, profile_image FROM users WHERE id = ?");
$userStmt->execute([$userId]);
$user = $userStmt->fetch(PDO::FETCH_ASSOC);
$fullname = $user ? $user['full_name'] : 'Guest';
$profileImage = $user['profile_image'] ?? '';

$stmt = $conn->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$userId]);
$addresses = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Amit Dairy & Sweets</title>

  <!-- ✅ Restored All Original Links -->
  <link href="assets/img/logo.webp" rel="icon">
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <link href="assets/css/main.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@600;700&family=Inter:wght@400;500;600&display=swap"
    rel="stylesheet">

  <style>
    /* Isolated Dashboard CSS */
    .dashboard-wrapper {
      background: #f8fafc;
      /* Content background */
      padding: 50px 0;
      min-height: 70vh;
    }

    .premium-card {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      border: 1px solid rgba(0, 0, 0, 0.05);
      border-radius: 24px;
      box-shadow: 0 10px 30px -10px rgba(0, 0, 0, 0.08);
      padding: 2rem;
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

    .profile-img-box {
      position: relative;
      width: 110px;
      /* 90px → 110px thoda bada */
      height: 110px;
      /* 90px → 110px */
      margin: 0 auto 20px;
      border-radius: 50%;
      border: 4px solid #fff;
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
      overflow: hidden;
      /* important */
    }

    .profile-img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      /* crop karke fit karega */
      border-radius: 50%;
    }


    .edit-pen {
      position: absolute;
      bottom: 0;
      right: 0;
      background: #ffc107;
      width: 28px;
      height: 28px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      border: 2px solid #fff;
      font-size: 12px;
      cursor: pointer;
    }

    .address-card {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 20px;
      padding: 20px;
      transition: 0.3s;
      height: 100%;
    }

    .address-card:hover {
      transform: translateY(-3px);
      box-shadow: 0 12px 24px rgba(0, 0, 0, 0.04);
    }

    .type-icon {
      color: #d97706;
      background: rgba(217, 119, 6, 0.1);
      width: 40px;
      height: 40px;
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      margin-bottom: 15px;
    }
  </style>
</head>

<body>
  <?php include('inc/header.php'); ?>

  <div class="dashboard-wrapper">
    <div class="container">
      <div class="row g-4 lg:g-5">

        <!-- SIDEBAR -->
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
            <h5 class="fw-bold mb-1 Outfit"><?= htmlspecialchars($fullname) ?></h5>

            <div class="nav-menu text-start shadow-none p-0">
              <a href="user-dashboard" class="nav-item active">
                <i class="fa-solid fa-location-dot"></i> Address
              </a>
              <a href="order-history" class="nav-item">
                <i class="fa-solid fa-clock-rotate-left"></i> Order History
              </a>
              <a href="user-subscriptions" class="nav-item">
                <i class="fa-solid fa-calendar-check"></i> Subscriptions
              </a>
              <!-- <a href="#" class="nav-item">
                <i class="fa-solid fa-truck-fast"></i> Track Orders
              </a> -->
              <a href="contact-us" class="nav-item">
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
              </a>
            </div>
            <a href="logout" class="btn btn-outline-danger w-100 mt-4 py-2 border-2 rounded-3 fw-bold">Logout
              Account</a>
          </div>
        </div>

        <!-- CONTENT -->
        <div class="col-lg-8">
          <div class="mb-4">
            <h3 class="fw-bold mb-1">Saved Addresses</h3>
            <p class="text-muted small">Manage your delivery locations</p>
          </div>

          <div class="row g-4">
            <?php if (!empty($addresses)): ?>
              <?php foreach ($addresses as $address):
                $saveAs = strtolower($address['save_as'] ?? '');
                $icon = 'fa-location-dot';
                if ($saveAs === 'home')
                  $icon = 'fa-house';
                elseif ($saveAs === 'work')
                  $icon = 'fa-building';
                ?>
                <div class="col-md-6">
                  <div class="address-card">
                    <div class="type-icon"><i class="fa <?= $icon ?>"></i></div>
                    <h6 class="fw-bold mb-2"><?= ucfirst(htmlspecialchars($address['save_as'])) ?></h6>
                    <p class="text-muted small mb-3">
                      <?= htmlspecialchars($address['address_details']) ?>,
                      <?= htmlspecialchars($address['house_block']) ?>, <?= htmlspecialchars($address['area_road']) ?>
                    </p>
                    <div class="d-flex justify-content-between align-items-center border-top pt-3">
                      <small class="fw-semibold"><i class="fa fa-phone me-1"></i>
                        <?= htmlspecialchars($address['receiver_phone']) ?></small>
                      <button class="btn btn-sm btn-outline-danger border-0 delete-address-btn"
                        data-id="<?= $address['id'] ?>"><i class="fa fa-trash-can"></i></button>
                    </div>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <?php include('inc/footer.php'); ?>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    document.querySelectorAll('.delete-address-btn').forEach(btn => {
      btn.addEventListener('click', function () {
        const addressId = this.dataset.id;
        Swal.fire({
          title: 'Delete?', text: "Address will be removed!", icon: 'warning',
          showCancelButton: true, confirmButtonColor: '#d33', confirmButtonText: 'Yes, delete it'
        }).then((result) => {
          if (result.isConfirmed) {
            fetch('', { method: 'POST', headers: { 'Content-Type': 'application/x-www-form-urlencoded' }, body: 'delete_address_id=' + addressId })
              .then(res => res.json()).then(data => data.status && location.reload());
          }
        });
      });
    });
  </script>
</body>

</html>