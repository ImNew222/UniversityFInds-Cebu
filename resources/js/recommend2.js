// resources/js/recommend.js OR resources/js/recommend1.js

document.addEventListener('DOMContentLoaded', () => {

    // --- Elements ---
    const modalWindow = document.getElementById('schoolModal');
    const modalHeader = document.getElementById('schoolModalHeader');
    const modalTitle = document.getElementById('modalTitle'); // Used for aria-labelledby
    const schoolList = document.getElementById('schoolList');
    const closeModalBtn = document.getElementById('closeModalBtn');

    if (typeof APP_URL === 'undefined') {
        console.error("APP_URL is not defined. Make sure it's set in your Blade template.");
    }

    if (!modalWindow || !modalHeader || !modalTitle || !schoolList || !closeModalBtn) {
        console.warn("Draggable school window elements not found. Functionality will be disabled.");
        return;
    }

    const courseLinks = document.querySelectorAll('#results-section .course-link');

    // --- State Variables for Dragging & Focus ---
    let isDragging = false;
    let offsetX, offsetY;
    let previouslyFocusedElement; // To store element that had focus before modal opened

    // --- Functions ---

    function openModal(event) {
        previouslyFocusedElement = document.activeElement; // Save current focus

        const button = event.currentTarget;
        const courseName = button.dataset.course || 'Unknown Course';
        let schoolsData = [];

        try {
            schoolsData = JSON.parse(button.dataset.schools || '[]');
        } catch (e) {
            console.error("Error parsing schools data:", e, "Raw data:", button.dataset.schools);
        }

        modalTitle.textContent = `Schools Offering ${courseName}`;
        schoolList.innerHTML = '';

        if (schoolsData && schoolsData.length > 0) {
            schoolsData.forEach(school => {
                const li = document.createElement('li');
                const a = document.createElement('a');
                a.textContent = school.name;
                if (typeof APP_URL !== 'undefined') {
                    a.href = `${APP_URL}/schools/${school.slug}`;
                } else {
                    a.href = `/schools/${school.slug}`;
                    console.warn("APP_URL not defined, using relative path for school link.");
                }
                // a.target = "_blank"; // Optional: Open in new tab
                li.appendChild(a);
                schoolList.appendChild(li);
            });
        } else {
            // ... (no schools message)
            const li = document.createElement('li');
            li.textContent = 'No specific schools listed for this course yet.';
            li.style.fontStyle = 'italic';
            li.style.color = '#6b7280';
            schoolList.appendChild(li);
        }

        modalWindow.style.display = 'block';
        const modalHeight = modalWindow.offsetHeight;
        const modalWidth = modalWindow.offsetWidth;
        const initialTop = window.scrollY + (window.innerHeight / 2) - (modalHeight / 2);
        const initialLeft = (window.innerWidth / 2) - (modalWidth / 2);
        modalWindow.style.top = Math.max(window.scrollY + 10, initialTop) + 'px';
        modalWindow.style.left = Math.max(10, initialLeft) + 'px';
        modalWindow.style.transform = 'none';

        // Set focus to the close button (or first link if no close button was desired)
        closeModalBtn.focus();

        // Add keydown listener for focus trapping and Escape key
        modalWindow.addEventListener('keydown', handleModalKeyDown);
    }

    function closeModal() {
        modalWindow.style.display = 'none';
        modalWindow.removeEventListener('keydown', handleModalKeyDown); // Clean up listener

        // Restore focus to the element that opened the modal
        if (previouslyFocusedElement) {
            previouslyFocusedElement.focus();
        }
    }

    // --- Focus Trapping & Escape Key Handler ---
    function handleModalKeyDown(e) {
        if (e.key === 'Escape') {
            closeModal();
            return;
        }

        if (e.key === 'Tab') {
            // Find all focusable elements within the modal
            const focusableElements = Array.from(
                modalWindow.querySelectorAll(
                    'a[href], button:not([disabled]), textarea, input, select, [tabindex]:not([tabindex="-1"])'
                )
            ).filter(el => el.offsetParent !== null); // Filter out hidden elements

            if (!focusableElements.length) return; // No focusable elements

            const firstElement = focusableElements[0];
            const lastElement = focusableElements[focusableElements.length - 1];

            if (e.shiftKey) { // Shift + Tab
                if (document.activeElement === firstElement) {
                    lastElement.focus();
                    e.preventDefault();
                }
            } else { // Tab
                if (document.activeElement === lastElement) {
                    firstElement.focus();
                    e.preventDefault();
                }
            }
        }
    }


    // --- Dragging Event Handlers (Mouse & Touch - same as before) ---
    function onMouseDown(e) {
        if (e.target === modalHeader || e.target === modalTitle) {
            isDragging = true;
            offsetX = e.clientX - modalWindow.offsetLeft;
            offsetY = e.clientY - modalWindow.offsetTop;
            modalHeader.style.cursor = 'grabbing';
            modalWindow.style.userSelect = 'none';
            window.addEventListener('mousemove', onMouseMove);
            window.addEventListener('mouseup', onMouseUp);
        }
    }

    function onMouseMove(e) {
        if (!isDragging) return;
        let newX = e.clientX - offsetX;
        let newY = e.clientY - offsetY;
        positionElement(newX, newY);
    }

    function onMouseUp() {
        if (isDragging) {
            isDragging = false;
            modalHeader.style.cursor = 'move';
            modalWindow.style.removeProperty('user-select');
            window.removeEventListener('mousemove', onMouseMove);
            window.removeEventListener('mouseup', onMouseUp);
        }
    }

    function onTouchStart(e) {
        if (e.target === modalHeader || e.target === modalTitle) {
            isDragging = true;
            const touch = e.touches[0];
            offsetX = touch.clientX - modalWindow.offsetLeft;
            offsetY = touch.clientY - modalWindow.offsetTop;
            modalHeader.style.cursor = 'grabbing';
            modalWindow.style.userSelect = 'none';
            window.addEventListener('touchmove', onTouchMove, { passive: false });
            window.addEventListener('touchend', onTouchEnd);
            window.addEventListener('touchcancel', onTouchEnd);
        }
    }

    function onTouchMove(e) {
        if (!isDragging) return;
        e.preventDefault();
        const touch = e.touches[0];
        let newX = touch.clientX - offsetX;
        let newY = touch.clientY - offsetY;
        positionElement(newX, newY);
    }

    function onTouchEnd() {
        if (isDragging) {
            isDragging = false;
            modalHeader.style.cursor = 'move';
            modalWindow.style.removeProperty('user-select');
            window.removeEventListener('touchmove', onTouchMove);
            window.removeEventListener('touchend', onTouchEnd);
            window.removeEventListener('touchcancel', onTouchEnd);
        }
    }

    function positionElement(x, y) {
        const maxW = window.innerWidth - modalWindow.offsetWidth;
        const maxH = document.body.scrollHeight - modalWindow.offsetHeight;
        x = Math.max(0, Math.min(x, maxW));
        y = Math.max(0, Math.min(y, maxH));
        modalWindow.style.left = x + 'px';
        modalWindow.style.top = y + 'px';
        modalWindow.style.transform = 'none';
    }

    // --- Attach Event Listeners ---
    if (courseLinks.length > 0) {
        courseLinks.forEach(link => {
            link.addEventListener('click', openModal);
        });
    } else {
        console.warn("No course link buttons found with the class '.course-link' in '#results-section'.");
    }

    closeModalBtn.addEventListener('click', closeModal);
    modalHeader.addEventListener('mousedown', onMouseDown);
    modalHeader.addEventListener('touchstart', onTouchStart, { passive: true });

});
