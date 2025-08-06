# Omnibus Real Estate Website Deployment Guide

This guide provides comprehensive instructions for deploying and managing the Omnibus Real Estate website.

## Project Structure

The project follows a standard Next.js App Router structure:

-   `app/`: Contains all page routes, layouts, and API routes.
    -   `layout.tsx`: Root layout for the entire application.
    -   `page.tsx`: Home page.
    -   `properties/`: Property listing and detail pages.
        -   `page.tsx`: Displays all properties with filters.
        -   `[slug]/page.tsx`: Individual property detail page.
    -   `about/page.tsx`: About Us page.
    -   `contact/page.tsx`: Contact Us page.
-   `components/`: Reusable React components (e.g., Header, Footer, PropertyCard).
    -   `ui/`: Shadcn UI components.
-   `data/`: Mock data for properties. In a production environment, this would be replaced by database integration.
    -   `properties.ts`: Contains mock property data.
    -   `properties-complete.ts`: Contains more detailed mock property data.
-   `public/`: Static assets like images and fonts.
    -   `omnibus-logo.jpg`: The main logo for the website.
    -   `placeholder.svg`: Generic placeholder image.
-   `hooks/`: Custom React hooks.
-   `lib/`: Utility functions.
-   `backend/`: (PHP) Backend for API endpoints and admin functionalities.
    -   `api/`: REST API endpoints for properties, inquiries, etc.
    -   `admin/`: Admin panel for managing content.
    -   `classes/`: PHP classes for database interaction and business logic.
    -   `config/`: Database connection and other configurations.
    -   `database/`: SQL schema and seed files.
    -   `scripts/`: Backend scripts for data import and synchronization.

## Image Folder Structure

To manage property images effectively, follow this structured approach within your `public/images/properties` directory. This structure is designed to align with the Google Drive data integration strategy.

\`\`\`
public/images/properties/
├── [Region]/
│   ├── [Municipality_or_City]/
│       ├── [Project_Name_or_Code]/
│           ├── main/
│           │   └── main_image.jpg  (Main hero image for the property)
│           ├── gallery/
│           │   ├── image_01.jpg
│           │   ├── image_02.jpg
│           │   └── ...
│           ├── masterplan/
│           │   └── masterplan.jpg  (Overall development plan)
│           ├── amenities/
│           │   ├── amenity_pool.jpg
│           │   ├── amenity_clubhouse.jpg
│           │   └── ...
│           ├── floorplans/
│           │   ├── unit_type_A_floorplan.jpg
│           │   ├── unit_type_B_floorplan.jpg
│           │   └── ...
│           └── house_models/ (For House & Lot projects)
│               ├── model_A_exterior.jpg
│               ├── model_A_interior.jpg
│               └── ...
\`\`\`

**Example Paths:**

-   `/public/images/properties/Mega_Manila/Makati_City/The_Grand_Residences/main/main_image.jpg`
-   `/public/images/properties/South_Luzon/Tagaytay_City/Greenwood_Villas/gallery/01-exterior.jpg`
-   `/public/images/properties/Visayas/Boracay/Azure_Beachfront_Condos/floorplans/unit_A.jpg`

## Database Schema

The `backend/database/schema.sql` file contains the SQL commands to create the necessary tables for your property management system.

\`\`\`sql
-- properties table
CREATE TABLE properties (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) UNIQUE NOT NULL,
    location VARCHAR(255) NOT NULL,
    type VARCHAR(100) NOT NULL,
    price DECIMAL(15, 2) NOT NULL,
    description TEXT,
    developer VARCHAR(255),
    is_featured BOOLEAN DEFAULT FALSE,
    beds INT,
    baths INT,
    sqm INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- images table (for property galleries, floorplans, etc.)
CREATE TABLE property_images (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT NOT NULL,
    image_url VARCHAR(255) NOT NULL,
    image_type ENUM('main', 'gallery', 'masterplan', 'amenity', 'floorplan', 'house_model') NOT NULL,
    sort_order INT DEFAULT 0,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE
);

-- amenities table
CREATE TABLE amenities (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) UNIQUE NOT NULL
);

-- property_amenities (junction table for many-to-many relationship)
CREATE TABLE property_amenities (
    property_id INT NOT NULL,
    amenity_id INT NOT NULL,
    PRIMARY KEY (property_id, amenity_id),
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE CASCADE,
    FOREIGN KEY (amenity_id) REFERENCES amenities(id) ON DELETE CASCADE
);

-- inquiries table
CREATE TABLE inquiries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    property_id INT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(50),
    message TEXT NOT NULL,
    inquiry_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (property_id) REFERENCES properties(id) ON DELETE SET NULL
);

-- users table (for admin panel access)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE,
    role ENUM('admin', 'editor') DEFAULT 'editor',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);
\`\`\`

## Implementation Steps

### 1. Database Setup

1.  **Create Database**: Set up a MySQL or PostgreSQL database on your hosting provider.
2.  **Run Schema**: Execute the SQL commands from `backend/database/schema.sql` to create all necessary tables.
3.  **Seed Data (Optional)**: Run `backend/database/seed.sql` to populate your database with initial mock data for testing.
4.  **Configure `db_connect.php`**: Update `backend/config/db_connect.php` with your actual database credentials (hostname, username, password, database name).

### 2. Backend (PHP) Setup

1.  **Upload Backend Files**: Upload the entire `backend/` directory to your web server (e.g., `public_html/backend/`).
2.  **Install PHP Dependencies**: If your PHP scripts use any external libraries (e.g., for Google Drive API), ensure they are installed via Composer on your server.
3.  **Configure Google Drive API**:
    *   Go to Google Cloud Console, create a new project, enable the Google Drive API.
    *   Create OAuth 2.0 Client IDs (Web application).
    *   Download the client configuration JSON.
    *   Rename `backend/config/google-credentials-example.json` to `backend/config/google-credentials.json` and paste your downloaded credentials there.
    *   Follow Google's guide to get an access token for your application.
4.  **Set Environment Variables**:
    *   For the Next.js frontend, set `NEXT_PUBLIC_API_BASE_URL` in your Vercel project settings to point to your backend API (e.g., `https://yourdomain.com/backend/api`).
    *   For the PHP backend, ensure your server environment has necessary variables for database connection and Google Drive API keys if not hardcoded in `db_connect.php` or `google-credentials.json`.

