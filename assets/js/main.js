// DeveloperPortfolio Main JavaScript - Enhanced
document.addEventListener('DOMContentLoaded', function() {
    
    // Theme Toggle Functionality
    const themeToggle = document.getElementById('theme-toggle');
    const currentTheme = localStorage.getItem('theme') || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light');
    
    // Set initial theme
    document.documentElement.setAttribute('data-theme', currentTheme);
    
    themeToggle.addEventListener('click', function() {
        const currentTheme = document.documentElement.getAttribute('data-theme');
        const newTheme = currentTheme === 'dark' ? 'light' : 'dark';
        
        document.documentElement.setAttribute('data-theme', newTheme);
        localStorage.setItem('theme', newTheme);
        
        // Add animation class
        this.classList.add('theme-switching');
        setTimeout(() => {
            this.classList.remove('theme-switching');
        }, 300);
    });
    
    // Mobile Menu Toggle - Enhanced
    const menuToggle = document.querySelector('.menu-toggle');
    const primaryMenu = document.querySelector('.primary-menu-container');
    const mobileOverlay = document.createElement('div');
    mobileOverlay.className = 'mobile-menu-overlay';
    document.body.appendChild(mobileOverlay);
    
    function toggleMobileMenu() {
        const isExpanded = menuToggle.getAttribute('aria-expanded') === 'true';
        
        menuToggle.setAttribute('aria-expanded', !isExpanded);
        primaryMenu.classList.toggle('active');
        mobileOverlay.classList.toggle('active');
        document.body.style.overflow = !isExpanded ? 'hidden' : '';
        
        // Add animation class
        if (!isExpanded) {
            primaryMenu.style.animation = 'slideDown 0.3s ease-out';
        }
    }
    
    if (menuToggle && primaryMenu) {
        menuToggle.addEventListener('click', toggleMobileMenu);
        
        // Close menu when clicking overlay
        mobileOverlay.addEventListener('click', function() {
            if (primaryMenu.classList.contains('active')) {
                toggleMobileMenu();
            }
        });
        
        // Close menu when clicking escape key
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && primaryMenu.classList.contains('active')) {
                toggleMobileMenu();
            }
        });
        
        // Close menu when clicking on menu links (for single page navigation)
        const menuLinks = primaryMenu.querySelectorAll('a[href^="#"]');
        menuLinks.forEach(link => {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 1023) {
                    toggleMobileMenu();
                }
            });
        });
    }
    
    // Header Scroll Effect - Enhanced
    function initHeaderScroll() {
        const header = document.querySelector('.site-header');
        let lastScrollY = window.scrollY;
        let ticking = false;
        
        function updateHeader() {
            if (window.scrollY > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
            
            lastScrollY = window.scrollY;
            ticking = false;
        }
        
        function onScroll() {
            if (!ticking) {
                requestAnimationFrame(updateHeader);
                ticking = true;
            }
        }
        
        window.addEventListener('scroll', onScroll, { passive: true });
        
        // Initial check
        updateHeader();
    }
    
    // Typing Animation for Hero Section
    function initTypingAnimation() {
        const typedElement = document.querySelector('.typed-text');
        if (!typedElement) return;
        
        const professions = JSON.parse(typedElement.getAttribute('data-professions') || '["Developer", "Designer", "Freelancer"]');
        if (professions.length === 0) return;
        
        let currentProfession = 0;
        let currentChar = 0;
        let isDeleting = false;
        let typingSpeed = 100;
        let pauseTime = 2000;
        
        function type() {
            const currentText = professions[currentProfession];
            
            if (isDeleting) {
                typedElement.textContent = currentText.substring(0, currentChar - 1);
                currentChar--;
                typingSpeed = 50;
            } else {
                typedElement.textContent = currentText.substring(0, currentChar + 1);
                currentChar++;
                typingSpeed = 100;
            }
            
            if (!isDeleting && currentChar === currentText.length) {
                isDeleting = true;
                typingSpeed = pauseTime;
            } else if (isDeleting && currentChar === 0) {
                isDeleting = false;
                currentProfession = (currentProfession + 1) % professions.length;
                typingSpeed = 500;
            }
            
            setTimeout(type, typingSpeed);
        }
        
        // Start typing animation after a delay
        setTimeout(type, 1000);
    }
    
    // Smooth Scrolling for Anchor Links - Enhanced
    function initSmoothScroll() {
        const anchorLinks = document.querySelectorAll('a[href^="#"]');
        
        anchorLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#' || targetId === '#0') return;
                
                const targetElement = document.querySelector(targetId);
                if (targetElement) {
                    e.preventDefault();
                    
                    const headerHeight = document.querySelector('.site-header').offsetHeight;
                    const targetPosition = targetElement.offsetTop - headerHeight - 20;
                    
                    window.scrollTo({
                        top: targetPosition,
                        behavior: 'smooth'
                    });
                    
                    // Update URL without page jump
                    history.pushState(null, null, targetId);
                }
            });
        });
    }
    
    // Skills Animation on Scroll - Enhanced
    function initSkillsAnimation() {
        const skillItems = document.querySelectorAll('.skill-item');
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const progressBar = entry.target.querySelector('.skill-progress');
                    const percentage = progressBar.getAttribute('data-percentage') || progressBar.style.width;
                    
                    progressBar.style.transform = `scaleX(${percentage / 100})`;
                    entry.target.classList.add('animate');
                    
                    // Stop observing after animation
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: 0.3,
            rootMargin: '0px 0px -50px 0px'
        });
        
        skillItems.forEach(item => {
            // Set initial data-percentage from CSS if not set
            const progressBar = item.querySelector('.skill-progress');
            if (!progressBar.getAttribute('data-percentage')) {
                const percentage = item.querySelector('.skill-percentage').textContent.replace('%', '');
                progressBar.setAttribute('data-percentage', percentage);
            }
            observer.observe(item);
        });
    }
    
    // Projects Filtering - Enhanced
    function initProjectsFilter() {
        const filterButtons = document.querySelectorAll('.filter-btn');
        const projectCards = document.querySelectorAll('.project-card');
        
        filterButtons.forEach(button => {
            button.addEventListener('click', function() {
                // Update active button
                filterButtons.forEach(btn => btn.classList.remove('active'));
                this.classList.add('active');
                
                const filterValue = this.getAttribute('data-filter');
                
                // Filter projects with animation
                projectCards.forEach(card => {
                    const projectType = card.getAttribute('data-type');
                    
                    if (filterValue === 'all' || projectType === filterValue) {
                        card.style.display = 'block';
                        setTimeout(() => {
                            card.style.opacity = '1';
                            card.style.transform = 'translateY(0)';
                        }, 100);
                    } else {
                        card.style.opacity = '0';
                        card.style.transform = 'translateY(20px)';
                        setTimeout(() => {
                            card.style.display = 'none';
                        }, 300);
                    }
                });
                
                // Add subtle animation to grid
                const projectsGrid = document.querySelector('.projects-grid');
                projectsGrid.style.transform = 'scale(0.98)';
                setTimeout(() => {
                    projectsGrid.style.transform = 'scale(1)';
                }, 300);
            });
        });
    }
    
    // Contact Form Handling - Enhanced
    function initContactForm() {
        const contactForm = document.getElementById('contact-form');
        
        if (contactForm) {
            // Add input validation styles
            const inputs = contactForm.querySelectorAll('.form-input, .form-textarea');
            inputs.forEach(input => {
                input.addEventListener('blur', function() {
                    if (this.value.trim() !== '') {
                        this.classList.add('has-value');
                    } else {
                        this.classList.remove('has-value');
                    }
                });
                
                input.addEventListener('input', function() {
                    this.setCustomValidity('');
                });
            });
            
            contactForm.addEventListener('submit', function(e) {
                e.preventDefault();
                
                const formData = new FormData(this);
                const submitButton = this.querySelector('button[type="submit"]');
                
                // Add loading state
                const originalText = submitButton.textContent;
                submitButton.textContent = 'Sending...';
                submitButton.disabled = true;
                submitButton.classList.add('loading');
                
                // Simulate form submission (replace with actual AJAX call)
                setTimeout(() => {
                    // Show success message
                    const successMessage = document.createElement('div');
                    successMessage.className = 'form-success';
                    successMessage.innerHTML = `
                        <div style="background: #10b981; color: white; padding: 1rem; border-radius: 8px; margin-top: 1rem;">
                            <strong>Success!</strong> Thank you for your message. I'll get back to you soon.
                        </div>
                    `;
                    contactForm.appendChild(successMessage);
                    
                    // Reset form
                    this.reset();
                    submitButton.textContent = originalText;
                    submitButton.disabled = false;
                    submitButton.classList.remove('loading');
                    
                    // Remove success message after 5 seconds
                    setTimeout(() => {
                        successMessage.remove();
                    }, 5000);
                }, 2000);
            });
        }
    }
    
    // Lazy Loading for Images
    function initLazyLoading() {
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            document.querySelectorAll('img[data-src]').forEach(img => {
                imageObserver.observe(img);
            });
        }
    }
    
    // Scroll Animations - Enhanced
    function initScrollAnimations() {
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.animationPlayState = 'running';
                    observer.unobserve(entry.target);
                }
            });
        }, observerOptions);
        
        // Observe all animated elements
        document.querySelectorAll('.fade-in-up, .fade-in-down, .fade-in-left, .fade-in-right').forEach(el => {
            el.style.animationPlayState = 'paused';
            observer.observe(el);
        });
    }
    
    // Responsive Image Handling
    function initResponsiveImages() {
        // Add responsive image handling
        const images = document.querySelectorAll('img');
        images.forEach(img => {
            if (!img.hasAttribute('loading')) {
                img.setAttribute('loading', 'lazy');
            }
        });
    }
    
    // Initialize all functionality
    function init() {
        initTypingAnimation();
        initSmoothScroll();
        initSkillsAnimation();
        initProjectsFilter();
        initContactForm();
        initHeaderScroll();
        initLazyLoading();
        initScrollAnimations();
        initResponsiveImages();
        
        // Add CSS for animations
        const style = document.createElement('style');
        style.textContent = `
            @keyframes slideDown {
                from {
                    opacity: 0;
                    transform: translateY(-20px);
                }
                to {
                    opacity: 1;
                    transform: translateY(0);
                }
            }
            
            .theme-switching {
                transform: scale(0.9);
            }
            
            .form-input.has-value,
            .form-textarea.has-value {
                border-color: #10b981;
            }
        `;
        document.head.appendChild(style);
    }
    
    // Initialize when DOM is ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
    
    // Handle window resize
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(function() {
            // Close mobile menu on resize to desktop
            if (window.innerWidth > 1023 && primaryMenu && primaryMenu.classList.contains('active')) {
                toggleMobileMenu();
            }
        }, 250);
    });
    
    // Add loading class to body for initial load animation
    window.addEventListener('load', function() {
        document.body.classList.add('loaded');
    });
});

// Service Worker Registration (optional)
if ('serviceWorker' in navigator) {
    window.addEventListener('load', function() {
        navigator.serviceWorker.register('/sw.js').then(function(registration) {
            console.log('SW registered: ', registration);
        }).catch(function(registrationError) {
            console.log('SW registration failed: ', registrationError);
        });
    });
}