<?php

require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Read inputs from JSON body
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate and sanitize input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required parameter: id']);
        return;
    }

    // Prepare SELECT statement
    $stmt = $pdo->prepare('SELECT * FROM مواقع_بناء WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();

    // Fetch and return result
    $result = $stmt->fetch();
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Resource not found']);
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate and sanitize input
    if (!isset($input['name']) || !isset($input['address'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required parameters: name, address']);
        return;
    }

    // Prepare INSERT statement
    $stmt = $pdo->prepare('INSERT INTO مواقع_بناء (name, address) VALUES (:name, :address)');
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':address', $input['address']);
    $stmt->execute();

    // Return created resource
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $pdo->lastInsertId()]);
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Validate and sanitize input
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['address'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required parameters: id, name, address']);
        return;
    }

    // Check user role for edit permission
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        return;
    }

    // Prepare UPDATE statement
    $stmt = $pdo->prepare('UPDATE مواقع_بناء SET name = :name, address = :address WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->bindParam(':name', $input['name']);
    $stmt->bindParam(':address', $input['address']);
    $stmt->execute();

    // Return updated resource
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Resource updated successfully']);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Validate and sanitize input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required parameter: id']);
        return;
    }

    // Check user role for delete permission
    if ($userRole !== 'admin') {
        http_response_code(403);
        echo json_encode(['error' => 'Forbidden']);
        return;
    }

    // Prepare DELETE statement
    $stmt = $pdo->prepare('DELETE FROM مواقع_بناء WHERE id = :id');
    $stmt->bindParam(':id', $input['id']);
    $stmt->execute();

    // Return deleted resource
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Resource deleted successfully']);
} else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}