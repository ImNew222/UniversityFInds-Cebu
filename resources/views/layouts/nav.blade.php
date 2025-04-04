<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/CustomEase.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://unpkg.com/leaflet.gridlayer.googlemutant/Leaflet.GoogleMutant.js"></script>
    <script src="https://cdn.jsdelivr.net/gh/IvanSanchez/Leaflet.GridLayer.GoogleMutant/Leaflet.GoogleMutant.js"></script>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
   

    <title>Cebu City Schools Map</title>
    @vite('resources/css/school.css')
    @vite('resources/css/nav.css')
    @vite('resources/js/nav.js')
    @vite('resources/css/style.css')
    

</head>
<body>

    <div class="osmo-ui">
        @yield('osmo-nav')
        <header class="header">
            <div class="container is--full">
                <nav class="nav-row">
                    <a href="#" aria-label="home" target="_blank">

                        <h1>Logo is here</h1>
                    </a>
                    <div class="nav-row__right"><button role="button" data-menu-toggle="" class="menu-button">
                            <div class="menu-button-text">
                                <p class="p-large">Menu</p>
                                <p class="p-large">Close</p>
                            </div>
                            <div class="icon-wrap"><svg xmlns="http://www.w3.org/2000/svg" width="100%"
                                    viewbox="0 0 16 16" fill="none" class="menu-button-icon">
                                    <path
                                        d="M7.33333 16L7.33333 -3.2055e-07L8.66667 -3.78832e-07L8.66667 16L7.33333 16Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M16 8.66667L-2.62269e-07 8.66667L-3.78832e-07 7.33333L16 7.33333L16 8.66667Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M6 7.33333L7.33333 7.33333L7.33333 6C7.33333 6.73637 6.73638 7.33333 6 7.33333Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M10 7.33333L8.66667 7.33333L8.66667 6C8.66667 6.73638 9.26362 7.33333 10 7.33333Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M6 8.66667L7.33333 8.66667L7.33333 10C7.33333 9.26362 6.73638 8.66667 6 8.66667Z"
                                        fill="currentColor"></path>
                                    <path
                                        d="M10 8.66667L8.66667 8.66667L8.66667 10C8.66667 9.26362 9.26362 8.66667 10 8.66667Z"
                                        fill="currentColor"></path>
                                </svg></div>
                        </button></div>
                </nav>
            </div>
        </header>
    </div>

    <section class="cloneable">
        @yield('osmo-nav')
        <path
            d="M94.8284 53.8578C92.3086 56.3776 88 54.593 88 51.0294V0H72V59.9999C72 66.6273 66.6274 71.9999 60 71.9999H0V87.9999H51.0294C54.5931 87.9999 56.3777 92.3085 53.8579 94.8283L18.3431 130.343L29.6569 141.657L65.1717 106.142C67.684 103.63 71.9745 105.396 72 108.939V160L88.0001 160L88 99.9999C88 93.3725 93.3726 87.9999 100 87.9999H160V71.9999H108.939C105.407 71.9745 103.64 67.7091 106.12 65.1938L106.142 65.1716L141.657 29.6568L130.343 18.3432L94.8284 53.8578Z"
            fill="currentColor"></path>
        </svg>
        <div data-nav="closed" class="nav">
            <div data-menu-toggle="" class="overlay"></div>
            <nav class="menu">
                <div class="menu-bg">
                    <div class="bg-panel first"></div>
                    <div class="bg-panel second"></div>
                    <div class="bg-panel"></div>
                </div>
                <div class="menu-inner">
                    <ul class="menu-list">
                        <li class="menu-list-item">
                            <a href="#" class="menu-link w-inline-block">
                                <p class="menu-link-heading">Location's</p>
                                <p class="eyebrow">01</p>
                                <div class="menu-link-bg"></div>
                            </a>
                        </li>
                        <li class="menu-list-item">
                            <a href="#" class="menu-link w-inline-block">
                                <p class="menu-link-heading">Our work</p>
                                <p class="eyebrow">02</p>
                                <div class="menu-link-bg"></div>
                            </a>
                        </li>
                        <li class="menu-list-item">
                            <a href="#" class="menu-link w-inline-block">
                                <p class="menu-link-heading">Services</p>
                                <p class="eyebrow">03</p>
                                <div class="menu-link-bg"></div>
                            </a>
                        </li>
                        <li class="menu-list-item">
                            <a href="#" class="menu-link w-inline-block">
                                <p class="menu-link-heading">Blog</p>
                                <p class="eyebrow">04</p>
                                <div class="menu-link-bg"></div>
                            </a>
                        </li>
                        <li class="menu-list-item">
                            <a href="#" class="menu-link w-inline-block">
                                <p class="menu-link-heading">Contact us</p>
                                <p class="eyebrow">05</p>
                                <div class="menu-link-bg"></div>
                            </a>
                        </li>
                    </ul>
                    <div class="menu-details">
                        <p data-menu-fade="" class="p-small">Socials</p>
                        <div class="socials-row">
                            <a data-menu-fade="" href="#" class="p-large text-link">Instagram</a>
                            <a data-menu-fade="" href="#" class="p-large text-link">LinkedIn</a>
                            <a data-menu-fade="" href="#" class="p-large text-link">X/Twitter</a>
                            <a data-menu-fade="" href="#" class="p-large text-link">Awwwards</a>
                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </section>

</body>

</html>