<footer class="site-footer">
    <div class="footer-inner">
        <div class="footer-brand">
            <h3>University<span>Finds</span></h3>
            <p>Cebu City University Finder & Program Recommendations</p>
        </div>
        <div class="footer-links">
            <h4>Navigate</h4>
            <a href="{{ route('schools.index') }}">Universities</a>
            <a href="{{ route('map') }}">Map</a>
            <a href="{{ route('recommendations.show') }}">Recommendations</a>
        </div>
        <div class="footer-links">
            <h4>More</h4>
            <a href="{{ route('about') }}">About Us</a>
            <a href="{{ route('login') }}">Admin Login</a>
        </div>
    </div>
    <div class="container">
        <div class="footer-bottom">© {{ date('Y') }} UniversityFinds. All Rights Reserved.</div>
    </div>
</footer>
<button class="scroll-top" id="scroll-top" aria-label="Scroll to top">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 15l-6-6-6 6"/></svg>
</button>
