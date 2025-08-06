<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../classes/ImageManager.php';
require_once '../admin/auth.php';

$auth = new AdminAuth();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            if (isset($_GET['property_id'])) {
                // Get images for specific property
                $property_id = (int)$_GET['property_id'];
                $image_type = $_GET['type'] ?? null;
                
                global $pdo;
                $sql = "SELECT * FROM property_images WHERE property_id = :property_id";
                
                if ($image_type) {
                    $sql .= " AND image_type = :image_type";
                }
                
                $sql .= " ORDER BY image_type, sort_order, id";
                
                $stmt = $pdo->prepare($sql);
                $stmt->bindValue(':property_id', $property_id, PDO::PARAM_INT);
                
                if ($image_type) {
                    $stmt->bindValue(':image_type', $image_type);
                }
                
                $stmt->execute();
                $images = $stmt->fetchAll();
                
                echo json_encode(['success' => true, 'data' => $images]);
            } else {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Property ID required']);
            }
            break;
            
        case 'DELETE':
            $user = $auth->requireAuth();
            
            $path_parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
            $image_id = end($path_parts);
            
            if (!is_numeric($image_id)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid image ID']);
                break;
            }
            
            $imageManager = new ImageManager();
            $result = $imageManager->deletePropertyImage($image_id);
            
            if ($result['success']) {
                $auth->logActivity($user['id'], 'delete_image', 'property_images', $image_id);
            }
            
            echo json_encode($result);
            break;
            
        case 'PUT':
            $user = $auth->requireAuth();
            
            $path_parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
            $image_id = end($path_parts);
            
            if (!is_numeric($image_id)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid image ID']);
                break;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid JSON data']);
                break;
            }
            
            $imageManager = new ImageManager();
            $result = $imageManager->updateImageDetails(
                $image_id,
                $input['alt_text'] ?? '',
                $input['title'] ?? '',
                $input['sort_order'] ?? 0
            );
            
            if ($result['success']) {
                $auth->logActivity($user['id'], 'update_image', 'property_images', $image_id, null, $input);
            }
            
            echo json_encode($result);
            break;
            
        default:
            http_response_code(405);
            echo json_encode(['success' => false, 'error' => 'Method not allowed']);
            break;
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
