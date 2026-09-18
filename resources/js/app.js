import './bootstrap';

import AOS from "aos";
import "aos/dist/aos.css";

// Navbar scroll effect
const navbar = document.querySelector('nav');
if (navbar) {
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.classList.add('shadow-lg');
            navbar.classList.remove('shadow-sm');
        } else {
            navbar.classList.remove('shadow-lg');
            navbar.classList.add('shadow-sm');
        }
    });
}

// Smooth scroll
document.querySelectorAll('a[href^="#"]').forEach(anchor => {
    anchor.addEventListener("click", function (e) {
        e.preventDefault();
        const target = document.querySelector(this.getAttribute("href"));
        if (target) {
            target.scrollIntoView({
                behavior: "smooth"
            });
            // Close mobile menu if open
            const mobileMenu = document.getElementById("mobile-menu");
            if (mobileMenu && !mobileMenu.classList.contains("hidden")) {
                mobileMenu.classList.add("hidden");
                const menuIcon = document.getElementById("mobile-menu-icon");
                if (menuIcon) {
                    menuIcon.classList.remove("bi-x");
                    menuIcon.classList.add("bi-list");
                }
            }
        }
    });
});

// AJAX Search functionality
const searchForm = document.getElementById('search-form');
const carsGrid = document.getElementById('cars-grid');
const loading = document.getElementById('loading');
const noResults = document.getElementById('no-results');
const resetButton = document.getElementById('reset-button');

if (searchForm) {
    searchForm.addEventListener('submit', function(e) {
        e.preventDefault();
        performSearch();
    });

    // Auto-search on input change (debounced)
    let searchTimeout;
    const searchInputs = searchForm.querySelectorAll('input, select');
    searchInputs.forEach(input => {
        input.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                performSearch();
            }, 500);
        });
    });

    // Reset button
    if (resetButton) {
        resetButton.addEventListener('click', function() {
            searchForm.reset();
            performSearch();
        });
    }
}

function performSearch() {
    if (!searchForm) return;

    const formData = new FormData(searchForm);
    const params = new URLSearchParams(formData);

    // Show loading
    if (loading) loading.classList.remove('hidden');
    if (noResults) noResults.classList.add('hidden');

    fetch(`/search?${params.toString()}`)
        .then(response => response.json())
        .then(data => {
            // Hide loading
            if (loading) loading.classList.add('hidden');

            // Update cars grid
            if (carsGrid) {
                if (data.cars.length > 0) {
                    carsGrid.innerHTML = data.cars.map(car => createCarCard(car)).join('');
                    if (noResults) noResults.classList.add('hidden');

                    // Reinitialize AOS for new elements
                    AOS.refresh();
                } else {
                    carsGrid.innerHTML = '';
                    if (noResults) noResults.classList.remove('hidden');
                }
            }
        })
        .catch(error => {
            console.error('Search error:', error);
            if (loading) loading.classList.add('hidden');
        });
}

function createCarCard(car) {
    const imageUrl = car.image_url ? car.image_url : '';
    const imageHtml = imageUrl
        ? `<img src="${imageUrl}" alt="${car.name}" class="h-full object-contain transition-transform duration-300 hover:scale-110">`
        : `<div class="h-full flex items-center justify-center text-gray-400">
                <i class="bi bi-image text-4xl md:text-5xl"></i>
           </div>`;

    return `
        <div class="car-card" data-aos="zoom-in" data-aos-duration="800">
            <div class="car-img flex items-center justify-center p-4">
                ${imageHtml}
            </div>
            <div class="car-content">
                <h5 class="car-title">${car.name} (${car.year})</h5>
                <div class="flex items-center justify-center text-gray-600 text-sm mb-3">
                    <i class="bi bi-gear text-blue-500 mr-2"></i>
                    ${car.transmission}
                </div>
                <p class="car-price mb-4">
                    Rp ${number_format(car.price_per_day, 0, ',', '.')}/hari
                </p>
                <div class="flex gap-3 w-full">
                    <a href="/car/${car.id}"
                        class="flex-1 text-center bg-blue-600 text-white font-semibold py-3 rounded-xl hover:bg-blue-700 transition-all duration-300 shadow-md hover:shadow-lg">
                        Detail
                    </a>
                    <a href="https://wa.me/628128892853?text=Halo%20saya%20ingin%20sewa%20${encodeURIComponent(car.name)}"
                        target="_blank"
                        class="flex-1 text-center bg-green-500 text-white font-semibold py-3 rounded-xl hover:bg-green-600 transition-all duration-300 shadow-md hover:shadow-lg">
                        Sewa
                    </a>
                </div>
            </div>
        </div>
    `;
}

