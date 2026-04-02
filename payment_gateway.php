<?php
session_start();
require_once 'inc/db.php';

$order_code = $_GET['order_code'] ?? '';
$amount = $_GET['amount'] ?? 0;

if (!$order_code || !$amount) {
    die('Invalid payment request');
}

/* ===== Razorpay keys from admin dashboard (gateways table) ===== */
require 'vendor/autoload.php';

use Razorpay\Api\Api;

// Fetch credentials from the shared gateways table (managed by admin panel)
$gatewayStmt = $conn->prepare("SELECT mode, test_key, test_secret, live_key, live_secret, active FROM gateways WHERE name = 'razorpay' LIMIT 1");
$gatewayStmt->execute();
$gatewayRow = $gatewayStmt->fetch(PDO::FETCH_ASSOC);

if ($gatewayRow && $gatewayRow['active']) {
    // Laravel encrypts values — decrypt using APP_KEY
    $appKey = 'base64:zldwTFUD4MI0lBseRn2xOPqs5pdAx340arLMoFJrIY4='; // Must match amit-dairy .env APP_KEY
    $encryptionKey = base64_decode(str_replace('base64:', '', $appKey));

    function decryptLaravelValue($payload, $key) {
        $payload = json_decode(base64_decode($payload), true);
        if (!$payload || !isset($payload['iv'], $payload['value'])) return null;
        $iv = base64_decode($payload['iv']);
        $decrypted = openssl_decrypt($payload['value'], 'aes-256-cbc', $key, 0, $iv);
        return $decrypted !== false ? $decrypted : null;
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
        'receipt' => $order_code,
        'amount' => intval($amount * 100),
        'currency' => 'INR'
    ]);

    $razorpay_order_id = $razorpayOrder['id'];

    // Update order with razorpay_order_id immediately after generation
    $stmt = $conn->prepare("UPDATE orders SET razorpay_order_id = ? WHERE order_code = ?");
    $stmt->execute([$razorpay_order_id, $order_code]);
} catch (Razorpay\Api\Errors\BadRequestError $e) {
    die('<div class="container mt-5"><div class="alert alert-danger">Razorpay Authentication failed: ' . htmlspecialchars($e->getMessage()) . '. Check your credentials in the admin dashboard.</div></div>');
} catch (Exception $e) {
    die('<div class="container mt-5"><div class="alert alert-danger">Error: ' . htmlspecialchars($e->getMessage()) . '</div></div>');
}
?>


<!DOCTYPE html>
<html>

<head>
    <title>Pay Now - Amit Dairy</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Razorpay Checkout -->
    <script src="https://checkout.razorpay.com/v1/checkout.js"></script>

    <!-- Bootstrap -->
    <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
</head>

<body style="background:#f5f5f5">

    <div class="container mt-5">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h4>Amit Dairy & Sweets</h4>
                <p class="mb-0">Order: <?= htmlspecialchars($order_code) ?></p>
            </div>

            <div class="card-body text-center">
                <h3 class="mb-3">Amount to Pay</h3>
                <h2 class="text-success mb-4">₹<?= number_format($amount, 2) ?></h2>

                <button id="payBtn" class="btn btn-lg btn-success">
                    Pay Now
                </button>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('payBtn').onclick = function () {

            var options = {
                "key": "<?= $razorpay_key_id ?>",
                "amount": "<?= $amount * 100 ?>", // paise
                "currency": "INR",
                "order_id": "<?= $razorpay_order_id ?>",
                "name": "Amit Dairy & Sweets",
                "description": "Order Payment",
                "image": "assets/img/logo.png",
                "handler": function (response) {

                    // Redirect to verification script
                    window.location.href =
                        "verify_razorpay.php"
                        + "?order_code=<?= urlencode($order_code) ?>"
                        + "&status=paid"
                        + "&razorpay_payment_id=" + response.razorpay_payment_id
                        + "&razorpay_order_id=" + response.razorpay_order_id
                        + "&razorpay_signature=" + response.razorpay_signature;
                },
                "prefill": {
                    "name": "Customer",
                    "email": "test@example.com",
                    "contact": "9999999999"
                },
                "theme": {
                    "color": "#28a745"
                }
            };

            var rzp = new Razorpay(options);
            rzp.open();
        };
    </script>

</body>

</html>