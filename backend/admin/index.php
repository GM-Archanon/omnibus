<?php
require_once 'auth.php';

$auth = new AdminAuth();
$user = $auth->requireAuth();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Omnibus Real Estate - Admin Panel</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
</head>
<body class="bg-gray-100">
    <div x-data="adminApp()" class="min-h-screen">
        <!-- Navigation -->
        <nav class="bg-blue-600 text-white shadow-lg">
            <div class="max-w-7xl mx-auto px-4">
                <div class="flex justify-between items-center py-4">
                    <div class="flex items-center space-x-4">
                        <h1 class="text-xl font-bold">Omnibus Admin</h1>
                        <div class="hidden md:flex space-x-4">
                            <button @click="currentView = 'dashboard'" 
                                    :class="currentView === 'dashboard' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                                    class="px-3 py-2 rounded">
                                <i class="fas fa-dashboard mr-2"></i>Dashboard
                            </button>
                            <button @click="currentView = 'properties'" 
                                    :class="currentView === 'properties' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                                    class="px-3 py-2 rounded">
                                <i class="fas fa-building mr-2"></i>Properties
                            </button>
                            <button @click="currentView = 'images'" 
                                    :class="currentView === 'images' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                                    class="px-3 py-2 rounded">
                                <i class="fas fa-images mr-2"></i>Images
                            </button>
                            <button @click="currentView = 'inquiries'" 
                                    :class="currentView === 'inquiries' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                                    class="px-3 py-2 rounded">
                                <i class="fas fa-envelope mr-2"></i>Inquiries
                            </button>
                            <?php if ($auth->hasRole('admin', $user['role'])): ?>
                            <button @click="currentView = 'settings'" 
                                    :class="currentView === 'settings' ? 'bg-blue-700' : 'hover:bg-blue-700'"
                                    class="px-3 py-2 rounded">
                                <i class="fas fa-cog mr-2"></i>Settings
                            </button>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <span class="text-sm">Welcome, <?php echo htmlspecialchars($user['full_name']); ?></span>
                        <button @click="logout()" class="bg-red-600 hover:bg-red-700 px-3 py-2 rounded">
                            <i class="fas fa-sign-out-alt mr-2"></i>Logout
                        </button>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Main Content -->
        <div class="max-w-7xl mx-auto px-4 py-6">
            <!-- Dashboard View -->
            <div x-show="currentView === 'dashboard'" class="space-y-6">
                <h2 class="text-2xl font-bold text-gray-900">Dashboard</h2>
                
                <!-- Stats Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg">
                                <i class="fas fa-building text-blue-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Properties</p>
                                <p class="text-2xl font-semibold text-gray-900" x-text="stats.totalProperties">0</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg">
                                <i class="fas fa-star text-green-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Featured Properties</p>
                                <p class="text-2xl font-semibold text-gray-900" x-text="stats.featuredProperties">0</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-yellow-100 rounded-lg">
                                <i class="fas fa-envelope text-yellow-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">New Inquiries</p>
                                <p class="text-2xl font-semibold text-gray-900" x-text="stats.newInquiries">0</p>
                            </div>
                        </div>
                    </div>
                    
                    <div class="bg-white rounded-lg shadow p-6">
                        <div class="flex items-center">
                            <div class="p-2 bg-purple-100 rounded-lg">
                                <i class="fas fa-images text-purple-600 text-xl"></i>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-600">Total Images</p>
                                <p class="text-2xl font-semibold text-gray-900" x-text="stats.totalImages">0</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="bg-white rounded-lg shadow">
                    <div class="px-6 py-4 border-b border-gray-200">
                        <h3 class="text-lg font-medium text-gray-900">Recent Activity</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <template x-for="activity in recentActivity" :key="activity.id">
                                <div class="flex items-center space-x-3">
                                    <div class="flex-shrink-0">
                                        <div class="w-8 h-8 bg-blue-100 rounded-full flex items-center justify-center">
                                            <i class="fas fa-user text-blue-600 text-sm"></i>
                                        </div>
                                    </div>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm text-gray-900" x-text="activity.action"></p>
                                        <p class="text-sm text-gray-500" x-text="activity.created_at"></p>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Properties View -->
            <div x-show="currentView === 'properties'" class="space-y-6">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-900">Properties Management</h2>
                    <button @click="showPropertyModal = true; editingProperty = null" 
                            class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg">
                        <i class="fas fa-plus mr-2"></i>Add Property
                    </button>
                </div>

                <!-- Filters -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Search</label>
                            <input type="text" x-model="propertyFilters.search" @input="loadProperties()"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2"
                                   placeholder="Search properties...">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Type</label>
                            <select x-model="propertyFilters.property_type" @change="loadProperties()"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="">All Types</option>
                                <option value="House & Lot">House & Lot</option>
                                <option value="Condominium">Condominium</option>
                                <option value="Townhouse">Townhouse</option>
                                <option value="Township">Township</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                            <select x-model="propertyFilters.status" @change="loadProperties()"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="">All Status</option>
                                <option value="Ready for Occupancy">Ready for Occupancy</option>
                                <option value="Under Construction">Under Construction</option>
                                <option value="Pre-selling">Pre-selling</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Featured</label>
                            <select x-model="propertyFilters.featured" @change="loadProperties()"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="">All Properties</option>
                                <option value="1">Featured Only</option>
                                <option value="0">Non-Featured</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Properties Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Property</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Price</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Featured</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <template x-for="property in properties" :key="property.id">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div class="flex-shrink-0 h-10 w-10">
                                                <img class="h-10 w-10 rounded-lg object-cover" 
                                                     :src="property.main_image ? '../public/images/properties/' + property.main_image : '/placeholder.svg'"
                                                     :alt="property.name">
                                            </div>
                                            <div class="ml-4">
                                                <div class="text-sm font-medium text-gray-900" x-text="property.name"></div>
                                                <div class="text-sm text-gray-500" x-text="property.developer_name"></div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="property.location_full"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="property.price"></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium"
                                              :class="getStatusColor(property.property_status_name)"
                                              x-text="property.property_status_name"></span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span x-show="property.featured" class="text-yellow-500">
                                            <i class="fas fa-star"></i>
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium space-x-2">
                                        <button @click="editProperty(property)" 
                                                class="text-blue-600 hover:text-blue-900">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <button @click="manageImages(property)" 
                                                class="text-green-600 hover:text-green-900">
                                            <i class="fas fa-images"></i>
                                        </button>
                                        <button @click="deleteProperty(property.id)" 
                                                class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="bg-white px-4 py-3 flex items-center justify-between border-t border-gray-200 sm:px-6 rounded-lg shadow">
                    <div class="flex-1 flex justify-between sm:hidden">
                        <button @click="previousPage()" :disabled="pagination.current_page <= 1"
                                class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Previous
                        </button>
                        <button @click="nextPage()" :disabled="pagination.current_page >= pagination.total_pages"
                                class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                            Next
                        </button>
                    </div>
                    <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700">
                                Showing <span x-text="((pagination.current_page - 1) * pagination.per_page) + 1"></span>
                                to <span x-text="Math.min(pagination.current_page * pagination.per_page, pagination.total)"></span>
                                of <span x-text="pagination.total"></span> results
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex rounded-md shadow-sm -space-x-px">
                                <button @click="previousPage()" :disabled="pagination.current_page <= 1"
                                        class="relative inline-flex items-center px-2 py-2 rounded-l-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                    <i class="fas fa-chevron-left"></i>
                                </button>
                                <template x-for="page in getPageNumbers()" :key="page">
                                    <button @click="goToPage(page)" 
                                            :class="page === pagination.current_page ? 'bg-blue-50 border-blue-500 text-blue-600' : 'bg-white border-gray-300 text-gray-500 hover:bg-gray-50'"
                                            class="relative inline-flex items-center px-4 py-2 border text-sm font-medium"
                                            x-text="page"></button>
                                </template>
                                <button @click="nextPage()" :disabled="pagination.current_page >= pagination.total_pages"
                                        class="relative inline-flex items-center px-2 py-2 rounded-r-md border border-gray-300 bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                                    <i class="fas fa-chevron-right"></i>
                                </button>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Images Management View -->
            <div x-show="currentView === 'images'" class="space-y-6">
                <div class="flex justify-between items-center">
                    <h2 class="text-2xl font-bold text-gray-900">Image Management</h2>
                </div>

                <!-- Property Selection -->
                <div class="bg-white rounded-lg shadow p-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Property</label>
                            <select x-model="selectedPropertyForImages" @change="loadPropertyImages()"
                                    class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="">Select a property...</option>
                                <template x-for="property in allProperties" :key="property.id">
                                    <option :value="property.id" x-text="property.name + ' - ' + property.location_full"></option>
                                </template>
                            </select>
                        </div>
                        <div x-show="selectedPropertyForImages">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Upload Images</label>
                            <button @click="showImageUploadModal = true" 
                                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                                <i class="fas fa-upload mr-2"></i>Upload Images
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Images Grid -->
                <div x-show="selectedPropertyForImages && propertyImages.length > 0" class="bg-white rounded-lg shadow p-6">
                    <div class="space-y-6">
                        <template x-for="(images, type) in groupedImages" :key="type">
                            <div>
                                <h3 class="text-lg font-medium text-gray-900 mb-4 capitalize" x-text="type.replace('_', ' ') + ' Images'"></h3>
                                <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-4">
                                    <template x-for="image in images" :key="image.id">
                                        <div class="relative group">
                                            <img :src="'../public/images/properties/' + image.image_url" 
                                                 :alt="image.alt_text"
                                                 class="w-full h-32 object-cover rounded-lg">
                                            <div class="absolute inset-0 bg-black bg-opacity-50 opacity-0 group-hover:opacity-100 transition-opacity rounded-lg flex items-center justify-center space-x-2">
                                                <button @click="editImage(image)" 
                                                        class="text-white hover:text-blue-300">
                                                    <i class="fas fa-edit"></i>
                                                </button>
                                                <button @click="deleteImage(image.id)" 
                                                        class="text-white hover:text-red-300">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>
                                            <div class="absolute bottom-0 left-0 right-0 bg-black bg-opacity-75 text-white text-xs p-2 rounded-b-lg">
                                                <p class="truncate" x-text="image.alt_text || 'No description'"></p>
                                            </div>
                                        </div>
                                    </template>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <div x-show="selectedPropertyForImages && propertyImages.length === 0" class="bg-white rounded-lg shadow p-6 text-center">
                    <div class="text-gray-500">
                        <i class="fas fa-images text-4xl mb-4"></i>
                        <p>No images found for this property.</p>
                        <button @click="showImageUploadModal = true" 
                                class="mt-4 bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg">
                            <i class="fas fa-upload mr-2"></i>Upload First Image
                        </button>
                    </div>
                </div>
            </div>

            <!-- Inquiries View -->
            <div x-show="currentView === 'inquiries'" class="space-y-6">
                <h2 class="text-2xl font-bold text-gray-900">Inquiries Management</h2>

                <!-- Inquiries Table -->
                <div class="bg-white rounded-lg shadow overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Contact</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Property</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            <template x-for="inquiry in inquiries" :key="inquiry.id">
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <div>
                                            <div class="text-sm font-medium text-gray-900" x-text="inquiry.name"></div>
                                            <div class="text-sm text-gray-500" x-text="inquiry.email"></div>
                                            <div class="text-sm text-gray-500" x-text="inquiry.phone"></div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900" x-text="inquiry.property_name || 'General Inquiry'"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 capitalize" x-text="inquiry.inquiry_type"></td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <select x-model="inquiry.status" @change="updateInquiryStatus(inquiry.id, inquiry.status)"
                                                class="text-sm border border-gray-300 rounded px-2 py-1">
                                            <option value="new">New</option>
                                            <option value="contacted">Contacted</option>
                                            <option value="qualified">Qualified</option>
                                            <option value="closed">Closed</option>
                                        </select>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500" x-text="formatDate(inquiry.created_at)"></td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <button @click="viewInquiry(inquiry)" 
                                                class="text-blue-600 hover:text-blue-900 mr-3">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                        <button @click="deleteInquiry(inquiry.id)" 
                                                class="text-red-600 hover:text-red-900">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Property Modal -->
        <div x-show="showPropertyModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-4xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900" x-text="editingProperty ? 'Edit Property' : 'Add New Property'"></h3>
                        <button @click="showPropertyModal = false" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <form @submit.prevent="saveProperty()" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Basic Information -->
                            <div class="space-y-4">
                                <h4 class="text-md font-medium text-gray-900">Basic Information</h4>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Property Name *</label>
                                    <input type="text" x-model="propertyForm.name" required
                                           class="w-full border border-gray-300 rounded-md px-3 py-2">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Project Code *</label>
                                    <input type="text" x-model="propertyForm.project_code" required
                                           class="w-full border border-gray-300 rounded-md px-3 py-2">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Developer *</label>
                                    <select x-model="propertyForm.developer_id" required
                                            class="w-full border border-gray-300 rounded-md px-3 py-2">
                                        <option value="">Select Developer</option>
                                        <template x-for="developer in developers" :key="developer.id">
                                            <option :value="developer.id" x-text="developer.name"></option>
                                        </template>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Location *</label>
                                    <select x-model="propertyForm.location_id" required
                                            class="w-full border border-gray-300 rounded-md px-3 py-2">
                                        <option value="">Select Location</option>
                                        <template x-for="location in locations" :key="location.id">
                                            <option :value="location.id" x-text="location.municipality + ', ' + location.province"></option>
                                        </template>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Property Type *</label>
                                    <select x-model="propertyForm.property_type_id" required
                                            class="w-full border border-gray-300 rounded-md px-3 py-2">
                                        <option value="">Select Type</option>
                                        <template x-for="type in propertyTypes" :key="type.id">
                                            <option :value="type.id" x-text="type.name"></option>
                                        </template>
                                    </select>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Status *</label>
                                    <select x-model="propertyForm.property_status_id" required
                                            class="w-full border border-gray-300 rounded-md px-3 py-2">
                                        <option value="">Select Status</option>
                                        <template x-for="status in propertyStatuses" :key="status.id">
                                            <option :value="status.id" x-text="status.name"></option>
                                        </template>
                                    </select>
                                </div>
                            </div>
                            
                            <!-- Property Details -->
                            <div class="space-y-4">
                                <h4 class="text-md font-medium text-gray-900">Property Details</h4>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Price *</label>
                                        <input type="text" x-model="propertyForm.price" required
                                               class="w-full border border-gray-300 rounded-md px-3 py-2"
                                               placeholder="₱3,500,000">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Price (Numeric) *</label>
                                        <input type="number" x-model="propertyForm.price_numeric" required
                                               class="w-full border border-gray-300 rounded-md px-3 py-2"
                                               placeholder="3500000">
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Payment</label>
                                        <input type="text" x-model="propertyForm.monthly_payment"
                                               class="w-full border border-gray-300 rounded-md px-3 py-2"
                                               placeholder="₱18,500">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Monthly Payment (Numeric)</label>
                                        <input type="number" x-model="propertyForm.monthly_payment_numeric"
                                               class="w-full border border-gray-300 rounded-md px-3 py-2"
                                               placeholder="18500">
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Bedrooms *</label>
                                        <input type="number" x-model="propertyForm.beds" required min="0"
                                               class="w-full border border-gray-300 rounded-md px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Bathrooms *</label>
                                        <input type="number" x-model="propertyForm.baths" required min="0"
                                               class="w-full border border-gray-300 rounded-md px-3 py-2">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Parking</label>
                                        <input type="number" x-model="propertyForm.parking" min="0"
                                               class="w-full border border-gray-300 rounded-md px-3 py-2">
                                    </div>
                                </div>
                                
                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Floor Area *</label>
                                        <input type="text" x-model="propertyForm.area" required
                                               class="w-full border border-gray-300 rounded-md px-3 py-2"
                                               placeholder="120 sqm">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">Lot Area</label>
                                        <input type="text" x-model="propertyForm.lot_area"
                                               class="w-full border border-gray-300 rounded-md px-3 py-2"
                                               placeholder="88 sqm">
                                    </div>
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Turnover</label>
                                    <input type="text" x-model="propertyForm.turnover"
                                           class="w-full border border-gray-300 rounded-md px-3 py-2"
                                           placeholder="Ready for Occupancy">
                                </div>
                                
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">Rating</label>
                                    <input type="number" x-model="propertyForm.rating" min="0" max="5" step="0.1"
                                           class="w-full border border-gray-300 rounded-md px-3 py-2">
                                </div>
                                
                                <div>
                                    <label class="flex items-center">
                                        <input type="checkbox" x-model="propertyForm.featured" class="mr-2">
                                        <span class="text-sm font-medium text-gray-700">Featured Property</span>
                                    </label>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Description -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                            <textarea x-model="propertyForm.description" rows="4"
                                      class="w-full border border-gray-300 rounded-md px-3 py-2"
                                      placeholder="Property description..."></textarea>
                        </div>
                        
                        <!-- Amenities -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Amenities</label>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-2 max-h-40 overflow-y-auto border border-gray-300 rounded-md p-3">
                                <template x-for="amenity in amenities" :key="amenity.id">
                                    <label class="flex items-center">
                                        <input type="checkbox" :value="amenity.id" x-model="propertyForm.amenities" class="mr-2">
                                        <span class="text-sm" x-text="amenity.name"></span>
                                    </label>
                                </template>
                            </div>
                        </div>
                        
                        <!-- SEO -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Meta Title</label>
                                <input type="text" x-model="propertyForm.meta_title"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Meta Description</label>
                                <textarea x-model="propertyForm.meta_description" rows="3"
                                          class="w-full border border-gray-300 rounded-md px-3 py-2"></textarea>
                            </div>
                        </div>
                        
                        <!-- Location Coordinates -->
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Latitude</label>
                                <input type="number" x-model="propertyForm.latitude" step="any"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">Longitude</label>
                                <input type="number" x-model="propertyForm.longitude" step="any"
                                       class="w-full border border-gray-300 rounded-md px-3 py-2">
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-3 pt-6 border-t">
                            <button type="button" @click="showPropertyModal = false"
                                    class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" :disabled="saving"
                                    class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 disabled:opacity-50">
                                <span x-show="!saving" x-text="editingProperty ? 'Update Property' : 'Create Property'"></span>
                                <span x-show="saving">Saving...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Image Upload Modal -->
        <div x-show="showImageUploadModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-11/12 max-w-2xl shadow-lg rounded-md bg-white">
                <div class="mt-3">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">Upload Images</h3>
                        <button @click="showImageUploadModal = false" class="text-gray-400 hover:text-gray-600">
                            <i class="fas fa-times"></i>
                        </button>
                    </div>
                    
                    <form @submit.prevent="uploadImages()" class="space-y-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Image Type *</label>
                            <select x-model="imageUploadForm.image_type" required
                                    class="w-full border border-gray-300 rounded-md px-3 py-2">
                                <option value="">Select Image Type</option>
                                <option value="main">Main Image</option>
                                <option value="gallery">Gallery Images</option>
                                <option value="floorplan">Floor Plans</option>
                                <option value="amenity">Amenity Images</option>
                                <option value="masterplan">Master Plan</option>
                                <option value="house_model">House Models</option>
                            </select>
                        </div>
                        
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">Select Images *</label>
                            <input type="file" multiple accept="image/*" @change="handleImageSelection"
                                   class="w-full border border-gray-300 rounded-md px-3 py-2">
                            <p class="text-sm text-gray-500 mt-1">Maximum file size: 5MB per image. Supported formats: JPG, PNG, WebP</p>
                        </div>
                        
                        <!-- Image Previews -->
                        <div x-show="selectedImages.length > 0" class="space-y-4">
                            <h4 class="text-md font-medium text-gray-900">Selected Images</h4>
                            <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                                <template x-for="(image, index) in selectedImages" :key="index">
                                    <div class="relative">
                                        <img :src="image.preview" :alt="image.file.name"
                                             class="w-full h-32 object-cover rounded-lg">
                                        <button type="button" @click="removeSelectedImage(index)"
                                                class="absolute top-2 right-2 bg-red-600 text-white rounded-full w-6 h-6 flex items-center justify-center text-xs hover:bg-red-700">
                                            ×
                                        </button>
                                        <div class="mt-2 space-y-2">
                                            <input type="text" :placeholder="'Alt text for ' + image.file.name"
                                                   x-model="image.alt_text"
                                                   class="w-full text-xs border border-gray-300 rounded px-2 py-1">
                                            <input type="text" :placeholder="'Title for ' + image.file.name"
                                                   x-model="image.title"
                                                   class="w-full text-xs border border-gray-300 rounded px-2 py-1">
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                        
                        <!-- Form Actions -->
                        <div class="flex justify-end space-x-3 pt-6 border-t">
                            <button type="button" @click="showImageUploadModal = false"
                                    class="px-4 py-2 border border-gray-300 rounded-md text-gray-700 hover:bg-gray-50">
                                Cancel
                            </button>
                            <button type="submit" :disabled="uploading || selectedImages.length === 0"
                                    class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 disabled:opacity-50">
                                <span x-show="!uploading">Upload Images</span>
                                <span x-show="uploading">Uploading...</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function adminApp() {
            return {
                currentView: 'dashboard',
                
                // Data
                stats: {
                    totalProperties: 0,
                    featuredProperties: 0,
                    newInquiries: 0,
                    totalImages: 0
                },
                recentActivity: [],
                properties: [],
                allProperties: [],
                inquiries: [],
                developers: [],
                locations: [],
                propertyTypes: [],
                propertyStatuses: [],
                amenities: [],
                
                // Pagination
                pagination: {
                    current_page: 1,
                    per_page: 12,
                    total: 0,
                    total_pages: 0
                },
                
                // Filters
                propertyFilters: {
                    search: '',
                    property_type: '',
                    status: '',
                    featured: ''
                },
                
                // Modals
                showPropertyModal: false,
                showImageUploadModal: false,
                
                // Forms
                propertyForm: this.getEmptyPropertyForm(),
                imageUploadForm: {
                    image_type: '',
                    property_id: null
                },
                
                // States
                editingProperty: null,
                saving: false,
                uploading: false,
                selectedImages: [],
                selectedPropertyForImages: '',
                propertyImages: [],
                groupedImages: {},
                
                init() {
                    this.loadDashboardData();
                    this.loadProperties();
                    this.loadReferenceData();
                },
                
                // Dashboard Methods
                async loadDashboardData() {
                    try {
                        const response = await fetch('../api/dashboard.php');
                        const data = await response.json();
                        if (data.success) {
                            this.stats = data.data.stats;
                            this.recentActivity = data.data.recent_activity;
                        }
                    } catch (error) {
                        console.error('Error loading dashboard data:', error);
                    }
                },
                
                // Properties Methods
                async loadProperties() {
                    try {
                        const params = new URLSearchParams({
                            page: this.pagination.current_page,
                            limit: this.pagination.per_page,
                            ...this.propertyFilters
                        });
                        
                        const response = await fetch(`../api/properties.php?${params}`);
                        const data = await response.json();
                        
                        if (data.success) {
                            this.properties = data.data;
                            this.pagination = data.pagination;
                        }
                    } catch (error) {
                        console.error('Error loading properties:', error);
                    }
                },
                
                async loadAllProperties() {
                    try {
                        const response = await fetch('../api/properties.php?limit=1000');
                        const data = await response.json();
                        if (data.success) {
                            this.allProperties = data.data;
                        }
                    } catch (error) {
                        console.error('Error loading all properties:', error);
                    }
                },
                
                async loadReferenceData() {
                    try {
                        const [developersRes, locationsRes, typesRes, statusesRes, amenitiesRes] = await Promise.all([
                            fetch('../api/developers.php'),
                            fetch('../api/locations.php'),
                            fetch('../api/property-types.php'),
                            fetch('../api/property-statuses.php'),
                            fetch('../api/amenities.php')
                        ]);
                        
                        const [developers, locations, types, statuses, amenities] = await Promise.all([
                            developersRes.json(),
                            locationsRes.json(),
                            typesRes.json(),
                            statusesRes.json(),
                            amenitiesRes.json()
                        ]);
                        
                        if (developers.success) this.developers = developers.data;
                        if (locations.success) this.locations = locations.data;
                        if (types.success) this.propertyTypes = types.data;
                        if (statuses.success) this.propertyStatuses = statuses.data;
                        if (amenities.success) this.amenities = amenities.data;
                        
                        this.loadAllProperties();
                    } catch (error) {
                        console.error('Error loading reference data:', error);
                    }
                },
                
                editProperty(property) {
                    this.editingProperty = property;
                    this.propertyForm = { ...property };
                    this.propertyForm.amenities = property.amenities ? property.amenities.map(a => a.id) : [];
                    this.showPropertyModal = true;
                },
                
                async saveProperty() {
                    this.saving = true;
                    try {
                        const url = this.editingProperty 
                            ? `../api/properties.php/${this.editingProperty.id}`
                            : '../api/properties.php';
                        
                        const method = this.editingProperty ? 'PUT' : 'POST';
                        
                        const response = await fetch(url, {
                            method: method,
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify(this.propertyForm)
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showPropertyModal = false;
                            this.loadProperties();
                            this.showNotification('Property saved successfully', 'success');
                        } else {
                            this.showNotification(data.error || 'Error saving property', 'error');
                        }
                    } catch (error) {
                        this.showNotification('Error saving property', 'error');
                    } finally {
                        this.saving = false;
                    }
                },
                
                async deleteProperty(id) {
                    if (!confirm('Are you sure you want to delete this property?')) return;
                    
                    try {
                        const response = await fetch(`../api/properties.php/${id}`, {
                            method: 'DELETE'
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.loadProperties();
                            this.showNotification('Property deleted successfully', 'success');
                        } else {
                            this.showNotification(data.error || 'Error deleting property', 'error');
                        }
                    } catch (error) {
                        this.showNotification('Error deleting property', 'error');
                    }
                },
                
                // Image Management Methods
                manageImages(property) {
                    this.selectedPropertyForImages = property.id;
                    this.currentView = 'images';
                    this.loadPropertyImages();
                },
                
                async loadPropertyImages() {
                    if (!this.selectedPropertyForImages) return;
                    
                    try {
                        const response = await fetch(`../api/images.php?property_id=${this.selectedPropertyForImages}`);
                        const data = await response.json();
                        
                        if (data.success) {
                            this.propertyImages = data.data;
                            this.groupImagesByType();
                        }
                    } catch (error) {
                        console.error('Error loading property images:', error);
                    }
                },
                
                groupImagesByType() {
                    this.groupedImages = {};
                    this.propertyImages.forEach(image => {
                        if (!this.groupedImages[image.image_type]) {
                            this.groupedImages[image.image_type] = [];
                        }
                        this.groupedImages[image.image_type].push(image);
                    });
                },
                
                handleImageSelection(event) {
                    const files = Array.from(event.target.files);
                    this.selectedImages = [];
                    
                    files.forEach(file => {
                        if (file.type.startsWith('image/')) {
                            const reader = new FileReader();
                            reader.onload = (e) => {
                                this.selectedImages.push({
                                    file: file,
                                    preview: e.target.result,
                                    alt_text: '',
                                    title: ''
                                });
                            };
                            reader.readAsDataURL(file);
                        }
                    });
                },
                
                removeSelectedImage(index) {
                    this.selectedImages.splice(index, 1);
                },
                
                async uploadImages() {
                    if (!this.selectedPropertyForImages || this.selectedImages.length === 0) return;
                    
                    this.uploading = true;
                    
                    try {
                        const formData = new FormData();
                        formData.append('property_id', this.selectedPropertyForImages);
                        formData.append('image_type', this.imageUploadForm.image_type);
                        
                        this.selectedImages.forEach((image, index) => {
                            formData.append(`images[${index}]`, image.file);
                            formData.append(`alt_texts[${index}]`, image.alt_text);
                            formData.append(`titles[${index}]`, image.title);
                        });
                        
                        const response = await fetch('../api/upload.php', {
                            method: 'POST',
                            body: formData
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showImageUploadModal = false;
                            this.selectedImages = [];
                            this.imageUploadForm.image_type = '';
                            this.loadPropertyImages();
                            this.showNotification('Images uploaded successfully', 'success');
                        } else {
                            this.showNotification(data.error || 'Error uploading images', 'error');
                        }
                    } catch (error) {
                        this.showNotification('Error uploading images', 'error');
                    } finally {
                        this.uploading = false;
                    }
                },
                
                async deleteImage(imageId) {
                    if (!confirm('Are you sure you want to delete this image?')) return;
                    
                    try {
                        const response = await fetch(`../api/images.php/${imageId}`, {
                            method: 'DELETE'
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.loadPropertyImages();
                            this.showNotification('Image deleted successfully', 'success');
                        } else {
                            this.showNotification(data.error || 'Error deleting image', 'error');
                        }
                    } catch (error) {
                        this.showNotification('Error deleting image', 'error');
                    }
                },
                
                // Inquiry Methods
                async loadInquiries() {
                    try {
                        const response = await fetch('../api/inquiries.php');
                        const data = await response.json();
                        if (data.success) {
                            this.inquiries = data.data;
                        }
                    } catch (error) {
                        console.error('Error loading inquiries:', error);
                    }
                },
                
                async updateInquiryStatus(id, status) {
                    try {
                        const response = await fetch(`../api/inquiries.php/${id}`, {
                            method: 'PUT',
                            headers: {
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ status: status })
                        });
                        
                        const data = await response.json();
                        
                        if (data.success) {
                            this.showNotification('Inquiry status updated', 'success');
                        } else {
                            this.showNotification(data.error || 'Error updating inquiry', 'error');
                        }
                    } catch (error) {
                        this.showNotification('Error updating inquiry', 'error');
                    }
                },
                
                // Pagination Methods
                previousPage() {
                    if (this.pagination.current_page > 1) {
                        this.pagination.current_page--;
                        this.loadProperties();
                    }
                },
                
                nextPage() {
                    if (this.pagination.current_page < this.pagination.total_pages) {
                        this.pagination.current_page++;
                        this.loadProperties();
                    }
                },
                
                goToPage(page) {
                    this.pagination.current_page = page;
                    this.loadProperties();
                },
                
                getPageNumbers() {
                    const pages = [];
                    const start = Math.max(1, this.pagination.current_page - 2);
                    const end = Math.min(this.pagination.total_pages, this.pagination.current_page + 2);
                    
                    for (let i = start; i <= end; i++) {
                        pages.push(i);
                    }
                    
                    return pages;
                },
                
                // Utility Methods
                getEmptyPropertyForm() {
                    return {
                        name: '',
                        slug: '',
                        developer_id: '',
                        location_id: '',
                        property_type_id: '',
                        property_status_id: '',
                        project_code: '',
                        price: '',
                        price_numeric: '',
                        monthly_payment: '',
                        monthly_payment_numeric: '',
                        beds: 0,
                        baths: 0,
                        area: '',
                        area_numeric: '',
                        lot_area: '',
                        lot_area_numeric: '',
                        parking: 1,
                        description: '',
                        featured: false,
                        rating: 0,
                        turnover: '',
                        latitude: '',
                        longitude: '',
                        meta_title: '',
                        meta_description: '',
                        amenities: []
                    };
                },
                
                getStatusColor(status) {
                    const colors = {
                        'Ready for Occupancy': 'bg-green-100 text-green-800',
                        'Under Construction': 'bg-yellow-100 text-yellow-800',
                        'Pre-selling': 'bg-purple-100 text-purple-800',
                        'Sold Out': 'bg-red-100 text-red-800'
                    };
                    return colors[status] || 'bg-gray-100 text-gray-800';
                },
                
                formatDate(dateString) {
                    return new Date(dateString).toLocaleDateString();
                },
                
                showNotification(message, type = 'info') {
                    // Simple notification - you can replace this with a proper toast library
                    alert(message);
                },
                
                async logout() {
                    try {
                        const response = await fetch('../admin/logout.php', {
                            method: 'POST'
                        });
                        
                        if (response.ok) {
                            window.location.href = 'login.php';
                        }
                    } catch (error) {
                        console.error('Logout error:', error);
                        window.location.href = 'login.php';
                    }
                }
            }
        }
    </script>
</body>
</html>
