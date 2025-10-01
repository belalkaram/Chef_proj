import './bootstrap';

// Enhanced UI Interactions and Animations
document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize all interactive features
    initScrollAnimations();
    initParallaxEffects();
    initCardInteractions();
    initSearchFunctionality();
    initCookingMode();
    initIngredientChecklist();
    initSmoothScrolling();
    initLoadingAnimations();
    
    console.log('Chief Cook UI Enhanced - Ready to cook! 👨‍🍳');
});

// Scroll-triggered animations
function initScrollAnimations() {
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animate-fade-in-up');
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);

    // Observe all elements that should animate on scroll
    document.querySelectorAll('.recipe-card, .hero-section, .stats-item').forEach(el => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(30px)';
        el.style.transition = 'all 0.6s ease-out';
        observer.observe(el);
    });
}

// Parallax effects for background elements
function initParallaxEffects() {
    const parallaxElements = document.querySelectorAll('.animate-float');
    
    window.addEventListener('scroll', () => {
        const scrolled = window.pageYOffset;
        const rate = scrolled * -0.5;
        
        parallaxElements.forEach((element, index) => {
            const speed = (index + 1) * 0.2;
            element.style.transform = `translateY(${rate * speed}px)`;
        });
    });
}

// Enhanced card interactions
function initCardInteractions() {
    const cards = document.querySelectorAll('.card-3d');
    
    cards.forEach(card => {
        card.addEventListener('mouseenter', function() {
            this.style.transform = 'rotateY(5deg) rotateX(5deg) translateZ(20px)';
            this.style.boxShadow = '0 25px 50px rgba(0, 0, 0, 0.2)';
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'rotateY(0deg) rotateX(0deg) translateZ(0px)';
            this.style.boxShadow = '0 10px 25px rgba(0, 0, 0, 0.1)';
        });
        
        // Add tilt effect based on mouse position
        card.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            
            const rotateX = (y - centerY) / 10;
            const rotateY = (centerX - x) / 10;
            
            this.style.transform = `rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(20px)`;
        });
    });
}

// Search functionality with live filtering
function initSearchFunctionality() {
    const searchInput = document.querySelector('input[placeholder="Search recipes..."]');
    const filterButtons = document.querySelectorAll('.filter-btn');
    
    if (searchInput) {
        let searchTimeout;
        
        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            const query = this.value.toLowerCase();
            
            // Add loading state
            this.classList.add('searching');
            
            searchTimeout = setTimeout(() => {
                filterRecipes(query);
                this.classList.remove('searching');
            }, 300);
        });
    }
    
    // Filter button interactions
    filterButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Remove active state from all buttons
            filterButtons.forEach(btn => btn.classList.remove('active'));
            
            // Add active state to clicked button
            this.classList.add('active');
            
            // Add ripple effect
            createRippleEffect(this, event);
            
            // Filter recipes based on button
            const filter = this.textContent.toLowerCase();
            filterRecipesByCategory(filter);
        });
    });
}

// Cooking mode functionality
function initCookingMode() {
    // Use a more reliable selector for the cooking button
    const startCookingBtns = document.querySelectorAll('button');
    const startCookingBtn = Array.from(startCookingBtns).find(btn => 
        btn.textContent.includes('Start Cooking')
    );
    
    if (startCookingBtn) {
        startCookingBtn.addEventListener('click', function() {
            toggleCookingMode();
        });
    }
}

// Interactive ingredient checklist
function initIngredientChecklist() {
    const ingredientItems = document.querySelectorAll('.ingredient-item');
    
    ingredientItems.forEach(item => {
        const checkbox = item.querySelector('input[type="checkbox"]');
        
        if (checkbox) {
            checkbox.addEventListener('change', function() {
                if (this.checked) {
                    item.classList.add('completed');
                    item.style.opacity = '0.6';
                    item.style.textDecoration = 'line-through';
                    
                    // Add completion animation
                    createCheckmarkAnimation(item);
                } else {
                    item.classList.remove('completed');
                    item.style.opacity = '1';
                    item.style.textDecoration = 'none';
                }
                
                updateProgress();
            });
        }
    });
}

// Smooth scrolling for anchor links
function initSmoothScrolling() {
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Loading animations for page transitions
function initLoadingAnimations() {
    // Add loading spinner for form submissions
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function() {
            const submitBtn = this.querySelector('button[type="submit"]');
            
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Processing...';
                submitBtn.disabled = true;
            }
        });
    });
    
    // Add loading state for AJAX requests
    window.addEventListener('beforeunload', function() {
        document.body.classList.add('loading');
    });
}

// Utility Functions
function filterRecipes(query) {
    const recipeCards = document.querySelectorAll('.recipe-card');
    
    recipeCards.forEach(card => {
        const title = card.querySelector('h3').textContent.toLowerCase();
        const tags = Array.from(card.querySelectorAll('.tag')).map(tag => tag.textContent.toLowerCase());
        
        const matches = title.includes(query) || tags.some(tag => tag.includes(query));
        
        if (matches || query === '') {
            card.style.display = 'block';
            card.classList.add('animate-fade-in-up');
        } else {
            card.style.display = 'none';
        }
    });
}

