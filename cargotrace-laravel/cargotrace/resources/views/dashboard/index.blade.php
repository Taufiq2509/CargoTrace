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
    }
    .vessel-marker {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 3px;
        background-color: #0284C7;
        color: #ffffff;
        font-weight: 700;
        font-size: 10px;
        padding: 2.5px 7px;
        border-radius: 9999px;
        border: 2px solid #ffffff;
        box-shadow: 0 3px 8px rgba(2, 132, 199, 0.45);
        cursor: pointer;
        transition: transform 0.2s ease;
        white-space: nowrap;
    }
    .vessel-marker:hover {
        transform: scale(1.2);
    }
    .vessel-marker.delayed {
        background-color: #EF4444;
        box-shadow: 0 4px 12px rgba(239, 68, 68, 0.55);
        animation: vessel-pulse 1.8s infinite;
    }
    @keyframes vessel-pulse {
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
    <div class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100">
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
    </div>

    <!-- Card 2: In Transit -->
    <div class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100">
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
    </div>

    <!-- Card 3: Delivered or Pending -->
    <div class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100">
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
    </div>

    <!-- Card 4: Delayed -->
    <div class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100">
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
    </div>

    <!-- Card 5: Open Exceptions -->
    <div class="flex items-center gap-3.5 rounded-2xl bg-white px-4 py-3.5 shadow-sm border border-slate-100">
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
    </div>
</div>

<!-- Middle Row 1: Charts (Status & Delay Rate) -->
<div class="mb-5 grid grid-cols-1 gap-4 lg:grid-cols-12">
    <!-- 1. Shipments by Status (Col-span 7) -->
    <div id="chart-status-card" class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm lg:col-span-7 flex flex-col justify-between">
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
    <div id="chart-carrier-card" class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm lg:col-span-5 flex flex-col justify-between">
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

<!-- Middle Row 2: Live Shipment Map (Peta Pengiriman) -->
<div class="mb-5 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 pb-3 border-b border-slate-100">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex h-2.5 w-2.5 rounded-full bg-emerald-500 animate-pulse"></span>
                <h2 class="text-sm font-bold text-slate-900">Live Ocean Seaport & Fleet Network</h2>
            </div>
            <p class="text-[11px] text-slate-400 mt-0.5">Pemantauan rute laut aktif kapal kargo antar pelabuhan dunia (UN/LOCODE) dari database aktual.</p>
        </div>

        <!-- Map Controls -->
        <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-[11px] font-medium border border-sky-100">
                🚢 On Schedule
            </span>
            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-[11px] font-medium border border-red-100">
                ⚠️ Delayed / SLA Risk
            </span>
            <button id="btn-reset-map" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-slate-200 bg-white text-[11px] font-medium text-slate-600 hover:bg-slate-50 transition-colors shadow-2xs cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-slate-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                Reset Map
            </button>
        </div>
    </div>

    <!-- Map Canvas -->
    <div class="mt-3 relative overflow-hidden rounded-xl border border-slate-100">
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
                    <th class="px-6 py-3 col-customer">Customer</th>
                    <th class="px-6 py-3">Carrier</th>
                    <th class="px-6 py-3">Route (Origin ➔ Dest)</th>
                    <th class="px-6 py-3">ETA</th>
                    <th class="px-6 py-3 col-status">Status</th>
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

    const currentUser = CargoTraceApi.getUser();
    const isCustomer = currentUser && currentUser.role && currentUser.role.toLowerCase() === 'customer';

    if (!rows || rows.length === 0) {
        tbody.innerHTML = `<tr><td colspan="${isCustomer ? 5 : 6}" class="px-6 py-8 text-center text-slate-400">Belum ada riwayat pengiriman kargo dalam sistem.</td></tr>`;
        return;
    }

    tbody.innerHTML = rows.map(s => `
        <tr class="hover:bg-slate-50/80 transition-colors">
            <td class="px-6 py-3 font-bold text-cyan-700 hover:underline">
                <a href="/shipments/${s.id}">📦 ${s.shipment_number}</a>
            </td>
            ${isCustomer ? '' : `<td class="px-6 py-3 text-slate-700 font-medium col-customer">${s.customer?.name || '—'}</td>`}
            <td class="px-6 py-3 text-slate-700">${s.carrier?.name || '—'}</td>
            <td class="px-6 py-3 text-slate-600">
                [${s.origin?.code || 'PORT'}] ${s.origin?.city || '—'} ➔ [${s.destination?.code || 'PORT'}] ${s.destination?.city || '—'}
            </td>
            <td class="px-6 py-3 text-slate-700 font-mono">
                ${s.estimated_arrival ? new Date(s.estimated_arrival).toLocaleDateString('id-ID', { dateStyle: 'medium' }) : (s.expected_arrival ? new Date(s.expected_arrival).toLocaleDateString('id-ID', { dateStyle: 'medium' }) : '—')}
            </td>
            <td class="px-6 py-3">
                ${isCustomer ? (
                    s.is_delayed
                        ? '<span class="inline-block rounded px-2.5 py-0.5 text-[10px] font-bold text-rose-700 bg-rose-50 border border-rose-200">SLA DELAY</span>'
                        : '<span class="inline-block rounded px-2.5 py-0.5 text-[10px] font-bold text-emerald-700 bg-emerald-50 border border-emerald-200">ON TIME</span>'
                ) : statusBadgeHtml(s.current_status, s.is_delayed)}
            </td>
        </tr>
    `).join('');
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

function initLeafletMap(mapRoutes) {
    const mapEl = document.getElementById('dashboard-map');
    if (!mapEl) return;

    if (!leafletMapInstance) {
        leafletMapInstance = L.map('dashboard-map', {
            zoomControl: true,
            attributionControl: false,
            minZoom: 1.5,
            worldCopyJump: true,
        }).setView([20, 15], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(leafletMapInstance);
        mapRoutesLayerGroup = L.layerGroup().addTo(leafletMapInstance);

        document.getElementById('btn-reset-map').addEventListener('click', () => {
            leafletMapInstance.setView([20, 15], 2);
        });
    }

    mapRoutesLayerGroup.clearLayers();

    const getMidCoord = (c1, c2) => {
        const lat1 = parseFloat(c1[0]), lon1 = parseFloat(c1[1]);
        const lat2 = parseFloat(c2[0]), lon2 = parseFloat(c2[1]);
        const midLat = (lat1 + lat2) / 2 + Math.abs(lat1 - lat2) * 0.08;
        const midLng = (lon1 + lon2) / 2;
        return [midLat, midLng];
    };

    const createPortIcon = (code) => L.divIcon({
        className: '',
        html: `<div class="port-marker-badge">⚓ ${code}</div>`,
        iconSize: [60, 22],
        iconAnchor: [30, 11]
    });

    const createVesselIcon = (carrierName, isDelayed) => L.divIcon({
        className: '',
        html: `<div class="vessel-marker ${isDelayed ? 'delayed' : ''}">🚢 ${carrierName}</div>`,
        iconSize: [90, 24],
        iconAnchor: [45, 12]
    });

    const plottedPorts = new Set();

    (mapRoutes || []).forEach(r => {
        if (!r.origin?.latitude || !r.origin?.longitude || !r.destination?.latitude || !r.destination?.longitude) return;

        const origCoord = [parseFloat(r.origin.latitude), parseFloat(r.origin.longitude)];
        const destCoord = [parseFloat(r.destination.latitude), parseFloat(r.destination.longitude)];
        if (isNaN(origCoord[0]) || isNaN(destCoord[0])) return;

        // Plot Origin Port
        if (!plottedPorts.has(r.origin.code)) {
            plottedPorts.add(r.origin.code);
            L.marker(origCoord, { icon: createPortIcon(r.origin.code || 'PORT') })
                .addTo(mapRoutesLayerGroup)
                .bindPopup(`⚓ <b>${r.origin.name}</b><br>${r.origin.city}, ${r.origin.country}`);
        }

        // Plot Destination Port
        if (!plottedPorts.has(r.destination.code)) {
            plottedPorts.add(r.destination.code);
            L.marker(destCoord, { icon: createPortIcon(r.destination.code || 'PORT') })
                .addTo(mapRoutesLayerGroup)
                .bindPopup(`⚓ <b>${r.destination.name}</b><br>${r.destination.city}, ${r.destination.country}`);
        }

        // Vessel midpoint & Curved polyline
        const midCoord = getMidCoord(origCoord, destCoord);
        const isDelayed = Boolean(r.is_delayed);
        const carrierName = r.carrier?.name || 'Carrier';

        const popupContent = `
            <div class="text-xs p-1 space-y-1.5 min-w-[210px]">
                <div class="flex items-center justify-between border-b border-slate-100 pb-1">
                    <strong class="text-slate-900">${carrierName}</strong>
                    <span class="rounded px-1.5 py-0.5 text-[9px] font-bold ${isDelayed ? 'bg-rose-100 text-rose-700' : 'bg-sky-100 text-sky-700'}">
                        ${isDelayed ? 'DELAYED' : 'ON SCHEDULE'}
                    </span>
                </div>
                <p>Voyage: <strong>#${r.shipment_number}</strong></p>
                <p>⚓ [${r.origin.code}] ${r.origin.city} ➔ [${r.destination.code}] ${r.destination.city}</p>
                <p>📦 ${r.cargo_type || 'Cargo Container'}</p>
                <div class="pt-1 text-right">
                    <a href="/shipments/${r.id}" class="text-cyan-700 hover:underline font-bold">Open Shipment Details →</a>
                </div>
            </div>
        `;

        L.marker(midCoord, { icon: createVesselIcon(carrierName, isDelayed) })
            .addTo(mapRoutesLayerGroup)
            .bindPopup(popupContent);

        L.polyline([origCoord, midCoord, destCoord], {
            color: isDelayed ? '#EF4444' : '#0284C7',
            weight: 3,
            opacity: 0.8,
            dashArray: '6 6'
        }).addTo(mapRoutesLayerGroup);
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
        if (bDesc) bDesc.textContent = 'Pemantauan jadwal dan estimasi kedatangan (ETA) kargo maritim milik akun Anda.';
        if (bBadge) bBadge.textContent = 'Kargo Saya';
        document.getElementById('kpi-1-label').textContent = 'Total Kargo Anda';
        document.getElementById('kpi-2-label').textContent = 'Ketepatan Waktu (SLA)';
        document.getElementById('kpi-3-label').textContent = 'Maskapai Rekanan';
        document.getElementById('kpi-4-label').textContent = 'SLA Delay Rate';
        document.getElementById('kpi-5-label').textContent = 'Pemberitahuan Khusus';
        document.getElementById('summary-badge-label').textContent = 'Total Kargo Anda';

        // Sembunyikan kolom Customer & sesuaikan kolom Status menjadi SLA Status
        document.querySelectorAll('.col-customer').forEach(el => el.classList.add('hidden'));
        const colStatus = document.querySelector('.col-status');
        if (colStatus) colStatus.textContent = 'SLA Status';

        // Sembunyikan card status operasional untuk customer
        const statusChartCard = document.getElementById('chart-status-card');
        const carrierChartCard = document.getElementById('chart-carrier-card');
        if (statusChartCard) statusChartCard.classList.add('hidden');
        if (carrierChartCard) {
            carrierChartCard.classList.remove('lg:col-span-5');
            carrierChartCard.classList.add('lg:col-span-12');
        }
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

        // KPI Cards population based on role
        if (role === 'customer') {
            document.getElementById('kpi-1-val').textContent = liveData.total_shipments;
            document.getElementById('kpi-2-val').textContent = `${liveData.on_time_delivery_rate}%`;
            document.getElementById('kpi-3-val').textContent = Object.keys(liveData.shipments_by_carrier || {}).length;
            document.getElementById('kpi-4-val').textContent = `${liveData.delay_rate}%`;
            document.getElementById('kpi-5-val').textContent = liveData.open_exceptions;

            document.getElementById('summary-total-badge').textContent = liveData.total_shipments;
            document.getElementById('avg-delay-rate').textContent = `${liveData.delay_rate}%`;

            initDelayRateChart(liveData.delay_rate_by_carrier, liveData.delay_rate);
        } else {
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
        }

        // Render Recent Shipments Table from live API
        const recentList = liveData.recent_shipments?.data || liveData.recent_shipments || [];
        renderTable(recentList);

        // Render Live Ocean Route Map
        initLeafletMap(liveData.map_routes || []);

    } catch (err) {
        console.error('Failed to load live dashboard metrics:', err);
    }
}

// Export CSV handler
document.getElementById('export-btn').addEventListener('click', () => {
    if (!activeShipmentRows.length) return;
    const isCustomer = role === 'customer';
    const header = isCustomer
        ? ['Shipment No.', 'Carrier', 'Origin', 'Destination', 'ETA', 'SLA Status']
        : ['Shipment No.', 'Customer', 'Carrier', 'Origin', 'Destination', 'ETA', 'Status'];

    const lines = activeShipmentRows.map(s => {
        const eta = s.estimated_arrival ? s.estimated_arrival.substring(0, 10) : (s.expected_arrival ? s.expected_arrival.substring(0, 10) : '');
        if (isCustomer) {
            return [
                s.shipment_number,
                s.carrier?.name || '',
                s.origin?.city || '',
                s.destination?.city || '',
                eta,
                s.is_delayed ? 'SLA DELAY' : 'ON TIME'
            ];
        }
        return [
            s.shipment_number,
            s.customer?.name || '',
            s.carrier?.name || '',
            s.origin?.city || '',
            s.destination?.city || '',
            eta,
            s.is_delayed ? 'DELAYED' : (s.current_status || 'IN_TRANSIT')
        ];
    }).map(row => row.map(v => `"${String(v).replace(/"/g, '""')}"`).join(','));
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
