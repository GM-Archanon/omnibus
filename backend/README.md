# Omnibus Real Estate Backend System

## Overview
Complete PHP backend system with MariaDB integration, image management, and admin panel for the Omnibus Real Estate website.

## 🗂️ Backend Structure

\`\`\`
backend/
├── config/
│   └── db_connect.php          # Database connection & configuration
├── classes/
│   ├── Property.php            # Property management class
│   └── ImageManager.php        # Image upload & management class
├── admin/
│   ├── index.php              # Admin dashboard
│   ├── login.php              # Admin login page
│   ├── logout.php             # Logout handler
│   └── auth.php               # Authentication class
├── api/
│   ├── properties.php         # Properties CRUD API
│   ├── upload.php             # Image upload API
│   ├── images.php             # Image management API
│   ├── inquiries.php          # Inquiries API
│   ├── dashboard.php          # Dashboard statistics
│   ├── developers.php         # Developers API
│   ├── locations.php          # Locations API
│   ├── property-types.php     # Property types API
│   ├── property-statuses.php  # Property statuses API
│   └── amenities.php          # Amenities API
└── database/
    ├── schema.sql             # Database schema
    └── seed.sql               # Initial data
\`\`\`

## 🚀 Installation & Setup

### 1. Database Setup
\`\`\`bash
# Create database
mysql -u root -p
CREATE DATABASE omnibus_real_estate;

# Import schema and seed data
mysql -u root -p omnibus_real_estate < backend/database/schema.sql
mysql -u root -p omnibus_real_estate < backend/database/seed.sql
\`\`\`

### 2. Configuration
Update \`backend/config/db_connect.php\`:
\`\`\`php
private $host = 'localhost';
private $db_name = 'omnibus_real_estate';
private $username = 'your_username';
private $password = 'your_password';
\`\`\`

### 3. Directory Permissions
\`\`\`bash
# Create upload directory
mkdir -p public/images/properties
chmod 755 public/images/properties

# Set proper permissions
chown -R www-data:www-data public/images/
\`\`\`

### 4. Admin Access
- **URL**: \`/backend/admin/\`
- **Default Login**: \`admin\` / \`admin123\`

## 📁 Image Management System

### Folder Structure Convention
\`\`\`
public/images/properties/
├── {region}/
│   ├── {municipality}/
│   │   └── {project-code}/
│   │       ├── main/
│   │       │   └── main.jpg
│   │       ├── gallery/
│   │       │   ├── 01-exterior.jpg
│   │       │   ├── 02-interior.jpg
│   │       │   └── ...
│   │       ├── floorplan/
│   │       │   ├── 1br.jpg
│   │       │   ├── 2br.jpg
│   │       │   └── ...
│   │       ├── amenity/
│   │       │   ├── pool.jpg
│   │       │   ├── gym.jpg
│   │       │   └── ...
│   │       ├── masterplan/
│   │       │   └── development-plan.jpg
│   │       └── house_model/
│   │           ├── model-a.jpg
│   │           └── model-b.jpg
\`\`\`

### Image Types
- **main**: Primary property image (1 per property)
- **gallery**: Property showcase images (multiple)
- **floorplan**: Unit floor plans (multiple)
- **amenity**: Amenity and facility images (multiple)
- **masterplan**: Development master plans (1-3)
- **house_model**: House model variations (multiple)

### Image Specifications
- **Formats**: JPG, PNG, WebP
- **Max Size**: 5MB per image
- **Auto Resize**: Yes, based on image type
- **Quality**: 85% compression
- **Naming**: Auto-generated with sequence numbers

## 🔧 API Endpoints

### Properties API
\`\`\`
GET    /api/properties.php              # Get all properties
GET    /api/properties.php?slug={slug}  # Get property by slug
GET    /api/properties.php/{id}         # Get property by ID
POST   /api/properties.php              # Create property
PUT    /api/properties.php/{id}         # Update property
DELETE /api/properties.php/{id}         # Delete property
\`\`\`

### Images API
\`\`\`
GET    /api/images.php?property_id={id} # Get property images
POST   /api/upload.php                  # Upload images
PUT    /api/images.php/{id}             # Update image details
DELETE /api/images.php/{id}             # Delete image
\`\`\`

### Inquiries API
\`\`\`
GET    /api/inquiries.php               # Get all inquiries (admin)
POST   /api/inquiries.php               # Submit inquiry (public)
PUT    /api/inquiries.php/{id}          # Update inquiry status
DELETE /api/inquiries.php/{id}          # Delete inquiry
\`\`\`

## 🛡️ Security Features

### Authentication
- Session-based admin authentication
- Password hashing with PHP \`password_hash()\`
- Session timeout (1 hour default)
- CSRF protection ready

### Authorization
- Role-based access control (super_admin, admin, editor)
- Activity logging for all admin actions
- IP address and user agent tracking

### File Upload Security
- File type validation
- File size limits
- Image verification with \`getimagesize()\`
- Secure file naming
- Directory traversal protection

## 📊 Admin Panel Features

### Dashboard
- Property statistics
- Recent activity logs
- Quick access to key functions
- System overview

### Property Management
- Full CRUD operations
- Advanced filtering and search
- Bulk operations
- SEO metadata management
- Amenity assignment

### Image Management
- Drag & drop upload
- Multiple file upload
- Image categorization
- Alt text and titles
- Automatic resizing
- Preview and management

### Inquiry Management
- Lead tracking
- Status updates
- Contact information
- Response management

## 🔄 Database Schema

### Key Tables
- **properties**: Main property data
- **property_images**: Image metadata and paths
- **property_amenities**: Property-amenity relationships
- **inquiries**: Customer inquiries
- **admin_users**: Admin user accounts
- **activity_logs**: System activity tracking

### Relationships
- Properties → Developers (Many-to-One)
- Properties → Locations (Many-to-One)
- Properties → Amenities (Many-to-Many)
- Properties → Images (One-to-Many)

## 🚀 Frontend Integration

### JavaScript API Calls
\`\`\`javascript
// Get properties
const response = await fetch('/backend/api/properties.php');
const data = await response.json();

// Submit inquiry
const inquiry = {
    name: 'John Doe',
    email: 'john@example.com',
    property_id: 123,
    message: 'Interested in this property'
};

const response = await fetch('/backend/api/inquiries.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify(inquiry)
});
\`\`\`

### Image Display
\`\`\`javascript
// Display property images
const imageUrl = \`/public/images/properties/\${property.main_image}\`;
\`\`\`

## 🔧 Maintenance

### Regular Tasks
- Database backups
- Image optimization
- Log file rotation
- Security updates
- Performance monitoring

### Monitoring
- Error logs in PHP error log
- Activity logs in database
- File upload monitoring
- Database performance

## 📝 Development Notes

### Adding New Features
1. Create API endpoint in \`/api/\`
2. Add corresponding admin interface
3. Update database schema if needed
4. Add proper authentication/authorization
5. Log activities for audit trail

### Image Processing
- Uses GD library for image manipulation
- Automatic resizing based on image type
- Maintains aspect ratios
- Preserves transparency for PNG images

### Performance Optimization
- Database indexing on key fields
- Image compression and optimization
- Efficient SQL queries with JOINs
- Pagination for large datasets

This backend system provides a complete foundation for managing the Omnibus Real Estate website with full CRUD operations, secure file handling, and comprehensive admin functionality.
\`\`\`
