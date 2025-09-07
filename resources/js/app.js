import './bootstrap';
import Alpine from 'alpinejs';

// Make Alpine available globally
window.Alpine = Alpine;

// Start Alpine
Alpine.start();

// Modern JavaScript utilities for EcoPoint
class EcoPoint {
    constructor() {
        this.init();
        this.setupEventListeners();
        this.setupAnimations();
    }

    init() {
        console.log('🌱 EcoPoint initialized');
        this.setupTheme();
        this.setupNotifications();
        this.setupFormValidation();
    }

    setupEventListeners() {
        // Smooth scroll for anchor links
        document.addEventListener('click', (e) => {
            if (e.target.matches('a[href^="#"]')) {
                e.preventDefault();
                const target = document.querySelector(e.target.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            }
        });

        // Auto-hide alerts
        document.querySelectorAll('.alert').forEach(alert => {
            setTimeout(() => {
                this.fadeOut(alert);
            }, 5000);
        });

        // Form enhancement
        document.querySelectorAll('.form-input').forEach(input => {
            input.addEventListener('focus', () => {
                input.parentElement.classList.add('focused');
            });
            input.addEventListener('blur', () => {
                input.parentElement.classList.remove('focused');
            });
        });

        // Button click effects
        document.querySelectorAll('.btn-primary, .btn-secondary, .btn-eco').forEach(btn => {
            btn.addEventListener('click', this.createRippleEffect);
        });
    }

    setupAnimations() {
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animate-in');
                }
            });
        }, observerOptions);

        // Observe elements for animation
        document.querySelectorAll('.feature-card, .step-card, .testimonial-card, .card').forEach(el => {
            observer.observe(el);
        });

        // Parallax effect for hero section
        window.addEventListener('scroll', this.handleParallax);
    }

    setupTheme() {
        // Theme switching functionality
        const theme = localStorage.getItem('theme') || 'light';
        document.documentElement.setAttribute('data-theme', theme);
    }

    setupNotifications() {
        // Global notification system
        window.showToast = (message, type = 'success') => {
            const container = document.getElementById('toast-container') || this.createToastContainer();
            const toast = this.createToast(message, type);
            container.appendChild(toast);
            
            // Animate in
            setTimeout(() => {
                toast.classList.remove('translate-x-full', 'opacity-0');
            }, 100);
            
            // Auto remove
            setTimeout(() => {
                this.removeToast(toast);
            }, 5000);
        };

        // Global loading system
        window.showLoading = () => {
            const overlay = document.getElementById('loading-overlay') || this.createLoadingOverlay();
            overlay.classList.remove('hidden');
            overlay.classList.add('flex');
        };

        window.hideLoading = () => {
            const overlay = document.getElementById('loading-overlay');
            if (overlay) {
                overlay.classList.add('hidden');
                overlay.classList.remove('flex');
            }
        };
    }

    setupFormValidation() {
        // Enhanced form validation
        document.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!this.validateForm(form)) {
                    e.preventDefault();
                }
            });

            // Real-time validation
            form.querySelectorAll('input, textarea, select').forEach(field => {
                field.addEventListener('blur', () => this.validateField(field));
                field.addEventListener('input', () => this.clearFieldError(field));
            });
        });
    }

    // Utility Methods
    createRippleEffect(e) {
        const button = e.currentTarget;
        const ripple = document.createElement('span');
        const rect = button.getBoundingClientRect();
        const size = Math.max(rect.width, rect.height);
        const x = e.clientX - rect.left - size / 2;
        const y = e.clientY - rect.top - size / 2;

        ripple.style.cssText = `
            position: absolute;
            width: ${size}px;
            height: ${size}px;
            left: ${x}px;
            top: ${y}px;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 50%;
            transform: scale(0);
            animation: ripple 0.6s linear;
            pointer-events: none;
        `;

        button.style.position = 'relative';
        button.style.overflow = 'hidden';
        button.appendChild(ripple);

        setTimeout(() => {
            ripple.remove();
        }, 600);
    }

    handleParallax() {
        const scrolled = window.pageYOffset;
        const parallaxElements = document.querySelectorAll('.parallax');
        
        parallaxElements.forEach(element => {
            const speed = element.dataset.speed || 0.5;
            element.style.transform = `translateY(${scrolled * speed}px)`;
        });
    }

    createToastContainer() {
        const container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed top-20 right-4 z-50 space-y-2';
        document.body.appendChild(container);
        return container;
    }

    createToast(message, type) {
        const toast = document.createElement('div');
        const typeClasses = {
            success: 'bg-green-100 border-green-200 text-green-800',
            error: 'bg-red-100 border-red-200 text-red-800',
            warning: 'bg-yellow-100 border-yellow-200 text-yellow-800',
            info: 'bg-blue-100 border-blue-200 text-blue-800'
        };

        const icons = {
            success: 'ph-check-circle',
            error: 'ph-x-circle', 
            warning: 'ph-warning-circle',
            info: 'ph-info'
        };

        toast.className = `notification ${typeClasses[type]} transform translate-x-full opacity-0 transition-all duration-300`;
        toast.innerHTML = `
            <div class="flex items-center justify-between p-4 rounded-xl border backdrop-blur-sm">
                <div class="flex items-center space-x-3">
                    <i class="${icons[type]} text-lg"></i>
                    <span>${message}</span>
                </div>
                <button onclick="this.closest('.notification').remove()" class="ml-4 hover:opacity-70 transition-opacity">
                    <i class="ph-x text-lg"></i>
                </button>
            </div>
        `;

        return toast;
    }

    createLoadingOverlay() {
        const overlay = document.createElement('div');
        overlay.id = 'loading-overlay';
        overlay.className = 'fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden items-center justify-center';
        overlay.innerHTML = `
            <div class="bg-white rounded-2xl p-8 flex flex-col items-center space-y-4 shadow-2xl">
                <div class="w-12 h-12 border-4 border-green-200 border-t-green-600 rounded-full animate-spin"></div>
                <p class="text-slate-600 font-medium">Loading...</p>
            </div>
        `;
        document.body.appendChild(overlay);
        return overlay;
    }

    removeToast(toast) {
        toast.classList.add('translate-x-full', 'opacity-0');
        setTimeout(() => {
            if (toast.parentElement) {
                toast.remove();
            }
        }, 300);
    }

    fadeOut(element, duration = 300) {
        element.style.transition = `opacity ${duration}ms`;
        element.style.opacity = '0';
        setTimeout(() => {
            if (element.parentElement) {
                element.remove();
            }
        }, duration);
    }

    validateForm(form) {
        let isValid = true;
        const fields = form.querySelectorAll('input[required], textarea[required], select[required]');
        
        fields.forEach(field => {
            if (!this.validateField(field)) {
                isValid = false;
            }
        });

        return isValid;
    }

    validateField(field) {
        const value = field.value.trim();
        const type = field.type;
        let isValid = true;
        let message = '';

        // Required validation
        if (field.hasAttribute('required') && !value) {
            isValid = false;
            message = 'This field is required';
        }

        // Email validation
        if (type === 'email' && value && !this.isValidEmail(value)) {
            isValid = false;
            message = 'Please enter a valid email address';
        }

        // Phone validation
        if (type === 'tel' && value && !this.isValidPhone(value)) {
            isValid = false;
            message = 'Please enter a valid phone number';
        }

        // Minimum length validation
        const minLength = field.getAttribute('minlength');
        if (minLength && value.length < parseInt(minLength)) {
            isValid = false;
            message = `Minimum length is ${minLength} characters`;
        }

        this.showFieldValidation(field, isValid, message);
        return isValid;
    }

    clearFieldError(field) {
        const errorElement = field.parentElement.querySelector('.form-error');
        if (errorElement) {
            errorElement.remove();
        }
        field.classList.remove('border-red-500', 'ring-red-200');
    }

    showFieldValidation(field, isValid, message) {
        this.clearFieldError(field);

        if (!isValid) {
            field.classList.add('border-red-500', 'ring-red-200');
            const errorElement = document.createElement('div');
            errorElement.className = 'form-error';
            errorElement.textContent = message;
            field.parentElement.appendChild(errorElement);
        } else {
            field.classList.remove('border-red-500', 'ring-red-200');
            field.classList.add('border-green-500', 'ring-green-200');
            setTimeout(() => {
                field.classList.remove('border-green-500', 'ring-green-200');
            }, 2000);
        }
    }

    isValidEmail(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    }

    isValidPhone(phone) {
        const phoneRegex = /^[\+]?[1-9][\d]{0,15}$/;
        return phoneRegex.test(phone.replace(/[\s\-\(\)]/g, ''));
    }

    // Public API methods
    static showNotification(message, type = 'success') {
        if (window.showToast) {
            window.showToast(message, type);
        }
    }

    static showLoader() {
        if (window.showLoading) {
            window.showLoading();
        }
    }

    static hideLoader() {
        if (window.hideLoading) {
            window.hideLoading();
        }
    }
}

// Initialize EcoPoint when DOM is ready
document.addEventListener('DOMContentLoaded', () => {
    window.ecoPoint = new EcoPoint();
});

// Add ripple animation CSS
const style = document.createElement('style');
style.textContent = `
    @keyframes ripple {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    .animate-in {
        opacity: 1;
        transform: translateY(0);
        transition: all 0.6s ease-out;
    }
    
    .animate-in:not(.animate-in) {
        opacity: 0;
        transform: translateY(20px);
    }
    
    .focused {
        transform: scale(1.02);
        transition: transform 0.2s ease;
    }
`;
document.head.appendChild(style);

// Export for use in other files
export default EcoPoint;
