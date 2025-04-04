mapboxgl.accessToken =
    "pk.eyJ1IjoibGFuZ25vdDEyMyIsImEiOiJjbTh1NWt1d2kwaWluMnJwa2doOGI2bmplIn0.J4eyM481cjNdMp_UuiI4ng";
const foursquareApiKey = "fsq3YNsDMH01x1qCh3MiC9Pd4tmxeAEo3gs5BiDZ/nEzW9E=";

// Initialize Mapbox
const map = new mapboxgl.Map({
    container: "map",
    style: "mapbox://styles/mapbox/streets-v11",
    center: [123.8854, 10.3157], // Cebu City
    zoom: 12,
    pitch: 45,
    bearing: -17.6,
    antialias: true,
});

// Add 3D Terrain and Buildings
map.on("load", () => {
    map.addSource("mapbox-dem", {
        type: "raster-dem",
        url: "mapbox://mapbox.mapbox-terrain-dem-v1",
        tileSize: 512,
        maxzoom: 14,
    });
    map.setTerrain({ source: "mapbox-dem", exaggeration: 1.5 });

    map.addLayer({
        id: "3d-buildings",
        source: "composite",
        "source-layer": "building",
        type: "fill-extrusion",
        minzoom: 15,
        paint: {
            "fill-extrusion-color": "#fff",
            "fill-extrusion-height": ["get", "height"],
            "fill-extrusion-base": ["get", "min_height"],
            "fill-extrusion-opacity": 0.9,
        },
    });
});

const directions = new MapboxDirections({
    accessToken: mapboxgl.accessToken,
    unit: "metric",
    profile: "mapbox/driving",
    interactive: false,
});
map.addControl(directions, "top-left");

let userLocation = null;

// Get User Location
function getUserLocation(callback = null) {
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(
            (position) => {
                userLocation = [
                    position.coords.longitude,
                    position.coords.latitude,
                ];
                new mapboxgl.Marker({ color: "red" })
                    .setLngLat(userLocation)
                    .setPopup(new mapboxgl.Popup().setText("You are here"))
                    .addTo(map);
                map.flyTo({ center: userLocation, zoom: 14 });
                if (callback) callback();
            },
            () => alert("Geolocation permission denied.")
        );
    } else {
        alert("Geolocation is not supported by this browser.");
    }
}

document
    .getElementById("nearMeButton")
    .addEventListener("click", () => getUserLocation());

// Schools Data
const schools = [
    {
        name: "University of San Carlos",
        location: [123.8987217, 10.2992204],
        logo: "https://upload.wikimedia.org/wikipedia/en/3/3d/USC_Cebu_logo.png",
        link: "https://www.usc.edu.ph/",
    },
    {
        name: "Cebu Institute of Technology - University",
        location: [123.88049246491904, 10.294976136558503],
        logo: "https://upload.wikimedia.org/wikipedia/en/9/98/Cebu_Institute_of_Technology_University_Seal.svg",
        link: "https://www.cit.edu/",
    },
    {
        name: "University of Cebu",
        location: [123.8977041189755, 10.29826196778245],
        logo: "https://www.uc.edu.ph/images/logo.png",
        link: "https://www.uc.edu.ph/",
    },
    {
        name: "Cebu Doctors' University",
        location: [123.93299636677015, 10.320292985866475],
        logo: "#",
        link: "https://www.cebudoctorsuniversity.edu/",
    },
    {
        name: "University of the Visayas",
        location: [123.90128564284433, 10.298480505573304],
        logo: "#",
        link: "https://www.uv.edu.ph/",
    },
    {
        name: "Southwestern University PHINMA",
        location: [123.89131081887798, 10.303208515414735],
        logo: "#",
        link: "https://swu.edu.ph/",
    },
    {
        name: "Asian College of Technology",
        location: [123.89592836959233, 10.298837892999735],
        logo: "#",
        link: "https://act.edu.ph/",
    },
    {
        name: "Abellana National School",
        location: [123.89607609745643, 10.301019996211203],
        logo: "#",
        link: "https://www.abellananationalschool.edu.ph/",
    },
    {
        name: "Cebu Normal University - Main Campus",
        location: [123.89675237234773, 10.30172404793108],
        logo: "#",
        link: "https://cnu.edu.ph/",
    },
    {
        name: "Rizwoods Colleges",
        location: [123.8935046414214, 10.298724397825866],
        logo: "#",
        link: "#",
    },
    {
        name: "Cebu Eastern College",
        location: [123.89601689560567, 10.294467197247775],
        logo: "#",
        link: "#",
    },
    {
        name: "College of Technological Science - Cebu",
        location: [123.8906265533026, 10.297972708004327],
        logo: "#",
        link: "#",
    },
];

// Add School Markers with Styled Popups
schools.forEach((school) => {
    const popupContent = `
        <div class="popup-container">
            <img src="${school.logo}" alt="${school.name}" class="popup-logo">
            <h3 class="popup-title">${school.name}</h3>
            <div class="popup-actions">
                <a href="${school.link}" class="popup-btn" target="_blank">View Details</a>
                <button class="popup-btn directions-btn" data-lng="${school.location[0]}" data-lat="${school.location[1]}">Get Directions</button>
            </div>
        </div>
    `;
    const popup = new mapboxgl.Popup({ offset: 25 }).setHTML(popupContent);
    new mapboxgl.Marker().setLngLat(school.location).setPopup(popup).addTo(map);
});

