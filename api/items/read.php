<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

$query = "SELECT id, name, description, price, created_at, updated_at FROM items ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();

$items = $stmt->fetchAll();

if ($items) {
    foreach ($items as &$item) {
        $item['id'] = intval($item['id']);
        $item['price'] = floatval($item['price']);
    }
    echo json_encode(['data' => $items]);
} else {
    echo json_encode(['data' => []]);
}
