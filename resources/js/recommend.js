document.addEventListener('DOMContentLoaded', () => {
    const sliderWrapper = document.querySelector('.testimonial-slider-wrapper');
    const slides = document.querySelectorAll('.testimonial-slide');
    const prevButton = document.querySelector('.slider-btn--prev');
    const nextButton = document.querySelector('.slider-btn--next');

    if (!sliderWrapper || !slides.length || !prevButton || !nextButton) {
        // Exit if elements aren't found
        return;
    }

    let currentIndex = 0;
    const totalSlides = slides.length;

    function updateSliderPosition() {
        // Calculate the amount to shift the wrapper left
        // Assumes all slides have the same width (100% of container)
        const slideWidth = slides[0].offsetWidth; // Get width of one slide
        const newTransformValue = -currentIndex * slideWidth;
        sliderWrapper.style.transform = `translateX(${newTransformValue}px)`;
    }

    // Set initial position (optional if first slide is default)
    // updateSliderPosition(); // Uncomment if needed, ensure CSS handles initial state

    nextButton.addEventListener('click', () => {
        currentIndex = (currentIndex + 1) % totalSlides; // Loop back to start
        updateSliderPosition();
    });

    prevButton.addEventListener('click', () => {
        currentIndex = (currentIndex - 1 + totalSlides) % totalSlides; // Loop back to end
        updateSliderPosition();
    });

    // Optional: Recalculate on window resize if layout changes significantly
    window.addEventListener('resize', updateSliderPosition);
    const resultsSection = document.getElementById('results-section');

    // Check if the results section exists on the page load
    // (it will exist if recommendations or errors were flashed)
    if (resultsSection) {
        // Use a small timeout to allow content to render fully first
        setTimeout(() => {
            resultsSection.scrollIntoView({
                behavior: 'smooth', // Makes the scroll animated
                block: 'start'     // Aligns the top of the section to the top of the viewport
            });
        }, 150); // Adjust delay (ms) if needed
    }
});


// === Loading Indicator Logic ===
function initLoadingIndicator() {
    const skillForm = document.getElementById('skill-form');
    const loadingIndicator = document.getElementById('loading-indicator');
    const submitButton = document.getElementById('submit-recommendations-btn'); // Get the button

    // Exit if elements aren't found
    if (!skillForm || !loadingIndicator || !submitButton) {
        // console.log('Loading indicator elements not found, skipping initialization.');
        return;
    }

    skillForm.addEventListener('submit', () => {
        // Show the loading indicator immediately when submit starts
        loadingIndicator.style.display = 'block';
        // Optional: Disable button to prevent double submission
        submitButton.disabled = true;
        submitButton.textContent = 'Loading...'; // Change button text

        // Note: The indicator will disappear automatically when the page reloads
        // after the server processes the request and redirects back.
    });

    console.log('Loading indicator initialized.'); // For debugging
}

// Make sure to call the function after the DOM is loaded
// Add this call inside your existing DOMContentLoaded listener if you have one
document.addEventListener('DOMContentLoaded', () => {
    // initTestimonialSlider(); // Your other initializations
    // initSkillFilter();     // Your other initializations
    initLoadingIndicator(); // Initialize the loading indicator
});

