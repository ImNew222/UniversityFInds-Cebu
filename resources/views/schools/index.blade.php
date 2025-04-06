{{-- resources/views/schools/index.blade.php --}}
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/gsap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/gsap@3.12.5/dist/CustomEase.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <title>University Finds - Schools</title>
    {{-- Include your Vite CSS/JS assets --}}
    @vite(['resources/css/filter2.css', 'resources/css/nav.css', /* 'resources/js/works.js', <- Keep if needed */ 'resources/css/school.css', 'resources/css/button.css', 'resources/css/filter.css', /* 'resources/js/filter.js' <- Keep if needed*/ 'resources/css/header.css'])

    {{-- resources/views/schools/index.blade.php --}}
    {{-- ... other head content ... --}}


<body>
    @include('layouts.header')

    <div class="parent">
        <div class="div1"></div>
        <div class="div2"></div>

        {{-- START: New Filter Container --}}
        <div class="filter-container">
            <button type="button" id="filter-toggle-btn" class="filter-toggle-button" aria-expanded="false"
                aria-controls="filter-content-area">
            </button>

            <div id="filter-content-area" class="filter-content">
                {{-- MOVE YOUR ORIGINAL FORM INSIDE THIS DIV --}}
                <form class="filter-form" action="{{ route('schools.index') }}" method="GET">
                    {{-- Search Bar --}}
                    <div class="search-container">
                        <span class="search-icon">
                            {{-- Using Font Awesome icon you included --}}
                            {{-- }} <i class="fa fa-search"></i>
                            {{-- Or keep the SVG if you prefer --}}
                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                width="18" height="18">
                                <path fill-rule="evenodd"
                                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                                    clip-rule="evenodd" />
                            </svg>
                        </span>
                        <input type="text" class="search-bar" name="search" placeholder="   Search Schools..."
                            value="{{ request('search') }}">
                    </div>

                    {{-- Filters --}}
                    <div class="filter-group">
                        <span>Filter by Type:</span>
                        <label>
                            <input type="checkbox" name="filter_public" id="filter-public"
                                {{ request('filter_public') ? 'checked' : '' }} onchange="this.form.submit()"> Public
                        </label>

                    </div>

                    {{-- Sorting --}}
                    <div class="filter-group">
                        <label for="sort">Sort by:</label>
                        <select name="sort" id="sort" class="filter-select" onchange="this.form.submit()">
                            <option value="name" {{ request('sort', 'name') == 'name' ? 'selected' : '' }}>Name
                            </option>
                            <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Date
                                Added</option>
                            {{-- Add other sort options if needed --}}
                        </select>
                        <select name="direction" id="direction" class="filter-select" onchange="this.form.submit()">
                            <option value="asc" {{ request('direction', 'asc') == 'asc' ? 'selected' : '' }}>
                                Ascending</option>
                            <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Descending
                            </option>
                        </select>
                    </div>

                    {{-- You might want an explicit apply button now since filters are hidden initially --}}
                    {{-- Remove onchange="this.form.submit()" from inputs/selects if you add this button --}}
                    {{-- <button type="submit" class="filter-submit-button">Apply Filters</button> --}}
                </form>
                {{-- END OF ORIGINAL FORM --}}
            </div>
        </div>
        {{-- END: New Filter Container --}}


        {{-- Dynamic School Listing --}}
        @forelse ($schools as $school)
            {{-- ... your existing school loop ... --}}
            <div class="div{{ $loop->iteration + 3 }}" data-type="{{ $school->type }}"> {{-- Adjust index dynamically --}}
                <div class="containerdan">
                    <div class="left-box">
                        {{-- Use asset() helper for images in public/storage --}}
                        @if ($school->logo_path)
                            <img class="logo-img" src="{{ asset('storage/' . $school->logo_path) }}"
                                alt="{{ $school->name }} Logo">
                        @else
                            <img class="logo-img" src="{{ asset('imgs/placeholder-logo.png') }}"
                                alt="Placeholder Logo"> {{-- Fallback --}}
                        @endif
                    </div>
                    <div class="right-content">
                        <div class="bar">
                            {{-- Display school name --}}
                            <p class="name-school-p ">{{ $school->name }}</p>
                        </div>
                        <div class="bar">
                            {{-- Display school address --}}
                            <p><i class="fa-solid fa-location-dot location-icon"></i>
                                {{ $school->address }}</p>
                        </div>
                        <div class="small-boxes">
                            <div class="small-box">
                                {{-- Link Location button maybe to the detail page map section or Google Maps --}}
                                <a href="{{ route('schools.show', $school->slug) }}#map-containerer">
                                    {{-- Link to map section on detail page --}}
                                    <button class="learn-more">
                                        <span class="circle" aria-hidden="true"><span class="icon arrow"></span></span>
                                        <span class="button-text">Location</span>
                                    </button>
                                </a>
                            </div>
                            {{-- Link Learn More button to the dynamic detail page route --}}
                            <a href="{{ route('schools.show', $school->slug) }}">
                                <button class="learn-more">
                                    <span class="circle" aria-hidden="true"><span class="icon arrow"></span></span>
                                    <span class="button-text">Learn More</span>
                                </button>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            {{-- ... your empty message ... --}}
            <div style="text-align: center; padding: 50px; font-size: 1.2em; color: #666;">
                <p>No schools found matching your criteria.</p>
            </div>
        @endforelse

        {{-- Other divs like div8, div9 --}}
        <div class="div8"></div>
        <div class="div9">
            @include('layouts.sidebar')
        </div>

    </div> {{-- End Parent --}}

    @include('layouts.footer')


</body>

</html>
