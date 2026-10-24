<?php
// Page-specific variables
$page_title = "Zabarwan Sports - Premium Sports Equipment | Cricket Balls, Badminton, Swimming & More";
$page_description = "Shop premium quality sports equipment at Zabarwan Sports. Cricket tennis bats, badminton rackets, swimming gear, yoga mats and more. Perfect bounce, ideal grip, unparalleled control.";

// Include header
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section id="home" class="relative min-h-screen flex items-center justify-center hero-gradient overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0 bg-grid-pattern"></div>
        </div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
        <div>
    <!-- Main Headline -->
    <h1 style="margin-top:-160px" 
        class="text-5xl md:text-7xl font-bold mb-6 leading-tight font-montserrat" 
        data-aos="fade-up" data-aos-delay="300">
        Buy Premium Cricket Bats
        <br>
        <span class="bg-gradient-to-r from-yellow-300 to-orange-300 bg-clip-text text-transparent">
            Perfect Grip & Great Balance
        </span>
    </h1>
    
    <!-- Subtitle -->
    <p class="text-xl md:text-2xl font-light mb-12 max-w-4xl mx-auto leading-relaxed opacity-90 font-roboto" 
       data-aos="fade-up" data-aos-delay="500">
        Shop high-quality Cricket Bats online. 
        Enjoy superior grip, long-lasting performance, and the ultimate balance for every match.
    </p>
    
    <!-- CTA Buttons -->
    <div class="flex flex-col sm:flex-row items-center justify-center gap-4 mt-72" 
         data-aos="fade-up" data-aos-delay="700">
        <button class="bg-white text-gray-900 hover:bg-gray-100 px-8 py-4 rounded-full font-semibold text-lg transition-all duration-200 transform hover:scale-105 shadow-xl">
            <i class="fas fa-shopping-cart mr-2"></i>Buy Now!
        </button>
        <a href="shop.php" class="border-2 border-white/50 text-white hover:bg-white/10 px-8 py-4 rounded-full font-semibold text-lg transition-all duration-200 glass-effect">
            <i class="fas fa-play mr-2"></i>View Products
        </a>
    </div>
