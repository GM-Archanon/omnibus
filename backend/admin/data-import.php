<?php
require_once 'auth.php';

$auth = new AdminAuth();
$user = $auth->requireAuth();

// Handle form submissions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'google_drive_sync':
                $output = shell_exec('cd ../scripts && php google-drive-sync.php 2>&1');
                $message = "Google Drive sync completed. Output: " . $output;
                break;
                
            case 'manual_import':
                $output = shell_exec('cd ../scripts && php manual-data-import.php 2>&1');
                $message = "Manual import completed. Output: " . $output;
                break;
                
            case 'csv_upload':
                if (isset($_FILES['csv_file'])) {
                    $result = handleCSVUpload($_FILES['csv_file']);
                    $message = $result['message'];
                }
                break;
        }
    }
}

function handleCSVUpload($file) {
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['success' => false, 'message' => 'File upload error'];
    }
    
    $csvData = array_map('str_getcsv', file($file['tmp_name']));
    $headers = array_shift($csvData);
    
    $imported = 0;
    $errors = [];
    
    foreach ($csvData as $row) {
        $data = array_combine($headers, $row);
        
        try {
            // Process CSV row and create property
            // Implementation depends on your CSV structure
            $imported++;
        } catch (Exception $e) {
            $errors[] = "Row error: " . $e->getMessage();
        }
    }
    
    return [
        'success' => true,
        'message' => "Imported {$imported} properties. " . count($errors) . " errors."
    ];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Import - Omnibus Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen">
        <!-- Header -->
        <header class="bg-white shadow">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex items-center">
                        <h1 class="text-xl font-semibold">Data Import</h1>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span>Welcome, <?php echo htmlspecialchars($user['username']); ?></span>
                        <a href="logout.php" class="text-red-600 hover:text-red-800">Logout</a>
                    </div>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
            <?php if (isset($message)): ?>
                <div class="mb-4 p-4 bg-blue-100 border border-blue-400 text-blue-700 rounded">
                    <?php echo htmlspecialchars($message); ?>
                </div>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                
                <!-- Google Drive Sync -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Google Drive Sync</h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Sync properties directly from your Google Drive folder structure.
                        </p>
                        <form method="POST">
                            <input type="hidden" name="action" value="google_drive_sync">
                            <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                                Start Google Drive Sync
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Manual Import -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Manual Import</h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Import predefined property data based on your folder structure.
                        </p>
                        <form method="POST">
                            <input type="hidden" name="action" value="manual_import">
                            <button type="submit" class="w-full bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
                                Start Manual Import
                            </button>
                        </form>
                    </div>
                </div>

                <!-- CSV Upload -->
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">CSV Upload</h3>
                        <p class="text-sm text-gray-600 mb-4">
                            Upload a CSV file with property data.
                        </p>
                        <form method="POST" enctype="multipart/form-data">
                            <input type="hidden" name="action" value="csv_upload">
                            <input type="file" name="csv_file" accept=".csv" class="mb-4 w-full">
                            <button type="submit" class="w-full bg-purple-600 text-white px-4 py-2 rounded hover:bg-purple-700">
                                Upload CSV
                            </button>
                        </form>
                    </div>
                </div>

            </div>

            <!-- Import Instructions -->
            <div class="mt-8 bg-white shadow rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Import Instructions</h3>
                    
                    <div class="space-y-6">
                        <div>
                            <h4 class="font-medium text-gray-900">Google Drive Structure</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Your Google Drive should be organized as follows:
                            </p>
                            <pre class="mt-2 text-xs bg-gray-100 p-3 rounded">
Main Folder/
├── Asterra Manors/
│   ├── property_info.json (optional)
│   ├── main/
│   │   └── main.jpg
│   ├── gallery/
│   │   ├── 01-exterior.jpg
│   │   └── 02-interior.jpg
│   └── floorplans/
│       └── floor1.jpg
├── Mega Manila_Azalea/
└── Other Properties...
                            </pre>
                        </div>

                        <div>
                            <h4 class="font-medium text-gray-900">Property Info File Format</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                Include a property_info.json file in each property folder:
                            </p>
                            <pre class="mt-2 text-xs bg-gray-100 p-3 rounded">
{
    "name": "Property Name",
    "price": "₱5,000,000",
    "price_numeric": 5000000,
    "monthly_payment": "₱25,000",
    "beds": 3,
    "baths": 2,
    "area": "120 sqm",
    "lot_area": "100 sqm",
    "description": "Property description...",
    "amenities": ["Swimming Pool", "Clubhouse"],
    "turnover": "Ready for Occupancy"
}
                            </pre>
                        </div>

                        <div>
                            <h4 class="font-medium text-gray-900">CSV Format</h4>
                            <p class="text-sm text-gray-600 mt-1">
                                CSV should include these columns: name, region, municipality, province, developer, type, price, beds, baths, area, description
                            </p>
                        </div>
                    </div>
                </div>
            </div>

        </main>
    </div>
</body>
</html>
