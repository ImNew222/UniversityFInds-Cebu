<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
    @vite(['resources/js/cecmap.js', 'resources/js/ctsmap.js', 'resources/css/header.css', 'resources/css/map.css', 'resources/js/button.js', 'resources/css/info.css', 'resources/css/info-tabs.css', 'resources/css/buttonup.css', 'resources/css/mapsinfo.css', 'resources/js/infomaps.js'])
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <link href="https://fonts.googleapis.com/css?family=Merriweather:400,900,900i" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
    <link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet">
</head>

<body>

    <div class="upper-header">
        <div class="#">

        </div>
    </div>

    <div class="div1">
        @include('layouts.sidebar')
    </div>

    <a id="button"></a>
    <div class="container">
        <!-- Main School Image -->
        <div class="image-container">
            <img src="{{ asset('imgs/cec-page.jpg') }}" alt="Cebu Eastern College 1915 " class="main-image">
            <img src="{{ asset('imgs/cec-logo.jpg') }}" alt="Cebu Eastern College logo" class="logo">
        </div>

        <!-- School Name and Location -->
        <div class="content">

            <h1>CEBU EASTERN COLLEGE</h1>
            <p class="location"><i class="fa-solid fa-location-dot"></i> Leon Kilat St, Cebu City, 6000 Cebu</p>
        </div>
    </div>

    <div class="tabs">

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
            <section>
                <h2>About</h2>
                <p class="responsive-p">
                    Cebu Eastern College (CEC) is a private, co-educational Chinese-Filipino school in Cebu City. Its
                    roots can be traced to the Cebu Chinese School, founded in 1915, and the Cebu Sun Yat Sen High
                    School, founded in 1925. The school was born as the Cebu Chinese High School out of the merging of
                    the two said schools in 1938. In 1950, the high school earned government recognition as a
                    non-sectarian school, opening its doors to students of all nationalities. Twelve years later, the
                    Chinese High School was renamed to the Cebu Eastern College, at the same time it began developing
                    its college department.<br><br>
                    Currently, CEC provides basic and higher education programs. It is a K-12 recognized institution,
                    offering the ABM, HUMSS, and STEM strands for interested Senior High School (SHS) students. For
                    college students, the school provides degree courses in Teacher Education, Hotel and Tourism
                    Management, Development Communication, and Information Technology.
                    Cebu Eastern College is one of the oldest Chinese schools in the Philippines and continues to have
                    Chinese classes in its program curricula. Since its establishment, CEC has also been committed to
                    providing the right environment to develop its students holistically in terms of their skills and
                    values. Graduates of Cebu Eastern College become professionals who reflect competence and concern
                    for the community.
                </p>
            </section>
            <section>
                <h2>Programs</h2>
                <div class="programs">
                    <div class="program">
                        <i class="fa-solid fa-laptop-code"></i> BS – Information Technology
                    </div>
                    <div class="program">
                        <i class="fa-solid fa-kitchen-set"></i> BS – Hospitality Management
                    </div>
                    <div class="program">
                        <i class="fa-solid fa-plane-up"></i> BS – Tourism Management
                    </div>
                    <div class="program">
                        <i class="fa-solid fa-building-shield"></i> BE – Criminology
                    </div>
                    <div class="program">
                        <i class="fa-solid fa-school"></i> BS – Education
                        <p>Major in: </p>
                        <li>Major in Mathematics</li>
                        <li>Major in English</li>
                    </div>

                </div>
            </section>
            <section>
                <h2>Requirements</h2>
                <div class="requirements">
                    <div class="requirement">
                        <i class="fa-solid fa-thumbtack"></i> Form 138(Report Card)
                    </div>
                    <div class="requirement">
                        <i class="fa-solid fa-thumbtack"></i> Good Moral Certificate
                    </div>
                    <div class="requirement">
                        <i class="fa-solid fa-thumbtack"></i> NSO/PSA (Original Copy)
                    </div>
                    <div class="requirement">
                        <i class="fa-solid fa-thumbtack"></i> 12x2 ID Picture with white Background(4PCS)
                    </div>
                    <div class="requirement">
                        <i class="fa-solid fa-thumbtack"></i> Birth Certificate(PSA Copy)
                    </div>
                    <div class="requirement">
                        <i class="fa-solid fa-thumbtack"></i> Enrollment Fee(500.00)-For non-Cebu city scholar
                    </div>
                </div>
            </section>

        </div>
    </div>



    <div id="map-containerer">
        <div class="location-containerer">
            <i class="fa-solid fa-map"></i>
            <span class ="loca-text">Location</span>
        </div>
        <div id="map-cec"
            style="
        width: 90vw;
    /* Responsive width */
    max-width: 800px;
    /* Limit max width */
    height: 50vh;
    /* Responsive height */
    max-height: 500px;
    border: 4px solid #333;
    border-radius: 10px;
    box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.2);

        ">
        </div>
    </div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var button = document.getElementById("button");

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
        });
    </script>
    @include('layouts.footer')

</body>

</html>
