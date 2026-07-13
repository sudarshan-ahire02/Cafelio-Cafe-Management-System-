<?php
// api/analytics.php
require_once 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    exit;
}

$action = $_GET['action'] ?? '';

if ($action === 'dashboardStats') {
    // Orders today
    $stmt = $pdo->query("SELECT COUNT(*) as cnt, IFNULL(SUM(total), 0) as rev FROM orders WHERE DATE(created_at) = CURDATE() AND status != 'cancelled'");
    $today = $stmt->fetch();
    
    // Pending today
    $stmt = $pdo->query("SELECT COUNT(*) FROM orders WHERE DATE(created_at) = CURDATE() AND status IN ('pending', 'preparing', 'ready')");
    $pending = $stmt->fetchColumn();
    
    // Total customers
    $stmt = $pdo->query("SELECT COUNT(*) FROM customers");
    $totalCustomers = $stmt->fetchColumn();
    
    // Yesterday
    $stmt = $pdo->query("SELECT COUNT(*) as cnt, IFNULL(SUM(total), 0) as rev FROM orders WHERE DATE(created_at) = DATE_SUB(CURDATE(), INTERVAL 1 DAY) AND status != 'cancelled'");
    $yesterday = $stmt->fetch();
    
    echo json_encode([
        'ordersToday' => (int)$today['cnt'],
        'revenueToday' => (float)$today['rev'],
        'pendingOrders' => (int)$pending,
        'totalCustomers' => (int)$totalCustomers,
        'ordersYesterday' => (int)$yesterday['cnt'],
        'revenueYesterday' => (float)$yesterday['rev']
    ]);

} elseif ($action === 'topItems') {
    $limit = (int)($_GET['limit'] ?? 5);
    $sql = "
        SELECT i.name, SUM(i.qty) as count 
        FROM order_items i
        JOIN orders o ON i.order_id = o.id
        WHERE DATE(o.created_at) = CURDATE() AND o.status != 'cancelled'
        GROUP BY i.name
        ORDER BY count DESC
        LIMIT $limit
    ";
    $stmt = $pdo->query($sql);
    echo json_encode($stmt->fetchAll());

} elseif ($action === 'weeklyRevenue') {
    $data = [];
    // Last 7 days including today
    for ($i = 6; $i >= 0; $i--) {
        $dateStr = date('Y-m-d', strtotime("-$i days"));
        $dayName = date('D', strtotime("-$i days"));
        
        $stmt = $pdo->prepare("SELECT COUNT(*) as cnt, IFNULL(SUM(total), 0) as rev FROM orders WHERE DATE(created_at) = ? AND status = 'completed'");
        $stmt->execute([$dateStr]);
        $row = $stmt->fetch();
        
        $data[] = [
            'day' => $dayName,
            'revenue' => (float)$row['rev'],
            'orders' => (int)$row['cnt']
        ];
    }
    echo json_encode($data);

} elseif ($action === 'categoryBreakdown') {
    $sql = "
        SELECT m.category, SUM(i.subtotal) as subtotal
        FROM order_items i
        JOIN orders o ON i.order_id = o.id
        LEFT JOIN menu m ON i.menu_id = m.id
        WHERE DATE(o.created_at) = CURDATE() AND o.status != 'cancelled'
        GROUP BY m.category
        ORDER BY subtotal DESC
    ";
    $stmt = $pdo->query($sql);
    $results = $stmt->fetchAll();
    
    // Format for JS: Array of [category, subtotal] pairs
    $formatted = [];
    foreach ($results as $r) {
        $cat = $r['category'] ?: 'Other';
        $formatted[] = [$cat, (float)$r['subtotal']];
    }
    echo json_encode($formatted);
}
?>
