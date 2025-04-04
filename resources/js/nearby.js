// DOM Elements
const nearMeButton = document.getElementById("nearMeButton");
const nearbySchoolsDiv = document.getElementById("nearbySchools");
let userLocationMarker;

// "Near Me" button functionality
nearMeButton.addEventListener('click', function () {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(showPosition, showError);
    } else {
        nearbySchoolsDiv.innerHTML = "Geolocation is not supported by this browser.";
    }
});

// Show user position and find nearby schools
function showPosition(position) {
    const userLatLng = L.latLng(position.coords.latitude, position.coords.longitude);

    if (userLocationMarker) {
        map.removeLayer(userLocationMarker);
    }

    userLocationMarker = L.marker(userLatLng, {
        icon: L.icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-red.png',
            iconSize: [25, 41],
            iconAnchor: [12, 41]
        })
    }).addTo(map);

    map.flyTo(userLatLng, 14);

    // Calculate and display nearby schools
    const schoolsWithDistance = schools.map(school => ({
        ...school,
        distance: userLatLng.distanceTo(L.latLng(school.location))
    }))
    .sort((a, b) => a.distance - b.distance)
    .slice(0, 5);

    displayNearbySchools(schoolsWithDistance);
}

// Display nearby schools in a table
function displayNearbySchools(schools) {
    let schoolsHtml = `
        <h3>Nearby Schools</h3>
        <table>
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>School Name</th>
                    <th>Distance (km)</th>
                </tr>
            </thead>
            <tbody>
    `;
    schools.forEach((school, index) => {
        schoolsHtml += `
            <tr>
                <td>${index + 1}</td>
                <td>${school.name}</td>
                <td>${(school.distance / 1000).toFixed(2)}</td>
            </tr>
        `;
    });

    schoolsHtml += "</tbody></table>";
    nearbySchoolsDiv.innerHTML = schoolsHtml;
}

// Handle geolocation errors
function showError(error) {
    const messages = {
        1: "User denied the request for Geolocation.",
        2: "Location information is unavailable.",
        3: "The request to get user location timed out.",
        0: "An unknown error occurred."
    };
    nearbySchoolsDiv.innerHTML = messages[error.code] || messages[0];
}
