<?php
session_start();
require_once 'inc/db.php';

$order_code = $_GET['order_code'] ?? '';
$status = $_GET['status'] ?? 'paid';

if (!$order_code || !isset($_SESSION['user_id'])) {
    header("Location: cart?payment=failed&message=Invalid session or order code");
    exit;
}

try {
    // Fetch order details for the redirect (to avoid 0.00 amount in popup)
    $orderStmt = $conn->prepare("SELECT total_amount FROM orders WHERE order_code = ? LIMIT 1");
    $orderStmt->execute([$order_code]);
    $orderData = $orderStmt->fetch(PDO::FETCH_ASSOC);
    $amount = $orderData['total_amount'] ?? 0;

    // Update payment status
    $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, updated_at = NOW() WHERE order_code = ? AND user_id = ?");
    $stmt->execute([$status, $order_code, $_SESSION['user_id']]);

    // Redirect to success page with amount
    header("Location: cart?payment=success&order_code=" . urlencode($order_code) . "&amount=" . urlencode($amount));
    exit;
} catch (PDOException $e) {
    error_log("Payment update error: " . $e->getMessage());
    header("Location: cart?payment=error&message=Database update failed");
    exit;
}
?>
