<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents('php://input'), true);

$id = isset($data['id']) ? intval($data['id']) : 0;

if ($id <= 0) {
    http_response_code(400);
    echo json_encode(['message' => 'Invalid ID.']);
    exit;
}

if (!isset($data['name']) || empty(trim($data['name']))) {
    http_response_code(400);
    echo json_encode(['message' => 'Name is required.']);
    exit;
}

$name = htmlspecialchars(strip_tags(trim($data['name'])));
$description = isset($data['description']) ? htmlspecialchars(strip_tags(trim($data['description']))) : null;
$price = isset($data['price']) ? floatval($data['price']) : 0.00;

// Check if item exists
$checkQuery = "SELECT id FROM items WHERE id = :id LIMIT 1";
$checkStmt = $db->prepare($checkQuery);
$checkStmt->bindParam(':id', $id, PDO::PARAM_INT);
$checkStmt->execute();

if (!$checkStmt->fetch()) {
    http_response_code(404);
    echo json_encode(['message' => 'Item not found.']);
    exit;
}

$query = "UPDATE items SET name = :name, description = :description, price = :price WHERE id = :id";
$stmt = $db->prepare($query);

$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->bindParam(':name', $name);
$stmt->bindParam(':description', $description);
$stmt->bindParam(':price', $price);

if ($stmt->execute()) {
    echo json_encode(['message' => 'Item updated successfully.']);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'Failed to update item.']);
}
