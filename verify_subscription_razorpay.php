<?php
session_start();
require_once 'inc/db.php';

$order_code = $_GET['order_code'] ?? '';
$razorpay_payment_id = $_GET['razorpay_payment_id'] ?? '';
$razorpay_order_id = $_GET['razorpay_order_id'] ?? '';
$razorpay_signature = $_GET['razorpay_signature'] ?? '';

if (!$order_code || !isset($_SESSION['user_id'])) {
    header("Location: subscription_payment?payment_status=failed&message=Invalid session or order code");
    exit;
}

try {
    // Check if columns exist and add them if they don't
    $checkCol1 = $conn->query("SHOW COLUMNS FROM subscription_orders LIKE 'razorpay_payment_id'");
    $checkCol2 = $conn->query("SHOW COLUMNS FROM subscription_orders LIKE 'razorpay_order_id'");
    
    if ($checkCol1->rowCount() == 0) {
        $conn->exec("ALTER TABLE subscription_orders ADD COLUMN razorpay_payment_id VARCHAR(255) NULL AFTER status");
    }
    if ($checkCol2->rowCount() == 0) {
        $conn->exec("ALTER TABLE subscription_orders ADD COLUMN razorpay_order_id VARCHAR(255) NULL AFTER razorpay_payment_id");
    }

    // Update payment status from pending to active
    $stmt = $conn->prepare("UPDATE subscription_orders SET status = 'active', razorpay_payment_id = ?, razorpay_order_id = ?, updated_at = NOW() WHERE order_code = ? AND user_id = ?");
    $stmt->execute([
        $razorpay_payment_id,
        $razorpay_order_id,
        $order_code, 
        $_SESSION['user_id']
    ]);

    // Insert log
    if ($stmt->rowCount() > 0) {
        $stmtOrder = $conn->prepare("SELECT id FROM subscription_orders WHERE order_code = ?");
        $stmtOrder->execute([$order_code]);
        $orderRow = $stmtOrder->fetch(PDO::FETCH_ASSOC);
        
        if ($orderRow) {
            $logStmt = $conn->prepare("INSERT INTO subscription_logs (subscription_order_id, user_id, action, details, created_at) VALUES (?, ?, 'activated', ?, NOW())");
            $logStmt->execute([$orderRow['id'], $_SESSION['user_id'], "Subscription activated after successful payment via Razorpay. Payment ID: " . $razorpay_payment_id]);
        }
    }

        // Clear cart (if any) for the user after successful subscription payment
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
                error_log("Failed to clear DB cart after subscription for user " . $_SESSION['user_id'] . ": " . $e->getMessage());
            }
        }

    // Redirect to success page
    header("Location: subscription_payment?payment_status=success");
    exit;
} catch (PDOException $e) {
    error_log("Subscription payment update error: " . $e->getMessage());
    header("Location: subscription_payment?payment_status=failed&message=Database update failed");
    exit;
}
?>
