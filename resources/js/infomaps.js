mapboxgl.accessToken =
    "pk.eyJ1IjoibGFuZ25vdDEyMyIsImEiOiJjbTh1NWt1d2kwaWluMnJwa2doOGI2bmplIn0.J4eyM481cjNdMp_UuiI4ng";

const map = new mapboxgl.Map({
    container: "mape",
    style: "mapbox://styles/mapbox/streets-v11",
    center: [123.8934978720022, 10.298715609042217], // Cebu City coordinates
    zoom: 12,
});

// Function to get user location
function getUserLocation() {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                const userCoords = [
                    position.coords.longitude,
                    position.coords.latitude,
                ];

                // Add user location marker
                new mapboxgl.Marker({ color: "blue" })
                    .setLngLat(userCoords)
                    .setPopup(new mapboxgl.Popup().setText("Your Location"))
                    .addTo(map);

                // Fetch and draw route
                getRoute(userCoords, [123.8934978720022, 10.298715609042217]);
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

// Function to get route using Mapbox Directions API
async function getRoute(start, end) {
    const url = `https://api.mapbox.com/directions/v5/mapbox/driving/${start[0]},${start[1]};${end[0]},${end[1]}?steps=true&geometries=geojson&access_token=${mapboxgl.accessToken}`;

    const response = await fetch(url);
    const data = await response.json();
    const route = data.routes[0].geometry;

    // Add route to map
    map.addLayer({
        id: "route",
        type: "line",
        source: {
            type: "geojson",
            data: { type: "Feature", geometry: route },
        },
        layout: { "line-join": "round", "line-cap": "round" },
        paint: { "line-color": "#ff0000", "line-width": 4 },
    });

    // Add destination marker
    new mapboxgl.Marker({ color: "red" })
        .setLngLat(end)
        .setPopup(new mapboxgl.Popup().setText("Rizwoods College"))
        .addTo(map);
}

// Initialize map and user location
map.on("load", getUserLocation);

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
});
