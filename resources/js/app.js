import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();
import AOS from 'aos';
import 'aos/dist/aos.css';

AOS.init();

// ==========================================
// PRELOADER - Hide on page load
// ==========================================
window.addEventListener('load', () => {
    const preloader = document.getElementById('preloader');
    if (preloader) {
        // Add a small delay for smooth transition
        setTimeout(() => {
            preloader.classList.add('preloader-hidden');
            // Remove from DOM after animation completes
            setTimeout(() => {
                preloader.remove();
            }, 500);
        }, 500);
    }
});

//header presentation section :
 

// Mobile Menu Toggle
const mobileMenuButton = document.getElementById('mobile-menu-button');
const mobileMenu = document.getElementById('mobile-menu');

if (mobileMenuButton && mobileMenu) {
    mobileMenuButton.addEventListener('click', () => {
        mobileMenu.classList.toggle('hidden');
    });
}

// Counter animation
document.addEventListener("DOMContentLoaded", () => {
    const counters = document.querySelectorAll(".counter");
    
    const startCounter = (counter) => {
        const target = +counter.getAttribute("data-target");
        const increment = target / 200; // Adjust speed
        let current = 0;

        const updateCounter = () => {
            current += increment;
            if (current < target) {
                counter.innerText = Math.ceil(current);
                requestAnimationFrame(updateCounter);
            } else {
                counter.innerText = target;
            }
        };
        updateCounter();
    };

    const counterObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                startCounter(entry.target);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 }); // Start animation when 50% of the element is visible

    counters.forEach(counter => {
        counterObserver.observe(counter);
    });
});

// Particles.js
if (typeof particlesJS !== 'undefined') {
    particlesJS("particles-js", {
        "particles": { "number": { "value": 60, "density": { "enable": true, "value_area": 800 } }, "color": { "value": "#ffffff" }, "shape": { "type": "circle" }, "opacity": { "value": 0.3 }, "size": { "value": 3 }, "move": { "enable": true, "speed": 2 } }
    });
}

// Scroll Fade-in animation
const faders = document.querySelectorAll('.fade-in');
if (faders.length > 0) {
    const appearOptions = { threshold: 0.2, rootMargin: "0px 0px -50px 0px" };
    const appearOnScroll = new IntersectionObserver(function(entries, observer) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, appearOptions);
    faders.forEach(fader => appearOnScroll.observe(fader));
}

// Carousel Drag Scroll
const lerp = (f0, f1, t) => (1 - t) * f0 + t * f1;
const clamp = (val, min, max) => Math.max(min, Math.min(val, max));

class DragScroll {
    constructor(obj) {
        this.$el = obj.el;
        this.$wrap = this.$el.querySelector('.carousel--wrap');
        this.$items = this.$el.querySelectorAll('.carousel--item');
        this.$bar = this.$el.querySelector('.carousel--progress-bar');
        this.init();
    }

    init() {
        this.progress = 0;
        this.speed = 0;
        this.oldX = 0;
        this.x = 0;
        this.scale = 0;
        this.bindings();
        this.events();
        this.calculate();
        this.raf();
    }

    bindings() {
        ['calculate', 'raf', 'handleWheel', 'move', 'handleTouchStart', 'handleTouchMove', 'handleTouchEnd']
            .forEach(fn => this[fn] = this[fn].bind(this));
    }

    calculate() {
        this.progress = 0;
        this.wrapWidth = this.$items[0].clientWidth * this.$items.length;
        this.$wrap.style.width = `${this.wrapWidth}px`;
        this.maxScroll = this.wrapWidth - this.$el.clientWidth;
    }

     tndleWheel(e) {
        this.progress += e.deltaY;
        this.move();
    }

    handleTouchStart(e) {
        e.preventDefault();
        this.dragging = true;
        this.startX = e.clientX || e.touches[0].clientX;
        this.$el.classList.add('dragging');
    }

    handleTouchMove(e) {
        if (!this.dragging) return;
        const x = e.clientX || e.touches[0].clientX;
        this.progress += (this.startX - x) * 2.5;
        this.startX = x;
        this.move();
    }

    handleTouchEnd() {
        this.dragging = false;
        this.$el.classList.remove('dragging');
    }

    move() {
        this.progress = clamp(this.progress, 0, this.maxScroll);
    }

