<?php
session_start();
if (ob_get_length()) ob_clean();
header('Content-Type: application/json');
require_once 'db.php';
header('Content-Type: application/json');

// ✅ Check login
$user_id = $_SESSION['user_id'] ?? null;
if (!$user_id) {
    echo json_encode([
        'login_required' => true,
        'message' => 'Please login first to continue checkout.'
    ]);
    exit;
}

// ✅ Minimum order amount (from settings)
$settingStmt = $conn->query("SELECT value FROM settings LIMIT 1");
$setting = $settingStmt->fetch(PDO::FETCH_ASSOC);
$minAmount = isset($setting['value']) ? (float) $setting['value'] : 300.0;

// ✅ Add to Cart Logic
if (isset($_POST['product_id']) && isset($_POST['quantity']) && isset($_POST['box_id']) && !isset($_POST['address_details'])) {
    $product_id = (int) $_POST['product_id'];
    $quantity = (int) $_POST['quantity'];
    $box_id = $_POST['box_id'];
    $custom_text = trim($_POST['custom_text'] ?? '');
    $box_qty = (int) ($_POST['box_qty'] ?? 1);
    $selected_type = isset($_POST['selected_type']) ? (int)$_POST['selected_type'] : 0;

    $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        http_response_code(404);
        echo json_encode(['error' => 'Product not found']);
        exit;
    }

    $box_name = '-';
    $box_price = 0;

    if ($box_id === 'custom') {
        $box_name = 'Custom Box';
    } elseif ($box_id !== 'none') {
        $bstmt = $conn->prepare("SELECT box_name, box_price FROM sweet_boxes WHERE id = ?");
        $bstmt->execute([$box_id]);
        $box = $bstmt->fetch(PDO::FETCH_ASSOC);
        if ($box) {
            $box_name = $box['box_name'];
            $box_price = floatval($box['box_price']);
        }
    }

    $baseWeight = floatval(preg_replace('/[^0-9.]/', '', $product['weight']));
    if ($baseWeight <= 0) $baseWeight = 1000;
    
    $product_price = floatval($product['discount_price']);
    $product_weight = $product['weight'] ?? '-';
    if ($selected_type > 0) {
        $product_price = ($selected_type / $baseWeight) * $product_price;
        $product_weight = $selected_type . ' gram';
    }
    $subtotal = ($product_price * $quantity) + ($box_price * $box_qty);

    if ($subtotal < $minAmount) {
        http_response_code(400);
        echo json_encode(['error' => "Minimum order amount is ₹{$minAmount}."]);
        exit;
    }

    $cartItem = [
        'product_id' => $product['id'],
        'product_name' => $product['name'],
        'product_price' => $product_price,
        'product_image' => $product['product_image'],
        'product_weight' => $product_weight,
        'quantity' => $quantity,
        'box_name' => $box_name,
        'box_price' => $box_price,
        'custom_text' => $custom_text,
        'box_qty' => $box_qty,
    ];

    if (!isset($_SESSION['cart']))
        $_SESSION['cart'] = [];
    $_SESSION['cart'][] = $cartItem;

    echo json_encode(['success' => true, 'message' => 'Added to cart']);
    exit;
}

// ✅ Order placement
$address_details = trim($_POST['address_details'] ?? '');
$house_block = trim($_POST['house_block'] ?? '');
$area_road = trim($_POST['area_road'] ?? '');
$save_as = trim($_POST['save_as'] ?? '');
$receiver_name = trim($_POST['receiver_name'] ?? '');
$receiver_phone = trim($_POST['receiver_phone'] ?? '');
$receiver_email = trim($_POST['receiver_email'] ?? '');
$delivery_date = trim($_POST['delivery_date'] ?? '');
$delivery_time = trim($_POST['delivery_time'] ?? '');
$city = trim($_POST['city'] ?? '');
$state = trim($_POST['state'] ?? '');
$pincode = trim($_POST['pincode'] ?? '');
$address_id = (int)($_POST['address_id'] ?? 0);
$payment_method = trim($_POST['payment_method'] ?? 'cod');

// Debug logging
error_log("Payment method received: " . $payment_method);
error_log("POST data: " . print_r($_POST, true));

