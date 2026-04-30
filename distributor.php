<?php
// Page-specific variables
$page_title = "Become a Distributor / Dealer - Zabarwan Sports | Premium Sports Equipment Partnership";
$page_description = "Partner with Zabarwan Sports as a distributor or dealer. Sell our premium sports equipment in your store or online. Join our growing network of partners across India.";

// Additional head content for Choices.js
$additional_head_content = '
    <!-- Choices.js CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js@10.2.0/public/assets/styles/choices.min.css">
    
    <!-- Custom Styles for Choices.js -->
    <style>
        .choices {
            margin-bottom: 0;
        }
        
        .choices__inner {
            background-color: #ffffff;
            border: 1px solid #d1d5db;
            border-radius: 12px;
            font-size: 16px;
            min-height: 48px;
            padding: 8px 12px;
            transition: all 0.2s ease;
        }
        
        .choices__inner:focus-within {
            border-color: #059669;
            box-shadow: 0 0 0 2px rgba(5, 150, 105, 0.1);
        }
        
        .choices__list--multiple .choices__item {
            background-color: #059669;
            border: 1px solid #059669;
            border-radius: 8px;
            color: #ffffff;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 4px;
            margin-right: 4px;
            padding: 6px 12px;
            transition: all 0.2s ease;
        }
        
        .choices__list--multiple .choices__item.choices__item--selectable {
            background-color: #059669;
        }
        
        .choices__list--multiple .choices__item:hover {
            background-color: #047857;
            border-color: #047857;
        }
        
        .choices__button {
            background-image: none;
            border-left: 1px solid rgba(255, 255, 255, 0.3);
            color: #ffffff;
            font-size: 16px;
            font-weight: bold;
            margin-left: 8px;
            padding: 0 8px;
        }
        
        .choices__button:hover {
            color: #f3f4f6;
        }
        
        .choices__list--dropdown {
            border: 1px solid #d1d5db;
            border-radius: 8px;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
            margin-top: 4px;
        }
        
        .choices__list--dropdown .choices__item--selectable {
            padding: 12px 16px;
            transition: all 0.2s ease;
        }
        
        .choices__list--dropdown .choices__item--selectable:hover {
            background-color: #f0fdf4;
            color: #059669;
        }
        
        .choices__list--dropdown .choices__item--selectable.is-highlighted {
            background-color: #059669;
        }
        
        .choices__input {
            background-color: transparent;
            font-size: 16px;
            margin-bottom: 0;
            padding: 4px 0;
        }
        
        .choices__input:focus {
            outline: none;
        }
        
        .choices__placeholder {
            color: #9ca3af;
            opacity: 1;
        }
        
        .choices[data-type*="select-multiple"] .choices__button {
            background-image: url("data:image/svg+xml,%3csvg xmlns=\'http://www.w3.org/2000/svg\' fill=\'none\' viewBox=\'0 0 24 24\' stroke=\'white\'%3e%3cpath stroke-linecap=\'round\' stroke-linejoin=\'round\' stroke-width=\'2\' d=\'M6 18L18 6M6 6l12 12\'%3e%3c/path%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: center;
            background-size: 12px;
            width: 20px;
            height: 20px;
            text-indent: -9999px;
        }
    </style>
';

// Include header
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-br from-zabarwan-green via-green-600 to-zabarwan-blue overflow-hidden">
        <!-- Background Pattern -->
        <div class="absolute inset-0 opacity-10">
            <div class="absolute inset-0 bg-grid-pattern"></div>
        </div>
        
        <!-- Floating Elements -->
        <div class="absolute top-20 left-10 w-20 h-20 bg-white/10 rounded-full blur-xl animate-pulse"></div>
        <div class="absolute bottom-20 right-10 w-32 h-32 bg-yellow-300/20 rounded-full blur-xl animate-pulse delay-1000"></div>
        <div class="absolute top-1/2 right-20 w-16 h-16 bg-orange-300/20 rounded-full blur-xl animate-pulse delay-500"></div>
        
        <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-white">
            <div class="mb-16">
                <!-- Main Headline -->
                <h1 class="text-5xl md:text-6xl font-bold mb-6 leading-tight font-montserrat" data-aos="fade-up" data-aos-delay="300">
                    Become a Distributor / Dealer
                </h1>
                
                <!-- Subtitle -->
                <p class="text-xl md:text-2xl font-light mb-8 max-w-4xl mx-auto leading-relaxed opacity-90 font-roboto" data-aos="fade-up" data-aos-delay="500">
                    Want to sell our products in your store or online? Fill out the form and let's team up!
                </p>
                
                <!-- Key Benefits -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-5xl mx-auto" data-aos="fade-up" data-aos-delay="700">
                    <div class="glass-effect rounded-2xl p-6 text-center hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-handshake text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Partnership Benefits</h3>
                        <p class="text-white/80">Exclusive pricing and marketing support</p>
                    </div>
                    
                    <div class="glass-effect rounded-2xl p-6 text-center hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-trophy text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Premium Products</h3>
                        <p class="text-white/80">High-quality sports equipment</p>
                    </div>
                    
                    <div class="glass-effect rounded-2xl p-6 text-center hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-chart-line text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Growing Market</h3>
                        <p class="text-white/80">Expanding sports industry in India</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Partnership Application Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Application Form -->
                <div data-aos="fade-right" data-aos-duration="800">
                    <div class="bg-gray-50 rounded-3xl p-8 md:p-12 shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <h2 class="text-3xl md:text-4xl font-semibold text-gray-900 mb-2 font-montserrat">
                            Partnership Application
                        </h2>
                        <p class="text-lg text-gray-600 mb-8 font-roboto">
                            Join our network of successful distributors and dealers across India
                        </p>
                        
                        <form class="space-y-6" id="partnership-form">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="business-name" class="block text-sm font-medium text-gray-700 mb-2">Business Name*</label>
                                    <input 
                                        type="text" 
                                        id="business-name" 
                                        name="business-name" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-green focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                        placeholder="Your business name"
                                        required
                                    >
                                </div>
                                
                                <div>
                                    <label for="contact-person" class="block text-sm font-medium text-gray-700 mb-2">Contact Person*</label>
                                    <input 
                                        type="text" 
                                        id="contact-person" 
                                        name="contact-person" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-green focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                        placeholder="Your full name"
                                        required
                                    >
                                </div>
                            </div>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div>
                                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email*</label>
                                    <input 
                                        type="email" 
                                        id="email" 
                                        name="email" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-green focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                        placeholder="business@example.com"
                                        required
                                    >
                                </div>
                                
                                <div>
                                    <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone Number*</label>
                                    <input 
                                        type="tel" 
                                        id="phone" 
                                        name="phone" 
                                        class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-green focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                        placeholder="+91 XXXXX XXXXX"
                                        required
                                    >
                                </div>
                            </div>
                            
                            <div>
                                <label for="business-type" class="block text-sm font-medium text-gray-700 mb-2">Business Type*</label>
                                <select 
                                    id="business-type" 
                                    name="business-type" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-green focus:border-transparent transition-all duration-200"
                                    required
                                >
                                    <option value="">Select business type</option>
                                    <option value="retail-store">Physical Retail Store</option>
                                    <option value="online-store">Online Store</option>
                                    <option value="both">Both Physical & Online</option>
                                    <option value="distributor">Distributor/Wholesaler</option>
                                    <option value="sports-club">Sports Club/Academy</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="location" class="block text-sm font-medium text-gray-700 mb-2">Business Location*</label>
                                <input 
                                    type="text" 
                                    id="location" 
                                    name="location" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-green focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                    placeholder="City, State"
                                    required
                                >
                            </div>
                            
                            <div>
                                <label for="experience" class="block text-sm font-medium text-gray-700 mb-2">Years in Sports Equipment Business</label>
                                <select 
                                    id="experience" 
                                    name="experience" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-green focus:border-transparent transition-all duration-200"
                                >
                                    <option value="">Select experience</option>
                                    <option value="new">New to business</option>
                                    <option value="1-2">1-2 years</option>
                                    <option value="3-5">3-5 years</option>
                                    <option value="5-10">5-10 years</option>
                                    <option value="10+">10+ years</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="products-interested" class="block text-sm font-medium text-gray-700 mb-2">Products of Interest</label>
                                <select 
                                    id="products-interested" 
                                    name="products[]" 
                                    multiple 
                                    class="w-full"
                                    data-placeholder="Search and select products..."
                                >
                                    <option value="cricket">Cricket</option>
                                    <option value="badminton">Badminton</option>
                                    <option value="swimming">Swimming</option>
                                    <option value="yoga">Yoga</option>
                                    <option value="table-tennis">Table Tennis</option>
                                    <option value="all">All Products</option>
                                </select>
                            </div>
                            
                            <div>
                                <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Additional Information</label>
                                <textarea 
                                    id="message" 
                                    name="message" 
                                    rows="4"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-green focus:border-transparent transition-all duration-200 placeholder-gray-400 resize-vertical"
                                    placeholder="Tell us more about your business, target market, or any specific requirements..."
                                ></textarea>
                            </div>
                            
                            <button 
                                type="submit"
                                class="w-full bg-gradient-to-r from-zabarwan-green to-green-600 hover:from-green-600 hover:to-green-700 text-white py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1"
                            >
                                <i class="fas fa-handshake mr-2"></i>
                                Submit Partnership Application
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Partnership Benefits -->
                <div data-aos="fade-left" data-aos-duration="800">
                    <div class="space-y-8">
                        <!-- Why Partner With Us -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-3xl p-8 shadow-lg">
                            <h3 class="text-2xl font-semibold text-gray-900 mb-6 font-montserrat">Why Partner With Zabarwan Sports?</h3>
                            <div class="space-y-4">
                                <div class="flex items-start space-x-4">
                                    <div class="w-8 h-8 bg-zabarwan-green rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                        <i class="fas fa-check text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Premium Quality Products</h4>
                                        <p class="text-gray-600 text-sm">High-grade sports equipment with excellent customer reviews</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-4">
                                    <div class="w-8 h-8 bg-zabarwan-green rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                        <i class="fas fa-check text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Competitive Pricing</h4>
                                        <p class="text-gray-600 text-sm">Attractive margins for distributors and dealers</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-4">
                                    <div class="w-8 h-8 bg-zabarwan-green rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                        <i class="fas fa-check text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Marketing Support</h4>
                                        <p class="text-gray-600 text-sm">Product images, descriptions, and promotional materials</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-4">
                                    <div class="w-8 h-8 bg-zabarwan-green rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                        <i class="fas fa-check text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Fast Shipping</h4>
                                        <p class="text-gray-600 text-sm">Quick dispatch and reliable delivery across India</p>
                                    </div>
                                </div>
                                
                                <div class="flex items-start space-x-4">
                                    <div class="w-8 h-8 bg-zabarwan-green rounded-full flex items-center justify-center flex-shrink-0 mt-1">
                                        <i class="fas fa-check text-white text-sm"></i>
                                    </div>
                                    <div>
                                        <h4 class="font-semibold text-gray-900">Dedicated Support</h4>
                                        <p class="text-gray-600 text-sm">Personal account manager for partnership success</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Information -->
                        <div class="bg-gradient-to-br from-zabarwan-blue to-blue-600 rounded-3xl p-8 text-white">
                            <h3 class="text-xl font-semibold mb-4 font-montserrat">Get Started Today</h3>
                            <p class="mb-6 opacity-90">Ready to join our growing network of partners?</p>
                            <div class="space-y-3">
                                <a href="tel:+9195419 50517" class="flex items-center">
                                    <i class="fas fa-phone mr-3"></i>
                                    <span>+91 954195 05107</span>
                                </a>
                                <a href="mailto:zabarwansportskashmir@gmail.com" class="flex items-center">
                                    <i class="fas fa-envelope mr-3"></i>
                                    <span>zabarwansportskashmir@gmail.com</span>
                                </a>
                                <a href="https://wa.me/9195419 50517" target="_blank" class="flex items-center">
                                    <i class="fab fa-whatsapp mr-3"></i>
                                    <span>+91 954195 05107</span>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Product Categories -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-3xl p-8">
                            <h3 class="text-xl font-semibold text-gray-900 mb-6 font-montserrat">Our Product Range</h3>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-baseball-ball text-zabarwan-blue"></i>
                                    <span class="text-sm">Cricket Equipment</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-shuttlecock text-zabarwan-green"></i>
                                    <span class="text-sm">Badminton Gear</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-swimmer text-blue-500"></i>
                                    <span class="text-sm">Swimming Accessories</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-spa text-zabarwan-purple"></i>
                                    <span class="text-sm">Yoga Equipment</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-table-tennis text-zabarwan-orange"></i>
                                    <span class="text-sm">Table Tennis</span>
                                </div>
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-chess text-gray-600"></i>
                                    <span class="text-sm">Games & Recreation</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Success Stories Section -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-4xl md:text-5xl font-semibold text-gray-900 mb-4 font-montserrat" data-aos="fade-up" data-aos-duration="800">
                    Partner Success Stories
                </h2>
                <p class="text-xl text-gray-600 max-w-3xl mx-auto font-roboto" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                    Join our successful network of distributors and dealers across India
                </p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Success Story 1 -->
                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300" data-aos="fade-up" data-aos-delay="100">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-zabarwan-blue to-blue-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-store text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900">Sports Zone Mumbai</h4>
                            <p class="text-sm text-gray-600">Retail Partner since 2023</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">
                        "Partnering with Zabarwan Sports has been a game-changer for our business. The product quality is excellent and customer response has been outstanding."
                    </p>
                    <div class="flex items-center text-sm text-zabarwan-green">
                        <i class="fas fa-chart-line mr-2"></i>
                        <span>300% growth in sports equipment sales</span>
                    </div>
                </div>
                
                <!-- Success Story 2 -->
                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300" data-aos="fade-up" data-aos-delay="200">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-zabarwan-green to-green-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-globe text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900">PlayMart Online</h4>
                            <p class="text-sm text-gray-600">E-commerce Partner since 2022</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">
                        "The marketing support and product quality from Zabarwan Sports helped us establish a strong online presence in the sports equipment market."
                    </p>
                    <div class="flex items-center text-sm text-zabarwan-green">
                        <i class="fas fa-users mr-2"></i>
                        <span>5000+ satisfied customers</span>
                    </div>
                </div>
                
                <!-- Success Story 3 -->
                <div class="bg-white rounded-2xl p-6 shadow-lg hover:shadow-xl transition-shadow duration-300" data-aos="fade-up" data-aos-delay="300">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-gradient-to-r from-zabarwan-purple to-purple-600 rounded-full flex items-center justify-center">
                            <i class="fas fa-trophy text-white"></i>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-900">Champion Sports Delhi</h4>
                            <p class="text-sm text-gray-600">Distributor Partner since 2021</p>
                        </div>
                    </div>
                    <p class="text-gray-600 text-sm mb-4">
                        "As a distributor, we've seen consistent demand for Zabarwan Sports products. The profit margins are competitive and delivery is always on time."
                    </p>
                    <div class="flex items-center text-sm text-zabarwan-green">
                        <i class="fas fa-handshake mr-2"></i>
                        <span>50+ retail partners supplied</span>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-20 bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-semibold text-white mb-4 font-montserrat" data-aos="fade-up" data-aos-duration="800">
                Stay Updated
            </h2>
            <p class="text-xl text-white/90 mb-8 font-roboto" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                Get the latest partnership opportunities and product updates
            </p>
            <div class="flex flex-col sm:flex-row max-w-md mx-auto gap-4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
                <input 
                    type="email" 
                    placeholder="Enter your email" 
                    class="flex-1 px-6 py-4 rounded-full text-gray-900 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-white"
                >
                <button class="bg-white text-zabarwan-blue hover:bg-gray-100 px-8 py-4 rounded-full font-medium transition-colors duration-200 hover:scale-105 transform">
                    Subscribe
                </button>
            </div>
        </div>
    </section>

<?php
// Page-specific scripts
$additional_footer_scripts = '
    <!-- Choices.js JS -->
    <script src="https://cdn.jsdelivr.net/npm/choices.js@10.2.0/public/assets/scripts/choices.min.js"></script>
    
    <!-- Distributor Page Specific JavaScript -->
    <script>
        $(document).ready(function() {
            // Initialize AOS
            AOS.init({
                duration: 800,
                easing: "ease-out",
                once: true,
                offset: 100
            });

            // Initialize Choices.js for Products of Interest
            const productsSelect = new Choices("#products-interested", {
                removeItemButton: true,
                searchEnabled: true,
                searchChoices: true,
                searchPlaceholderValue: "Search products...",
                placeholder: true,
                placeholderValue: "Search and select products...",
                itemSelectText: "Click to select",
                noResultsText: "No products found",
                noChoicesText: "No more products available",
                maxItemCount: -1,
                shouldSort: false,
                allowHTML: false,
                duplicateItemsAllowed: false
            });

            // Partnership form submission handling
            $("#partnership-form").on("submit", function(e) {
                e.preventDefault();
                
                // Get form data
                const formData = new FormData(this);
                const businessName = formData.get("business-name");
                const contactPerson = formData.get("contact-person");
                const email = formData.get("email");
                const phone = formData.get("phone");
                const businessType = formData.get("business-type");
                const location = formData.get("location");
                
                // Simple validation
                if (!businessName || !contactPerson || !email || !phone || !businessType || !location) {
                    alert("Please fill in all required fields.");
                    return;
                }
                
                // Show success message (in a real implementation, you would send this to a server)
                const $button = $(this).find("button[type=\"submit\"]");
                const originalText = $button.html();
                
                $button.html("<i class=\"fas fa-spinner fa-spin mr-2\"></i>Submitting Application...");
                $button.prop("disabled", true);
                
                setTimeout(() => {
                    $button.html("<i class=\"fas fa-check mr-2\"></i>Application Submitted Successfully!");
                    $button.addClass("bg-green-500 hover:bg-green-600");
                    $button.removeClass("bg-gradient-to-r from-zabarwan-green to-green-600");
                    
                    // Show success message
                    alert("Thank you for your interest in partnering with Zabarwan Sports! We will review your application and get back to you within 24-48 hours.");
                    
                    // Reset form
                    this.reset();
                    
                    setTimeout(() => {
                        $button.html(originalText);
                        $button.prop("disabled", false);
                        $button.removeClass("bg-green-500 hover:bg-green-600");
                        $button.addClass("bg-gradient-to-r from-zabarwan-green to-green-600");
                    }, 3000);
                }, 2000);
            });

            // Add smooth scrolling for anchor links
            $("a[href^=\"#\"]").on("click", function(e) {
                e.preventDefault();
                const target = $($(this).attr("href"));
                if (target.length) {
                    target[0].scrollIntoView({
                        behavior: "smooth",
                        block: "start"
                    });
                }
            });
        });
    </script>
';

// Include footer
include 'includes/footer.php';
?>
