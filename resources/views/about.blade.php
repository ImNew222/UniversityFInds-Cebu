@extends('layouts.app')
@section('title', 'About')

@section('content')
<section class="about-hero">
    <div class="container">
        <h1 class="section-title">About UniversityFinds</h1>
        <p class="section-subtitle" style="max-width:640px;margin:0 auto;">A comprehensive platform helping students discover the best universities and academic programs in Cebu City.</p>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="card" style="padding:32px;">
            <p style="font-size:0.95rem;color:var(--text-secondary);line-height:1.8;">
                Cebu City University Finders and Program Recommendations is designed to help students discover the best universities and academic programs within Cebu City. Our system provides up-to-date information on various universities, including their offered courses, admission requirements, and campus facilities. By utilizing smart recommendations, we match students with programs that align with their interests, skills, and career goals.
            </p>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <h2 class="section-title" style="text-align:center;">Meet Our Team</h2>
        <p class="section-subtitle" style="text-align:center;">The people behind UniversityFinds</p>
        <div class="team-grid">
            @foreach([
                ['img'=>'james.png','name'=>'James M. Casicas','role'=>'UI/UX Designer','desc'=>'I bring ideas to life through intuitive and visually appealing designs.'],
                ['img'=>'ang.png','name'=>'Joost Laven Ang','role'=>'Researcher','desc'=>'I dive deep into user needs, behavior, and trends.'],
                ['img'=>'singson.png','name'=>'Johnrey Singson','role'=>'Documentation','desc'=>'I turn complex information into clear, organized content.'],
                ['img'=>'junel.png','name'=>'Junel Abelgas','role'=>'System Analyst','desc'=>'I analyze processes, identify requirements, and shape system structure.'],
                ['img'=>'mike.png','name'=>'Mike S. Alinghawa','role'=>'Backend Developer','desc'=>'I build the core functionality that powers the entire experience.'],
                ['img'=>'aldwin.png','name'=>'Aldwin Tumulak','role'=>'Project Manager','desc'=>'I keep everything on track, from goals to timelines.'],
                ['img'=>'kate.png','name'=>'Kate L. Pahilangco','role'=>'Frontend Developer','desc'=>'I code the parts users interact with, making them smooth and responsive.'],
            ] as $member)
            <div class="team-card" data-img="{{ asset('imgs/'.$member['img']) }}" data-name="{{ $member['name'] }}" data-role="{{ $member['role'] }}" data-desc="{{ $member['desc'] }}">
                <img src="{{ asset('imgs/'.$member['img']) }}" alt="{{ $member['name'] }}">
                <h4>{{ $member['name'] }}</h4>
                <p>{{ $member['role'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0;">
    <div class="container">
        <div class="mvg-grid">
            <div class="mvg-card"><h3>Mission</h3><p>To provide accurate, up-to-date, and personalized recommendations for universities and programs in Cebu City.</p></div>
            <div class="mvg-card"><h3>Vision</h3><p>To be the leading platform guiding students toward the best educational institutions in Cebu City.</p></div>
            <div class="mvg-card"><h3>Goal</h3><p>To simplify the university selection process by offering reliable information and tailored recommendations.</p></div>
        </div>
    </div>
</section>

{{-- Team Detail Overlay --}}
<div id="team-overlay" class="team-detail-overlay">
    <div class="team-detail-card">
        <button class="close-btn">&times;</button>
        <img id="detail-img" src="" alt="">
        <h3 id="detail-name"></h3>
        <p id="detail-role" style="color:var(--accent);font-weight:600;text-transform:uppercase;font-size:0.75rem;letter-spacing:0.05em;margin:4px 0 12px;"></p>
        <p id="detail-desc" style="color:var(--text-secondary);font-size:0.9rem;line-height:1.6;"></p>
    </div>
</div>
@endsection
