{{-- resources/views/schools/show.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    {{-- Use the school's name in the title --}}
    <title>{{ $school->name }} - Details</title>

    {{-- Include your Vite CSS/JS assets --}}
    @vite([
        'resources/js/ctsmap.js' /* <- We'll integrate Mapbox JS below */,
        'resources/css/header.css',
        'resources/css/map.css',
        'resources/js/button.js' /* Keep if needed */,
        'resources/css/info.css',
        'resources/css/info-tabs.css',
        'resources/css/buttonup.css',
        'resources/css/mapsinfo.css',
        /* 'resources/js/infomaps.js' /*  <- Keep if needed */
    ])
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    {{-- Mapbox GL JS and CSS --}}
    <script src='https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.3.1/mapbox-gl-directions.js'></script>
    <link rel='stylesheet'
        href='https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.3.1/mapbox-gl-directions.css'
        type='text/css' />
    <script src='https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js'></script>
    <link href='https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css' rel='stylesheet' />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> {{-- Keep if your other JS depends on it --}}

    {{-- Add specific styles if needed --}}
    <style>
        /* Ensure map container has a defined height */
        #map {
            height: 500px;
            width: 65%;
            border: 1px solid rgb(211, 211, 211);
            background-color: rgba(189, 189, 189, 0.082);
            margin-left: 250px;
            margin: auto;
            /* Centers horizontally */
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.3);
        }

        .container-map {
            width: 65%;
            border: 1px solid rgb(211, 211, 211);
            background-color: rgba(189, 189, 189, 0.082);
            margin-left: 250px;
            margin: auto;
            /* Centers horizontally */
            box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.3);

        }

        .location-containerer {
            margin-top: 10vh;
            margin-left: 250px;

        }

        /* Style for program/requirement lists */
        .programs,
        .requirements {
            padding-left: 20px;
        }

        .program,
        .requirement {
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
            /* Space between icon and text */
        }

        .program i,
        .requirement i {
            color: #007BFF;
            /* Or your theme color */
            width: 20px;
            /* Ensure icons align nicely */
            text-align: center;
        }

        .program p {
            /* Style for major details */
            margin: 5px 0 5px 30px;
            /* Indent under program */
            font-style: italic;
            color: #555;
        }

        .program li {
            /* Style for major list items */
            margin: 2px 0 2px 45px;
            list-style: disc;
            color: #555;
        }
    </style>
</head>

<body>
    {{-- Include Header/Sidebar as needed --}}

    @include('layouts.sidebar')
    <div class="header">
        <div class="header-container">
            <a href="{{ route('main') }}" style="display: flex; align-items: center; text-decoration: none;">
                <img class="main-logo" src="{{ asset('imgs/logo-main.png') }}" alt="University Background"
                    style="width: 65px; height: auto; margin-right: 10px;">
                <h4 style="color:white;">University<span style="color: #007BFF;">Finds</span>
                </h4>
            </a>
        </div>
    </div>



    <a id="button"></a> {{-- Scroll-to-top button --}}

    <div class="container">
        <div class="image-container">
            @if ($school->main_image_path)
                <img src="{{ asset('storage/' . $school->main_image_path) }}" alt="{{ $school->name }}"
                    class="main-image">
            @else
                <img src="{{ asset('imgs/placeholder-school-banner.png') }}" alt="Placeholder Image" class="main-image">
                {{-- Fallback Banner --}}
            @endif
            @if ($school->logo_path)
                <img src="{{ asset('storage/' . $school->logo_path) }}" alt="{{ $school->name }} logo" class="logo">
            @else
                <img src="{{ asset('imgs/placeholder-logo.png') }}" alt="Placeholder Logo" class="logo">
                {{-- Fallback Logo --}}
            @endif
        </div>

        <div class="content">
            <h1>{{ $school->name }}</h1>
            <p class="location"><i class="fa-solid fa-location-dot"></i> {{ $school->address }}</p>
        </div>
    </div>

    {{-- Tabs Section --}}
    <div class="tabs">
        {{-- Radio inputs for tab control (keep as is) --}}
        <input type="radio" id="tab1" name="tab-control" checked>
        <input type="radio" id="tab2" name="tab-control">
        <input type="radio" id="tab3" name="tab-control">

        <ul>
            <li title="Features"><label for="tab1" role="button"><br>
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path
                            d="M256 512A256 256 0 1 0 256 0a256 256 0 1 0 0 512zM216 336l24 0 0-64-24 0c-13.3 0-24-10.7-24-24s10.7-24 24-24l48 0c13.3 0 24 10.7 24 24l0 88 8 0c13.3 0 24 10.7 24 24s-10.7 24-24 24l-80 0c-13.3 0-24-10.7-24-24s10.7-24 24-24zm40-208a32 32 0 1 1 0 64 32 32 0 1 1 0-64z" />
                    </svg><span> DETAILS</span></label></li>
            <li title="Delivery Contents"><label for="tab2" role="button"><br>
                    <svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 640 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path
                            d="M320 32c-8.1 0-16.1 1.4-23.7 4.1L15.8 137.4C6.3 140.9 0 149.9 0 160s6.3 19.1 15.8 22.6l57.9 20.9C57.3 229.3 48 259.8 48 291.9l0 28.1c0 28.4-10.8 57.7-22.3 80.8c-6.5 13-13.9 25.8-22.5 37.6C0 442.7-.9 448.3 .9 453.4s6 8.9 11.2 10.2l64 16c4.2 1.1 8.7 .3 12.4-2s6.3-6.1 7.1-10.4c8.6-42.8 4.3-81.2-2.1-108.7C90.3 344.3 86 329.8 80 316.5l0-24.6c0-30.2 10.2-58.7 27.9-81.5c12.9-15.5 29.6-28 49.2-35.7l157-61.7c8.2-3.2 17.5 .8 20.7 9s-.8 17.5-9 20.7l-157 61.7c-12.4 4.9-23.3 12.4-32.2 21.6l159.6 57.6c7.6 2.7 15.6 4.1 23.7 4.1s16.1-1.4 23.7-4.1L624.2 182.6c9.5-3.4 15.8-12.5 15.8-22.6s-6.3-19.1-15.8-22.6L343.7 36.1C336.1 33.4 328.1 32 320 32zM128 408c0 35.3 86 72 192 72s192-36.7 192-72L496.7 262.6 354.5 314c-11.1 4-22.8 6-34.5 6s-23.5-2-34.5-6L143.3 262.6 128 408z" />
                    </svg>
                    <span>PROGRAM</span></label></li>
            <li title="Shipping"><label for="tab3" role="button"><br><svg xmlns="http://www.w3.org/2000/svg"
                        viewBox="0 0 512 512"><!--!Font Awesome Free 6.7.2 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2025 Fonticons, Inc.-->
                        <path
                            d="M152.1 38.2c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L7 113C-2.3 103.6-2.3 88.4 7 79s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zm0 160c9.9 8.9 10.7 24 1.8 33.9l-72 80c-4.4 4.9-10.6 7.8-17.2 7.9s-12.9-2.4-17.6-7L7 273c-9.4-9.4-9.4-24.6 0-33.9s24.6-9.4 33.9 0l22.1 22.1 55.1-61.2c8.9-9.9 24-10.7 33.9-1.8zM224 96c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zm0 160c0-17.7 14.3-32 32-32l224 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-224 0c-17.7 0-32-14.3-32-32zM160 416c0-17.7 14.3-32 32-32l288 0c17.7 0 32 14.3 32 32s-14.3 32-32 32l-288 0c-17.7 0-32-14.3-32-32zM48 368a48 48 0 1 1 0 96 48 48 0 1 1 0-96z" />
                    </svg><span> REQUIREMENTS</span></label></li>

        </ul>

        <div class="slider">
            <div class="indicator"></div>
        </div>

        <div class="content">
            {{-- Tab 1: Details/About --}}
            <section>
                <h2>About {{ $school->name }}</h2>
                {{-- Use nl2br to convert newlines in the database text to <br> tags --}}
                <p class="responsive-p">{!! nl2br(e($school->about)) !!}</p> {{-- e() prevents XSS, nl2br handles line breaks --}}
            </section>

            {{-- Tab 2: Programs --}}
            <section>
                <h2>Programs Offered</h2>
                <div class="programs">
                    @forelse ($school->programs as $program)
                        <div class="program">
                            {{-- Display icon if available --}}
                            @if ($program->icon_class)
                            <i class="{{ $program->icon_class }}"></i>@else<i class="fa-solid fa-circle-dot"></i>
                            @endif {{-- Fallback icon --}}
                            {{-- Display program name --}}
                            <span>{{ $program->name }}</span>
                        </div>
                        {{-- Display description/majors if available --}}
                        @if ($program->description)
                            {{-- Basic parsing for "Major in:" list --}}
                            @php
                                $descriptionLines = explode("\n", trim($program->description));
                                $isMajorList = str_starts_with(strtolower($descriptionLines[0]), 'major in:');
                            @endphp
                            @if ($isMajorList)
                                <p>{{ array_shift($descriptionLines) }}</p> {{-- Show "Major in:" line --}}
                                <ul>
                                    @foreach ($descriptionLines as $major)
                                        @if (trim($major))
                                            <li>{{ trim($major) }}</li>
                                        @endif
                                    @endforeach
                                </ul>
                            @else
                                {{-- Otherwise, display description as paragraph(s) --}}
                                <p style="margin-left: 30px;">{!! nl2br(e($program->description)) !!}</p>
                            @endif
                        @endif

                    @empty
                        <p>No specific programs listed for this school.</p>
                    @endforelse
                </div>
            </section>

            {{-- Tab 3: Requirements --}}
            <section>
                <h2>Admission Requirements</h2>
                <div class="requirements">
                    @forelse ($school->requirements as $requirement)
                        <div class="requirement">
                            @if ($requirement->icon_class)
                            <i class="{{ $requirement->icon_class }}"></i>@else<i
                                    class="fa-solid fa-thumbtack"></i>
                            @endif {{-- Fallback icon --}}
                            <span>{{ $requirement->name }}</span>
                        </div>
                    @empty
                        <p>Please contact the school directly for admission requirements.</p>
                    @endforelse
                </div>
            </section>
        </div>
    </div>


    {{-- Map Section --}}
    @if ($school->latitude && $school->longitude)
        <div id="container-map"> {{-- Keep your container ID --}}
            <div class="location-containerer">
                <i class="fa-solid fa-map"></i>
                <span class="loca-text">Location Map</span>
            </div>
            {{-- Use a simpler ID like "map" for the Mapbox div --}}
            <div id="map"></div>

        </div>



        <script>
            mapboxgl.accessToken =
                'pk.eyJ1IjoibGFuZ25vdDEyMyIsImEiOiJjbTh1NWt1d2kwaWluMnJwa2doOGI2bmplIn0.J4eyM481cjNdMp_UuiI4ng'; // IMPORTANT: Replace with your actual Mapbox token

            // PHP coordinates (ensure these are valid numbers)
            const schoolLng = {{ $school->longitude }};
            const schoolLat = {{ $school->latitude }};
            const schoolCoords = [schoolLng, schoolLat];

            const map = new mapboxgl.Map({
                container: 'map', // container ID (the div)
                style: 'mapbox://styles/mapbox/streets-v12', // standard street map style
                center: schoolCoords, // School's coordinates [lng, lat]
                zoom: 12 // Initial zoom level
            });

            // Add zoom and rotation controls to the map.
            map.addControl(new mapboxgl.NavigationControl());

            // Add a marker at the school's location
            new mapboxgl.Marker()
                .setLngLat(schoolCoords)
                .setPopup(new mapboxgl.Popup({
                        offset: 25
                    }) // Add a popup on click
                    .setHTML(`<h3>{{ e($school->name) }}</h3><p>{{ e($school->address) }}</p>`)
                )
                .addTo(map);

            // --- NEW DIRECTIONS CODE ---

            // Initialize the Directions plugin
            const directions = new MapboxDirections({
                accessToken: mapboxgl.accessToken,
                unit: 'metric', // Use 'metric' or 'imperial'
                profile: 'mapbox/driving-traffic', // Or 'mapbox/walking', 'mapbox/cycling'
                controls: {
                    instructions: true, // Show text instructions
                    profileSwitcher: true // Allow changing travel mode
                },
                // We will set origin and destination after the map loads
            });

            // Add the directions control to the map inside the placeholder div
            // document.getElementById('directions-control').appendChild(directions.onAdd(map)); // Alternative if using the placeholder div
            map.addControl(directions, 'top-left'); // Easier placement

            // Wait for the map to fully load before setting points
            map.on('load', () => {
                // Set the DESTINATION to the school's location
                directions.setDestination(schoolCoords); // [lng, lat]

                // Try to set the ORIGIN to the user's current location
                if (navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(
                        (position) => {
                            const userLng = position.coords.longitude;
                            const userLat = position.coords.latitude;
                            directions.setOrigin([userLng, userLat]);

                            // Optional: Add a marker for the user's location
                            new mapboxgl.Marker({
                                    color: '#00FF00'
                                }) // Green marker
                                .setLngLat([userLng, userLat])
                                .setPopup(new mapboxgl.Popup({
                                    offset: 25
                                }).setHTML('<h3>Your Location</h3>'))
                                .addTo(map);

                        },
                        (error) => {
                            console.error("Geolocation error: ", error);
                            // Optional: Show a message to the user if location access is denied or fails
                            // If geolocation fails, the user can still manually enter their start location
                            // in the directions control box.
                        }, {
                            enableHighAccuracy: true,
                            timeout: 5000,
                            maximumAge: 0
                        }
                    );
                } else {
                    console.log("Geolocation is not supported by this browser.");
                    // Geolocation not supported, user must manually enter start location.
                }
            });
        </script>
    @else
        <div id="map-containerer" style="text-align: center; padding: 30px; color: #888;">
            <p>Map location not available for this school.</p>
        </div>
    @endif


    {{-- Scroll-to-top script (keep as is if working) --}}
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var button = document.getElementById("button");
            if (button) { // Check if button exists
                window.addEventListener("scroll", function() {
                    if (window.scrollY > 300) {
                        button.classList.add("show");
                    } else {
                        button.classList.remove("show");
                    }
                });
                button.addEventListener("click", function(e) {
                    e.preventDefault();
                    window.scrollTo({
                        top: 0,
                        behavior: "smooth"
                    });
                });
            }
        });
    </script>

    @include('layouts.footer') {{-- Assuming layouts/footer.blade.php --}}

</body>

</html>
