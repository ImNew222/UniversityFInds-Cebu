<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cebu City Schools Map</title>

    <!-- Google Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300..700&display=swap" rel="stylesheet">


    <link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet">
    <script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
    <link rel="stylesheet"
        href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.1.1/mapbox-gl-directions.css" />
    <script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.1.1/mapbox-gl-directions.js"></script>
    <!-- Vite Assets -->
    @vite(['resources/css/containerMap.css', 'resources/css/box.css', 'resources/css/map.css', 'resources/css/sidebar.css', 'resources/js/univ.js', 'resources/css/header.css', 'resources/css/quest.css'])
</head>
<style>
    * {
        box-sizing: border-box;
        justify-content: center;
        align-content: center;
    }

    body {
        justify-content: center;
        align-content: center;
    }
</style>

<body>
    <div class="header">
        <div class="header-container">
            <div>
                <a href="{{ route('main') }}" style="display: flex; align-items: center; text-decoration: none;">
                    <img class="main-logo" src="{{ asset('imgs/logo-main.png') }}" alt="University Background"
                        style="width: 65px; height: auto; margin-right: 10px;">
                    <h4 style="color:white;">University<span style="color: #007BFF;">Finds</span>
                    </h4>
                </a>
            </div>
        </div>
    </div>


    @include('layouts.sidebar')
    @include('layouts.button')
    <div id="searchContainer">
        <input type="text" id="searchBar" placeholder="Search for a school...">
        <button id="clearSearch">✖</button>
        <button id="nearMeButton">University Near Me</button>
        <div id="suggestions"></div>
    </div>


    <div class="container-map">
        <div id="map"></div>
    </div>
    <div id="nearbySchools"></div>



    <div class="line"></div>

    <div class="container_div">
        <div class="box">
            <div class="box">
                <div class="icon">
                    <img src="{{ asset('imgs/skill-icon.png') }}" alt="Location Icon">
                </div>
                <h3>Skill-Based Recommendations</h3>
                <p><a href="#">Get personalized course suggestions</a></p>


            </div>
        </div>
        <div class="box">
            <div class="box">
                <div class="icon">
                    <img src="{{ asset('imgs/assessment-icon.png') }}" alt="Location Icon">
                </div>
                <h3>Career-path Assessment</h3>
                <p><a href="#">Discover programs that match your strengths</a></p>


            </div>
        </div>
    </div>


    @include('layouts.footer')

</body>

</html>
