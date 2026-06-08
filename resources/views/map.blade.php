@extends('layouts.app')
@section('title', 'Map')

@section('content')
<section class="section" style="padding-top:32px;">
    <div class="container">
        <h1 class="section-title">University Map</h1>
        <p class="section-subtitle">Find universities near you in Cebu City</p>
        <div class="map-search-bar">
            <i class="fas fa-search" style="color:var(--text-muted);"></i>
            <input type="text" id="searchBar" placeholder="Search for a school...">
            <button id="clearSearch" style="display:none;">✕</button>
            <button id="nearMeButton"><i class="fas fa-location-crosshairs"></i> Near Me</button>
        </div>
        <div id="suggestions"></div>
        <div class="map-container" style="height:600px;position:relative;">
            <div id="map"></div>
            {{-- Style Switcher --}}
            <div id="mapStyleSwitcher">
                <button class="style-btn active" data-style="streets-v12" title="Streets"><i class="fas fa-road"></i></button>
                <button class="style-btn" data-style="satellite-streets-v12" title="Satellite"><i class="fas fa-satellite"></i></button>
                <button class="style-btn" data-style="outdoors-v12" title="Terrain"><i class="fas fa-mountain"></i></button>
                <button class="style-btn" data-style="dark-v11" title="Dark"><i class="fas fa-moon"></i></button>
                <button class="style-btn" data-style="light-v11" title="Light"><i class="fas fa-sun"></i></button>
            </div>
            {{-- School List Sidebar --}}
            <div id="schoolSidebar">
                <div id="sidebarToggle"><i class="fas fa-university"></i></div>
                <div id="sidebarContent">
                    <h4 style="margin:0 0 8px;font-size:0.85rem;text-transform:uppercase;letter-spacing:0.05em;color:var(--text-muted);">Universities</h4>
                    <div id="schoolListSidebar"></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:24px;">
    <div class="container">
        <div class="feature-grid" style="margin-top:0;">
            <a href="{{ route('recommendations.show') }}" class="feature-card">
                <div class="feature-icon"><img src="{{ asset('imgs/skill-icon.png') }}" alt="Skills"></div>
                <h3>Skill-Based Recommendations</h3>
                <p>Get personalized course suggestions</p>
            </a>
            <a href="{{ route('schools.index') }}" class="feature-card">
                <div class="feature-icon"><img src="{{ asset('imgs/assessment-icon.png') }}" alt="Browse"></div>
                <h3>Browse Universities</h3>
                <p>View all universities and their programs</p>
            </a>
            <a href="{{ route('about') }}" class="feature-card">
                <div class="feature-icon"><img src="{{ asset('imgs/icon-glass.png') }}" alt="About"></div>
                <h3>About UniversityFinds</h3>
                <p>Learn about our mission and team</p>
            </a>
        </div>
    </div>
</section>
@endsection

