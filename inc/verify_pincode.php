<?php
ob_start();
session_start();
require 'db.php'; // PDO connection

header('Content-Type: application/json');
ob_clean();

$pincode = trim($_POST['pincode'] ?? '');

if (!preg_match('/^\d{6}$/', $pincode)) {
    echo json_encode(['status' => false, 'message' => 'Invalid pincode format.']);
    exit;
}

try {
    // Check if the pincode exists and is active in delivery_locations
    $stmt = $conn->prepare("SELECT pincode FROM delivery_locations WHERE pincode = ? AND is_active = 1");
    $stmt->execute([$pincode]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);
    
    if ($row) {
        $_SESSION['delivery_pincode'] = $pincode;
        echo json_encode(['status' => true, 'message' => 'Delivery available to ' . $pincode]);
        exit;
    }

    echo json_encode(['status' => false, 'message' => 'Sorry, we do not deliver to this location.']);
} catch (PDOException $e) {
    error_log("Pincode check failed: " . $e->getMessage());
    echo json_encode(['status' => false, 'message' => 'Database error. Please try again.']);
}
