    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <!-- Company Info -->
                <div>
                    <h3 class="text-2xl font-semibold mb-6 bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple bg-clip-text text-transparent font-montserrat">
                        Zabarwan Sports
                    </h3>
                    <p class="text-gray-400 mb-6">
                        Premium sports equipment for athletes and sports enthusiasts. Perfect bounce, ideal grip, unparalleled control.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-facebook text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-instagram text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-youtube text-xl"></i>
                        </a>
                        <a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">
                            <i class="fab fa-vimeo text-xl"></i>
                        </a>
                    </div>
                </div>
                
                <!-- Our Company -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Our Company</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">About Us</a></li>
                        <li><a href="contactus.php" class="text-gray-400 hover:text-white transition-colors duration-200">Contact Us</a></li>
                        <li><a href="index.php" class="text-gray-400 hover:text-white transition-colors duration-200">Home</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Gallery</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">News Coverage</a></li>
                    </ul>
                </div>
                
                <!-- Quick Links -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Quick Links</h4>
                    <ul class="space-y-3">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Search</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Categories</a></li>
                        <li><a href="shop.php" class="text-gray-400 hover:text-white transition-colors duration-200">Products</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200">Sports Guide</a></li>
                    </ul>
                </div>
                
                <!-- Contact Info -->
                <div>
                    <h4 class="text-lg font-semibold mb-6">Get In Touch</h4>
                    <ul class="space-y-3">
                        <li class="flex items-center text-gray-400">
                            <i class="fas fa-phone mr-3"></i>
                            +91 95419 50517
                        </li>
                        <li class="flex items-center text-gray-400">
                            <i class="fas fa-envelope mr-3"></i>
                            zabarwansportskashmir@gmail.com
                        </li>
                    </ul>
                    
                    <h5 class="text-lg font-semibold mt-6 mb-4">Policies</h5>
                    <ul class="space-y-2">
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200 text-sm">Return Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200 text-sm">Shipping Policy</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200 text-sm">Terms of Service</a></li>
                        <li><a href="#" class="text-gray-400 hover:text-white transition-colors duration-200 text-sm">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
            
            <!-- Bottom Bar -->
            <div class="border-t border-gray-800 mt-12 pt-8 flex flex-col md:flex-row justify-between items-center">
                <p class="text-gray-400 text-sm">
                    © <?php echo date('Y'); ?>, Zabarwan Sports - All Rights Reserved
                </p>
                <div class="flex items-center space-x-4 mt-4 md:mt-0">
                    <span class="text-gray-400 text-sm">Payment methods:</span>
                    <div class="flex space-x-2">
                        <i class="fab fa-cc-visa text-2xl text-gray-400"></i>
                        <i class="fab fa-cc-mastercard text-2xl text-gray-400"></i>
                        <i class="fab fa-cc-paypal text-2xl text-gray-400"></i>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>
    
    <!-- Owl Carousel JS -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
    
    <!-- AOS (Animate On Scroll) JS -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <!-- JavaScript -->
    <script src="assets/js/main.js"></script>
    
    <!-- Mobile menu toggle script -->
    <script>
        // Mobile menu toggle
        document.getElementById('mobile-menu-btn').addEventListener('click', function() {
            const mobileMenu = document.getElementById('mobile-menu');
            const isVisible = !mobileMenu.classList.contains('invisible');
            
            if (isVisible) {
                mobileMenu.classList.add('-translate-y-full', 'opacity-0', 'invisible');
                mobileMenu.classList.remove('translate-y-0', 'opacity-100');
            } else {
                mobileMenu.classList.remove('-translate-y-full', 'opacity-0', 'invisible');
                mobileMenu.classList.add('translate-y-0', 'opacity-100');
            }
        });
    </script>

    <?php if (isset($additional_footer_scripts)) echo $additional_footer_scripts; ?>
</body>
</html>
