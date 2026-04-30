<?php
// Page-specific variables
$page_title = "Contact Us - Zabarwan Sports | Premium Sports Equipment";
$page_description = "Get in touch with Zabarwan Sports for premium sports equipment. Contact us via email, phone, or visit our Mumbai location. We respond to all enquiries within 48 hours.";

// Include header
include 'includes/header.php';
?>

    <!-- Hero Section -->
    <section class="relative py-20 bg-gradient-to-br from-zabarwan-blue via-blue-600 to-zabarwan-purple overflow-hidden">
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
                    Contact Us
                </h1>
                
                <!-- Subtitle -->
                <p class="text-xl md:text-2xl font-light mb-8 max-w-3xl mx-auto leading-relaxed opacity-90 font-roboto" data-aos="fade-up" data-aos-delay="500">
                    Get in touch with our team for any questions about our premium sports equipment
                </p>
                
                <!-- Quick Contact Info -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 max-w-4xl mx-auto" data-aos="fade-up" data-aos-delay="700">
                    <a href="tel:+9195419 50517" class="glass-effect rounded-2xl p-6 text-center hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-phone text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Call Us</h3>
                        <p class="text-white/80">+91 954195 05107</p>
                    </a>
                    
                    <a href="mailto:zabarwansportskashmir@gmail.com" class="glass-effect rounded-2xl p-6 text-center hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fas fa-envelope text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">Email Us</h3>
                        <p class="text-white/80">zabarwansportskashmir@gmail.com</p>
                    </a>
                    
                    <a href="https://wa.me/9195419 50517" target="_blank" class="glass-effect rounded-2xl p-6 text-center hover:scale-105 transition-transform duration-300">
                        <div class="w-16 h-16 bg-white/20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="fab fa-whatsapp text-2xl text-white"></i>
                        </div>
                        <h3 class="text-lg font-semibold mb-2">WhatsApp</h3>
                        <p class="text-white/80">+91 954195 05107</p>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form & Info Section -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16">
                <!-- Contact Form -->
                <div data-aos="fade-right" data-aos-duration="800">
                    <div class="bg-gray-50 rounded-3xl p-8 md:p-12 shadow-lg hover:shadow-xl transition-shadow duration-300">
                        <h2 class="text-3xl md:text-4xl font-semibold text-gray-900 mb-2 font-montserrat">
                            Drop by your details and requests here.
                        </h2>
                        <p class="text-lg text-gray-600 mb-8 font-roboto">
                            All the enquiries will be addressed in 48 hours
                        </p>
                        
                        <form class="space-y-6" id="contact-form">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Name</label>
                                <input 
                                    type="text" 
                                    id="name" 
                                    name="name" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-blue focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                    placeholder="Enter your full name"
                                    required
                                >
                            </div>
                            
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email*</label>
                                <input 
                                    type="email" 
                                    id="email" 
                                    name="email" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-blue focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                    placeholder="Enter your email address"
                                    required
                                >
                            </div>
                            
                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">Phone number</label>
                                <input 
                                    type="tel" 
                                    id="phone" 
                                    name="phone" 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-blue focus:border-transparent transition-all duration-200 placeholder-gray-400"
                                    placeholder="Enter your phone number"
                                >
                            </div>
                            
                            <div>
                                <label for="comment" class="block text-sm font-medium text-gray-700 mb-2">Comment</label>
                                <textarea 
                                    id="comment" 
                                    name="comment" 
                                    rows="6"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-blue focus:border-transparent transition-all duration-200 placeholder-gray-400 resize-vertical"
                                    placeholder="Tell us about your inquiry or requirements..."
                                ></textarea>
                            </div>
                            
                            <button 
                                type="submit"
                                class="w-full bg-gradient-to-r from-zabarwan-blue to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white py-4 px-6 rounded-xl font-semibold text-lg transition-all duration-200 shadow-lg hover:shadow-xl transform hover:-translate-y-1 pulse-glow"
                            >
                                <i class="fas fa-paper-plane mr-2"></i>
                                Send Message
                            </button>
                        </form>
                    </div>
                </div>
                
                <!-- Contact Information -->
                <div data-aos="fade-left" data-aos-duration="800">
                    <div class="space-y-8">
                        <!-- Company Address -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-3xl p-8 shadow-lg">
                            <div class="flex items-start space-x-4">
                                <div class="w-12 h-12 bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple rounded-full flex items-center justify-center flex-shrink-0">
                                    <i class="fas fa-map-marker-alt text-white text-lg"></i>
                                </div>
                                <div>
                                    <h3 class="text-xl font-semibold text-gray-900 mb-2 font-montserrat">Visit Our Store</h3>
                                    <p class="text-gray-600 leading-relaxed">
                                        Mumeeb Mehrajan, Srinagar, Jammu and Kashmir, India
                                    </p>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Contact Methods -->
                        <div class="space-y-4">
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-zabarwan-blue rounded-full flex items-center justify-center">
                                        <i class="fas fa-phone text-white"></i>
                                    </div>
                                    <a href="tel:+9195419 50517">
                                        <h4 class="font-semibold text-gray-900">Phone</h4>
                                        <p class="text-gray-600">+91 954195 05107</p>
                                    </a>
                                </div>
                            </div>
                            
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-2xl p-6 hover:scale-105 transition-transform duration-300">
                                <div class="flex items-center space-x-4">
                                    <div class="w-10 h-10 bg-zabarwan-purple rounded-full flex items-center justify-center">
                                        <i class="fas fa-envelope text-white"></i>
                                    </div>
                                    <a href="mailto:zabarwansportskashmir@gmail.com">
                                        <h4 class="font-semibold text-gray-900">Email</h4>
                                        <p class="text-gray-600">zabarwansportskashmir@gmail.com</p>
                                    </a>
                                </div>
                            </div>
                        </div>
                        
                        <!-- Social Media -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 rounded-3xl p-8">
                            <h3 class="text-xl font-semibold text-gray-900 mb-6 font-montserrat">Follow Us</h3>
                            <div class="flex space-x-4">
                                <a href="#" class="w-12 h-12 bg-blue-600 hover:bg-blue-700 rounded-full flex items-center justify-center transition-colors duration-200 hover:scale-110 transform">
                                    <i class="fab fa-facebook text-white"></i>
                                </a>
                                <a href="#" class="w-12 h-12 bg-pink-600 hover:bg-pink-700 rounded-full flex items-center justify-center transition-colors duration-200 hover:scale-110 transform">
                                    <i class="fab fa-instagram text-white"></i>
                                </a>
                                <a href="#" class="w-12 h-12 bg-red-600 hover:bg-red-700 rounded-full flex items-center justify-center transition-colors duration-200 hover:scale-110 transform">
                                    <i class="fab fa-youtube text-white"></i>
                                </a>
                                <a href="#" class="w-12 h-12 bg-blue-500 hover:bg-blue-600 rounded-full flex items-center justify-center transition-colors duration-200 hover:scale-110 transform">
                                    <i class="fab fa-vimeo text-white"></i>
                                </a>
                            </div>
                        </div>
                        
                        <!-- Quick Info -->
                        <div class="bg-gradient-to-r from-zabarwan-green to-green-600 rounded-3xl p-8 text-white">
                            <h3 class="text-xl font-semibold mb-4 font-montserrat">Why Choose Zabarwan Sports?</h3>
                            <ul class="space-y-3">
                                <li class="flex items-center">
                                    <i class="fas fa-check-circle mr-3"></i>
                                    <span>Premium quality sports equipment</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-shipping-fast mr-3"></i>
                                    <span>Free shipping on orders</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-headset mr-3"></i>
                                    <span>48-hour response guarantee</span>
                                </li>
                                <li class="flex items-center">
                                    <i class="fas fa-star mr-3"></i>
                                    <span>5-star customer reviews</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Newsletter Section -->
    <section class="py-20 bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-4xl md:text-5xl font-semibold text-white mb-4 font-montserrat" data-aos="fade-up" data-aos-duration="800">
                Sign up for our email list
            </h2>
            <p class="text-xl text-white/90 mb-8 font-roboto" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                Get promotions, new products, and sales directly to your inbox
            </p>
            <div class="flex flex-col sm:flex-row max-w-md mx-auto gap-4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
                <input 
                    type="email" 
                    placeholder="Email" 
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
    <!-- Contact Page Specific JavaScript -->
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            easing: "ease-out",
            once: true,
            offset: 100
        });

        // Form submission handling
        document.getElementById("contact-form").addEventListener("submit", function(e) {
            e.preventDefault();
            
            // Get form data
            const formData = new FormData(this);
            const name = formData.get("name");
            const email = formData.get("email");
            const phone = formData.get("phone");
            const comment = formData.get("comment");
            
            // Simple validation
            if (!name || !email) {
                alert("Please fill in all required fields.");
                return;
            }
            
            // Show success message (in a real implementation, you would send this to a server)
            const button = this.querySelector("button[type=\"submit\"]");
            const originalText = button.innerHTML;
            
            button.innerHTML = "<i class=\"fas fa-spinner fa-spin mr-2\"></i>Sending...";
            button.disabled = true;
            
            setTimeout(() => {
                button.innerHTML = "<i class=\"fas fa-check mr-2\"></i>Message Sent!";
                button.classList.add("bg-green-500", "hover:bg-green-600");
                button.classList.remove("bg-gradient-to-r", "from-zabarwan-blue", "to-blue-600");
                
                // Reset form
                this.reset();
                
                setTimeout(() => {
                    button.innerHTML = originalText;
                    button.disabled = false;
                    button.classList.remove("bg-green-500", "hover:bg-green-600");
                    button.classList.add("bg-gradient-to-r", "from-zabarwan-blue", "to-blue-600");
                }, 3000);
            }, 2000);
        });

        // Add smooth scrolling for anchor links
        document.querySelectorAll("a[href^=\"#\"]").forEach(anchor => {
            anchor.addEventListener("click", function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute("href"));
                if (target) {
                    target.scrollIntoView({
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
