{{-- resources/views/layouts/app.blade.php --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}"> {{-- Important for forms/AJAX --}}

    <title>{{ config('app.name', 'Laravel') }} - @yield('title', 'Page')</title> {{-- Example Title --}}

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    {{-- Add other necessary CSS links like Font Awesome if not handled by Vite --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">


    {{-- Make sure app.css (or wherever your preloader CSS lives) is included --}}
    {{-- Also include app.js if your preloader JS is imported there --}}
    @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/css/preloader.css'])

    {{-- Include page-specific styles if needed --}}
    @stack('styles')

</head>

<body>

    {{-- PRELOADER HTML - Updated Content --}}
    <div id="preloader">
        {{-- Start: Percentage/Progress Bar HTML --}}
        <div class="txt">
            <p class="txt-perc">0%</p> [cite: 1]
            <div class="progress"><span></span></div> [cite: 1]
        </div>
        {{-- End: Percentage/Progress Bar HTML --}}
    </div>
    {{-- END PRELOADER HTML --}}

    {{-- Your Main Site Structure --}}
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        @include('layouts.navigation') {{-- Or your header --}}

        <main id="main-content"> {{-- Ensure this ID is present --}}
            @yield('content')
            {{-- Or {{ $slot }} --}}
        </main>
        {{-- End Wrapper --}}

        @include('layouts.footer') {{-- Or your footer --}}
    </div>

    {{-- Dependency Scripts (jQuery, GSAP, imagesLoaded) - Add BEFORE Preloader JS --}}
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script> [cite: 31]
    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.11.5/gsap.min.js"></script>
    <script src="https://unpkg.com/imagesloaded@5/imagesloaded.pkgd.min.js"></script>
    {{-- End Dependency Scripts --}}


    {{-- NEW Preloader JavaScript (Replace old preloader JS with this) --}}
    // Simplified Preloader Script for layout file (e.g., layouts/preloader_fancy.blade.php)
    <script>
        $(document).ready(function($) { // Use jQuery DOM ready for setup

            var mainContent = $('#main-content');
            var preloader = $('#preloader');
            var progressSpan = $('.progress span'); // Still select elements if needed for CSS
            var percText = $(".txt-perc"); // Still select elements if needed for CSS

            $('body').addClass('is-loading');

            // NO complex progress calculation here anymore

            // Function to hide the preloader (uses GSAP for animation)
            function hidePreloader() {
                // console.log("Hiding preloader"); // Debugging
                var preloaderOutTl = gsap.timeline(); // No delay needed now

                preloaderOutTl
                    // Instantly set progress to 100% visually just before hiding
                    .set(progressSpan, {
                        width: '100%'
                    })
                    .set(percText, {
                        text: '100%'
                    })
                    // Animate out the elements
                    .to($('.progress, .txt-perc'), 0.3, {
                        y: 50,
                        autoAlpha: 0,
                        ease: 'power1.in'
                    })
                    .to(preloader, 0.7, {
                        autoAlpha: 0,
                        ease: 'power1.inOut'
                    }, "-=0.2") // Overlap fade slightly
                    .set(preloader, {
                        className: '+=is-hidden'
                    }) // Set final hidden state
                    .call(function() {
                        $('body').removeClass('is-loading');
                        if (mainContent.length) {
                            mainContent.addClass('visible'); // Make content visible
                        }
                    });
                return preloaderOutTl;
            }

            // --- Trigger Hiding on Window Load ---
            // Use the reliable window load event to hide the preloader
            $(window).on('load', function() {
                // console.log("Window load event fired - hiding preloader"); // Debugging
                hidePreloader();
            });

            // Safety Fallback (Optional): Hide after a max timeout if 'load' fails
            setTimeout(function() {
                if (!preloader.hasClass('is-hidden')) {
                    console.log("Forcing hide due to timeout");
                    hidePreloader();
                }
            }, 1000); // Hide after 8 seconds max, adjust time as needed

        }); // End document ready
    </script>

    @stack('scripts')
</body>

</html>
