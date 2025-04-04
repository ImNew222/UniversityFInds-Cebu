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
    @vite(['resources/css/nav.css', /* 'resources/js/works.js', <- Keep if needed */ 'resources/css/school.css', 'resources/css/button.css', 'resources/css/filter.css', /* 'resources/js/filter.js' <- Keep if needed*/ 'resources/css/header.css'])

    {{-- Add specific styles for filtering if needed --}}
    <style>
        /* Basic styling for filter form */
        .filter-form {
            margin-bottom: 20px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
            display: flex;
            /* Use flexbox for alignment */
            align-items: center;
            /* Vertically align items */
            gap: 15px;
            /* Add space between elements */
            flex-wrap: wrap;
            /* Allow items to wrap on smaller screens */
        }

        .filter-form .search-container {
            /* Reuse existing search styling if desired */
            flex-grow: 1;
            /* Allow search bar to take available space */
            position: relative;
            /* For icon positioning */
        }

        .filter-form .search-icon {
            position: absolute;
            left: 10px;
            top: 50%;
            transform: translateY(-50%);
            color: #aaa;
        }

        .filter-form .search-bar {
            padding-left: 30px;
            /* Space for icon */
            width: 100%;
            /* Make input fill container */
            box-sizing: border-box;
            /* Include padding in width */
        }

        .filter-group {
            display: flex;
            gap: 10px;
            align-items: center;
        }

        .filter-group label {
            cursor: pointer;
        }
    </style>
</head>

<body>
    {{-- Include Header --}}
    @include('layouts.header') {{-- Assuming you have layouts/header.blade.php --}}

    <div class="parent">
        {{-- Div 1 & 2 as needed --}}
        <div class="div1"></div>
        <div class="div2"></div>

        {{-- Filter and Search Form --}}
        <form action="{{ route('schools.index') }}" method="GET" class="filter-form">
            {{-- Search Bar --}}
            <div class="search-container">
                <i class="fa fa-search search-icon"></i>
                {{-- Use name="search" for controller --}}
                <input type="text" class="search-bar" name="search" placeholder="Search Schools..."
                    value="{{ request('search') }}">
            </div>

            {{-- Filters --}}
            <div class="filter-group">
                <span>Filter by Type:</span>
                <label>
                    {{-- Use name="filter_public" --}}
                    <input type="checkbox" name="filter_public" id="filter-public"
                        {{ request('filter_public') ? 'checked' : '' }} onchange="this.form.submit()"> Public
                </label>
                <label>
                    {{-- Use name="filter_private" --}}
                    <input type="checkbox" name="filter_private" id="filter-private"
                        {{ request('filter_private') ? 'checked' : '' }} onchange="this.form.submit()"> Private
                </label>
            </div>

            {{-- Sorting --}}
            <div class="filter-group">
                <label for="sort">Sort by:</label>
                <select name="sort" id="sort" onchange="this.form.submit()">
                    <option value="name" {{ request('sort', 'name') == 'name' ? 'selected' : '' }}>Name</option>
                    <option value="created_at" {{ request('sort') == 'created_at' ? 'selected' : '' }}>Date Added
                    </option>
                    {{-- Add other sort options if needed --}}
                </select>
                <select name="direction" id="direction" onchange="this.form.submit()">
                    <option value="asc" {{ request('direction', 'asc') == 'asc' ? 'selected' : '' }}>Ascending
                    </option>
                    <option value="desc" {{ request('direction') == 'desc' ? 'selected' : '' }}>Descending</option>
                </select>
            </div>

            {{-- Hidden submit button if needed, or rely on onchange --}}
            {{-- <button type="submit">Apply Filters</button> --}}
        </form>


        {{-- Dynamic School Listing --}}
        @forelse ($schools as $school)
            {{-- Assign a unique class or ID if needed, e.g., based on $loop->iteration or school ID --}}
            {{-- Use the school's type for the data-type attribute --}}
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
                            <p><i class="fa-solid fa-location-dot location-icon"></i> {{ $school->address }}</p>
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
            {{-- Message shown if no schools match the filters/search --}}
            <div style="text-align: center; padding: 50px; font-size: 1.2em; color: #666;">
                <p>No schools found matching your criteria.</p>
            </div>
        @endforelse

        {{-- Add other divs like div8, div9 (sidebar) if they are static --}}
        <div class="div8"> {{-- Or make dynamic if needed --}}</div>
        <div class="div9">
            @include('layouts.sidebar') {{-- Assuming you have layouts/sidebar.blade.php --}}
        </div>

    </div> {{-- End Parent --}}

    @include('layouts.footer') {{-- Assuming you have layouts/footer.blade.php --}}

    {{-- Keep your JS scripts if they handle animations or non-data related interactions --}}
    {{-- @vite('resources/js/filter.js') --}} {{-- You might need to adapt this JS or remove if using form submission --}}
    {{-- @vite('resources/js/works.js') --}}

</body>

</html>
