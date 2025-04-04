// Initialize Map - Centered on Cebu City
var map = L.map("map").setView([10.3157, 123.8854], 12);
L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    zIndex: -100,
    attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
}).addTo(map);

// Add markers to the map
schools.forEach(school => {
    const marker = L.marker(school.location)
        .bindPopup(school.name)
        .addTo(map);

    marker.on("click", function () {
        panToSchool(school.location);
    });
});

// Move map to selected school
function panToSchool(location) {
    map.flyTo(location, 16, { duration: 1 });
}

// Add Google Maps as a layer
var googleLayer = L.gridLayer.googleMutant({
    type: "terrain", // Other options: 'satellite', 'terrain', 'hybrid'
}).addTo(map);
