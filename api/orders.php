<?php
// api/orders.php
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    if ($action === 'today') {
        if ($_SESSION['user']['role'] === 'customer') {
            $stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_id = ? AND DATE(created_at) = CURDATE() ORDER BY id DESC");
            $stmt->execute([$_SESSION['user']['id']]);
        } else {
            $stmt = $pdo->query("SELECT * FROM orders WHERE DATE(created_at) = CURDATE() ORDER BY id DESC");
        }
    } else {
        $status = $_GET['status'] ?? 'all';
        if ($_SESSION['user']['role'] === 'customer') {
            $custId = $_SESSION['user']['id'];
            if ($status === 'all') {
                $stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_id = ? ORDER BY id DESC");
                $stmt->execute([$custId]);
            } else {
                $stmt = $pdo->prepare("SELECT * FROM orders WHERE customer_id = ? AND status = ? ORDER BY id DESC");
                $stmt->execute([$custId, $status]);
            }
        } else {
            if ($status === 'all') {
                $stmt = $pdo->query("SELECT * FROM orders ORDER BY id DESC");
            } else {
                $stmt = $pdo->prepare("SELECT * FROM orders WHERE status = ? ORDER BY id DESC");
                $stmt->execute([$status]);
            }
        }
    }
    
    $orders = isset($stmt) ? $stmt->fetchAll() : [];
    
    // Fetch items for each order
    $orderIds = array_column($orders, 'id');
    if (!empty($orderIds)) {
        $placeholders = str_repeat('?,', count($orderIds) - 1) . '?';
        $itemStmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id IN ($placeholders)");
        $itemStmt->execute($orderIds);
        $allItems = $itemStmt->fetchAll();
        
        // Group items by order_id
        $itemsByOrder = [];
        foreach ($allItems as $item) {
            $item['menuId'] = $item['menu_id']; // mapping for JS
            $itemsByOrder[$item['order_id']][] = $item;
        }
        
        foreach ($orders as &$order) {
            $order['items'] = $itemsByOrder[$order['id']] ?? [];
            $order['orderNumber'] = $order['order_number'];
            $order['customerId'] = $order['customer_id'];
            $order['customerName'] = $order['customer_name'];
            $order['createdAt'] = $order['created_at'];
        }
    }
    
    echo json_encode($orders);
    
} elseif ($method === 'POST') {
    $data = json_decode(file_get_contents("php://input"), true);
    
    try {
        $pdo->beginTransaction();
        
        // Generate Order Number
        $stmt = $pdo->query("SELECT COUNT(*) FROM orders");
        $count = $stmt->fetchColumn() + 1;
        $orderNumber = 'ORD-' . str_pad($count, 4, '0', STR_PAD_LEFT);
        
        // Force customerId and name if logged in as customer
        $requestCustomerId = $data['customerId'] ?? null;
        $requestCustomerName = $data['customerName'] ?? 'Walk-in';
        if ($_SESSION['user']['role'] === 'customer') {
            $requestCustomerId = $_SESSION['user']['id'];
            $requestCustomerName = $_SESSION['user']['name'];
        }

        $stmt = $pdo->prepare("INSERT INTO orders (order_number, customer_id, customer_name, subtotal, tax, total, status, type, payment, notes) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            $orderNumber,
            $requestCustomerId,
            $requestCustomerName,
            $data['subtotal'] ?? 0,
            $data['tax'] ?? 0,
            $data['total'] ?? 0,
            $data['status'] ?? 'pending',
            $data['type'] ?? 'takeaway', // Default to takeaway for customers
            $data['payment'] ?? 'cash',
            $data['notes'] ?? ''
        ]);
        
        $orderId = $pdo->lastInsertId();
        
        if (!empty($data['items'])) {
            $itemStmt = $pdo->prepare("INSERT INTO order_items (order_id, menu_id, name, price, qty, subtotal) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($data['items'] as $item) {
                $itemStmt->execute([
                    $orderId,
                    $item['menuId'] ?? null,
                    $item['name'] ?? '',
                    $item['price'] ?? 0,
                    $item['qty'] ?? 1,
                    $item['subtotal'] ?? 0
                ]);
            }
        }
        
        // Update customer stats
        if (!empty($data['customerId'])) {
            $custStmt = $pdo->prepare("UPDATE customers SET total_orders = total_orders + 1, total_spent = total_spent + ? WHERE id = ?");
            $custStmt->execute([$data['total'], $data['customerId']]);
        }
        
        $pdo->commit();
        
        $data['id'] = $orderId;
        $data['orderNumber'] = $orderNumber;
        $data['createdAt'] = date('Y-m-d H:i:s');
        echo json_encode($data);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        http_response_code(400);
        echo json_encode(['error' => $e->getMessage()]);
    }
} elseif ($method === 'PUT') {
    $id = $_GET['id'] ?? null;
    if (!$id) { http_response_code(400); exit; }
    
    $data = json_decode(file_get_contents("php://input"), true);
    if (isset($data['status'])) {
        $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $stmt->execute([$data['status'], $id]);
    }
    echo json_encode(['success' => true]);
} elseif ($method === 'DELETE') {
    $id = $_GET['id'] ?? null;
    if ($id) {
        $stmt = $pdo->prepare("DELETE FROM orders WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(['success' => true]);
    }
}
?>
