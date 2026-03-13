<?php
header('Content-Type: application/json');
require('db.php');

$categoryId = isset($_POST['category_id']) ? (int) $_POST['category_id'] : 0;

if ($categoryId <= 0) {
    echo json_encode([]);
    exit;
}

$stmt = $conn->prepare("SELECT box_ids_json FROM categories WHERE id = ?");
$stmt->execute([$categoryId]);
$boxIdsJson = $stmt->fetchColumn();

if (!$boxIdsJson) {
    echo json_encode([]);
    exit;
}

// ✅ First Decode
$boxIds = json_decode($boxIdsJson, true);

// ✅ Handle Double Encoded JSON
if (is_string($boxIds)) {
    $boxIds = json_decode($boxIds, true);
}

// ✅ Ensure Proper Array
if (!is_array($boxIds) || empty($boxIds)) {
    echo json_encode([]);
    exit;
}

// ✅ Convert All IDs To Integer (IMPORTANT)
$boxIds = array_map('intval', $boxIds);

$placeholders = implode(',', array_fill(0, count($boxIds), '?'));

$sql = "SELECT id, box_name, box_price, box_image 
        FROM boxes 
        WHERE id IN ($placeholders)";

$stmt = $conn->prepare($sql);
$stmt->execute($boxIds);

$boxes = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo json_encode($boxes);
