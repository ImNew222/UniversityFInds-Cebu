<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skill Recommendations</title>
    @vite(['resources/css/rec.css', 'resources/js/recommend.js', 'resources/js/recommend1.js', 'resources/js/recommend2.js'])

    {{-- Include Font Awesome if you use icons --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">


    <script>
        const APP_URL = "{{ url('/') }}"; // Laravel's url('/') helper generates the correct base URL
    </script>

</head>

<body>
    @include('layouts.header') {{-- Your Header --}}
    @include('layouts.sidebar')
    <main class="main-content">

        {{-- ========================== --}}
        {{-- Skill Selection Section --}}
        {{-- ========================== --}}
        <section class="skill-selector-section" id="skill-selector">
            <h1 class="section-title">Select Your Skills</h1>
            <p class="section-description">Choose the skills you are interested in to get program recommendations.</p>

            {{-- Search and Filter Controls --}}
            <div class="skill-controls">
                {{-- Use "search" placeholder --}}
                <input type="search" id="skill-search" class="skill-search-input" placeholder="search">
                <button type="button" id="skill-filter-btn" class="filter-button" aria-label="Filter skills"
                    title="Filter skills">
                    <svg fill="currentColor" viewBox="0 0 20 20" width="20" height="20" aria-hidden="true">
                        <path
                            d="M3 3a1 1 0 011-1h12a1 1 0 011 1v3a1 1 0 01-.293.707L13 10.414V15.5a1 1 0 01-.293.707l-2 2A1 1 0 019.5 17.5v-7.086L3.293 6.707A1 1 0 013 6V3z">
                        </path>
                    </svg>
                </button>
            </div>

            <form id="skill-form" action="{{ route('recommendations.fetch') }}" method="GET">
                <div class="skill-grid">

                    {{-- === ADD THIS CODE BLOCK BACK === --}}
                    @forelse ($skills_list as $skill)
                        {{-- Make sure $skills_list matches variable from controller --}}
                        <label class="skill-card" title="{{ $skill->name }}">
                            <input class="skill-checkbox" type="checkbox" name="skills[]" value="{{ $skill->name }}"
                                {{-- Check if this skill name is in the $selected_skills array --}}
                                {{ in_array($skill->name, $selected_skills ?? []) ? 'checked' : '' }}>
                            <div class="skill-card-content">
                                @if ($skill->icon_path)
                                    {{-- Display icon using path from DB --}}
                                    <img src="{{ asset($skill->icon_path) }}" alt="{{ $skill->name }} icon"
                                        class="skill-icon">
                                @else
                                    {{-- Optional: Placeholder if no icon path --}}
                                    <span class="skill-icon-placeholder"
                                        style="display:inline-block; width:40px; height:40px; background: #eee; border-radius: 4px; line-height: 40px; text-align:center;">?</span>
                                @endif
                                <span class="skill-name">{{ $skill->name }}</span>
                            </div>
                        </label>
                    @empty
                        {{-- This message shows if $skills_list is empty --}}
                        <p>No skills found in the database.</p>
                    @endforelse
                    {{-- === END OF CODE BLOCK TO ADD === --}}

                </div> {{-- Closing skill-grid --}}

                <div class="skill-submit-area">
                    <button type="submit" id="submit-recommendations-btn" class="submit-btn button">Submit</button>
                    {{-- Added an ID to the button --}}

                    {{-- Add this loading indicator div --}}
                    <div id="loading-indicator"
                        style="display: none; margin-top: var(--space-md); color: var(--text-muted);">
                        {{-- Make sure Font Awesome is loaded --}}
                        <i class="fas fa-spinner fa-spin"></i> Loading recommendations...
                    </div>
                    {{-- End loading indicator div --}}
                </div>
            </form>
        </section>

        {{-- ========================== --}}
        {{-- Results Display Section --}}
        {{-- ========================== --}}
        {{-- Show only if there are recommendations or an error from the session --}}
        @if (!empty($recommendations) || !empty($error))
            <section class="results-display-section" id="results-section">

                {{-- Display Error if present --}}
                @if (!empty($error))
                    <div class="alert alert-error" role="alert">
                        {{ $error }}
                    </div>
                @endif




                {{-- Display Recommendations if present and no error --}}
                @if (!empty($recommendations) && empty($error))
                    {{-- 1. Intro Box --}}
                    {{-- Intro Box specific to showing programs --}}
                    <div class="info-box intro-box">
                        {{-- Replace <i> tag with <img> tag --}}
                        <div class="info-icon">
                            {{-- === UPDATE THE src PATH TO YOUR IMAGE === --}}
                            <img src="{{ asset('imgs/character-waving.png') }}" alt="Character illustration">
                        </div>
                        <div class="info-content">
                            <p>Hey! Based on your selected skills:
                                <strong>{{ !empty($selected_skills) ? implode(', ', $selected_skills) : 'None Selected' }}</strong>
                                ,we’ve handpicked these programs just for you. Ready to take your learning to the next
                                level? Let’s go!"
                            </p>
                            <p></p>
                        </div>
                    </div>

                    {{-- 2. Matching Explanation Box --}}
                    {{-- Ensure it has 'info-box' class --}}
                    <div class="info-box matching-explanation">

                        <div class="info-icon">
                            {{-- Make sure Font Awesome is loaded for this icon --}}
                            <i class="fas fa-lightbulb"></i>
                        </div>
                        <div class="info-content">
                            <p>We matched your selected skills with the most relevant and in-demand programs in our
                                database. These courses will help you:</p>
                            <ul>
                                <li>Strengthen your core competencies</li>
                                <li>Explore trending career paths</li>
                                <li>Gain hands-on experience and certifications* (*where applicable)</li>
                            </ul>
                        </div>
                    </div>

           {{-- 3. Skill -> Course -> Why Table (USING STANDARD TABLE STRUCTURE) --}}
           <div class="results-table-container info-box">
            {{-- Check if recommendations exist and is an array/iterable --}}
            @if (!empty($recommendations) && is_iterable($recommendations))
                <table class="results-table"> {{-- Your existing table class --}}
                    <thead>
                        <tr>
                            <th>Skill(s) You Chose</th>
                            <th>Recommended Course</th>
                            <th>Why This Matches</th>
                        </tr>
                    </thead>
                    {{-- Use a specific ID or class for the tbody if needed for JS targeting, --}}
                    {{-- but targeting buttons inside #results-section should be sufficient. --}}
                    <tbody id="recommendation-list-body">
                        @foreach ($recommendations as $rec)
                            <tr>
                                {{-- Skill Cell --}}
                                <td>
                                    {{ $rec['skills_chosen'] ?? (is_array($selected_skills) ? implode(', ', $selected_skills) : 'N/A') }}
                                </td>

                                {{-- Course Cell (Potentially Clickable) --}}
                                <td>
                                    {{-- Check if schools data exists and is not empty before creating button --}}
                                    @if(isset($rec['schools']) && !empty($rec['schools']))
                                        <button type="button" class="course-link"
                                                data-course="{{ $rec['recommended_course'] ?? 'N/A' }}"
                                                {{-- Encode schools array as JSON string --}}
                                                data-schools="{{ json_encode($rec['schools']) }}">
                                            <strong>{{ $rec['recommended_course'] ?? 'N/A' }}</strong>
                                        </button>
                                    @else
                                        {{-- Display course name non-clickable if no schools --}}
                                        <strong>{{ $rec['recommended_course'] ?? 'N/A' }}</strong>
                                        {{-- Optional: Add a small note if desired --}}
                                        {{-- <small class="text-muted d-block">(No schools listed)</small> --}}
                                    @endif
                                </td>

                                {{-- Description Cell --}}
                                <td>
                                    {{ $rec['why'] ?? 'N/A' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                {{-- Message if no recommendations or data is not iterable --}}
                <p>No recommendations available based on your selection, or the data format is incorrect.</p>
            @endif
        </div>

                    {{-- 4. Guidance Box --}}
                    <div class="guidance-box">
                        {{-- Icon Placeholder --}}
                        <div class="info-icon"><i class="fas fa-question-circle"></i></div>
                        <div class="info-content">
                            <h3>Not Sure Where to Start?</h3>
                            <p>Try these tips to find your best fit:</p>
                            <ul>
                                <li>Choose a course that matches your strongest skill</li>
                                <li>Look at course duration to fit your schedule* (*Info not yet available)</li>
                                <li>Pick a beginner course if you're new to the field* (*Info not yet available)</li>
                                <li>Check if the course provides a certificate or project-based learning* (*Info not yet
                                    available)</li>
                            </ul>
                        </div>
                    </div>


                    {{-- 5. Testimonial Section (Slider Structure) --}}
                    <div class="testimonial-section ">
                        <h2 class="recommendation-subtitle">
                            <i class="fas fa-comments"></i> What Other Students Say
                        </h2>
                        <div class="testimonial-slider-container"> {{-- Container to hide overflow --}}
                            <div class="testimonial-slider-wrapper"> {{-- This element will move --}}

                                {{-- Slide 1 --}}
                                <div class="testimonial-card testimonial-slide">
                                    <div class="testimonial-header">
                                        <div class="testimonial-avatar"><i class="fas fa-user-circle"></i></div>
                                        <div class="testimonial-info">
                                            <span class="testimonial-name">Alyssa, 22</span>
                                            <div class="testimonial-rating"><i class="fas fa-star"></i><i
                                                    class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                    class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div>
                                        </div>
                                    </div>
                                    <blockquote class="testimonial-quote">
                                        "I had zero experience with coding, but the Programming course gave me
                                        confidence and hands-on skills!"
                                    </blockquote>
                                </div>

                                {{-- Slide 2 --}}
                                <div class="testimonial-card testimonial-slide">
                                    <div class="testimonial-header">
                                        <div class="testimonial-avatar"><i class="fas fa-user-circle"></i></div>
                                        <div class="testimonial-info">
                                            <span class="testimonial-name">Ben, 24</span>
                                            <div class="testimonial-rating"><i class="fas fa-star"></i><i
                                                    class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                    class="fas fa-star"></i><i class="fas fa-star"></i></div>
                                        </div>
                                    </div>
                                    <blockquote class="testimonial-quote">
                                        "The Cybersecurity Basics module opened my eyes to a whole new career path.
                                        Highly recommended."
                                    </blockquote>
                                </div>

                                {{-- Slide 3 --}}
                                <div class="testimonial-card testimonial-slide">
                                    <div class="testimonial-header">
                                        <div class="testimonial-avatar"><i class="fas fa-user-circle"></i></div>
                                        <div class="testimonial-info">
                                            <span class="testimonial-name">Chloe, 21</span>
                                            <div class="testimonial-rating"><i class="fas fa-star"></i><i
                                                    class="fas fa-star"></i><i class="fas fa-star"></i><i
                                                    class="fas fa-star"></i><i class="far fa-star"></i></div>
                                        </div>
                                    </div>
                                    <blockquote class="testimonial-quote">
                                        "Learning UI/UX Design here helped me land my first internship. The instructors
                                        were great!"
                                    </blockquote>
                                </div>

                                {{-- Add more <div class="testimonial-card testimonial-slide">...</div> blocks here --}}

                            </div> {{-- End Wrapper --}}

                            {{-- Slider Navigation Buttons --}}
                            <button type="button" class="slider-btn slider-btn--prev"
                                aria-label="Previous testimonial">&lt;</button>
                            <button type="button" class="slider-btn slider-btn--next"
                                aria-label="Next testimonial">&gt;</button>

                        </div> {{-- End Container --}}
                    </div>


                    {{-- 6. Final CTA Box --}}
                    <div class="cta-box"> {{-- Add text-align: center; via CSS --}}
                        {{-- Icon moved inside and centered --}}
                        <div class="cta-icon">
                            {{-- === UPDATE THE src PATH TO YOUR IMAGE === --}}
                            <img src="{{ asset('imgs/character-waving.png') }}" alt="Character illustration">
                        </div>
                        <div class="cta-content">
                            <h3>Let's build your future today!</h3>
                            <p>Choose a course that inspires you, and take your first step into the career you want. You
                                got this!</p>
                            <div class="cta-buttons">
                                {{-- Use <a> tags for consistent styling, or keep <button> and style both --}}
                                {{-- Added placeholder Font Awesome icons - ensure library is loaded --}}
                                <a href="#" class="button cta-button--main"> {{-- Changed class --}}
                                    <i class="fas fa-graduation-cap"></i> Pick a Course
                                </a>
                                <a href="{{ route('recommendations.show') }}" class="button cta-button--secondary">
                                    {{-- Changed class --}}
                                    <i class="fas fa-sync-alt"></i> Customize Again
                                </a>
                            </div>
                        </div>
                    </div>
                @endif {{-- End recommendations check --}}

            </section>
        @endif {{-- End check for recommendations OR error --}}

        <div id="loading-overlay" style="display: none;">
            {{-- You can use Font Awesome or a CSS spinner --}}
            {{-- <i class="fas fa-spinner fa-spin fa-3x"></i> --}}
            <div class="spinner"></div> {{-- CSS Spinner --}}
            <p>Loading Recommendations...</p>
        </div>



{{-- ===================================== --}}
{{-- School List Modal (ACCESSIBILITY ENHANCEMENTS) --}}
{{-- ===================================== --}}

<div id="schoolModal"
     class="school-modal-window"
     style="display: none;"
     role="dialog"  {{--  ARIA: Identifies the element as a dialog window --}}
     aria-modal="true" {{--  ARIA: Indicates that content outside the dialog is inert (not interactive) --}}
     aria-labelledby="modalTitle" {{--  ARIA: Points to the element that serves as the dialog's title --}}
     aria-describedby="schoolListContainer"> {{-- ARIA: Points to the main content of the dialog --}}

    <div class="school-modal-content">
        <div id="schoolModalHeader" class="school-modal-header">
            {{-- The h3 will serve as the accessible name for the dialog via aria-labelledby --}}
            <h3 id="modalTitle" class="school-modal-title">Schools Offering Course</h3>
            <button id="closeModalBtn" class="school-modal-close-btn" aria-label="Close school list">&times;</button>
        </div>

        {{-- Added a container for the list to be referenced by aria-describedby --}}
        <div id="schoolListContainer" class="school-modal-body">
            <ul id="schoolList" class="school-modal-list">
                <li>Loading schools...</li> {{-- Initial content --}}
            </ul>
        </div>
    </div>
</div>

{{-- ... rest of your blade file ... --}}


    </main>
    @include('layouts.button')
    @include('layouts.footer') {{-- Your Footer --}}

    {{-- Include your JS if needed --}}
    @vite('resources/js/app.js')
</body>

</html>
