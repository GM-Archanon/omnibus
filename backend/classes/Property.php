<?php
require_once 'config/db_connect.php';

class Property {
    private $pdo;
    
    public function __construct() {
        global $pdo;
        $this->pdo = $pdo;
    }
    
    /**
     * Get all properties with filters
     */
    public function getAllProperties($filters = [], $limit = null, $offset = 0) {
        $sql = "SELECT p.*, 
                       d.name as developer_name,
                       l.municipality, l.province, r.name as region_name,
                       pt.name as property_type_name,
                       ps.name as property_status_name, ps.color_code as status_color,
                       GROUP_CONCAT(DISTINCT a.name) as amenities,
                       pi_main.image_url as main_image
                FROM properties p
                LEFT JOIN developers d ON p.developer_id = d.id
                LEFT JOIN locations l ON p.location_id = l.id
                LEFT JOIN regions r ON l.region_id = r.id
                LEFT JOIN property_types pt ON p.property_type_id = pt.id
                LEFT JOIN property_status ps ON p.property_status_id = ps.id
                LEFT JOIN property_amenities pa ON p.id = pa.property_id
                LEFT JOIN amenities a ON pa.amenity_id = a.id
                LEFT JOIN property_images pi_main ON p.id = pi_main.property_id AND pi_main.image_type = 'main'
                WHERE 1=1";
        
        $params = [];
        
        // Apply filters
        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.description LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }
        
        if (!empty($filters['location'])) {
            $sql .= " AND (l.municipality LIKE :location OR l.province LIKE :location OR r.name LIKE :location)";
            $params['location'] = '%' . $filters['location'] . '%';
        }
        
        if (!empty($filters['property_type'])) {
            $sql .= " AND pt.name = :property_type";
            $params['property_type'] = $filters['property_type'];
        }
        
        if (!empty($filters['developer'])) {
            $sql .= " AND d.name LIKE :developer";
            $params['developer'] = '%' . $filters['developer'] . '%';
        }
        
        if (!empty($filters['status'])) {
            $sql .= " AND ps.name = :status";
            $params['status'] = $filters['status'];
        }
        
        if (!empty($filters['price_min'])) {
            $sql .= " AND p.price_numeric >= :price_min";
            $params['price_min'] = $filters['price_min'];
        }
        
        if (!empty($filters['price_max'])) {
            $sql .= " AND p.price_numeric <= :price_max";
            $params['price_max'] = $filters['price_max'];
        }
        
        if (!empty($filters['beds'])) {
            $sql .= " AND p.beds = :beds";
            $params['beds'] = $filters['beds'];
        }
        
        if (isset($filters['featured']) && $filters['featured'] !== '') {
            $sql .= " AND p.featured = :featured";
            $params['featured'] = $filters['featured'] ? 1 : 0;
        }
        
        $sql .= " GROUP BY p.id ORDER BY p.featured DESC, p.created_at DESC";
        
        if ($limit) {
            $sql .= " LIMIT :limit OFFSET :offset";
        }
        
