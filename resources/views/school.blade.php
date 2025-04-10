<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/CustomEase.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <title>Document</title>
    <!-- Css -->
    @vite(['resources/css/nav.css', 'resources/js/works.js'])

    @vite('resources/css/school.css')
    @vite('resources/css/button.css')
    @vite('resources/css/filter.css')
    <!-- Js -->
    @vite('resources/js/filter.js')
    @vite('resources/css/header.css')





</head>

<body>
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


    <div class="parent">

        <div class="div1">
        </div>
        <div class="div2">
        </div>


        <div class="top-container">
            <div class="search-container">
                <i class="fa fa-search search-icon "></i>
                <input type="text" class="search-bar" placeholder="Search">
            </div>

            <div class="div3">
                <!-- Filter Button -->

                <button id="filter-toggle" class="filter-button">
                    <i class="fa-solid fa-filter fa-2x"></i> Filter
                </button>

                <!-- Filter Dropdown -->

                <div id="filter-panel" class="filter-panel">
                    <div class="filter-bg">Filter</div>
                    <label>
                        <input type="checkbox" id="filter-public" checked> Public
                    </label>
                    <label>
                        <input type="checkbox" id="filter-private" checked> Private
                    </label>
                    <select id="sort">
                        <option value="a-z">Sort A-Z</option>
                        <option value="z-a">Sort Z-A</option>
                    </select>
                    <button>OK</button>
                </div>


            </div>
        </div>



        <script>
            document.getElementById("filter-toggle").addEventListener("click", function(event) {
                event.stopPropagation(); // Prevents closing when clicking inside the button
                document.getElementById("filter-panel").classList.toggle("active");
            });

            // Close dropdown when clicking outside
            document.addEventListener("click", function(event) {
                const filterPanel = document.getElementById("filter-panel");
                const filterButton = document.getElementById("filter-toggle");

                if (!filterPanel.contains(event.target) && !filterButton.contains(event.target)) {
                    filterPanel.classList.remove("active");
                }
            });
        </script>


        <div class="div4" data-type="private">
            <div class="containerdan">
                <div class="left-box">
                    <img class="logo-img" src="{{ asset('imgs/rizwood-logo.jpg') }}" alt="">

                </div>
                <div class="right-content">
                    <div class="bar">
                        <p class="name-school-p ">Rizwoods Colleges Inc.</p>


                    </div>
                    <div class="bar">
                        <p><i class="fa-solid fa-location-dot location-icon"></i> Cebu City, N. Bacalso</p>

                    </div>
                    <div class="small-boxes">
                        <div class="small-box">
                            <button class="learn-more">
                                <span class="circle" aria-hidden="true">
                                    <span class="icon arrow"></span>
                                </span>
                                <span class="button-text">Location</span>
                            </button>

                        </div>
                        <a href="{{ route('schooList.rizwoods') }}">
                            <button class="learn-more">
                                <span class="circle" aria-hidden="true">
                                    <span class="icon arrow"></span>
                                </span>
                                <span class="button-text">Learn More</span>
                            </button>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="div5" data-type="private">
            <div class="containerdan">
                <div class="left-box">
                    <img class="logo-img" src="{{ asset('imgs/cec-logo.jpg') }}" alt="">

                </div>
                <div class="right-content">
                    <div class="bar">
                        <p class="name-school-p ">Cebu Eastern College</p>


                    </div>
                    <div class="bar">
                        <p><i class="fa-solid fa-location-dot location-icon"></i> Leon Kilat St, Cebu City, 6000 Cebu
                        </p>

                    </div>
                    <div class="small-boxes">
                        <div class="small-box">
                            <button class="learn-more">
                                <span class="circle" aria-hidden="true">
                                    <span class="icon arrow"></span>
                                </span>
                                <span class="button-text">Location</span>
                            </button>

                        </div>
                        <a href="{{ route('schooList.cec') }}">
                            <button class="learn-more">
                                <span class="circle" aria-hidden="true">
                                    <span class="icon arrow"></span>
                                </span>
                                <span class="button-text">Learn More</span>
                            </button>
                        </a>
                    </div>
                </div>
            </div>

        </div>
        <div class="div6" data-type="public">
            <div class="containerdan">
                <div class="left-box">
                    <img class="logo-img" src="{{ asset('imgs/ctu-logo.jpg') }}" alt="">

                </div>
                <div class="right-content">
                    <div class="bar">
                        <p class="name-school-p ">Cebu Technological University</p>


                    </div>
                    <div class="bar">
                        <p><i class="fa-solid fa-location-dot location-icon"></i>Natalio B. Bacalso Ave, Cebu City,
                            6000
                            Cebu</p>

                    </div>
                    <div class="small-boxes">
                        <div class="small-box">
                            <button class="learn-more">
                                <span class="circle" aria-hidden="true">
                                    <span class="icon arrow"></span>
                                </span>
                                <span class="button-text">Location</span>
                            </button>

                        </div>
                        <button class="learn-more">
                            <span class="circle" aria-hidden="true">
                                <span class="icon arrow"></span>
                            </span>
                            <span class="button-text">Learn More</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="div7" data-type="private">
            <div class="containerdan">
                <div class="left-box">
                    <img class="logo-img" src="{{ asset('imgs/cts-logo.png') }}" alt="">
                </div>
                <div class="right-content">
                    <div class="bar">
                        <p class="name-school-p ">College Technological Sciences</p>
                    </div>
                    <div class="bar">
                        <p><i class="fa-solid fa-location-dot location-icon"></i> Cebu City, N.Bacalso</p>

                    </div>
                    <div class="small-boxes">
                        <div class="small-box">
                            <button class="learn-more">
                                <span class="circle" aria-hidden="true">
                                    <span class="icon arrow"></span>
                                </span>
                                <span class="button-text">Location</span>
                            </button>

                        </div>
                        <a href="{{ route('schooList.cts') }}">
                            <button class="learn-more">
                                <span class="circle" aria-hidden="true">
                                    <span class="icon arrow"></span>
                                </span>
                                <span class="button-text">Learn More</span>
                            </button>
                        </a>
                    </div>
                </div>
            </div>

        </div>
        <div class="div8"> 8</div>



        <div class="div9">
            @include('layouts.sidebar')


        </div>

    </div>
    @include('layouts.button')
    @include('layouts.footer')
</body>

</html>
