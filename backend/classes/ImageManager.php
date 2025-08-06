<?php
require_once 'config/db_connect.php';

class ImageManager {
    private $pdo;
    private $uploadPath;
    private $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/webp'];
    private $maxFileSize = 5242880; // 5MB
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->uploadPath = UPLOAD_PATH;
    }
    
    /**
     * Upload property image
     */
    public function uploadPropertyImage($property_id, $file, $image_type, $alt_text = '', $title = '', $sort_order = 0) {
        try {
            // Validate file
            $validation = $this->validateImage($file);
            if (!$validation['valid']) {
                throw new Exception($validation['error']);
            }
            
            // Get property details for folder structure
            $property = $this->getPropertyDetails($property_id);
            if (!$property) {
                throw new Exception('Property not found');
            }
            
            // Create folder structure
            $folderPath = $this->createPropertyFolderStructure($property);
            
            // Generate filename
            $filename = $this->generateImageFilename($file, $image_type, $sort_order);
            $relativePath = $folderPath . '/' . $image_type . '/' . $filename;
            $fullPath = $this->uploadPath . $relativePath;
            
            // Create directory if it doesn't exist
            $directory = dirname($fullPath);
            if (!file_exists($directory)) {
                mkdir($directory, 0755, true);
            }
            
            // Process and save image
            $this->processAndSaveImage($file['tmp_name'], $fullPath, $image_type);
            
            // Get image dimensions
            $dimensions = $this->getImageDimensions($fullPath);
            
            // Save to database
            $image_id = $this->saveImageToDatabase($property_id, $relativePath, $image_type, $alt_text, $title, $sort_order, $file['size'], $dimensions);
            
            return [
                'success' => true,
                'image_id' => $image_id,
                'image_url' => $relativePath,
                'message' => 'Image uploaded successfully'
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    /**
     * Upload multiple images
     */
    public function uploadMultipleImages($property_id, $files, $image_type, $alt_texts = [], $titles = []) {
        $results = [];
        $sort_order = $this->getNextSortOrder($property_id, $image_type);
        
        foreach ($files['name'] as $key => $name) {
            if (empty($name)) continue;
            
            $file = [
                'name' => $files['name'][$key],
                'type' => $files['type'][$key],
                'tmp_name' => $files['tmp_name'][$key],
                'error' => $files['error'][$key],
                'size' => $files['size'][$key]
            ];
            
            $alt_text = $alt_texts[$key] ?? '';
            $title = $titles[$key] ?? '';
            
            $result = $this->uploadPropertyImage($property_id, $file, $image_type, $alt_text, $title, $sort_order);
            $results[] = $result;
            
            if ($result['success']) {
                $sort_order++;
            }
        }
        
        return $results;
    }
    
    /**
     * Delete property image
     */
    public function deletePropertyImage($image_id) {
        try {
            // Get image details
            $sql = "SELECT * FROM property_images WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $image_id, PDO::PARAM_INT);
            $stmt->execute();
            $image = $stmt->fetch();
            
            if (!$image) {
                throw new Exception('Image not found');
            }
            
            // Delete file from filesystem
            $fullPath = $this->uploadPath . $image['image_url'];
            if (file_exists($fullPath)) {
                unlink($fullPath);
            }
            
            // Delete from database
            $sql = "DELETE FROM property_images WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $image_id, PDO::PARAM_INT);
            $stmt->execute();
            
            return ['success' => true, 'message' => 'Image deleted successfully'];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Update image details
     */
    public function updateImageDetails($image_id, $alt_text, $title, $sort_order) {
        try {
            $sql = "UPDATE property_images SET 
                        alt_text = :alt_text, 
                        title = :title, 
                        sort_order = :sort_order,
                        updated_at = NOW()
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $image_id, PDO::PARAM_INT);
            $stmt->bindValue(':alt_text', $alt_text);
            $stmt->bindValue(':title', $title);
            $stmt->bindValue(':sort_order', $sort_order, PDO::PARAM_INT);
            $stmt->execute();
            
            return ['success' => true, 'message' => 'Image updated successfully'];
            
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
    
    /**
     * Validate uploaded image
     */
    private function validateImage($file) {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return ['valid' => false, 'error' => 'File upload error'];
        }
        
        if ($file['size'] > $this->maxFileSize) {
            return ['valid' => false, 'error' => 'File size too large (max 5MB)'];
        }
        
        if (!in_array($file['type'], $this->allowedTypes)) {
            return ['valid' => false, 'error' => 'Invalid file type. Only JPG, PNG, and WebP allowed'];
        }
        
        // Verify it's actually an image
        $imageInfo = getimagesize($file['tmp_name']);
        if (!$imageInfo) {
            return ['valid' => false, 'error' => 'Invalid image file'];
        }
        
        return ['valid' => true];
    }
    
    /**
     * Get property details for folder structure
     */
    private function getPropertyDetails($property_id) {
        $sql = "SELECT p.project_code, l.municipality, l.province, r.name as region_name
                FROM properties p
                LEFT JOIN locations l ON p.location_id = l.id
                LEFT JOIN regions r ON l.region_id = r.id
                WHERE p.id = :id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':id', $property_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    /**
     * Create property folder structure
     */
    private function createPropertyFolderStructure($property) {
        $region = strtolower(str_replace(' ', '-', $property['region_name']));
        $municipality = strtolower(str_replace(' ', '-', $property['municipality']));
        $project = strtolower(str_replace(' ', '-', $property['project_code']));
        
        return $region . '/' . $municipality . '/' . $project;
    }
    
    /**
     * Generate image filename
     */
    private function generateImageFilename($file, $image_type, $sort_order) {
        $extension = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
        
        if ($image_type === 'main') {
            return 'main.' . $extension;
        }
        
        $prefix = str_pad($sort_order + 1, 2, '0', STR_PAD_LEFT);
        $timestamp = time();
        
        return $prefix . '-' . $image_type . '-' . $timestamp . '.' . $extension;
    }
    
    /**
     * Process and save image
     */
    private function processAndSaveImage($sourcePath, $destinationPath, $image_type) {
        $imageInfo = getimagesize($sourcePath);
        $mime = $imageInfo['mime'];
        
        // Create image resource
        switch ($mime) {
            case 'image/jpeg':
                $source = imagecreatefromjpeg($sourcePath);
                break;
            case 'image/png':
                $source = imagecreatefrompng($sourcePath);
                break;
            case 'image/webp':
                $source = imagecreatefromwebp($sourcePath);
                break;
            default:
                throw new Exception('Unsupported image type');
        }
        
        // Resize if needed based on image type
        $resized = $this->resizeImage($source, $image_type);
        
        // Save image
        switch ($image_type) {
            case 'main':
            case 'gallery':
                imagejpeg($resized, $destinationPath, IMAGE_QUALITY);
                break;
            default:
                imagejpeg($resized, $destinationPath, IMAGE_QUALITY);
        }
        
        // Clean up
        imagedestroy($source);
        if ($resized !== $source) {
            imagedestroy($resized);
        }
    }
    
    /**
     * Resize image based on type
     */
    private function resizeImage($source, $image_type) {
        $originalWidth = imagesx($source);
        $originalHeight = imagesy($source);
        
        // Define target dimensions based on image type
        $dimensions = [
            'main' => ['width' => 1200, 'height' => 800],
            'gallery' => ['width' => 1200, 'height' => 800],
            'floorplan' => ['width' => 1200, 'height' => 900],
            'amenity' => ['width' => 800, 'height' => 600],
            'masterplan' => ['width' => 1600, 'height' => 1200],
            'house_model' => ['width' => 1000, 'height' => 750]
        ];
        
        $targetDimensions = $dimensions[$image_type] ?? $dimensions['gallery'];
        
        // Calculate new dimensions maintaining aspect ratio
        $ratio = min(
            $targetDimensions['width'] / $originalWidth,
            $targetDimensions['height'] / $originalHeight
        );
        
        $newWidth = round($originalWidth * $ratio);
        $newHeight = round($originalHeight * $ratio);
        
        // Create new image
        $resized = imagecreatetruecolor($newWidth, $newHeight);
        
        // Preserve transparency for PNG
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        
        // Resize
        imagecopyresampled(
            $resized, $source,
            0, 0, 0, 0,
            $newWidth, $newHeight,
            $originalWidth, $originalHeight
        );
        
        return $resized;
    }
    
    /**
     * Get image dimensions
     */
    private function getImageDimensions($imagePath) {
        $imageInfo = getimagesize($imagePath);
        return $imageInfo[0] . 'x' . $imageInfo[1];
    }
    
    /**
     * Save image to database
     */
    private function saveImageToDatabase($property_id, $image_url, $image_type, $alt_text, $title, $sort_order, $file_size, $dimensions) {
        $sql = "INSERT INTO property_images (
                    property_id, image_url, image_type, alt_text, title, 
                    sort_order, file_size, dimensions
                ) VALUES (
                    :property_id, :image_url, :image_type, :alt_text, :title,
                    :sort_order, :file_size, :dimensions
                )";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':property_id', $property_id, PDO::PARAM_INT);
        $stmt->bindValue(':image_url', $image_url);
        $stmt->bindValue(':image_type', $image_type);
        $stmt->bindValue(':alt_text', $alt_text);
        $stmt->bindValue(':title', $title);
        $stmt->bindValue(':sort_order', $sort_order, PDO::PARAM_INT);
        $stmt->bindValue(':file_size', $file_size, PDO::PARAM_INT);
        $stmt->bindValue(':dimensions', $dimensions);
        $stmt->execute();
        
        return $this->pdo->lastInsertId();
    }
    
    /**
     * Get next sort order for image type
     */
    private function getNextSortOrder($property_id, $image_type) {
        $sql = "SELECT COALESCE(MAX(sort_order), 0) + 1 as next_order 
                FROM property_images 
                WHERE property_id = :property_id AND image_type = :image_type";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':property_id', $property_id, PDO::PARAM_INT);
        $stmt->bindValue(':image_type', $image_type);
        $stmt->execute();
        
        $result = $stmt->fetch();
        return $result['next_order'];
    }
}
?>
