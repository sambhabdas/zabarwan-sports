// Zabarwan Main JavaScript

$(document).ready(function() {
    // Initialize all components
    fixScrollIssues();
    initMobileMenu();
    initAOS();
    initScrollAnimations();
    initProductInteractions();
    initNewsletterForm();
    initCartFunctionality();
    initSearchFunctionality();
    initSmoothScrolling();
    initLoadingAnimations();
});

// Initialize AOS (Animate On Scroll)
function initAOS() {
    if (typeof AOS !== 'undefined') {
        // Detect device capabilities for performance optimization
        const isMobile = /Android|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
        const isLowPerformanceDevice = navigator.hardwareConcurrency && navigator.hardwareConcurrency < 4;
        
        AOS.init({
            duration: isMobile ? 600 : 800,
            easing: 'ease-out-cubic',
            once: false, // Changed to false so animations happen every time
            offset: isMobile ? 50 : 100,
            delay: 0,
            anchorPlacement: 'top-bottom',
            startEvent: 'DOMContentLoaded',
            useClassNames: false,
            disableMutationObserver: false,
            debounceDelay: 50,
            throttleDelay: 99,
            mirror: true, // Enable reverse animations when scrolling back up
            disable: function() {
                // Disable AOS on very small screens or low-performance devices
                return window.innerWidth < 576 || isLowPerformanceDevice;
            }
        });
        
        // Debounced refresh function for better performance
        const debouncedRefresh = debounce(() => {
            AOS.refresh();
        }, 250);
        
        // Refresh AOS on window resize and orientation change
        $(window).on('resize orientationchange', debouncedRefresh);
        
        // Add scroll performance optimization
        let ticking = false;
        function updateAOS() {
            if (!ticking) {
                requestAnimationFrame(() => {
                    AOS.refresh();
                    ticking = false;
                });
                ticking = true;
            }
        }
        
        // Refresh AOS when new content is loaded dynamically
        $(document).on('contentChanged', updateAOS);
        
        // Add scroll direction detection for enhanced animations
        let lastScrollTop = 0;
        $(window).on('scroll', throttle(function() {
            const scrollTop = $(this).scrollTop();
            const scrollDirection = scrollTop > lastScrollTop ? 'down' : 'up';
            
            // Add scroll direction class to body for CSS targeting
            $('body').removeClass('scroll-up scroll-down').addClass('scroll-' + scrollDirection);
            
            lastScrollTop = scrollTop;
        }, 16)); // 60fps
        
        // Enhanced intersection observer for better control
        if ('IntersectionObserver' in window) {
            const observerOptions = {
                root: null,
                rootMargin: '0px 0px -10% 0px',
                threshold: [0, 0.25, 0.5, 0.75, 1]
            };
            
            const animationObserver = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    const element = entry.target;
                    const intersectionRatio = entry.intersectionRatio;
                    
                    // Add progressive animation based on intersection ratio
                    if (intersectionRatio > 0.1) {
                        element.style.setProperty('--aos-progress', intersectionRatio);
                    }
                });
            }, observerOptions);
            
            // Observe all AOS elements
            setTimeout(() => {
                $('[data-aos]').each(function() {
                    animationObserver.observe(this);
                });
            }, 100);
        }
        
        console.log('AOS initialized successfully with bidirectional animations!');
    } else {
        console.warn('AOS library not loaded');
    }
}

// Fix scroll issues
function fixScrollIssues() {
    // Ensure basic scroll functionality
    $('html, body').css({
        'overflow-y': 'auto',
        'height': 'auto'
    });
    
    // Remove any classes that might block scrolling
    $(document.body).removeClass('overflow-hidden');
    $('html').removeClass('overflow-hidden');
}

// Mobile Menu Functionality
function initMobileMenu() {
    const $mobileMenuBtn = $('#mobile-menu-btn');
    const $mobileMenu = $('#mobile-menu');
    
    if ($mobileMenuBtn.length && $mobileMenu.length) {
        $mobileMenuBtn.on('click', function() {
            const isOpen = $mobileMenu.hasClass('mobile-menu-enter');
            
            if (isOpen) {
                closeMobileMenu();
            } else {
                openMobileMenu();
            }
        });
        
        // Close menu when clicking on links
        $mobileMenu.find('a').on('click', closeMobileMenu);
        
        // Close menu when clicking outside
        $(document).on('click', function(e) {
            if (!$mobileMenu[0].contains(e.target) && !$mobileMenuBtn[0].contains(e.target)) {
                closeMobileMenu();
            }
        });
    }
}

