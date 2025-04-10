document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('skill-search');
    const skillCards = document.querySelectorAll('.skill-card'); // Get all skill cards

    if (!searchInput || !skillCards.length) {
        return; // Exit if elements aren't found
    }

    searchInput.addEventListener('input', (event) => {
        const searchTerm = event.target.value.toLowerCase().trim();

        skillCards.forEach(card => {
            const skillNameElement = card.querySelector('.skill-name');
            // Check if skillNameElement exists before accessing textContent
            const skillName = skillNameElement ? skillNameElement.textContent.toLowerCase() : '';

            // Show card if search term is empty or skill name includes the search term
            if (searchTerm === '' || skillName.includes(searchTerm)) {
                card.style.display = ''; // Show card (reset display)
            } else {
                card.style.display = 'none'; // Hide card
            }
        });
    });

    // === Submit Animation Logic ===
    const skillForm = document.getElementById('skill-form');
    const loadingOverlay = document.getElementById('loading-overlay');
    const submitButton = document.getElementById('submit-recommendations-btn'); // Ensure button has this ID
    const skillSection = document.getElementById('skill-selector'); // Section with skills
    const resultsSection = document.getElementById('results-section'); // Section with results

    if (skillForm && loadingOverlay && submitButton && skillSection) {
        skillForm.addEventListener('submit', () => {
            // Show overlay immediately
            loadingOverlay.style.display = 'flex';

            // Add fade-out class to skill section
            skillSection.classList.add('is-fading-out');

            // If results were already visible, fade them out too
            if (resultsSection && resultsSection.offsetParent !== null) {
                 resultsSection.classList.add('is-fading-out');
            }

            // Disable button
            submitButton.disabled = true;
            submitButton.textContent = 'Loading...'; // Optional text change

            // Allow the native form submission to proceed -> page reloads
        });
    }
     // ===========================

    // === Scroll to results logic (Keep from previous step) ===
     if (resultsSection) {
        // Check if URL has #results or if results were likely just loaded
        // A simple check is just if the section exists and isn't empty,
        // but might scroll on every load. Only scroll if redirected? Hard without backend flag.
        // Let's try scrolling if the results section has actual recommendation content.
        const recommendationsTable = resultsSection.querySelector('.results-table');
        if(recommendationsTable) { // Only scroll if the results table is actually rendered
            setTimeout(() => {
                resultsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }, 150); // Short delay
        }
     }
     // ========================================================

     console.log('Recommendation page JS initialized.');
});