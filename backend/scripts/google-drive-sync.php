<?php
require_once '../config/db_connect.php';
require_once '../classes/Property.php';
require_once '../classes/ImageManager.php';

/**
 * Google Drive Integration Script
 * This script syncs property data from Google Drive to the database
 */

class GoogleDriveSync {
    private $pdo;
    private $property;
    private $imageManager;
    private $driveService;
    
    // Google Drive folder structure mapping
    private $regionMapping = [
        'Mega Manila_Azalea' => 'Metro Manila',
        'Central Luzon_Claude' => 'Central Luzon', 
        'South Luzon_Rosie' => 'South Luzon',
        'North Luzon_Allan' => 'North Luzon',
        'Bicol_Phevi' => 'Bicol',
        'Visayas_Glenn' => 'Visayas',
        'Mindanao_Kaye' => 'Mindanao',
        'Bulacan_Precious' => 'Bulacan',
        'Cagayan | Isabela_Lorie' => 'Cagayan Valley',
        'Asterra Manors' => 'Special Projects'
    ];
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->property = new Property();
        $this->imageManager = new ImageManager();
        $this->initializeGoogleDriveService();
    }
    
    /**
     * Initialize Google Drive API service
     */
    private function initializeGoogleDriveService() {
        // Initialize Google Drive API client
        // You'll need to set up Google Drive API credentials
        $client = new Google_Client();
        $client->setApplicationName('Omnibus Real Estate');
        $client->setScopes(Google_Service_Drive::DRIVE_READONLY);
        $client->setAuthConfig('path/to/credentials.json');
        $client->setAccessType('offline');
        
        $this->driveService = new Google_Service_Drive($client);
    }
    
    /**
     * Sync all properties from Google Drive
     */
    public function syncAllProperties($folderId = '1la5yeXZvH7ibG3_s-uJgsLjDhTw_asB9') {
        try {
            echo "Starting Google Drive sync...\n";
            
            // Get all folders in the main directory
            $folders = $this->getFolderContents($folderId);
            
            foreach ($folders as $folder) {
                if ($folder->getMimeType() === 'application/vnd.google-apps.folder') {
                    $this->processRegionFolder($folder);
                }
            }
            
            echo "Sync completed successfully!\n";
            
        } catch (Exception $e) {
            echo "Error during sync: " . $e->getMessage() . "\n";
        }
    }
    
    /**
     * Process each region folder
     */
    private function processRegionFolder($folder) {
        $folderName = $folder->getName();
        $regionName = $this->regionMapping[$folderName] ?? $folderName;
        
        echo "Processing region: {$regionName}\n";
        
        // Get region ID or create if doesn't exist
        $regionId = $this->getOrCreateRegion($regionName);
        
        // Get all property folders within this region
        $propertyFolders = $this->getFolderContents($folder->getId());
        
        foreach ($propertyFolders as $propertyFolder) {
            if ($propertyFolder->getMimeType() === 'application/vnd.google-apps.folder') {
                $this->processPropertyFolder($propertyFolder, $regionId);
            }
        }
    }
    
    /**
     * Process individual property folder
     */
    private function processPropertyFolder($folder, $regionId) {
        $propertyName = $folder->getName();
        echo "  Processing property: {$propertyName}\n";
        
        // Parse property information from folder structure and files
        $propertyData = $this->extractPropertyData($folder, $regionId);
        
        if ($propertyData) {
            // Check if property already exists
            $existingProperty = $this->findExistingProperty($propertyData['name'], $regionId);
            
            if ($existingProperty) {
                // Update existing property
                $this->property->updateProperty($existingProperty['id'], $propertyData);
                $propertyId = $existingProperty['id'];
                echo "    Updated existing property\n";
            } else {
                // Create new property
                $propertyId = $this->property->createProperty($propertyData);
                echo "    Created new property\n";
            }
            
            // Process images
            $this->processPropertyImages($folder, $propertyId);
        }
    }
    
    /**
     * Extract property data from folder contents
     */
    private function extractPropertyData($folder, $regionId) {
        $folderContents = $this->getFolderContents($folder->getId());
        $propertyData = [
            'name' => $folder->getName(),
            'region_id' => $regionId,
            'project_code' => $this->generateProjectCode($folder->getName()),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        // Look for property info files (Excel, CSV, JSON, etc.)
        foreach ($folderContents as $file) {
            $fileName = strtolower($file->getName());
            
            if (strpos($fileName, 'property_info') !== false || 
                strpos($fileName, 'details') !== false ||
                strpos($fileName, 'info') !== false) {
                
                $fileData = $this->parsePropertyInfoFile($file);
                if ($fileData) {
                    $propertyData = array_merge($propertyData, $fileData);
                }
            }
        }
        
        return $propertyData;
    }
    
    /**
     * Parse property information from files
     */
    private function parsePropertyInfoFile($file) {
        $fileName = $file->getName();
        $fileExtension = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
        
        try {
            // Download file content
            $content = $this->driveService->files->get($file->getId(), ['alt' => 'media']);
            
            switch ($fileExtension) {
                case 'json':
                    return json_decode($content->getBody(), true);
                    
                case 'csv':
                    return $this->parseCSVPropertyData($content->getBody());
                    
                case 'xlsx':
                case 'xls':
                    return $this->parseExcelPropertyData($content->getBody());
                    
                case 'txt':
                    return $this->parseTextPropertyData($content->getBody());
                    
                default:
                    return null;
            }
        } catch (Exception $e) {
            echo "    Error parsing file {$fileName}: " . $e->getMessage() . "\n";
            return null;
        }
    }
    
    /**
     * Process property images from Google Drive
     */
    private function processPropertyImages($folder, $propertyId) {
        $folderContents = $this->getFolderContents($folder->getId());
        
        foreach ($folderContents as $item) {
            if ($item->getMimeType() === 'application/vnd.google-apps.folder') {
                // Check if it's an image folder
                $folderName = strtolower($item->getName());
                $imageType = $this->getImageTypeFromFolderName($folderName);
                
                if ($imageType) {
                    $this->processImageFolder($item, $propertyId, $imageType);
                }
            } elseif ($this->isImageFile($item)) {
                // Direct image file in property folder
                $this->downloadAndSaveImage($item, $propertyId, 'gallery');
            }
        }
    }
    
    /**
     * Process images in specific image type folders
     */
    private function processImageFolder($folder, $propertyId, $imageType) {
        $images = $this->getFolderContents($folder->getId());
        $sortOrder = 0;
        
        foreach ($images as $image) {
            if ($this->isImageFile($image)) {
                $this->downloadAndSaveImage($image, $propertyId, $imageType, $sortOrder);
                $sortOrder++;
            }
        }
    }
    
    /**
     * Download and save image from Google Drive
     */
    private function downloadAndSaveImage($file, $propertyId, $imageType, $sortOrder = 0) {
        try {
            // Download image content
            $content = $this->driveService->files->get($file->getId(), ['alt' => 'media']);
            $imageData = $content->getBody();
            
            // Create temporary file
            $tempFile = tempnam(sys_get_temp_dir(), 'gdrive_image_');
            file_put_contents($tempFile, $imageData);
            
            // Prepare file array for ImageManager
            $fileArray = [
                'name' => $file->getName(),
                'type' => $file->getMimeType(),
                'tmp_name' => $tempFile,
                'error' => UPLOAD_ERR_OK,
                'size' => $file->getSize()
            ];
            
            // Upload using ImageManager
            $result = $this->imageManager->uploadPropertyImage(
                $propertyId, 
                $fileArray, 
                $imageType, 
                $file->getName(), 
                '', 
                $sortOrder
            );
            
            // Clean up temp file
            unlink($tempFile);
            
            if ($result['success']) {
                echo "      Uploaded image: {$file->getName()}\n";
            } else {
                echo "      Failed to upload image: {$file->getName()} - {$result['error']}\n";
            }
            
        } catch (Exception $e) {
            echo "      Error downloading image {$file->getName()}: " . $e->getMessage() . "\n";
        }
    }
    
    /**
     * Helper methods
     */
    private function getFolderContents($folderId) {
        $query = "'{$folderId}' in parents and trashed=false";
        $response = $this->driveService->files->listFiles([
            'q' => $query,
            'fields' => 'files(id,name,mimeType,size)'
        ]);
        
        return $response->getFiles();
    }
    
    private function getImageTypeFromFolderName($folderName) {
        $typeMapping = [
            'main' => 'main',
            'gallery' => 'gallery',
            'images' => 'gallery',
            'photos' => 'gallery',
            'floorplan' => 'floorplan',
            'floorplans' => 'floorplan',
            'floor_plans' => 'floorplan',
            'amenities' => 'amenity',
            'amenity' => 'amenity',
            'facilities' => 'amenity',
            'masterplan' => 'masterplan',
            'master_plan' => 'masterplan',
            'site_plan' => 'masterplan',
            'house_models' => 'house_model',
            'models' => 'house_model',
            'units' => 'house_model'
        ];
        
        return $typeMapping[$folderName] ?? null;
    }
    
    private function isImageFile($file) {
        $imageTypes = [
            'image/jpeg',
            'image/jpg', 
            'image/png',
            'image/webp',
            'image/gif'
        ];
        
        return in_array($file->getMimeType(), $imageTypes);
    }
    
    private function getOrCreateRegion($regionName) {
        // Check if region exists
        $sql = "SELECT id FROM regions WHERE name = :name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $regionName);
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result) {
            return $result['id'];
        }
        
        // Create new region
        $sql = "INSERT INTO regions (name, created_at) VALUES (:name, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $regionName);
        $stmt->execute();
        
        return $this->pdo->lastInsertId();
    }
    
    private function generateProjectCode($propertyName) {
        return strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $propertyName), 0, 10));
    }
    
    private function findExistingProperty($name, $regionId) {
        $sql = "SELECT p.* FROM properties p 
                LEFT JOIN locations l ON p.location_id = l.id 
                WHERE p.name = :name AND l.region_id = :region_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $name);
        $stmt->bindValue(':region_id', $regionId);
        $stmt->execute();
        
        return $stmt->fetch();
    }
    
    private function parseCSVPropertyData($csvContent) {
        // Parse CSV content and return property data array
        $lines = explode("\n", $csvContent);
        $headers = str_getcsv($lines[0]);
        $data = str_getcsv($lines[1]);
        
        return array_combine($headers, $data);
    }
    
    private function parseExcelPropertyData($excelContent) {
        // Use PhpSpreadsheet to parse Excel files
        // This would require installing PhpSpreadsheet via Composer
        return [];
    }
    
    private function parseTextPropertyData($textContent) {
        // Parse text file with key-value pairs
        $data = [];
        $lines = explode("\n", $textContent);
        
        foreach ($lines as $line) {
            if (strpos($line, ':') !== false) {
                list($key, $value) = explode(':', $line, 2);
                $data[trim($key)] = trim($value);
            }
        }
        
        return $data;
    }
}

// Usage
if (php_sapi_name() === 'cli') {
    $sync = new GoogleDriveSync();
    $sync->syncAllProperties();
}
?>
