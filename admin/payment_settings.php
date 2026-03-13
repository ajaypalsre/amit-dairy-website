<?php
session_start();
require_once '../inc/db.php';

/* =========================
   ADMIN LOGIN CHECK
========================= */
if (!isset($_SESSION['admin_id'])) {
    header('Location: login.php');
    exit;
}

/* =========================
   ENSURE TABLE EXISTS
========================= */
$conn->exec("
    CREATE TABLE IF NOT EXISTS payment_settings (
        id INT AUTO_INCREMENT PRIMARY KEY,
        setting_key VARCHAR(100) UNIQUE NOT NULL,
        setting_value TEXT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )
");

/* =========================
   HANDLE FORM SUBMIT
========================= */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $settings = [
            'upi_id',
            'merchant_name',
            'bank_account_name',
            'bank_account_number',
            'bank_ifsc_code',
            'bank_name',
            'bank_branch',
            'bank_account_type',
            'whatsapp_number',
            'razorpay_key_id',
            'razorpay_key_secret',
            'stripe_publishable_key',
            'stripe_secret_key'
        ];

        $stmt = $conn->prepare("
            INSERT INTO payment_settings (setting_key, setting_value)
            VALUES (?, ?)
            ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value)
        ");

        foreach ($settings as $key) {
            $value = $_POST[$key] ?? '';
            $stmt->execute([$key, $value]);
        }

        $success_message = "Payment settings updated successfully!";
    } catch (Exception $e) {
        $error_message = "Error: " . $e->getMessage();
    }
}

/* =========================
   FETCH SETTINGS
========================= */
$current_settings = [];
$stmt = $conn->query("SELECT setting_key, setting_value FROM payment_settings");
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $current_settings[$row['setting_key']] = $row['setting_value'];
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Payment Settings - Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.7.2/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body style="background:#f4f6f9">

    <div class="container-fluid">
        <div class="row">

            <!-- SIDEBAR -->
            <div class="col-md-2 bg-dark text-white min-vh-100 p-3">
                <h5 class="mb-4">Admin Panel</h5>
                <a href="dashboard.php" class="d-block text-white mb-2">Dashboard</a>
                <a href="orders-list.php" class="d-block text-white mb-2">Orders</a>
                <a href="payment_settings.php" class="d-block text-warning fw-bold">Payment Settings</a>
                <a href="logout.php" class="d-block text-white mt-4">Logout</a>
            </div>

            <!-- MAIN -->
            <div class="col-md-10 p-4">

                <div class="card shadow">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="bi bi-credit-card"></i> Payment Gateway Settings</h5>
                    </div>

                    <div class="card-body">

                        <?php if (isset($success_message)) { ?>
                            <div class="alert alert-success">
                                <?= $success_message ?>
                            </div>
                        <?php } ?>

                        <?php if (isset($error_message)) { ?>
                            <div class="alert alert-danger">
                                <?= $error_message ?>
                            </div>
                        <?php } ?>

                        <form method="POST">

                            <h6 class="text-primary">UPI</h6>
                            <input class="form-control mb-2" name="upi_id" placeholder="UPI ID"
                                value="<?= htmlspecialchars($current_settings['upi_id'] ?? '') ?>">

                            <input class="form-control mb-3" name="merchant_name" placeholder="Merchant Name"
                                value="<?= htmlspecialchars($current_settings['merchant_name'] ?? '') ?>">

                            <h6 class="text-success">Bank</h6>
                            <input class="form-control mb-2" name="bank_account_name" placeholder="Account Name"
                                value="<?= htmlspecialchars($current_settings['bank_account_name'] ?? '') ?>">

                            <input class="form-control mb-2" name="bank_account_number" placeholder="Account Number"
                                value="<?= htmlspecialchars($current_settings['bank_account_number'] ?? '') ?>">

                            <input class="form-control mb-2" name="bank_ifsc_code" placeholder="IFSC"
                                value="<?= htmlspecialchars($current_settings['bank_ifsc_code'] ?? '') ?>">

                            <input class="form-control mb-2" name="bank_name" placeholder="Bank Name"
                                value="<?= htmlspecialchars($current_settings['bank_name'] ?? '') ?>">

                            <input class="form-control mb-2" name="bank_branch" placeholder="Branch"
                                value="<?= htmlspecialchars($current_settings['bank_branch'] ?? '') ?>">

                            <select class="form-control mb-3" name="bank_account_type">
                                <option value="Savings Account">Savings Account</option>
                                <option value="Current Account" <?= ($current_settings['bank_account_type'] ?? '') === 'Current Account' ? 'selected' : '' ?>>
                                    Current Account
                                </option>
                            </select>

                            <h6 class="text-warning">Razorpay</h6>
                            <input class="form-control mb-2" name="razorpay_key_id" placeholder="Razorpay Key ID"
                                value="<?= htmlspecialchars($current_settings['razorpay_key_id'] ?? '') ?>">

                            <input class="form-control mb-3" type="password" name="razorpay_key_secret"
                                placeholder="Razorpay Secret"
                                value="<?= htmlspecialchars($current_settings['razorpay_key_secret'] ?? '') ?>">

                            <button class="btn btn-primary px-4">Save Settings</button>

                        </form>

                    </div>
                </div>

            </div>
        </div>
    </div>

</body>

</html>