function openMobileMenu() {
    const $mobileMenu = $('#mobile-menu');
    $mobileMenu.removeClass('mobile-menu-exit')
               .addClass('mobile-menu-enter')
               .css({
                   'transform': 'translateY(0)',
                   'opacity': '1',
                   'visibility': 'visible'
               });
    
    // Change hamburger to X
    $('#mobile-menu-btn i').removeClass('fa-bars').addClass('fa-times');
}

function closeMobileMenu() {
    const $mobileMenu = $('#mobile-menu');
    $mobileMenu.removeClass('mobile-menu-enter')
               .addClass('mobile-menu-exit')
               .css({
                   'transform': 'translateY(-100%)',
                   'opacity': '0',
                   'visibility': 'hidden'
               });
    
    // Change X back to hamburger
    $('#mobile-menu-btn i').removeClass('fa-times').addClass('fa-bars');
}

// Scroll Animations
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                $(entry.target).addClass('revealed');
                
                // Add stagger effect for multiple elements
                const $target = $(entry.target);
                const siblings = $target.parent().children();
                const index = siblings.index($target);
                $target.css('animation-delay', `${index * 0.1}s`);
            }
        });
    }, observerOptions);
    
    // Observe elements that should animate on scroll
    $('.product-card-hover, .category-card, .bg-white.rounded-2xl').each(function() {
        $(this).addClass('scroll-reveal');
        observer.observe(this);
    });
}

// Product Interactions
function initProductInteractions() {
    $('.product-card-hover').each(function() {
        const $card = $(this);
        
        // Add to cart functionality
        const $addToCartBtn = $card.find('button').filter(function() {
            return $(this).text().includes('Add to Cart');
        });
        
        if ($addToCartBtn.length) {
            $addToCartBtn.on('click', function(e) {
                e.preventDefault();
                addToCart($card[0]);
            });
        }
        
        // Quick view functionality
        $card.on('dblclick', function() {
            showQuickView(this);
        });
        
        // Wishlist functionality
        addWishlistButton(this);
    });
}

function addToCart(productCard) {
    const $productCard = $(productCard);
    const productName = $productCard.find('h3').text();
    const productPrice = $productCard.find('.text-2xl.font-bold').text();
    const $button = $productCard.find('button');
    
    // Visual feedback
    $button.html('<i class="fas fa-check mr-2"></i>Added!')
           .addClass('bg-green-600 hover:bg-green-700')
           .removeClass('bg-zabarwan-blue hover:bg-blue-700');
    
    // Update cart count
    updateCartCount();
    
    // Show success message
    showToast(`${productName} added to cart!`, 'success');
    
    // Reset button after 2 seconds
    setTimeout(() => {
        $button.html('Add to Cart')
               .removeClass('bg-green-600 hover:bg-green-700')
               .addClass('bg-zabarwan-blue hover:bg-blue-700');
    }, 2000);
}

function addWishlistButton(productCard) {
    const $productCard = $(productCard);
    const $wishlistBtn = $('<button><i class="far fa-heart"></i></button>')
        .addClass('absolute top-4 right-4 w-10 h-10 bg-white/80 hover:bg-white rounded-full flex items-center justify-center text-gray-600 hover:text-red-500 transition-colors duration-200 shadow-md');
    
    $productCard.css('position', 'relative').append($wishlistBtn);
    
    $wishlistBtn.on('click', function(e) {
        e.stopPropagation();
        toggleWishlist(this);
    });
}

function toggleWishlist(button) {
    const $icon = $(button).find('i');
    const isLiked = $icon.hasClass('fas');
    
    if (isLiked) {
        $icon.removeClass('fas text-red-500').addClass('far text-gray-600');
        showToast('Removed from wishlist', 'info');
    } else {
        $icon.removeClass('far text-gray-600').addClass('fas text-red-500');
        showToast('Added to wishlist!', 'success');
    }
}