// Helper function for number formatting (similar to PHP's number_format)
function number_format(number, decimals, dec_point, thousands_sep) {
    const str = number.toFixed(decimals);
    const parts = str.split('.');
    parts[0] = parts[0].replace(/\B(?=(\d{3})+(?!\d))/g, thousands_sep);
    return parts.join(dec_point);
}

// Mobile menu toggle
const mobileMenuBtn = document.getElementById("mobile-menu-btn");
const mobileMenu = document.getElementById("mobile-menu");
const mobileMenuIcon = document.getElementById("mobile-menu-icon");

if (mobileMenuBtn && mobileMenu && mobileMenuIcon) {
    mobileMenuBtn.addEventListener("click", () => {
        mobileMenu.classList.toggle("hidden");
        // Toggle between list and X icon
        if (mobileMenu.classList.contains("hidden")) {
            mobileMenuIcon.classList.remove("bi-x");
            mobileMenuIcon.classList.add("bi-list");
        } else {
            mobileMenuIcon.classList.remove("bi-list");
            mobileMenuIcon.classList.add("bi-x");
        }
    });

    // Close menu when clicking outside
    document.addEventListener("click", (e) => {
        if (!mobileMenuBtn.contains(e.target) && !mobileMenu.contains(e.target)) {
            mobileMenu.classList.add("hidden");
            mobileMenuIcon.classList.remove("bi-x");
            mobileMenuIcon.classList.add("bi-list");
        }
    });
}

// Init AOS animation
AOS.init({
    duration: 800,
    easing: "ease-in-out",
    once: true,
});

// Rating stars functionality
const ratingStars = document.querySelectorAll("#rating-stars .star-icon");
const ratingInputs = document.querySelectorAll("#rating-stars input[type='radio']");

if (ratingStars.length > 0) {
    ratingStars.forEach((star, index) => {
        star.addEventListener("click", () => {
            const value = parseInt(star.dataset.value);
            ratingStars.forEach((s, i) => {
                if (i < value) {
                    s.classList.remove("text-gray-300");
                    s.classList.add("text-yellow-400");
                } else {
                    s.classList.remove("text-yellow-400");
                    s.classList.add("text-gray-300");
                }
            });
            ratingInputs[index].checked = true;
        });

        star.addEventListener("mouseenter", () => {
            const value = parseInt(star.dataset.value);
            ratingStars.forEach((s, i) => {
                if (i < value) {
                    s.classList.remove("text-gray-300");
                    s.classList.add("text-yellow-400");
                }
            });
        });

        star.addEventListener("mouseleave", () => {
            const checkedInput = document.querySelector("#rating-stars input[type='radio']:checked");
            if (checkedInput) {
                const checkedValue = parseInt(checkedInput.value);
                ratingStars.forEach((s, i) => {
                    if (i < checkedValue) {
                        s.classList.remove("text-gray-300");
                        s.classList.add("text-yellow-400");
                    } else {
                        s.classList.remove("text-yellow-400");
                        s.classList.add("text-gray-300");
                    }
                });
            } else {
                ratingStars.forEach(s => {
                    s.classList.remove("text-yellow-400");
                    s.classList.add("text-gray-300");
                });
            }
        });
    });
}