    events() {
        window.addEventListener('resize', this.calculate);
        window.addEventListener('wheel', this.handleWheel);
        this.$el.addEventListener('touchstart', this.handleTouchStart);
        window.addEventListener('touchmove', this.handleTouchMove);
        window.addEventListener('touchend', this.handleTouchEnd);
        window.addEventListener('mousedown', this.handleTouchStart);
        window.addEventListener('mousemove', this.handleTouchMove);
        window.addEventListener('mouseup', this.handleTouchEnd);
        document.body.addEventListener('mouseleave', this.handleTouchEnd);
    }

    raf() {
        this.x = lerp(this.x, this.progress, 0.1);
        this.playrate = this.x / this.maxScroll;
        this.$wrap.style.transform = `translateX(${-this.x}px)`;
        this.$bar.style.transform = `scaleX(${0.18 + this.playrate * 0.82})`;

        this.speed = Math.min(100, this.oldX - this.x);
        this.oldX = this.x;

        this.scale = lerp(this.scale, this.speed, 0.1);
        this.$items.forEach(i => {
            i.style.transform = `scale(${1 - Math.abs(this.speed) * 0.002})`;
            i.querySelector('img').style.transform = `scaleX(${1 + Math.abs(this.speed) * 0.004})`;
        });

        requestAnimationFrame(this.raf);
    }
}

const carouselEl = document.getElementById('notre-groupe');
if (carouselEl) {
    new DragScroll({ el: carouselEl });
}
// Timeline Animation

 document.addEventListener("DOMContentLoaded", () => {
    const timeline = document.getElementById("timeline-scroll");
    
    // Check if timeline exists before accessing it
    if (timeline) {
        const items = timeline.querySelectorAll(".flex-shrink-0");
        let index = 0;

        function autoScroll() {
          index++;
          if (index >= items.length) {
            index = 0; // back to first
          }
          timeline.scrollTo({
            left: items[index].offsetLeft,
            behavior: "smooth"
          });
        }

        // Move every 4 seconds
        setInterval(autoScroll, 4000);
    }
  });

  // 
  const images = document.querySelectorAll('.img-animate');
  if (images.length > 0) {
      const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
          if (entry.isIntersecting) {
            entry.target.classList.add('show');
            observer.unobserve(entry.target); // animate only once
          }
        });
      }, { threshold: 0.2 });

      images.forEach(img => observer.observe(img));
  }
  //servces section animation: 
  // kamed -transport code page : 
