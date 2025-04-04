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
        /* 'resources/js/ctsmap.js', <- We'll integrate Mapbox JS below */
        'resources/css/header.css',
        'resources/css/map.css',
        'resources/js/button.js' /* Keep if needed */,
        'resources/css/info.css',
        'resources/css/info-tabs.css',
        'resources/css/buttonup.css',
        'resources/css/mapsinfo.css',
        /* 'resources/js/infomaps.js' <- Keep if needed */
    ])
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    {{-- Mapbox GL JS and CSS --}}
    <script src='https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js'></script>
    <link href='https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css' rel='stylesheet' />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> {{-- Keep if your other JS depends on it --}}

    {{-- Add specific styles if needed --}}
    <style>
        /* Ensure map container has a defined height */
        #map {
            height: 500px;
            width: 100%;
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
    {{-- <div class="upper-header"> ... </div> --}}
    {{-- <div class="div1"> @include('layouts.sidebar') </div> --}}
    @include('layouts.header') {{-- Example --}}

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
            <li title="Details"><label for="tab1" role="button">...</label></li>
            <li title="Programs"><label for="tab2" role="button">...</label></li>
            <li title="Requirements"><label for="tab3" role="button">...</label></li>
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
        <div id="map-containerer"> {{-- Keep your container ID --}}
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

            const map = new mapboxgl.Map({
                container: 'map', // container ID (the div)
                style: 'mapbox://styles/mapbox/streets-v12', // standard street map style
                center: [{{ $school->longitude }}, {{ $school->latitude }}], // School's coordinates [lng, lat]
                zoom: 15 // Initial zoom level
            });

            // Add zoom and rotation controls to the map.
            map.addControl(new mapboxgl.NavigationControl());

            // Add a marker at the school's location
            new mapboxgl.Marker()
                .setLngLat([{{ $school->longitude }}, {{ $school->latitude }}])
                .setPopup(new mapboxgl.Popup({
                        offset: 25
                    }) // Add a popup on click
                    .setHTML(`<h3>{{ e($school->name) }}</h3><p>{{ e($school->address) }}</p>`))
                .addTo(map);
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