function showQuickView(productCard) {
    const $productCard = $(productCard);
    const productName = $productCard.find('h3').text();
    const productPrice = $productCard.find('.text-2xl.font-bold').text();
    
    // Create modal
    const $modal = $(`
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50 p-4">
            <div class="bg-white rounded-3xl p-8 max-w-md w-full transform scale-95 opacity-0 transition-all duration-300">
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-2xl font-bold text-gray-900">${productName}</h3>
                    <button class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
                </div>
                <div class="text-center mb-6">
                    <div class="text-3xl font-bold text-gray-900 mb-2">${productPrice}</div>
                    <div class="flex justify-center items-center mb-4">
                        <div class="flex text-yellow-400">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                        <span class="text-gray-600 text-sm ml-2">(Reviews)</span>
                    </div>
                </div>
                <div class="space-y-4">
                    <button class="w-full bg-zabarwan-blue hover:bg-blue-700 text-white py-3 rounded-xl font-semibold transition-colors duration-200">
                        Add to Cart
                    </button>
                    <button class="w-full border-2 border-zabarwan-blue text-zabarwan-blue hover:bg-zabarwan-blue hover:text-white py-3 rounded-xl font-semibold transition-colors duration-200">
                        View Details
                    </button>
                </div>
            </div>
        </div>
    `);
    
    $('body').append($modal);
    
    // Animate in
    setTimeout(() => {
        $modal.find('div').removeClass('scale-95 opacity-0').addClass('scale-100 opacity-100');
    }, 10);
    
    // Close functionality
    $modal.find('button').first().on('click', () => closeModal($modal[0]));
    $modal.on('click', (e) => {
        if (e.target === $modal[0]) closeModal($modal[0]);
    });
}

function closeModal(modal) {
    const $modal = $(modal);
    $modal.find('div').addClass('scale-95 opacity-0').removeClass('scale-100 opacity-100');
    
    setTimeout(() => {
        $modal.remove();
    }, 300);
}

// Newsletter Form
function initNewsletterForm() {
    const $newsletterForm = $('section input[type="email"]');
    const $subscribeBtn = $('section input[type="email"] + button');
    
    if ($newsletterForm.length && $subscribeBtn.length) {
        $subscribeBtn.on('click', function(e) {
            e.preventDefault();
            const email = $newsletterForm.val().trim();
            
            if (validateEmail(email)) {
                subscribeToNewsletter(email);
            } else {
                showToast('Please enter a valid email address', 'error');
            }
        });
        
        $newsletterForm.on('keypress', function(e) {
            if (e.key === 'Enter') {
                $subscribeBtn.trigger('click');
            }
        });
    }
}

function subscribeToNewsletter(email) {
    const $subscribeBtn = $('section input[type="email"] + button');
    const originalText = $subscribeBtn.text();
    
    // Show loading state
    $subscribeBtn.html('<i class="fas fa-spinner fa-spin mr-2"></i>Subscribing...').prop('disabled', true);
    
    // Simulate API call
    setTimeout(() => {
        showToast('Successfully subscribed to newsletter!', 'success');
        $('section input[type="email"]').val('');
        
        $subscribeBtn.html('<i class="fas fa-check mr-2"></i>Subscribed!');
        
        setTimeout(() => {
            $subscribeBtn.text(originalText).prop('disabled', false);
        }, 2000);
    }, 1500);
}

function validateEmail(email) {
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return emailRegex.test(email);
}

// Cart Functionality
function initCartFunctionality() {
    const $cartBtn = $('button[class*="fa-shopping-cart"]');
    
    if ($cartBtn.length) {
        $cartBtn.on('click', function() {
            showCart();
        });
    }
}

function updateCartCount() {
    const $cartBadge = $('.absolute.-top-2.-right-2');
    if ($cartBadge.length) {
        const currentCount = parseInt($cartBadge.text()) || 0;
        $cartBadge.text(currentCount + 1);
        
        // Animate the badge
        $cartBadge.css('transform', 'scale(1.5)');
        setTimeout(() => {
            $cartBadge.css('transform', 'scale(1)');
        }, 200);
    }
}

