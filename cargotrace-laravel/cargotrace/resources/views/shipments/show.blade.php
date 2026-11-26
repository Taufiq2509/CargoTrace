@extends('layouts.app')

@section('title', 'Shipment Detail — CargoTrace')
@section('page-title', 'Shipment Detail & Live Tracking')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<style>
    #map { height: 350px; border-radius: 1rem; background-color: #f8fafc; cursor: grab; }
    #map:active { cursor: grabbing; }
    .hub-marker-badge {
        display: inline-flex;
        align-items: center;
        gap: 3px;
        font-weight: 800;
        font-size: 10px;
        padding: 2.5px 7px;
        border-radius: 9999px;
        border: 1.5px solid;
        box-shadow: 0 2px 6px rgba(0,0,0,0.35);
        white-space: nowrap;
        cursor: pointer;
        transition: transform 0.2s ease;
    }
    .hub-marker-badge:hover { transform: scale(1.18); }
    .hub-port { background-color: #0F1E36; color: #38BDF8; border-color: #0284C7; }
    .hub-airport { background-color: #2E1065; color: #C084FC; border-color: #9333EA; }
    .hub-industrial { background-color: #451A03; color: #FBBF24; border-color: #D97706; }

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
    .fleet-marker:hover { transform: scale(1.18); }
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
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div class="flex items-center gap-3">
        <!-- Single Clean Back Button -->
        <a href="/shipments" onclick="if(window.history.length > 1 && document.referrer.includes(window.location.host)) { window.history.back(); return false; }"
           class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-bold text-slate-700 shadow-xs hover:bg-slate-100 hover:text-slate-900 hover:border-slate-300 transition-all cursor-pointer group shrink-0"
           title="Kembali ke Daftar Pengiriman">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 transform group-hover:-translate-x-0.5 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                <line x1="19" y1="12" x2="5" y2="12"></line>
                <polyline points="12 19 5 12 12 5"></polyline>
            </svg>
            <span>Kembali</span>
        </a>
        <div>
            <div class="flex items-center gap-2">
                <h1 id="shipment-title" class="text-2xl font-bold text-slate-900">Loading shipment...</h1>
                <span id="shipment-status-badge" class="hidden rounded-md px-2.5 py-0.5 text-xs font-bold uppercase"></span>
            </div>
            <p id="shipment-route" class="text-xs text-slate-500 mt-1"></p>
        </div>
    </div>
    <div id="status-actions" class="flex flex-wrap items-center gap-2"></div>
</div>

<!-- Delay Warning Alert (Dynamic) -->
<div id="delay-banner" class="mb-6 hidden rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-xs text-rose-800 shadow-xs"></div>

<div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
    <!-- Left Column: Map & Timeline & Manifest Items -->
    <div class="lg:col-span-2 space-y-6">
        <!-- Live Route Map -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-4 sm:p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <div class="flex items-center gap-2">
                    <span id="map-header-title" class="text-xs font-bold text-slate-800 uppercase tracking-wide">Live Route & Transit Map</span>
                    <span id="map-mode-badge" class="rounded bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-sky-800">Multi-Modal</span>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span id="map-hub-badge" class="inline-flex items-center gap-1 rounded bg-slate-900 px-2 py-0.5 font-bold text-sky-400">Hub UN/LOCODE</span>
                    <span id="map-vehicle-badge" class="inline-flex items-center gap-1 rounded bg-sky-50 px-2 py-0.5 font-medium text-sky-800">Fleet in Transit</span>
                </div>
            </div>
            <div id="map"></div>
            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                <span id="map-footer-label">© OpenStreetMap contributors · CargoTrace Multi-Modal Logistics Network</span>
                <span id="map-distance-info" class="font-medium text-slate-600"></span>
            </div>

            <!-- In-Transit Country & Voyage Weather Telemetry -->
            <div id="shipment-weather-container" class="mt-3 rounded-2xl bg-gradient-to-br from-slate-50 to-sky-50/50 border border-slate-200/80 p-4 space-y-3">
                <div class="flex items-center justify-between border-b border-slate-200/60 pb-2">
                    <div class="flex items-center gap-2">
                        <span id="weather-header-icon" class="flex h-7 w-7 items-center justify-center rounded-xl bg-cyan-100 text-cyan-800 text-sm font-bold">🌦️</span>
                        <div>
                            <h3 id="weather-header-title" class="font-bold text-xs text-slate-900 uppercase tracking-wider">Cuaca Pengiriman Dalam Perjalanan Antar-Negara</h3>
                            <p id="weather-header-desc" class="text-[10px] text-slate-500">Telemetri meteorologi rute logistik: Asal Negara ➔ Dalam Perjalanan ➔ Tujuan Negara</p>
                        </div>
                    </div>
                    <a href="/weather" class="text-[11px] font-bold text-cyan-700 hover:text-cyan-900 hover:underline shrink-0">
                        Buka Pusat Cuaca ↗
                    </a>
                </div>

                <div id="shipment-voyage-weather-grid" class="grid grid-cols-1 md:grid-cols-3 gap-2.5 text-xs">
                    <!-- Origin Country Weather Card -->
                    <div id="card-orig-weather" class="rounded-xl bg-white p-3 border border-slate-100 shadow-xs space-y-1">
                        <div class="flex items-center justify-between text-[10px] text-slate-400 font-bold uppercase">
                            <span id="orig-card-header-label">🛫 Negara Asal</span>
                            <span id="orig-code-badge" class="font-mono text-sky-700">--</span>
                        </div>
                        <p id="orig-country-name" class="font-bold text-slate-900 text-xs">Memuat asal...</p>
                        <div class="flex items-baseline justify-between pt-1">
                            <span id="orig-temp-c" class="text-lg font-black text-slate-800">--°C</span>
                            <span id="orig-condition" class="text-[11px] text-slate-600 font-medium">--</span>
                        </div>
                        <p id="orig-sea-info" class="text-[10px] text-slate-500">💨 Angin: -- kts</p>
                    </div>

                    <!-- In-Transit Ocean/Air/Road Corridor Weather Card -->
                    <div id="card-transit-weather" class="rounded-xl bg-sky-900 text-white p-3 border border-sky-800 shadow-xs space-y-1 relative overflow-hidden transition-colors">
                        <div class="flex items-center justify-between text-[10px] text-sky-300 font-bold uppercase">
                            <span id="transit-card-title">🚢 Dalam Perjalanan</span>
                            <span id="transit-risk-badge" class="rounded bg-sky-500/30 px-1.5 py-0.2 text-[9px] text-sky-200">NORMAL</span>
                        </div>
                        <p id="transit-basin-name" class="font-bold text-white text-xs truncate">Koridor Transit</p>
                        <div class="flex items-baseline justify-between pt-1">
                            <span id="transit-temp-c" class="text-lg font-black text-sky-100">--°C</span>
                            <span id="transit-sea-state" class="text-[10px] text-sky-300 font-medium">Kondisi Stabil</span>
                        </div>
                        <p id="transit-waves-info" class="text-[10px] text-sky-200">Kondisi rute transportasi...</p>
                    </div>

                    <!-- Destination Country Weather Card -->
                    <div id="card-dest-weather" class="rounded-xl bg-white p-3 border border-slate-100 shadow-xs space-y-1">
                        <div class="flex items-center justify-between text-[10px] text-slate-400 font-bold uppercase">
                            <span id="dest-card-header-label">🛬 Negara Tujuan</span>
                            <span id="dest-code-badge" class="font-mono text-sky-700">--</span>
                        </div>
                        <p id="dest-country-name" class="font-bold text-slate-900 text-xs">Memuat tujuan...</p>
                        <div class="flex items-baseline justify-between pt-1">
                            <span id="dest-temp-c" class="text-lg font-black text-slate-800">--°C</span>
                            <span id="dest-condition" class="text-[11px] text-slate-600 font-medium">--</span>
                        </div>
                        <p id="dest-sea-info" class="text-[10px] text-slate-500">💨 Angin: -- kts</p>
                    </div>
                </div>

                <!-- Advisory Banner -->
                <div id="shipment-weather-advisory" class="rounded-xl bg-white p-2.5 border border-slate-100 text-[11px] text-slate-600 flex items-center justify-between">
                    <span id="shipment-weather-summary">Memuat telemetri cuaca rute logistik kargo...</span>
                    <span id="shipment-weather-status-pill" class="rounded-full bg-emerald-100 text-emerald-800 px-2 py-0.5 text-[9px] font-bold">RUTE AMAN</span>
                </div>
            </div>
        </div>

        <!-- Cargo Manifest Items (Slide 11: shipment_items) -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-3">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <div>
                    <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide">
                        Cargo Manifest & Items (<code class="text-cyan-700 font-mono">shipment_items</code>)
                    </h2>
                    <p class="text-[11px] text-slate-500">Rincian komoditas barang kargo di dalam kontainer pengiriman.</p>
                </div>
                <span id="items-count-badge" class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[10px] font-bold text-slate-700">0 Items</span>
            </div>
            <div id="shipment-items-container" class="overflow-x-auto">
                <p class="text-xs text-slate-400 py-3 text-center">Loading cargo items...</p>
            </div>
        </div>

        <!-- Tracking Timeline -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide">Tracking Events & Timeline</h2>
                <span class="text-[11px] text-slate-400">Diurutkan kronologis (terbaru di atas)</span>
            </div>
            
            <ol id="timeline" class="space-y-4 relative border-l border-slate-200 ml-3 pl-4"></ol>

            <!-- Operator/Admin Add Tracking Event Form -->
            <div id="add-event-form-wrap" class="mt-6 hidden border-t border-slate-100 pt-4">
                <h3 class="mb-2 text-xs font-bold uppercase tracking-wider text-slate-700">Add Tracking Event</h3>
                <form id="add-event-form" class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 text-xs">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Waktu Event *</label>
                        <input name="event_time" type="datetime-local" required
                               class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-cyan-500">
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Lokasi / Pelabuhan</label>
                        <select name="location_id" id="event-location"
                                class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-cyan-500">
                            <option value="">No specific location</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Deskripsi Singkat</label>
                        <input name="description" placeholder="e.g. Vessel berthed at terminal"
                               class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-cyan-500">
                    </div>
                    <div class="sm:col-span-3 flex justify-end">
                        <button type="submit" class="rounded-xl bg-[#0F1E36] px-4 py-2 text-xs font-bold text-white hover:bg-sky-900 transition-colors shadow-sm cursor-pointer">
                            + Add Event
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Right Column: Shipment Specifications & Exceptions -->
    <div class="space-y-6">
        <!-- AI Shipment Health & Risk Assessment Card -->
        <div class="rounded-2xl bg-gradient-to-br from-[#0B1727] via-[#0F2E52] to-[#0A3D62] p-5 text-white shadow-md border border-cyan-500/30 space-y-3.5">
            <div class="flex items-center justify-between border-b border-cyan-500/20 pb-2.5">
                <div class="flex items-center gap-1.5">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-cyan-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-cyan-400"></span>
                    </span>
                    <span class="text-xs font-black uppercase tracking-wider text-cyan-300">CargoTrace AI Copilot</span>
                </div>
                <span id="ai-health-grade-badge" class="rounded-md bg-emerald-500/20 px-2 py-0.5 text-[10px] font-black text-emerald-300 border border-emerald-400/30 uppercase">
                    OPTIMAL
                </span>
            </div>

            <!-- Health Score Gauge -->
            <div class="flex items-baseline justify-between">
                <div>
                    <p class="text-[10px] font-bold text-cyan-200/80 uppercase">Indeks Kesehatan Kargo</p>
                    <div class="flex items-baseline gap-1 mt-0.5">
                        <span id="ai-health-score" class="text-3xl font-black text-cyan-300">95</span>
                        <span class="text-xs text-slate-400 font-mono">/ 100</span>
                    </div>
                </div>
                <div class="text-right">
                    <span class="text-[10px] text-slate-400 uppercase font-mono">AI SLA Reliability</span>
                    <p id="ai-health-route-text" class="text-xs font-bold text-slate-200 mt-0.5 truncate max-w-[150px]"></p>
                </div>
            </div>

            <!-- Health Progress Bar -->
            <div class="w-full bg-slate-800 rounded-full h-1.5 overflow-hidden">
                <div id="ai-health-bar" class="bg-gradient-to-r from-cyan-400 to-emerald-400 h-1.5 rounded-full transition-all duration-1000" style="width: 95%"></div>
            </div>

            <!-- Executive Brief -->
            <p id="ai-health-brief" class="text-xs text-slate-200 leading-relaxed bg-slate-900/60 p-3 rounded-xl border border-white/5">
                Mengevaluasi telemetri pergerakan kapal dan kestabilan rute maritim...
            </p>

            <!-- Risk Factors or Green Points -->
            <div class="space-y-1.5 pt-1">
                <span class="text-[10px] font-bold text-cyan-300 uppercase tracking-wider">Faktor Evaluasi AI:</span>
                <ul id="ai-health-factors" class="text-[11px] text-slate-300 space-y-1 list-disc list-inside">
                    <!-- Populated by JS -->
                </ul>
            </div>
        </div>

        <!-- Shipment Details Card -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-3">
            <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
                Shipment Specifications
            </h2>
            <dl id="shipment-details" class="space-y-2.5 text-xs divide-y divide-slate-100"></dl>
        </div>

        <!-- Exceptions & Incidents Card -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <h2 class="text-xs font-bold text-slate-800 uppercase tracking-wide">
                    Exceptions & Disruptions
                </h2>
                <span id="exceptions-count" class="rounded-full bg-slate-100 px-2 py-0.5 text-[10px] font-bold text-slate-600">0</span>
            </div>

            <div id="exceptions-list" class="space-y-2.5"></div>

            <!-- Report Exception Form (Admin / Operator) -->
            <div id="add-exception-form-wrap" class="mt-4 hidden border-t border-slate-100 pt-4">
                <h3 class="mb-2 text-xs font-bold uppercase tracking-wider text-rose-700">Report Operational Exception</h3>
                <form id="add-exception-form" class="space-y-2.5 text-xs">
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Tipe Exception *</label>
                        <select name="type" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-cyan-500">
                            <option value="CUSTOMS_HOLD">CUSTOMS_HOLD (Penahanan Bea Cukai)</option>
                            <option value="WEATHER_DELAY">WEATHER_DELAY (Cuaca Buruk / Badai)</option>
                            <option value="PORT_CONGESTION">PORT_CONGESTION (Kepadatan Dermaga Pelabuhan)</option>
                            <option value="DAMAGED">DAMAGED (Kerusakan Fisik Kontainer)</option>
                            <option value="MISROUTED">MISROUTED (Salah Jalur Pengiriman)</option>
                            <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE (Masalah Dokumen Bill of Lading)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Tingkat Keparahan (Severity) *</label>
                        <select name="severity" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-cyan-500">
                            <option value="LOW">LOW</option>
                            <option value="MEDIUM">MEDIUM</option>
                            <option value="HIGH">HIGH</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Keterangan Tambahan</label>
                        <textarea name="description" rows="2" placeholder="Catatan inspeksi atau detail penyebab..."
                                  class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:outline-none focus:border-cyan-500"></textarea>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-rose-600 px-4 py-2 text-xs font-bold text-white hover:bg-rose-700 transition-colors shadow-sm cursor-pointer">
                        Submit Exception Report
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const pathParts = window.location.pathname.split('/');
const shipmentId = pathParts[pathParts.length - 1];
const user = CargoTraceApi.getUser();
const canManage = user && ['admin', 'operator'].includes(user.role);

const STATUS_FLOW = {
    CREATED: ['BOOKED', 'CANCELLED'],
    BOOKED: ['PICKED_UP', 'CANCELLED'],
    PICKED_UP: ['IN_TRANSIT', 'CANCELLED'],
    IN_TRANSIT: ['DELIVERED', 'CANCELLED'],
    DELIVERED: [], CANCELLED: [],
};

function fmt(dt) { return dt ? new Date(dt).toLocaleString('id-ID', { dateStyle: 'medium', timeStyle: 'short' }) : '—'; }

let map, originMarker, destMarker, routeLine, vesselMarker;

function initMap(origin, destination, shipment) {
    const lat1 = parseFloat(origin.latitude) || 20;
    const lng1 = parseFloat(origin.longitude) || 0;
    const lat2 = parseFloat(destination.latitude) || 20;
    const lng2 = parseFloat(destination.longitude) || 0;

    map = L.map('map', {
        attributionControl: false,
        dragging: true,
        tap: true,
        touchZoom: true,
        scrollWheelZoom: true,
        doubleClickZoom: true,
        boxZoom: true,
        keyboard: true,
    }).setView([lat1, lng1], 3);

    map.dragging.enable();
    setTimeout(() => { if (map) map.invalidateSize(); }, 200);
    window.addEventListener('resize', () => { if (map) map.invalidateSize(); });

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(map);

    const mode = (shipment?.transport_mode || 'SEA').toUpperCase();
    const isDelayed = Boolean(shipment?.is_delayed);
    const carrierName = shipment?.carrier?.name || 'Carrier Partner';
    const vehicleId = shipment?.vehicle_identifier || (mode === 'AIR' ? 'Boeing 777F Air Cargo' : (mode === 'ROAD' ? 'Scania R500 Truck' : 'MV Container Vessel'));

    // Customize Map Header & Badges
    const mapHeaderTitle = document.getElementById('map-header-title');
    const mapModeBadge = document.getElementById('map-mode-badge');
    const mapHubBadge = document.getElementById('map-hub-badge');
    const mapVehicleBadge = document.getElementById('map-vehicle-badge');
    const mapFooterLabel = document.getElementById('map-footer-label');

    if (mode === 'AIR') {
        if (mapHeaderTitle) mapHeaderTitle.textContent = 'Live Air Flight Corridor & Logistics Map';
        if (mapModeBadge) {
            mapModeBadge.textContent = '✈️ Air Freight';
            mapModeBadge.className = 'rounded bg-purple-100 px-2 py-0.5 text-[10px] font-bold text-purple-800';
        }
        if (mapHubBadge) {
            mapHubBadge.innerHTML = '🛫 Airport Hub';
            mapHubBadge.className = 'inline-flex items-center gap-1 rounded bg-purple-950 px-2 py-0.5 font-bold text-purple-300';
        }
        if (mapVehicleBadge) {
            mapVehicleBadge.innerHTML = '✈️ Aircraft in Flight';
            mapVehicleBadge.className = 'inline-flex items-center gap-1 rounded bg-purple-50 px-2 py-0.5 font-medium text-purple-800';
        }
        if (mapFooterLabel) mapFooterLabel.textContent = '© OpenStreetMap contributors · Air Cargo International Flight Corridor';
    } else if (mode === 'ROAD') {
        if (mapHeaderTitle) mapHeaderTitle.textContent = 'Live Highway Haul & Trucking Corridor Map';
        if (mapModeBadge) {
            mapModeBadge.textContent = '🚛 Highway Haul';
            mapModeBadge.className = 'rounded bg-amber-100 px-2 py-0.5 text-[10px] font-bold text-amber-800';
        }
        if (mapHubBadge) {
            mapHubBadge.innerHTML = '🏭 Factory / Depot';
            mapHubBadge.className = 'inline-flex items-center gap-1 rounded bg-amber-950 px-2 py-0.5 font-bold text-amber-300';
        }
        if (mapVehicleBadge) {
            mapVehicleBadge.innerHTML = '🚛 Truck in Transit';
            mapVehicleBadge.className = 'inline-flex items-center gap-1 rounded bg-amber-50 px-2 py-0.5 font-medium text-amber-800';
        }
        if (mapFooterLabel) mapFooterLabel.textContent = '© OpenStreetMap contributors · Highway & Expressway Logistics Network';
    } else {
        if (mapHeaderTitle) mapHeaderTitle.textContent = 'Live Oceanic Route & Port Map';
        if (mapModeBadge) {
            mapModeBadge.textContent = '🚢 Ocean Freight';
            mapModeBadge.className = 'rounded bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-sky-800';
        }
        if (mapHubBadge) {
            mapHubBadge.innerHTML = '⚓ UN/LOCODE Port';
            mapHubBadge.className = 'inline-flex items-center gap-1 rounded bg-slate-900 px-2 py-0.5 font-bold text-sky-400';
        }
        if (mapVehicleBadge) {
            mapVehicleBadge.innerHTML = '🚢 Vessel in Transit';
            mapVehicleBadge.className = 'inline-flex items-center gap-1 rounded bg-sky-50 px-2 py-0.5 font-medium text-sky-800';
        }
        if (mapFooterLabel) mapFooterLabel.textContent = '© OpenStreetMap contributors · Port-to-Port Global Maritime Logistics';
    }

    const createHubIcon = (code, type, mode) => {
        let badgeClass = 'hub-port';
        let iconSymbol = '⚓';
        if (mode === 'AIR' || type === 'airport') {
            badgeClass = 'hub-airport';
            iconSymbol = '🛫';
        } else if (mode === 'ROAD' || type === 'industrial_hub' || type === 'warehouse') {
            badgeClass = 'hub-industrial';
            iconSymbol = '🏭';
        }
        return L.divIcon({
            className: '',
            html: `<div class="hub-marker-badge ${badgeClass}">${iconSymbol} ${code}</div>`,
            iconSize: [64, 22],
            iconAnchor: [32, 11]
        });
    };

    const createFleetIcon = (mode, carrierName, vehicleIdentifier, isDelayed) => {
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

    const bounds = [];
    const origCode = origin.code || 'HUB';
    const destCode = destination.code || 'HUB';

    if (!isNaN(lat1) && !isNaN(lng1)) {
        const hubLabel = mode === 'AIR' ? 'Bandara Asal' : (mode === 'ROAD' ? 'Pabrik / Depo Asal' : 'Pelabuhan Asal');
        const hubIcon = mode === 'AIR' ? '🛫' : (mode === 'ROAD' ? '🏭' : '⚓');
        originMarker = L.marker([lat1, lng1], { icon: createHubIcon(origCode, origin.type, mode) })
            .addTo(map)
            .bindPopup(`${hubIcon} <b>${hubLabel}:</b> [${origCode}] ${origin.name} (${origin.city})`);
        bounds.push([lat1, lng1]);
    }

    if (!isNaN(lat2) && !isNaN(lng2)) {
        const hubLabel = mode === 'AIR' ? 'Bandara Tujuan' : (mode === 'ROAD' ? 'Pabrik / Depo Tujuan' : 'Pelabuhan Tujuan');
        const hubIcon = mode === 'AIR' ? '🛬' : (mode === 'ROAD' ? '🏁' : '⚓');
        destMarker = L.marker([lat2, lng2], { icon: createHubIcon(destCode, destination.type, mode) })
            .addTo(map)
            .bindPopup(`${hubIcon} <b>${hubLabel}:</b> [${destCode}] ${destination.name} (${destination.city})`);
        bounds.push([lat2, lng2]);
    }

    if (bounds.length === 2) {
        let midCoord;
        let routePaths = [];

        // Trajectory calculation based on transport mode
        if (mode === 'AIR') {
            // High-Altitude Flight Corridor Arc (Elevated arc to symbolize aviation flight corridor)
            const deltaLat = Math.abs(lat1 - lat2);
            const arcElev = Math.min(22, Math.max(7, deltaLat * 0.2 + 8));
            const midLat = (lat1 + lat2) / 2 + arcElev;
            const midLng = (lng1 + lng2) / 2;
            midCoord = [midLat, midLng];

            const q1Lat = (lat1 * 0.65 + midLat * 0.35) + 1.8;
            const q1Lng = (lng1 * 0.65 + midLng * 0.35);
            const q2Lat = (midLat * 0.35 + lat2 * 0.65) + 1.8;
            const q2Lng = (midLng * 0.35 + lng2 * 0.65);
            const flightArcCoords = [bounds[0], [q1Lat, q1Lng], midCoord, [q2Lat, q2Lng], bounds[1]];

            // Polyline 1: Air Corridor Translucent Glow
            L.polyline(flightArcCoords, {
                color: isDelayed ? '#FDA4AF' : '#DDD6FE',
                weight: 7,
                opacity: 0.35,
                interactive: false
            }).addTo(map);

            // Polyline 2: High-Speed Flight Dashed Path
            routeLine = L.polyline(flightArcCoords, {
                color: isDelayed ? '#E11D48' : '#7C3AED',
                weight: 2.8,
                opacity: 0.95,
                dashArray: '4 8',
                interactive: false
            }).addTo(map);

        } else if (mode === 'ROAD') {
            // Highway Expressway Overland Route (Solid line with dark asphalt base)
            const roadOffset = ((lat1 * 2 + lng1 * 5) % 4 - 1.5) * 0.6;
            const midLat = (lat1 + lat2) / 2 + roadOffset;
            const midLng = (lng1 + lng2) / 2;
            midCoord = [midLat, midLng];
            const roadCoords = [bounds[0], midCoord, bounds[1]];

            // Polyline 1: Dark Asphalt Highway Base
            L.polyline(roadCoords, {
                color: isDelayed ? '#7F1D1D' : '#78350F',
                weight: 5.5,
                opacity: 0.45,
                interactive: false
            }).addTo(map);

            // Polyline 2: Solid Warm Amber Highway Surface Line
            routeLine = L.polyline(roadCoords, {
                color: isDelayed ? '#EF4444' : '#F59E0B',
                weight: 3.2,
                opacity: 0.95,
                interactive: false
            }).addTo(map);

        } else {
            // Oceanic Nautical Curved Sea Lane
            const midLat = (bounds[0][0] + bounds[1][0]) / 2 + Math.abs(bounds[0][1] - bounds[1][1]) * 0.05;
            const midLng = (bounds[0][1] + bounds[1][1]) / 2;
            midCoord = [midLat, midLng];

            routeLine = L.polyline([bounds[0], midCoord, bounds[1]], {
                color: isDelayed ? '#EF4444' : '#0284C7',
                weight: 3.5,
                opacity: 0.85,
                dashArray: '6 6',
                interactive: false
            }).addTo(map);
        }

        const modeBadgeHtml = mode === 'AIR'
            ? '<span class="rounded px-1.5 py-0.5 text-[9px] font-extrabold bg-purple-100 text-purple-800">✈️ AIR FREIGHT</span>'
            : (mode === 'ROAD'
                ? '<span class="rounded px-1.5 py-0.5 text-[9px] font-extrabold bg-amber-100 text-amber-800">🚛 HIGHWAY HAUL</span>'
                : '<span class="rounded px-1.5 py-0.5 text-[9px] font-extrabold bg-sky-100 text-sky-800">🚢 OCEAN FREIGHT</span>');

        vesselMarker = L.marker(midCoord, { icon: createFleetIcon(mode, carrierName, shipment?.vehicle_identifier, isDelayed) })
            .addTo(map)
            .bindPopup(`
                <div class="text-xs p-1 space-y-1.5 min-w-[220px]">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-1">
                        <div class="flex items-center gap-1.5">
                            ${modeBadgeHtml}
                            <strong class="text-slate-900">${carrierName}</strong>
                        </div>
                        <span class="font-bold text-[10px] ${isDelayed ? 'text-rose-600' : 'text-emerald-600'}">${isDelayed ? 'DELAYED' : 'IN TRANSIT'}</span>
                    </div>
                    <p class="text-[11px] text-slate-700">Armada: <strong>${vehicleId}</strong></p>
                    <div class="rounded-lg bg-slate-50 p-1.5 text-[10px] text-slate-600 border border-slate-100 space-y-0.5">
                        ${mode === 'AIR'
                            ? `<div>✈️ Koridor Udara: <strong>${isDelayed ? '⚠️ Turbulensi Sedang' : '✓ Turbulensi Halus (Optimal)'}</strong></div><div>💨 Angin Jetstream: <strong>${isDelayed ? '45 kts' : '28 kts'}</strong></div>`
                            : (mode === 'ROAD'
                                ? `<div>🛣️ Kondisi Jalan: <strong>${isDelayed ? '⚠️ Cuaca Hujan / Jalan Basah' : '✓ Aspal Kering & Lancar'}</strong></div><div>🚛 Angin Samping: <strong>Aman</strong></div>`
                                : `<div>🌊 Cuaca Laut: <strong>${isDelayed ? '⚠️ Ombak ~2.2m (Waspada)' : '✓ Ombak ~1.1m (Tenang)'}</strong></div><div>💨 Angin Samudra: <strong>${isDelayed ? '21 kts' : '11 kts'}</strong></div>`
                            )
                        }
                    </div>
                    <div class="pt-0.5 text-right">
                        <a href="/weather" class="text-[10px] text-cyan-600 font-bold hover:underline">Lihat Telemetri Cuaca ↗</a>
                    </div>
                </div>
            `);

        map.fitBounds([bounds[0], midCoord, bounds[1]], { padding: [40, 40] });

        // Asynchronously enrich voyage with real-time in-transit & multi-country weather
        (async () => {
            try {
                const voyageRes = await CargoTraceApi.get('/weather/voyage', { origin: origCode, destination: destCode, mode: mode }).catch(() => null);
                const v = voyageRes?.voyage;

                if (v) {
                    const orig = v.origin || {};
                    const dest = v.destination || {};
                    const sea = v.in_transit || {};
                    const risk = v.corridor_risk || {};
                    const tele = v.mode_telemetry || {};

                    // 1. Origin Country Card
                    const origBadge = document.getElementById('orig-code-badge');
                    const origCountry = document.getElementById('orig-country-name');
                    const origTemp = document.getElementById('orig-temp-c');
                    const origCond = document.getElementById('orig-condition');
                    const origSea = document.getElementById('orig-sea-info');

                    if (origBadge) origBadge.textContent = orig.code || origCode;
                    if (origCountry) origCountry.innerHTML = `${orig.country_flag || '🇮🇩'} ${orig.country || origin.country} <span class="text-slate-400 font-normal">(${origin.city})</span>`;
                    if (origTemp) origTemp.textContent = `${orig.weather?.temperature_c ?? 28}°C`;
                    if (origCond) origCond.textContent = orig.weather?.condition || 'Calm';
                    if (origSea) origSea.textContent = `💨 Angin: ${orig.weather?.wind_knots ?? 10} kts · 🌡️ Tekanan: ${orig.weather?.pressure_hpa ?? 1013} hPa`;

                    // 2. In-Transit Corridor Weather Card (Adapted to AIR, ROAD, SEA)
                    const transitCard = document.getElementById('card-transit-weather');
                    const transitTitle = document.getElementById('transit-card-title');
                    const transitRisk = document.getElementById('transit-risk-badge');
                    const transitBasin = document.getElementById('transit-basin-name');
                    const transitTemp = document.getElementById('transit-temp-c');
                    const transitState = document.getElementById('transit-sea-state');
                    const transitWaves = document.getElementById('transit-waves-info');

                    if (mode === 'AIR') {
                        if (transitCard) transitCard.className = 'rounded-xl bg-gradient-to-br from-purple-950 via-slate-900 to-indigo-950 text-white p-3 border border-purple-800 shadow-xs space-y-1 relative overflow-hidden transition-colors';
                        if (transitTitle) transitTitle.innerHTML = '✈️ DALAM PENERBANGAN (KORIDOR UDARA FL350)';
                        if (transitBasin) transitBasin.textContent = tele.flight_corridor || 'Koridor Penerbangan Udara Trans-Kontinental';
                        if (transitTemp) transitTemp.textContent = `${sea.temperature_c ?? 24}°C`;
                        if (transitState) transitState.textContent = `Turbulensi: ${tele.turbulence_index === 'MODERATE' ? 'Sedang' : 'Smooth / Halus (Aman)'}`;
                        if (transitWaves) transitWaves.innerHTML = `💨 Jetstream: <strong>${tele.jetstream_wind_knots ?? 35} kts</strong> · 👁️ Runway: <strong>${tele.runway_visibility_km ?? 10} km</strong>`;
                    } else if (mode === 'ROAD') {
                        if (transitCard) transitCard.className = 'rounded-xl bg-gradient-to-br from-amber-950 via-stone-900 to-amber-900 text-white p-3 border border-amber-800 shadow-xs space-y-1 relative overflow-hidden transition-colors';
                        if (transitTitle) transitTitle.innerHTML = '🚛 DALAM PERJALANAN (JALAN RAYA & TOL LOGISTIK)';
                        if (transitBasin) transitBasin.textContent = tele.highway_corridor || 'Jalur Tol & Arteri Logistik Antar-Kota/Negara';
                        if (transitTemp) transitTemp.textContent = `${sea.temperature_c ?? 26}°C`;
                        if (transitState) transitState.textContent = `Status Aspal: ${tele.surface_status === 'WET_SLIPPERY' ? 'Basah Licin' : 'Kering & Optimal (Normal)'}`;
                        if (transitWaves) transitWaves.innerHTML = `🛣️ Angin Samping: <strong>${tele.crosswind_risk === 'NORMAL' ? 'Aman' : 'Waspada'}</strong> · 👁️ Visibilitas: <strong>${tele.road_visibility_km ?? 9.2} km</strong>`;
                    } else {
                        if (transitCard) transitCard.className = 'rounded-xl bg-sky-900 text-white p-3 border border-sky-800 shadow-xs space-y-1 relative overflow-hidden transition-colors';
                        if (transitTitle) transitTitle.innerHTML = '🚢 DALAM PELAYARAN (LAUT LEPAS)';
                        if (transitBasin) transitBasin.textContent = `🌊 ${sea.ocean_basin || 'Samudra Lepas'}`;
                        if (transitTemp) transitTemp.textContent = `${sea.temperature_c ?? 24}°C`;
                        if (transitState) transitState.textContent = sea.sea_state || 'Sea State 2 (Tenang)';
                        if (transitWaves) transitWaves.innerHTML = `🌊 Ombak: <strong>${sea.wave_height_m ?? 1.1}m</strong> · 💨 Angin: <strong>${sea.wind_knots ?? 12} kts</strong>`;
                    }

                    if (transitRisk) {
                        transitRisk.textContent = risk.level || (isDelayed ? 'WASPADA' : 'OPTIMAL');
                        transitRisk.className = `rounded px-1.5 py-0.2 text-[9px] font-bold ${risk.level === 'WARNING' ? 'bg-red-500/40 text-red-200' : (risk.level === 'CAUTION' ? 'bg-amber-500/40 text-amber-200' : 'bg-emerald-500/40 text-emerald-200')}`;
                    }

                    // 3. Destination Country Card
                    const destBadge = document.getElementById('dest-code-badge');
                    const destCountry = document.getElementById('dest-country-name');
                    const destTemp = document.getElementById('dest-temp-c');
                    const destCond = document.getElementById('dest-condition');
                    const destSea = document.getElementById('dest-sea-info');

                    if (destBadge) destBadge.textContent = dest.code || destCode;
                    if (destCountry) destCountry.innerHTML = `${dest.country_flag || '🇺🇸'} ${dest.country || destination.country} <span class="text-slate-400 font-normal">(${destination.city})</span>`;
                    if (destTemp) destTemp.textContent = `${dest.weather?.temperature_c ?? 22}°C`;
                    if (destCond) destCond.textContent = dest.weather?.condition || 'Fair';
                    if (destSea) destSea.textContent = `💨 Angin: ${dest.weather?.wind_knots ?? 12} kts · 🌡️ Tekanan: ${dest.weather?.pressure_hpa ?? 1014} hPa`;

                    // 4. Advisory text & pill
                    const summaryEl = document.getElementById('shipment-weather-summary');
                    const pillEl = document.getElementById('shipment-weather-status-pill');

                    if (summaryEl) summaryEl.textContent = v.voyage_summary || risk.advisory;
                    if (pillEl) {
                        let pillText = 'RUTE AMAN';
                        if (mode === 'AIR') {
                            pillText = risk.level === 'WARNING' ? 'PERINGATAN ANGIN' : (risk.level === 'CAUTION' ? 'SIAGA TURBULENSI' : 'KORIDOR UDARA AMAN');
                        } else if (mode === 'ROAD') {
                            pillText = risk.level === 'WARNING' ? 'PERINGATAN HUJAN/JALAN' : (risk.level === 'CAUTION' ? 'SIAGA JALAN LICIN' : 'JALUR DARAT AMAN');
                        } else {
                            pillText = risk.level === 'WARNING' ? 'PERINGATAN OMBAK' : (risk.level === 'CAUTION' ? 'SIAGA MODERAT' : 'RUTE LAUT AMAN');
                        }
                        pillEl.textContent = pillText;
                        pillEl.className = `rounded-full px-2 py-0.5 text-[9px] font-bold ${risk.level === 'WARNING' ? 'bg-rose-100 text-rose-800' : (risk.level === 'CAUTION' ? 'bg-amber-100 text-amber-800' : 'bg-emerald-100 text-emerald-800')}`;
                    }

                    // 5. Enriched Map Popups
                    if (originMarker) {
                        const hubTitle = mode === 'AIR' ? 'Bandara Asal' : (mode === 'ROAD' ? 'Pabrik / Depo Asal' : 'Pelabuhan Asal');
                        originMarker.bindPopup(`
                            <div class="text-xs p-1 space-y-1.5 min-w-[220px]">
                                <p class="font-bold text-slate-900 border-b border-slate-100 pb-1">
                                    ${orig.country_flag || '🌐'} ${hubTitle}: [${orig.code || origCode}] ${origin.city}, ${orig.country}
                                </p>
                                <div class="rounded-lg bg-slate-50 p-2 text-[10px] text-slate-600 border border-slate-100 space-y-0.5">
                                    <div>🌡️ Cuaca: <strong>${orig.weather?.temperature_c}°C · ${orig.weather?.condition}</strong></div>
                                    <div>💨 Kecepatan Angin: <strong>${orig.weather?.wind_knots} kts</strong></div>
                                </div>
                            </div>
                        `);
                    }

                    if (destMarker) {
                        const hubTitle = mode === 'AIR' ? 'Bandara Tujuan' : (mode === 'ROAD' ? 'Pabrik / Depo Tujuan' : 'Pelabuhan Tujuan');
                        destMarker.bindPopup(`
                            <div class="text-xs p-1 space-y-1.5 min-w-[220px]">
                                <p class="font-bold text-slate-900 border-b border-slate-100 pb-1">
                                    ${dest.country_flag || '🌐'} ${hubTitle}: [${dest.code || destCode}] ${destination.city}, ${dest.country}
                                </p>
                                <div class="rounded-lg bg-slate-50 p-2 text-[10px] text-slate-600 border border-slate-100 space-y-0.5">
                                    <div>🌡️ Cuaca: <strong>${dest.weather?.temperature_c}°C · ${dest.weather?.condition}</strong></div>
                                    <div>💨 Kecepatan Angin: <strong>${dest.weather?.wind_knots} kts</strong></div>
                                </div>
                            </div>
                        `);
                    }
                }
            } catch (wErr) {
                console.warn('Shipment voyage weather error:', wErr);
            }
        })();
    } else if (bounds.length === 1) {
        map.setView(bounds[0], 5);
    }
}

function plotCurrentPosition(events) {
    const withCoords = events.filter(e => (e.latitude && e.longitude) || (e.location && e.location.latitude && e.location.longitude)).slice(-1)[0];
    if (withCoords && map) {
        const lat = parseFloat(withCoords.latitude || withCoords.location.latitude);
        const lng = parseFloat(withCoords.longitude || withCoords.location.longitude);
        if (!isNaN(lat) && !isNaN(lng)) {
            const locName = withCoords.location ? `[${withCoords.location.code || 'HUB'}] ${withCoords.location.name} (${withCoords.location.city})` : 'Dalam Perjalanan Transit';
            L.circleMarker([lat, lng], { radius: 9, color: '#f59e0b', fillColor: '#fbbf24', fillOpacity: 0.9, weight: 2.5 })
                .addTo(map).bindPopup(`<b>📍 Posisi Terkini Kargo (Current Location):</b><br>${locName}<br><span class="text-xs text-slate-500">${withCoords.description || 'Status update terkini'}</span>`);
        }
    }
}

async function loadShipment() {
    const res = await CargoTraceApi.get(`/shipments/${shipmentId}`);
    const s = res.data;

    const mode = (s.transport_mode || 'SEA').toUpperCase();
    const origIcon = mode === 'AIR' ? '🛫' : (mode === 'ROAD' ? '🏭' : '⚓');
    const destIcon = mode === 'AIR' ? '🛬' : (mode === 'ROAD' ? '🏁' : '⚓');
    const carrierIcon = mode === 'AIR' ? '✈️' : (mode === 'ROAD' ? '🚛' : '🚢');

    document.getElementById('shipment-title').textContent = s.shipment_number;
    const bc = document.getElementById('breadcrumb-shipment-no');
    if (bc) bc.textContent = s.shipment_number;
    
    // Status Badge
    const badgeEl = document.getElementById('shipment-status-badge');
    const colors = {
        CREATED: 'bg-slate-100 text-slate-700',
        BOOKED: 'bg-blue-100 text-blue-700',
        PICKED_UP: 'bg-indigo-100 text-indigo-700',
        IN_TRANSIT: 'bg-amber-100 text-amber-700',
        DELIVERED: 'bg-emerald-100 text-emerald-700',
        CANCELLED: 'bg-rose-100 text-rose-700',
    };
    badgeEl.className = `rounded-md px-2.5 py-0.5 text-xs font-bold uppercase tracking-wider ${colors[s.current_status] || 'bg-slate-100'}`;
    badgeEl.textContent = s.current_status;
    badgeEl.classList.remove('hidden');

    document.getElementById('shipment-route').innerHTML = `
        <span class="inline-flex items-center gap-1 font-semibold text-slate-800">
            ${origIcon} [${s.origin.code}] ${s.origin.name} (${s.origin.city}) ➔ ${destIcon} [${s.destination.code}] ${s.destination.name} (${s.destination.city})
        </span>
        <span class="mx-2 text-slate-300">·</span>
        <span class="inline-flex items-center gap-1 text-slate-600">
            ${carrierIcon} Carrier: <strong>${s.carrier.name}</strong> ${s.vehicle_identifier ? `<span class="text-slate-500 font-mono">(${s.vehicle_identifier})</span>` : ''}
        </span>
    `;

    const modeDisplay = mode === 'AIR'
        ? '<span class="inline-flex items-center gap-1 font-bold text-purple-700 bg-purple-50 px-2 py-0.5 rounded border border-purple-200">✈️ Kargo Pesawat (Air Freight)</span>'
        : (mode === 'ROAD'
            ? '<span class="inline-flex items-center gap-1 font-bold text-amber-700 bg-amber-50 px-2 py-0.5 rounded border border-amber-200">🚛 Kargo Truk (Highway Haul)</span>'
            : '<span class="inline-flex items-center gap-1 font-bold text-sky-700 bg-sky-50 px-2 py-0.5 rounded border border-sky-200">🚢 Kargo Kapal Laut (Ocean Freight)</span>');

    const CATEGORY_NAMES = {
        'AUTOMOTIVE': '🚗 Komponen Otomotif & Powertrain',
        'ELECTRONICS': '🔌 Semikonduktor & Mikroelektronik',
        'EV_BATTERY': '⚡ Baterai Kendaraan Listrik (UN3480 Hazmat 9)',
        'PRECISION_TECH': '🎯 Sensor LiDAR, ADAS & Optik Presisi',
    };
    const categoryDisplay = CATEGORY_NAMES[s.cargo_category] || (s.cargo_category ? `📦 ${s.cargo_category}` : '🚗 Komponen Otomotif');

    // Shipment Specifications
    document.getElementById('shipment-details').innerHTML = `
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Shipper / Customer</dt><dd class="font-bold text-slate-900">${s.customer.name}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Moda Transportasi</dt><dd>${modeDisplay}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Kategori Kargo</dt><dd class="font-bold text-slate-800">${categoryDisplay}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Armada / Kendaraan</dt><dd class="font-mono text-slate-900 font-semibold">${s.vehicle_identifier || '—'}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Carrier Mitra</dt><dd class="font-semibold text-slate-800">${s.carrier.name} (${s.carrier.code})</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Cargo Type</dt><dd class="font-medium text-slate-800">${s.cargo_type}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Total Weight</dt><dd class="text-slate-800">${s.weight_kg ? Number(s.weight_kg).toLocaleString() + ' kg' : '—'}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Volume</dt><dd class="text-slate-800">${s.volume_cbm ? s.volume_cbm + ' CBM' : '—'}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Expected Departure</dt><dd class="text-slate-800">${fmt(s.expected_departure)}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Target SLA Arrival</dt><dd class="text-slate-800">${fmt(s.expected_arrival)}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Current ETA</dt><dd class="font-bold ${s.is_delayed ? 'text-rose-600' : 'text-emerald-600'}">${fmt(s.estimated_arrival)}</dd></div>
    `;

    // AI Health Assessment Brief
    const aiBrief = document.getElementById('ai-health-brief');
    if (aiBrief) {
        if (mode === 'AIR') {
            aiBrief.textContent = `Evaluasi AI terhadap penerbangan kargo ${s.shipment_number}: Telemetri penerbangan udara koridor FL350 termonitor stabil, kecepatan jelajah optimal, dan pengiriman semikonduktor/elektronik presisi berjalan sesuai target SLA.`;
        } else if (mode === 'ROAD') {
            aiBrief.textContent = `Evaluasi AI terhadap pengiriman truk ${s.shipment_number}: Telemetri rute jalan raya dan jalan tol logistik terpantau lancar, aspal optimal, dan jadwal Just-In-Time (JIT) komponen otomotif terjaga.`;
        } else {
            aiBrief.textContent = `Evaluasi AI terhadap pelayaran kargo laut ${s.shipment_number}: Rute maritim samudra termonitor aman, kestabilan ombak samudra terkendali, dan jadwal pelayaran terjaga.`;
        }
    }

    // Render Cargo Items Manifest (Slide 11: shipment_items)
    const items = s.items || [];
    document.getElementById('items-count-badge').textContent = `${items.length} Items`;
    if (items.length > 0) {
        document.getElementById('shipment-items-container').innerHTML = `
            <table class="w-full text-left text-xs min-w-[500px]">
                <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-3 py-2">Item / Part Name</th>
                        <th class="px-3 py-2">Qty</th>
                        <th class="px-3 py-2">Weight (kg)</th>
                        <th class="px-3 py-2">Description / Batch</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    ${items.map(it => `
                        <tr>
                            <td class="px-3 py-2 font-semibold text-slate-800">${it.item_name}</td>
                            <td class="px-3 py-2 font-mono text-slate-700">${it.quantity}</td>
                            <td class="px-3 py-2 text-slate-600">${it.weight_kg ?? '—'}</td>
                            <td class="px-3 py-2 text-slate-500">${it.description ?? '—'}</td>
                        </tr>
                    `).join('')}
                </tbody>
            </table>
        `;
    } else {
        document.getElementById('shipment-items-container').innerHTML = `
            <p class="text-xs text-slate-400 py-3 text-center">Belum ada rincian item kargo (manifest barang) untuk pengiriman ini.</p>
        `;
    }

    // Dynamic Delay Alert (No hardcoded Slide 23 strings)
    if (s.is_delayed) {
        const banner = document.getElementById('delay-banner');
        const delayHours = Math.round(s.delay_minutes / 60);
        banner.innerHTML = `
            <div class="flex items-start gap-2.5">
                <span class="text-base leading-none">⚠️</span>
                <div>
                    <strong class="font-bold">Peringatan Deviasi Jadwal (Delay Detected):</strong>
                    <p class="mt-0.5 leading-relaxed">
                        Kargo ini terdeteksi mengalami keterlambatan estimasi kedatangan sebesar <strong>${delayHours} jam</strong>
                        dengan status keparahan <strong class="uppercase font-mono">${s.delay_severity || 'HIGH'}</strong>.
                        Mohon periksa riwayat event dan laporan exception operasional terkait.
                    </p>
                </div>
            </div>
        `;
        banner.classList.remove('hidden');
    }

    // Status transition buttons
    if (canManage) {
        const actions = (STATUS_FLOW[s.current_status] || []).map(next => `
            <button data-status="${next}" class="status-btn rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs cursor-pointer">
                Mark as ${next.replace('_', ' ')}
            </button>`).join('');
        document.getElementById('status-actions').innerHTML = actions;
        document.querySelectorAll('.status-btn').forEach(btn =>
            btn.addEventListener('click', () => transitionStatus(btn.dataset.status))
        );
        document.getElementById('add-event-form-wrap').classList.remove('hidden');
        document.getElementById('add-exception-form-wrap').classList.remove('hidden');
    }

    initMap(s.origin, s.destination, s);
    loadAiShipmentHealth(s);
    return s;
}

async function loadAiShipmentHealth(s) {
    try {
        const payload = {
            shipment_id: s.id,
            shipment_number: s.shipment_number,
            current_status: s.current_status,
            is_delayed: s.is_delayed,
            delay_minutes: s.delay_minutes,
            delay_severity: s.delay_severity,
            open_exceptions_count: s.open_exceptions_count || 0,
            origin: s.origin || {},
            destination: s.destination || {}
        };
        const res = await CargoTraceApi.post('/ai/shipment-assess', payload);
        if (res && res.status === 'success') {
            const score = res.health_score || 90;
            const scoreEl = document.getElementById('ai-health-score');
            const badgeEl = document.getElementById('ai-health-grade-badge');
            const barEl = document.getElementById('ai-health-bar');
            
            scoreEl.textContent = score;
            badgeEl.textContent = res.health_grade || 'OPTIMAL';
            document.getElementById('ai-health-route-text').textContent = res.route || '';
            document.getElementById('ai-health-brief').textContent = res.executive_brief || '';

            if (score >= 80) {
                scoreEl.className = 'text-3xl font-black text-emerald-400';
                badgeEl.className = 'rounded-md bg-emerald-500/20 px-2 py-0.5 text-[10px] font-black text-emerald-300 border border-emerald-400/30 uppercase';
                barEl.className = 'bg-gradient-to-r from-emerald-500 to-teal-400 h-1.5 rounded-full transition-all duration-1000';
            } else if (score >= 60) {
                scoreEl.className = 'text-3xl font-black text-amber-400';
                badgeEl.className = 'rounded-md bg-amber-500/20 px-2 py-0.5 text-[10px] font-black text-amber-300 border border-amber-400/30 uppercase';
                barEl.className = 'bg-gradient-to-r from-amber-500 to-yellow-400 h-1.5 rounded-full transition-all duration-1000';
            } else {
                scoreEl.className = 'text-3xl font-black text-rose-400';
                badgeEl.className = 'rounded-md bg-rose-500/20 px-2 py-0.5 text-[10px] font-black text-rose-300 border border-rose-400/30 uppercase';
                barEl.className = 'bg-gradient-to-r from-rose-500 to-red-400 h-1.5 rounded-full transition-all duration-1000';
            }

            setTimeout(() => { if (barEl) barEl.style.width = `${score}%`; }, 100);

            const factorsUl = document.getElementById('ai-health-factors');
            factorsUl.innerHTML = (res.risk_factors || []).map(f => `<li class="leading-relaxed">${f}</li>`).join('');
        }
    } catch (e) {
        console.error('Failed to load AI shipment health:', e);
    }
}

async function transitionStatus(status) {
    if (!confirm(`Konfirmasi transisi status pengiriman menjadi ${status}?`)) return;
    try {
        await CargoTraceApi.patch(`/shipments/${shipmentId}/status`, { status });
        window.location.reload();
    } catch (err) {
        alert(err.message || 'Gagal mengubah status');
    }
}

async function loadTimeline() {
    const res = await CargoTraceApi.get(`/shipments/${shipmentId}/tracking`);
    const events = res.data || [];

    if (events.length === 0) {
        document.getElementById('timeline').innerHTML = '<p class="text-xs text-slate-400 py-2">Belum ada catatan tracking event.</p>';
        return [];
    }

    document.getElementById('timeline').innerHTML = events.map(e => `
        <li class="relative pb-3">
            <div class="absolute -left-[21px] top-1 h-2.5 w-2.5 rounded-full ${e.is_exception ? 'bg-rose-500 ring-4 ring-rose-100' : 'bg-cyan-600 ring-4 ring-cyan-100'}"></div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="text-xs font-bold text-slate-800">${e.status || 'Movement Update'}</span>
                    ${e.is_exception ? '<span class="rounded bg-rose-100 px-1.5 py-0.2 text-[9px] font-bold text-rose-700 uppercase">Exception Event</span>' : ''}
                </div>
                <p class="text-[11px] text-slate-500 mt-0.5">
                    ${fmt(e.event_time)}${e.location ? ' · ⚓ ' + e.location.name + ' (' + e.location.city + ')' : ''}${e.created_by ? ' · 👤 ' + e.created_by : ''}
                </p>
                ${e.description ? `<p class="mt-1 text-xs text-slate-600 bg-slate-50 p-2 rounded-lg border border-slate-100">${e.description}</p>` : ''}
            </div>
        </li>`).reverse().join('');

    plotCurrentPosition(events);
    return events;
}

async function loadExceptions() {
    const res = await CargoTraceApi.get(`/shipments/${shipmentId}/exceptions`);
    const exceptions = res.data || [];
    document.getElementById('exceptions-count').textContent = exceptions.length;

    const colors = {
        OPEN: 'bg-rose-50 text-rose-700 border-rose-200',
        INVESTIGATING: 'bg-amber-50 text-amber-700 border-amber-200',
        RESOLVED: 'bg-emerald-50 text-emerald-700 border-emerald-200'
    };

    if (exceptions.length === 0) {
        document.getElementById('exceptions-list').innerHTML = '<p class="text-xs text-slate-400 py-2 text-center">Tidak ada laporan gangguan (Clean SLA).</p>';
        return;
    }

    document.getElementById('exceptions-list').innerHTML = exceptions.map(x => `
        <div class="rounded-xl border border-slate-200/80 bg-slate-50/50 p-3 text-xs space-y-1.5">
            <div class="flex items-center justify-between">
                <span class="font-bold text-slate-800">${x.type.replace('_', ' ')}</span>
                <span class="rounded border px-2 py-0.5 text-[10px] font-bold uppercase ${colors[x.status] || 'bg-slate-100'}">${x.status}</span>
            </div>
            <p class="text-[11px] text-slate-500">
                Keparahan: <strong>${x.severity}</strong> · Terdeteksi: ${fmt(x.detected_at)}
            </p>
            ${x.status === 'RESOLVED' && x.resolved_at ? `<p class="text-[11px] text-emerald-700">✓ Selesai pada: ${fmt(x.resolved_at)}</p>` : ''}
            ${x.description ? `<p class="text-slate-600 text-xs italic bg-white p-2 rounded border border-slate-200/60">${x.description}</p>` : ''}
            ${canManage && x.status !== 'RESOLVED' ? `
                <div class="pt-1 flex items-center gap-2">
                    ${x.status === 'OPEN' ? `<button data-id="${x.id}" data-status="INVESTIGATING" class="exc-btn rounded bg-amber-100 hover:bg-amber-200 text-amber-800 px-2 py-1 font-bold text-[10px] transition-colors cursor-pointer">Mark Investigating</button>` : ''}
                    <button data-id="${x.id}" data-status="RESOLVED" class="exc-btn rounded bg-emerald-100 hover:bg-emerald-200 text-emerald-800 px-2 py-1 font-bold text-[10px] transition-colors cursor-pointer">Resolve Exception</button>
                </div>` : ''}
        </div>`).join('');

    document.querySelectorAll('.exc-btn').forEach(btn => btn.addEventListener('click', async () => {
        try {
            await CargoTraceApi.patch(`/exceptions/${btn.dataset.id}`, { status: btn.dataset.status });
            window.location.reload();
        } catch (err) { alert(err.message); }
    }));
}

document.getElementById('add-event-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = new FormData(e.target);
    try {
        await CargoTraceApi.post(`/shipments/${shipmentId}/tracking`, Object.fromEntries(form));
        window.location.reload();
    } catch (err) { alert(err.message); }
});

document.getElementById('add-exception-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const form = new FormData(e.target);
    try {
        await CargoTraceApi.post(`/shipments/${shipmentId}/exceptions`, Object.fromEntries(form));
        window.location.reload();
    } catch (err) { alert(err.message); }
});

(async () => {
    try {
        await loadShipment();
        await loadTimeline();
        await loadExceptions();

        const locations = await CargoTraceApi.get('/locations', { per_page: 100 });
        const select = document.getElementById('event-location');
        (locations.data || []).forEach(l => {
            const opt = document.createElement('option');
            opt.value = l.id;
            opt.textContent = `[${l.code || 'PORT'}] ${l.name} (${l.city})`;
            select.appendChild(opt);
        });
    } catch (err) {
        console.error(err);
        document.getElementById('shipment-title').textContent = 'Failed to load shipment';
    }
})();
</script>
@endpush
