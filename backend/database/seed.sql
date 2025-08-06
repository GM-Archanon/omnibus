-- Seed data for Omnibus Real Estate Database

USE omnibus_real_estate;

-- Insert regions
INSERT INTO regions (name, description) VALUES
('Metro Manila', 'National Capital Region'),
('Central Luzon', 'Region III'),
('South Luzon', 'CALABARZON and MIMAROPA'),
('North Luzon', 'Ilocos, Cordillera, and Cagayan Valley'),
('Bicol', 'Bicol Region'),
('Visayas', 'Central and Eastern Visayas'),
('Mindanao', 'Northern and Southern Mindanao'),
('Special Projects', 'Special development projects');

-- Insert property types
INSERT INTO property_types (name, description, icon) VALUES
('House & Lot', 'Single-family homes with lot', 'home'),
('Condominium', 'High-rise residential units', 'building'),
('Townhouse', 'Multi-level attached homes', 'buildings'),
('Lot Only', 'Vacant lots for development', 'map');

-- Insert property status
INSERT INTO property_status (name, description, color_code) VALUES
('Pre-selling', 'Available for reservation', '#fbbf24'),
('Under Construction', 'Currently being built', '#3b82f6'),
('Ready for Occupancy', 'Move-in ready', '#10b981'),
('Sold Out', 'No longer available', '#ef4444');

-- Insert developers
INSERT INTO developers (name, description, website, established_year) VALUES
('Vista Land', 'Leading real estate developer in the Philippines', 'https://www.vistaland.com.ph', 1995),
('Camella', 'Affordable housing specialist', 'https://www.camella.com.ph', 1975),
('Crown Asia', 'Premium residential developments', 'https://www.crownasia.com.ph', 1995),
('Brittany Corporation', 'Luxury estate developer', 'https://www.brittany.com.ph', 2009),
('Lumina Homes', 'Quality affordable homes', 'https://www.lumina.com.ph', 2012);

-- Insert sample locations for each region
INSERT INTO locations (municipality, province, region_id) VALUES
-- Metro Manila
('Quezon City', 'Metro Manila', 1),
('Manila', 'Metro Manila', 1),
('Makati', 'Metro Manila', 1),
('Taguig', 'Metro Manila', 1),
('Las Piñas', 'Metro Manila', 1),
('Muntinlupa', 'Metro Manila', 1),
('Caloocan', 'Metro Manila', 1),
('Mandaluyong', 'Metro Manila', 1),

-- Central Luzon
('San Jose del Monte', 'Bulacan', 2),
('Malolos', 'Bulacan', 2),
('Angeles', 'Pampanga', 2),
('San Fernando', 'Pampanga', 2),
('Cabanatuan', 'Nueva Ecija', 2),

-- South Luzon
('Sta. Rosa', 'Laguna', 3),
('Calamba', 'Laguna', 3),
('Biñan', 'Laguna', 3),
('Bacoor', 'Cavite', 3),
('Dasmariñas', 'Cavite', 3),
('General Trias', 'Cavite', 3),
('Imus', 'Cavite', 3),
('Silang', 'Cavite', 3),
('Antipolo', 'Rizal', 3),
('Lipa', 'Batangas', 3),

-- North Luzon
('Laoag', 'Ilocos Norte', 4),
('Vigan', 'Ilocos Sur', 4),
('Alaminos', 'Pangasinan', 4),
('Tuguegarao', 'Cagayan', 4),
('Ilagan', 'Isabela', 4),

-- Bicol
('Legazpi', 'Albay', 5),
('Naga', 'Camarines Sur', 5),

-- Visayas
('Cebu City', 'Cebu', 6),
('Lapu-Lapu', 'Cebu', 6),
('Iloilo City', 'Iloilo', 6),
('Bacolod', 'Negros Occidental', 6),

-- Mindanao
('Davao City', 'Davao del Sur', 7),
('Cagayan de Oro', 'Misamis Oriental', 7),
('General Santos', 'South Cotabato', 7);

-- Insert amenities
INSERT INTO amenities (name, category, icon) VALUES
-- Recreation
('Swimming Pool', 'Recreation', 'waves'),
('Clubhouse', 'Recreation', 'home'),
('Playground', 'Recreation', 'gamepad-2'),
('Basketball Court', 'Recreation', 'circle'),
('Tennis Court', 'Recreation', 'circle'),
('Jogging Trail', 'Recreation', 'footprints'),
('Parks and Gardens', 'Recreation', 'trees'),
('Golf Course', 'Recreation', 'flag'),

-- Security & Safety
('24/7 Security', 'Security', 'shield'),
('CCTV Surveillance', 'Security', 'video'),
('Gated Community', 'Security', 'gate'),
('Fire Safety System', 'Security', 'flame'),

-- Convenience
('Parking', 'Convenience', 'car'),
('Elevator', 'Convenience', 'arrow-up'),
('Generator Backup', 'Convenience', 'zap'),
('Water System', 'Convenience', 'droplets'),
('Garbage Collection', 'Convenience', 'trash-2'),

-- Business & Lifestyle
('Business Center', 'Business', 'briefcase'),
('Function Room', 'Business', 'users'),
('Gym/Fitness Center', 'Lifestyle', 'dumbbell'),
('Spa/Wellness Center', 'Lifestyle', 'heart'),
('Shopping Center', 'Lifestyle', 'shopping-bag'),
('Restaurant/Dining', 'Lifestyle', 'utensils'),

-- Transportation
('Shuttle Service', 'Transportation', 'bus'),
('Near MRT/LRT', 'Transportation', 'train'),
('Near Airport', 'Transportation', 'plane'),

-- Education & Healthcare
('Near Schools', 'Education', 'graduation-cap'),
('Near Hospitals', 'Healthcare', 'cross'),
('Medical Clinic', 'Healthcare', 'stethoscope');

-- Insert default admin user (password: admin123)
INSERT INTO admin_users (username, email, password_hash, role, first_name, last_name) VALUES
('admin', 'admin@omnibus.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'super_admin', 'Admin', 'User');

-- Insert website settings
INSERT INTO settings (setting_key, setting_value, setting_type, description) VALUES
('site_name', 'Omnibus Real Estate', 'text', 'Website name'),
('site_description', 'Premium real estate properties across the Philippines', 'text', 'Website description'),
('contact_email', 'info@omnibus.com', 'text', 'Main contact email'),
('contact_phone', '+63 2 8123 4567', 'text', 'Main contact phone'),
('office_address', '123 Real Estate Ave, Makati City, Philippines', 'text', 'Main office address'),
('google_maps_api_key', '', 'text', 'Google Maps API key for location features'),
('google_drive_folder_id', '1la5yeXZvH7ibG3_s-uJgsLjDhTw_asB9', 'text', 'Google Drive folder ID for property sync'),
('properties_per_page', '12', 'number', 'Number of properties to show per page'),
('featured_properties_count', '6', 'number', 'Number of featured properties on homepage'),
('enable_inquiries', '1', 'boolean', 'Enable property inquiry forms'),
('maintenance_mode', '0', 'boolean', 'Enable maintenance mode');
