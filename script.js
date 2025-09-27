// ImmoZen JavaScript Functions

// Burger Menu Functionality
document.addEventListener('DOMContentLoaded', function() {
    const burgerMenu = document.getElementById('burger-menu');
    const navMenu = document.getElementById('nav-menu');
    const header = document.querySelector('.header');
    
    // Toggle mobile menu
    if (burgerMenu && navMenu) {
        burgerMenu.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            console.log('Burger menu clicked'); // Debug log
            burgerMenu.classList.toggle('active');
            navMenu.classList.toggle('active');
            document.body.classList.toggle('menu-open');
        });
        
        // Close menu when clicking on a link
        navMenu.addEventListener('click', function(e) {
            if (e.target.tagName === 'A') {
                console.log('Navigation link clicked'); // Debug log
                burgerMenu.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.classList.remove('menu-open');
            }
        });
        
        // Close menu when clicking outside
        document.addEventListener('click', function(e) {
            if (!burgerMenu.contains(e.target) && !navMenu.contains(e.target)) {
                burgerMenu.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.classList.remove('menu-open');
            }
        });
        
        // Close menu on window resize to desktop
        window.addEventListener('resize', function() {
            if (window.innerWidth > 768) {
                burgerMenu.classList.remove('active');
                navMenu.classList.remove('active');
                document.body.classList.remove('menu-open');
            }
        });
    }
    
    // Header scroll effect
    if (header) {
        window.addEventListener('scroll', function() {
            if (window.scrollY > 50) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });
    }
});

// Function to show interest alert
function showInterest() {
    alert("Merci pour votre intérêt!");
}

// Property filtering functionality
function filterProperties() {
    const locationFilter = document.getElementById('location-filter').value;
    const typeFilter = document.getElementById('type-filter').value;
    const priceFilter = document.getElementById('price-filter').value;
    const bedroomsFilter = document.getElementById('bedrooms-filter').value;
    
    const propertyCards = document.querySelectorAll('.property-card');
    const noResults = document.getElementById('no-results');
    let visibleCount = 0;
    
    propertyCards.forEach(card => {
        let showCard = true;
        
        // Location filter
        if (locationFilter && card.dataset.location !== locationFilter) {
            showCard = false;
        }
        
        // Type filter
        if (typeFilter && card.dataset.type !== typeFilter) {
            showCard = false;
        }
        
        // Price filter
        if (priceFilter) {
            const [minPrice, maxPrice] = priceFilter.split('-').map(Number);
            const cardPrice = parseInt(card.dataset.price);
            if (cardPrice < minPrice || cardPrice > maxPrice) {
                showCard = false;
            }
        }
        
        // Bedrooms filter
        if (bedroomsFilter) {
            const cardBedrooms = parseInt(card.dataset.bedrooms);
            const filterBedrooms = parseInt(bedroomsFilter);
            if (cardBedrooms < filterBedrooms) {
                showCard = false;
            }
        }
        
        // Show/hide card
        if (showCard) {
            card.classList.remove('hidden');
            card.style.display = 'block';
            visibleCount++;
        } else {
            card.classList.add('hidden');
            card.style.display = 'none';
        }
    });
    
    // Show/hide no results message
    if (visibleCount === 0) {
        noResults.style.display = 'block';
    } else {
        noResults.style.display = 'none';
    }
    
    // Scroll to results
    document.getElementById('listings').scrollIntoView({ behavior: 'smooth' });
}

// Reset all filters
function resetFilters() {
    document.getElementById('location-filter').value = '';
    document.getElementById('type-filter').value = '';
    document.getElementById('price-filter').value = '';
    document.getElementById('bedrooms-filter').value = '';
    
    const propertyCards = document.querySelectorAll('.property-card');
    const noResults = document.getElementById('no-results');
    
    propertyCards.forEach(card => {
        card.classList.remove('hidden');
        card.style.display = 'block';
    });
    
    noResults.style.display = 'none';
}

// Smooth scrolling for navigation links
document.addEventListener('DOMContentLoaded', function() {
    // Get all navigation links
    const navLinks = document.querySelectorAll('.nav a[href^="#"]');
    
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                const headerHeight = document.querySelector('.header').offsetHeight;
                const targetPosition = targetSection.offsetTop - headerHeight;
                
                window.scrollTo({
                    top: targetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });
    
    // Add scroll effect to header - keep transparent
    window.addEventListener('scroll', function() {
        const header = document.querySelector('.header');
        if (window.scrollY > 100) {
            header.style.background = 'rgba(0, 0, 0, 0.2)';
        } else {
            header.style.background = 'rgba(0, 0, 0, 0.1)';
        }
    });
    
    // Add animation to property cards when they come into view
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all property cards
    const propertyCards = document.querySelectorAll('.property-card');
    propertyCards.forEach(card => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(30px)';
        card.style.transition = 'opacity 0.6s ease, transform 0.6s ease';
        observer.observe(card);
    });
});

// Form validation function (for contact form)
function validateForm(form) {
    const name = form.name.value.trim();
    const email = form.email.value.trim();
    const message = form.message.value.trim();
    
    if (!name) {
        alert('Please enter your name.');
        return false;
    }
    
    if (!email) {
        alert('Please enter your email.');
        return false;
    }
    
    // Basic email validation
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    if (!emailRegex.test(email)) {
        alert('Please enter a valid email address.');
        return false;
    }
    
    if (!message) {
        alert('Please enter your message.');
        return false;
    }
    
    return true;
}
