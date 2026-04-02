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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
  $userId = $_SESSION['user_id'] ?? 0;
  if ($userId > 0) {
    $action = $_POST['action'];
    if ($action === 'add_address' || $action === 'edit_address') {
      $saveAs = trim($_POST['save_as'] ?? 'Other');
      $houseBlock = trim($_POST['house_block'] ?? '');
      $areaRoad = trim($_POST['area_road'] ?? '');
      $city = trim($_POST['city'] ?? '');
      $state = trim($_POST['state'] ?? '');
      $areaCode = trim($_POST['area_code'] ?? '');
      // Compose address_details for backward compatibility
      $addressDetails = implode(', ', array_filter([$city, $state, $areaCode]));

      $deliveryAddress = ($houseBlock ? $houseBlock . ', ' : '') . ($areaRoad ? $areaRoad . ', ' : '') . $addressDetails;

      if ($action === 'edit_address') {
        $addressId = (int) $_POST['address_id'];
        if ($addressId > 0) {
          $upd = $conn->prepare("UPDATE orders SET save_as = ?, house_block = ?, area_road = ?, address_details = ?, delivery_address = ? WHERE id = ? AND user_id = ?");
          $upd->execute([$saveAs, $houseBlock, $areaRoad, $addressDetails, $deliveryAddress, $addressId, $userId]);
          echo json_encode(['status' => true, 'message' => 'Address updated successfully', 'city' => $city, 'state' => $state, 'area_code' => $areaCode]);
          exit;
        }
      } else {
        // Add new address dummy order
        $userStmt = $conn->prepare("SELECT full_name, phone FROM users WHERE id = ?");
        $userStmt->execute([$userId]);
        $u = $userStmt->fetch(PDO::FETCH_ASSOC);

        $orderCode = 'ADDR-' . time();
        $ins = $conn->prepare("INSERT INTO orders 
          (order_code, user_id, customer_id, customer_name, customer_phone, delivery_address, cart_data, subtotal, total_amount, number_of_boxes, address_details, house_block, area_road, save_as, receiver_name, receiver_phone, created_at, order_status, payment_method) 
          VALUES (?, ?, ?, ?, ?, ?, '[]', 0, 0, 0, ?, ?, ?, ?, ?, ?, NOW(), 'address', 'address_only')");
        $ins->execute([
          $orderCode,
          $userId,
          $userId,
          $u['full_name'] ?? '',
          $u['phone'] ?? '',
          $deliveryAddress,
          $addressDetails,
          $houseBlock,
          $areaRoad,
          $saveAs,
          $u['full_name'] ?? '',
          $u['phone'] ?? ''
        ]);
        echo json_encode(['status' => true, 'message' => 'Address added successfully']);
        exit;
      }
    }
  }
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

    /* Address List Styles */
    .add-address-card-btn {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 16px 20px;
      display: flex;
      align-items: center;
      justify-content: flex-start;
      text-decoration: none;
      transition: 0.3s;
      margin-bottom: 30px;
    }

    .add-address-card-btn:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .add-address-content {
      display: flex;
      align-items: center;
      color: #7c3aed;
      font-weight: 600;
      gap: 12px;
      font-size: 1.05rem;
    }

    .address-list {
      max-height: 530px;
      overflow-y: auto;
      padding-right: 8px;
    }

    .address-list::-webkit-scrollbar {
      width: 6px;
    }

    .address-list::-webkit-scrollbar-track {
      background: #f8fafc;
      border-radius: 4px;
    }

    .address-list::-webkit-scrollbar-thumb {
      background: #cbd5e1;
      border-radius: 4px;
    }

    .address-list::-webkit-scrollbar-thumb:hover {
      background: #94a3b8;
    }

    .address-list-item {
      background: #fff;
      border: 1px solid #e2e8f0;
      border-radius: 12px;
      padding: 20px;
      display: flex;
      align-items: flex-start;
      margin-bottom: 15px;
      transition: 0.3s;
    }

    .address-list-item:hover {
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.04);
    }

    .address-item-icon {
      color: #7c3aed;
      font-size: 1.4rem;
      margin-right: 16px;
      margin-top: 2px;
    }

    .address-item-details {
      flex-grow: 1;
    }

    .address-item-title {
      font-weight: 700;
      color: #1e293b;
      margin-bottom: 4px;
      font-size: 1.05rem;
    }

    .address-item-text {
      color: #64748b;
      margin: 0;
      font-size: 0.95rem;
      line-height: 1.5;
    }

    .address-item-actions {
      display: flex;
      gap: 16px;
      margin-left: 20px;
    }

    .address-action-btn {
      color: #7c3aed;
      background: none;
      border: none;
      padding: 0;
      font-size: 1.2rem;
      transition: 0.2s;
      cursor: pointer;
      text-decoration: none;
    }

    .address-action-btn:hover {
      color: #0f172a;
    }

    .delete-address-btn:hover {
      color: #dc3545;
    }

    /* Modal Custom Buttons */
    .btn-custom-primary {
      background-color: #7c3aed;
      border-color: #7c3aed;
      color: white;
    }

    .btn-custom-primary:hover {
      background-color: #6d28d9;
      border-color: #6d28d9;
      color: white;
    }

    .btn-outline-custom-primary {
      color: #7c3aed;
      border-color: #7c3aed;
    }

    .btn-check:checked+.btn-outline-custom-primary,
    .btn-outline-custom-primary:hover {
      background-color: #7c3aed;
      border-color: #7c3aed;
      color: white;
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
            <a href="logout" class="btn btn-outline-danger w-100 mt-4 py-2 border-2 rounded-3 fw-bold">Logout
              Account</a>
          </div>
        </div>

        <!-- CONTENT -->
        <div class="col-lg-8">
          <div class="mb-4">
            <h5 class="fw-bold mb-1 Outfit">Saved Addresses</h5>
          </div>

          <div class="address-list">
            <?php if (!empty($addresses)): ?>
              <?php foreach ($addresses as $address):
                $saveAs = strtolower($address['save_as'] ?? '');
                $icon = 'fa-location-dot';
                if ($saveAs === 'home')
                  $icon = 'fa-house';
                elseif ($saveAs === 'work')
                  $icon = 'fa-briefcase';
              ?>
                <div class="address-list-item">
                  <div class="address-item-icon">
                    <i class="fa <?= $icon ?>"></i>
                  </div>
                  <div class="address-item-details">
                    <div class="address-item-title"><?= ucfirst(htmlspecialchars($address['save_as'] ?? 'Address')) ?></div>
                    <p class="address-item-text">
                      <?= htmlspecialchars($address['house_block']) ?>, <?= htmlspecialchars($address['area_road']) ?>, <?= htmlspecialchars($address['address_details']) ?>
                    </p>
                  </div>
                  <div class="address-item-actions">
                    <button class="address-action-btn edit-address-btn"
                      data-id="<?= $address['id'] ?>"
                      data-saveas="<?= htmlspecialchars($address['save_as'] ?? '') ?>"
                      data-house="<?= htmlspecialchars($address['house_block'] ?? '') ?>"
                      data-area="<?= htmlspecialchars($address['area_road'] ?? '') ?>"
                      data-details="<?= htmlspecialchars($address['address_details'] ?? '') ?>"><i class="fa fa-pencil"></i></button>
                    <button class="address-action-btn delete-address-btn" data-id="<?= $address['id'] ?>">
                      <i class="fa fa-trash-can"></i>
                    </button>
                  </div>
                </div>
              <?php endforeach; ?>
            <?php else: ?>
              <div class="premium-card text-center py-5">
                <i class="fa-solid fa-location-dot fa-3x text-muted opacity-25 mb-3"></i>
                <h5>No saved addresses yet</h5>
                <p class="text-muted">Add your first address to get started.</p>
                <a href="#" class="btn btn-custom-primary rounded-3 px-4 py-2 fw-bold mt-1" onclick="openAddModal()">
                  <i class="fa fa-plus me-2"></i>Add Address
                </a>
              </div>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Add/Edit Address Modal -->
  <div class="modal fade" id="addAddressModal" tabindex="-1" aria-labelledby="addAddressModalLabel" aria-hidden="true" style="z-index: 1060;">
    <div class="modal-dialog" style="margin-top: 100px;">
      <div class="modal-content border-0 rounded-4 shadow">
        <div class="modal-header border-bottom-0 pb-0">
          <h5 class="modal-title fw-bold" id="addAddressModalLabel">Add New Address</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <form id="addAddressForm">
            <input type="hidden" name="action" id="formAction" value="add_address">
            <input type="hidden" name="address_id" id="addressId" value="">

            <div class="mb-3">
              <label class="form-label text-muted small mb-1">Save Address As</label>
              <div class="d-flex gap-2">
                <input type="radio" class="btn-check" name="save_as" id="typeHome" value="Home" checked>
                <label class="btn btn-outline-custom-primary rounded-pill px-4" for="typeHome">Home</label>

                <input type="radio" class="btn-check" name="save_as" id="typeWork" value="Work">
                <label class="btn btn-outline-custom-primary rounded-pill px-4" for="typeWork">Work</label>

                <input type="radio" class="btn-check" name="save_as" id="typeOther" value="Other">
                <label class="btn btn-outline-custom-primary rounded-pill px-4" for="typeOther">Other</label>
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted small mb-1">House/Flat/Block No. <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="house_block" id="formHouse" placeholder="e.g. F-33, 2nd floor" required autocapitalize="words">
            </div>
            <div class="mb-3">
              <label class="form-label text-muted small mb-1">Apartment/Road/Area <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="area_road" id="formArea" placeholder="e.g. Sector 73, Industrial Area Phase-8" required autocapitalize="words">
            </div>
            <div class="row g-3 mb-3">
              <div class="col-6">
                <label class="form-label text-muted small mb-1">City <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="city" id="formCity" placeholder="e.g. SAS Nagar" required autocapitalize="words">
              </div>
              <div class="col-6">
                <label class="form-label text-muted small mb-1">State <span class="text-danger">*</span></label>
                <input type="text" class="form-control" name="state" id="formState" placeholder="e.g. Punjab" required autocapitalize="words">
              </div>
            </div>
            <div class="mb-3">
              <label class="form-label text-muted small mb-1">Area Code (PIN) <span class="text-danger">*</span></label>
              <input type="text" class="form-control" name="area_code" id="formAreaCode" placeholder="e.g. 140306" required maxlength="6" pattern="[0-9]{6}" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
            </div>
            <button type="submit" class="btn btn-custom-primary w-100 rounded-3 py-2 fw-bold" id="saveAddressBtn">Save Address</button>
          </form>
        </div>
      </div>
    </div>
  </div>

  <?php include('inc/footer.php'); ?>
  <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script>
    const addAddressModal = new bootstrap.Modal(document.getElementById('addAddressModal'));
    const addAddressForm = document.getElementById('addAddressForm');

    // Autocapitalize first letter of all text fields in address form
    addAddressForm.querySelectorAll('input[type="text"]:not([name="area_code"])').forEach(input => {
      input.addEventListener('input', function() {
        if (this.value.length > 0) {
          this.value = this.value.charAt(0).toUpperCase() + this.value.slice(1);
        }
      });
    });

    function openAddModal() {
      document.getElementById('addAddressModalLabel').innerText = 'Add New Address';
      document.getElementById('formAction').value = 'add_address';
      document.getElementById('addressId').value = '';
      addAddressForm.reset();
      addAddressModal.show();
    }

    document.querySelectorAll('.edit-address-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        document.getElementById('addAddressModalLabel').innerText = 'Edit Address';
        document.getElementById('formAction').value = 'edit_address';
        document.getElementById('addressId').value = this.dataset.id;

        document.getElementById('formHouse').value = this.dataset.house;
        document.getElementById('formArea').value = this.dataset.area;

        // Parse composed address_details back into city, state, area_code
        const parts = (this.dataset.details || '').split(',').map(s => s.trim());
        document.getElementById('formCity').value = parts[0] || '';
        document.getElementById('formState').value = parts[1] || '';
        document.getElementById('formAreaCode').value = parts[2] || '';

        let saveAs = this.dataset.saveas;
        if (saveAs.toLowerCase() === 'home') document.getElementById('typeHome').checked = true;
        else if (saveAs.toLowerCase() === 'work') document.getElementById('typeWork').checked = true;
        else document.getElementById('typeOther').checked = true;

        addAddressModal.show();
      });
    });

    addAddressForm.addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);

      fetch('', {
          method: 'POST',
          body: formData
        })
        .then(res => res.json())
        .then(data => {
          if (data.status) {
            addAddressModal.hide();
            Swal.fire('Success', data.message, 'success').then(() => location.reload());
          } else {
            Swal.fire('Error', data.message || 'Error saving address', 'error');
          }
        });
    });

    document.querySelectorAll('.delete-address-btn').forEach(btn => {
      btn.addEventListener('click', function() {
        const addressId = this.dataset.id;
        Swal.fire({
          title: 'Delete?',
          text: "Address will be removed!",
          icon: 'warning',
          showCancelButton: true,
          confirmButtonColor: '#d33',
          confirmButtonText: 'Yes, delete it'
        }).then((result) => {
          if (result.isConfirmed) {
            fetch('', {
                method: 'POST',
                headers: {
                  'Content-Type': 'application/x-www-form-urlencoded'
                },
                body: 'delete_address_id=' + addressId
              })
              .then(res => res.json()).then(data => data.status && location.reload());
          }
        });
      });
    });
  </script>
</body>

</html>