function showCart() {
    showToast('Cart functionality coming soon!', 'info');
}

// Search Functionality
function initSearchFunctionality() {
    const $searchBtn = $('.fa-search').parent();
    
    if ($searchBtn.length) {
        $searchBtn.on('click', function() {
            showSearchModal();
        });
    }
}

function showSearchModal() {
    const $searchModal = $(`
        <div class="fixed inset-0 bg-black/50 flex items-start justify-center z-50 pt-20">
            <div class="bg-white rounded-3xl p-6 max-w-2xl w-full mx-4 transform -translate-y-10 opacity-0 transition-all duration-300">
                <div class="flex items-center mb-6">
                    <i class="fas fa-search text-gray-400 text-xl mr-4"></i>
                    <input type="text" placeholder="Search products..." class="flex-1 text-xl outline-none">
                    <button class="text-gray-500 hover:text-gray-700 text-2xl ml-4">&times;</button>
                </div>
                <div class="space-y-4">
                    <div class="text-gray-600">Popular searches:</div>
                    <div class="flex flex-wrap gap-2">
                        <span class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-full text-sm cursor-pointer transition-colors">Cricket Ball</span>
                        <span class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-full text-sm cursor-pointer transition-colors">Badminton</span>
                        <span class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-full text-sm cursor-pointer transition-colors">Swimming</span>
                        <span class="bg-gray-100 hover:bg-gray-200 px-4 py-2 rounded-full text-sm cursor-pointer transition-colors">Yoga Mat</span>
                    </div>
                </div>
            </div>
        </div>
    `);
    
    $('body').append($searchModal);
    
    // Animate in
    setTimeout(() => {
        $searchModal.find('div').removeClass('-translate-y-10 opacity-0').addClass('translate-y-0 opacity-100');
        
        // Focus on input
        $searchModal.find('input').focus();
    }, 10);
    
    // Close functionality
    $searchModal.find('button').on('click', () => closeModal($searchModal[0]));
    $searchModal.on('click', (e) => {
        if (e.target === $searchModal[0]) closeModal($searchModal[0]);
    });
    
    // Search functionality
    $searchModal.find('input').on('input', function() {
        // Implement real-time search here
        console.log('Searching for:', $(this).val());
    });
}

// Smooth Scrolling
function initSmoothScrolling() {
    // Enable smooth scrolling for anchor links
    $('a[href^="#"]').on('click', function(e) {
        e.preventDefault();
        const targetId = $(this).attr('href');
        const $targetElement = $(targetId);
        
        if ($targetElement.length) {
            const offsetTop = $targetElement.offset().top - 80; // Account for fixed header
            
            $('html, body').animate({
                scrollTop: offsetTop
            }, 800);
            
            // Close mobile menu if open
            closeMobileMenu();
        }
    });
}

// Loading Animations
function initLoadingAnimations() {
    // Add loading class to body initially
    $('body').addClass('loading');
    
    // Remove loading class after page is fully loaded
    $(window).on('load', function() {
        setTimeout(() => {
            $('body').removeClass('loading');
        }, 500);
    });
}

// Toast Notifications
function showToast(message, type = 'info') {
    const bgColor = {
        success: 'bg-green-500',
        error: 'bg-red-500',
        info: 'bg-blue-500',
        warning: 'bg-yellow-500'
    }[type];
    
    const $toast = $(`
        <div class="fixed top-20 right-4 ${bgColor} text-white px-6 py-4 rounded-xl shadow-lg z-50 transform translate-x-full opacity-0 transition-all duration-300">
            <div class="flex items-center">
                <i class="fas fa-${getToastIcon(type)} mr-3"></i>
                <span>${message}</span>
                <button class="ml-4 text-white/80 hover:text-white">&times;</button>
            </div>
        </div>
    `);
    
    $('body').append($toast);
    
    // Animate in
    setTimeout(() => {
        $toast.removeClass('translate-x-full opacity-0').addClass('translate-x-0 opacity-100');
    }, 10);
    
    // Auto remove after 5 seconds
    const autoRemove = setTimeout(() => {
        removeToast($toast[0]);
    }, 5000);
    
    // Manual close
    $toast.find('button').on('click', () => {
        clearTimeout(autoRemove);
        removeToast($toast[0]);
    });
}