        $stmt = $this->pdo->prepare($sql);
        
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        
        if ($limit) {
            $stmt->bindValue(':limit', (int)$limit, PDO::PARAM_INT);
            $stmt->bindValue(':offset', (int)$offset, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        $properties = $stmt->fetchAll();
        
        // Process amenities and images for each property
        foreach ($properties as &$property) {
            $property['amenities'] = $property['amenities'] ? explode(',', $property['amenities']) : [];
            $property['images'] = $this->getPropertyImages($property['id']);
            $property['location_full'] = $property['municipality'] . ', ' . $property['province'];
        }
        
        return $properties;
    }
    
    /**
     * Get property by ID or slug
     */
    public function getProperty($identifier, $by_slug = false) {
        $field = $by_slug ? 'slug' : 'id';
        
        $sql = "SELECT p.*, 
                       d.name as developer_name, d.description as developer_description,
                       l.municipality, l.province, r.name as region_name,
                       pt.name as property_type_name,
                       ps.name as property_status_name, ps.color_code as status_color
                FROM properties p
                LEFT JOIN developers d ON p.developer_id = d.id
                LEFT JOIN locations l ON p.location_id = l.id
                LEFT JOIN regions r ON l.region_id = r.id
                LEFT JOIN property_types pt ON p.property_type_id = pt.id
                LEFT JOIN property_status ps ON p.property_status_id = ps.id
                WHERE p.{$field} = :identifier";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':identifier', $identifier);
        $stmt->execute();
        
        $property = $stmt->fetch();
        
        if ($property) {
            $property['amenities'] = $this->getPropertyAmenities($property['id']);
            $property['images'] = $this->getPropertyImages($property['id']);
            $property['location_full'] = $property['municipality'] . ', ' . $property['province'];
        }
        
        return $property;
    }
    
    /**
     * Get property amenities
     */
    public function getPropertyAmenities($property_id) {
        $sql = "SELECT a.* FROM amenities a
                JOIN property_amenities pa ON a.id = pa.amenity_id
                WHERE pa.property_id = :property_id
                ORDER BY a.category, a.name";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':property_id', $property_id, PDO::PARAM_INT);
        $stmt->execute();
        
        return $stmt->fetchAll();
    }
    
    /**
     * Get property images
     */
    public function getPropertyImages($property_id, $type = null) {
        $sql = "SELECT * FROM property_images 
                WHERE property_id = :property_id";
        
        if ($type) {
            $sql .= " AND image_type = :type";
        }
        
        $sql .= " ORDER BY image_type, sort_order, id";
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':property_id', $property_id, PDO::PARAM_INT);
        
        if ($type) {
            $stmt->bindValue(':type', $type);
        }
        
        $stmt->execute();
        $images = $stmt->fetchAll();
        
        // Group images by type
        $grouped = [];
        foreach ($images as $image) {
            $grouped[$image['image_type']][] = $image;
        }
        
        return $type ? ($grouped[$type] ?? []) : $grouped;
    }
    
