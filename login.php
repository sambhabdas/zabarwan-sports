<?php
// Page-specific variables
$page_title = "Login - Zabarwan Sports | Premium Sports Equipment";
$page_description = "Login to your Zabarwan Sports account to access premium sports equipment, track orders, and manage your account.";

// Additional head content for login page styles
$additional_head_content = '
    <!-- Custom Login Styles -->
    <style>
         .login-bg {
             background-image: url("assets/images/6.jpg");
             background-size: cover;
             background-position: center;
             background-repeat: no-repeat;
             position: relative;
         }
        
        .login-card {
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid rgba(255, 255, 255, 0.2);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }
        
        .input-group {
            position: relative;
        }
        
        .input-field {
            transition: all 0.3s ease;
        }
        
         .input-field:focus {
             outline: none;
             border-color: #2563eb;
         }
        
        .btn-login {
            background: linear-gradient(135deg, #2563eb 0%, #7c3aed 100%);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }
        
        .btn-login::before {
            content: "";
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
            transition: left 0.5s;
        }
        
        .btn-login:hover::before {
            left: 100%;
        }
        
        .btn-login:hover {
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.4);
        }
        
         .social-btn {
             transition: background-color 0.3s ease;
         }
        
        .pulse-ring {
            animation: pulse-ring 2s infinite;
        }
        
        @keyframes pulse-ring {
            0% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0.4);
            }
            70% {
                transform: scale(1.05);
                box-shadow: 0 0 0 20px rgba(37, 99, 235, 0);
            }
            100% {
                transform: scale(1);
                box-shadow: 0 0 0 0 rgba(37, 99, 235, 0);
            }
        }
    </style>
';

// Include header (but we'll override the body class)
include 'includes/header.php';
?>

<!-- Override body class for login page -->
<script>document.body.className = "font-poppins min-h-screen login-bg flex items-center justify-center";</script>

    <!-- Main Login Container -->
    <div class="w-full max-w-md relative z-10">
        <!-- Login Card -->
        <div class="login-card rounded-3xl p-8 md:p-10">
            <!-- Logo and Header -->
            <div class="text-center mb-8">
                <div class="mb-6">
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple bg-clip-text text-transparent font-montserrat">
                        Zabarwan Sports
                    </h1>
                    <div class="w-12 h-1 bg-gradient-to-r from-zabarwan-blue to-zabarwan-purple mx-auto mt-2 rounded-full"></div>
                </div>
                <h2 class="text-2xl font-semibold text-gray-800 mb-2 font-montserrat">Welcome Back!</h2>
                <p class="text-gray-600 font-roboto">Sign in to your account to continue</p>
            </div>
            
            <!-- Login Form -->
            <form id="loginForm" class="space-y-6">
                <!-- Email Input -->
                <div class="input-group">
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                    <div class="relative">
                        <input 
                            type="email" 
                            id="email" 
                            name="email" 
                            class="input-field w-full px-4 py-3 pl-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-blue focus:border-transparent transition-all duration-200 placeholder-gray-400 bg-white/80"
                            placeholder="Enter your email"
                            required
                        >
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-envelope text-gray-400"></i>
                        </div>
                    </div>
                </div>
                
                <!-- Password Input -->
                <div class="input-group">
                    <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                    <div class="relative">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="input-field w-full px-4 py-3 pl-12 pr-12 border border-gray-300 rounded-xl focus:ring-2 focus:ring-zabarwan-blue focus:border-transparent transition-all duration-200 placeholder-gray-400 bg-white/80"
                            placeholder="Enter your password"
                            required
                        >
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <i class="fas fa-lock text-gray-400"></i>
                        </div>
                        <button 
                            type="button" 
                            id="togglePassword"
                            class="absolute inset-y-0 right-0 pr-4 flex items-center text-gray-400 hover:text-gray-600 transition-colors"
                        >
                            <i class="fas fa-eye" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <input 
                            id="remember" 
                            name="remember" 
                            type="checkbox" 
                            class="h-4 w-4 text-zabarwan-blue focus:ring-zabarwan-blue border-gray-300 rounded transition-colors"
                        >
                        <label for="remember" class="ml-2 block text-sm text-gray-700 font-medium">
                            Remember me
                        </label>
                    </div>
                    <div class="text-sm">
                        <a href="#" class="text-zabarwan-blue hover:text-zabarwan-purple font-medium transition-colors">
                            Forgot password?
                        </a>
                    </div>
                </div>
                
                <!-- Login Button -->
                <button 
                    type="submit" 
                    class="btn-login w-full text-white py-3 px-4 rounded-xl font-semibold text-lg transition-all duration-200 shadow-lg hover:shadow-xl pulse-ring"
                >
                    <i class="fas fa-sign-in-alt mr-2"></i>
                    Sign In
                </button>
            </form>
            
            <!-- Divider -->
            <div class="mt-8 mb-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-4 bg-white text-gray-500 font-medium">Or continue with</span>
                    </div>
                </div>
            </div>
            
            <!-- Social Login Buttons -->
            <div class="space-y-3">
                <button class="social-btn w-full flex items-center justify-center px-4 py-3 border border-gray-300 rounded-xl shadow-sm bg-white/80 text-gray-700 font-medium hover:bg-gray-50">
                    <img src="https://developers.google.com/identity/images/g-logo.png" alt="Google" class="w-5 h-5 mr-3">
                    Continue with Google
                </button>
                
                <button class="social-btn w-full flex items-center justify-center px-4 py-3 border border-gray-300 rounded-xl shadow-sm bg-white/80 text-gray-700 font-medium hover:bg-gray-50">
                    <i class="fab fa-apple text-xl mr-3"></i>
                    Continue with Apple
                </button>
            </div>
            
            <!-- Sign Up Link -->
            <div class="mt-8 text-center">
                <p class="text-gray-600">
                    Don't have an account? 
                    <a href="#" class="text-zabarwan-blue hover:text-zabarwan-purple font-semibold transition-colors">
                        Sign up now
                    </a>
                </p>
            </div>
            
            <!-- Back to Home -->
            <div class="mt-6 text-center">
                <a href="index.php" class="inline-flex items-center text-gray-500 hover:text-zabarwan-blue transition-colors font-medium">
                    <i class="fas fa-arrow-left mr-2"></i>
                    Back to Home
                </a>
            </div>
        </div>
        
        <!-- Footer Text -->
        <div class="text-center mt-8 text-white/80 text-sm">
            <p>&copy; <?php echo date('Y'); ?> Zabarwan Sports. All rights reserved.</p>
        </div>
    </div>
    
    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-2xl p-8 text-center">
            <div class="loading-spinner mx-auto mb-4"></div>
            <p class="text-gray-700 font-medium">Signing you in...</p>
        </div>
    </div>
    
    <!-- Success Modal -->
    <div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-2xl p-8 text-center max-w-sm mx-4">
            <div class="w-16 h-16 bg-green-500 rounded-full flex items-center justify-center mx-auto mb-4">
                <i class="fas fa-check text-white text-2xl"></i>
            </div>
            <h3 class="text-xl font-semibold text-gray-900 mb-2">Welcome Back!</h3>
            <p class="text-gray-600 mb-6">You have been successfully signed in.</p>
            <button onclick="closeSuccessModal()" class="bg-zabarwan-blue hover:bg-blue-700 text-white px-6 py-2 rounded-lg font-medium transition-colors">
                Continue
            </button>
        </div>
    </div>

