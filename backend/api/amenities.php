<?php
header('Content-Type: application/json');
require_once '../config/db_connect.php';

try {
    global $pdo;
    
    $sql = "SELECT * FROM amenities ORDER BY category, name";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
    $amenities = $stmt->fetchAll();
    
    echo json_encode([
        'success' => true,
        'data' => $amenities
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
