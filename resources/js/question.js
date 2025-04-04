const apiKey = "AIzaSyBP2_oPfe3929LecjvAyKYMU3P1KF15Crs"; // Replace with your actual API key

async function fetchProgramRecommendations(query) {
    const url = `https://kgsearch.googleapis.com/v1/entities:search?query=${query}&key=${apiKey}&limit=5&types=EducationalOccupationalProgram`;

    try {
        const response = await fetch(url);
        const data = await response.json();
        console.log(data); // Check API response
        displayRecommendations(data.itemListElement);
    } catch (error) {
        console.error("Error fetching data:", error);
        document.getElementById("recommendationResults").innerText =
            "Failed to fetch recommendations.";
    }
}

// Display results properly
function displayRecommendations(results) {
    const container = document.getElementById("recommendationResults");
    container.innerHTML = ""; // Clear previous results
    container.style.display = "block"; // Make sure it shows up

    if (!results || results.length === 0) {
        container.innerText = "No recommendations found.";
        return;
    }

    results.forEach((item) => {
        const program = item.result;
        const div = document.createElement("div");
        div.classList.add("program-item");
        div.innerHTML = `
            <h4>${program.name}</h4>
            <p>${program.description || "No description available."}</p>
            <a href="${program.url}" target="_blank">More Info</a>
        `;
        container.appendChild(div);
    });
}

// Attach event listeners only ONCE
document.getElementById("interestBasedButton").addEventListener("click", () => {
    document.getElementById("recommendationResults").innerHTML =
        "<p>Loading recommendations...</p>";
    fetchProgramRecommendations("college programs");
});

document
    .getElementById("careerAssessmentButton")
    .addEventListener("click", () => {
        document.getElementById("recommendationResults").innerHTML =
            "<p>Loading recommendations...</p>";
        fetchProgramRecommendations("career assessment college");
    });
