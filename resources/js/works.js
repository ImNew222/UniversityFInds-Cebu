document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.querySelector(".search-bar");
    const filterPublic = document.getElementById("filter-public");
    const filterPrivate = document.getElementById("filter-private");
    const sortSelect = document.getElementById("sort");
    const schoolDivs = document.querySelectorAll("[data-type]");

    // Function to filter and sort schools
    function updateResults() {
        const searchText = searchInput.value.toLowerCase();
        const showPublic = filterPublic.checked;
        const showPrivate = filterPrivate.checked;
        let filteredSchools = Array.from(schoolDivs);

        // Filter by search text
        filteredSchools = filteredSchools.filter((school) => {
            const schoolName = school
                .querySelector(".name-school-p")
                .innerText.toLowerCase();
            return schoolName.includes(searchText);
        });

        // Filter by type (public/private)
        filteredSchools = filteredSchools.filter((school) => {
            const type = school.getAttribute("data-type");
            return (
                (type === "public" && showPublic) ||
                (type === "private" && showPrivate)
            );
        });

        // Sort schools
        filteredSchools.sort((a, b) => {
            const nameA = a
                .querySelector(".name-school-p")
                .innerText.toLowerCase();
            const nameB = b
                .querySelector(".name-school-p")
                .innerText.toLowerCase();

            if (sortSelect.value === "a-z") return nameA.localeCompare(nameB);
            if (sortSelect.value === "z-a") return nameB.localeCompare(nameA);
        });

        // Hide all schools
        schoolDivs.forEach((school) => (school.style.display = "none"));

        // Show only filtered schools
        filteredSchools.forEach((school) => (school.style.display = "block"));
    }

    // Attach event listeners
    searchInput.addEventListener("input", updateResults);
    filterPublic.addEventListener("change", updateResults);
    filterPrivate.addEventListener("change", updateResults);
    sortSelect.addEventListener("change", updateResults);

    // Initialize on page load
    updateResults();
});