@push('head')
<link href="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.css" rel="stylesheet">
<script src="https://api.mapbox.com/mapbox-gl-js/v2.15.0/mapbox-gl.js"></script>
<link rel="stylesheet" href="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.1.1/mapbox-gl-directions.css">
<script src="https://api.mapbox.com/mapbox-gl-js/plugins/mapbox-gl-directions/v4.1.1/mapbox-gl-directions.js"></script>
<style>
/* Style Switcher */
#mapStyleSwitcher{position:absolute;top:12px;right:12px;z-index:5;display:flex;gap:4px;background:rgba(255,255,255,0.95);padding:4px;border-radius:8px;box-shadow:0 2px 8px rgba(0,0,0,0.15);backdrop-filter:blur(8px);}
.style-btn{width:36px;height:36px;border:none;border-radius:6px;background:transparent;cursor:pointer;font-size:0.85rem;color:#64748b;transition:all 0.2s;}
.style-btn:hover{background:#f1f5f9;color:#1e293b;}
.style-btn.active{background:#2563eb;color:#fff;}

/* School Sidebar */
#schoolSidebar{position:absolute;top:12px;left:12px;z-index:5;display:flex;gap:0;}
#sidebarToggle{width:40px;height:40px;background:rgba(255,255,255,0.95);border-radius:8px;display:flex;align-items:center;justify-content:center;cursor:pointer;box-shadow:0 2px 8px rgba(0,0,0,0.15);font-size:1rem;color:#2563eb;transition:all 0.2s;backdrop-filter:blur(8px);}
#sidebarToggle:hover{background:#fff;transform:scale(1.05);}
#sidebarContent{display:none;background:rgba(255,255,255,0.97);border-radius:8px;padding:12px;box-shadow:0 2px 12px rgba(0,0,0,0.15);max-height:400px;overflow-y:auto;width:240px;margin-left:8px;backdrop-filter:blur(8px);}
#sidebarContent.open{display:block;}
.sidebar-school{padding:8px 10px;border-radius:6px;cursor:pointer;font-size:0.82rem;color:#334155;transition:all 0.15s;border-bottom:1px solid #f1f5f9;}
.sidebar-school:last-child{border-bottom:none;}
.sidebar-school:hover{background:#eff6ff;color:#2563eb;}
.sidebar-school .school-type{font-size:0.65rem;text-transform:uppercase;letter-spacing:0.05em;padding:2px 6px;border-radius:4px;font-weight:600;}
.sidebar-school .school-type.public{background:#dcfce7;color:#166534;}
.sidebar-school .school-type.private{background:#e0e7ff;color:#3730a3;}

/* Custom Markers */
.custom-marker{width:32px;height:32px;border-radius:50%;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,0.3);cursor:pointer;display:flex;align-items:center;justify-content:center;font-size:0.7rem;font-weight:800;color:#fff;transition:transform 0.2s;}
.custom-marker:hover{transform:scale(1.2);}
.custom-marker.public{background:#16a34a;}
.custom-marker.private{background:#2563eb;}

/* Popup styling */
.mapboxgl-popup-content{border-radius:10px!important;padding:14px!important;box-shadow:0 4px 16px rgba(0,0,0,0.12)!important;min-width:200px;}
.popup-title{font-weight:700;font-size:0.95rem;margin-bottom:2px;color:#1e293b;}
.popup-address{font-size:0.78rem;color:#64748b;margin-bottom:8px;}
.popup-type{display:inline-block;font-size:0.65rem;text-transform:uppercase;letter-spacing:0.05em;padding:2px 8px;border-radius:4px;font-weight:600;margin-bottom:8px;}
.popup-type.public{background:#dcfce7;color:#166534;}
.popup-type.private{background:#e0e7ff;color:#3730a3;}
.popup-actions{display:flex;gap:8px;align-items:center;}
.popup-actions a,.popup-actions button{font-size:0.8rem;color:#2563eb;text-decoration:none;background:none;border:none;cursor:pointer;padding:0;font-family:inherit;}
.popup-actions a:hover,.popup-actions button:hover{text-decoration:underline;}

/* Fullscreen */
#map:-webkit-full-screen{height:100vh!important;}
#map:-moz-full-screen{height:100vh!important;}
#map:fullscreen{height:100vh!important;}
</style>
@endpush

@push('scripts')
<script>
mapboxgl.accessToken = '{{ env('MAPBOX_TOKEN') }}';

// ── Map Init ──
const map = new mapboxgl.Map({
    container: 'map',
    style: 'mapbox://styles/mapbox/streets-v12',
    center: [123.8854, 10.3157],
    zoom: 12.5,
    pitch: 50,
    bearing: -17.6,
    antialias: true,
    projection: 'globe'
});

// ── Globe atmosphere ──
map.on('style.load', () => {
    map.setFog({
        color: 'rgb(186, 210, 235)',
        'high-color': 'rgb(36, 92, 223)',
        'horizon-blend': 0.02,
        'space-color': 'rgb(11, 11, 25)',
        'star-intensity': 0.6
    });
});

// ── 3D Buildings + Terrain ──
map.on('load', () => {
    // Terrain
    map.addSource('mapbox-dem', { type: 'raster-dem', url: 'mapbox://mapbox.mapbox-terrain-dem-v1', tileSize: 512, maxzoom: 14 });
    map.setTerrain({ source: 'mapbox-dem', exaggeration: 1.5 });

    // Sky layer
    if (!map.getLayer('sky')) {
        map.addLayer({
            id: 'sky', type: 'sky', paint: {
                'sky-type': 'atmosphere',
                'sky-atmosphere-sun': [0.0, 0.0],
                'sky-atmosphere-sun-intensity': 15
            }
        });
    }

    // 3D Buildings
    const layers = map.getStyle().layers;
    const labelLayerId = layers.find(l => l.type === 'symbol' && l.layout['text-field']);
    map.addLayer({
        id: '3d-buildings', source: 'composite', 'source-layer': 'building',
        filter: ['==', 'extrude', 'true'], type: 'fill-extrusion',
        minzoom: 14,
        paint: {
            'fill-extrusion-color': [
                'interpolate', ['linear'], ['get', 'height'],
                0, '#e2e8f0', 50, '#cbd5e1', 100, '#94a3b8'
            ],
            'fill-extrusion-height': ['interpolate', ['linear'], ['zoom'], 14, 0, 14.5, ['get', 'height']],
            'fill-extrusion-base': ['interpolate', ['linear'], ['zoom'], 14, 0, 14.5, ['get', 'min_height']],
            'fill-extrusion-opacity': 0.85
        }
    }, labelLayerId ? labelLayerId.id : undefined);

    addSchoolMarkers();
});

// ── Controls ──
map.addControl(new mapboxgl.NavigationControl({ visualizePitch: true }), 'bottom-right');
map.addControl(new mapboxgl.FullscreenControl(), 'bottom-right');
map.addControl(new mapboxgl.ScaleControl({ maxWidth: 150 }), 'bottom-left');
map.addControl(new mapboxgl.GeolocateControl({
    positionOptions: { enableHighAccuracy: true },
    trackUserLocation: true,
    showUserHeading: true
}), 'bottom-right');

// Directions
const directions = new MapboxDirections({ accessToken: mapboxgl.accessToken, unit: 'metric', profile: 'mapbox/driving', interactive: false, controls: { instructions: false } });
map.addControl(directions, 'top-left');

// ── Style Switcher ──
let currentStyle = 'streets-v12';
document.querySelectorAll('.style-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const style = btn.dataset.style;
        if (style === currentStyle) return;
        currentStyle = style;
        document.querySelectorAll('.style-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        map.setStyle('mapbox://styles/mapbox/' + style);

        // Re-add terrain, sky, buildings, and markers after style change
        map.once('style.load', () => {
            map.addSource('mapbox-dem', { type: 'raster-dem', url: 'mapbox://mapbox.mapbox-terrain-dem-v1', tileSize: 512, maxzoom: 14 });
            map.setTerrain({ source: 'mapbox-dem', exaggeration: 1.5 });
            map.setFog({
                color: 'rgb(186, 210, 235)', 'high-color': 'rgb(36, 92, 223)',
                'horizon-blend': 0.02, 'space-color': 'rgb(11, 11, 25)', 'star-intensity': 0.6
            });
            try {
                const layers = map.getStyle().layers;
                const labelLayerId = layers.find(l => l.type === 'symbol' && l.layout && l.layout['text-field']);
                if (map.getSource('composite')) {
                    map.addLayer({
                        id: '3d-buildings', source: 'composite', 'source-layer': 'building',
                        filter: ['==', 'extrude', 'true'], type: 'fill-extrusion', minzoom: 14,
                        paint: {
                            'fill-extrusion-color': ['interpolate', ['linear'], ['get', 'height'], 0, '#e2e8f0', 50, '#cbd5e1', 100, '#94a3b8'],
                            'fill-extrusion-height': ['interpolate', ['linear'], ['zoom'], 14, 0, 14.5, ['get', 'height']],
                            'fill-extrusion-base': ['interpolate', ['linear'], ['zoom'], 14, 0, 14.5, ['get', 'min_height']],
                            'fill-extrusion-opacity': 0.85
                        }
                    }, labelLayerId ? labelLayerId.id : undefined);
                }
            } catch(e) {}
            addSchoolMarkers();
        });
    });
});

// ── School Data ──
const schools = @json($mapSchools);
let markers = [];

function addSchoolMarkers() {
    // Clear old markers
    markers.forEach(m => m.remove());
    markers = [];

    schools.forEach((s, i) => {
        // Custom marker element
        const el = document.createElement('div');
        el.className = 'custom-marker ' + (s.type || 'private');
        el.textContent = (i + 1);
        el.title = s.name;

        const popup = new mapboxgl.Popup({ offset: 25, maxWidth: '280px' }).setHTML(`
            <div style="font-family:Inter,sans-serif;">
                <div class="popup-title">${s.name}</div>
                <div class="popup-address"><i class="fas fa-map-marker-alt"></i> ${s.address || ''}</div>
                <span class="popup-type ${s.type || 'private'}">${s.type || 'private'}</span>
                <div class="popup-actions">
                    <a href="/schools/${s.slug}"><i class="fas fa-info-circle"></i> Details</a>
                    <button class="dir-btn" data-lng="${s.location[0]}" data-lat="${s.location[1]}"><i class="fas fa-directions"></i> Directions</button>
                    <button class="fly-btn" data-lng="${s.location[0]}" data-lat="${s.location[1]}"><i class="fas fa-plane"></i> Fly To</button>
                </div>
            </div>
        `);

        const marker = new mapboxgl.Marker({ element: el })
            .setLngLat(s.location)
            .setPopup(popup)
            .addTo(map);
        markers.push(marker);
    });
}

// ── Sidebar ──
const sidebarToggle = document.getElementById('sidebarToggle');
const sidebarContent = document.getElementById('sidebarContent');
const schoolListEl = document.getElementById('schoolListSidebar');

sidebarToggle.addEventListener('click', () => sidebarContent.classList.toggle('open'));

schools.forEach((s, i) => {
    const div = document.createElement('div');
    div.className = 'sidebar-school';
    div.innerHTML = `<strong>${i + 1}. ${s.name}</strong> <span class="school-type ${s.type || 'private'}">${s.type || 'private'}</span>`;
    div.addEventListener('click', () => {
        map.flyTo({ center: s.location, zoom: 16, pitch: 60, bearing: Math.random() * 60 - 30, duration: 2000 });
        markers[i]?.togglePopup();
        sidebarContent.classList.remove('open');
    });
    schoolListEl.appendChild(div);
});

// ── Event Delegation ──
let userLocation = null;
function getUserLocation(cb) {
    if (!navigator.geolocation) return alert('Geolocation not supported.');
    navigator.geolocation.getCurrentPosition(p => {
        userLocation = [p.coords.longitude, p.coords.latitude];
        map.flyTo({ center: userLocation, zoom: 14 });
        if (cb) cb();
    }, () => alert('Location permission denied.'));
}

document.getElementById('nearMeButton').addEventListener('click', () => getUserLocation());

document.addEventListener('click', e => {
    // Directions button
    if (e.target.closest('.dir-btn')) {
        const btn = e.target.closest('.dir-btn');
        const lng = btn.dataset.lng, lat = btn.dataset.lat;
        if (userLocation) { directions.setOrigin(userLocation); directions.setDestination([+lng, +lat]); }
        else getUserLocation(() => { directions.setOrigin(userLocation); directions.setDestination([+lng, +lat]); });
        return;
    }
    // Fly-to button
    if (e.target.closest('.fly-btn')) {
        const btn = e.target.closest('.fly-btn');
        map.flyTo({ center: [+btn.dataset.lng, +btn.dataset.lat], zoom: 17, pitch: 60, bearing: 30, duration: 2500, essential: true });
    }
});

// ── Search ──
const searchBar = document.getElementById('searchBar'), suggestionsEl = document.getElementById('suggestions'), clearBtn = document.getElementById('clearSearch');
searchBar.addEventListener('input', e => {
    const q = e.target.value.toLowerCase().trim();
    clearBtn.style.display = q ? 'block' : 'none';
    if (!q) { suggestionsEl.innerHTML = ''; suggestionsEl.style.display = 'none'; return; }
    const m = schools.filter(s => s.name.toLowerCase().includes(q));
    suggestionsEl.innerHTML = m.length
        ? m.map(s => `<div class="suggestion-item" data-lng="${s.location[0]}" data-lat="${s.location[1]}">${s.name}</div>`).join('')
        : '<div class="suggestion-item" style="color:var(--text-muted);">No results</div>';
    suggestionsEl.style.display = 'block';
});
suggestionsEl.addEventListener('click', e => {
    const item = e.target.closest('.suggestion-item');
    if (!item || !item.dataset.lng) return;
    map.flyTo({ center: [+item.dataset.lng, +item.dataset.lat], zoom: 16, pitch: 55, duration: 2000 });
    suggestionsEl.style.display = 'none';
    searchBar.value = item.textContent;
});
clearBtn.addEventListener('click', () => { searchBar.value = ''; suggestionsEl.innerHTML = ''; suggestionsEl.style.display = 'none'; clearBtn.style.display = 'none'; });

// ── Spinning Globe on zoom out ──
const secondsPerRevolution = 240;
let spinEnabled = true;
function spinGlobe() {
    if (!spinEnabled || map.getZoom() > 5) { return; }
    const center = map.getCenter();
    center.lng -= 360 / secondsPerRevolution / 60;
    map.easeTo({ center, duration: 1000, easing: n => n });
}
map.on('moveend', () => { if (map.getZoom() < 5) spinGlobe(); });
map.on('mousedown', () => { spinEnabled = false; });
map.on('mouseup', () => { spinEnabled = true; });
map.on('dragend', () => { spinEnabled = true; });
</script>
@endpush