$allowed_save_as = ['Home', 'Work', 'Friends & Family', 'Others'];
$allowed_payment_methods = ['cod', 'online', 'upi', 'wallet', 'card', 'netbanking', 'banktransfer'];
$errors = [];

if (!$address_details)
    $errors[] = "Address details required.";
if (!$delivery_date)
    $errors[] = "Delivery date is required.";
if (!$delivery_time)
    $errors[] = "Delivery time is required.";
if (!$house_block)
    $errors[] = "House / Flat / Block No. required.";
if (!$area_road)
    $errors[] = "Apartment / Road / Area required.";
if (!in_array($save_as, $allowed_save_as))
    $save_as = 'Home'; // Default if invalid
if (!$city)
    $errors[] = "City is required.";
if (!$state)
    $errors[] = "State is required.";
if (!$pincode)
    $errors[] = "Pincode is required.";
if (!$receiver_name)
    $errors[] = "Receiver's name required.";
if (!$receiver_phone || !preg_match('/^\+?[0-9]{7,15}$/', $receiver_phone)) {
    $errors[] = "Valid receiver phone number required.";
}
if (!in_array($payment_method, $allowed_payment_methods)) {
    $errors[] = "Invalid payment method selected.";
}

if ($errors) {
    http_response_code(422);
    echo json_encode(['errors' => $errors]);
    exit;
}

// ✅ Generate Order Code
// $last = $conn->query("SELECT order_code FROM orders ORDER BY id DESC LIMIT 1")->fetch(PDO::FETCH_ASSOC);
// $nextNumber = (isset($last['order_code']) && preg_match('/^#O(\d{4})$/', $last['order_code'], $matches)) ? ((int)$matches[1] + 1) : 1;
// $order_code = '#O' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);


$order_code = 'ORD-' . time() . '-' . $user_id;