### 3. Frontend (Next.js) Setup

1.  **Clone Repository**: Clone your Next.js project to your local machine.
2.  **Install Dependencies**: Run `npm install` or `yarn install`.
3.  **Development Server**: Run `npm run dev` or `yarn dev` to test locally.
4.  **Deployment**: Deploy your Next.js application to Vercel. Vercel will automatically handle the build process.

### 4. Image Management

1.  **Organize Images**: Place your property images into the `public/images/properties/` directory following the detailed folder structure outlined above.
2.  **Google Drive Sync**:
    *   **Manual Import**: Run `backend/scripts/manual-data-import.php` once to initially populate your database with mock data and create placeholder images.
    *   **Google Drive Sync**: Run `backend/scripts/google-drive-sync.php` to synchronize data and images from your Google Drive. This script will:
        *   Scan your specified Google Drive folder.
        *   Extract property information from `property_info.json` files within each property folder.
        *   Download images and place them into the `public/images/properties` structure.
        *   Update your database with property details and image URLs.
    *   **Scheduling**: Set up a cron job on your server to run `backend/scripts/google-drive-sync.php` periodically (e.g., daily or hourly) to keep your website data synchronized with your Google Drive.

### 5. Content Management

1.  **Admin Panel**: Access the admin panel at `yourdomain.com/backend/admin/` (or wherever you deployed it).
2.  **Login**: Use the credentials set up in your `backend/database/seed.sql` or created manually.
3.  **Manage Properties**: Add, edit, or delete properties, update details, and manage associated images.
4.  **Manage Inquiries**: View and respond to inquiries submitted through the contact form.

## Deployment Checklist

-   [ ] Database created and schema applied.
-   [ ] `backend/config/db_connect.php` configured.
-   [ ] Backend PHP files uploaded to server.
-   [ ] Google Drive API credentials set up in `backend/config/google-credentials.json`.
-   [ ] `NEXT_PUBLIC_API_BASE_URL` environment variable set in Vercel.
-   [ ] Next.js application deployed to Vercel.
-   [ ] Property images organized in `public/images/properties/`.
-   [ ] Google Drive sync script (`backend/scripts/google-drive-sync.php`) configured and scheduled (cron job).
-   [ ] Test all frontend pages and backend API endpoints.
-   [ ] Test property search and filtering.
-   [ ] Test inquiry submission.

## SEO Considerations

-   **Dynamic Metadata**: Ensure `app/layout.tsx` and individual `page.tsx` files have dynamic `metadata` for better SEO.
-   **Semantic HTML**: Use semantic HTML5 elements (`<header>`, `<main>`, `<footer>`, `<nav>`, `<section>`, `<article>`) for better structure and accessibility.
-   **Image Optimization**: Next.js `Image` component automatically optimizes images. Ensure `alt` attributes are descriptive.
-   **Friendly URLs**: The slug-based URLs (`/properties/[slug]`) are SEO-friendly.
-   **Sitemap & Robots.txt**: Generate a sitemap and configure `robots.txt` to guide search engine crawlers.
-   **Schema Markup**: Consider adding Schema.org markup (e.g., `RealEstateAgent`, `Product` for properties) to enhance search engine visibility.

## Analytics Setup

-   **Google Analytics**: Integrate Google Analytics (or a similar tool) to track website traffic, user behavior, and conversion rates.
-   **Vercel Analytics**: Utilize Vercel's built-in analytics for performance metrics and visitor insights.

## Maintenance

-   **Regular Backups**: Schedule regular backups of your database and application files.
-   **Monitor Logs**: Regularly check server logs for errors and performance issues.
-   **Security Updates**: Keep all dependencies (Next.js, PHP, database) updated to their latest secure versions.
-   **Content Updates**: Regularly update property listings, images, and other content to keep the website fresh and accurate.