// Complete product database with 50 products
const productsDatabase = [
    {id: "product-1", name: "Delivery Van Model 1", category: "van", type: "Delivery Van", description: "Professional delivery van with spacious cargo area", image: "/images/van2.jpg", price: "€35,000"},
    {id: "product-2", name: "Mini Bus Model 2", category: "bus", type: "Mini Bus", description: "Comfortable 15-seater mini bus for small groups", image: "/images/bus3.jpg", price: "€45,000"},
    {id: "product-3", name: "ATV Model 3", category: "motor", type: "ATV", description: "All-terrain vehicle for off-road adventures", image: "/images/motor4.jpg", price: "€12,000"},
    {id: "product-4", name: "Sedan Model 4", category: "car", type: "Sedan", description: "Luxury sedan with premium features", image: "/images/car5.jpg", price: "€28,000"},
    {id: "product-5", name: "Dump Truck Model 5", category: "truck", type: "Dump Truck", description: "Heavy-duty dump truck for construction", image: "/images/truck1.jpg", price: "€85,000"},
    {id: "product-6", name: "Sedan Model 6", category: "car", type: "Sedan", description: "Compact sedan perfect for city driving", image: "/images/car2.jpg", price: "€22,000"},
    {id: "product-7", name: "Camper Van Model 7", category: "van", type: "Camper Van", description: "Fully equipped camper van for road trips", image: "/images/van3.jpg", price: "€55,000"},
    {id: "product-8", name: "Box Truck Model 8", category: "truck", type: "Box Truck", description: "Medium box truck for commercial deliveries", image: "/images/truck4.jpg", price: "€42,000"},
    {id: "product-9", name: "Sedan Model 9", category: "car", type: "Sedan", description: "Executive sedan with advanced safety features", image: "/images/car5.jpg", price: "€32,000"},
    {id: "product-10", name: "Pickup Model 10", category: "truck", type: "Pickup", description: "4x4 pickup truck with towing capacity", image: "/images/truck1.jpg", price: "€38,000"},
    {id: "product-11", name: "Dump Truck Model 11", category: "truck", type: "Dump Truck", description: "Industrial dump truck with hydraulic system", image: "/images/truck2.jpg", price: "€95,000"},
    {id: "product-12", name: "Motorcycle Model 12", category: "motor", type: "Motorcycle", description: "Sport motorcycle with high performance", image: "/images/motor3.jpg", price: "€15,000"},
    {id: "product-13", name: "Convertible Model 13", category: "car", type: "Convertible", description: "Luxury convertible for open-air driving", image: "/images/car4.jpg", price: "€48,000"},
    {id: "product-14", name: "Delivery Van Model 14", category: "van", type: "Delivery Van", description: "Electric delivery van for eco-friendly transport", image: "/images/van5.jpg", price: "€42,000"},
    {id: "product-15", name: "Semi-Trailer Model 15", category: "truck", type: "Semi-Trailer", description: "Long-haul semi-trailer for freight transport", image: "/images/truck1.jpg", price: "€125,000"},
    {id: "product-16", name: "Coupe Model 16", category: "car", type: "Coupe", description: "Sporty coupe with dynamic design", image: "/images/car2.jpg", price: "€35,000"},
    {id: "product-17", name: "Cruiser Model 17", category: "motor", type: "Cruiser", description: "Comfortable cruiser motorcycle for touring", image: "/images/motor3.jpg", price: "€18,000"},
    {id: "product-18", name: "Camper Van Model 18", category: "van", type: "Camper Van", description: "Luxury camper van with full amenities", image: "/images/van4.jpg", price: "€68,000"},
    {id: "product-19", name: "Dump Truck Model 19", category: "truck", type: "Dump Truck", description: "Articulated dump truck for mining operations", image: "/images/truck5.jpg", price: "€150,000"},
    {id: "product-20", name: "Pickup Model 20", category: "truck", type: "Pickup", description: "Electric pickup truck with modern features", image: "/images/truck1.jpg", price: "€45,000"},
    {id: "product-21", name: "Camper Van Model 21", category: "van", type: "Camper Van", description: "Compact camper van for weekend getaways", image: "/images/van2.jpg", price: "€38,000"},
    {id: "product-22", name: "Passenger Van Model 22", category: "van", type: "Passenger Van", description: "12-seater passenger van for group transport", image: "/images/van3.jpg", price: "€32,000"},
    {id: "product-23", name: "Scooter Model 23", category: "motor", type: "Scooter", description: "Urban scooter for city commuting", image: "/images/motor4.jpg", price: "€3,500"},
    {id: "product-24", name: "SUV Model 24", category: "car", type: "SUV", description: "Large SUV with 7-seat capacity", image: "/images/car5.jpg", price: "€52,000"},
    {id: "product-25", name: "Delivery Van Model 25", category: "van", type: "Delivery Van", description: "Refrigerated van for cold chain delivery", image: "/images/van1.jpg", price: "€48,000"},
    {id: "product-26", name: "Dirt Bike Model 26", category: "motor", type: "Dirt Bike", description: "Off-road dirt bike for extreme terrain", image: "/images/motor2.jpg", price: "€8,500"},
    {id: "product-27", name: "Pickup Model 27", category: "truck", type: "Pickup", description: "Heavy-duty pickup with extended cab", image: "/images/truck3.jpg", price: "€41,000"},
    {id: "product-28", name: "Flatbed Model 28", category: "truck", type: "Flatbed", description: "Flatbed truck for construction materials", image: "/images/truck4.jpg", price: "€55,000"},
    {id: "product-29", name: "Box Truck Model 29", category: "truck", type: "Box Truck", description: "Large box truck with hydraulic lift", image: "/images/truck5.jpg", price: "€65,000"},
    {id: "product-30", name: "City Bus Model 30", category: "bus", type: "City Bus", description: "Public transit bus with accessibility features", image: "/images/bus1.jpg", price: "€185,000"},
    {id: "product-31", name: "Hatchback Model 31", category: "car", type: "Hatchback", description: "Fuel-efficient hatchback for daily use", image: "/images/car2.jpg", price: "€18,000"},
    {id: "product-32", name: "School Bus Model 32", category: "bus", type: "School Bus", description: "Safety-equipped school bus for student transport", image: "/images/bus3.jpg", price: "€95,000"},
    {id: "product-33", name: "Camper Van Model 33", category: "van", type: "Camper Van", description: "4x4 camper van for off-road camping", image: "/images/van4.jpg", price: "€72,000"},
    {id: "product-34", name: "City Bus Model 34", category: "bus", type: "City Bus", description: "Electric city bus for sustainable transport", image: "/images/bus5.jpg", price: "€225,000"},
    {id: "product-35", name: "Mini Bus Model 35", category: "bus", type: "Mini Bus", description: "Luxury mini bus with premium seating", image: "/images/bus1.jpg", price: "€58,000"},
    {id: "product-36", name: "Flatbed Model 36", category: "truck", type: "Flatbed", description: "Extended flatbed for long cargo", image: "/images/truck2.jpg", price: "€68,000"},
    {id: "product-37", name: "ATV Model 37", category: "motor", type: "ATV", description: "Utility ATV for farm and ranch work", image: "/images/motor3.jpg", price: "€14,500"},
    {id: "product-38", name: "Dirt Bike Model 38", category: "motor", type: "Dirt Bike", description: "Competition dirt bike for racing", image: "/images/motor4.jpg", price: "€11,000"},
    {id: "product-39", name: "Camper Van Model 39", category: "van", type: "Camper Van", description: "Expedition camper van for extreme adventures", image: "/images/van5.jpg", price: "€85,000"},
    {id: "product-40", name: "Double Decker Model 40", category: "bus", type: "Double Decker", description: "Tourist double decker bus for sightseeing", image: "/images/bus1.jpg", price: "€165,000"},
    {id: "product-41", name: "Passenger Van Model 41", category: "van", type: "Passenger Van", description: "Airport shuttle van with luggage space", image: "/images/van2.jpg", price: "€38,000"},
    {id: "product-42", name: "Pickup Model 42", category: "truck", type: "Pickup", description: "Compact pickup for light commercial use", image: "/images/truck3.jpg", price: "€28,000"},
    {id: "product-43", name: "Semi-Trailer Model 43", category: "truck", type: "Semi-Trailer", description: "Refrigerated semi-trailer for food transport", image: "/images/truck4.jpg", price: "€145,000"},
    {id: "product-44", name: "Flatbed Model 44", category: "truck", type: "Flatbed", description: "Heavy-duty flatbed with crane attachment", image: "/images/truck5.jpg", price: "€95,000"},
    {id: "product-45", name: "Cruiser Model 45", category: "motor", type: "Cruiser", description: "Vintage-style cruiser with modern reliability", image: "/images/motor1.jpg", price: "€22,000"},
    {id: "product-46", name: "Dirt Bike Model 46", category: "motor", type: "Dirt Bike", description: "Electric dirt bike for quiet trail riding", image: "/images/motor2.jpg", price: "€9,500"},
    {id: "product-47", name: "Coach Model 47", category: "bus", type: "Coach", description: "Luxury coach bus for long-distance travel", image: "/images/bus3.jpg", price: "€285,000"},
    {id: "product-48", name: "City Bus Model 48", category: "bus", type: "City Bus", description: "Hybrid city bus with reduced emissions", image: "/images/bus4.jpg", price: "€205,000"},
    {id: "product-49", name: "ATV Model 49", category: "motor", type: "ATV", description: "Sport ATV with high-performance suspension", image: "/images/motor5.jpg", price: "€16,500"},
    {id: "product-50", name: "Mini Van Model 50", category: "van", type: "Mini Van", description: "Family mini van with sliding doors", image: "/images/van1.jpg", price: "€28,000"}
];

