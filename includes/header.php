<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Zabarwan Sports - Premium Sports Equipment'; ?></title>
    <meta name="description" content="<?php echo isset($page_description) ? $page_description : 'Shop premium quality sports equipment at Zabarwan Sports. Cricket tennis bats, badminton rackets, swimming gear, yoga mats and more. Perfect bounce, ideal grip, unparalleled control.'; ?>">
    
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800;900&family=Roboto:wght@300;400;500;700;900&family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fortawesome/fontawesome-free@6.4.0/css/all.min.css">
    
    <!-- Owl Carousel CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
    
    <!-- AOS (Animate On Scroll) CSS -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="assets/css/style.css">
    
    <!-- Tailwind Config -->
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'zabarwan-blue': '#2563eb',
                        'zabarwan-purple': '#7c3aed',
                        'zabarwan-orange': '#f97316',
                        'zabarwan-green': '#059669',
                    },
                    fontFamily: {
                        'poppins': ['Poppins', 'sans-serif'],
                        'roboto': ['Roboto', 'sans-serif'],
                        'montserrat': ['Montserrat', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    
    <?php if (isset($additional_head_content)) echo $additional_head_content; ?>
</head>

<body class="bg-gray-50 text-gray-900 font-poppins">
    <!-- Animated Promotional Banner -->
    <div class="bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple text-white text-center py-3 px-4 relative">
        <div class="flex items-center justify-center text-sm">
            <span id="typewriter" class="font-medium min-h-[20px] flex items-center">
                <span id="typewriter-text"></span>
                <span id="cursor" class="ml-1 animate-pulse">|</span>
            </span>
        </div>
        <button class="absolute right-4 top-1/2 transform -translate-y-1/2 text-white hover:text-gray-200" onclick="this.parentElement.style.display='none'">
            <i class="fas fa-times"></i>
        </button>
    </div>

    <!-- Typewriter Animation Script -->
    <script>
        const messages = [
            "🚚 Order Now to get FREE Shipping!",
            "⚠️ There is a Delay in Delivery Due to Rains!",
            "🎉 New Arrivals - Check Out Our Latest Products!",
            "💰 Special Discount - Save Up to 30% Today!",
            "⭐ Rated #1 by Our Customers - Join Thousands!",
            "🔥 Limited Time Offer - Don't Miss Out!",
            "📞 24/7 Customer Support - We're Here to Help!"
        ];

        let currentMessageIndex = 0;
        let currentCharIndex = 0;
        let isDeleting = false;
        let isWaiting = false;

        const typewriterText = document.getElementById('typewriter-text');
        const cursor = document.getElementById('cursor');

        function typeWriter() {
            const currentMessage = messages[currentMessageIndex];
            
            if (isWaiting) {
                setTimeout(() => {
                    isWaiting = false;
                    isDeleting = true;
                    typeWriter();
                }, 2000); // Wait 2 seconds before starting to delete
                return;
            }

            if (isDeleting) {
                if (currentCharIndex > 0) {
                    typewriterText.textContent = currentMessage.substring(0, currentCharIndex - 1);
                    currentCharIndex--;
                    setTimeout(typeWriter, 50); // Faster deletion
                } else {
                    isDeleting = false;
                    currentMessageIndex = (currentMessageIndex + 1) % messages.length;
                    setTimeout(typeWriter, 500); // Short pause before next message
                }
            } else {
                if (currentCharIndex < currentMessage.length) {
                    typewriterText.textContent = currentMessage.substring(0, currentCharIndex + 1);
                    currentCharIndex++;
                    setTimeout(typeWriter, 100); // Typing speed
                } else {
                    isWaiting = true;
                    typeWriter();
                }
            }
        }

        // Start the typewriter effect when page loads
        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(typeWriter, 500); // Start after 0.5 second
        });
    </script>

    <!-- Navigation -->
    <nav class="sticky top-0 w-full z-50 nav-blur bg-white/95 border-b border-gray-200/20 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-16">
                <!-- Logo -->
                <a href="index.php" class="flex-shrink-0 flex items-center group">
                    <div class="relative">
                        <img src="./assets/images/logo.jpeg" alt="Zabarwan Sports Logo" class="w-16 h-16 rounded-xl shadow-lg border-2 border-white/20 group-hover:border-zabarwan-blue/30 transition-all duration-300 group-hover:shadow-xl group-hover:scale-105" style="object-fit: cover;">
                        <div class="absolute inset-0 rounded-xl bg-gradient-to-br from-white/10 to-transparent pointer-events-none"></div>
                    </div>
                    <div class="ml-3 hidden sm:block">
                        <h1 class="text-2xl font-bold bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple bg-clip-text text-transparent font-montserrat">
                            Zabarwan
                        </h1>
                        <p class="text-xs text-gray-500 font-medium tracking-wide uppercase">Sports</p>
                    </div>
                </a>
                <!-- Desktop Navigation -->
                <div class="hidden lg:flex items-center space-x-8">
                    <a href="index.php" class="text-gray-700 hover:text-zabarwan-blue transition-colors duration-200 font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'index.php') ? 'text-zabarwan-blue font-semibold' : ''; ?>">Home</a>
                    <a href="shop.php" class="text-gray-700 hover:text-zabarwan-blue transition-colors duration-200 font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'shop.php') ? 'text-zabarwan-blue font-semibold' : ''; ?>">Shop</a>
                    <a href="contactus.php" class="text-gray-700 hover:text-zabarwan-blue transition-colors duration-200 font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'contactus.php') ? 'text-zabarwan-blue font-semibold' : ''; ?>">Contact Us</a>
                    <a href="distributor.php" class="text-gray-700 hover:text-zabarwan-blue transition-colors duration-200 font-medium <?php echo (basename($_SERVER['PHP_SELF']) == 'distributor.php') ? 'text-zabarwan-blue font-semibold' : ''; ?>">Become A Partner</a>
                    <div class="flex items-center space-x-3">
                        <!-- Search Button -->
                        <button class="group relative w-10 h-10 flex items-center justify-center rounded-full bg-gray-50 hover:bg-zabarwan-blue/10 transition-all duration-300 hover:scale-105 header-icon-btn">
                            <i class="fas fa-search text-gray-600 group-hover:text-zabarwan-blue transition-colors duration-200 text-lg"></i>
                            <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap">
                                Search Products
                            </div>
                        </button>
                        
                        <!-- User Account Button -->
                        <a href="login.php" class="group relative w-10 h-10 flex items-center justify-center rounded-full bg-gray-50 hover:bg-zabarwan-purple/10 transition-all duration-300 hover:scale-105 header-icon-btn">
                            <i class="fas fa-user text-gray-600 group-hover:text-zabarwan-purple transition-colors duration-200 text-lg"></i>
                            <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap">
                                My Account
                            </div>
                        </a>
                        
                        <!-- Divider -->
                        <div class="w-px h-8 bg-gray-200"></div>
                        
                        <!-- Cart Button -->
                        <button class="group relative bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple hover:from-blue-600 hover:to-purple-600 text-white px-6 py-3 rounded-full font-medium transition-all duration-300 hover:scale-105 hover:shadow-lg flex items-center space-x-2 min-w-[120px] justify-center btn-gradient-hover">
                            <div class="relative">
                                <i class="fas fa-shopping-cart text-lg"></i>
                                <span class="absolute -top-2 -right-3 bg-zabarwan-orange text-white text-xs rounded-full w-5 h-5 flex items-center justify-center font-bold shadow-lg cart-badge">0</span>
                            </div>
                            <span class="font-semibold">&nbsp;&nbsp;Cart</span>
                            
                            <!-- Cart Tooltip -->
                            <div class="absolute -bottom-12 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-3 py-2 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap">
                                <div class="flex items-center space-x-2">
                                    <i class="fas fa-shopping-bag text-zabarwan-orange"></i>
                                    <span>Your cart is empty</span>
                                </div>
                                <div class="absolute -top-1 left-1/2 transform -translate-x-1/2 w-2 h-2 bg-gray-800 rotate-45"></div>
                            </div>
                        </button>
                    </div>
                </div>
                
                <!-- Mobile Menu Button -->
                <div class="lg:hidden">
                    <button id="mobile-menu-btn" class="group relative p-3 rounded-full bg-gray-50 hover:bg-zabarwan-blue/10 transition-all duration-300 hover:scale-105 header-icon-btn">
                        <i class="fas fa-bars text-gray-600 group-hover:text-zabarwan-blue transition-colors duration-200 text-xl"></i>
                        <div class="absolute -bottom-8 left-1/2 transform -translate-x-1/2 bg-gray-800 text-white text-xs px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap">
                            Menu
                        </div>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Mobile Menu -->
        <div id="mobile-menu" class="lg:hidden absolute top-full left-0 w-full bg-white/95 nav-blur border-b border-gray-200/20 transform -translate-y-full opacity-0 transition-all duration-300 invisible">
            <div class="px-4 py-6 space-y-4">
                <a href="index.php" class="block text-gray-700 hover:text-zabarwan-blue font-medium py-2">Home</a>
                <a href="shop.php" class="block text-gray-700 hover:text-zabarwan-blue font-medium py-2">Shop</a>
                <a href="contactus.php" class="block text-gray-700 hover:text-zabarwan-blue font-medium py-2">Contact Us</a>
                <a href="distributor.php" class="block text-gray-700 hover:text-zabarwan-blue font-medium py-2">Become A Partner</a>
                <div class="pt-4 border-t border-gray-200">
                    <button class="w-full bg-zabarwan-blue hover:bg-blue-700 text-white py-3 rounded-full font-medium transition-colors duration-200">
                        <i class="fas fa-shopping-cart mr-2"></i>View Cart
                    </button>
                </div>
            </div>
        </div>
    </nav>
