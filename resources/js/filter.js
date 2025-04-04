document.addEventListener("DOMContentLoaded", function () {
    document.getElementById("filter-public").addEventListener("change", filterSchools);
    document.getElementById("filter-private").addEventListener("change", filterSchools);
    document.getElementById("sort").addEventListener("change", filterSchools);
});

function filterSchools() {
    const showPublic = document.getElementById("filter-public").checked;
    const showPrivate = document.getElementById("filter-private").checked;
    const sortOrder = document.getElementById("sort").value;

    let schools = document.querySelectorAll(".university");
    schools.forEach(school => {
        const type = school.dataset.type;
        school.style.display = (type === "public" && showPublic) || (type === "private" && showPrivate) ? "block" : "none";
    });

    let sortedSchools = Array.from(schools).filter(school => school.style.display === "block");
    sortedSchools.sort((a, b) => {
        let nameA = a.querySelector(".name-school-p").textContent.toLowerCase();
        let nameB = b.querySelector(".name-school-p").textContent.toLowerCase();
        return sortOrder === "a-z" ? nameA.localeCompare(nameB) : nameB.localeCompare(nameA);
    });

    const container = document.querySelector(".div2");
    container.innerHTML = "";
    sortedSchools.forEach(school => container.appendChild(school));
}