function filterRecipesByCategory(category) {
    const recipeCards = document.querySelectorAll('.recipe-card');
    
    recipeCards.forEach(card => {
        const tags = Array.from(card.querySelectorAll('.tag')).map(tag => tag.textContent.toLowerCase());
        
        if (category === 'all' || tags.includes(category)) {
            card.style.display = 'block';
            card.classList.add('animate-fade-in-up');
        } else {
            card.style.display = 'none';
        }
    });
}

function createRippleEffect(element, event) {
    const ripple = document.createElement('span');
    const rect = element.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    const x = event.clientX - rect.left - size / 2;
    const y = event.clientY - rect.top - size / 2;
    
    ripple.style.width = ripple.style.height = size + 'px';
    ripple.style.left = x + 'px';
    ripple.style.top = y + 'px';
    ripple.classList.add('ripple');
    
    element.appendChild(ripple);
    
    setTimeout(() => {
        ripple.remove();
    }, 600);
}

function createCheckmarkAnimation(element) {
    const checkmark = document.createElement('div');
    checkmark.innerHTML = '<i class="fas fa-check"></i>';
    checkmark.classList.add('checkmark-animation');
    
    element.appendChild(checkmark);
    
    setTimeout(() => {
        checkmark.remove();
    }, 1000);
}

function toggleCookingMode() {
    document.body.classList.toggle('cooking-mode');
    
    if (document.body.classList.contains('cooking-mode')) {
        // Enter cooking mode
        showNotification('Cooking mode activated! 👨‍🍳', 'success');
        
        // Hide unnecessary elements
        document.querySelectorAll('.sidebar, .footer').forEach(el => {
            el.style.display = 'none';
        });
        
        // Make text larger and more readable
        document.querySelector('.recipe-content').style.fontSize = '1.2em';
        document.querySelector('.recipe-content').style.lineHeight = '1.8';
        
    } else {
        // Exit cooking mode
        showNotification('Cooking mode deactivated', 'info');
        
        // Restore elements
        document.querySelectorAll('.sidebar, .footer').forEach(el => {
            el.style.display = 'block';
        });
        
        // Restore normal text size
        document.querySelector('.recipe-content').style.fontSize = '';
        document.querySelector('.recipe-content').style.lineHeight = '';
    }
}

function updateProgress() {
    const totalItems = document.querySelectorAll('.ingredient-item').length;
    const completedItems = document.querySelectorAll('.ingredient-item.completed').length;
    const progress = (completedItems / totalItems) * 100;
    
    const progressBar = document.querySelector('.progress-bar');
    if (progressBar) {
        progressBar.style.width = progress + '%';
    }
    
    if (progress === 100) {
        showNotification('All ingredients checked! Ready to cook! 🎉', 'success');
    }
}

function showNotification(message, type = 'info') {
    const notification = document.createElement('div');
    notification.className = `notification notification-${type}`;
    notification.innerHTML = `
        <div class="notification-content">
            <i class="fas fa-${type === 'success' ? 'check-circle' : 'info-circle'}"></i>
            <span>${message}</span>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Animate in
    setTimeout(() => {
        notification.classList.add('show');
    }, 100);
    
    // Remove after 3 seconds
    setTimeout(() => {
        notification.classList.remove('show');
        setTimeout(() => {
            notification.remove();
        }, 300);
    }, 3000);
}

// Add CSS for notifications and animations
const style = document.createElement('style');
style.textContent = `
    .notification {
        position: fixed;
        top: 20px;
        right: 20px;
        z-index: 1000;
        padding: 16px 24px;
        border-radius: 12px;
        color: white;
        font-weight: 500;
        transform: translateX(100%);
        transition: transform 0.3s ease;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
    }
    
    .notification.show {
        transform: translateX(0);
    }
    
    .notification-success {
        background: linear-gradient(135deg, #d97706, #b45309);
    }
    
    .notification-info {
        background: linear-gradient(135deg, #f59e0b, #d97706);
    }
    
    .notification-content {
        display: flex;
        align-items: center;
        gap: 8px;
    }
    
    .ripple {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: scale(0);
        animation: ripple-animation 0.6s linear;
        pointer-events: none;
    }
    
    @keyframes ripple-animation {
        to {
            transform: scale(4);
            opacity: 0;
        }
    }
    
    .checkmark-animation {
        position: absolute;
        top: 50%;
        right: 10px;
        transform: translateY(-50%);
        color: #10b981;
        font-size: 1.2em;
        animation: checkmark-bounce 0.6s ease;
    }
    
    @keyframes checkmark-bounce {
        0% { transform: translateY(-50%) scale(0); }
        50% { transform: translateY(-50%) scale(1.2); }
        100% { transform: translateY(-50%) scale(1); }
    }
    
    .searching {
        background-image: linear-gradient(45deg, transparent 33%, rgba(0,0,0,.1) 33%, rgba(0,0,0,.1) 66%, transparent 66%);
        background-size: 20px 20px;
        animation: searching 1s linear infinite;
    }
    
    @keyframes searching {
        0% { background-position: 0 0; }
        100% { background-position: 20px 20px; }
    }
    
    .cooking-mode {
        background: #1a1a1a !important;
        color: #ffffff !important;
    }
    
    .cooking-mode .recipe-content {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem;
    }
`;

document.head.appendChild(style);
