<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['message' => 'Invalid ID.']);
    exit;
}

$query = "SELECT id, name, description, price, created_at, updated_at FROM items WHERE id = :id LIMIT 1";
$stmt = $db->prepare($query);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->execute();

$item = $stmt->fetch();

if ($item) {
    $item['id'] = intval($item['id']);
    $item['price'] = floatval($item['price']);
    echo json_encode(['data' => $item]);
} else {
    http_response_code(404);
    echo json_encode(['message' => 'Item not found.']);
}