function getToastIcon(type) {
    const icons = {
        success: 'check-circle',
        error: 'exclamation-circle',
        info: 'info-circle',
        warning: 'exclamation-triangle'
    };
    return icons[type] || 'info-circle';
}

function removeToast(toast) {
    const $toast = $(toast);
    $toast.addClass('translate-x-full opacity-0');
    setTimeout(() => {
        $toast.remove();
    }, 300);
}

// Utility Functions
function debounce(func, wait) {
    let timeout;
    return function executedFunction(...args) {
        const later = () => {
            clearTimeout(timeout);
            func(...args);
        };
        clearTimeout(timeout);
        timeout = setTimeout(later, wait);
    };
}

function throttle(func, limit) {
    let inThrottle;
    return function() {
        const args = arguments;
        const context = this;
        if (!inThrottle) {
            func.apply(context, args);
            inThrottle = true;
            setTimeout(() => inThrottle = false, limit);
        }
    }
}

// Performance optimizations
const debouncedScroll = debounce(() => {
    // Handle scroll events
}, 100);

$(window).on('scroll', debouncedScroll);

// Lazy loading for images
function initLazyLoading() {
    const imageObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const $img = $(entry.target);
                $img.attr('src', $img.data('src')).removeClass('loading');
                imageObserver.unobserve(entry.target);
            }
        });
    });
    
    $('img[data-src]').each(function() {
        imageObserver.observe(this);
    });
}

// Initialize lazy loading
initLazyLoading();

// Service Worker Registration (for PWA capabilities)
if ('serviceWorker' in navigator && location.protocol !== 'file:') {
    $(window).on('load', () => {
        navigator.serviceWorker.register('./sw.js')
            .then(registration => {
                console.log('SW registered: ', registration);
            })
            .catch(registrationError => {
                console.log('SW registration failed: ', registrationError);
            });
    });
} else if (location.protocol === 'file:') {
    console.log('Service Worker registration skipped: Please serve this app through a web server for PWA functionality.');
}

// Analytics tracking (placeholder)
function trackEvent(eventName, properties = {}) {
    // Implement your analytics tracking here
    console.log('Track event:', eventName, properties);
}

// Error handling
$(window).on('error', function(e) {
    console.error('JavaScript error:', e.originalEvent.error);
    // You could send this to an error tracking service
});

// Keyboard accessibility
$(document).on('keydown', function(e) {
    // ESC key closes modals
    if (e.key === 'Escape') {
        $('.fixed.inset-0').each(function() {
            if ($(this).css('display') !== 'none') {
                closeModal(this);
            }
        });
        closeMobileMenu();
    }
});

// Touch gestures for mobile
let touchStartX = 0;
let touchStartY = 0;

$(document).on('touchstart', function(e) {
    touchStartX = e.originalEvent.touches[0].clientX;
    touchStartY = e.originalEvent.touches[0].clientY;
});

$(document).on('touchend', function(e) {
    if (!touchStartX || !touchStartY) return;
    
    const touchEndX = e.originalEvent.changedTouches[0].clientX;
    const touchEndY = e.originalEvent.changedTouches[0].clientY;
    
    const deltaX = touchStartX - touchEndX;
    const deltaY = touchStartY - touchEndY;
    
    // Swipe left to close mobile menu
    if (Math.abs(deltaX) > Math.abs(deltaY) && deltaX > 50) {
        closeMobileMenu();
    }
    
    touchStartX = 0;
    touchStartY = 0;
});

// Initialize Owl Carousel for testimonials
$(document).ready(function(){
    $('.testimonials-carousel').owlCarousel({
        loop: true,
        margin: 10,
        nav: true,
        dots: true,
        autoplay: true,
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        navText: [
            '<i class="fas fa-chevron-left"></i>',
            '<i class="fas fa-chevron-right"></i>'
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

// Force enable scrolling on window load
$(window).on('load', function() {
    setTimeout(function() {
        fixScrollIssues();
    }, 100);
});

console.log('Zabarwan website initialized successfully!');
