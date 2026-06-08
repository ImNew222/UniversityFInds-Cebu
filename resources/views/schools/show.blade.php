@extends('layouts.app')
@section('title', $school->name)

@section('content')
<section class="detail-hero">
    <div class="container">
        <div class="detail-header">
            @if($school->logo_path)
                <img class="detail-logo" src="{{ asset('storage/'.$school->logo_path) }}" alt="{{ $school->name }}">
            @else
                <div class="detail-logo" style="display:flex;align-items:center;justify-content:center;font-size:2rem;color:var(--text-muted);"><i class="fas fa-university"></i></div>
            @endif
            <div>
                <h1 class="detail-name">{{ $school->name }}</h1>
                <p class="detail-address"><i class="fas fa-map-marker-alt"></i> {{ $school->address }}</p>
                <span class="school-type {{ $school->type }}" style="margin-top:8px;">{{ $school->type }}</span>
            </div>
        </div>

        <div class="tabs-container">
            <div class="tab-buttons">
                <button class="tab-btn active" data-tab="tab-about"><i class="fas fa-info-circle"></i> Details</button>
                <button class="tab-btn" data-tab="tab-programs"><i class="fas fa-graduation-cap"></i> Programs</button>
                <button class="tab-btn" data-tab="tab-requirements"><i class="fas fa-list-check"></i> Requirements</button>
            </div>
            <div id="tab-about" class="tab-content active">
                <p style="font-size:0.95rem;line-height:1.8;color:var(--text-secondary);">{!! nl2br(e($school->about ?? 'No information available.')) !!}</p>
            </div>
            <div id="tab-programs" class="tab-content">
                <ul>
                    @forelse($school->programs as $program)
                    <li><i class="{{ $program->icon_class ?? 'fas fa-circle-dot' }}"></i> <span>{{ $program->name }}</span></li>
                    @empty
                    <li style="color:var(--text-muted);">No programs listed yet.</li>
                    @endforelse
                </ul>
            </div>
            <div id="tab-requirements" class="tab-content">
                <ul>
                    @forelse($school->requirements as $req)
                    <li><i class="{{ $req->icon_class ?? 'fas fa-thumbtack' }}"></i> <span>{{ $req->name }}</span></li>
                    @empty
                    <li style="color:var(--text-muted);">Contact the school for admission requirements.</li>
                    @endforelse
                </ul>
            </div>
        </div>
    </div>
</section>

@if($school->latitude && $school->longitude)
<section class="section" id="map-section">
    <div class="container">
        <h2 class="section-title" style="font-size:1.3rem;"><i class="fas fa-map"></i> Location</h2>
        <div class="map-container"><div id="map"></div></div>
    </div>
</section>
@endif
@endsection

@push('head')
<link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet">
<script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
<link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.3.1/mapbox-gl-directions.css">
<script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.3.1/mapbox-gl-directions.js"></script>
@endpush

@if($school->latitude && $school->longitude)
@push('scripts')
<script>
mapboxgl.accessToken = '{{ env('MAPBOX_TOKEN') }}';
const coords = [{{ $school->longitude }}, {{ $school->latitude }}];
const map = new mapboxgl.Map({ container: 'map', style: 'mapbox://styles/mapbox/streets-v12', center: coords, zoom: 14 });
map.addControl(new mapboxgl.NavigationControl());
new mapboxgl.Marker().setLngLat(coords).setPopup(new mapboxgl.Popup({offset:25}).setHTML(`<h3>{{ e($school->name) }}</h3><p>{{ e($school->address) }}</p>`)).addTo(map);
const dir = new MapboxDirections({ accessToken: mapboxgl.accessToken, unit: 'metric', profile: 'mapbox/driving-traffic' });
map.addControl(dir, 'top-left');
map.on('load', () => {
    dir.setDestination(coords);
    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(p => dir.setOrigin([p.coords.longitude, p.coords.latitude]), () => {}, {timeout:5000});
    }
});
</script>
@endpush
@endif
