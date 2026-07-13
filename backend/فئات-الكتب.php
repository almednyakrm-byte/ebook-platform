<?php
require_once 'db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Check if input data is valid
if (empty($inputData)) {
    http_response_code(400);
    echo json_encode(array('error' => 'Invalid request'));
    exit;
}

// Define allowed fields
$allowedFields = array('id', 'name', 'description');

// Validate and sanitize input data
foreach ($allowedFields as $field) {
    if (!isset($inputData[$field])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Missing field: ' . $field));
        exit;
    }
    $inputData[$field] = trim($inputData[$field]);
}

// Connect to database
$db = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all categories
    $query = $db->prepare('SELECT * FROM categories');
    $query->execute();
    $categories = $query->fetchAll(PDO::FETCH_ASSOC);
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($categories);
    exit;
}

// Handle POST request
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Insert new category
    $query = $db->prepare('INSERT INTO categories (name, description) VALUES (:name, :description)');
    $query->bindParam(':name', $inputData['name']);
    $query->bindParam(':description', $inputData['description']);
    $query->execute();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Category created successfully'));
    exit;
}

// Handle PUT request
if ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Update category
    $query = $db->prepare('UPDATE categories SET name = :name, description = :description WHERE id = :id');
    $query->bindParam(':id', $inputData['id']);
    $query->bindParam(':name', $inputData['name']);
    $query->bindParam(':description', $inputData['description']);
    $query->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Category updated successfully'));
    exit;
}

// Handle DELETE request
if ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is admin
    if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete category
    $query = $db->prepare('DELETE FROM categories WHERE id = :id');
    $query->bindParam(':id', $inputData['id']);
    $query->execute();
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Category deleted successfully'));
    exit;
}

http_response_code(405);
echo json_encode(array('error' => 'Method not allowed'));
exit;