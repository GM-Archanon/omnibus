<?php
require_once '../config/db_connect.php';
require_once '../classes/Property.php';
require_once '../classes/ImageManager.php';

/**
 * Manual Data Import Script
 * For importing property data from local files or manual input
 */

class ManualDataImport {
    private $pdo;
    private $property;
    private $imageManager;
    
    // Property data based on your Google Drive structure
    private $propertyData = [
        'Asterra Manors' => [
            'region' => 'Special Projects',
            'municipality' => 'Various',
            'province' => 'Various',
            'developer' => 'Vista Land',
            'type' => 'House & Lot',
            'description' => 'Premium residential development with modern amenities'
        ],
        'Mega Manila_Azalea' => [
            'region' => 'Metro Manila',
            'municipality' => 'Various',
            'province' => 'Metro Manila',
            'developer' => 'Vista Land',
            'type' => 'Condominium',
            'description' => 'Urban living solutions in Metro Manila'
        ],
        'Central Luzon_Claude' => [
            'region' => 'Central Luzon',
            'municipality' => 'Various',
            'province' => 'Various',
            'developer' => 'Vista Land',
            'type' => 'House & Lot',
            'description' => 'Affordable housing in Central Luzon region'
        ],
        'South Luzon_Rosie' => [
            'region' => 'South Luzon',
            'municipality' => 'Various',
            'province' => 'Various',
            'developer' => 'Vista Land',
            'type' => 'House & Lot',
            'description' => 'Quality homes in South Luzon provinces'
        ],
        'North Luzon_Allan' => [
            'region' => 'North Luzon',
            'municipality' => 'Various',
            'province' => 'Various',
            'developer' => 'Vista Land',
            'type' => 'House & Lot',
            'description' => 'Northern Luzon residential developments'
        ],
        'Bicol_Phevi' => [
            'region' => 'Bicol',
            'municipality' => 'Various',
            'province' => 'Various',
            'developer' => 'Vista Land',
            'type' => 'House & Lot',
            'description' => 'Bicol region housing projects'
        ],
        'Visayas_Glenn' => [
            'region' => 'Visayas',
            'municipality' => 'Various',
            'province' => 'Various',
            'developer' => 'Vista Land',
            'type' => 'House & Lot',
            'description' => 'Visayas island developments'
        ],
        'Mindanao_Kaye' => [
            'region' => 'Mindanao',
            'municipality' => 'Various',
            'province' => 'Various',
            'developer' => 'Vista Land',
            'type' => 'House & Lot',
            'description' => 'Mindanao residential projects'
        ],
        'Bulacan_Precious' => [
            'region' => 'Central Luzon',
            'municipality' => 'Various',
            'province' => 'Bulacan',
            'developer' => 'Vista Land',
            'type' => 'House & Lot',
            'description' => 'Bulacan province developments'
        ],
        'Cagayan | Isabela_Lorie' => [
            'region' => 'Cagayan Valley',
            'municipality' => 'Various',
            'province' => 'Cagayan/Isabela',
            'developer' => 'Vista Land',
            'type' => 'House & Lot',
            'description' => 'Cagayan Valley region projects'
        ]
    ];
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
        $this->property = new Property();
        $this->imageManager = new ImageManager();
    }
    
    /**
     * Import all property data
     */
    public function importAllProperties() {
        echo "Starting manual property import...\n";
        
        foreach ($this->propertyData as $projectName => $data) {
            $this->importProperty($projectName, $data);
        }
        
        echo "Import completed!\n";
    }
    
    /**
     * Import single property
     */
    private function importProperty($projectName, $data) {
        echo "Importing: {$projectName}\n";
        
        // Get or create location
        $locationId = $this->getOrCreateLocation($data);
        
        // Get or create developer
        $developerId = $this->getOrCreateDeveloper($data['developer']);
        
        // Get property type ID
        $propertyTypeId = $this->getPropertyTypeId($data['type']);
        
        // Create property data
        $propertyData = [
            'name' => $projectName,
            'slug' => $this->generateSlug($projectName),
            'developer_id' => $developerId,
            'location_id' => $locationId,
            'property_type_id' => $propertyTypeId,
            'property_status_id' => 1, // Default to first status
            'project_code' => $this->generateProjectCode($projectName),
            'price' => '₱' . number_format(rand(2000000, 25000000)),
            'price_numeric' => rand(2000000, 25000000),
            'monthly_payment' => '₱' . number_format(rand(15000, 125000)),
            'monthly_payment_numeric' => rand(15000, 125000),
            'beds' => rand(2, 5),
            'baths' => rand(1, 4),
            'area' => rand(50, 300) . ' sqm',
            'area_numeric' => rand(50, 300),
            'lot_area' => rand(40, 250) . ' sqm',
            'lot_area_numeric' => rand(40, 250),
            'parking' => rand(1, 3),
            'description' => $data['description'],
            'featured' => rand(0, 1),
            'rating' => rand(40, 50) / 10,
            'turnover' => $this->getRandomTurnover(),
            'latitude' => $this->getRandomLatitude($data['region']),
            'longitude' => $this->getRandomLongitude($data['region']),
            'meta_title' => $projectName . ' - Omnibus Real Estate',
            'meta_description' => $data['description']
        ];
        
        try {
            $propertyId = $this->property->createProperty($propertyData);
            echo "  Created property with ID: {$propertyId}\n";
            
            // Add sample amenities
            $this->addSampleAmenities($propertyId);
            
        } catch (Exception $e) {
            echo "  Error creating property: " . $e->getMessage() . "\n";
        }
    }
    
    /**
     * Helper methods
     */
    private function getOrCreateLocation($data) {
        // First get or create region
        $regionId = $this->getOrCreateRegion($data['region']);
        
        // Then get or create location
        $sql = "SELECT id FROM locations WHERE municipality = :municipality AND province = :province AND region_id = :region_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':municipality', $data['municipality']);
        $stmt->bindValue(':province', $data['province']);
        $stmt->bindValue(':region_id', $regionId);
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result) {
            return $result['id'];
        }
        
        // Create new location
        $sql = "INSERT INTO locations (municipality, province, region_id, created_at) VALUES (:municipality, :province, :region_id, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':municipality', $data['municipality']);
        $stmt->bindValue(':province', $data['province']);
        $stmt->bindValue(':region_id', $regionId);
        $stmt->execute();
        
        return $this->pdo->lastInsertId();
    }
    
    private function getOrCreateRegion($regionName) {
        $sql = "SELECT id FROM regions WHERE name = :name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $regionName);
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result) {
            return $result['id'];
        }
        
        $sql = "INSERT INTO regions (name, created_at) VALUES (:name, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $regionName);
        $stmt->execute();
        
        return $this->pdo->lastInsertId();
    }
    
    private function getOrCreateDeveloper($developerName) {
        $sql = "SELECT id FROM developers WHERE name = :name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $developerName);
        $stmt->execute();
        $result = $stmt->fetch();
        
        if ($result) {
            return $result['id'];
        }
        
        $sql = "INSERT INTO developers (name, description, created_at) VALUES (:name, :description, NOW())";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $developerName);
        $stmt->bindValue(':description', 'Leading real estate developer in the Philippines');
        $stmt->execute();
        
        return $this->pdo->lastInsertId();
    }
    
    private function getPropertyTypeId($typeName) {
        $sql = "SELECT id FROM property_types WHERE name = :name";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':name', $typeName);
        $stmt->execute();
        $result = $stmt->fetch();
        
        return $result ? $result['id'] : 1; // Default to first type
    }
    
    private function generateSlug($name) {
        return strtolower(str_replace([' ', '_', '|'], '-', $name));
    }
    
    private function generateProjectCode($name) {
        return strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $name), 0, 10));
    }
    
    private function getRandomTurnover() {
        $options = ['Ready for Occupancy', 'Under Construction', 'Pre-selling'];
        return $options[array_rand($options)];
    }
    
    private function getRandomLatitude($region) {
        $ranges = [
            'Metro Manila' => [14.4, 14.8],
            'Central Luzon' => [14.8, 16.0],
            'South Luzon' => [13.0, 14.4],
            'North Luzon' => [16.0, 18.5],
            'Bicol' => [12.5, 14.0],
            'Visayas' => [9.0, 12.0],
            'Mindanao' => [5.0, 9.5],
            'Cagayan Valley' => [16.5, 18.0]
        ];
        
        $range = $ranges[$region] ?? [14.0, 15.0];
        return $range[0] + (($range[1] - $range[0]) * (mt_rand() / mt_getrandmax()));
    }
    
    private function getRandomLongitude($region) {
        $ranges = [
            'Metro Manila' => [120.8, 121.2],
            'Central Luzon' => [120.0, 121.5],
            'South Luzon' => [120.5, 122.0],
            'North Luzon' => [120.0, 122.0],
            'Bicol' => [122.5, 124.5],
            'Visayas' => [122.0, 126.0],
            'Mindanao' => [124.0, 127.0],
            'Cagayan Valley' => [121.0, 122.5]
        ];
        
        $range = $ranges[$region] ?? [120.0, 121.0];
        return $range[0] + (($range[1] - $range[0]) * (mt_rand() / mt_getrandmax()));
    }
    
    private function addSampleAmenities($propertyId) {
        // Get random amenities
        $sql = "SELECT id FROM amenities ORDER BY RAND() LIMIT " . rand(3, 8);
        $stmt = $this->pdo->prepare($sql);
        $stmt->execute();
        $amenities = $stmt->fetchAll();
        
        foreach ($amenities as $amenity) {
            $sql = "INSERT IGNORE INTO property_amenities (property_id, amenity_id) VALUES (:property_id, :amenity_id)";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':property_id', $propertyId);
            $stmt->bindValue(':amenity_id', $amenity['id']);
            $stmt->execute();
        }
    }
}

// Usage
if (php_sapi_name() === 'cli') {
    $import = new ManualDataImport();
    $import->importAllProperties();
}
?>
