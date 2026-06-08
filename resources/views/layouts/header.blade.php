<header class="site-header">
    <div class="header-inner">
        <a href="{{ route('main') }}" class="logo">
            <img src="{{ asset('imgs/logo-main.png') }}" alt="UniversityFinds">
            University<span>Finds</span>
        </a>
        <button class="nav-toggle" id="nav-toggle" aria-label="Menu">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
        </button>
        <ul class="nav-links" id="nav-links">
            <li><a href="{{ route('main') }}" class="{{ request()->routeIs('main') ? 'active' : '' }}">Home</a></li>
            <li><a href="{{ route('schools.index') }}" class="{{ request()->routeIs('schools.*') ? 'active' : '' }}">Universities</a></li>
            <li><a href="{{ route('map') }}" class="{{ request()->routeIs('map') ? 'active' : '' }}">Map</a></li>
            <li><a href="{{ route('recommendations.show') }}" class="{{ request()->routeIs('recommendations.*') ? 'active' : '' }}">Recommendations</a></li>
            <li><a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About</a></li>
        </ul>
    </div>
</header>
