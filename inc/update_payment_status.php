<?php
session_start();
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $order_code = $_POST['order_code'] ?? '';
    $status = $_POST['status'] ?? '';
    
    if (!$order_code || !$status) {
        echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
        exit;
    }
    
    try {
        error_log("Updating payment status for order: $order_code, status: $status, user_id: " . ($_SESSION['user_id'] ?? 'NONE'));
        $stmt = $conn->prepare("UPDATE orders SET payment_status = ?, updated_at = NOW() WHERE order_code = ? AND user_id = ?");
        $stmt->execute([$status, $order_code, $_SESSION['user_id']]);
        
        error_log("Update affected rows: " . $stmt->rowCount());
        if ($stmt->rowCount() > 0) {
            echo json_encode(['success' => true, 'message' => 'Payment status updated successfully']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Order not found or already updated']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method']);
}
?> 