// ✅ Order Process
try {
    //
    // ✅ BUY NOW
    //
    if (isset($_POST['product_id']) && isset($_POST['box_name'])) {
        $product_id = (int) $_POST['product_id'];
        $quantity = (int) ($_POST['quantity'] ?? 1);
        $box_id = $_POST['box_id'] ?? 'none';
        $box_qty = isset($_POST['box_qty']) ? (int) $_POST['box_qty'] : 1;
        $box_name = $_POST['box_name'] ?? '-';
        if ($box_id === 'custom') $box_name = 'Custom Box';
        
        $box_price = floatval($_POST['box_price'] ?? 0);
        $custom_box_text = trim($_POST['custom_box_text'] ?? '');
        $selected_type = isset($_POST['selected_type']) ? (int)$_POST['selected_type'] : 0;

        $stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$product) {
            http_response_code(404);
            echo json_encode(['error' => 'Product not found']);
            exit;
        }

        $baseWeight = floatval(preg_replace('/[^0-9.]/', '', $product['weight']));
        if ($baseWeight <= 0) $baseWeight = 1000;
        
        $finalPrice = floatval($product['discount_price']);
        $finalWeight = $product['weight'] ?? '-';
        if ($selected_type > 0) {
            $finalPrice = ($selected_type / $baseWeight) * $finalPrice;
            $finalWeight = $selected_type . ' gram';
        }

        $product_json = [
            'product_id' => $product['id'],
            'product_name' => $product['name'],
            'product_price' => $finalPrice,
            'product_image' => $product['product_image'],
            'product_weight' => $finalWeight,
            'quantity' => $quantity,
            'box_name' => $box_name,
            'box_price' => $box_price,
            'custom_text' => $custom_box_text,
            'box_qty' => $box_qty,
        ];

        $subtotal = ($product_json['product_price'] * $quantity) + ($product_json['box_price'] * $box_qty);

        if ($subtotal < $minAmount) {
            http_response_code(400);
            echo json_encode(['error' => "Minimum order amount is ₹{$minAmount}."]);
            exit;
        }

        // Fetch customer details from user table
        $userStmt = $conn->prepare("SELECT full_name, email, phone FROM users WHERE id = ?");
        $userStmt->execute([$user_id]);
        $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
        $customer_name = $userData['full_name'] ?? 'Customer';
        $customer_email = $userData['email'] ?? '';
        $customer_phone = $userData['phone'] ?? '';

        $delivery_address = ($house_block ? $house_block . ', ' : '') . ($area_road ? $area_road . ', ' : '') . $city . ', ' . $state . ($pincode ? ' - ' . $pincode : '');

        // 🟢 Calculate total weight in KG (Universal)
        $totalWeightKg = 0;
        $baseWeight = floatval(preg_replace('/[^0-9.]/', '', $product['weight']));
        if ($baseWeight <= 0) $baseWeight = 1000;
        
        $itemWeightGrams = ($selected_type > 0) ? $selected_type : $baseWeight;
        $totalWeightKg = ($itemWeightGrams / 1000) * $quantity;

        // 🟡 Fetch matching slab
        $advancePercentage = 100; // Default
        $slabStmt = $conn->prepare("SELECT advance_percentage FROM payment_slabs WHERE min_km <= ? AND max_km >= ? AND status = 1 LIMIT 1");
        $slabStmt->execute([$totalWeightKg, $totalWeightKg]);
        $slab = $slabStmt->fetch(PDO::FETCH_ASSOC);
        if ($slab) {
            $advancePercentage = floatval($slab['advance_percentage']);
        }

        // 🟡 Calculate advance amount (Only for online payments)
        $advance_amount = $subtotal; // Default for COD/Full payment
        if (in_array($payment_method, ['online', 'card', 'upi', 'netbanking', 'banktransfer', 'wallet'])) {
            $advance_amount = ($subtotal * $advancePercentage) / 100;
        } else {
            // For COD, advance is 0 (all remaining)
            $advance_amount = 0;
        }


    // ✅ Ensure address exists in the address book (Auto-save)
    try {
        if ($address_id > 0) {
            // Validate if this address belongs to the user
            $checkAddr = $conn->prepare("SELECT id FROM address WHERE id = ? AND user_id = ? LIMIT 1");
            $checkAddr->execute([$address_id, $user_id]);
            if (!$checkAddr->fetch()) $address_id = 0; // Reset if invalid
        }

        if ($address_id <= 0) {
            // Check if exact address already exists for this user
            $checkAddr = $conn->prepare("SELECT id FROM address WHERE user_id = ? AND house_block = ? AND area_road = ? AND city = ? AND pincode = ? LIMIT 1");
            $checkAddr->execute([$user_id, $house_block, $area_road, $city, $pincode]);
            $existing = $checkAddr->fetch();
            if ($existing) {
                $address_id = $existing["id"];
            } else {
                // Save new address
                $insAddr = $conn->prepare("INSERT INTO address (user_id, full_name, phone, house_block, area_road, city, state, pincode, save_as, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $insAddr->execute([$user_id, $receiver_name, $receiver_phone, $house_block, $area_road, $city, $state, $pincode, $address_id, $save_as]);
                $address_id = $conn->lastInsertId();
            }
        }
    } catch (Exception $e) {
        error_log("Address linkage/auto-save failed: " . $e->getMessage());
    }

        $stmt = $conn->prepare("INSERT INTO orders 
            (order_code, user_id, customer_id, customer_name, customer_email, customer_phone, delivery_address, cart_data, subtotal, total_amount, advance_amount, total_weight_kg, number_of_boxes, address_details, house_block, area_road, delivery_city, delivery_state, delivery_pincode, address_id, save_as, receiver_name, receiver_phone, delivery_date, delivery_time, payment_method, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

        $stmt->execute([
            $order_code,
            $user_id,
            $user_id,
            $customer_name,
            $customer_email,
            $customer_phone,
            $delivery_address,
            json_encode([$product_json], JSON_UNESCAPED_UNICODE),
            $subtotal,
            $subtotal, // total_amount
            $advance_amount,
            $totalWeightKg,
            $box_qty,
            $address_details,
            $house_block,
            $area_road,
            $city,
            $state,
            $pincode,
            $address_id, $save_as,
            $receiver_name,
            $receiver_phone,
            $delivery_date,
            $delivery_time,
            $payment_method
        ]);

        $order_id = $conn->lastInsertId();

        // ✅ Save Order Items
        $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total) VALUES (?, ?, ?, ?, ?, ?)");
        $itemStmt->execute([
            $order_id,
            $product_json['product_id'],
            $product_json['product_name'],
            $product_json['product_price'],
            $product_json['quantity'],
            $subtotal
        ]);

        // Handle payment based on method for Buy Now
        // Pass full subtotal for COD, advance_amount for others
        $paymentAmount = ($payment_method === 'cod') ? $subtotal : $advance_amount;
        $paymentResponse = handlePayment($payment_method, $paymentAmount, $order_code, $user_id);

        if ($paymentResponse['success']) {
            try {
                // --- User SMS/Email ---
                $userMsg_en = "Dear $receiver_name, your order ($order_code) has been placed successfully! Delivery Date: $delivery_date.";
                $userMsg_hi = "प्रिय $receiver_name, आपका ऑर्डर ($order_code) सफलतापूर्वक बुक हो गया है! डिलीवरी तिथि: $delivery_date.";
                $userMsg_bi = $userMsg_en . "<br><br>" . $userMsg_hi; // For email
                $userMsg_bi_sms = $userMsg_en . "\n\n" . $userMsg_hi;  // For SMS
                send_sms($receiver_phone, $userMsg_bi_sms);
                send_email($receiver_email, 'Order Placed - Amit Dairy & Sweets', $userMsg_bi);

                // --- Admin SMS/Email if delivery is within 2 days ---
                $adminPhone = '9889090837';
                $adminEmail = 'jatin@wayone.co.in';
                $daysToDelivery = 99;
                if ($delivery_date) {
                    $dt = new DateTime($delivery_date);
                    $now = new DateTime();
                    $daysToDelivery = (int) $now->diff($dt)->format('%r%a');
                }
                if ($daysToDelivery <= 2 && $daysToDelivery >= 0) {
                    $adminMsg_en = "Order $order_code scheduled for delivery on $delivery_date.";
                    $adminMsg_hi = "ऑर्डर $order_code की डिलीवरी $delivery_date को निर्धारित है।";
                    $adminMsg_bi = $adminMsg_en . "<br><br>" . $adminMsg_hi;
                    $adminMsg_bi_sms = $adminMsg_en . "\n\n" . $adminMsg_hi;
                    send_sms($adminPhone, $adminMsg_bi_sms);
                    send_email($adminEmail, 'Upcoming Delivery - Amit Dairy & Sweets', $adminMsg_bi);
                }
            } catch (Exception $e) {
                error_log("Notification failed: " . $e->getMessage());
            }

            $response = [
                'success' => true,
                'message' => $paymentResponse['message'],
                'payment_redirect' => $paymentResponse['redirect_url'] ?? null,
                'order_code' => $order_code
            ];
            error_log("Payment response: " . print_r($response, true));
            echo json_encode($response);
        } else {
            $response = [
                'success' => false,
                'error' => $paymentResponse['error']
            ];
            error_log("Payment error response: " . print_r($response, true));
            echo json_encode($response);
        }
        exit;
    }

    //
    // ✅ CART ORDER
    //
    //
// ✅ CART ORDER
//
    if (empty($_SESSION['cart'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Cart is empty']);
        exit;
    }

    // 🟢 Calculate combined weight and totals
    $subtotal = 0;
    $totalBoxCount = 0;
    $totalWeightKg = 0;

    foreach ($_SESSION['cart'] as $item) {
        $qty = (int) ($item['quantity'] ?? 0);
        $boxQty = (int) ($item['box_qty'] ?? 0);
        $price = floatval($item['product_price'] ?? 0);
        $box = floatval($item['box_price'] ?? 0);
        $subtotal += ($price * $qty) + ($box * $boxQty);
        $totalBoxCount += $boxQty;

        // Weight calculation
        preg_match('/^([\d.]+)\s*([a-zA-Z]*)$/', $item['product_weight'] ?? '1kg', $matches);
        $weightValue = isset($matches[1]) ? (float) $matches[1] : 1;
        $weightUnit = strtolower($matches[2] ?? 'kg');
        
        $itemWeightKg = $weightValue;
        if ($weightUnit == 'g' || $weightUnit == 'gram' || $weightUnit == 'grams') {
            $itemWeightKg = $weightValue / 1000;
        }
        $totalWeightKg += ($itemWeightKg * $qty);
    }

    // 🟡 Fetch matching slab
    $advancePercentage = 100; // Default
    $slabStmt = $conn->prepare("SELECT advance_percentage FROM payment_slabs WHERE min_km <= ? AND max_km >= ? AND status = 1 LIMIT 1");
    $slabStmt->execute([$totalWeightKg, $totalWeightKg]);
    $slab = $slabStmt->fetch(PDO::FETCH_ASSOC);
    if ($slab) {
        $advancePercentage = floatval($slab['advance_percentage']);
    }

    // 🟡 Calculate advance amount (Only for online payments)
    $advance_amount = $subtotal; // Default
    if (in_array($payment_method, ['online', 'card', 'upi', 'netbanking', 'banktransfer', 'wallet'])) {
        $advance_amount = ($subtotal * $advancePercentage) / 100;
    } else {
        $advance_amount = 0; // For COD
    }

    // ✅ YE CHECK सबसे पहले करो - order insert करने से पहले
    if ($subtotal < $minAmount) {
        http_response_code(400);
        echo json_encode([
            'success' => false,
            'error' => "Minimum order amount is ₹{$minAmount}. Your total is ₹" . number_format($subtotal, 2)
        ]);
        exit;
    }

    // Fetch customer details from user table
    $userStmt = $conn->prepare("SELECT full_name, email, phone FROM users WHERE id = ?");
    $userStmt->execute([$user_id]);
    $userData = $userStmt->fetch(PDO::FETCH_ASSOC);
    $customer_name = $userData['full_name'] ?? 'Customer';
    $customer_email = $userData['email'] ?? '';
    $customer_phone = $userData['phone'] ?? '';

    $delivery_address = ($house_block ? $house_block . ', ' : '') . ($area_road ? $area_road . ', ' : '') . $city . ', ' . $state . ($pincode ? ' - ' . $pincode : '');

    // ✅ अब order insert करो
    // ✅ Ensure address exists in the address book (Auto-save)
    try {
        if ($address_id > 0) {
            // Validate if this address belongs to the user
            $checkAddr = $conn->prepare("SELECT id FROM address WHERE id = ? AND user_id = ? LIMIT 1");
            $checkAddr->execute([$address_id, $user_id]);
            if (!$checkAddr->fetch()) $address_id = 0; // Reset if invalid
        }

        if ($address_id <= 0) {
            // Check if exact address already exists for this user
            $checkAddr = $conn->prepare("SELECT id FROM address WHERE user_id = ? AND house_block = ? AND area_road = ? AND city = ? AND pincode = ? LIMIT 1");
            $checkAddr->execute([$user_id, $house_block, $area_road, $city, $pincode]);
            $existing = $checkAddr->fetch();
            if ($existing) {
                $address_id = $existing["id"];
            } else {
                // Save new address
                $insAddr = $conn->prepare("INSERT INTO address (user_id, full_name, phone, house_block, area_road, city, state, pincode, save_as, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");
                $insAddr->execute([$user_id, $receiver_name, $receiver_phone, $house_block, $area_road, $city, $state, $pincode, $save_as]);
                $address_id = $conn->lastInsertId();
            }
        }
    } catch (Exception $e) {
        error_log("Address linkage/auto-save failed: " . $e->getMessage());
    }
        $stmt = $conn->prepare("INSERT INTO orders (order_code, user_id, customer_id, customer_name, customer_email, customer_phone, delivery_address, cart_data, subtotal, total_amount, advance_amount, total_weight_kg, number_of_boxes, address_details, house_block, area_road, delivery_city, delivery_state, delivery_pincode, address_id, save_as, receiver_name, receiver_phone, delivery_date, delivery_time, payment_method, created_at) 
    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())");

    $stmt->execute([
        $order_code,
        $user_id,
        $user_id,
        $customer_name,
        $customer_email,
        $customer_phone,
        $delivery_address,
        json_encode($_SESSION['cart'], JSON_UNESCAPED_UNICODE),
        $subtotal,
        $subtotal, // total_amount
        $advance_amount,
        $totalWeightKg,
        $totalBoxCount,
        $address_details,
        $house_block,
        $area_road,
        $city,
        $state,
        $pincode,
        $address_id, $save_as,
        $receiver_name,
        $receiver_phone,
        $delivery_date,
        $delivery_time,
        $payment_method
    ]);

    $order_id = $conn->lastInsertId();

    // ✅ Save Order Items
    $itemStmt = $conn->prepare("INSERT INTO order_items (order_id, product_id, product_name, price, quantity, total) VALUES (?, ?, ?, ?, ?, ?)");
    foreach ($_SESSION['cart'] as $item) {
        $itemTotal = (floatval($item['product_price'] ?? 0) * intval($item['quantity'] ?? 0)) + (floatval($item['box_price'] ?? 0) * intval($item['box_qty'] ?? 0));
        $itemStmt->execute([
            $order_id,
            $item['product_id'],
            $item['product_name'],
            $item['product_price'],
            $item['quantity'],
            $itemTotal
        ]);
    }

    
    
// Handle payment based on method
    // Pass full subtotal for COD, advance_amount for others
    $paymentAmount = ($payment_method === 'cod') ? $subtotal : $advance_amount;
    $paymentResponse = handlePayment($payment_method, $paymentAmount, $order_code, $user_id);
    if ($paymentResponse['success']) {
        try {
            // --- User SMS/Email ---
            $userMsg_en = "Dear $receiver_name, your order ($order_code) has been placed successfully! Delivery Date: $delivery_date.";
            $userMsg_hi = "प्रिय $receiver_name, आपका ऑर्डर ($order_code) सफलतापूर्वक बुक हो गया है! डिलीवरी तिथि: $delivery_date.";
            $userMsg_bi = $userMsg_en . "<br><br>" . $userMsg_hi; // For email
            $userMsg_bi_sms = $userMsg_en . "\n\n" . $userMsg_hi;  // For SMS
            send_sms($receiver_phone, $userMsg_bi_sms);
            send_email($receiver_email, 'Order Placed - Amit Dairy & Sweets', $userMsg_bi);

            // --- Admin SMS/Email if delivery is within 2 days ---
            $adminPhone = '9889090837';
            $adminEmail = 'jatin@wayone.co.in';
            $daysToDelivery = 99;
            if ($delivery_date) {
                $dt = new DateTime($delivery_date);
                $now = new DateTime();
                $daysToDelivery = (int) $now->diff($dt)->format('%r%a');
            }
            if ($daysToDelivery <= 2 && $daysToDelivery >= 0) {
                $adminMsg_en = "Order $order_code scheduled for delivery on $delivery_date.";
                $adminMsg_hi = "ऑर्डर $order_code की डिलीवरी $delivery_date को निर्धारित है।";
                $adminMsg_bi = $adminMsg_en . "<br><br>" . $adminMsg_hi;
                $adminMsg_bi_sms = $adminMsg_en . "\n\n" . $adminMsg_hi;
                send_sms($adminPhone, $adminMsg_bi_sms);
                send_email($adminEmail, 'Upcoming Delivery - Amit Dairy & Sweets', $adminMsg_bi);
            }
        } catch (Exception $e) {
            error_log("Notification failed: " . $e->getMessage());
        }

        // NOTE: Do NOT clear session cart here for online/external payments.
        // Clearing should happen only after confirmed payment success (handled
        // by the payment callback / frontend confirmation flow) to avoid
        // removing items if the user goes back from the gateway.

        $response = [
            'success' => true,
            'message' => $paymentResponse['message'],
            'payment_redirect' => $paymentResponse['redirect_url'] ?? null,
            'order_code' => $order_code
        ];
        error_log("Cart payment response: " . print_r($response, true));
        echo json_encode($response);
    } else {
        $response = [
            'success' => false,
            'error' => $paymentResponse['error']
        ];
        error_log("Cart payment error response: " . print_r($response, true));
        echo json_encode($response);
    }
    exit;

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(['error' => 'Database error: ' . $e->getMessage()]);
}

// Payment handling function
function handlePayment($paymentMethod, $amount, $orderCode, $userId)
{
    error_log("handlePayment called with method: " . $paymentMethod . ", amount: " . $amount . ", orderCode: " . $orderCode);
    switch ($paymentMethod) {
        case 'cod':
            return [
                'success' => true,
                'message' => 'Order placed successfully! Pay ₹' . number_format($amount, 2) . ' on delivery.',
                'redirect_url' => 'cart?payment=success&order_code=' . $orderCode . '&amount=' . $amount . '&payment_method=cod'
            ];

        case 'online':
        case 'card':
            return [
                'success' => true,
                'message' => 'Redirecting to payment gateway...',
                'redirect_url' => 'payment_gateway.php?order_code=' . $orderCode . '&amount=' . $amount  // ✅ Add amount
            ];

        case 'upi':
            // Generate UPI payment link
            return [
                'success' => true,
                'message' => 'UPI payment initiated. Check your phone for payment link.',
                'redirect_url' => 'payment_gateway?order_code=' . $orderCode . '&amount=' . $amount
            ];

        case 'netbanking':
            // Redirect to payment gateway for net banking
            return [
                'success' => true,
                'message' => 'Redirecting to net banking...',
                'redirect_url' => 'payment_gateway.php?order_code=' . $orderCode . '&amount=' . $amount
            ];

        case 'banktransfer':
            // Bank transfer instructions
            return [
                'success' => true,
                'message' => 'Bank transfer details provided. Please transfer ₹' . number_format($amount, 2) . ' to our account.',
                'redirect_url' => 'payment_gateway.php?order_code=' . $orderCode . '&amount=' . $amount
            ];

        case 'wallet':
            // Check wallet balance and deduct
            return [
                'success' => true,
                'message' => 'Payment completed from wallet balance.',
                'redirect_url' => 'cart?payment=success&order_code=' . $orderCode . '&amount=' . number_format($amount, 2) . '&payment_method=wallet'
            ];

        default:
            return [
                'success' => false,
                'error' => 'Invalid payment method'
            ];
    }
}

// --- Notification helpers ---
function send_sms($to, $msg)
{
    if (!$to) {
        error_log("SMS not sent: missing phone number. Message: $msg");
        return false;
    }
    // Replace with your SMS API integration
    // Example: file_get_contents('https://sms-api.example.com/send?to=' . urlencode($to) . '&msg=' . urlencode($msg));
    error_log("SMS to $to: $msg");
    return true;
}

function send_email($to, $subject, $body)
{
    if (!$to) {
        error_log("Email not sent: missing email address. Subject: $subject");
        return false;
    }
    require_once __DIR__ . '/../vendor/autoload.php';
    global $conn;

    // Load SMTP config from gateways table (managed by admin panel)
    $smtpConfig = null;
    try {
        $smtpStmt = $conn->prepare("SELECT config, active FROM gateways WHERE name = 'smtp' LIMIT 1");
        $smtpStmt->execute();
        $smtpRow = $smtpStmt->fetch(PDO::FETCH_ASSOC);
        if ($smtpRow && $smtpRow['active'] && $smtpRow['config']) {
            $appKey = 'base64:zldwTFUD4MI0lBseRn2xOPqs5pdAx340arLMoFJrIY4=';
            $encKey = base64_decode(str_replace('base64:', '', $appKey));
            $data = json_decode(base64_decode($smtpRow['config']), true);
            if ($data && isset($data['iv'], $data['value'])) {
                $decrypted = openssl_decrypt($data['value'], 'aes-256-cbc', $encKey, 0, base64_decode($data['iv']));
                if ($decrypted) $smtpConfig = json_decode($decrypted, true);
            }
        }
    } catch (Exception $e) { /* fallback to hardcoded */ }

    $mail = new \PHPMailer\PHPMailer\PHPMailer();
    $mail->isSMTP();
    $mail->Host       = $smtpConfig['host'] ?? 'smtp.gmail.com';
    $mail->SMTPAuth   = true;
    $mail->Username   = $smtpConfig['username'] ?? 'your@email.com';
    $mail->Password   = $smtpConfig['password'] ?? 'yourpassword';
    $mail->SMTPSecure = ($smtpConfig['encryption'] ?? 'tls') === 'ssl' ? 'ssl' : 'tls';
    $mail->Port       = $smtpConfig['port'] ?? 587;

    $fromEmail = $smtpConfig['from_email'] ?? 'no-reply@amitdairy.com';
    $fromName  = $smtpConfig['from_name'] ?? 'Amit Dairy & Sweets';
    $mail->setFrom($fromEmail, $fromName);
    $mail->addAddress($to);
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $body;
    try {
        $result = $mail->send();
        error_log('Mail sent to ' . $to . ' result: ' . var_export($result, true));
        return $result;
    } catch (\Exception $e) {
        error_log('Mail error: ' . $e->getMessage());
        return false;
    }
}
