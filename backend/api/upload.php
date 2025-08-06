<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once '../classes/ImageManager.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'error' => 'Method not allowed']);
    exit;
}

try {
    $imageManager = new ImageManager();
    
    // Validate required parameters
    if (!isset($_POST['property_id']) || !isset($_POST['image_type'])) {
        throw new Exception('Missing required parameters: property_id and image_type');
    }
    
    $property_id = (int)$_POST['property_id'];
    $image_type = $_POST['image_type'];
    
    // Validate image type
    $allowed_types = ['main', 'gallery', 'floorplan', 'amenity', 'masterplan', 'house_model'];
    if (!in_array($image_type, $allowed_types)) {
        throw new Exception('Invalid image type');
    }
    
    $results = [];
    
    // Handle single file upload
    if (isset($_FILES['image']) && !is_array($_FILES['image']['name'])) {
        $alt_text = $_POST['alt_text'] ?? '';
        $title = $_POST['title'] ?? '';
        $sort_order = (int)($_POST['sort_order'] ?? 0);
        
        $result = $imageManager->uploadPropertyImage(
            $property_id,
            $_FILES['image'],
            $image_type,
            $alt_text,
            $title,
            $sort_order
        );
        
        $results[] = $result;
    }
    // Handle multiple file upload
    elseif (isset($_FILES['images']) && is_array($_FILES['images']['name'])) {
        $alt_texts = $_POST['alt_texts'] ?? [];
        $titles = $_POST['titles'] ?? [];
        
        $results = $imageManager->uploadMultipleImages(
            $property_id,
            $_FILES['images'],
            $image_type,
            $alt_texts,
            $titles
        );
    } else {
        throw new Exception('No files uploaded');
    }
    
    // Check if all uploads were successful
    $all_successful = true;
    $successful_count = 0;
    
    foreach ($results as $result) {
        if ($result['success']) {
            $successful_count++;
        } else {
            $all_successful = false;
        }
    }
    
    if ($all_successful) {
        echo json_encode([
            'success' => true,
            'message' => count($results) === 1 ? 'Image uploaded successfully' : "{$successful_count} images uploaded successfully",
            'data' => $results
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => "Some uploads failed. {$successful_count} of " . count($results) . " images uploaded successfully",
            'data' => $results
        ]);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'success' => false,
        'error' => $e->getMessage()
    ]);
}
?>