let filteredProducts = [...productsDatabase];
let isResultsVisible = false;

// Image slider functionality
const sliders = {
    carburant: { currentSlide: 0, totalSlides: 3 },
    location: { currentSlide: 0, totalSlides: 3 },
    acier: { currentSlide: 0, totalSlides: 3 }
};

function changeSlide(section, direction) {
    const slider = sliders[section];
    slider.currentSlide += direction;
    
    if (slider.currentSlide >= slider.totalSlides) {
        slider.currentSlide = 0;
    } else if (slider.currentSlide < 0) {
        slider.currentSlide = slider.totalSlides - 1;
    }
    
    updateSlider(section);
}

function goToSlide(section, slideIndex) {
    sliders[section].currentSlide = slideIndex;
    updateSlider(section);
}

function updateSlider(section) {
    const track = document.getElementById(`${section}SliderTrack`);
    const indicators = document.querySelectorAll(`#${section}ImageSlider .slider-indicator`);
    
    if (!track || !indicators.length) return;
    
    const translateX = -sliders[section].currentSlide * 100;
    track.style.transform = `translateX(${translateX}%)`;
    
    // Update indicators
    indicators.forEach((indicator, index) => {
        indicator.classList.toggle('active', index === sliders[section].currentSlide);
    });
}

// Auto-play sliders
function startAutoPlay() {
    setInterval(() => {
        changeSlide('carburant', 1);
    }, 5000);
    
    setInterval(() => {
        changeSlide('location', 1);
    }, 7000);
    
    setInterval(() => {
        changeSlide('acier', 1);
    }, 6000);
}

