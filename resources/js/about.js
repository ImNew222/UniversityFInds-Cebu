document.addEventListener('DOMContentLoaded', () => {
    const circles = document.querySelectorAll('.team-circle');
    const detailPlaceholder = document.getElementById('team-member-detail-placeholder');
    const detailImg = document.getElementById('detail-img');
    const detailName = document.getElementById('detail-name');
    const detailDescription = document.getElementById('detail-description');
    const detailRole = document.getElementById('role');
    let currentSelectedCircle = null;
    const transitionDuration = 400; // Match CSS opacity transition time in milliseconds


    // --- ADD THIS: Select the close button ---
    const closeButton = document.querySelector('.close-detail-btn');
    // -----------------------------------------

    // --- Function to HIDE the detail card (fade out) ---
    function hideDetailCard() { // Or rename to showCirclesView if you prefer
        if (detailPlaceholder) {
            detailPlaceholder.classList.remove('active');
        }
        // --- Keep this if using the circles hiding method ---
        // if (teamCirclesContainer) {
        //    teamCirclesContainer.classList.remove('hidden');
        // }
        // --- Or ensure circles are simply visible if never hidden ---
        if (teamCirclesContainer) {
            teamCirclesContainer.style.display = 'flex'; // Or block etc.
        }

        if (currentSelectedCircle) {
            currentSelectedCircle.classList.remove('selected');
            currentSelectedCircle = null;
        }
    }



    // --- Function to HIDE the detail card (fade out) ---
    function hideDetailCard() {
        if (detailPlaceholder) {
            detailPlaceholder.classList.remove('active');
        }
        if (currentSelectedCircle) {
            currentSelectedCircle.classList.remove('selected');
            currentSelectedCircle = null;
        }
    }

    // --- Function to UPDATE and SHOW the detail card ---
    function updateAndShowCard(clickedCircle) {
        // Get Data
        const imgSrc = clickedCircle.dataset.imgSrc;
        const name = clickedCircle.dataset.name;
        const description = clickedCircle.dataset.description;
        const role = clickedCircle.dataset.role;

        // Update Placeholder Content
        if (detailImg) {
            detailImg.src = imgSrc || '';
            detailImg.alt = name || 'Team Member';
        }
        if (detailName) {
            detailName.textContent = name || '';
        }

        if (detailRole) {
            detailRole.textContent = role || '';
        }

        if (detailDescription) {
            detailDescription.textContent = description || '';
        }


        // Show the Placeholder (trigger fade-in)
        if (detailPlaceholder) {
            detailPlaceholder.classList.add('active');
        }

        // Update Selected Circle Visual
        if (currentSelectedCircle) {
            currentSelectedCircle.classList.remove('selected');
        }
        clickedCircle.classList.add('selected');
        currentSelectedCircle = clickedCircle;
    }


    // --- Event Listener for Each Circle ---
    circles.forEach(circle => {
        circle.addEventListener('click', (event) => {
            const clickedCircle = event.target;

            // --- Toggle Behavior ---
            if (currentSelectedCircle === clickedCircle) {
                hideDetailCard(); // Hide if clicking the same one
                return;
            }

            // --- If clicking a new/different circle ---

            // Check if a card is already visible (and selected circle exists)
            if (currentSelectedCircle && detailPlaceholder.classList.contains('active')) {
                // 1. Start fade-out of the current card
                detailPlaceholder.classList.remove('active');

                // 2. Wait for fade-out to finish, then update and fade-in
                setTimeout(() => {
                    updateAndShowCard(clickedCircle);
                }, transitionDuration); // Wait for CSS transition duration

            } else {
                // If no card is currently visible, just update and show immediately
                updateAndShowCard(clickedCircle);
            }
        });
    });

    if (closeButton) {
closeButton.addEventListener('click', () => {
    hideDetailCard(); // Call the same function to hide the card
});
}
// --------------------------------------------------

});