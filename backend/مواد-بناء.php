<?php

require_once 'db.php';

// Get user role and id from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Check if user is logged in
if (!$userID) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    // Validate and sanitize input
    $limit = (int) $_GET['limit'] ?? 10;
    $offset = (int) $_GET['offset'] ?? 0;

    // SQL query to select all materials
    $sql = 'SELECT * FROM materials ORDER BY id LIMIT :limit OFFSET :offset';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':limit', $limit, PDO::PARAM_INT);
    $stmt->bindParam(':offset', $offset, PDO::PARAM_INT);
    $stmt->execute();

    // Fetch and return data
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($data);
}

// Handle POST request
elseif ($method === 'POST') {
    // Validate and sanitize input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request body']);
        exit;
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // SQL query to insert new material
    $sql = 'INSERT INTO materials (name, description, price) VALUES (:name, :description, :price)';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':name', $input['name'], PDO::PARAM_STR);
    $stmt->bindParam(':description', $input['description'], PDO::PARAM_STR);
    $stmt->bindParam(':price', $input['price'], PDO::PARAM_FLOAT);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
        exit;
    }

    // Get inserted ID and return
    $lastID = $pdo->lastInsertId();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $lastID]);
}

// Handle PUT request
elseif ($method === 'PUT') {
    // Validate and sanitize input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request body']);
        exit;
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // SQL query to update material
    $sql = 'UPDATE materials SET name = :name, description = :description, price = :price WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $input['id'], PDO::PARAM_INT);
    $stmt->bindParam(':name', $input['name'], PDO::PARAM_STR);
    $stmt->bindParam(':description', $input['description'], PDO::PARAM_STR);
    $stmt->bindParam(':price', $input['price'], PDO::PARAM_FLOAT);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
        exit;
    }

    // Return success
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Material updated successfully']);
}

// Handle DELETE request
elseif ($method === 'DELETE') {
    // Validate and sanitize input
    $input = json_decode(file_get_contents('php://input'), true);
    if (!$input) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request body']);
        exit;
    }

    // Check if user is admin
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // SQL query to delete material
    $sql = 'DELETE FROM materials WHERE id = :id';
    $stmt = $pdo->prepare($sql);
    $stmt->bindParam(':id', $input['id'], PDO::PARAM_INT);
    if (!$stmt->execute()) {
        http_response_code(500);
        echo json_encode(['error' => 'Internal Server Error']);
        exit;
    }

    // Return success
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Material deleted successfully']);
}

// Return error for unknown method
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method Not Allowed']);
}