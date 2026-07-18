<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id']) || !isset($_SESSION['role'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $id = (int) $input['id'];

    // Prepare SQL query
    $stmt = $pdo->prepare('SELECT * FROM مشاريع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Fetch result
    $result = $stmt->fetch();

    // Check if result exists
    if ($result) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($result);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
} elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Validate input
    if (!isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $name = trim($input['name']);
    $description = trim($input['description']);

    // Prepare SQL query
    $stmt = $pdo->prepare('INSERT INTO مشاريع (name, description) VALUES (:name, :description)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Get inserted ID
    $id = $pdo->lastInsertId();

    // Check if user is admin
    if ($_SESSION['role'] === 'admin') {
        // Prepare SQL query
        $stmt = $pdo->prepare('UPDATE مشاريع SET created_by = :created_by WHERE id = :id');
        $stmt->bindParam(':created_by', $_SESSION['user_id']);
        $stmt->bindParam(':id', $id);
        $stmt->execute();
    }

    // Return inserted ID
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $id));
} elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input
    if (!isset($input['id']) || !isset($input['name']) || !isset($input['description'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $id = (int) $input['id'];
    $name = trim($input['name']);
    $description = trim($input['description']);

    // Prepare SQL query
    $stmt = $pdo->prepare('UPDATE مشاريع SET name = :name, description = :description WHERE id = :id');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Check if result exists
    $stmt = $pdo->prepare('SELECT * FROM مشاريع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $result = $stmt->fetch();

    // Return updated result
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($result);
} elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if ($_SESSION['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Validate input
    if (!isset($input['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize input
    $id = (int) $input['id'];

    // Prepare SQL query
    $stmt = $pdo->prepare('DELETE FROM مشاريع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Check if result exists
    $stmt = $pdo->prepare('SELECT * FROM مشاريع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();
    $result = $stmt->fetch();

    // Return deleted result
    if (!$result) {
        http_response_code(204);
    } else {
        http_response_code(404);
        echo json_encode(array('error' => 'Not found'));
    }
}