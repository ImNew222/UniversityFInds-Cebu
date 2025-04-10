<!DOCTYPE html>
<html lang="en">

<head>
    <script src="https://unpkg.com/lenis@1.2.3/dist/lenis.min.js"></script> 
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Main Pages</title>
    @vite(['resources/js/scrollmagin.js','resources/css/main.css', 'resources/css/box.css', 'resources/css/buttonup.css', 'resources/css/preloader.css'])
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/gsap.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.8/ScrollMagic.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.8/plugins/animation.gsap.min.js"></script>

{{-- Optional: For debugging ScrollMagic scenes visually --}}
{{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/ScrollMagic/2.0.8/plugins/debug.addIndicators.min.js"></script> --}}

    <style>
        .background {
            background: url('{{ asset('imgs/background-univ.png') }}') no-repeat center center;
            background-size: cover;
        }
    </style>
</head>

<body>



    <a id="button"></a>
    <div class="parent">
        <div class="div1">
            <nav class="navbar">
                <div class="container">

                    <div class="navbar-header">
                        <button class="navbar-toggler" data-toggle="open-navbar1">
                            <span></span>
                            <span></span>
                            <span></span>
                        </button>
                        <a href="{{ route('main') }}"
                            style="display: flex; align-items: center; text-decoration: none;">
                            <img class="main-logo" src="{{ asset('imgs/logo-main.png') }}" alt="University Background"
                                style="width: 65px; height: auto; margin-right: 10px;">
                            <h4>University<span style="color: #007BFF;">Finds</span>
                            </h4>
                        </a>
                    </div>

                    <div class="navbar-menu" id="open-navbar1">
                        <ul class="navbar-nav">
                            <li class="active"><a href="#">Home</a></li>
                            <li class="navbar-dropdown">
                                <a href="#" class="dropdown-toggler" data-dropdown="my-dropdown-id">
                                    Find a Course <i class="fa fa-angle-down"></i>
                                </a>
                                <ul class="dropdown" id="my-dropdown-id">
                                    <li><a href="#">Actions</a></li>
                                    <li><a href="#">Something else here</a></li>
                                    <li class="separator"></li>
                                    <li><a href="#">Seprated link</a></li>
                                    <li class="separator"></li>
                                    <li><a href="#">One more seprated link.</a></li>
                                </ul>
                            </li>
                            <li class="navbar-dropdown">
                                <a href="{{ route('school') }}" class="dropdown-toggler" data-dropdown="blog">
                                    Find a university <i class="fa fa-angle-down"></i>
                                </a>

                                <!--
                                <ul class="dropdown" id="blog">
                                    <li><a href="#">Some category</a></li>
                                    <li><a href="#">Some another category</a></li>
                                    <li class="separator"></li>
                                    <li><a href="#">Seprated link</a></li>
                                    <li class="separator"></li>
                                    <li><a href="#">One more seprated link.</a></li>
                                </ul>
                            -->
                            </li>
                            <li><a href="{{ url('about') }}">About</a></li>

                        </ul>
                    </div>
                </div>
            </nav>

            <script>
                // Other important pens.
                // Map: https://codepen.io/themustafaomar/pen/ZEGJeZq
                // Dashboard: https://codepen.io/themustafaomar/pen/jLMPKm

                let dropdowns = document.querySelectorAll('.navbar .dropdown-toggler')
                let dropdownIsOpen = false

                // Handle dropdown menues
                if (dropdowns.length) {
                    // Usually I don't recommend doing this (adding many event listeners to elements have the same handler)
                    // Instead use event delegation: https://javascript.info/event-delegation
                    // Why: https://gomakethings.com/why-event-delegation-is-a-better-way-to-listen-for-events-in-vanilla-js
                    // But since we only have two dropdowns, no problem with that. 
                    dropdowns.forEach((dropdown) => {
                        dropdown.addEventListener('click', (event) => {
                            let target = document.querySelector(`#${event.target.dataset.dropdown}`)

                            if (target) {
                                if (target.classList.contains('show')) {
                                    target.classList.remove('show')
                                    dropdownIsOpen = false
                                } else {
                                    target.classList.add('show')
                                    dropdownIsOpen = true
                                }
                            }
                        })
                    })
                }

                // Handle closing dropdowns if a user clicked the body
                window.addEventListener('mouseup', (event) => {
                    if (dropdownIsOpen) {
                        dropdowns.forEach((dropdownButton) => {
                            let dropdown = document.querySelector(`#${dropdownButton.dataset.dropdown}`)
                            let targetIsDropdown = dropdown == event.target

                            if (dropdownButton == event.target) {
                                return
                            }

                            if ((!targetIsDropdown) && (!dropdown.contains(event.target))) {
                                dropdown.classList.remove('show')
                            }
                        })
                    }
                })

                // Open links in mobiles
                function handleSmallScreens() {
                    document.querySelector('.navbar-toggler')
                        .addEventListener('click', () => {
                            let navbarMenu = document.querySelector('.navbar-menu')

                            if (!navbarMenu.classList.contains('active')) {
                                navbarMenu.classList.add('active')
                            } else {
                                navbarMenu.classList.remove('active')
                            }
                        })
                }

                handleSmallScreens()
            </script>

        </div>
        <div class="div2" id="feature-boxes">
            <div class="background">
                <div class="overlay"></div>
                <div class="content">
                    <h1>CEBU CITY UNIVERSITY FINDER AND PROGRAM RECOMMENDATIONS</h1>
                    <div class="buttons">
                        <a href="{{ route('school') }}">
                            <button>Explore Universities</button>
                        </a>
                        <a href="#">
                            <button>Find Your Ideal Program</button>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container_div" id="feature-boxes">
        <a href="{{ route('univ') }}">
            <div class="box">
                <div class="icon">
                    <img src="{{ asset('imgs/icon-glass.png') }}" alt="Location Icon">
                </div>
                <h3>LOCATION PROXIMITY MAP</h3>
                <p><a href="#">Find universities near you</a></p>
            </div>
        </a>


        <a href="{{ route('recommendations.show') }}">
            <div class="box">
                <div class="icon">
                    <img src="{{ asset('imgs/skill-icon.png') }}" alt="Location Icon">
                </div>
                <h3>Skill-Based Recommendations</h3>
                <p><a href="{{ route('recommendations.show') }}">
                    Get personalized course suggestions</a></p>
            </div>
        </a>

        <div class="box" >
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
    @include('layouts.button')

</body>

</html>
