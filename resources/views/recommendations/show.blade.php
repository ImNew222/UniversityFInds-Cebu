@extends('layouts.app')
@section('title', 'Recommendations')

@section('content')
<section class="section" style="padding-top:32px;">
    <div class="container">
        <h1 class="section-title">Select Your Skills</h1>
        <p class="section-subtitle">Choose skills you're interested in to get program recommendations.</p>

        <div style="margin-bottom:20px;">
            <input type="search" id="skill-search" placeholder="Filter skills..." style="padding:10px 16px;border:1px solid var(--border);border-radius:var(--radius-sm);width:100%;max-width:320px;font-size:0.9rem;outline:none;">
        </div>

        <form id="skill-form" action="{{ route('recommendations.fetch') }}" method="GET">
            <div class="skill-grid">
                @forelse($skills_list as $skill)
                <label class="skill-card" title="{{ $skill->name }}">
                    <input class="skill-checkbox" type="checkbox" name="skills[]" value="{{ $skill->name }}" {{ in_array($skill->name, $selected_skills ?? []) ? 'checked' : '' }}>
                    <div class="skill-card-content">
                        @if($skill->icon_path)
                        <img src="{{ asset($skill->icon_path) }}" alt="{{ $skill->name }}" class="skill-icon">
                        @else
                        <i class="fas fa-star" style="font-size:1.5rem;color:var(--accent);"></i>
                        @endif
                        <span class="skill-name">{{ $skill->name }}</span>
                    </div>
                </label>
                @empty
                <p style="color:var(--text-muted);">No skills found.</p>
                @endforelse
            </div>
            <div style="margin-top:24px;">
                <button type="submit" class="btn btn-primary btn-lg"><i class="fas fa-search"></i> Get Recommendations</button>
            </div>
        </form>
    </div>
</section>

@if(!empty($recommendations) || !empty($error))
<section class="section" id="results-section" style="padding-top:24px;">
    <div class="container">
        @if(!empty($error))
        <div class="alert alert-error">{{ $error }}</div>
        @endif

        @if(!empty($recommendations) && empty($error))
        <div class="info-box">
            <div class="info-icon"><img src="{{ asset('imgs/character-waving.png') }}" alt="Character"></div>
            <div class="info-content">
                <p>Based on your skills: <strong>{{ !empty($selected_skills) ? implode(', ', $selected_skills) : 'None' }}</strong>, we've found these matching programs for you!</p>
            </div>
        </div>

        <div class="card" style="overflow-x:auto;">
            <table class="results-table">
                <thead><tr><th>Skills Chosen</th><th>Recommended Program</th><th>Why This Matches</th></tr></thead>
                <tbody>
                @foreach($recommendations as $rec)
                <tr>
                    <td>{{ $rec['skills_chosen'] ?? 'N/A' }}</td>
                    <td>
                        @if(isset($rec['schools']) && !empty($rec['schools']))
                        <button type="button" class="course-link" data-course="{{ $rec['recommended_course'] ?? '' }}" data-schools="{{ json_encode($rec['schools']) }}">
                            <strong>{{ $rec['recommended_course'] ?? 'N/A' }}</strong>
                        </button>
                        @else
                        <strong>{{ $rec['recommended_course'] ?? 'N/A' }}</strong>
                        @endif
                    </td>
                    <td>{{ $rec['why'] ?? 'N/A' }}</td>
                </tr>
                @endforeach
                </tbody>
            </table>
        </div>

        <div class="guidance-box" style="margin-top:20px;">
            <div class="info-icon"><i class="fas fa-question-circle"></i></div>
            <div class="info-content">
                <h3>Not Sure Where to Start?</h3>
                <ul>
                    <li>Choose a course matching your strongest skill</li>
                    <li>Click on a program name to see which schools offer it</li>
                    <li>Visit the school detail page for more information</li>
                </ul>
            </div>
        </div>

        <div class="testimonial-grid" style="margin-top:24px;">
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="testimonial-avatar"><i class="fas fa-user-circle"></i></div>
                    <div><span class="testimonial-name">Alyssa, 22</span><div class="testimonial-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star-half-alt"></i></div></div>
                </div>
                <blockquote class="testimonial-quote">"The Programming course gave me confidence and hands-on skills!"</blockquote>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="testimonial-avatar"><i class="fas fa-user-circle"></i></div>
                    <div><span class="testimonial-name">Ben, 24</span><div class="testimonial-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i></div></div>
                </div>
                <blockquote class="testimonial-quote">"Cybersecurity Basics opened my eyes to a whole new career path."</blockquote>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-header">
                    <div class="testimonial-avatar"><i class="fas fa-user-circle"></i></div>
                    <div><span class="testimonial-name">Chloe, 21</span><div class="testimonial-rating"><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="far fa-star"></i></div></div>
                </div>
                <blockquote class="testimonial-quote">"Learning UI/UX Design helped me land my first internship!"</blockquote>
            </div>
        </div>

        <div class="cta-box" style="margin-top:24px;">
            <h3>Let's build your future today!</h3>
            <p>Choose a course that inspires you, and take your first step.</p>
            <div class="cta-buttons">
                <a href="{{ route('schools.index') }}" class="btn btn-primary"><i class="fas fa-university"></i> Browse Schools</a>
                <a href="{{ route('recommendations.show') }}" class="btn btn-outline"><i class="fas fa-sync-alt"></i> Try Again</a>
            </div>
        </div>
        @endif
    </div>
</section>
@endif

{{-- School Modal --}}
<div id="schoolModal" class="modal-overlay" role="dialog" aria-modal="true" aria-labelledby="modalTitle">
    <div class="modal-box">
        <div class="modal-header">
            <h3 id="modalTitle">Schools Offering Course</h3>
            <button id="closeModalBtn" class="modal-close" aria-label="Close">&times;</button>
        </div>
        <div class="modal-body">
            <ul id="schoolList"><li>Loading...</li></ul>
        </div>
    </div>
</div>
@endsection
