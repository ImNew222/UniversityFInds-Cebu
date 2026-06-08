@extends('layouts.app')
@section('title', 'Home')

@section('content')
<section class="hero">
    <div class="container">
        <h1>Cebu City University Finder &<br>Program Recommendations</h1>
        <p>Discover the best universities and academic programs in Cebu City. Get personalized recommendations based on your skills and interests.</p>
        <div class="hero-actions">
            <a href="{{ route('schools.index') }}" class="btn btn-primary btn-lg">
                <i class="fas fa-university"></i> Explore Universities
            </a>
            <a href="{{ route('recommendations.show') }}" class="btn btn-outline btn-lg">
                <i class="fas fa-lightbulb"></i> Find Your Program
            </a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="feature-grid">
            <a href="{{ route('map') }}" class="feature-card">
                <div class="feature-icon">
                    <img src="{{ asset('imgs/icon-glass.png') }}" alt="Map">
                </div>
                <h3>Location Proximity Map</h3>
                <p>Find universities near you with interactive directions</p>
            </a>
            <a href="{{ route('recommendations.show') }}" class="feature-card">
                <div class="feature-icon">
                    <img src="{{ asset('imgs/skill-icon.png') }}" alt="Skills">
                </div>
                <h3>Skill-Based Recommendations</h3>
                <p>Get personalized course suggestions based on your skills</p>
            </a>
            <a href="{{ route('schools.index') }}" class="feature-card">
                <div class="feature-icon">
                    <img src="{{ asset('imgs/assessment-icon.png') }}" alt="Assessment">
                </div>
                <h3>University Directory</h3>
                <p>Browse and compare universities across Cebu City</p>
            </a>
        </div>
    </div>
</section>
@endsection
