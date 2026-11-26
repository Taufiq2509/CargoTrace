@extends('layouts.app')

@section('title', 'Tracking — CargoTrace')
@section('page-title', 'Live Global Tracking')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<style>
    #tracking-map {
        height: 480px;
        width: 100%;
        border-radius: 1rem;
        background-color: #f0f4f8;
        cursor: grab;
    }
    #tracking-map:active {
        cursor: grabbing;
    }
    .port-marker-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        background-color: #0F1E36;
        color: #38BDF8;
        font-weight: 800;
        font-size: 10px;
        padding: 2.5px 7px;
        border-radius: 9999px;
        border: 1.5px solid #0284C7;
        box-shadow: 0 2px 6px rgba(0,0,0,0.4);
        white-space: nowrap;
        cursor: pointer;
        transition: transform 0.2s ease, background-color 0.2s;
    }
    .port-marker-badge:hover {
        transform: scale(1.18);
        background-color: #0284C7;
        color: #ffffff;
        z-index: 9999 !important;
    }
    .port-marker-dot {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 14px;
        height: 14px;
        background-color: #0284C7;
        border: 2px solid #ffffff;
        border-radius: 50%;
        box-shadow: 0 0 8px rgba(2, 132, 199, 0.6);
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .port-marker-dot:hover {
        transform: scale(1.6);
        background-color: #38BDF8;
        box-shadow: 0 0 12px rgba(56, 189, 248, 0.9);
        z-index: 9999 !important;
    }
    .port-marker-dot::after {
        content: "";
        width: 4px;
        height: 4px;
        background-color: #ffffff;
        border-radius: 50%;
    }
    .port-marker-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        background-color: #0F1E36;
        color: #38BDF8;
        font-weight: 800;
        font-size: 10px;
        padding: 2.5px 7px;
        border-radius: 9999px;
        border: 1.5px solid #0284C7;
        box-shadow: 0 2px 6px rgba(0,0,0,0.4);
        white-space: nowrap;
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .port-marker-badge:hover {
        transform: scale(1.18);
        background-color: #0284C7;
        color: #ffffff;
    }
    .fleet-marker {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 4px;
        color: #ffffff;
        font-weight: 700;
        font-size: 10px;
        padding: 3px 8.5px;
        border-radius: 9999px;
        border: 2px solid #ffffff;
        cursor: pointer;
        transition: transform 0.2s ease, box-shadow 0.2s;
        white-space: nowrap;
    }
    .fleet-marker:hover {
        transform: scale(1.18);
        z-index: 1000 !important;
    }
    .fleet-marker-sea {
        background: linear-gradient(135deg, #0284C7 0%, #0369A1 100%);
        box-shadow: 0 3px 10px rgba(2, 132, 199, 0.5);
    }
    .fleet-marker-air {
        background: linear-gradient(135deg, #8B5CF6 0%, #6D28D9 100%);
        box-shadow: 0 3px 10px rgba(139, 92, 246, 0.55);
    }
    .fleet-marker-road {
        background: linear-gradient(135deg, #F59E0B 0%, #D97706 100%);
        box-shadow: 0 3px 10px rgba(245, 158, 11, 0.5);
    }
    .fleet-marker-multimodal {
        background: linear-gradient(135deg, #0D9488 0%, #0F766E 100%);
        box-shadow: 0 3px 10px rgba(13, 148, 136, 0.5);
    }
    .fleet-marker.delayed {
        background: linear-gradient(135deg, #EF4444 0%, #B91C1C 100%) !important;
        box-shadow: 0 4px 14px rgba(239, 68, 68, 0.65) !important;
        animation: fleet-pulse 1.8s infinite;
    }
    @keyframes fleet-pulse {
        0% { transform: scale(1); }
        50% { transform: scale(1.12); }
        100% { transform: scale(1); }
    }
</style>
@endpush

@section('content')
<div class="mb-4 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3">
    <div>
        <div class="flex flex-wrap items-center gap-2">
            <h1 id="tracking-page-title" class="text-xl font-bold text-slate-900">Live Multi-Modal Global Tracking Network</h1>
            <span class="rounded bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-sky-800">Komponen Otomotif & Elektronik</span>
        </div>
        <p id="tracking-page-desc" class="text-xs text-slate-500 mt-0.5">Pelacakan real-time Kapal Laut (🚢), Pesawat Kargo (✈️), dan Truk Darat (🚛) lintas benua.</p>
    </div>
    <div class="flex items-center flex-wrap gap-2">
        <!-- Mode Filter Pill Group -->
        <div class="inline-flex flex-wrap rounded-full bg-slate-100 p-0.5 border border-slate-200 text-xs">
            <button type="button" id="btn-track-mode-all" onclick="setTrackingMode('ALL')"
                    class="track-mode-btn px-3 py-1 font-bold rounded-full transition-all bg-white text-slate-900 shadow-xs cursor-pointer">
                🌐 Semua (<span id="count-mode-all">0</span>)
            </button>
            <button type="button" id="btn-track-mode-sea" onclick="setTrackingMode('SEA')"
                    class="track-mode-btn px-3 py-1 font-semibold rounded-full transition-all text-slate-600 hover:text-sky-700 cursor-pointer">
                🚢 Laut (<span id="count-mode-sea">0</span>)
            </button>
            <button type="button" id="btn-track-mode-air" onclick="setTrackingMode('AIR')"
                    class="track-mode-btn px-3 py-1 font-semibold rounded-full transition-all text-slate-600 hover:text-purple-700 cursor-pointer">
                ✈️ Udara (<span id="count-mode-air">0</span>)
            </button>
            <button type="button" id="btn-track-mode-road" onclick="setTrackingMode('ROAD')"
                    class="track-mode-btn px-3 py-1 font-semibold rounded-full transition-all text-slate-600 hover:text-amber-700 cursor-pointer">
                🚛 Darat (<span id="count-mode-road">0</span>)
            </button>
            <button type="button" id="btn-track-mode-multi_modal" onclick="setTrackingMode('MULTI_MODAL')"
                    class="track-mode-btn px-3 py-1 font-semibold rounded-full transition-all text-slate-600 hover:text-teal-700 cursor-pointer">
                🔄 Multi-Modal (<span id="count-mode-multi_modal">0</span>)
            </button>
        </div>

        <button id="btn-filter-ontime" type="button" onclick="setTrackingFilter('ON_TIME')"
                class="filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold transition-all shadow-xs cursor-pointer bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 active:scale-95"
                title="Klik untuk filter hanya kargo tepat waktu (klik lagi untuk tampilkan semua status)">
            ✓ On Schedule (<span id="count-ontime">0</span>)
        </button>
        <button id="btn-filter-delayed" type="button" onclick="setTrackingFilter('DELAYED')"
                class="filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold transition-all shadow-xs cursor-pointer bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 active:scale-95"
                title="Klik untuk filter hanya kargo yang mengalami deviasi jadwal/delay (klik lagi untuk tampilkan semua status)">
            ⚠️ Delayed (<span id="count-delayed">0</span>)
        </button>
        <button id="btn-toggle-ports" type="button" onclick="togglePortsLayer()"
                class="filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition-all shadow-xs cursor-pointer bg-[#0F1E36] text-sky-300 border border-sky-700/50 hover:bg-sky-950 active:scale-95 ring-1 ring-sky-400/40"
                title="Klik untuk menyembunyikan / menampilkan titik pelabuhan di peta">
            ⚓ <span id="label-ports">62 Hub Dunia (Aktif)</span>
        </button>
        <button id="btn-reset-tracking-map" type="button" onclick="resetTrackingMap()"
                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold transition-all shadow-xs cursor-pointer bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 hover:text-slate-900 active:scale-95"
                title="Reset zoom peta ke tampilan awal dunia dan pulihkan semua filter kargo">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
            <span>Reset</span>
        </button>
        <select id="tracking-country-filter" onchange="setTrackingCountry(this.value)"
                class="rounded-full border border-slate-200 bg-white py-1.5 px-3 text-xs text-slate-800 font-semibold shadow-xs focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500 cursor-pointer">
            <option value="ALL">🌍 Semua Negara</option>
            <option value="Indonesia">🇮🇩 Indonesia</option>
            <option value="United States">🇺🇸 United States</option>
            <option value="China">🇨🇳 China</option>
            <option value="Japan">🇯🇵 Japan</option>
            <option value="Singapore">🇸🇬 Singapore</option>
            <option value="Netherlands">🇳🇱 Netherlands</option>
            <option value="United Arab Emirates">🇦🇪 UAE (Dubai)</option>
            <option value="Germany">🇩🇪 Germany</option>
            <option value="India">🇮🇳 India</option>
            <option value="Brazil">🇧🇷 Brazil</option>
            <option value="South Africa">🇿🇦 South Africa</option>
        </select>
        <a href="/weather" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-semibold transition-all shadow-xs cursor-pointer bg-cyan-50 text-cyan-800 border border-cyan-200 hover:bg-cyan-100 active:scale-95" title="Buka Dashboard Cuaca Dunia">
            ☁️ <span>Cuaca Dunia</span>
        </a>
    </div>
</div>

<!-- Global World Tracking Map -->
<div class="mb-6 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm space-y-2.5">
    <!-- Legend bar -->
    <div class="flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50 px-3.5 py-2 text-[10px] text-slate-600 border border-slate-100">
        <div class="flex flex-wrap items-center gap-4">
            <span class="font-bold text-slate-500 uppercase tracking-wider text-[9px]">Gaya Jalur Tracking:</span>
            <span class="inline-flex items-center gap-1.5">
                <span class="inline-block h-2 w-5 rounded-xs" style="background: repeating-linear-gradient(90deg, #0284C7, #0284C7 4px, transparent 4px, transparent 8px);"></span>
                <span class="font-semibold text-sky-800">🚢 Kapal Laut (Jalur Samudra)</span>
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="inline-block h-2 w-5 rounded-xs" style="background: repeating-linear-gradient(90deg, #8B5CF6, #8B5CF6 2px, transparent 2px, transparent 5px);"></span>
                <span class="font-semibold text-purple-800">✈️ Pesawat Kargo (Koridor Udara FL350)</span>
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="inline-block h-2 w-5 rounded-xs bg-amber-500"></span>
                <span class="font-semibold text-amber-800">🚛 Truk Darat (Jalan Tol & Highway)</span>
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="inline-block h-2 w-5 rounded-xs" style="background: repeating-linear-gradient(90deg, #0D9488, #0D9488 6px, transparent 6px, transparent 9px);"></span>
                <span class="font-semibold text-teal-800">🔄 Multi-Modal (Gabungan Intermodal)</span>
            </span>
        </div>
        <span class="text-slate-400 font-medium">Klik pada armada untuk telemetri cuaca & detail kargo</span>
    </div>
    <div id="tracking-map"></div>
</div>

<h2 id="tracking-list-heading" class="mb-3 text-sm font-bold text-slate-800 uppercase tracking-wide">In-Transit Multi-Modal Shipments Across the Globe</h2>
<div id="tracking-list" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"></div>
@endsection

@push('scripts')
<script>
function statusBadge(status) {
    const colors = { IN_TRANSIT: 'bg-sky-600 text-white', PICKED_UP: 'bg-indigo-100 text-indigo-700', BOOKED: 'bg-blue-100 text-blue-700' };
    return `<span class="rounded px-2 py-0.5 text-[10px] font-bold uppercase ${colors[status] || 'bg-slate-100 text-slate-700'}">${status.replace('_', ' ')}</span>`;
}

const user = CargoTraceApi.getUser();
const role = user && user.role ? user.role.toLowerCase() : 'admin';
const tTitle = document.getElementById('tracking-page-title');
const tDesc = document.getElementById('tracking-page-desc');
const tListHeading = document.getElementById('tracking-list-heading');

if (role === 'customer') {
    if (tTitle) tTitle.textContent = 'My Cargo Tracking Network (Pelacakan Kargo Anda)';
    if (tDesc) tDesc.textContent = 'Peta rute pelayaran dan estimasi tiba kapal pengangkut kargo milik akun Anda.';
    if (tListHeading) tListHeading.textContent = 'My Active Shipments in Transit';
} else if (role === 'operator') {
    if (tTitle) tTitle.textContent = 'Operational Fleet Tracking (Armada Operasional)';
    if (tDesc) tDesc.textContent = 'Pemantauan real-time kapal kargo dan kontainer dalam perjalanan operasional.';
    if (tListHeading) tListHeading.textContent = 'Operational Voyages in Transit';
}

let allShipments = [];
let currentFilter = 'ALL';
let currentModeFilter = 'ALL';
let currentCountryFilter = 'ALL';
let isPortsVisible = true;
let totalPortsCount = 62;
let map = null;
let routesLayer = null;
let portsLayer = null;

const COUNTRY_FLAGS = {
    'Indonesia': '🇮🇩', 'Singapore': '🇸🇬', 'Malaysia': '🇲🇾', 'Thailand': '🇹🇭', 'Vietnam': '🇻🇳',
    'Philippines': '🇵🇭', 'China': '🇨🇳', 'Hong Kong': '🇭🇰', 'South Korea': '🇰🇷', 'Japan': '🇯🇵',
    'Taiwan': '🇹🇼', 'India': '🇮🇳', 'Sri Lanka': '🇱🇰', 'United Arab Emirates': '🇦🇪', 'Saudi Arabia': '🇸🇦',
    'Oman': '🇴🇲', 'Egypt': '🇪🇬', 'Netherlands': '🇳🇱', 'Belgium': '🇧🇪', 'Germany': '🇩🇪',
    'United Kingdom': '🇬🇧', 'France': '🇫🇷', 'Spain': '🇪🇸', 'Italy': '🇮🇹', 'Greece': '🇬🇷',
    'United States': '🇺🇸', 'Canada': '🇨🇦', 'Panama': '🇵🇦', 'Brazil': '🇧🇷', 'Argentina': '🇦🇷',
    'Chile': '🇨🇱', 'Colombia': '🇨🇴', 'South Africa': '🇿🇦', 'Morocco': '🇲🇦', 'Nigeria': '🇳🇬',
    'Kenya': '🇰🇪', 'Australia': '🇦🇺', 'New Zealand': '🇳🇿'
};

function getCountryFlag(country) {
    return COUNTRY_FLAGS[country] || '🌐';
}

function getOceanBasin(lat, lng) {
    if (lat >= -8 && lat <= 15 && lng >= 95 && lng <= 110) return 'Selat Malaka (Asia Tenggara)';
    if (lat >= 3 && lat <= 25 && lng >= 110 && lng <= 125) return 'Laut Cina Selatan';
    if (lat >= 12 && lat <= 32 && lng >= 32 && lng <= 45) return 'Laut Merah & Terusan Suez';
    if (lat >= 22 && lat <= 30 && lng >= 48 && lng <= 60) return 'Teluk Persia & Hormuz';
    if (lat >= 30 && lat <= 45 && lng >= -6 && lng <= 36) return 'Laut Mediterania';
    if (lat >= 48 && lat <= 60 && lng >= -5 && lng <= 12) return 'Laut Utara & Selat Inggris';
    if (lng >= 120 || lng <= -100) return lat >= 0 ? 'Samudra Pasifik Utara' : 'Samudra Pasifik Selatan';
    if (lng >= 40 && lng <= 100 && lat <= 25) return 'Samudra Hindia';
    if (lng >= -80 && lng <= 20) return lat >= 0 ? 'Samudra Atlantik Utara' : 'Samudra Atlantik Selatan';
    return 'Koridor Samudra Lepas';
}

const createPortBadgeIcon = (unLocode) => L.divIcon({
    className: '',
    html: `<div class="port-marker-badge">⚓ ${unLocode}</div>`,
    iconSize: [60, 22],
    iconAnchor: [30, 11]
});

const createPortDotIcon = (unLocode) => L.divIcon({
    className: '',
    html: `<div class="port-marker-dot" title="Hub: ${unLocode}"></div>`,
    iconSize: [14, 14],
    iconAnchor: [7, 7]
});

const createFleetIcon = (mode, carrierName, vehicleIdentifier, isDelayed = false) => {
    let modeIcon = '🚢';
    let modeClass = 'fleet-marker-sea';
    let labelText = carrierName;

    if (mode === 'AIR') {
        modeIcon = '✈️';
        modeClass = 'fleet-marker-air';
        labelText = vehicleIdentifier ? vehicleIdentifier.split('#')[0].trim() : carrierName;
    } else if (mode === 'ROAD') {
        modeIcon = '🚛';
        modeClass = 'fleet-marker-road';
        labelText = vehicleIdentifier ? vehicleIdentifier.split('(')[0].trim() : carrierName;
    } else if (mode === 'MULTI_MODAL') {
        modeIcon = '🔄';
        modeClass = 'fleet-marker-multimodal';
        labelText = carrierName;
    }

    return L.divIcon({
        className: '',
        html: `<div class="fleet-marker ${modeClass} ${isDelayed ? 'delayed' : ''}">${modeIcon} ${labelText}</div>`,
        iconSize: [110, 26],
        iconAnchor: [55, 13]
    });
};

function updateFilterButtonsUI() {
    const btnOnTime = document.getElementById('btn-filter-ontime');
    const btnDelayed = document.getElementById('btn-filter-delayed');

    if (btnOnTime) {
        btnOnTime.className = 'filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs transition-all shadow-xs cursor-pointer active:scale-95 ' +
            (currentFilter === 'ON_TIME' ? 'bg-sky-600 text-white font-bold ring-2 ring-sky-500/50 shadow-md' : 'bg-sky-50 text-sky-700 hover:bg-sky-100 border border-sky-200 font-semibold');
    }
    if (btnDelayed) {
        btnDelayed.className = 'filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs transition-all shadow-xs cursor-pointer active:scale-95 ' +
            (currentFilter === 'DELAYED' ? 'bg-red-600 text-white font-bold ring-2 ring-red-500/50 shadow-md' : 'bg-red-50 text-red-700 hover:bg-red-100 border border-red-200 font-semibold');
    }

    ['ALL', 'SEA', 'AIR', 'ROAD', 'MULTI_MODAL'].forEach(m => {
        const btn = document.getElementById(`btn-track-mode-${m.toLowerCase()}`);
        if (!btn) return;
        if (currentModeFilter === m) {
            btn.className = 'track-mode-btn px-3 py-1 font-bold rounded-full transition-all bg-white text-slate-900 shadow-xs ring-1 ring-slate-300 cursor-pointer';
        } else {
            btn.className = 'track-mode-btn px-3 py-1 font-semibold rounded-full transition-all text-slate-600 hover:text-slate-900 cursor-pointer';
        }
    });
}

function updateFilterCounts() {
    const cOnTime = document.getElementById('count-ontime');
    const cDelayed = document.getElementById('count-delayed');
    const lblPorts = document.getElementById('label-ports');

    if (cOnTime) cOnTime.textContent = allShipments.filter(s => !s.is_delayed).length;
    if (cDelayed) cDelayed.textContent = allShipments.filter(s => s.is_delayed).length;
    if (lblPorts) lblPorts.textContent = `${totalPortsCount} Hub Dunia (${isPortsVisible ? 'Aktif' : 'Disembunyikan'})`;

    const cModeAll = document.getElementById('count-mode-all');
    const cModeSea = document.getElementById('count-mode-sea');
    const cModeAir = document.getElementById('count-mode-air');
    const cModeRoad = document.getElementById('count-mode-road');
    const cModeMulti = document.getElementById('count-mode-multi_modal');
    if (cModeAll) cModeAll.textContent = allShipments.length;
    if (cModeSea) cModeSea.textContent = allShipments.filter(s => (s.transport_mode || 'SEA').toUpperCase() === 'SEA').length;
    if (cModeAir) cModeAir.textContent = allShipments.filter(s => (s.transport_mode || '').toUpperCase() === 'AIR').length;
    if (cModeRoad) cModeRoad.textContent = allShipments.filter(s => (s.transport_mode || '').toUpperCase() === 'ROAD').length;
    if (cModeMulti) cModeMulti.textContent = allShipments.filter(s => (s.transport_mode || '').toUpperCase() === 'MULTI_MODAL').length;
}

function renderRoutesAndShipments(shipmentsToRender) {
    if (!routesLayer) return;
    routesLayer.clearLayers();

    const CATEGORY_META = {
        'AUTOMOTIVE': { label: 'Komponen Otomotif & Powertrain', icon: '🚗', badge: 'bg-blue-100 text-blue-800' },
        'ELECTRONICS': { label: 'Semikonduktor & Mikroelektronik', icon: '🔌', badge: 'bg-indigo-100 text-indigo-800' },
        'EV_BATTERY': { label: 'Baterai & Powertrain EV (Hazmat 9)', icon: '⚡', badge: 'bg-amber-100 text-amber-900' },
        'PRECISION_TECH': { label: 'Sensor LiDAR, ADAS & Optik Presisi', icon: '🎯', badge: 'bg-purple-100 text-purple-900' },
    };

    shipmentsToRender.forEach(s => {
        if (!s.origin || !s.destination) return;
        const lat1 = parseFloat(s.origin.latitude);
        const lng1 = parseFloat(s.origin.longitude);
        const lat2 = parseFloat(s.destination.latitude);
        const lng2 = parseFloat(s.destination.longitude);

        if (isNaN(lat1) || isNaN(lng1) || isNaN(lat2) || isNaN(lng2)) return;

        const mode = (s.transport_mode || 'SEA').toUpperCase();
        const isDelayed = Boolean(s.is_delayed);
        const carrier = s.carrier?.name || 'Carrier';
        const vehicleId = s.vehicle_identifier || (mode === 'AIR' ? 'Boeing 777F Air Cargo' : (mode === 'ROAD' ? 'Scania R500 Logistics Truck' : 'MV Container Vessel'));
        const cat = CATEGORY_META[s.cargo_category] || { label: 'Komponen Otomotif & Elektronik', icon: '📦', badge: 'bg-sky-100 text-sky-800' };

        const pOrig = [lat1, lng1];
        const pDest = [lat2, lng2];
        let pMid;

        // Trajectory & Polyline rendering based on transport mode
        if (mode === 'AIR') {
            const deltaLat = Math.abs(lat1 - lat2);
            const arcElev = Math.min(22, Math.max(7, deltaLat * 0.2 + 8));
            const midLat = (lat1 + lat2) / 2 + arcElev;
            const midLng = (lng1 + lng2) / 2;
            pMid = [midLat, midLng];

            const q1Coord = [(lat1 * 0.65 + midLat * 0.35) + 1.8, (lng1 * 0.65 + midLng * 0.35)];
            const q2Coord = [(midLat * 0.35 + lat2 * 0.65) + 1.8, (midLng * 0.35 + lng2 * 0.65)];
            const flightArcCoords = [pOrig, q1Coord, pMid, q2Coord, pDest];

            L.polyline(flightArcCoords, {
                color: isDelayed ? '#FDA4AF' : '#DDD6FE',
                weight: 7,
                opacity: 0.35,
                interactive: false,
            }).addTo(routesLayer);

            L.polyline(flightArcCoords, {
                color: isDelayed ? '#E11D48' : '#7C3AED',
                weight: 2.8,
                opacity: 0.95,
                dashArray: '4, 8',
                interactive: false,
            }).addTo(routesLayer);

        } else if (mode === 'ROAD') {
            const roadOffset = ((lat1 * 2 + lng1 * 5) % 4 - 1.5) * 0.6;
            const midLat = (lat1 + lat2) / 2 + roadOffset;
            const midLng = (lng1 + lng2) / 2;
            pMid = [midLat, midLng];
            const roadCoords = [pOrig, pMid, pDest];

            L.polyline(roadCoords, {
                color: isDelayed ? '#7F1D1D' : '#78350F',
                weight: 5.5,
                opacity: 0.45,
                interactive: false,
            }).addTo(routesLayer);

            L.polyline(roadCoords, {
                color: isDelayed ? '#EF4444' : '#F59E0B',
                weight: 3.2,
                opacity: 0.95,
                interactive: false,
            }).addTo(routesLayer);

        } else if (mode === 'MULTI_MODAL') {
            const midLat = (lat1 + lat2) / 2 + Math.abs(lat1 - lat2) * 0.1;
            const midLng = (lng1 + lng2) / 2;
            pMid = [midLat, midLng];

            L.polyline([pOrig, pMid, pDest], {
                color: isDelayed ? '#EF4444' : '#0D9488',
                weight: 3.5,
                opacity: 0.9,
                dashArray: '12, 4, 4, 4',
                interactive: false,
            }).addTo(routesLayer);

        } else {
            const midLat = (lat1 + lat2) / 2 + Math.abs(lat1 - lat2) * 0.08;
            const midLng = (lng1 + lng2) / 2;
            pMid = [midLat, midLng];

            L.polyline([pOrig, pMid, pDest], {
                color: isDelayed ? '#EF4444' : '#0284C7',
                weight: isDelayed ? 4 : 3,
                opacity: 0.85,
                dashArray: '8, 6',
                interactive: false,
            }).addTo(routesLayer);
        }

        const origFlag = getCountryFlag(s.origin.country);
        const destFlag = getCountryFlag(s.destination.country);
        const oceanBasin = getOceanBasin(pMid[0], pMid[1]);

        const origTemp = Math.round(28 - Math.abs(lat1) * 0.22);
        const destTemp = Math.round(26 - Math.abs(lat2) * 0.22);
        const inTransitTemp = Math.round(27 - Math.abs(pMid[0]) * 0.28);
        const inTransitWave = isDelayed ? 2.4 : 1.1;
        const inTransitWind = isDelayed ? 22 : 12;

        // Fleet Marker at Midpoint
        const mFleet = L.marker(pMid, { icon: createFleetIcon(mode, carrier, s.vehicle_identifier, isDelayed), zIndexOffset: 1000 }).addTo(routesLayer);

        const modeIconHeader = mode === 'AIR' ? '✈️' : (mode === 'ROAD' ? '🚛' : (mode === 'MULTI_MODAL' ? '🔄' : '🚢'));
        const modeBadgeHtml = mode === 'AIR'
            ? '<span class="rounded px-1.5 py-0.5 text-[9px] font-extrabold bg-purple-100 text-purple-800">✈️ AIR FREIGHT</span>'
            : (mode === 'ROAD'
                ? '<span class="rounded px-1.5 py-0.5 text-[9px] font-extrabold bg-amber-100 text-amber-800">🚛 HIGHWAY HAUL</span>'
                : '<span class="rounded px-1.5 py-0.5 text-[9px] font-extrabold bg-sky-100 text-sky-800">🚢 OCEAN FREIGHT</span>');

        let middleTelemetryHtml = '';
        if (mode === 'AIR') {
            middleTelemetryHtml = `
                <div class="rounded-lg bg-purple-50/80 p-1.5 border border-purple-100 text-purple-900 space-y-0.5">
                    <div class="flex items-center justify-between font-bold text-[10px]">
                        <span>✈️ Koridor Udara FL350</span>
                        <span>${inTransitTemp}°C</span>
                    </div>
                    <div class="flex items-center justify-between text-[10px] text-slate-600">
                        <span>Jetstream: <strong>${isDelayed ? '45 kts' : '28 kts'}</strong> · Runway: <strong>10 km</strong></span>
                        <span class="${isDelayed ? 'text-red-600 font-bold' : 'text-emerald-600 font-bold'}">${isDelayed ? 'Turbulensi Sedang' : 'Smooth (Aman)'}</span>
                    </div>
                </div>
            `;
        } else if (mode === 'ROAD') {
            middleTelemetryHtml = `
                <div class="rounded-lg bg-amber-50/80 p-1.5 border border-amber-100 text-amber-900 space-y-0.5">
                    <div class="flex items-center justify-between font-bold text-[10px]">
                        <span>🚛 Jalur Tol & Jalan Raya Logistik</span>
                        <span>${inTransitTemp}°C</span>
                    </div>
                    <div class="flex items-center justify-between text-[10px] text-slate-600">
                        <span>Visibilitas: <strong>9.5 km</strong> · Angin: <strong>Aman</strong></span>
                        <span class="${isDelayed ? 'text-red-600 font-bold' : 'text-emerald-600 font-bold'}">${isDelayed ? 'Aspal Basah Licin' : 'Aspal Kering Optimal'}</span>
                    </div>
                </div>
            `;
        } else {
            middleTelemetryHtml = `
                <div class="rounded-lg bg-sky-50/80 p-1.5 border border-sky-100 text-sky-900 space-y-0.5">
                    <div class="flex items-center justify-between font-bold text-[10px]">
                        <span>🌊 ${oceanBasin} (Laut Lepas)</span>
                        <span>${inTransitTemp}°C</span>
                    </div>
                    <div class="flex items-center justify-between text-[10px] text-slate-600">
                        <span>Ombak: <strong>${inTransitWave}m</strong> · Angin: <strong>${inTransitWind} kts</strong></span>
                        <span class="${isDelayed ? 'text-red-600 font-bold' : 'text-emerald-600 font-bold'}">${isDelayed ? 'Sea State 5 (Tinggi)' : 'Sea State 2 (Tenang)'}</span>
                    </div>
                </div>
            `;
        }

        const popupHtml = `
            <div class="text-xs space-y-2 p-1 min-w-[290px]">
                <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                    <div class="flex items-center gap-1.5">
                        ${modeBadgeHtml}
                        <div>
                            <span class="font-bold text-slate-800 text-xs">${carrier}</span>
                            <p class="text-[10px] text-slate-400">Tiket #${s.shipment_number} · <strong>${vehicleId}</strong></p>
                        </div>
                    </div>
                    <span class="rounded-full px-2 py-0.5 text-[9px] font-bold ${isDelayed ? 'bg-red-100 text-red-700 border border-red-200' : 'bg-emerald-100 text-emerald-700 border border-emerald-200'}">
                        ${isDelayed ? '⚠️ DELAY' : '✓ ON SCHEDULE'}
                    </span>
                </div>

                <div class="rounded-lg ${cat.badge} px-2 py-1 text-[10px] font-bold flex items-center gap-1">
                    <span>${cat.icon}</span>
                    <span>${cat.label}</span>
                </div>

                <div class="rounded-xl bg-slate-50 border border-slate-100 p-2 space-y-1.5 text-[11px]">
                    <div class="font-bold text-slate-700 flex items-center justify-between text-[10px] uppercase tracking-wider text-sky-800 border-b border-slate-200/60 pb-1">
                        <span>🌦️ Cuaca Pengiriman Antar-Negara</span>
                        <span class="text-[9px] font-mono text-cyan-600 font-bold">IN-TRANSIT</span>
                    </div>
                    <div class="space-y-1 text-slate-600">
                        <div class="flex items-center justify-between">
                            <span>${mode === 'AIR' ? '🛫' : (mode === 'ROAD' ? '🏭' : '⚓')} Asal: <strong>${origFlag} ${s.origin.country}</strong> (${s.origin.city})</span>
                            <span class="font-bold text-slate-800">${origTemp}°C</span>
                        </div>
                        ${middleTelemetryHtml}
                        <div class="flex items-center justify-between">
                            <span>${mode === 'AIR' ? '🛬' : (mode === 'ROAD' ? '🏁' : '⚓')} Tujuan: <strong>${destFlag} ${s.destination.country}</strong> (${s.destination.city})</span>
                            <span class="font-bold text-slate-800">${destTemp}°C</span>
                        </div>
                    </div>
                </div>

                <div class="pt-1 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <a href="/weather" class="text-slate-400 hover:text-slate-700 text-[10px]">Cek Pusat Cuaca ↗</a>
                    <a href="/shipments/${s.id}" class="text-sky-600 font-bold hover:underline">Detail Pengiriman &rarr;</a>
                </div>
            </div>
        `;

        mFleet.bindPopup(popupHtml);
    });

    // Update list cards below map
    const listEl = document.getElementById('tracking-list');
    if (listEl) {
        if (shipmentsToRender.length === 0) {
            listEl.innerHTML = `
                <div class="col-span-full py-12 text-center rounded-2xl bg-slate-50 border border-dashed border-slate-200 space-y-2">
                    <span class="text-2xl">🌐</span>
                    <p class="text-xs font-semibold text-slate-700">Tidak ada pengiriman kargo yang cocok dengan filter aktif.</p>
                    <p class="text-[11px] text-slate-400">Klik tombol "Reset" di atas untuk melihat seluruh pengiriman kargo dalam perjalanan.</p>
                </div>
            `;
        } else {
            listEl.innerHTML = shipmentsToRender.map(s => {
                const origFlag = getCountryFlag(s.origin.country);
                const destFlag = getCountryFlag(s.destination.country);
                const isDelayed = Boolean(s.is_delayed);
                const mode = (s.transport_mode || 'SEA').toUpperCase();
                const modeIcon = mode === 'AIR' ? '✈️' : (mode === 'ROAD' ? '🚛' : (mode === 'MULTI_MODAL' ? '🔄' : '🚢'));
                const modePill = mode === 'AIR'
                    ? '<span class="rounded px-1.5 py-0.5 text-[9px] font-bold bg-purple-100 text-purple-800">✈️ AIR</span>'
                    : (mode === 'ROAD'
                        ? '<span class="rounded px-1.5 py-0.5 text-[9px] font-bold bg-amber-100 text-amber-800">🚛 ROAD</span>'
                        : '<span class="rounded px-1.5 py-0.5 text-[9px] font-bold bg-sky-100 text-sky-800">🚢 SEA</span>');

                const corridorSummary = mode === 'AIR'
                    ? `✈️ <strong>Udara FL350</strong>`
                    : (mode === 'ROAD' ? `🚛 <strong>Tol Darat</strong>` : `🌊 <strong>Laut Lepas</strong>`);

                const weatherMetric = mode === 'AIR'
                    ? (isDelayed ? 'Turbulensi Sedang' : 'Udara Smooth')
                    : (mode === 'ROAD' ? (isDelayed ? 'Aspal Basah' : 'Aspal Kering') : `Ombak ~${isDelayed ? 2.4 : 1.1}m`);

                return `
                    <a href="/shipments/${s.id}" class="block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-sky-400 hover:shadow-md">
                        <div class="mb-2 flex items-center justify-between">
                            <div class="flex items-center gap-1.5">
                                ${modePill}
                                <span class="font-bold text-slate-800 text-xs">${s.shipment_number}</span>
                            </div>
                            ${statusBadge(s.current_status)}
                        </div>
                        <p class="text-xs font-bold text-slate-700 flex items-center gap-1.5">
                            <span class="h-2 w-2 rounded-full ${isDelayed ? 'bg-red-500' : 'bg-emerald-500'}"></span>
                            <span>${origFlag} ${s.origin.city}</span>
                            <span class="text-slate-400">➔</span>
                            <span>${destFlag} ${s.destination.city}</span>
                        </p>
                        <p class="mt-1 text-[11px] text-slate-500 font-medium truncate">${modeIcon} ${s.vehicle_identifier || s.carrier.name} • ${s.customer.name}</p>

                        <!-- In-Transit Weather Bar on Card -->
                        <div class="mt-2.5 rounded-xl bg-slate-50 p-2 border border-slate-100 flex items-center justify-between text-[10px] text-slate-600">
                            <div class="flex items-center gap-1 truncate">
                                <span>🌦️</span>
                                <span class="truncate"><strong>${origFlag} ${s.origin.country}</strong> ➔ ${corridorSummary} ➔ <strong>${destFlag} ${s.destination.country}</strong></span>
                            </div>
                            <span class="font-bold shrink-0 ml-1.5 ${isDelayed ? 'text-red-600' : 'text-sky-700'}">${weatherMetric}</span>
                        </div>

                        ${isDelayed ? `<p class="mt-2 text-xs font-semibold text-red-600 flex items-center gap-1"><span>⚠️</span> Delayed (${s.delay_severity || 'HIGH'} severity)</p>` : `<p class="mt-2 text-xs font-medium text-emerald-600">✓ On schedule (Cuaca Aman)</p>`}
                    </a>
                `;
            }).join('');
        }
    }

    // Update heading count
    const headingEl = document.getElementById('tracking-list-heading');
    if (headingEl) {
        const base = role === 'customer' ? 'My Active Shipments in Transit' : 'In-Transit Multi-Modal Shipments Across the Globe';
        headingEl.textContent = `${base} (${shipmentsToRender.length})`;
    }
}

window.applyCombinedTrackingFilters = function() {
    let filtered = allShipments;
    if (currentModeFilter !== 'ALL') {
        filtered = filtered.filter(s => (s.transport_mode || 'SEA').toUpperCase() === currentModeFilter);
    }
    if (currentFilter === 'ON_TIME') {
        filtered = filtered.filter(s => !s.is_delayed);
    } else if (currentFilter === 'DELAYED') {
        filtered = filtered.filter(s => s.is_delayed);
    }

    if (currentCountryFilter !== 'ALL') {
        filtered = filtered.filter(s => 
            (s.origin?.country && s.origin.country.toLowerCase().includes(currentCountryFilter.toLowerCase())) ||
            (s.destination?.country && s.destination.country.toLowerCase().includes(currentCountryFilter.toLowerCase()))
        );
    }

    renderRoutesAndShipments(filtered);
};

window.setTrackingFilter = function(type) {
    if (type === 'ALL') {
        currentFilter = 'ALL';
    } else {
        currentFilter = (currentFilter === type) ? 'ALL' : type;
    }
    updateFilterButtonsUI();
    window.applyCombinedTrackingFilters();
};

window.setTrackingMode = function(mode) {
    currentModeFilter = mode;
    updateFilterButtonsUI();
    window.applyCombinedTrackingFilters();
};

window.setTrackingCountry = function(country) {
    currentCountryFilter = country;
    window.applyCombinedTrackingFilters();
};

window.togglePortsLayer = function() {
    isPortsVisible = !isPortsVisible;
    const btn = document.getElementById('btn-toggle-ports');
    const lbl = document.getElementById('label-ports');

    if (isPortsVisible) {
        if (!map.hasLayer(portsLayer)) map.addLayer(portsLayer);
        if (btn) btn.className = 'filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold transition-all shadow-xs cursor-pointer bg-[#0F1E36] text-sky-300 border border-sky-700/50 hover:bg-sky-950 active:scale-95 ring-1 ring-sky-400/40';
        if (lbl) lbl.textContent = `${totalPortsCount} Hub Dunia (Aktif)`;
    } else {
        if (map.hasLayer(portsLayer)) map.removeLayer(portsLayer);
        if (btn) btn.className = 'filter-btn inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-medium transition-all shadow-xs cursor-pointer bg-slate-100 text-slate-500 border border-slate-300 hover:bg-slate-200 active:scale-95 line-through opacity-75';
        if (lbl) lbl.textContent = `${totalPortsCount} Hub Dunia (Disembunyikan)`;
    }
};

window.resetTrackingMap = function() {
    if (map) {
        map.setView([20, 15], 2);
    }
    if (!isPortsVisible) {
        window.togglePortsLayer();
    }
    currentCountryFilter = 'ALL';
    currentModeFilter = 'ALL';
    const cSel = document.getElementById('tracking-country-filter');
    if (cSel) cSel.value = 'ALL';
    window.setTrackingFilter('ALL');
};

(async () => {
    try {
        const res = await CargoTraceApi.get('/shipments', { status: 'IN_TRANSIT', per_page: 50, sort_by: 'expected_arrival', sort_dir: 'asc' });
        let shipments = res.data || [];

        // Fallback default world routes if no in-transit shipment
        if (shipments.length === 0) {
            const yr = new Date().getFullYear();
            shipments = [
                {
                    id: 1,
                    shipment_number: `SHP-${yr}-001284`,
                    is_delayed: true,
                    delay_severity: "HIGH",
                    current_status: "IN_TRANSIT",
                    cargo_type: "Precision Machinery & Sensors",
                    carrier: { name: "FastShip Pacific", code: "FASTSHIP" },
                    customer: { name: "Tokyo Global Corp" },
                    origin: { name: "Port of Tokyo Gateway", code: "JPTYO", city: "Tokyo", country: "Japan", latitude: 35.6197, longitude: 139.7788 },
                    destination: { name: "Port of Los Angeles", code: "USLAX", city: "Los Angeles, CA", country: "United States", latitude: 33.7432, longitude: -118.2673 }
                },
                {
                    id: 2,
                    shipment_number: `SHP-${yr}-00123`,
                    is_delayed: false,
                    current_status: "IN_TRANSIT",
                    cargo_type: "Consumer Electronics & Displays",
                    carrier: { name: "CargoPro Ocean", code: "CARGOPRO" },
                    customer: { name: "Euro Tech BV" },
                    origin: { name: "Port of Shanghai", code: "CNSHA", city: "Shanghai", country: "China", latitude: 31.2304, longitude: 121.4737 },
                    destination: { name: "Port of Rotterdam Main Hub", code: "NLRTM", city: "Rotterdam", country: "Netherlands", latitude: 51.9496, longitude: 4.1428 }
                },
                {
                    id: 3,
                    shipment_number: `SHP-${yr}-00122`,
                    is_delayed: false,
                    current_status: "IN_TRANSIT",
                    cargo_type: "Semiconductors & Wafers",
                    carrier: { name: "Logistics Partners", code: "LOGPARTNERS" },
                    customer: { name: "Global Industries" },
                    origin: { name: "Port of Singapore Maritime Hub", code: "SGSIN", city: "Singapore", country: "Singapore", latitude: 1.2644, longitude: 103.8200 },
                    destination: { name: "Port of New York & New Jersey", code: "USNYC", city: "New York, NY", country: "United States", latitude: 40.6722, longitude: -74.1287 }
                },
                {
                    id: 4,
                    shipment_number: `SHP-${yr}-001280`,
                    is_delayed: false,
                    current_status: "IN_TRANSIT",
                    cargo_type: "Retail Merchandising & Textiles",
                    carrier: { name: "CargoPro Asia", code: "CARGOPRO" },
                    customer: { name: "Emirates Retail LLC" },
                    origin: { name: "Tanjung Priok Port", code: "IDTPP", city: "Jakarta", country: "Indonesia", latitude: -6.1045, longitude: 106.8800 },
                    destination: { name: "Jebel Ali Port", code: "AEDXB", city: "Dubai", country: "United Arab Emirates", latitude: 25.0113, longitude: 55.0612 }
                },
                {
                    id: 5,
                    shipment_number: `SHP-${yr}-001275`,
                    is_delayed: false,
                    current_status: "IN_TRANSIT",
                    cargo_type: "Automotive Assemblies",
                    carrier: { name: "Logistics Partners", code: "LOGPARTNERS" },
                    customer: { name: "Alpha Manufacturing" },
                    origin: { name: "Port of Santos Logistics Hub", code: "BRSSZ", city: "Santos, SP", country: "Brazil", latitude: -23.9675, longitude: -46.3311 },
                    destination: { name: "Port of Antwerp-Bruges", code: "BEANR", city: "Antwerp", country: "Belgium", latitude: 51.2721, longitude: 4.3858 }
                },
                {
                    id: 6,
                    shipment_number: `SHP-${yr}-001272`,
                    is_delayed: false,
                    current_status: "IN_TRANSIT",
                    cargo_type: "Renewable Solar Tech",
                    carrier: { name: "FastShip Southern", code: "FASTSHIP" },
                    customer: { name: "Tata Power & Energy" },
                    origin: { name: "Port of Cape Town", code: "ZACPT", city: "Cape Town", country: "South Africa", latitude: -33.9188, longitude: 18.4233 },
                    destination: { name: "Jawaharlal Nehru Port", code: "INBOM", city: "Mumbai", country: "India", latitude: 18.9498, longitude: 72.9511 }
                }
            ];
        }

        allShipments = shipments;

        // Initialize World Map with full smooth dragging/panning enabled
        map = L.map('tracking-map', {
            zoomControl: true,
            attributionControl: false,
            dragging: true,
            tap: true,
            touchZoom: true,
            scrollWheelZoom: true,
            doubleClickZoom: true,
            boxZoom: true,
            keyboard: true,
            minZoom: 1,
            maxZoom: 18,
            worldCopyJump: false,
        }).setView([20, 15], 2);

        map.dragging.enable();
        setTimeout(() => { if (map) map.invalidateSize(); }, 200);
        window.addEventListener('resize', () => { if (map) map.invalidateSize(); });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(map);

        routesLayer = L.layerGroup().addTo(map);
        portsLayer = L.layerGroup().addTo(map);

        // 1. Plot all World Seaports from API
        try {
            const portsRes = await CargoTraceApi.get('/ports');
            if (portsRes && portsRes.ports) {
                totalPortsCount = portsRes.ports.length;
                const activePortCodes = new Set();
                shipments.forEach(s => {
                    if (s.origin?.code) activePortCodes.add(s.origin.code);
                    if (s.destination?.code) activePortCodes.add(s.destination.code);
                });

                portsRes.ports.forEach(p => {
                    if (!p.latitude || !p.longitude) return;
                    const lat = parseFloat(p.latitude);
                    const lng = parseFloat(p.longitude);
                    if (isNaN(lat) || isNaN(lng)) return;

                    const isActive = activePortCodes.has(p.code);
                    const icon = isActive ? createPortBadgeIcon(p.code) : createPortDotIcon(p.code);

                    const pMarker = L.marker([lat, lng], { icon: icon, zIndexOffset: isActive ? 500 : 0 }).addTo(portsLayer);
                    pMarker.bindPopup(`
                        <div class="text-xs p-1 space-y-1.5 min-w-[220px]">
                            <div class="flex items-center justify-between border-b border-slate-100 pb-1">
                                <strong class="text-sky-700 font-mono">⚓ ${p.code}</strong>
                                <span class="text-[10px] text-slate-400 uppercase font-bold">${p.continent}</span>
                            </div>
                            <h4 class="font-bold text-slate-900 text-xs">${p.name}</h4>
                            <p class="text-[11px] text-slate-500">${p.city}, ${p.country}</p>
                            <div class="rounded-lg bg-slate-50 p-2 text-[10px] text-slate-600 border border-slate-100 space-y-1">
                                <div>🌡️ Cuaca: <strong>${p.weather?.temperature_c ?? 26}°C • ${p.weather?.condition ?? "Calm"}</strong></div>
                                <div>💨 Angin: <strong>${p.weather?.wind_knots ?? 12} kts (${p.weather?.wind_direction ?? 'NE'})</strong></div>
                                <div>🌊 Ombak: <strong>${p.weather?.wave_height_m ?? 0.8}m</strong> · <span class="text-sky-700 font-bold">${p.weather?.sea_state ?? 'Sea State 2'}</span></div>
                            </div>
                            <div class="pt-1 flex items-center justify-between text-[11px]">
                                <a href="/weather" class="text-slate-400 hover:text-slate-700 underline text-[10px]">Cek Cuaca Maritim ↗</a>
                                <a href="/shipments?search=${p.code}" class="text-sky-600 font-bold text-[11px] hover:underline">Lihat Kargo &rarr;</a>
                            </div>
                        </div>
                    `);
                });
            }
        } catch (e) {
            console.error('Error plotting world ports:', e);
        }

        // Render initial view and counts
        updateFilterCounts();
        renderRoutesAndShipments(allShipments);
    } catch (err) {
        console.error("Tracking map error:", err);
        document.getElementById('tracking-list').innerHTML = `<p class="text-sm text-red-600">${err.message}</p>`;
    }
})();
</script>
@endpush

