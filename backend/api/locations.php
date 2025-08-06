<?php
header('Content-Type: application/json');
require_once '../config/db_connect.php';

try {
    global $pdo;
    
    $sql = "SELECT l.*, r.name as region_name 
            FROM locations l
            LEFT JOIN regions r ON l.region_id = r.id
            ORDER BY r.name, l.municipality";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $locations = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => $locations
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
