<?php
// api/users.php
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    echo json_encode(['success' => false, 'error' => 'Unauthorized']);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare("SELECT id, name, username, password, role, phone, image, created_at FROM users WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
    } else {
        $stmt = $pdo->query("SELECT id, name, username, password, role, phone, image, created_at FROM users");
        echo json_encode($stmt->fetchAll());
    }
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    $name = $data['name'] ?? '';
    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';
    $role = $data['role'] ?? 'cashier';
    $phone = $data['phone'] ?? null;
    $image = $data['image'] ?? null;
    
    try {
        $stmt = $pdo->prepare("INSERT INTO users (name, username, password, role, phone, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$name, $username, $password, $role, $phone, $image]);
        $data['id'] = $pdo->lastInsertId();
        unset($data['password']); // Safety
        echo json_encode($data);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(['error' => 'Failed to create user: ' . $e->getMessage()]);
    }
} elseif ($method === 'PUT') {
    $id = $_GET['id'] ?? null;
    if (!$id) {
        http_response_code(400);
        echo json_encode(['error' => 'Missing ID']);
        exit;
    }
    
    $data = json_decode(file_get_contents("php://input"), true);
    $fields = [];
    $values = [];
    
    $allowed = ['name', 'username', 'password', 'role', 'phone', 'image'];
    foreach ($allowed as $field) {
        if (isset($data[$field])) {
            $fields[] = "$field = ?";
            $values[] = $data[$field];
        }
    }
    
    if (empty($fields)) {
        echo json_encode(['success' => true]); // Nothing to update
        exit;
    }
    
    $values[] = $id;
    $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($values);
    echo json_encode(['success' => true]);
} elseif ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
    } else {
        http_response_code(400);
        echo json_encode(['error' => 'Missing ID']);
    }
}
?>
