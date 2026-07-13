<?php

require_once 'db.php';

// Get user data from session
$user = $_SESSION['user'];

// Check if user is logged in
if (!$user) {
    http_response_code(401);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get input data
$input = json_decode(file_get_contents('php://input'), true);

// Check if input is valid
if (!$input) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit;
}

// Validate input data
$requiredFields = ['id', 'title', 'author'];
foreach ($requiredFields as $field) {
    if (!isset($input[$field])) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing required field: ' . $field]);
        exit;
    }
}

// Sanitize input data
$input['title'] = htmlspecialchars($input['title']);
$input['author'] = htmlspecialchars($input['author']);

// Handle CRUD operations
switch ($_SERVER['REQUEST_METHOD']) {
    case 'GET':
        // Get all books
        $stmt = $pdo->prepare('SELECT * FROM كتب');
        $stmt->execute();
        $books = $stmt->fetchAll(PDO::FETCH_ASSOC);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($books);
        break;
    case 'POST':
        // Create new book
        $stmt = $pdo->prepare('INSERT INTO كتب (title, author) VALUES (:title, :author)');
        $stmt->execute($input);
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Book created successfully']);
        break;
    case 'PUT':
        // Update existing book
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }
        $stmt = $pdo->prepare('UPDATE كتب SET title = :title, author = :author WHERE id = :id');
        $stmt->execute($input);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Book updated successfully']);
        break;
    case 'DELETE':
        // Delete existing book
        if ($user['role'] !== 'admin') {
            http_response_code(403);
            echo json_encode(['error' => 'Forbidden']);
            exit;
        }
        $stmt = $pdo->prepare('DELETE FROM كتب WHERE id = :id');
        $stmt->execute(['id' => $input['id']]);
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(['message' => 'Book deleted successfully']);
        break;
    default:
        http_response_code(405);
        echo json_encode(['error' => 'Method not allowed']);
        break;
}

?>