</div>
            <!-- Floating Elements -->
            <div class="absolute top-20 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl animate-pulse"></div>
            <div class="absolute bottom-20 right-10 w-32 h-32 bg-yellow-300/20 rounded-full blur-xl animate-pulse delay-1000"></div>
            <div class="absolute top-1/2 right-20 w-16 h-16 bg-orange-300/20 rounded-full blur-xl animate-pulse delay-500"></div>
        </div>
    </section>

    <!-- Featured Products Section -->
    <section id="products" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Section Header -->
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 mb-4 font-montserrat" data-aos="fade-up" data-aos-duration="800">
                    Featured Products
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto font-roboto" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                    Play with our premium quality cricket bats that give the perfect bounce, ideal grip, and unparalleled control.
                </p>
            </div>
            
            <!-- Products Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6">
                <!-- Product 1 -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="100" data-aos-duration="600">
                    <!-- Product Image -->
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
                                <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-share-alt text-gray-700 text-sm"></i>
                                </button>
                            </div>
                        </div>
                        
                    </div>
                    
                    <!-- Product Info -->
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
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 leading-tight">Cricket Tennis Bat Hard/Heavy Weight</h3>
                        
                        <!-- Price -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-baseline space-x-2">
                                <span class="text-2xl font-bold text-gray-900">₹489</span>
                                <span class="text-sm text-gray-500 line-through">₹600</span>
                            </div>
                            <span class="text-xs text-green-600 font-medium">Save ₹111</span>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex space-x-2">
                            <button class="flex-1 bg-zabarwan-blue hover:bg-blue-700 text-white py-2.5 px-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-sm mr-2"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 2 -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="200" data-aos-duration="600">
                    <!-- Product Image -->
                    <div class="relative overflow-hidden bg-gray-50">
                        <img src="./assets/images/Bat2.jpeg" alt="Cricket Tennis Ball Premier Light Weight" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
                        
                        <!-- Badges -->
                        <div class="absolute top-3 left-3">
                            <span class="bg-red-500 text-white text-xs font-medium px-2 py-1 rounded-full">13% OFF</span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span class="bg-orange-500 text-white text-xs font-medium px-2 py-1 rounded-full">Low Stock</span>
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
                                <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-share-alt text-gray-700 text-sm"></i>
                                </button>
                            </div>
                        </div>
                        
                    </div>
                    
                    <!-- Product Info -->
                    <div class="p-4">
                        <!-- Rating -->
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
                        
                        <!-- Product Title -->
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 leading-tight">Cricket Tennis Bat Premier Light Weight</h3>
                        
                        <!-- Price -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-baseline space-x-2">
                                <span class="text-2xl font-bold text-gray-900">₹469</span>
                                <span class="text-sm text-gray-500 line-through">₹540</span>
                            </div>
                            <span class="text-xs text-green-600 font-medium">Save ₹71</span>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex space-x-2">
                            <button class="flex-1 bg-zabarwan-green hover:bg-green-700 text-white py-2.5 px-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-sm mr-2"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 3 -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="300" data-aos-duration="600">
                    <!-- Product Image -->
                    <div class="relative overflow-hidden bg-gray-50">
                        <img src="./assets/images/Bat3.jpeg" alt="Cricket Rubber Ball (Pack of 12)" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
                        
                        <!-- Badges -->
                        <div class="absolute top-3 left-3">
                            <span class="bg-red-500 text-white text-xs font-medium px-2 py-1 rounded-full">24% OFF</span>
                        </div>
                        <div class="absolute top-3 right-3">
                            <span class="bg-blue-500 text-white text-xs font-medium px-2 py-1 rounded-full">Pack of 12</span>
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
                                <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-share-alt text-gray-700 text-sm"></i>
                                </button>
                            </div>
                        </div>
                        
                    </div>
                    
                    <!-- Product Info -->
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
                                <span class="text-gray-500 text-xs ml-1">(6)</span>
                            </div>
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Rubber</span>
                        </div>
                        
                        <!-- Product Title -->
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 leading-tight">Cricket Rubber Bat (Pack of 12)</h3>
                        
                        <!-- Price -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-baseline space-x-2">
                                <span class="text-2xl font-bold text-gray-900">₹409</span>
                                <span class="text-sm text-gray-500 line-through">₹540</span>
                            </div>
                            <span class="text-xs text-green-600 font-medium">Save ₹131</span>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex space-x-2">
                            <button class="flex-1 bg-zabarwan-orange hover:bg-orange-700 text-white py-2.5 px-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-sm mr-2"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
                
                <!-- Product 4 -->
                <div class="bg-white rounded-2xl shadow-sm hover:shadow-xl border border-gray-100 overflow-hidden group transition-all duration-300 hover:-translate-y-1" data-aos="fade-up" data-aos-delay="400" data-aos-duration="600">
                    <!-- Product Image -->
                    <div class="relative overflow-hidden bg-gray-50">
                        <img src="./assets/images/Bat.jpeg" alt="Cricket Tennis Ball Soft/Light Weight" class="w-full h-64 object-cover group-hover:scale-105 transition-transform duration-500">
                        
                        <!-- Badges -->
                        <div class="absolute top-3 left-3">
                            <span class="bg-red-500 text-white text-xs font-medium px-2 py-1 rounded-full">20% OFF</span>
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
                                <button class="w-10 h-10 flex items-center justify-center bg-white rounded-full shadow-lg hover:bg-gray-50 transition-colors">
                                    <i class="fas fa-share-alt text-gray-700 text-sm"></i>
                                </button>
                            </div>
                        </div>
                        
                    </div>
                    
                    <!-- Product Info -->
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
                                <span class="text-gray-500 text-xs ml-1">(2)</span>
                            </div>
                            <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">Soft</span>
                        </div>
                        
                        <!-- Product Title -->
                        <h3 class="text-lg font-semibold text-gray-900 mb-2 line-clamp-2 leading-tight">Cricket Tennis Bat Soft/Light Weight</h3>
                        
                        <!-- Price -->
                        <div class="flex items-center justify-between mb-4">
                            <div class="flex items-baseline space-x-2">
                                <span class="text-2xl font-bold text-gray-900">₹479</span>
                                <span class="text-sm text-gray-500 line-through">₹600</span>
                            </div>
                            <span class="text-xs text-green-600 font-medium">Save ₹121</span>
                        </div>
                        
                        <!-- Actions -->
                        <div class="flex space-x-2">
                            <button class="flex-1 bg-zabarwan-purple hover:bg-purple-700 text-white py-2.5 px-4 rounded-lg font-medium transition-colors duration-200 flex items-center justify-center">
                                <i class="fas fa-shopping-cart text-sm mr-2"></i>
                                Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="text-center mt-12" data-aos="fade-up" data-aos-delay="500" data-aos-duration="600">
                <a href="shop.php" class="bg-gray-900 hover:bg-gray-800 text-white px-8 py-4 rounded-full font-medium text-lg transition-colors duration-200">
                    View All Products
                </a>
            </div>
        </div>
    </section>

    <!-- Product Categories Section -->
    <section id="categories" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 mb-4 font-montserrat" data-aos="fade-up" data-aos-duration="800">
                    Shop by Bat Category
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto font-roboto" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                    Discover premium cricket bats crafted from the finest wood materials for every playing style
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                <!-- English Willow Bats -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group cursor-pointer hover:-translate-y-2" data-aos="flip-left" data-aos-delay="100" data-aos-duration="800">
                    <!-- Category Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="./assets/images/categories/english-willow.jpg" alt="English willow cricket bats" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/50 to-transparent"></div>
                        <!-- Category Badge -->
                        <div class="absolute top-4 right-4">
                            <span class="bg-black/50 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full">
                                15+ Products
                            </span>
                        </div>
                        <!-- Premium Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-yellow-400 text-gray-900 text-xs font-semibold px-2 py-1 rounded-full">
                                👑 Premium
                            </span>
                        </div>
                    </div>
                    
                    <!-- Category Info -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-2xl font-bold text-gray-900">English Willow</h3>
                            <div class="text-sm text-gray-500">
                                From ₹8,999
                            </div>
                        </div>
                        
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            Premium English Willow bats for professional players. Superior grain quality and exceptional performance.
                        </p>
                        
                        <!-- Popular Products -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Grade 1</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Grade 2</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Professional</span>
                        </div>
                        
                        <!-- Shop Button -->
                        <button class="w-full bg-zabarwan-blue hover:bg-blue-700 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center group-hover:shadow-lg">
                            <i class="fas fa-shopping-bag mr-2"></i>
                            Shop English Willow
                        </button>
                    </div>
                </div>
                
                <!-- Kashmir Willow Bats -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group cursor-pointer hover:-translate-y-2" data-aos="flip-left" data-aos-delay="200" data-aos-duration="800">
                    <!-- Category Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="./assets/images/categories/kashmir-willow.jpg" alt="Kashmir willow cricket bats on grass" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/50 to-transparent"></div>
                        <!-- Category Badge -->
                        <div class="absolute top-4 right-4">
                            <span class="bg-black/50 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full">
                                25+ Products
                            </span>
                        </div>
                        <!-- Popular Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-orange-400 text-white text-xs font-semibold px-2 py-1 rounded-full">
                                🔥 Popular
                            </span>
                        </div>
                    </div>
                    
                    <!-- Category Info -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-2xl font-bold text-gray-900">Kashmir Willow</h3>
                            <div class="text-sm text-gray-500">
                                From ₹1,299
                            </div>
                        </div>
                        
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            High-quality Kashmir Willow bats offering excellent value for money. Perfect for club and recreational play.
                        </p>
                        
                        <!-- Popular Products -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Club Grade</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Tournament</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Practice</span>
                        </div>
                        
                        <!-- Shop Button -->
                        <button class="w-full bg-zabarwan-green hover:bg-green-700 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center group-hover:shadow-lg">
                            <i class="fas fa-shopping-bag mr-2"></i>
                            Shop Kashmir Willow
                        </button>
                    </div>
                </div>
                
                <!-- Tennis Bats -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group cursor-pointer hover:-translate-y-2" data-aos="flip-left" data-aos-delay="300" data-aos-duration="800">
                    <!-- Category Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="./assets/images/categories/tennis-bats.jpg" alt="Tennis cricket bat on a playing field" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/50 to-transparent"></div>
                        <!-- Category Badge -->
                        <div class="absolute top-4 right-4">
                            <span class="bg-black/50 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full">
                                20+ Products
                            </span>
                        </div>
                        <!-- Bestseller Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-red-500 text-white text-xs font-semibold px-2 py-1 rounded-full">
                                ⭐ Bestseller
                            </span>
                        </div>
                    </div>
                    
                    <!-- Category Info -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-2xl font-bold text-gray-900">Tennis Bats</h3>
                            <div class="text-sm text-gray-500">
                                From ₹409
                            </div>
                        </div>
                        
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            Lightweight tennis bats perfect for casual games and practice sessions. Durable and affordable.
                        </p>
                        
                        <!-- Popular Products -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Light Weight</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Heavy Weight</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Rubber Grip</span>
                        </div>
                        
                        <!-- Shop Button -->
                        <button class="w-full bg-zabarwan-orange hover:bg-orange-700 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center group-hover:shadow-lg">
                            <i class="fas fa-shopping-bag mr-2"></i>
                            Shop Tennis Bats
                        </button>
                    </div>
                </div>
                
                <!-- Poplar Willow Bats -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group cursor-pointer hover:-translate-y-2" data-aos="flip-right" data-aos-delay="100" data-aos-duration="800">
                    <!-- Category Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="./assets/images/categories/poplar-willow.jpg" alt="Poplar willow cricket bat faces" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/50 to-transparent"></div>
                        <!-- Category Badge -->
                        <div class="absolute top-4 right-4">
                            <span class="bg-black/50 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full">
                                12+ Products
                            </span>
                        </div>
                        <!-- Value Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-green-500 text-white text-xs font-semibold px-2 py-1 rounded-full">
                                💰 Value
                            </span>
                        </div>
                    </div>
                    
                    <!-- Category Info -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-2xl font-bold text-gray-900">Poplar Willow</h3>
                            <div class="text-sm text-gray-500">
                                From ₹799
                            </div>
                        </div>
                        
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            Budget-friendly Poplar Willow bats ideal for beginners and practice sessions. Great value for money.
                        </p>
                        
                        <!-- Popular Products -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Beginner</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Practice</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Youth</span>
                        </div>
                        
                        <!-- Shop Button -->
                        <button class="w-full bg-zabarwan-purple hover:bg-purple-700 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center group-hover:shadow-lg">
                            <i class="fas fa-shopping-bag mr-2"></i>
                            Shop Poplar Willow
                        </button>
                    </div>
                </div>
                
                <!-- Junior/Kids Bats -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group cursor-pointer hover:-translate-y-2" data-aos="flip-right" data-aos-delay="200" data-aos-duration="800">
                    <!-- Category Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="./assets/images/categories/junior-bats.jpg" alt="Lightweight junior cricket bat" class="h-full w-full object-cover object-[center_22%] transition-transform duration-700 group-hover:scale-105">
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/50 to-transparent"></div>
                        <!-- Category Badge -->
                        <div class="absolute top-4 right-4">
                            <span class="bg-black/50 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full">
                                18+ Products
                            </span>
                        </div>
                        <!-- Kids Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-yellow-400 text-gray-900 text-xs font-semibold px-2 py-1 rounded-full">
                                👶 Kids
                            </span>
                        </div>
                    </div>
                    
                    <!-- Category Info -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-2xl font-bold text-gray-900">Junior Bats</h3>
                            <div class="text-sm text-gray-500">
                                From ₹599
                            </div>
                        </div>
                        
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            Specially designed lightweight bats for young cricketers. Perfect size and weight for kids and juniors.
                        </p>
                        
                        <!-- Popular Products -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Size 1-6</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Lightweight</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Colorful</span>
                        </div>
                        
                        <!-- Shop Button -->
                        <button class="w-full bg-pink-500 hover:bg-pink-600 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center group-hover:shadow-lg">
                            <i class="fas fa-shopping-bag mr-2"></i>
                            Shop Junior Bats
                        </button>
                    </div>
                </div>
                
                <!-- Custom/Signature Bats -->
                <div class="bg-white rounded-2xl overflow-hidden shadow-lg hover:shadow-2xl transition-all duration-300 group cursor-pointer hover:-translate-y-2" data-aos="flip-right" data-aos-delay="300" data-aos-duration="800">
                    <!-- Category Image -->
                    <div class="relative h-64 overflow-hidden">
                        <img src="./assets/images/categories/custom-bats.jpg" alt="Custom drilled cricket bat" class="h-full w-full object-cover transition-transform duration-700 group-hover:scale-105">
                        <div class="pointer-events-none absolute inset-x-0 top-0 h-24 bg-gradient-to-b from-black/50 to-transparent"></div>
                        <!-- Category Badge -->
                        <div class="absolute top-4 right-4">
                            <span class="bg-black/50 backdrop-blur-sm text-white text-xs font-semibold px-3 py-1 rounded-full">
                                8+ Products
                            </span>
                        </div>
                        <!-- Exclusive Badge -->
                        <div class="absolute top-4 left-4">
                            <span class="bg-purple-500 text-white text-xs font-semibold px-2 py-1 rounded-full">
                                ✨ Exclusive
                            </span>
                        </div>
                    </div>
                    
                    <!-- Category Info -->
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-3">
                            <h3 class="text-2xl font-bold text-gray-900">Custom Bats</h3>
                            <div class="text-sm text-gray-500">
                                From ₹2,999
                            </div>
                        </div>
                        
                        <p class="text-gray-600 mb-4 text-sm leading-relaxed">
                            Personalized and signature series bats with custom engravings and professional player endorsements.
                        </p>
                        
                        <!-- Popular Products -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Personalized</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Signature</span>
                            <span class="bg-gray-100 text-gray-700 text-xs px-2 py-1 rounded-full">Limited Edition</span>
                        </div>
                        
                        <!-- Shop Button -->
                        <button class="w-full bg-gray-700 hover:bg-gray-800 text-white py-3 px-4 rounded-xl font-semibold transition-all duration-200 flex items-center justify-center group-hover:shadow-lg">
                            <i class="fas fa-shopping-bag mr-2"></i>
                            Shop Custom Bats
                        </button>
                    </div>
                </div>
            </div>
            
            <!-- View All Categories -->
            <div class="text-center mt-12" data-aos="zoom-in" data-aos-delay="400" data-aos-duration="600">
                <button class="bg-gradient-to-r from-zabarwan-blue to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white px-10 py-4 rounded-full font-semibold text-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                    <i class="fas fa-th-large mr-2"></i>
                    Browse All Bat Categories
                </button>
            </div>
        </div>
    </section>

    <!-- Customer Reviews Section -->
    <section id="testimonials" class="py-20 bg-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 mb-4 font-montserrat" data-aos="fade-up" data-aos-duration="800">
                    What Our Customers Say
                </h2>
                <p class="text-xl text-gray-600 font-roboto" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">Let customers speak for us</p>
                <div class="flex items-center justify-center mt-4" data-aos="zoom-in" data-aos-delay="400" data-aos-duration="600">
                    <div class="flex text-yellow-400 text-2xl">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                    </div>
                    <span class="text-gray-600 text-lg ml-3">from 34 reviews</span>
                </div>
            </div>
            
            <div class="owl-carousel owl-theme testimonials-carousel">
                <!-- Review 1 -->
                <div class="item">
                    <div class="bg-white rounded-2xl p-6 shadow-lg mx-2">
                        <div class="flex text-yellow-400 mb-4">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Quality</h4>
                        <p class="text-gray-600 mb-4">We loved the bat and the quality</p>
                        <div class="text-sm text-gray-500">
                            <div class="font-medium">Prabhu Velusamy</div>
                            <div>Cricket Tennis Bat Hard/Heavy Weight</div>
                            <div>08/10/2025</div>
                        </div>
                    </div>
                </div>
                
                <!-- Review 2 -->
                <div class="item">
                    <div class="bg-white rounded-2xl p-6 shadow-lg mx-2">
                        <div class="flex text-yellow-400 mb-4">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Excellent</h4>
                        <p class="text-gray-600 mb-4">Best Quality</p>
                        <div class="text-sm text-gray-500">
                            <div class="font-medium">Tabish Zia</div>
                            <div>Cricket Rubber Bat (Pack of 12)</div>
                            <div>06/19/2025</div>
                        </div>
                    </div>
                </div>
                
                <!-- Review 3 -->
                <div class="item">
                    <div class="bg-white rounded-2xl p-6 shadow-lg mx-2">
                        <div class="flex text-yellow-400 mb-4">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Bat quality is superb</h4>
                        <p class="text-gray-600 mb-4">Bat quality is good, bounce is on the higher side. Perfect for night turf matches.</p>
                        <div class="text-sm text-gray-500">
                            <div class="font-medium">Shanawaz Shaikh</div>
                            <div>Cricket Tennis Bat Premier Light Weight</div>
                            <div>06/15/2025</div>
                        </div>
                    </div>
                </div>
                
                <!-- Review 4 -->
                <div class="item">
                    <div class="bg-white rounded-2xl p-6 shadow-lg mx-2">
                        <div class="flex text-yellow-400 mb-4">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Best Bats</h4>
                        <p class="text-gray-600 mb-4">The bat quality is really awesome. The bounce is there. Great product overall.</p>
                        <div class="text-sm text-gray-500">
                            <div class="font-medium">ANUSHKA JAHAGIRDAR</div>
                            <div>Cricket Tennis Bat Hard/Heavy Weight</div>
                            <div>03/14/2025</div>
                        </div>
                    </div>
                </div>
                
                <!-- Review 5 -->
                <div class="item">
                    <div class="bg-white rounded-2xl p-6 shadow-lg mx-2">
                        <div class="flex text-yellow-400 mb-4">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">Good</h4>
                        <p class="text-gray-600 mb-4">The bat dries quickly if it goes in water. Very useful for rainy season play.</p>
                        <div class="text-sm text-gray-500">
                            <div class="font-medium">Shreyansh</div>
                            <div>Cricket Rubber Bat (Pack of 12)</div>
                            <div>06/01/2025</div>
                        </div>
                    </div>
                </div>
                
                <!-- Review 6 -->
                <div class="item">
                    <div class="bg-white rounded-2xl p-6 shadow-lg mx-2">
                        <div class="flex text-yellow-400 mb-4">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <h4 class="font-semibold text-gray-900 mb-2">BRAND IS ALWAYS BRAND 💸</h4>
                        <p class="text-gray-600 mb-4">The best bats</p>
                        <div class="text-sm text-gray-500">
                            <div class="font-medium">Naufil Patel</div>
                            <div>Cricket Tennis Bat Hard/Heavy Weight</div>
                            <div>03/15/2025</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Product Comparison Section -->
    <section id="comparison" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 mb-4 font-montserrat" data-aos="fade-up" data-aos-duration="800">
                    Zabarwan vs Competition
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto font-roboto" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                    See how our premium cricket bats compare with other brands in the market
                </p>
            </div>
            
            <div class="bg-gray-50 rounded-3xl p-8 md:p-12" data-aos="fade-up" data-aos-delay="300" data-aos-duration="800">
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b-2 border-gray-200">
                                <th class="pb-4 text-lg font-semibold text-gray-900">Features</th>
                                <th class="pb-4 text-lg font-semibold text-zabarwan-blue text-center">Zabarwan</th>
                                <th class="pb-4 text-lg font-semibold text-gray-600 text-center">Guru Lazer</th>
                            </tr>
                        </thead>
                        <tbody class="space-y-4">
                            <tr class="border-b border-gray-200">
                                <td class="py-4 font-medium text-gray-900">Hardness & Durability</td>
                                <td class="py-4 text-center text-green-600"><i class="fas fa-check-circle"></i> Balanced & Durable</td>
                                <td class="py-4 text-center text-gray-600">Harder but Tough on Bat</td>
                            </tr>
                            <tr class="border-b border-gray-200">
                                <td class="py-4 font-medium text-gray-900">Weight & Bounce</td>
                                <td class="py-4 text-center text-green-600"><i class="fas fa-check-circle"></i> Perfect Balance</td>
                                <td class="py-4 text-center text-gray-600">Heavy & Extra Bouncy</td>
                            </tr>
                            <tr class="border-b border-gray-200">
                                <td class="py-4 font-medium text-gray-900">Batting Experience</td>
                                <td class="py-4 text-center text-green-600"><i class="fas fa-check-circle"></i> Excellent Timing</td>
                                <td class="py-4 text-center text-gray-600">Requires Extra Power</td>
                            </tr>
                            <tr class="border-b border-gray-200">
                                <td class="py-4 font-medium text-gray-900">Best For</td>
                                <td class="py-4 text-center text-green-600"><i class="fas fa-check-circle"></i> All Players</td>
                                <td class="py-4 text-center text-gray-600">Power Hitters Only</td>
                            </tr>
                            <tr>
                                <td class="py-4 font-medium text-gray-900">Price Range</td>
                                <td class="py-4 text-center text-green-600"><i class="fas fa-check-circle"></i> ₹409 - ₹489</td>
                                <td class="py-4 text-center text-gray-600">₹500 - ₹600</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="bg-gray-50 py-16 sm:py-20" aria-labelledby="newsletter-heading">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="relative overflow-hidden rounded-3xl bg-zabarwan-blue text-white shadow-xl">
                <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-white/10"></div>
                <div class="pointer-events-none absolute -bottom-16 -left-12 h-48 w-48 rounded-full bg-white/5"></div>

                <div class="relative grid gap-10 px-6 py-12 sm:px-10 lg:grid-cols-2 lg:items-center lg:gap-16 lg:px-14 lg:py-16">
                    <div>
                        <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-blue-100">Newsletter</p>
                        <h2 id="newsletter-heading" class="font-montserrat text-3xl font-semibold sm:text-4xl">
                            Stay Updated
                        </h2>
                        <p class="mt-3 max-w-md font-roboto text-base leading-relaxed text-blue-50 sm:text-lg">
                            New bats, restocks, and sales. One short email, only when there is something worth opening.
                        </p>
                        <ul class="mt-6 space-y-3 text-sm text-blue-50">
                            <li class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15">
                                    <i class="fas fa-tag text-xs"></i>
                                </span>
                                Early notice of discounts
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15">
                                    <i class="fas fa-box-open text-xs"></i>
                                </span>
                                First look at new arrivals
                            </li>
                            <li class="flex items-center gap-3">
                                <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-white/15">
                                    <i class="fas fa-shield-alt text-xs"></i>
                                </span>
                                No spam, unsubscribe anytime
                            </li>
                        </ul>
                    </div>

                    <div>
                        <label for="newsletter-email" class="mb-2 block text-sm font-medium text-blue-50">Email address</label>
                        <div class="flex flex-col gap-3 sm:flex-row">
                            <input
                                id="newsletter-email"
                                type="email"
                                name="email"
                                autocomplete="email"
                                inputmode="email"
                                placeholder="you@email.com"
                                aria-describedby="newsletter-note"
                                class="min-w-0 flex-1 rounded-full border border-transparent bg-white px-5 py-3.5 text-gray-900 placeholder-gray-400 shadow-sm focus:outline-none focus:ring-2 focus:ring-white"
                            >
                            <button type="button" class="shrink-0 rounded-full bg-gray-900 px-7 py-3.5 font-semibold text-white transition-colors duration-200 hover:bg-gray-800 disabled:cursor-not-allowed disabled:opacity-70">
                                Subscribe
                            </button>
                        </div>
                        <p id="newsletter-note" class="mt-3 text-xs leading-relaxed text-blue-100">
                            Join the list for product news and offers. We never share your email.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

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

        // Initialize testimonials carousel
        $(document).ready(function(){
            $(".testimonials-carousel").owlCarousel({
                loop: true,
                margin: 20,
                nav: true,
                dots: true,
                autoplay: true,
                autoplayTimeout: 5000,
                autoplayHoverPause: true,
                navText: [
                    "<i class=\"fas fa-chevron-left\"></i>",
                    "<i class=\"fas fa-chevron-right\"></i>"
                ],
                responsive: {
                    0: {
                        items: 1
                    },
                    768: {
                        items: 2
                    },
                    1024: {
                        items: 3
                    }
                }
            });
        });
    </script>
';

// Include footer
include 'includes/footer.php';
?>
