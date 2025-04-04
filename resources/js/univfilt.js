document.addEventListener("DOMContentLoaded", function () {
    fetchUniversities();
});

function fetchUniversities() {
    fetch("/school") // Laravel API route
        .then(response => response.json())
        .then(data => {
            displayUniversities(data);
        })
        .catch(error => console.error("Error fetching data:", error));
}

function displayUniversities(universities) {
    const container = document.querySelector(".div2"); // Adjust based on where you want to display schools
    container.innerHTML = ""; // Clear previous content

    universities.forEach(university => {
        const universityDiv = document.createElement("div");
        universityDiv.classList.add("university");
        universityDiv.dataset.type = university.type.toLowerCase(); // 'public' or 'private'

        universityDiv.innerHTML = `
            <div class="containerdan">
                <div class="left-box">
                    <img class="logo-img" src="${university.logo}" alt="${university.name}">
                </div>
                <div class="right-content">
                    <div class="bar">
                        <p class="name-school-p">${university.name}</p>
                    </div>
                    <div class="bar">
                        <p><i class="fa-solid fa-location-dot location-icon"></i> ${university.address}</p>
                    </div>
                    <div class="small-boxes">
                        <div class="small-box">
                            <button onclick="showOnMap('${university.latitude}', '${university.longitude}')">See on Map!</button>
                        </div>
                        <div class="small-box">
                            <button>See more</button>
                        </div>
                    </div>
                </div>
            </div>
        `;

        container.appendChild(universityDiv);
    });
}

function showOnMap(lat, lng) {
    alert(`Show on map: ${lat}, ${lng}`);
}
