<?php
session_start();
require_once 'inc/db.php';
require_once 'vendor/autoload.php';
use Razorpay\Api\Api;

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login");
    exit;
}

// Handle returning from verify script
if (isset($_GET['payment_status'])) {
    if ($_GET['payment_status'] === 'success') {
        $success_msg = "Payment successful! Your subscription is now active.";
        unset($_SESSION['subscription_order']);
    } else if ($_GET['payment_status'] === 'failed') {
        $error_msg = "Payment failed. Please try again.";
    }
}

// Handle retry with order_code
if (isset($_GET['order_code']) && !isset($success_msg)) {
    $order_code = $_GET['order_code'];
    $stmt = $conn->prepare("SELECT * FROM subscription_orders WHERE order_code = ? AND user_id = ? AND status = 'pending'");
    $stmt->execute([$order_code, $_SESSION['user_id']]);
    $db_order = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($db_order) {
        $_SESSION['subscription_order'] = $db_order;
    } else {
        $error_msg = "Invalid or expired subscription order.";
    }
}

// Redirect if no session order, no order_code, and no payment status
if (!isset($_SESSION['subscription_order']) && !isset($_GET['payment_status']) && !isset($_GET['order_code'])) {
    header("Location: subscription");
    exit;
}

$order = $_SESSION['subscription_order'] ?? null;
$userId = $_SESSION['user_id'];
$razorpay_order_id = '';
$razorpay_key_id = '';
$amount = 0;