// Function to get unique product types from database for a specific category
function getProductTypesFromDatabase(category) {
    if (!category) return [];
    
    const typesSet = new Set();
    productsDatabase
        .filter(product => product.category === category)
        .forEach(product => typesSet.add(product.type));
    
    return Array.from(typesSet).sort();
}

// Function to get all unique product types from database
function getAllProductTypesFromDatabase() {
    const typesSet = new Set();
    productsDatabase.forEach(product => typesSet.add(product.type));
    return Array.from(typesSet).sort();
}

// Toggle filter results visibility
function toggleFilterResults() {
    const filteredProductsContainer = document.getElementById('filteredProducts');
    const filterSummary = document.getElementById('filterSummary');
    const showResultsBtn = document.getElementById('showResultsBtn');
    
    if (!filteredProductsContainer || !filterSummary || !showResultsBtn) return;
    
    isResultsVisible = !isResultsVisible;
    
    if (isResultsVisible) {
        filteredProductsContainer.classList.add('show');
        filterSummary.classList.add('show');
        showResultsBtn.textContent = 'Hide Products';
        filterProducts(); // Apply current filters
    } else {
        filteredProductsContainer.classList.remove('show');
        filterSummary.classList.remove('show');
        showResultsBtn.textContent = 'Show Available Products';
    }
}

// Filter products based on all criteria
function filterProducts() {
    const categoryFilter = document.getElementById('categoryFilter');
    const typeFilter = document.getElementById('typeFilter');
    const searchBar = document.getElementById('searchBar');
    
    if (!categoryFilter || !typeFilter || !searchBar) return;
    
    const categoryValue = categoryFilter.value;
    const typeValue = typeFilter.value;
    const searchTerm = searchBar.value.toLowerCase();
    
    filteredProducts = productsDatabase.filter(product => {
        const matchesCategory = !categoryValue || product.category === categoryValue;
        const matchesType = !typeValue || product.type === typeValue;
        const matchesSearch = !searchTerm || 
            product.name.toLowerCase().includes(searchTerm) ||
            product.description.toLowerCase().includes(searchTerm) ||
            product.type.toLowerCase().includes(searchTerm);
        
        return matchesCategory && matchesType && matchesSearch;
    });
    
    displayFilteredProducts();
}

// Display filtered products with results summary
function displayFilteredProducts() {
    const container = document.getElementById('filteredProducts');
    const resultCount = document.getElementById('resultCount');
    
    if (!container || !resultCount) return;
    
    // Update results count
    resultCount.textContent = filteredProducts.length;
    
    if (filteredProducts.length === 0) {
        container.innerHTML = '<p class="text-center text-gray-500 col-span-full py-8">No products found matching your criteria.</p>';
        return;
    }
    
    container.innerHTML = filteredProducts.map(product => `
        <div class="bg-white rounded-lg shadow-lg overflow-hidden cursor-pointer hover:shadow-xl transition-shadow" onclick="viewProduct('${product.id}')">
            <img src="${product.image}" alt="${product.name}" class="w-full h-32 object-cover">
            <div class="p-4">
                <h3 class="font-semibold text-primary text-sm">${product.name}</h3>
                <p class="text-xs text-gray-600 mb-2">${product.description}</p>
                <div class="flex justify-between items-center">
                    <span class="text-xs bg-secondary text-white px-2 py-1 rounded">${product.type}</span>
                    <span class="font-bold text-primary text-sm">${product.price}</span>
                </div>
            </div>
        </div>
    `).join('');
}

