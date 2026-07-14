/**
 * EightD Main JavaScript
 * Clean static site functionality
 */

(function() {
    'use strict';

    // ============================================
    // CONFIGURATION
    // ============================================
    const CONFIG = {
        heroSlideInterval: 5000,
        counterDuration: 2000,
        scrollAnimationThreshold: 0.2
    };

    // ============================================
    // DOM READY
    // ============================================
    document.addEventListener('DOMContentLoaded', function() {
        initMobileMenu();
        initHeroSlideshow();
        initAirfreightCarousel();
        initCounters();
        initScrollAnimations();
        initPartnersCarousel();
        initModals();
        setActivePage();
    });

    // ============================================
    // MOBILE MENU
    // ============================================
    function initMobileMenu() {
        const menuToggle = document.querySelector('.menu-toggle');
        const mobileNav = document.querySelector('.mobile-nav');

        if (!menuToggle || !mobileNav) return;

        menuToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            mobileNav.classList.toggle('active');
            
            // Toggle aria-expanded
            const isExpanded = this.classList.contains('active');
            this.setAttribute('aria-expanded', isExpanded);
        });

        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!menuToggle.contains(e.target) && !mobileNav.contains(e.target)) {
                menuToggle.classList.remove('active');
                mobileNav.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });

        // Close menu on escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                menuToggle.classList.remove('active');
                mobileNav.classList.remove('active');
                menuToggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // ============================================
    // HERO SLIDESHOW
    // ============================================
    function initHeroSlideshow() {
        const slideshow = document.querySelector('.hero-slideshow');
        if (!slideshow) return;

        const slides = slideshow.querySelectorAll('.slide');
        if (slides.length <= 1) return;

        let currentIndex = 0;

        // Show first slide
        slides[0].classList.add('active');

        // Auto-rotate slides
        setInterval(function() {
            slides[currentIndex].classList.remove('active');
            currentIndex = (currentIndex + 1) % slides.length;
            slides[currentIndex].classList.add('active');
        }, CONFIG.heroSlideInterval);
    }

    // ============================================
    // COUNTER ANIMATION
    // ============================================
    function initCounters() {
        const counters = document.querySelectorAll('.stat-number[data-target]');
        if (!counters.length) return;

        const observerOptions = {
            threshold: CONFIG.scrollAnimationThreshold
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        counters.forEach(counter => observer.observe(counter));
    }

    function animateCounter(element) {
        const targetStr = element.getAttribute('data-target');
        const hasPlusSuffix = targetStr.includes('+');
        const target = parseInt(targetStr);
        const duration = CONFIG.counterDuration;
        const startTime = performance.now();
        const startValue = 0;

        function updateCounter(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);
            
            // Easing function for smooth animation
            const easeOutQuad = progress * (2 - progress);
            const currentValue = Math.floor(startValue + (target - startValue) * easeOutQuad);
            
            element.textContent = currentValue.toLocaleString() + (hasPlusSuffix ? '+' : '');

            if (progress < 1) {
                requestAnimationFrame(updateCounter);
            } else {
                element.textContent = target.toLocaleString() + (hasPlusSuffix ? '+' : '');
            }
        }

        requestAnimationFrame(updateCounter);
    }

    // ============================================
    // SCROLL ANIMATIONS
    // ============================================
    function initScrollAnimations() {
        const animatedElements = document.querySelectorAll('.animate-on-scroll');
        if (!animatedElements.length) return;

        const observerOptions = {
            threshold: CONFIG.scrollAnimationThreshold,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);

        animatedElements.forEach(el => observer.observe(el));
    }

    // ============================================
    // AIRFREIGHT IMAGE CAROUSEL
    // ============================================
    function initAirfreightCarousel() {
        const showcases = document.querySelectorAll('.airfreight-showcase');
        if (!showcases.length) return;

        showcases.forEach(function(showcase) {
            const slides = showcase.querySelectorAll('.airfreight-slide');
            if (slides.length <= 1) return;

            let current = 0;
            slides.forEach(function(slide, index) {
                slide.classList.toggle('active', index === 0);
            });

            setInterval(function() {
                slides[current].classList.remove('active');
                current = (current + 1) % slides.length;
                slides[current].classList.add('active');
            }, 4000);
        });
    }

    // ============================================
    // PARTNERS CAROUSEL
    // ============================================
    function initPartnersCarousel() {
        const carousel = document.querySelector('.partners-carousel');
        if (!carousel) return;

        const track = carousel.querySelector('.partners-track');
        if (!track) return;

        // Clone items for infinite scroll
        const items = track.innerHTML;
        track.innerHTML = items + items;
    }

    // ============================================
    // MODALS
    // ============================================
    function initModals() {
        // Track shipment modal
        const trackBtns = document.querySelectorAll('[data-modal="track"]');
        const trackModal = document.getElementById('track-modal');
        
        trackBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (trackModal) trackModal.classList.add('active');
            });
        });

        // Careers modal
        const careerBtns = document.querySelectorAll('[data-modal="careers"]');
        const careersModal = document.getElementById('careers-modal');
        
        careerBtns.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                if (careersModal) careersModal.classList.add('active');
            });
        });

        // Close modals
        document.querySelectorAll('.modal-close, .modal-overlay').forEach(el => {
            el.addEventListener('click', closeAllModals);
        });

        // Close on escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') closeAllModals();
        });
    }

    function closeAllModals() {
        document.querySelectorAll('.modal.active').forEach(modal => {
            modal.classList.remove('active');
        });
    }

    // ============================================
    // ACTIVE PAGE NAVIGATION
    // ============================================
    function setActivePage() {
        const currentPath = normalizePath(window.location.pathname);
        const navLinks = document.querySelectorAll('.nav-menu a, .mobile-nav a');

        navLinks.forEach(link => {
            const href = link.getAttribute('href') || '';
            const linkPath = normalizePath(getPathFromHref(href));
            link.classList.remove('active');
            
            if (linkPath === currentPath) {
                link.classList.add('active');
            }
        });
    }

    function getPathFromHref(href) {
        try {
            return new URL(href, window.location.origin).pathname;
        } catch (error) {
            return href;
        }
    }

    function normalizePath(path) {
        if (!path) return '/';
        const normalizedPath = path.replace(/\/+$/, '');
        return normalizedPath === '' ? '/' : normalizedPath;
    }

    // ============================================
    // FORM HANDLING
    // ============================================
    window.handleNewsletterSubmit = function(e) {
        e.preventDefault();
        const form = e.target;
        const email = form.querySelector('input[type="email"]').value;
        
        // Here you would typically send to a server
        alert('Thank you for subscribing with: ' + email);
        form.reset();
    };

    window.handleContactSubmit = function(e) {
        e.preventDefault();
        const form = e.target;
        
        // Here you would typically send to a server
        alert('Thank you for your message. We will get back to you soon!');
        form.reset();
    };

    window.handleCareersSubmit = function(e) {
        e.preventDefault();
        const form = e.target;
        
        // Here you would typically send to a server
        alert('Thank you for your application. We will review it and get back to you!');
        form.reset();
        closeAllModals();
    };

    // ============================================
    // SMOOTH SCROLL
    // ============================================
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // ============================================
    // LAZY LOADING IMAGES
    // ============================================
    if ('IntersectionObserver' in window) {
        const lazyImages = document.querySelectorAll('img[data-src]');
        
        const imageObserver = new IntersectionObserver(function(entries) {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    imageObserver.unobserve(img);
                }
            });
        }, {
            rootMargin: '200px 0px'
        });

        lazyImages.forEach(img => imageObserver.observe(img));
    }

})();