if ($order && !isset($_GET['payment_status'])) {
    // Get user details
    $stmt = $conn->prepare("SELECT full_name, email, phone FROM users WHERE id = ?");
    $stmt->execute([$userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $amount = floatval($order['subscription_price']);

    /* ===== Razorpay keys from admin dashboard (gateways table) ===== */

    $gatewayStmt = $conn->prepare("SELECT mode, test_key, test_secret, live_key, live_secret, active FROM gateways WHERE name = 'razorpay' LIMIT 1");
    $gatewayStmt->execute();
    $gatewayRow = $gatewayStmt->fetch(PDO::FETCH_ASSOC);

    if ($gatewayRow && $gatewayRow['active']) {
        $appKey = 'base64:zldwTFUD4MI0lBseRn2xOPqs5pdAx340arLMoFJrIY4='; 
        $encryptionKey = base64_decode(str_replace('base64:', '', $appKey));

        if (!function_exists('decryptLaravelValue')) {
            function decryptLaravelValue($payload, $key) {
                $payload = json_decode(base64_decode($payload), true);
                if (!$payload || !isset($payload['iv'], $payload['value'])) return null;
                $iv = base64_decode($payload['iv']);
                $decrypted = openssl_decrypt($payload['value'], 'aes-256-cbc', $key, 0, $iv);
                return $decrypted !== false ? $decrypted : null;
            }
        }

        $isLive = $gatewayRow['mode'] === 'live';
        $razorpay_key_id = decryptLaravelValue($isLive ? $gatewayRow['live_key'] : $gatewayRow['test_key'], $encryptionKey);
        $razorpay_secret = decryptLaravelValue($isLive ? $gatewayRow['live_secret'] : $gatewayRow['test_secret'], $encryptionKey);
    } else if ($gatewayRow && !$gatewayRow['active']) {
        die('Razorpay payment gateway is currently disabled. Please contact admin.');
    } else {
        // Fallback: no DB record, use hardcoded keys
        $razorpay_key_id = "rzp_test_SGoXBsBhe5l1b8";
        $razorpay_secret = "k0pKvLtd8P1xunidx1qo2E7F";
    }

    if (!$razorpay_key_id || !$razorpay_secret) {
        die('<div class="container mt-5"><div class="alert alert-danger">Razorpay credentials are not configured. Please contact the administrator.</div></div>');
    }

    try {
        $api = new Api($razorpay_key_id, $razorpay_secret);
        $razorpayOrder = $api->order->create([
            'receipt' => 'SUB_' . $order['order_code'],
            'amount' => intval($amount * 100),
            'currency' => 'INR'
        ]);
        $razorpay_order_id = $razorpayOrder['id'];
    } catch (Exception $e) {
        die('<div class="container mt-5"><div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div></div>');
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Payment - Amit Dairy & Sweets</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    
    <!-- Favicons -->
    <link href="assets/img/logo.webp" rel="icon">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <!-- Vendor CSS Files -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
    <link href="assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
    <link href="assets/vendor/aos/aos.css" rel="stylesheet">
    <!-- Template Main CSS File -->
    <link href="assets/css/main.css" rel="stylesheet">
    <!-- SweetAlert2 -->
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    
    <!-- Razorpay Checkout JS -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <style>
        .payment-hero {
            background: linear-gradient(135deg, #D6B669 0%, #f4d03f 100%);
            padding: 60px 0;
            position: relative;
            overflow: hidden;
        }
        .payment-hero::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: url('assets/img/pattern.png') repeat;
            opacity: 0.1;
        }
        .payment-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            border: none;
            overflow: hidden;
        }
        .order-summary {
            background: #f8f9fa;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 2rem;
        }
        .order-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0.75rem 0;
            border-bottom: 1px solid #e9ecef;
        }
        .order-item:last-child {
            border-bottom: none;
        }
        .order-label {
            font-weight: 600;
            color: #6c757d;
        }
        .order-value {
            font-weight: 700;
            color: #2c3e50;
        }
        .total-amount {
            background: linear-gradient(45deg, #D6B669, #f4d03f);
            color: white;
            padding: 1rem;
            border-radius: 15px;
            text-align: center;
            font-size: 1.5rem;
            font-weight: 700;
            margin: 1rem 0;
        }
        .payment-methods {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1rem;
            margin: 2rem 0;
        }
        .payment-method {
            border: 2px solid #e9ecef;
            border-radius: 15px;
            padding: 1.5rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        .payment-method:hover, .payment-method.selected {
            border-color: #D6B669;
            background: #f8f9fa;
        }
        .payment-method.selected { transform: translateY(-2px); }
        .payment-method i { font-size: 2rem; margin-bottom: 1rem; color: #D6B669; }
        .pay-btn, .cancel-btn {
            border: none;
            border-radius: 25px;
            padding: 1rem 2rem;
            font-weight: 600;
            color: white;
            transition: all 0.3s ease;
            width: 100%;
            margin-top: 1rem;
        }
        .pay-btn { background: linear-gradient(45deg, #28a745, #20c997); }
        .pay-btn:hover { background: linear-gradient(45deg, #20c997, #28a745); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4); }
        .cancel-btn { background: linear-gradient(45deg, #dc3545, #fd7e14); }
        .cancel-btn:hover { background: linear-gradient(45deg, #fd7e14, #dc3545); transform: translateY(-2px); box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4); }
        .success-alert { background: linear-gradient(45deg, #28a745, #20c997); color: white; border: none; border-radius: 15px; }
        .error-alert { background: linear-gradient(45deg, #dc3545, #fd7e14); color: white; border: none; border-radius: 15px; }
    </style>
</head>

<body class="index-page">
    <?php include('inc/header.php'); ?>

    <main class="main">
        <section class="payment-hero">
            <div class="container text-center py-5">
                <div class="d-flex justify-content-center align-items-center mb-3">
                    <img src="assets/img/Vector.png" alt="" class="me-2">
                    <h2 class="m-0 text-white">Complete Payment</h2>
                    <img src="assets/img/Vector (1).png" alt="" class="ms-2">
                </div>
                <nav aria-label="breadcrumb" class="d-flex justify-content-center">
                    <ol class="breadcrumb bg-transparent">
                        <li class="breadcrumb-item"><a href="index" class="text-light fw-semibold text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item"><a href="subscription" class="text-light fw-semibold text-decoration-none">Subscription</a></li>
                        <li class="breadcrumb-item active text-light fw-semibold" aria-current="page">Payment</li>
                    </ol>
                </nav>
            </div>
        </section>
    </main>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <?php if (isset($success_msg)): ?>
                        <div class="alert success-alert text-center mb-4">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            <?= $success_msg ?>
                        </div>
                        <div class="text-center">
                            <a href="user-subscriptions" class="btn pay-btn" style="width: auto;">View Subscriptions</a>
                        </div>
                    <?php elseif (isset($error_msg)): ?>
                        <div class="alert error-alert text-center mb-4">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <?= $error_msg ?>
                        </div>
                        <div class="text-center">
                            <a href="subscription" class="btn pay-btn" style="width: auto;">Try Again</a>
                        </div>
                    <?php else: ?>
                        <div class="payment-card">
                            <div class="card-body p-4">
                                <h3 class="text-center mb-4">
                                    <i class="bi bi-credit-card-fill text-warning me-2"></i>
                                    Complete Your Payment
                                </h3>

                                <div class="order-summary">
                                    <h5 class="mb-3"><i class="bi bi-receipt me-2"></i> Order Summary</h5>
                                    
                                    <div class="order-item">
                                        <span class="order-label">Order Code:</span>
                                        <span class="order-value"><?= htmlspecialchars($order['order_code']) ?></span>
                                    </div>
                                    <div class="order-item">
                                        <span class="order-label">Subscription Plan:</span>
                                        <span class="order-value"><?= htmlspecialchars($order['subscription_title']) ?></span>
                                    </div>
                                    <div class="order-item">
                                        <span class="order-label">Validity Period:</span>
                                        <span class="order-value"><?= $order['valid_days'] ?> Days</span>
                                    </div>
                                    <div class="order-item">
                                        <span class="order-label">Delivery Date:</span>
                                        <span class="order-value"><?= date('M d, Y', strtotime($order['delivery_date'])) ?></span>
                                    </div>
                                    <div class="order-item">
                                        <span class="order-label">Total Amount:</span>
                                        <span class="order-value fs-5 text-success">₹<?= number_format($amount, 2) ?></span>
                                    </div>
                                </div>

                                <div class="payment-methods">
                                    <div class="payment-method selected">
                                        <i class="bi bi-credit-card"></i>
                                        <h6>Razorpay Checkout</h6>
                                        <small class="text-muted">Cards, UPI, NetBanking</small>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <button type="button" class="pay-btn" id="payBtn">
                                            <i class="bi bi-lock-fill me-2"></i>
                                            Pay Securely ₹<?= number_format($amount, 2) ?>
                                        </button>
                                    </div>
                                    <div class="col-md-6">
                                        <button type="button" class="cancel-btn" onclick="cancelPayment()">
                                            <i class="bi bi-x-circle me-2"></i>
                                            Cancel Payment
                                        </button>
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <small class="text-muted"><i class="bi bi-shield-check me-1"></i> Your payment is secured with SSL encryption</small>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <?php include('inc/footer.php'); ?>

    <script src="assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
    <script src="assets/vendor/aos/aos.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <?php if (isset($order) && !isset($_GET['payment_status'])): ?>
    <script>
        document.getElementById('payBtn').onclick = function () {
            var options = {
                "key": "<?= $razorpay_key_id ?>",
                "amount": "<?= $amount * 100 ?>",
                "currency": "INR",
                "order_id": "<?= $razorpay_order_id ?>",
                "name": "Amit Dairy & Sweets",
                "description": "Subscription Payment",
                "image": "assets/img/logo.webp",
                "handler": function (response) {
                    window.location.href = 
                        "verify_subscription_razorpay.php" 
                        + "?order_code=<?= urlencode($order['order_code']) ?>"
                        + "&razorpay_payment_id=" + response.razorpay_payment_id
                        + "&razorpay_order_id=" + response.razorpay_order_id
                        + "&razorpay_signature=" + response.razorpay_signature;
                },
                "prefill": {
                    "name": "<?= addslashes($user['full_name'] ?? '') ?>",
                    "email": "<?= addslashes($user['email'] ?? '') ?>",
                    "contact": "<?= addslashes($user['phone'] ?? '') ?>"
                },
                "theme": {
                    "color": "#28a745"
                }
            };

            var rzp = new Razorpay(options);
            rzp.on('payment.failed', function (response){
                Swal.fire({
                    icon: 'error',
                    title: 'Payment Failed',
                    text: response.error.description
                });
            });
            rzp.open();
        };

        function cancelPayment() {
            Swal.fire({
                title: 'Cancel Payment?',
                text: 'Are you sure you want to cancel this payment?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = 'subscription';
                }
            });
        }
    </script>
    <?php endif; ?>
</body>
</html>