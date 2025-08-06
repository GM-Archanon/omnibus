<?php
header('Content-Type: application/json');
require_once '../admin/auth.php';
require_once '../config/db_connect.php';

$auth = new AdminAuth();
$method = $_SERVER['REQUEST_METHOD'];

try {
    switch ($method) {
        case 'GET':
            $user = $auth->requireAuth();
            
            global $pdo;
            $sql = "SELECT i.*, p.name as property_name 
                    FROM inquiries i
                    LEFT JOIN properties p ON i.property_id = p.id
                    ORDER BY i.created_at DESC";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute();
            $inquiries = $stmt->fetchAll();
            
            echo json_encode(['success' => true, 'data' => $inquiries]);
            break;
            
        case 'POST':
            // Public endpoint for website inquiries
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid JSON data']);
                break;
            }
            
            // Validate required fields
            if (empty($input['name']) || empty($input['email'])) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Name and email are required']);
                break;
            }
            
            global $pdo;
            $sql = "INSERT INTO inquiries (property_id, name, email, phone, message, inquiry_type, source)
                    VALUES (:property_id, :name, :email, :phone, :message, :inquiry_type, :source)";
            
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':property_id', $input['property_id'] ?? null, PDO::PARAM_INT);
            $stmt->bindValue(':name', $input['name']);
            $stmt->bindValue(':email', $input['email']);
            $stmt->bindValue(':phone', $input['phone'] ?? '');
            $stmt->bindValue(':message', $input['message'] ?? '');
            $stmt->bindValue(':inquiry_type', $input['inquiry_type'] ?? 'general');
            $stmt->bindValue(':source', $input['source'] ?? 'website');
            $stmt->execute();
            
            echo json_encode([
                'success' => true,
                'message' => 'Inquiry submitted successfully'
            ]);
            break;
            
        case 'PUT':
            $user = $auth->requireAuth();
            
            $path_parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
            $inquiry_id = end($path_parts);
            
            if (!is_numeric($inquiry_id)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid inquiry ID']);
                break;
            }
            
            $input = json_decode(file_get_contents('php://input'), true);
            
            if (!$input) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid JSON data']);
                break;
            }
            
            global $pdo;
            $sql = "UPDATE inquiries SET status = :status, updated_at = NOW() WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':status', $input['status']);
            $stmt->bindValue(':id', $inquiry_id, PDO::PARAM_INT);
            $stmt->execute();
            
            $auth->logActivity($user['id'], 'update_inquiry_status', 'inquiries', $inquiry_id, null, $input);
            
            echo json_encode([
                'success' => true,
                'message' => 'Inquiry updated successfully'
            ]);
            break;
            
        case 'DELETE':
            $user = $auth->requireAuth();
            
            $path_parts = explode('/', trim($_SERVER['REQUEST_URI'], '/'));
            $inquiry_id = end($path_parts);
            
            if (!is_numeric($inquiry_id)) {
                http_response_code(400);
                echo json_encode(['success' => false, 'error' => 'Invalid inquiry ID']);
                break;
            }
            
            global $pdo;
            $sql = "DELETE FROM inquiries WHERE id = :id";
            $stmt = $pdo->prepare($sql);
            $stmt->bindValue(':id', $inquiry_id, PDO::PARAM_INT);
            $stmt->execute();
            
            $auth->logActivity($user['id'], 'delete_inquiry', 'inquiries', $inquiry_id);
            
            echo json_encode([
                'success' => true,
                'message' => 'Inquiry deleted successfully'
            ]);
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