// Handle Directions Button Click
document.addEventListener("click", function (event) {
    if (event.target.classList.contains("directions-btn")) {
        const lng = event.target.getAttribute("data-lng");
        const lat = event.target.getAttribute("data-lat");
        if (lng && lat && userLocation) {
            directions.setOrigin(userLocation);
            directions.setDestination([parseFloat(lng), parseFloat(lat)]);
        } else {
            getUserLocation(() => {
                directions.setOrigin(userLocation);
                directions.setDestination([parseFloat(lng), parseFloat(lat)]);
            });
        }
    }
});

//Foursquare API Query
async function fetchNearbyColleges() {
    if (!userLocation) {
        alert("Please allow location access first!");
        return;
    }

    const [lng, lat] = userLocation;
    const url = `https://api.foursquare.com/v3/places/search?categories=19026&ll=${lat},${lng}&radius=5000&limit=10`;

    try {
        const response = await fetch(url, {
            headers: {
                Authorization: foursquareApiKey,
                Accept: "application/json",
            },
        });
        const data = await response.json();
        addCollegeMarkers(data.results);
    } catch (error) {
        console.error("Error fetching colleges:", error);
    }
}

function addCollegeMarkers(colleges) {
    colleges.forEach((college) => {
        const name = college.name;
        const location = [
            college.geocodes.main.longitude,
            college.geocodes.main.latitude,
        ];
        const link = college.website || "#";

        new mapboxgl.Marker({ color: "blue" })
            .setLngLat(location)
            .setPopup(
                new mapboxgl.Popup().setHTML(`
                <div class="popup-container">
                    <h3>${name}</h3>
                    <a href="${link}" target="_blank" class="popup-btn">View Details</a>
                    <button class="popup-btn directions-btn" data-lng="${location[0]}" data-lat="${location[1]}">Get Directions</button>
                </div>
            `)
            )
            .addTo(map);
    });
}

document.getElementById("nearMeButton").addEventListener("click", () => {
    getUserLocation(fetchNearbyColleges);
});

// Get reference to the search bar and suggestions container
const searchBar = document.getElementById("searchBar");
const suggestionsContainer = document.getElementById("suggestions");

// Handle input event to search schools
searchBar.addEventListener("input", function (e) {
    const query = e.target.value.toLowerCase().trim();

    // Clear suggestions if input is empty
    if (query === "") {
        suggestionsContainer.innerHTML = "";
        suggestionsContainer.style.display = "none";
        return;
    }

    // Filter the schools based on the search query
    const filteredSchools = schools.filter((school) =>
        school.name.toLowerCase().includes(query)
    );

    // Clear previous suggestions
    suggestionsContainer.innerHTML = "";

    // Show the matching results or a "no results" message
    if (filteredSchools.length > 0) {
        filteredSchools.forEach((school) => {
            const suggestionDiv = document.createElement("div");
            suggestionDiv.textContent = school.name;
            suggestionDiv.classList.add("suggestion-item");
            suggestionDiv.addEventListener("click", function () {
                map.flyTo({
                    center: school.location,
                    zoom: 15,
                    essential: true,
                });
                showPopupForSchool(school);
            });
            suggestionsContainer.appendChild(suggestionDiv);
        });
        suggestionsContainer.style.display = "block"; // Show suggestions
    } else {
        const noResultsDiv = document.createElement("div");
        noResultsDiv.textContent = "No results found";
        noResultsDiv.classList.add("no-results");
        suggestionsContainer.appendChild(noResultsDiv);
        suggestionsContainer.style.display = "block"; // Show suggestions
    }
});

// Show the school popup when clicked
function showPopupForSchool(school) {
    const popupContent = `
        <div class="popup-container">
            <img src="${school.logo}" alt="${school.name}" class="popup-logo">
            <h3 class="popup-title">${school.name}</h3>
            <div class="popup-actions">
                <a href="${school.link}" class="popup-btn" target="_blank">View Details</a>
                <button class="popup-btn directions-btn" data-lng="${school.location[0]}" data-lat="${school.location[1]}">Get Directions</button>
            </div>
        </div>
    `;
    new mapboxgl.Popup({ offset: 25 })
        .setLngLat(school.location)
        .setHTML(popupContent)
        .addTo(map);
}

const clearSearch = document.getElementById("clearSearch");
// Show/hide clear button based on input
searchBar.addEventListener("input", function () {
    if (searchBar.value.trim() !== "") {
        clearSearch.style.display = "block"; // Show X button
    } else {
        clearSearch.style.display = "none"; // Hide X button
    }
});

// Clear search and hide suggestions when X button is clicked
clearSearch.addEventListener("click", function () {
    searchBar.value = "";
    suggestionsContainer.innerHTML = "";
    suggestionsContainer.style.display = "none";
    clearSearch.style.display = "none";
});