// Update category count display
function updateCategoryCount() {
    const categoryFilter = document.getElementById('categoryFilter');
    if (!categoryFilter) return;
    
    const categories = ['car', 'bus', 'truck', 'motor', 'van'];
    
    // Update category options with product counts
    categories.forEach(category => {
        const count = productsDatabase.filter(product => product.category === category).length;
        const option = categoryFilter.querySelector(`option[value="${category}"]`);
        if (option) {
            const categoryName = option.textContent.split(' (')[0]; // Remove existing count
            option.textContent = `${categoryName} (${count})`;
        }
    });
}

// Initialize type filter
function initializeTypeFilter() {
    const typeFilter = document.getElementById('typeFilter');
    if (!typeFilter) return;
    
    const allTypes = getAllProductTypesFromDatabase();
    
    allTypes.forEach(type => {
        const count = productsDatabase.filter(product => product.type === type).length;
        const option = document.createElement('option');
        option.value = type;
        option.textContent = `${type} (${count})`;
        typeFilter.appendChild(option);
    });
}

// Product view function
function viewProduct(productId) {
    // Store selected product and redirect
    localStorage.setItem('selectedProduct', productId);
    window.location.href = `/product/${productId}`;
}

// Search function
function performSearch() {
    if (!isResultsVisible) {
        toggleFilterResults();
    } else {
        filterProducts();
    }
}

// Event listeners setup
function setupEventListeners() {
    const categoryFilter = document.getElementById('categoryFilter');
    const typeFilter = document.getElementById('typeFilter');
    const searchBar = document.getElementById('searchBar');
    
    // Category filter change handler
    if (categoryFilter) {
        categoryFilter.addEventListener('change', function() {
            const selectedCategory = this.value;
            const typeFilterEl = document.getElementById('typeFilter');
            
            if (typeFilterEl) {
                // Clear type filter
                typeFilterEl.innerHTML = '<option value="">All Types</option>';
                
                // Get actual product types from database
                let availableTypes = [];
                if (selectedCategory) {
                    availableTypes = getProductTypesFromDatabase(selectedCategory);
                } else {
                    availableTypes = getAllProductTypesFromDatabase();
                }
                
                // Populate type filter with actual product types
                availableTypes.forEach(type => {
                    const count = productsDatabase.filter(product => {
                        const matchesCategory = !selectedCategory || product.category === selectedCategory;
                        return matchesCategory && product.type === type;
                    }).length;
                    
                    const option = document.createElement('option');
                    option.value = type;
                    option.textContent = `${type} (${count})`;
                    typeFilterEl.appendChild(option);
                });
                
                // Auto-filter if results are visible
                if (isResultsVisible) {
                    filterProducts();
                }
            }
        });
    }

    // Type filter change handler
    if (typeFilter) {
        typeFilter.addEventListener('change', function() {
            if (isResultsVisible) {
                filterProducts();
            }
        });
    }

    // Search input handler
    if (searchBar) {
        searchBar.addEventListener('input', function() {
            if (isResultsVisible) {
                filterProducts();
            }
        });

        searchBar.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                if (!isResultsVisible) {
                    toggleFilterResults();
                } else {
                    filterProducts();
                }
            }
        });
    }
}

// Initialize everything when DOM is loaded
document.addEventListener('DOMContentLoaded', function() {
    updateCategoryCount();
    initializeTypeFilter();
    setupEventListeners();
    startAutoPlay();
});

// Make functions globally available for onclick handlers
window.toggleFilterResults = toggleFilterResults;
window.performSearch = performSearch;
window.viewProduct = viewProduct;
window.changeSlide = changeSlide;
window.goToSlide = goToSlide;
//end of the kamed-transport code page