<?php
// Page-specific scripts
$additional_footer_scripts = '
    <!-- Custom JavaScript -->
    <script>
        // Password toggle functionality
        document.getElementById("togglePassword").addEventListener("click", function() {
            const passwordField = document.getElementById("password");
            const eyeIcon = document.getElementById("eyeIcon");
            
            if (passwordField.type === "password") {
                passwordField.type = "text";
                eyeIcon.classList.remove("fa-eye");
                eyeIcon.classList.add("fa-eye-slash");
            } else {
                passwordField.type = "password";
                eyeIcon.classList.remove("fa-eye-slash");
                eyeIcon.classList.add("fa-eye");
            }
        });

        // Form submission handling
        document.getElementById("loginForm").addEventListener("submit", function(e) {
            e.preventDefault();
            
            const email = document.getElementById("email").value;
            const password = document.getElementById("password").value;
            
            // Basic validation
            if (!email || !password) {
                showError("Please fill in all fields");
                return;
            }
            
            if (!isValidEmail(email)) {
                showError("Please enter a valid email address");
                return;
            }
            
            // Show loading overlay
            document.getElementById("loadingOverlay").classList.remove("hidden");
            
            // Simulate login process
            setTimeout(() => {
                document.getElementById("loadingOverlay").classList.add("hidden");
                document.getElementById("successModal").classList.remove("hidden");
            }, 2000);
        });

        // Email validation function
        function isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        }

        // Show error function
        function showError(message) {
            // Create error notification
            const errorDiv = document.createElement("div");
            errorDiv.className = "fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform translate-x-full transition-transform duration-300";
            errorDiv.innerHTML = `
                <div class="flex items-center">
                    <i class="fas fa-exclamation-circle mr-2"></i>
                    <span>${message}</span>
                    <button onclick="this.parentElement.parentElement.remove()" class="ml-4 text-white hover:text-gray-200">
                        <i class="fas fa-times"></i>
                    </button>
                </div>
            `;
            
            document.body.appendChild(errorDiv);
            
            // Animate in
            setTimeout(() => {
                errorDiv.classList.remove("translate-x-full");
            }, 100);
            
            // Auto remove after 5 seconds
            setTimeout(() => {
                if (errorDiv.parentElement) {
                    errorDiv.classList.add("translate-x-full");
                    setTimeout(() => {
                        if (errorDiv.parentElement) {
                            errorDiv.remove();
                        }
                    }, 300);
                }
            }, 5000);
        }

        // Close success modal
        function closeSuccessModal() {
            document.getElementById("successModal").classList.add("hidden");
            // Redirect to dashboard or home page
            window.location.href = "index.php";
        }

        // Social login handlers
        document.querySelectorAll(".social-btn").forEach(btn => {
            btn.addEventListener("click", function() {
                const provider = this.textContent.includes("Google") ? "Google" : "Apple";
                showError(`${provider} login is not configured yet`);
            });
        });

        // Add input focus effects
        document.querySelectorAll(".input-field").forEach(input => {
            input.addEventListener("focus", function() {
                this.parentElement.parentElement.classList.add("focused");
            });
            
            input.addEventListener("blur", function() {
                this.parentElement.parentElement.classList.remove("focused");
            });
        });

        // Keyboard shortcuts
        document.addEventListener("keydown", function(e) {
            // Escape key closes modals
            if (e.key === "Escape") {
                document.getElementById("loadingOverlay").classList.add("hidden");
                document.getElementById("successModal").classList.add("hidden");
            }
        });

        // Auto-focus email field on page load
        window.addEventListener("load", function() {
            document.getElementById("email").focus();
        });
    </script>
';

// Include footer
include 'includes/footer.php';
?>
