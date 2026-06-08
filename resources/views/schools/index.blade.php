@extends('layouts.app')
@section('title', 'Universities')

@section('content')
<section class="section" style="padding-top: 32px;">
    <div class="container">
        <h1 class="section-title">Universities</h1>
        <p class="section-subtitle">Browse universities in Cebu City</p>

        <form class="filter-bar" action="{{ route('schools.index') }}" method="GET">
            <input type="text" name="search" placeholder="Search schools..." value="{{ request('search') }}">
            <label><input type="checkbox" name="filter_public" {{ request('filter_public') ? 'checked' : '' }} onchange="this.form.submit()"> Public</label>
            <label><input type="checkbox" name="filter_private" {{ request('filter_private') ? 'checked' : '' }} onchange="this.form.submit()"> Private</label>
            <select name="sort" onchange="this.form.submit()">
                <option value="name" {{ request('sort','name')=='name'?'selected':'' }}>Name</option>
                <option value="created_at" {{ request('sort')=='created_at'?'selected':'' }}>Date Added</option>
            </select>
            <select name="direction" onchange="this.form.submit()">
                <option value="asc" {{ request('direction','asc')=='asc'?'selected':'' }}>A → Z</option>
                <option value="desc" {{ request('direction')=='desc'?'selected':'' }}>Z → A</option>
            </select>
            <button type="submit" class="btn btn-primary btn-sm">Search</button>
        </form>

        <div class="grid" style="gap: 12px;">
            @forelse ($schools as $school)
            <div class="card">
                <div class="school-card">
                    @if($school->logo_path)
                        <img class="school-logo" src="{{ asset('storage/'.$school->logo_path) }}" alt="{{ $school->name }}">
                    @else
                        <div class="school-logo" style="display:flex;align-items:center;justify-content:center;font-size:1.5rem;color:var(--text-muted);"><i class="fas fa-university"></i></div>
                    @endif
                    <div class="school-info">
                        <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                            <h3 class="school-name">{{ $school->name }}</h3>
                            <span class="school-type {{ $school->type }}">{{ $school->type }}</span>
                        </div>
                        <p class="school-address"><i class="fas fa-map-marker-alt"></i> {{ $school->address }}</p>
                        <div class="school-actions">
                            <a href="{{ route('schools.show', $school->slug) }}" class="btn btn-primary btn-sm">View Details</a>
                            @if($school->latitude && $school->longitude)
                            <a href="{{ route('schools.show', $school->slug) }}#map-section" class="btn btn-outline btn-sm"><i class="fas fa-map"></i> Map</a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div style="text-align:center;padding:60px 20px;color:var(--text-muted);">
                <i class="fas fa-search" style="font-size:2rem;margin-bottom:12px;display:block;"></i>
                <p>No schools found matching your criteria.</p>
            </div>
            @endforelse
        </div>

        @if($schools->hasPages())
        <div style="margin-top:24px;display:flex;justify-content:center;">
            {{ $schools->links('pagination::simple-default') }}
        </div>
        @endif
    </div>
</section>
@endsection
