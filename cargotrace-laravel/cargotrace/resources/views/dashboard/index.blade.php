@extends('layouts.app')

@section('title', 'Dashboard — CargoTrace')
@section('page-title', 'Dashboard')

@push('head')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.4/dist/chart.umd.min.js"></script>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<style>
    #dashboard-map {
        height: 380px;
        width: 100%;
        border-radius: 0.75rem;
        background-color: #f8fafc;
        cursor: grab;
    }
    #dashboard-map:active {
        cursor: grabbing;
    }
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
        transition: transform 0.2s ease, background-color 0.2s;
    }
    .hub-marker-badge:hover {
        transform: scale(1.18);
    }
    .hub-port {
        background-color: #0F1E36;
        color: #38BDF8;
        border-color: #0284C7;
    }
    .hub-airport {
        background-color: #2E1065;
        color: #C084FC;
        border-color: #9333EA;
    }
    .hub-industrial {
        background-color: #451A03;
        color: #FBBF24;
        border-color: #D97706;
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
    .leaflet-popup-content-wrapper {
        border-radius: 1rem !important;
        padding: 4px !important;
        box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 8px 10px -6px rgba(0, 0, 0, 0.1) !important;
    }
    .leaflet-popup-content {
        margin: 12px 14px !important;
        line-height: 1.4 !important;
    }
</style>
@endpush

@section('content')
<!-- Dynamic Header Banner -->
<div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-gradient-to-r from-[#0F1E36] to-[#103E5C] px-5 py-3 text-white shadow-sm border border-sky-900/30">
    <div class="flex items-center gap-3">
        <span class="flex h-8 w-8 items-center justify-center rounded-xl bg-sky-500/20 text-sky-300 border border-sky-400/30">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
        </span>
        <div>
            <div class="flex items-center gap-2">
                <span id="dash-banner-title" class="text-xs font-bold uppercase tracking-wider text-sky-400">CargoTrace Global Logistics</span>
                <span id="dash-banner-badge" class="rounded bg-sky-400/20 px-1.5 py-0.5 text-[10px] font-semibold text-sky-200">Live Database</span>
            </div>
            <p id="dash-banner-desc" class="text-xs text-slate-300 mt-0.5">Sistem monitoring rantai pasok global dengan metrik dan rute aktual dari database.</p>
        </div>
    </div>
    <div class="flex flex-wrap items-center gap-2 text-xs font-medium">
        <span class="inline-flex items-center gap-1 rounded-lg bg-white/10 px-2.5 py-1 text-slate-200 border border-white/10">
            <span class="text-sky-300 font-bold">Global Ocean</span> Routing
        </span>
        <span class="inline-flex items-center gap-1 rounded-lg bg-white/10 px-2.5 py-1 text-slate-200 border border-white/10">
            <span class="text-amber-300 font-bold">Dynamic ETA</span> Engine
        </span>
        <span class="inline-flex items-center gap-1 rounded-lg bg-white/10 px-2.5 py-1 text-slate-200 border border-white/10">
            <span class="text-emerald-300 font-bold">Live Seaports</span> Network
        </span>
    </div>
</div>

<!-- Top KPI Cards (5 Cards - 100% Dynamic from live API) -->
<div class="mb-5 grid grid-cols-2 gap-3.5 sm:grid-cols-3 lg:grid-cols-5">
    <!-- Card 1: Total or Operational -->
    <a href="/shipments" class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100 hover:border-sky-300 hover:shadow-md transition-all cursor-pointer">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#E0F2FE] text-[#0284C7]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>
                <polyline points="3.27 6.96 12 12.01 20.73 6.96"/>
                <line x1="12" y1="22.08" x2="12" y2="12"/>
            </svg>
        </div>
        <div>
            <p id="kpi-1-label" class="text-xs text-slate-500 font-medium">Total Shipments</p>
            <p id="kpi-1-val" class="text-xl font-bold text-slate-900 leading-tight">
                <span class="inline-block animate-pulse text-slate-300">...</span>
            </p>
        </div>
    </a>

    <!-- Card 2: In Transit -->
    <a href="/tracking" class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100 hover:border-cyan-300 hover:shadow-md transition-all cursor-pointer">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#E0F7FA] text-[#0891B2]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.62l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="7" cy="18" r="2"/><circle cx="17" cy="18" r="2"/>
            </svg>
        </div>
        <div>
            <p id="kpi-2-label" class="text-xs text-slate-500 font-medium">In Transit</p>
            <p id="kpi-2-val" class="text-xl font-bold text-slate-900 leading-tight">
                <span class="inline-block animate-pulse text-slate-300">...</span>
            </p>
        </div>
    </a>

    <!-- Card 3: Delivered or Pending -->
    <a href="/shipments?status=DELIVERED" class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100 hover:border-emerald-300 hover:shadow-md transition-all cursor-pointer">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#E8F8F0] text-[#10B981]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
            </svg>
        </div>
        <div>
            <p id="kpi-3-label" class="text-xs text-slate-500 font-medium">Delivered</p>
            <p id="kpi-3-val" class="text-xl font-bold text-slate-900 leading-tight">
                <span class="inline-block animate-pulse text-slate-300">...</span>
            </p>
        </div>
    </a>

    <!-- Card 4: Delayed -->
    <a href="/shipments?delayed_only=1" class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100 hover:border-amber-300 hover:shadow-md transition-all cursor-pointer">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#FEF3C7] text-[#F59E0B]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
        </div>
        <div>
            <p id="kpi-4-label" class="text-xs text-slate-500 font-medium">Delayed (At Risk)</p>
            <p id="kpi-4-val" class="text-xl font-bold text-amber-600 leading-tight">
                <span class="inline-block animate-pulse text-slate-300">...</span>
            </p>
        </div>
    </a>

    <!-- Card 5: Open Exceptions -->
    <a href="/exceptions" class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100 hover:border-rose-300 hover:shadow-md transition-all cursor-pointer">
        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-[#FEE2E2] text-[#EF4444]">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/>
                <line x1="12" y1="9" x2="12" y2="13"/>
                <line x1="12" y1="17" x2="12.01" y2="17"/>
            </svg>
        </div>
        <div>
            <p id="kpi-5-label" class="text-xs text-slate-500 font-medium">Open Exceptions</p>
            <p id="kpi-5-val" class="text-xl font-bold text-rose-600 leading-tight">
                <span class="inline-block animate-pulse text-slate-300">...</span>
            </p>
        </div>
    </a>
</div>

<!-- Middle Row 1: Charts (Status & Delay Rate) -->
<div class="mb-5 grid grid-cols-1 gap-4 lg:grid-cols-12">
    <!-- 1. Shipments by Status (Col-span 7) -->
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm lg:col-span-7 flex flex-col justify-between">
        <div>
            <h2 id="chart-status-title" class="text-sm font-bold text-slate-900">Shipments by Status</h2>
            <p id="chart-status-desc" class="text-[11px] text-slate-400">Overview across active operational lifecycle statuses</p>

            <!-- Dynamic Top Legend -->
            <div id="status-legend-bar" class="mt-3 flex flex-wrap items-center gap-x-3 gap-y-1.5 text-[10px] text-slate-500">
                <span class="text-slate-400">Loading metrics...</span>
            </div>
        </div>

        <!-- Chart Canvas -->
        <div class="mt-3 relative flex items-end justify-between">
            <div class="flex-1" style="height: 150px;">
                <canvas id="chart-status"></canvas>
            </div>
            <!-- Summary Badge -->
            <div class="ml-2 shrink-0 rounded-xl bg-[#E0F2FE]/60 px-3.5 py-2.5 text-center border border-sky-100">
                <p id="summary-total-badge" class="text-lg font-extrabold text-[#0284C7] leading-none">—</p>
                <p id="summary-badge-label" class="text-[9px] font-medium text-slate-500 mt-0.5">Total Shipments</p>
            </div>
        </div>
    </div>

    <!-- 2. Delay Rate by Carrier (Col-span 5) -->
    <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm lg:col-span-5 flex flex-col justify-between">
        <div>
            <h2 id="carrier-chart-title" class="text-sm font-bold text-slate-900">Delay Rate by Carrier</h2>
            <p id="carrier-chart-desc" class="text-[11px] text-slate-400">Persentase keterlambatan per maskapai logistik dari database</p>
        </div>

        <div class="my-auto flex items-center justify-around gap-2 pt-2">
            <!-- Donut with centered text -->
            <div class="relative h-32 w-32 shrink-0">
                <canvas id="chart-delay-rate"></canvas>
                <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center text-center">
                    <span id="avg-delay-rate" class="text-base font-extrabold text-slate-900 leading-tight">—</span>
                    <span class="text-[9px] font-medium text-slate-400">Delay<br>Rate</span>
                </div>
            </div>

            <!-- Carrier Legend List -->
            <ul id="carrier-legend" class="space-y-2 text-xs">
                <li class="text-slate-400 text-xs">Loading carriers...</li>
            </ul>
        </div>
    </div>
</div>

<!-- Middle Row 2: Live Multi-Modal Shipment Map (Peta Pengiriman Laut, Udara, Darat) -->
<div class="mb-5 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-3 pb-3 border-b border-slate-100">
        <div>
            <div class="flex flex-wrap items-center gap-2">
                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <h2 class="text-sm font-bold text-slate-900">Live Multi-Modal Fleet Network (Laut, Udara, Darat)</h2>
                <span class="rounded bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-sky-800">Komponen Otomotif & Elektronik</span>
            </div>
            <p class="text-[11px] text-slate-400 mt-0.5">Pemantauan visual rute aktif Kapal Laut (🚢), Pesawat Kargo (✈️), dan Truk Darat (🚛) dari database aktual.</p>
        </div>

        <!-- Mode & Status Controls -->
        <div class="flex flex-wrap items-center gap-2">
            <!-- Mode Filter Pill Group -->
            <div class="inline-flex rounded-lg bg-slate-100 p-0.5 border border-slate-200 text-[11px]">
                <button type="button" id="btn-mode-all" onclick="filterDashboardMode('ALL')"
                        class="mode-filter-btn px-2.5 py-1 font-bold rounded-md transition-all bg-white text-slate-800 shadow-xs cursor-pointer">
                    Semua (<span id="dash-count-all">0</span>)
                </button>
                <button type="button" id="btn-mode-sea" onclick="filterDashboardMode('SEA')"
                        class="mode-filter-btn px-2.5 py-1 font-semibold rounded-md transition-all text-slate-600 hover:text-sky-700 cursor-pointer">
                    🚢 Laut (<span id="dash-count-sea">0</span>)
                </button>
                <button type="button" id="btn-mode-air" onclick="filterDashboardMode('AIR')"
                        class="mode-filter-btn px-2.5 py-1 font-semibold rounded-md transition-all text-slate-600 hover:text-purple-700 cursor-pointer">
                    ✈️ Udara (<span id="dash-count-air">0</span>)
                </button>
                <button type="button" id="btn-mode-road" onclick="filterDashboardMode('ROAD')"
                        class="mode-filter-btn px-2.5 py-1 font-semibold rounded-md transition-all text-slate-600 hover:text-amber-700 cursor-pointer">
                    🚛 Darat (<span id="dash-count-road">0</span>)
                </button>
                <button type="button" id="btn-mode-multi_modal" onclick="filterDashboardMode('MULTI_MODAL')"
                        class="mode-filter-btn px-2.5 py-1 font-semibold rounded-md transition-all text-slate-600 hover:text-teal-700 cursor-pointer">
                    🔄 Multi-Modal (<span id="dash-count-multi_modal">0</span>)
                </button>
            </div>

            <!-- Status Filter Buttons -->
            <button id="btn-dash-ontime" type="button" onclick="filterDashboardStatus('ON_TIME')"
                    class="dash-status-btn inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-semibold transition-all shadow-xs cursor-pointer bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 active:scale-95"
                    title="Klik untuk memfilter rute On Schedule">
                ✓ On Schedule (<span id="dash-count-ontime">0</span>)
            </button>
            <button id="btn-dash-delayed" type="button" onclick="filterDashboardStatus('DELAYED')"
                    class="dash-status-btn inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-semibold transition-all shadow-xs cursor-pointer bg-red-50 text-red-700 border border-red-200 hover:bg-red-100 active:scale-95"
                    title="Klik untuk memfilter rute Delayed / SLA Risk">
                ⚠️ Delayed (<span id="dash-count-delayed">0</span>)
            </button>
            <button id="btn-reset-map" type="button" onclick="resetDashboardMap()"
                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] font-medium text-slate-600 hover:bg-slate-50 transition-colors shadow-2xs cursor-pointer active:scale-95"
                    title="Reset posisi peta dan pulihkan semua filter">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
                Reset Map
            </button>
        </div>
    </div>

    <!-- Mode Visual Legend Bar -->
    <div class="mt-2.5 flex flex-wrap items-center justify-between gap-2 rounded-xl bg-slate-50/90 px-3.5 py-2 text-[10px] text-slate-600 border border-slate-100">
        <div class="flex flex-wrap items-center gap-3.5">
            <span class="font-bold text-slate-500 uppercase tracking-wider text-[9px]">Gaya Jalur Tracking:</span>
            <span class="inline-flex items-center gap-1.5">
                <span class="inline-block h-2 w-5 rounded-xs" style="background: repeating-linear-gradient(90deg, #0284C7, #0284C7 4px, transparent 4px, transparent 8px);"></span>
                <span class="font-semibold text-sky-800">🚢 Kapal Laut (Jalur Gelombang Samudra)</span>
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="inline-block h-2 w-5 rounded-xs" style="background: repeating-linear-gradient(90deg, #8B5CF6, #8B5CF6 2px, transparent 2px, transparent 5px);"></span>
                <span class="font-semibold text-purple-800">✈️ Pesawat Kargo (Busur Koridor Udara FL350)</span>
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="inline-block h-2 w-5 rounded-xs bg-amber-500"></span>
                <span class="font-semibold text-amber-800">🚛 Truk Darat (Jalan Raya & Tol Solid Highway)</span>
            </span>
            <span class="inline-flex items-center gap-1.5">
                <span class="inline-block h-2 w-5 rounded-xs" style="background: repeating-linear-gradient(90deg, #0D9488, #0D9488 6px, transparent 6px, transparent 9px);"></span>
                <span class="font-semibold text-teal-800">🔄 Multi-Modal (Gabungan Intermodal)</span>
            </span>
        </div>
        <span class="text-slate-400 font-medium">Klik pada logo armada untuk telemetri muatan & rincian</span>
    </div>

    <!-- Map Canvas -->
    <div class="mt-2.5 relative overflow-hidden rounded-xl border border-slate-100">
        <div id="dashboard-map"></div>
    </div>
</div>

<!-- Bottom Section: Recent Shipments Table -->
<div class="relative rounded-2xl border border-slate-100 bg-white shadow-sm overflow-hidden">
    <div class="flex items-center justify-between border-b border-slate-100 px-6 py-4">
        <div>
            <h2 id="recent-shipments-title" class="text-sm font-bold text-slate-900">Recent Shipments</h2>
            <p id="recent-shipments-desc" class="text-[11px] text-slate-400">Daftar pengiriman kargo terbaru dari database sistem.</p>
        </div>
        <div class="flex items-center gap-2">
            <a href="/shipments" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs">
                <span>View All Shipments →</span>
            </a>
            <button id="export-btn" class="inline-flex items-center gap-1.5 rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors shadow-2xs cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                <span>Export CSV</span>
            </button>
        </div>
    </div>

    <!-- Table content -->
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left">
            <thead class="bg-slate-50/70 text-[11px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-100">
                <tr>
                    <th class="px-6 py-3">Shipment No.</th>
                    <th class="px-6 py-3">Customer</th>
                    <th class="px-6 py-3">Carrier</th>
                    <th class="px-6 py-3">Route (Origin ➔ Dest)</th>
                    <th class="px-6 py-3">ETA</th>
                    <th class="px-6 py-3">Status</th>
                </tr>
            </thead>
            <tbody id="recent-shipments-tbody" class="divide-y divide-slate-100 text-xs text-slate-600">
                <tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">Loading recent shipments...</td></tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
let statusChartInstance = null;
let delayChartInstance = null;
let leafletMapInstance = null;
let activeShipmentRows = [];
let mapRoutesLayerGroup = null;

function statusBadgeHtml(status, isDelayed) {
    if (isDelayed) {
        return '<span class="inline-block rounded px-2.5 py-0.5 text-[10px] font-bold tracking-wider text-rose-700 bg-rose-50 border border-rose-200">DELAYED</span>';
    }
    const colors = {
        CREATED: 'text-slate-700 bg-slate-100',
        BOOKED: 'text-blue-700 bg-blue-50',
        PICKED_UP: 'text-indigo-700 bg-indigo-50',
        IN_TRANSIT: 'text-sky-700 bg-sky-50',
        DELIVERED: 'text-emerald-700 bg-emerald-50',
        CANCELLED: 'text-rose-700 bg-rose-50',
    };
    return `<span class="inline-block rounded px-2.5 py-0.5 text-[10px] font-bold tracking-wider ${colors[status] || 'bg-slate-100 text-slate-700'}">${(status || 'IN_TRANSIT').replace('_', ' ')}</span>`;
}

function renderTable(rows) {
    const tbody = document.getElementById('recent-shipments-tbody');
    if (!tbody) return;
    activeShipmentRows = rows || [];

    if (!rows || rows.length === 0) {
        tbody.innerHTML = `<tr><td colspan="6" class="px-6 py-8 text-center text-slate-400">Belum ada riwayat pengiriman kargo dalam sistem.</td></tr>`;
        return;
    }

    tbody.innerHTML = rows.map(s => {
        const mode = (s.transport_mode || 'SEA').toUpperCase();
        const modeIcon = mode === 'AIR' ? '✈️' : (mode === 'ROAD' ? '🚛' : '🚢');
        const modeBg = mode === 'AIR' ? 'bg-purple-50 text-purple-700' : (mode === 'ROAD' ? 'bg-amber-50 text-amber-700' : 'bg-sky-50 text-sky-700');

        return `
        <tr class="hover:bg-slate-50/80 transition-colors">
            <td class="px-6 py-3 font-bold text-cyan-700 hover:underline">
                <a href="/shipments/${s.id}" class="inline-flex items-center gap-1.5">
                    <span class="rounded px-1.5 py-0.5 text-[10px] font-bold ${modeBg}">${modeIcon}</span>
                    <span>${s.shipment_number}</span>
                </a>
            </td>
            <td class="px-6 py-3 text-slate-700 font-medium">${s.customer?.name || '—'}</td>
            <td class="px-6 py-3 text-slate-700 font-medium">${s.carrier?.name || '—'}</td>
            <td class="px-6 py-3 text-slate-600">
                [${s.origin?.code || 'HUB'}] ${s.origin?.city || '—'} ➔ [${s.destination?.code || 'HUB'}] ${s.destination?.city || '—'}
            </td>
            <td class="px-6 py-3 text-slate-700 font-mono">
                ${s.estimated_arrival ? new Date(s.estimated_arrival).toLocaleDateString('id-ID', { dateStyle: 'medium' }) : (s.expected_arrival ? new Date(s.expected_arrival).toLocaleDateString('id-ID', { dateStyle: 'medium' }) : '—')}
            </td>
            <td class="px-6 py-3">
                ${statusBadgeHtml(s.current_status, s.is_delayed)}
            </td>
        </tr>
        `;
    }).join('');
}

function initStatusChart(byStatus) {
    const ctx = document.getElementById('chart-status');
    if (!ctx) return;

    const labels = Object.keys(byStatus || {});
    const values = Object.values(byStatus || {});
    
    // Status colors mapping
    const colorMap = {
        IN_TRANSIT: '#0284C7',
        DELIVERED: '#10B981',
        BOOKED: '#3B82F6',
        PICKED_UP: '#6366F1',
        CREATED: '#94A3B8',
        CANCELLED: '#EF4444'
    };
    const bgColors = labels.map(l => colorMap[l] || '#0284C7');

    if (statusChartInstance) statusChartInstance.destroy();

    statusChartInstance = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels.map(l => l.replace('_', ' ')),
            datasets: [{
                data: values,
                backgroundColor: bgColors,
                borderRadius: 6,
                barThickness: labels.length > 4 ? 20 : 28,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.raw} Shipments`
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false },
                    ticks: { font: { size: 10, weight: 'bold' }, color: '#64748B' }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: '#F1F5F9' },
                    ticks: { precision: 0, font: { size: 10 }, color: '#94A3B8' }
                }
            }
        }
    });

    // Update Top Legend bar
    const barEl = document.getElementById('status-legend-bar');
    if (barEl) {
        barEl.innerHTML = labels.map((l, i) => `
            <span class="inline-flex items-center gap-1.5 font-medium">
                <span class="h-2 w-2 rounded-xs" style="background-color: ${bgColors[i]};"></span>
                <span>${l.replace('_', ' ')}: <strong class="text-slate-800">${values[i]}</strong></span>
            </span>
        `).join('');
    }
}

function initDelayRateChart(delayRateByCarrier, overallRate) {
    const ctx = document.getElementById('chart-delay-rate');
    if (!ctx) return;

    const labels = Object.keys(delayRateByCarrier || {});
    const values = Object.values(delayRateByCarrier || {});
    const palette = ['#0284C7', '#F97316', '#6366F1', '#10B981', '#EC4899', '#8B5CF6'];

    if (delayChartInstance) delayChartInstance.destroy();

    delayChartInstance = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values.length > 0 ? values : [1],
                backgroundColor: values.length > 0 ? labels.map((_, i) => palette[i % palette.length]) : ['#E2E8F0'],
                borderWidth: 0,
                spacing: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            cutout: '72%',
            plugins: {
                legend: { display: false },
                tooltip: {
                    callbacks: {
                        label: (ctx) => ` ${ctx.label}: ${ctx.raw}% Delayed`
                    }
                }
            }
        }
    });

    // Update legend list
    const legendEl = document.getElementById('carrier-legend');
    if (legendEl) {
        if (labels.length === 0) {
            legendEl.innerHTML = '<li class="text-slate-400 text-xs">Belum ada kargo aktif</li>';
        } else {
            legendEl.innerHTML = labels.map((name, i) => `
                <li class="flex items-center justify-between gap-3">
                    <span class="flex items-center gap-2">
                        <span class="h-2.5 w-2.5 rounded-xs" style="background-color: ${palette[i % palette.length]};"></span>
                        <span class="text-slate-600 font-medium truncate max-w-[120px]">${name}</span>
                    </span>
                    <span class="font-bold text-slate-800">${values[i]}%</span>
                </li>
            `).join('');
        }
    }
}

let rawMapRoutes = [];
let rawRecentShipments = [];
let currentStatusFilter = 'ALL';
let currentModeFilter = 'ALL';

function updateDashboardFilterUI() {
    const btnOnTime = document.getElementById('btn-dash-ontime');
    const btnDelayed = document.getElementById('btn-dash-delayed');

    if (btnOnTime) {
        btnOnTime.className = 'dash-status-btn inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-semibold transition-all shadow-xs cursor-pointer active:scale-95 ' +
            (currentStatusFilter === 'ON_TIME'
                ? 'bg-sky-600 text-white font-bold ring-2 ring-sky-500/50 shadow-md'
                : 'bg-sky-50 text-sky-700 hover:bg-sky-100 border border-sky-200');
    }
    if (btnDelayed) {
        btnDelayed.className = 'dash-status-btn inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-[11px] font-semibold transition-all shadow-xs cursor-pointer active:scale-95 ' +
            (currentStatusFilter === 'DELAYED'
                ? 'bg-red-600 text-white font-bold ring-2 ring-red-500/50 shadow-md'
                : 'bg-red-50 text-red-700 hover:bg-red-100 border border-red-200');
    }

    // Update Mode button active states
    ['ALL', 'SEA', 'AIR', 'ROAD', 'MULTI_MODAL'].forEach(m => {
        const btn = document.getElementById(`btn-mode-${m.toLowerCase()}`);
        if (!btn) return;
        if (currentModeFilter === m) {
            btn.className = 'mode-filter-btn px-2.5 py-1 font-bold rounded-md transition-all bg-white text-slate-900 shadow-xs ring-1 ring-slate-300 cursor-pointer';
        } else {
            btn.className = 'mode-filter-btn px-2.5 py-1 font-semibold rounded-md transition-all text-slate-600 hover:text-slate-900 cursor-pointer';
        }
    });
}

window.filterDashboardStatus = function(status) {
    currentStatusFilter = (currentStatusFilter === status) ? 'ALL' : status;
    applyDashboardFilter();
};

window.filterDashboardMode = function(mode) {
    currentModeFilter = mode;
    applyDashboardFilter();
};

window.filterDashboardRoutes = function(type) {
    window.filterDashboardStatus(type);
};

window.resetDashboardMap = function() {
    currentStatusFilter = 'ALL';
    currentModeFilter = 'ALL';
    if (leafletMapInstance) {
        leafletMapInstance.setView([20, 15], 2);
    }
    applyDashboardFilter();
};

function applyDashboardFilter() {
    updateDashboardFilterUI();

    let filteredRoutes = rawMapRoutes;
    let filteredShipments = rawRecentShipments;

    // Apply Mode Filter
    if (currentModeFilter !== 'ALL') {
        filteredRoutes = filteredRoutes.filter(r => (r.transport_mode || 'SEA').toUpperCase() === currentModeFilter);
        filteredShipments = filteredShipments.filter(s => (s.transport_mode || 'SEA').toUpperCase() === currentModeFilter);
    }

    // Apply Status Filter
    if (currentStatusFilter === 'ON_TIME') {
        filteredRoutes = filteredRoutes.filter(r => !r.is_delayed);
        filteredShipments = filteredShipments.filter(s => !s.is_delayed);
    } else if (currentStatusFilter === 'DELAYED') {
        filteredRoutes = filteredRoutes.filter(r => r.is_delayed);
        filteredShipments = filteredShipments.filter(s => s.is_delayed);
    }

    renderDashboardMapRoutes(filteredRoutes);
    renderTable(filteredShipments);
}

function initLeafletMap() {
    const mapEl = document.getElementById('dashboard-map');
    if (!mapEl) return;

    if (!leafletMapInstance) {
        leafletMapInstance = L.map('dashboard-map', {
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

        leafletMapInstance.dragging.enable();
        setTimeout(() => { if (leafletMapInstance) leafletMapInstance.invalidateSize(); }, 200);
        window.addEventListener('resize', () => { if (leafletMapInstance) leafletMapInstance.invalidateSize(); });

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(leafletMapInstance);
        mapRoutesLayerGroup = L.layerGroup().addTo(leafletMapInstance);
    }
}

function renderDashboardMapRoutes(mapRoutes) {
    if (!mapRoutesLayerGroup) return;
    mapRoutesLayerGroup.clearLayers();

    const createHubIcon = (code, type, mode) => {
        let badgeClass = 'hub-port';
        let iconSymbol = '⚓';
        if (type === 'airport' || mode === 'AIR') {
            badgeClass = 'hub-airport';
            iconSymbol = '🛫';
        } else if (type === 'industrial_hub' || type === 'warehouse' || mode === 'ROAD') {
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

    const plottedHubs = new Set();

    const COUNTRY_FLAGS = {
        'Indonesia': '🇮🇩', 'Singapore': '🇸🇬', 'Malaysia': '🇲🇾', 'China': '🇨🇳',
        'Japan': '🇯🇵', 'South Korea': '🇰🇷', 'United States': '🇺🇸', 'Netherlands': '🇳🇱',
        'Germany': '🇩🇪', 'Belgium': '🇧🇪', 'United Kingdom': '🇬🇧', 'United Arab Emirates': '🇦🇪',
        'India': '🇮🇳', 'Brazil': '🇧🇷', 'South Africa': '🇿🇦', 'Australia': '🇦🇺'
    };

    const CATEGORY_META = {
        'AUTOMOTIVE': { label: 'Komponen Otomotif & Powertrain', badge: 'bg-blue-100 text-blue-800', icon: '🚗' },
        'ELECTRONICS': { label: 'Semikonduktor & Mikroelektronik', badge: 'bg-indigo-100 text-indigo-800', icon: '🔌' },
        'EV_BATTERY': { label: 'Baterai & Powertrain EV (UN3480 Hazmat 9)', badge: 'bg-amber-100 text-amber-900', icon: '⚡' },
        'PRECISION_TECH': { label: 'Sensor LiDAR, ADAS & Optik Presisi', badge: 'bg-purple-100 text-purple-900', icon: '🎯' },
    };

    (mapRoutes || []).forEach(r => {
        if (!r.origin?.latitude || !r.origin?.longitude || !r.destination?.latitude || !r.destination?.longitude) return;

        const origCoord = [parseFloat(r.origin.latitude), parseFloat(r.origin.longitude)];
        const destCoord = [parseFloat(r.destination.latitude), parseFloat(r.destination.longitude)];
        if (isNaN(origCoord[0]) || isNaN(destCoord[0])) return;

        const mode = (r.transport_mode || 'SEA').toUpperCase();
        const isDelayed = Boolean(r.is_delayed);
        const carrierName = r.carrier?.name || 'Carrier Partner';
        const vehicleId = r.vehicle_identifier || (mode === 'AIR' ? 'Boeing 777F Air Cargo' : (mode === 'ROAD' ? 'Scania R500 Logistics Truck' : 'MV Container Vessel'));
        const categoryKey = r.cargo_category || 'AUTOMOTIVE';
        const category = CATEGORY_META[categoryKey] || { label: 'Komponen Otomotif & Elektronik', badge: 'bg-sky-100 text-sky-800', icon: '📦' };

        // Plot Origin Hub
        if (!plottedHubs.has(r.origin.code)) {
            plottedHubs.add(r.origin.code);
            L.marker(origCoord, { icon: createHubIcon(r.origin.code || 'HUB', r.origin.type, mode) })
                .addTo(mapRoutesLayerGroup)
                .bindPopup(`<b>${r.origin.name}</b><br>${r.origin.city}, ${r.origin.country}<br><small class="text-slate-500">Tipe: ${r.origin.type || 'hub'}</small>`);
        }

        // Plot Destination Hub
        if (!plottedHubs.has(r.destination.code)) {
            plottedHubs.add(r.destination.code);
            L.marker(destCoord, { icon: createHubIcon(r.destination.code || 'HUB', r.destination.type, mode) })
                .addTo(mapRoutesLayerGroup)
                .bindPopup(`<b>${r.destination.name}</b><br>${r.destination.city}, ${r.destination.country}<br><small class="text-slate-500">Tipe: ${r.destination.type || 'hub'}</small>`);
        }

        const lat1 = origCoord[0], lon1 = origCoord[1];
        const lat2 = destCoord[0], lon2 = destCoord[1];

        let midCoord;
        let routePaths = [];

        // Trajectory calculation based on transport mode
        if (mode === 'AIR') {
            // High-Altitude Flight Corridor Arc (Elevated arc to symbolize aviation flight corridor)
            const deltaLat = Math.abs(lat1 - lat2);
            const arcElev = Math.min(22, Math.max(7, deltaLat * 0.2 + 8));
            const midLat = (lat1 + lat2) / 2 + arcElev;
            const midLng = (lon1 + lon2) / 2;
            midCoord = [midLat, midLng];

            const q1Lat = (lat1 * 0.65 + midLat * 0.35) + 1.8;
            const q1Lng = (lon1 * 0.65 + midLng * 0.35);
            const q2Lat = (midLat * 0.35 + lat2 * 0.65) + 1.8;
            const q2Lng = (midLng * 0.35 + lon2 * 0.65);
            const flightArcCoords = [origCoord, [q1Lat, q1Lng], midCoord, [q2Lat, q2Lng], destCoord];

            // Polyline 1: Air Corridor Translucent Glow
            L.polyline(flightArcCoords, {
                color: isDelayed ? '#FDA4AF' : '#DDD6FE',
                weight: 7,
                opacity: 0.35,
                interactive: false
            }).addTo(mapRoutesLayerGroup);

            // Polyline 2: High-Speed Flight Dashed Path
            L.polyline(flightArcCoords, {
                color: isDelayed ? '#E11D48' : '#7C3AED',
                weight: 2.8,
                opacity: 0.95,
                dashArray: '4 8',
                interactive: false
            }).addTo(mapRoutesLayerGroup);

        } else if (mode === 'ROAD') {
            // Highway Expressway Overland Route (Flatter direct route with road underlay)
            const roadOffset = ((lat1 * 2 + lon1 * 5) % 4 - 1.5) * 0.6;
            const midLat = (lat1 + lat2) / 2 + roadOffset;
            const midLng = (lon1 + lon2) / 2;
            midCoord = [midLat, midLng];
            const roadCoords = [origCoord, midCoord, destCoord];

            // Polyline 1: Dark Asphalt Highway Base
            L.polyline(roadCoords, {
                color: isDelayed ? '#7F1D1D' : '#78350F',
                weight: 5.5,
                opacity: 0.45,
                interactive: false
            }).addTo(mapRoutesLayerGroup);

            // Polyline 2: Solid Warm Amber Highway Surface Line
            L.polyline(roadCoords, {
                color: isDelayed ? '#EF4444' : '#F59E0B',
                weight: 3.2,
                opacity: 0.95,
                interactive: false
            }).addTo(mapRoutesLayerGroup);

        } else if (mode === 'MULTI_MODAL') {
            // Intermodal Striped Path
            const midLat = (lat1 + lat2) / 2 + Math.abs(lat1 - lat2) * 0.1;
            const midLng = (lon1 + lon2) / 2;
            midCoord = [midLat, midLng];

            L.polyline([origCoord, midCoord, destCoord], {
                color: isDelayed ? '#EF4444' : '#0D9488',
                weight: 3.5,
                opacity: 0.9,
                dashArray: '12 4 4 4',
                interactive: false
            }).addTo(mapRoutesLayerGroup);

        } else {
            // Kapal Laut (Ocean Nautical Curved Path)
            const midLat = (lat1 + lat2) / 2 + Math.abs(lat1 - lat2) * 0.08;
            const midLng = (lon1 + lon2) / 2;
            midCoord = [midLat, midLng];

            L.polyline([origCoord, midCoord, destCoord], {
                color: isDelayed ? '#EF4444' : '#0284C7',
                weight: 3,
                opacity: 0.85,
                dashArray: '8 6',
                interactive: false
            }).addTo(mapRoutesLayerGroup);
        }

        const origFlag = COUNTRY_FLAGS[r.origin.country] || '🌐';
        const destFlag = COUNTRY_FLAGS[r.destination.country] || '🌐';

        // Weather telemetry by mode
        let weatherTelemetryHtml = '';
        if (mode === 'AIR') {
            weatherTelemetryHtml = `
                <div class="rounded-xl bg-purple-50/80 p-2 border border-purple-100 text-[10px] space-y-1 text-purple-900">
                    <div class="font-bold text-purple-800 uppercase tracking-wider text-[9px]">✈️ Telemetri Koridor Udara FL350</div>
                    <p>🛫 Asal: <strong>${origFlag} ${r.origin.country}</strong> (${r.origin.city})</p>
                    <p class="font-semibold text-purple-950 bg-white/70 p-1 rounded border border-purple-200">
                        ☁️ Udara: <strong>${isDelayed ? '⚠️ Turbulensi Sedang · Angin 48 kts' : '✓ Turbulensi Halus · Visibilitas 10 km (Optimal)'}</strong>
                    </p>
                    <p>🛬 Tujuan: <strong>${destFlag} ${r.destination.country}</strong> (${r.destination.city})</p>
                </div>
            `;
        } else if (mode === 'ROAD') {
            weatherTelemetryHtml = `
                <div class="rounded-xl bg-amber-50/80 p-2 border border-amber-100 text-[10px] space-y-1 text-amber-900">
                    <div class="font-bold text-amber-800 uppercase tracking-wider text-[9px]">🚛 Telemetri Jalan Raya & Tol Logistik</div>
                    <p>📍 Asal: <strong>${origFlag} ${r.origin.country}</strong> (${r.origin.city})</p>
                    <p class="font-semibold text-amber-950 bg-white/70 p-1 rounded border border-amber-200">
                        🛣️ Jalan: <strong>${isDelayed ? '⚠️ Cuaca Hujan / Jalan Basah Licin' : '✓ Aspal Kering Optimal · Angin Samping Aman'}</strong>
                    </p>
                    <p>🏁 Tujuan: <strong>${destFlag} ${r.destination.country}</strong> (${r.destination.city})</p>
                </div>
            `;
        } else {
            weatherTelemetryHtml = `
                <div class="rounded-xl bg-sky-50/80 p-2 border border-sky-100 text-[10px] space-y-1 text-sky-900">
                    <div class="font-bold text-sky-800 uppercase tracking-wider text-[9px]">🌊 Telemetri Pelayaran Samudra</div>
                    <p>⚓ Asal: <strong>${origFlag} ${r.origin.country}</strong> (${r.origin.city})</p>
                    <p class="font-semibold text-sky-950 bg-white/70 p-1 rounded border border-sky-200">
                        🌊 Laut Lepas: <strong>${isDelayed ? '⚠️ Ombak ~2.4m · Angin 22 kts' : '✓ Ombak ~1.1m · Angin 12 kts (Aman)'}</strong>
                    </p>
                    <p>⚓ Tujuan: <strong>${destFlag} ${r.destination.country}</strong> (${r.destination.city})</p>
                </div>
            `;
        }

        const modeBadgeHtml = mode === 'AIR'
            ? '<span class="rounded px-1.5 py-0.5 text-[9px] font-extrabold bg-purple-100 text-purple-800">✈️ AIR FREIGHT</span>'
            : (mode === 'ROAD'
                ? '<span class="rounded px-1.5 py-0.5 text-[9px] font-extrabold bg-amber-100 text-amber-800">🚛 HIGHWAY HAUL</span>'
                : '<span class="rounded px-1.5 py-0.5 text-[9px] font-extrabold bg-sky-100 text-sky-800">🚢 OCEAN FREIGHT</span>');

        const popupContent = `
            <div class="text-xs p-1 space-y-2 min-w-[260px]">
                <div class="flex items-center justify-between border-b border-slate-100 pb-1.5">
                    <div class="flex items-center gap-1.5">
                        ${modeBadgeHtml}
                        <strong class="text-slate-900">${carrierName}</strong>
                    </div>
                    <span class="rounded px-1.5 py-0.5 text-[9px] font-bold ${isDelayed ? 'bg-rose-100 text-rose-700' : 'bg-emerald-100 text-emerald-800'}">
                        ${isDelayed ? 'DELAYED' : 'ON SCHEDULE'}
                    </span>
                </div>

                <div>
                    <p class="text-slate-500 text-[10px]">Tiket Kargo: <strong class="text-slate-800">#${r.shipment_number}</strong></p>
                    <p class="text-slate-700 text-[10px] font-medium">Armada: <strong>${vehicleId}</strong></p>
                </div>

                <div class="rounded-lg ${category.badge} px-2 py-1 text-[10px] font-bold flex items-center gap-1">
                    <span>${category.icon}</span>
                    <span>${category.label}</span>
                </div>

                ${weatherTelemetryHtml}

                <div class="pt-1 flex items-center justify-between border-t border-slate-100 text-[11px]">
                    <span class="text-slate-400 text-[10px]">ETA: ${r.estimated_arrival ? new Date(r.estimated_arrival).toLocaleDateString('id-ID', { dateStyle: 'short' }) : '—'}</span>
                    <a href="/shipments/${r.id}" class="text-cyan-700 hover:underline font-bold">Rincian Lengkap →</a>
                </div>
            </div>
        `;

        L.marker(midCoord, { icon: createFleetIcon(mode, carrierName, r.vehicle_identifier, isDelayed) })
            .addTo(mapRoutesLayerGroup)
            .bindPopup(popupContent);
    });
}

async function loadDashboard() {
    let currentUser = CargoTraceApi.getUser();
    const role = currentUser?.role ? currentUser.role.toLowerCase() : 'admin';

    // Customize banner text according to role (Slide 5)
    const bTitle = document.getElementById('dash-banner-title');
    const bDesc = document.getElementById('dash-banner-desc');
    const bBadge = document.getElementById('dash-banner-badge');

    if (role === 'operator') {
        if (bTitle) bTitle.textContent = 'Logistics Operations Center (Operator)';
        if (bDesc) bDesc.textContent = 'Pemantauan pengiriman operasional aktif, penanganan deviasi ETA, dan investigasi exception.';
        if (bBadge) bBadge.textContent = 'Operasional Aktif';
        document.getElementById('kpi-1-label').textContent = 'Operational Workload';
        document.getElementById('summary-badge-label').textContent = 'Operasional Kargo';
    } else if (role === 'customer') {
        if (bTitle) bTitle.textContent = 'My Cargo Dashboard (Customer)';
        if (bDesc) bDesc.textContent = 'Pemantauan status pengiriman kargo dan estimasi kedatangan milik akun Anda.';
        if (bBadge) bBadge.textContent = 'Kargo Saya';
        document.getElementById('kpi-1-label').textContent = 'My Shipments';
        document.getElementById('summary-badge-label').textContent = 'Total Kargo Anda';
    } else {
        if (bTitle) bTitle.textContent = 'Global Fleet Administration (Admin)';
        if (bDesc) bDesc.textContent = 'Pemantauan dan administrasi seluruh rantai pasok global dan maskapai internasional.';
        if (bBadge) bBadge.textContent = 'Admin Exclusive';
        document.getElementById('kpi-1-label').textContent = 'Total Shipments';
        document.getElementById('summary-badge-label').textContent = 'Total Shipments';
    }

    try {
        const liveData = await CargoTraceApi.get('/dashboard/summary');
        if (!liveData) return;

        // Card 1: If operator show operational shipments, else total shipments
        const card1Value = role === 'operator' ? liveData.operational_shipments : liveData.total_shipments;
        document.getElementById('kpi-1-val').textContent = card1Value;
        document.getElementById('kpi-2-val').textContent = liveData.in_transit;
        document.getElementById('kpi-3-val').textContent = liveData.delivered;
        document.getElementById('kpi-4-val').textContent = liveData.delayed;
        document.getElementById('kpi-5-val').textContent = liveData.open_exceptions;

        document.getElementById('summary-total-badge').textContent = card1Value;
        document.getElementById('avg-delay-rate').textContent = `${liveData.delay_rate}%`;

        // Render Status Chart & Carrier Donut Chart from live API data
        initStatusChart(liveData.shipments_by_status);
        initDelayRateChart(liveData.delay_rate_by_carrier, liveData.delay_rate);

        // Save raw data for interactive map & table filtering
        rawMapRoutes = liveData.map_routes || [];
        rawRecentShipments = liveData.recent_shipments?.data || liveData.recent_shipments || [];

        // Count on-time vs delayed
        const countOnTime = rawMapRoutes.filter(r => !r.is_delayed).length;
        const countDelayed = rawMapRoutes.filter(r => r.is_delayed).length;
        const elOnTime = document.getElementById('dash-count-ontime');
        const elDelayed = document.getElementById('dash-count-delayed');
        if (elOnTime) elOnTime.textContent = countOnTime;
        if (elDelayed) elDelayed.textContent = countDelayed;

        // Count transport modes
        const countSea = rawMapRoutes.filter(r => (r.transport_mode || 'SEA').toUpperCase() === 'SEA').length;
        const countAir = rawMapRoutes.filter(r => (r.transport_mode || '').toUpperCase() === 'AIR').length;
        const countRoad = rawMapRoutes.filter(r => (r.transport_mode || '').toUpperCase() === 'ROAD').length;
        const countMulti = rawMapRoutes.filter(r => (r.transport_mode || '').toUpperCase() === 'MULTI_MODAL').length;
        const elCountAll = document.getElementById('dash-count-all');
        const elCountSea = document.getElementById('dash-count-sea');
        const elCountAir = document.getElementById('dash-count-air');
        const elCountRoad = document.getElementById('dash-count-road');
        const elCountMulti = document.getElementById('dash-count-multi_modal');
        if (elCountAll) elCountAll.textContent = rawMapRoutes.length;
        if (elCountSea) elCountSea.textContent = countSea;
        if (elCountAir) elCountAir.textContent = countAir;
        if (elCountRoad) elCountRoad.textContent = countRoad;
        if (elCountMulti) elCountMulti.textContent = countMulti;

        // Render Recent Shipments Table from live API
        renderTable(rawRecentShipments);

        // Render Live Ocean Route Map
        initLeafletMap();
        renderDashboardMapRoutes(rawMapRoutes);

    } catch (err) {
        console.error('Failed to load live dashboard metrics:', err);
    }
}

// Export CSV handler
document.getElementById('export-btn').addEventListener('click', () => {
    if (!activeShipmentRows.length) return;
    const header = ['Shipment No.', 'Customer', 'Carrier', 'Origin', 'Destination', 'ETA', 'Status'];
    const lines = activeShipmentRows.map(s => [
        s.shipment_number,
        s.customer?.name || '',
        s.carrier?.name || '',
        s.origin?.city || '',
        s.destination?.city || '',
        s.estimated_arrival ? s.estimated_arrival.substring(0, 10) : (s.expected_arrival ? s.expected_arrival.substring(0, 10) : ''),
        s.is_delayed ? 'DELAYED' : (s.current_status || 'IN_TRANSIT')
    ].map(v => `"${String(v).replace(/"/g, '""')}"`).join(','));
    const csv = [header.join(','), ...lines].join('\n');
    const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob);
    a.download = 'cargotrace_shipments_export.csv';
    a.click();
});

loadDashboard();
</script>
@endpush
