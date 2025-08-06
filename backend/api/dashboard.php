<?php
header('Content-Type: application/json');
require_once '../admin/auth.php';
require_once '../config/db_connect.php';

$auth = new AdminAuth();
$user = $auth->requireAuth();

try {
    global $pdo;
    
    // Get statistics
    $stats = [];
    
    // Total properties
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM properties");
    $stats['totalProperties'] = $stmt->fetch()['total'];
    
    // Featured properties
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM properties WHERE featured = 1");
    $stats['featuredProperties'] = $stmt->fetch()['total'];
    
    // New inquiries (last 7 days)
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM inquiries WHERE status = 'new' AND created_at >= DATE_SUB(NOW(), INTERVAL 7 DAY)");
    $stats['newInquiries'] = $stmt->fetch()['total'];
    
    // Total images
    $stmt = $pdo->query("SELECT COUNT(*) as total FROM property_images");
    $stats['totalImages'] = $stmt->fetch()['total'];
    
    // Recent activity
    $stmt = $pdo->prepare("
        SELECT al.*, au.full_name 
        FROM activity_logs al
        LEFT JOIN admin_users au ON al.user_id = au.id
        ORDER BY al.created_at DESC 
        LIMIT 10
    ");
    $stmt->execute();
    $recentActivity = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => [
            'stats' => $stats,
            'recent_activity' => $recentActivity
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