    /**
     * Create new property
     */
    public function createProperty($data) {
        try {
            $this->pdo->beginTransaction();
            
            $sql = "INSERT INTO properties (
                        name, slug, developer_id, location_id, property_type_id, 
                        property_status_id, project_code, price, price_numeric,
                        monthly_payment, monthly_payment_numeric, beds, baths,
                        area, area_numeric, lot_area, lot_area_numeric, parking,
                        description, featured, rating, turnover, latitude, longitude,
                        meta_title, meta_description
                    ) VALUES (
                        :name, :slug, :developer_id, :location_id, :property_type_id,
                        :property_status_id, :project_code, :price, :price_numeric,
                        :monthly_payment, :monthly_payment_numeric, :beds, :baths,
                        :area, :area_numeric, :lot_area, :lot_area_numeric, :parking,
                        :description, :featured, :rating, :turnover, :latitude, :longitude,
                        :meta_title, :meta_description
                    )";
            
            $stmt = $this->pdo->prepare($sql);
            
            // Generate slug if not provided
            if (empty($data['slug'])) {
                $data['slug'] = $this->generateSlug($data['name']);
            }
            
            foreach ($data as $key => $value) {
                if ($key === 'featured') {
                    $stmt->bindValue(':' . $key, $value ? 1 : 0, PDO::PARAM_INT);
                } else {
                    $stmt->bindValue(':' . $key, $value);
                }
            }
            
            $stmt->execute();
            $property_id = $this->pdo->lastInsertId();
            
            // Add amenities if provided
            if (!empty($data['amenities'])) {
                $this->updatePropertyAmenities($property_id, $data['amenities']);
            }
            
            $this->pdo->commit();
            return $property_id;
            
        } catch (Exception $e) {
            $this->pdo->rollback();
            throw $e;
        }
    }
    
    /**
     * Update property
     */
    public function updateProperty($id, $data) {
        try {
            $this->pdo->beginTransaction();
            
            $sql = "UPDATE properties SET
                        name = :name, slug = :slug, developer_id = :developer_id,
                        location_id = :location_id, property_type_id = :property_type_id,
                        property_status_id = :property_status_id, project_code = :project_code,
                        price = :price, price_numeric = :price_numeric,
                        monthly_payment = :monthly_payment, monthly_payment_numeric = :monthly_payment_numeric,
                        beds = :beds, baths = :baths, area = :area, area_numeric = :area_numeric,
                        lot_area = :lot_area, lot_area_numeric = :lot_area_numeric,
                        parking = :parking, description = :description, featured = :featured,
                        rating = :rating, turnover = :turnover, latitude = :latitude,
                        longitude = :longitude, meta_title = :meta_title,
                        meta_description = :meta_description, updated_at = NOW()
                    WHERE id = :id";
            
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            
            foreach ($data as $key => $value) {
                if ($key === 'featured') {
                    $stmt->bindValue(':' . $key, $value ? 1 : 0, PDO::PARAM_INT);
                } else {
                    $stmt->bindValue(':' . $key, $value);
                }
            }
            
            $stmt->execute();
            
            // Update amenities if provided
            if (isset($data['amenities'])) {
                $this->updatePropertyAmenities($id, $data['amenities']);
            }
            
            $this->pdo->commit();
            return true;
            
        } catch (Exception $e) {
            $this->pdo->rollback();
            throw $e;
        }
    }
    
    /**
     * Delete property
     */
    public function deleteProperty($id) {
        try {
            $this->pdo->beginTransaction();
            
            // Delete property images from filesystem
            $images = $this->getPropertyImages($id);
            foreach ($images as $type => $typeImages) {
                foreach ($typeImages as $image) {
                    $imagePath = UPLOAD_PATH . $image['image_url'];
                    if (file_exists($imagePath)) {
                        unlink($imagePath);
                    }
                }
            }
            
            // Delete property (cascading will handle related records)
            $sql = "DELETE FROM properties WHERE id = :id";
            $stmt = $this->pdo->prepare($sql);
            $stmt->bindValue(':id', $id, PDO::PARAM_INT);
            $stmt->execute();
            
            $this->pdo->commit();
            return true;
            
        } catch (Exception $e) {
            $this->pdo->rollback();
            throw $e;
        }
    }
    
    /**
     * Update property amenities
     */
    private function updatePropertyAmenities($property_id, $amenity_ids) {
        // Delete existing amenities
        $sql = "DELETE FROM property_amenities WHERE property_id = :property_id";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':property_id', $property_id, PDO::PARAM_INT);
        $stmt->execute();
        
        // Insert new amenities
        if (!empty($amenity_ids)) {
            $sql = "INSERT INTO property_amenities (property_id, amenity_id) VALUES (:property_id, :amenity_id)";
            $stmt = $this->pdo->prepare($sql);
            
            foreach ($amenity_ids as $amenity_id) {
                $stmt->bindValue(':property_id', $property_id, PDO::PARAM_INT);
                $stmt->bindValue(':amenity_id', $amenity_id, PDO::PARAM_INT);
                $stmt->execute();
            }
        }
    }
    
    /**
     * Generate unique slug
     */
    private function generateSlug($name, $id = null) {
        $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $name)));
        $original_slug = $slug;
        $counter = 1;
        
        while ($this->slugExists($slug, $id)) {
            $slug = $original_slug . '-' . $counter;
            $counter++;
        }
        
        return $slug;
    }
    
    /**
     * Check if slug exists
     */
    private function slugExists($slug, $exclude_id = null) {
        $sql = "SELECT id FROM properties WHERE slug = :slug";
        if ($exclude_id) {
            $sql .= " AND id != :exclude_id";
        }
        
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':slug', $slug);
        if ($exclude_id) {
            $stmt->bindValue(':exclude_id', $exclude_id, PDO::PARAM_INT);
        }
        
        $stmt->execute();
        return $stmt->fetch() !== false;
    }
    
    /**
     * Get property count with filters
     */
    public function getPropertyCount($filters = []) {
        $sql = "SELECT COUNT(DISTINCT p.id) as total
                FROM properties p
                LEFT JOIN developers d ON p.developer_id = d.id
                LEFT JOIN locations l ON p.location_id = l.id
                LEFT JOIN regions r ON l.region_id = r.id
                LEFT JOIN property_types pt ON p.property_type_id = pt.id
                LEFT JOIN property_status ps ON p.property_status_id = ps.id
                WHERE 1=1";
        
        $params = [];
        
        // Apply same filters as getAllProperties
        if (!empty($filters['search'])) {
            $sql .= " AND (p.name LIKE :search OR p.description LIKE :search)";
            $params['search'] = '%' . $filters['search'] . '%';
        }
        
        // ... (repeat filter logic from getAllProperties)
        
        $stmt = $this->pdo->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue(':' . $key, $value);
        }
        
        $stmt->execute();
        $result = $stmt->fetch();
        
        return $result['total'];
    }
}
?>
