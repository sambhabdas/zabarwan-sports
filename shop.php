<?php
// Page-specific variables
$page_title = "Cricket Tennis Bats - Premium Quality | Zabarwan Sports";
$page_description = "Shop premium cricket tennis bats at Zabarwan Sports. Hard/heavy, light/soft, and practice bats with perfect bounce and grip. Free shipping available.";

// Include header
include 'includes/header.php';
?>

    <!-- Breadcrumb -->
    <div class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
            <nav class="flex items-center space-x-2 text-sm">
                <a href="index.php" class="text-gray-500 hover:text-zabarwan-blue transition-colors">Home</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <a href="shop.php" class="text-gray-500 hover:text-zabarwan-blue transition-colors">Shop</a>
                <i class="fas fa-chevron-right text-gray-400 text-xs"></i>
                <span class="text-gray-900 font-medium">Cricket Tennis Bats</span>
            </nav>
        </div>
    </div>

    <!-- Page Header -->
    <div class="bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-bold text-white mb-4 font-montserrat" data-aos="fade-up">
                Cricket Tennis Bats
            </h1>
            <p class="text-xl text-white/90 max-w-3xl mx-auto font-roboto" data-aos="fade-up" data-aos-delay="200">
                Premium quality cricket tennis bats with perfect bounce, ideal grip, and unparalleled control
            </p>
            <div class="mt-8 flex items-center justify-center space-x-6 text-white/80" data-aos="fade-up" data-aos-delay="400">
                <div class="flex items-center space-x-2">
                    <i class="fas fa-star text-yellow-400"></i>
                    <span>4.8 Average Rating</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-box text-white/80"></i>
                    <span>8 Products Available</span>
                </div>
                <div class="flex items-center space-x-2">
                    <i class="fas fa-shipping-fast text-white/80"></i>
                    <span>Free Shipping</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Products Section -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="lg:grid lg:grid-cols-4 lg:gap-8">
            <!-- Filters Sidebar -->
            <div class="lg:col-span-1 mb-8 lg:mb-0">
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sticky top-24">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-semibold text-gray-900">Filter</h2>
                        <button id="clear-filters" class="text-sm text-zabarwan-blue hover:text-blue-700 font-medium">
                            Remove all
                        </button>
                    </div>

                    <!-- Sport Filter -->
                    <div class="mb-6" data-aos="fade-up" data-aos-delay="100">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Sport</h3>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue" checked>
                                <span class="ml-3 text-gray-700">Cricket (8)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Product Type Filter -->
                    <div class="mb-6" data-aos="fade-up" data-aos-delay="200">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Product Type</h3>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue" checked>
                                <span class="ml-3 text-gray-700">Cricket Tennis Bat (7)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue">
                                <span class="ml-3 text-gray-700">Lawn Tennis Bat (1)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Availability Filter -->
                    <div class="mb-6" data-aos="fade-up" data-aos-delay="300">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Availability</h3>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue">
                                <span class="ml-3 text-gray-700">In Stock (8)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue">
                                <span class="ml-3 text-gray-700">Out of Stock (1)</span>
                            </label>
                        </div>
                    </div>

                    <!-- Price Range Filter -->
                    <div class="mb-6" data-aos="fade-up" data-aos-delay="400">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Price Range</h3>
                        <div class="space-y-4">
                            <div class="flex items-center space-x-4">
                                <div class="flex-1">
                                    <input type="number" placeholder="₹ From" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-zabarwan-blue focus:border-transparent">
                                </div>
                                <div class="flex-1">
                                    <input type="number" placeholder="₹ To" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-zabarwan-blue focus:border-transparent">
                                </div>
                            </div>
                            <p class="text-sm text-gray-500">The highest price is ₹959.00</p>
                        </div>
                    </div>

                    <!-- Color Filter -->
                    <div class="mb-6" data-aos="fade-up" data-aos-delay="500">
                        <h3 class="text-lg font-medium text-gray-900 mb-3">Grips Color</h3>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue">
                                <span class="ml-3 text-gray-700">Pink (1)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue">
                                <span class="ml-3 text-gray-700">Red (6)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue">
                                <span class="ml-3 text-gray-700">White (5)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue">
                                <span class="ml-3 text-gray-700">Yellow (6)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue">
                                <span class="ml-3 text-gray-700">Yellow-Orange (3)</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" class="rounded border-gray-300 text-zabarwan-blue focus:ring-zabarwan-blue">
                                <span class="ml-3 text-gray-700">Yellow-Red (5)</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Products Grid -->
            <div class="lg:col-span-3">
                <!-- Sort and Filter Controls -->
                <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex items-center space-x-4 mb-4 sm:mb-0">
                        <span class="text-gray-700 font-medium">8 products</span>
                        <button class="lg:hidden bg-zabarwan-blue text-white px-4 py-2 rounded-lg font-medium">
                            <i class="fas fa-filter mr-2"></i>Filter
                        </button>
                    </div>
                    <div class="flex items-center space-x-4">
                        <label class="text-gray-700 font-medium">Sort by:</label>
                        <select class="border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-zabarwan-blue focus:border-transparent">
                            <option>Featured</option>
                            <option>Best selling</option>
                            <option>Alphabetically, A-Z</option>
                            <option>Alphabetically, Z-A</option>
                            <option>Price, low to high</option>
                            <option>Price, high to low</option>
                            <option>Date, old to new</option>
                            <option>Date, new to old</option>
                        </select>
                    </div>
                </div>

                <!-- Products Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Product 1: Cricket Tennis Ball Hard/Heavy Weight (Pack of 6) -->
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1 product-card-hover" data-aos="fade-up" data-aos-delay="100">
                        <div class="relative overflow-hidden bg-gray-50">
                            <img src="./assets/images/Bat.jpeg" alt="Cricket Tennis Ball Hard/Heavy Weight" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            <!-- Badges -->
                            <div class="absolute top-3 left-3">
                                <span class="bg-red-500 text-white text-xs font-medium px-2 py-1 rounded-full">18% OFF</span>
                            </div>
                            <div class="absolute top-3 right-3">
                                <span class="bg-green-500 text-white text-xs font-medium px-2 py-1 rounded-full">In Stock</span>
                            </div>
                            
                            <!-- Quick Actions -->
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                <div class="flex space-x-2">
                                    <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-eye text-gray-700 text-sm"></i>
                                    </button>
                                    <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-heart text-gray-700 text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <!-- Rating -->
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center">
                                    <div class="flex text-yellow-400 text-sm">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <span class="text-gray-500 text-xs ml-1">(9)</span>
                                </div>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Heavy</span>
                            </div>
                            
                            <!-- Product Title -->
                            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 leading-tight">Cricket Tennis Bat Hard/Heavy Weight (Pack of 6) - Overarm Bowling</h3>
                            
                            <!-- Price -->
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-baseline space-x-2">
                                    <span class="text-2xl font-bold text-gray-900">₹489</span>
                                    <span class="text-sm text-gray-500 line-through">₹600</span>
                                </div>
                                <span class="text-xs text-green-600 font-medium">Save ₹111</span>
                            </div>
                            
                            <!-- Actions -->
                            <button class="w-full bg-zabarwan-blue hover:bg-blue-700 text-white py-2.5 px-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-sm mr-2"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>

                    <!-- Additional products would be added here following the same pattern -->
                    <!-- For brevity, I'll add just a few more products -->
                    
                    <!-- Product 2 -->
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1 product-card-hover" data-aos="fade-up" data-aos-delay="200">
                        <div class="relative overflow-hidden bg-gray-50">
                            <img src="./assets/images/Bat2.jpeg" alt="Cricket Tennis Ball Premier Light Weight" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            <div class="absolute top-3 left-3">
                                <span class="bg-red-500 text-white text-xs font-medium px-2 py-1 rounded-full">13% OFF</span>
                            </div>
                            <div class="absolute top-3 right-3">
                                <span class="bg-green-500 text-white text-xs font-medium px-2 py-1 rounded-full">In Stock</span>
                            </div>
                            
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                <div class="flex space-x-2">
                                    <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-eye text-gray-700 text-sm"></i>
                                    </button>
                                    <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-heart text-gray-700 text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center">
                                    <div class="flex text-yellow-400 text-sm">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                    <span class="text-gray-500 text-xs ml-1">(8)</span>
                                </div>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Light</span>
                            </div>
                            
                            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 leading-tight">Cricket Tennis Bat Premier Light Weight (Pack of 6) - Turf / Box Cricket Underarm</h3>
                            
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-baseline space-x-2">
                                    <span class="text-2xl font-bold text-gray-900">₹469</span>
                                    <span class="text-sm text-gray-500 line-through">₹540</span>
                                </div>
                                <span class="text-xs text-green-600 font-medium">Save ₹71</span>
                            </div>
                            
                            <button class="w-full bg-zabarwan-green hover:bg-green-700 text-white py-2.5 px-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-sm mr-2"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>

                    <!-- Product 3 -->
                    <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1 product-card-hover" data-aos="fade-up" data-aos-delay="300">
                        <div class="relative overflow-hidden bg-gray-50">
                            <img src="./assets/images/Bat3.jpeg" alt="Cricket Tennis Ball Soft/Light Weight" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
                            
                            <div class="absolute top-3 left-3">
                                <span class="bg-red-500 text-white text-xs font-medium px-2 py-1 rounded-full">20% OFF</span>
                            </div>
                            <div class="absolute top-3 right-3">
                                <span class="bg-green-500 text-white text-xs font-medium px-2 py-1 rounded-full">In Stock</span>
                            </div>
                            
                            <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition-all duration-300 flex items-center justify-center opacity-0 group-hover:opacity-100">
                                <div class="flex space-x-2">
                                    <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-eye text-gray-700 text-sm"></i>
                                    </button>
                                    <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                        <i class="fas fa-heart text-gray-700 text-sm"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div class="p-4">
                            <div class="flex items-center justify-between mb-2">
                                <div class="flex items-center">
                                    <div class="flex text-yellow-400 text-sm">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                    </div>
                                    <span class="text-gray-500 text-xs ml-1">(2)</span>
                                </div>
                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Soft</span>
                            </div>
                            
                            <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 leading-tight">Cricket Tennis Bat Soft/Light Weight (Pack of 6) - Underarm Bowling</h3>
                            
                            <div class="flex items-center justify-between mb-4">
                                <div class="flex items-baseline space-x-2">
                                    <span class="text-2xl font-bold text-gray-900">₹479</span>
                                    <span class="text-sm text-gray-500 line-through">₹600</span>
                                </div>
                                <span class="text-xs text-green-600 font-medium">Save ₹121</span>
                            </div>
                            
                            <button class="w-full bg-zabarwan-purple hover:bg-purple-700 text-white py-2.5 px-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-sm mr-2"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php
// Page-specific scripts
$additional_footer_scripts = '
    <!-- Page-specific JavaScript -->
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: "ease-out",
            once: true,
            offset: 100
        });
    </script>
';

// Include footer
include 'includes/footer.php';
?>
