mapboxgl.accessToken =
    "pk.eyJ1IjoibGFuZ25vdDEyMyIsImEiOiJjbTh1NWt1d2kwaWluMnJwa2doOGI2bmplIn0.J4eyM481cjNdMp_UuiI4ng";

// Function to initialize a map
function initializeMap(containerId, destination, destinationName) {
    const container = document.getElementById(containerId);
    if (!container) {
        console.error(`Error: Map container '${containerId}' not found!`);
        return;
    }

    // Remove existing map if it exists
    if (container.mapboxInstance) {
        container.mapboxInstance.remove();
    }

    // Create a new map instance
    const map = new mapboxgl.Map({
        container: containerId,
        style: "mapbox://styles/mapbox/streets-v11",
        center: destination,
        zoom: 13, // Closer view for better visibility
    });

    // Save the map instance in the container
    container.mapboxInstance = map;

    // Function to get user location
    function getUserLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const userCoords = [
                        position.coords.longitude,
                        position.coords.latitude,
                    ];

                    new mapboxgl.Marker({ color: "blue" })
                        .setLngLat(userCoords)
                        .setPopup(new mapboxgl.Popup().setText("Your Location"))
                        .addTo(map);

                    getRoute(userCoords, destination);
                },
                (error) => {
                    console.error("Error getting user location:", error);
                    alert("Location access denied. Please enable it.");
                }
            );
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    }

    // Function to fetch and draw route
    async function getRoute(start, end) {
        const url = `https://api.mapbox.com/directions/v5/mapbox/driving/${start[0]},${start[1]};${end[0]},${end[1]}?steps=true&geometries=geojson&access_token=${mapboxgl.accessToken}`;
        const response = await fetch(url);
        const data = await response.json();
        const route = data.routes[0].geometry;

        map.addLayer({
            id: `route-${containerId}`,
            type: "line",
            source: {
                type: "geojson",
                data: { type: "Feature", geometry: route },
            },
            layout: { "line-join": "round", "line-cap": "round" },
            paint: { "line-color": "#ff0000", "line-width": 4 },
        });

        new mapboxgl.Marker({ color: "red" })
            .setLngLat(end)
            .setPopup(new mapboxgl.Popup().setText(destinationName))
            .addTo(map);
    }

    // Load user location when the map is ready
    map.on("load", getUserLocation);
}

// Initialize maps for all locations
document.addEventListener("DOMContentLoaded", () => {
    initializeMap(
        "map-cts",
        [123.89059879086612, 10.297848517966953],
        "College of Technological Sciences - Cebu"
    );

    initializeMap(
        "mape",
        [123.8934978720022, 10.298715609042217],
        "Rizwoods College"
    );

    // **NEW: Initialize CEC Map**
    initializeMap(
        "map-cec",
        [123.89594179375499, 10.29470734902885],
        "Cebu Eastern College"
    );
});
