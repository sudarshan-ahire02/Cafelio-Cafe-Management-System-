<?php
// api/menu.php
require_once 'db.php';
header('Content-Type: application/json');

$method = $_SERVER['REQUEST_METHOD'];
if ($method === 'POST' && isset($_POST['_method']) && $_POST['_method'] === 'PUT') {
    $method = 'PUT';
}

if ($method === 'GET') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare("SELECT * FROM menu WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode($stmt->fetch());
    } else {
        $stmt = $pdo->query("SELECT * FROM menu");
        echo json_encode($stmt->fetchAll());
    }
} elseif ($method === 'POST') {
    if (!isset($_SESSION['user'])) { http_response_code(401); exit; }
    
    if (!empty($_POST)) {
        $data = $_POST;
    } else {
        $data = json_decode(file_get_contents("php://input"), true) ?: [];
    }
    
    $imageFilename = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageFilename = uniqid('menu_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $imageFilename);
    }
    
    try {
        $stmt = $pdo->prepare("INSERT INTO menu (name, category, price, description, available, prep_time, tags, emoji, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $data['name'] ?? '',
            $data['category'] ?? 'Other',
            $data['price'] ?? 0,
            $data['description'] ?? '',
            isset($data['available']) ? $data['available'] : 1,
            $data['prepTime'] ?? 5,
            $data['tags'] ?? '',
            $data['emoji'] ?? '☕',
            $imageFilename
        ]);
        
        $data['id'] = $pdo->lastInsertId();
        $data['image'] = $imageFilename;
        echo json_encode($data);
    } catch (PDOException $e) {
        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
    }
} elseif ($method === 'PUT') {
    if (!isset($_SESSION['user'])) { http_response_code(401); exit; }
    
    $id = $_GET['id'] ?? null;
    if (!$id) { http_response_code(400); exit; }
    
    if (!empty($_POST['_method'])) {
        $data = $_POST;
    } else {
        $data = json_decode(file_get_contents("php://input"), true) ?: [];
    }
    $fields = [];
    $values = [];
    
    $allowedMap = [
        'name' => 'name', 'category' => 'category', 'price' => 'price', 
        'description' => 'description', 'available' => 'available', 
        'prepTime' => 'prep_time', 'tags' => 'tags', 'emoji' => 'emoji'
    ];
    
    foreach ($allowedMap as $jsonKey => $dbCol) {
        if (isset($data[$jsonKey])) {
            $fields[] = "$dbCol = ?";
            // JS sends booleans for available, DB wants 1/0
            if ($jsonKey === 'available') {
                $values[] = $data[$jsonKey] ? 1 : 0;
            } else {
                $values[] = $data[$jsonKey];
            }
        }
    }
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $imageFilename = uniqid('menu_') . '.' . $ext;
        move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $imageFilename);
        $fields[] = "image = ?";
        $values[] = $imageFilename;
    }
    
    if (empty($fields)) {
        echo json_encode(['success' => true]);
        exit;
    }
    
    $values[] = $id;
    $sql = "UPDATE menu SET " . implode(', ', $fields) . " WHERE id = ?";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute($values);
    echo json_encode(['success' => true]);
} elseif ($method === 'DELETE') {
    if (!isset($_SESSION['user'])) { http_response_code(401); exit; }
    
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM menu WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
    }
}
?>
