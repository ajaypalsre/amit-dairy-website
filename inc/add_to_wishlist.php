<?php
session_start();
require_once 'db.php'; // अपनी database connection फाइल को यहाँ include करें

// Check if product_id sends via POST
if (isset($_POST['product_id'])) {

    $product_id = $_POST['product_id'];

    // Database से product की details निकालें
    $stmt = $conn->prepare("SELECT * FROM products WHERE id = :id");
    $stmt->execute(['id' => $product_id]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        // Toggle Logic: If already in wishlist, remove it. Otherwise, add it.
        if (isset($_SESSION['wishlist'][$product_id])) {
            unset($_SESSION['wishlist'][$product_id]);
        } else {
            // सही Image Path सेट करें
            $imagePath = $product['product_image'];

            // Session में डेटा सेव करें
            $_SESSION['wishlist'][$product_id] = [
                "title" => $product['name'], // DB column 'name'
                "price" => $product['discount_price'] > 0 ? $product['discount_price'] : $product['price'], // Discount price prefer करें
                "image" => 'storage/' . $imagePath
            ];
        }
    }
}

// वापस उसी पेज पर भेज दें जहाँ से user आया था
if (isset($_SERVER['HTTP_REFERER'])) {
    header("Location: " . $_SERVER['HTTP_REFERER']);
} else {
    header("Location: ../wishlist");
}
exit;
?>