//welecome page :
// AOS Animation
document.addEventListener('DOMContentLoaded', function() {
    AOS.init({
        duration: 1000,
        once: true,
        offset: 50
    });

    // Presentation Counter Animation
    function animatePresentationCounters() {
        const counters = document.querySelectorAll('.counter');
        counters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const duration = 2000;
            const step = target / (duration / 16);
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            
            updateCounter();
        });
    }

    // Chiffres Section Counter Animation
    function animateChiffresCounters() {
        const chiffresCounters = document.querySelectorAll('.chiffre-counter');
        chiffresCounters.forEach(counter => {
            const target = parseInt(counter.getAttribute('data-target'));
            const duration = 2500;
            const step = target / (duration / 16);
            let current = 0;
            
            const updateCounter = () => {
                current += step;
                if (current < target) {
                    counter.textContent = Math.floor(current);
                    requestAnimationFrame(updateCounter);
                } else {
                    counter.textContent = target;
                }
            };
            
            updateCounter();
        });
    }

    // Intersection Observer for Presentation Section
    const presentationObserverOptions = {
        threshold: 0.3
    };

    const presentationObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animatePresentationCounters();
                presentationObserver.unobserve(entry.target);
            }
        });
    }, presentationObserverOptions);

    // Intersection Observer for Chiffres Section
    const chiffresObserverOptions = {
        threshold: 0.3
    };

    const chiffresObserver = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateChiffresCounters();
                chiffresObserver.unobserve(entry.target);
            }
        });
    }, chiffresObserverOptions);

    // Observe presentation section
    const presentationSection = document.querySelector('#presentation');
    if (presentationSection) {
        presentationObserver.observe(presentationSection);
    }

    // Observe chiffres section
    const chiffresSection = document.querySelector('.chiffre-counter');
    if (chiffresSection) {
        const chiffresContainer = chiffresSection.closest('section');
        if (chiffresContainer) {
            chiffresObserver.observe(chiffresContainer);
        }
    }

    // Particles.js configuration
    if (document.getElementById('particles-js')) {
        particlesJS('particles-js', {
            particles: {
                number: { 
                    value: window.innerWidth < 768 ? 40 : 80, 
                    density: { enable: true, value_area: 800 } 
                },
                color: { value: "#b6b4ad" },
                shape: { type: "circle" },
                opacity: { value: 0.4, random: false },
                size: { value: window.innerWidth < 768 ? 2 : 3, random: true },
                line_linked: { 
                    enable: true, 
                    distance: window.innerWidth < 768 ? 100 : 150, 
                    color: "#b6b4ad", 
                    opacity: 0.3, 
                    width: 1 
                },
                move: { 
                    enable: true, 
                    speed: window.innerWidth < 768 ? 3 : 6, 
                    direction: "none", 
                    random: false, 
                    straight: false, 
                    out_mode: "out", 
                    bounce: false 
                }
            },
            interactivity: {
                detect_on: "canvas",
                events: { 
                    onhover: { enable: !window.matchMedia("(max-width: 768px)").matches, mode: "repulse" }, 
                    onclick: { enable: true, mode: "push" }, 
                    resize: true 
                },
                modes: { 
                    grab: { distance: 400, line_linked: { opacity: 1 } }, 
                    bubble: { distance: 400, size: 40, duration: 2, opacity: 8, speed: 3 }, 
                    repulse: { distance: window.innerWidth < 768 ? 100 : 200, duration: 0.4 }, 
                    push: { particles_nb: window.innerWidth < 768 ? 2 : 4 }, 
                    remove: { particles_nb: 2 } 
                }
            },
            retina_detect: true
        });
    }

    // Smooth scrolling for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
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

    // Mobile menu handling (if you have a mobile menu)
    const mobileMenuToggle = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');
    
    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }

    // Lazy loading for images (optional performance enhancement)
    if ('IntersectionObserver' in window) {
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    if (img.dataset.src) {
                        img.src = img.dataset.src;
                        img.removeAttribute('data-src');
                    }
                    imageObserver.unobserve(img);
                }
            });
        });

        document.querySelectorAll('img[data-src]').forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Performance optimization: Reduce animations on low-powered devices
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    
    if (prefersReducedMotion.matches) {
        // Disable or reduce animations for users who prefer reduced motion
        document.body.classList.add('reduce-motion');
    }
});

// Resize handler for responsive particles
window.addEventListener('resize', function() {
    if (window.pJSDom && window.pJSDom[0] && window.pJSDom[0].pJS) {
        window.pJSDom[0].pJS.fn.particlesRefresh();
    }
});

// Performance monitoring (optional)
window.addEventListener('load', function() {
    // Use setTimeout to ensure metrics are available
    setTimeout(() => {
        try {
            const perfData = performance.getEntriesByType("navigation")[0];
            if (perfData && perfData.loadEventEnd > 0 && perfData.loadEventStart > 0) {
                const loadTime = perfData.loadEventEnd - perfData.loadEventStart;
                if (loadTime >= 0) {
                    console.log('Page Load Time:', loadTime, 'ms');
                }
            }
        } catch (error) {
            // Silently ignore performance monitoring errors
            console.debug('Performance monitoring not available');
        }
    }, 100);
});
