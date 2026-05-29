<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../config/database.php';

$database = new Database();
$db = $database->getConnection();

$data = json_decode(file_get_contents('php://input'), true);

if (!isset($data['name']) || empty(trim($data['name']))) {
    http_response_code(400);
    echo json_encode(['message' => 'Name is required.']);
    exit;
}

$name = htmlspecialchars(strip_tags(trim($data['name'])));
$description = isset($data['description']) ? htmlspecialchars(strip_tags(trim($data['description']))) : null;
$price = isset($data['price']) ? floatval($data['price']) : 0.00;

$query = "INSERT INTO items (name, description, price) VALUES (:name, :description, :price)";
$stmt = $db->prepare($query);

$stmt->bindParam(':name', $name);
$stmt->bindParam(':description', $description);
$stmt->bindParam(':price', $price);

if ($stmt->execute()) {
    $id = $db->lastInsertId();
    http_response_code(201);
    echo json_encode([
        'message' => 'Item created successfully.',
        'id' => intval($id)
    ]);
} else {
    http_response_code(500);
    echo json_encode(['message' => 'Failed to create item.']);
}
