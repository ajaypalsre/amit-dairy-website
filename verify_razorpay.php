<?php
session_start();
require_once 'inc/db.php';

$order_code = $_GET['order_code'] ?? '';
$status = $_GET['status'] ?? 'paid';
$razorpay_payment_id = $_GET['razorpay_payment_id'] ?? '';
$razorpay_order_id = $_GET['razorpay_order_id'] ?? '';
$razorpay_signature = $_GET['razorpay_signature'] ?? '';

if (!$order_code || !isset($_SESSION['user_id'])) {
    header("Location: cart?payment=failed&message=Invalid session or order code");
    exit;
}

try {
    // Fetch order details for the redirect (to avoid 0.00 amount in popup)
    $orderStmt = $conn->prepare("SELECT subtotal, total_amount, advance_amount, payment_method FROM orders WHERE order_code = ? LIMIT 1");
    $orderStmt->execute([$order_code]);
    $orderData = $orderStmt->fetch(PDO::FETCH_ASSOC);
    $total = $orderData['subtotal'] ?? 0;
    $advance = $orderData['advance_amount'] ?? 0;
    $method = $orderData['payment_method'] ?? 'online';

    // Amount to show as "processed" in success message
    $processedAmount = ($method == 'cod') ? $total : $advance;

    // Update payment status and Razorpay details
    $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, razorpay_payment_id = ?, razorpay_order_id = ?, razorpay_signature = ?, updated_at = NOW() WHERE order_code = ? AND user_id = ?");
    $stmt->execute([
        $status, 
        $razorpay_payment_id, 
        $razorpay_order_id, 
        $razorpay_signature, 
        $order_code, 
        $_SESSION['user_id']
    ]);

    // If payment is confirmed, clear the user's cart (session + DB)
    $confirmed = (strtolower($status) === 'paid' || !empty($razorpay_payment_id));
    if ($confirmed) {
        if (isset($_SESSION['cart'])) {
            unset($_SESSION['cart']);
        }
        if (isset($_SESSION['guest_cart'])) {
            unset($_SESSION['guest_cart']);
        }
        if (isset($_SESSION['user_id'])) {
            $delStmt = $conn->prepare("DELETE FROM cart WHERE user_id = ?");
            try {
                $delStmt->execute([$_SESSION['user_id']]);
            } catch (PDOException $e) {
                error_log("Failed to clear DB cart for user " . $_SESSION['user_id'] . ": " . $e->getMessage());
            }
        }
    }

    // Redirect to success page with breakdown info
    header("Location: cart?payment=success&order_code=" . urlencode($order_code) . "&amount=" . urlencode($processedAmount) . "&total=" . urlencode($total) . "&payment_method=" . urlencode($method));
    exit;
} catch (PDOException $e) {
    error_log("Payment update error: " . $e->getMessage());
    header("Location: cart?payment=error&message=Database update failed");
    exit;
}
?>
