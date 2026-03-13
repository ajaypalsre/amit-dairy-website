<?php
session_start();
require_once 'inc/db.php';

$order_code = $_GET['order_code'] ?? '';
$amount = $_GET['amount'] ?? 0;

if (!$order_code || !$amount) {
    die('Invalid payment request');
}

/* ===== Razorpay TEST KEYS (abhi yahin hardcode) ===== */
$razorpay_key_id = "rzp_test_SGoXBsBhe5l1b8";      // <-- yahan apni key
$razorpay_secret = "k0pKvLtd8P1xunidx1qo2E7F";           // <-- yahan apna secret
require 'vendor/autoload.php';

use Razorpay\Api\Api;

$api = new Api($razorpay_key_id, $razorpay_secret);

$razorpayOrder = $api->order->create([
    'receipt' => $order_code,
    'amount' => intval($amount * 100),
    'currency' => 'INR'
]);

$razorpay_order_id = $razorpayOrder['id'];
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

                    // SUCCESS
                    alert("Payment Successful\nPayment ID: " + response.razorpay_payment_id);

                    // Redirect after success
                    window.location.href =
                        "cart?payment=success"
                        + "&order_code=<?= urlencode($order_code) ?>"
                        + "&amount=<?= urlencode($amount) ?>"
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