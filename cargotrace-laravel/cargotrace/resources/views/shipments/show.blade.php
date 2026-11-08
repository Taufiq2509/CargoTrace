@extends('layouts.app')

@section('title', 'Shipment Detail — CargoTrace')
@section('page-title', 'Shipment Detail & Live Tracking')

@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="">
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
<style>
    #map { height: 350px; border-radius: 1rem; background-color: #f8fafc; }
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
        white-space: nowrap;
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
</style>
@endpush

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <div class="flex items-center gap-2">
            <h1 id="shipment-title" class="text-2xl font-bold text-slate-900">Loading shipment...</h1>
            <span id="shipment-status-badge" class="hidden rounded-md px-2.5 py-0.5 text-xs font-bold uppercase"></span>
        </div>
        <p id="shipment-route" class="text-xs text-slate-500 mt-1"></p>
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
                    <span class="text-xs font-bold text-slate-800 uppercase tracking-wide">Live Oceanic Route & Port Map</span>
                    <span class="rounded bg-sky-100 px-2 py-0.5 text-[10px] font-bold text-sky-800">Leaflet.js + OSM</span>
                </div>
                <div class="flex items-center gap-2 text-xs">
                    <span class="inline-flex items-center gap-1 rounded bg-slate-900 px-2 py-0.5 font-bold text-sky-400">⚓ UN/LOCODE</span>
                    <span class="inline-flex items-center gap-1 rounded bg-sky-50 px-2 py-0.5 font-medium text-sky-800">🚢 Vessel in Transit</span>
                </div>
            </div>
            <div id="map"></div>
            <div class="flex items-center justify-between text-[11px] text-slate-400 pt-1">
                <span>© OpenStreetMap contributors · Port-to-Port Global Maritime Logistics</span>
                <span id="map-distance-info" class="font-medium text-slate-600"></span>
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

    map = L.map('map', { attributionControl: false }).setView([lat1, lng1], 3);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(map);

    const createPortIcon = (unLocode) => L.divIcon({
        className: '',
        html: `<div class="port-marker-badge">⚓ ${unLocode}</div>`,
        iconSize: [60, 22],
        iconAnchor: [30, 11]
    });

    const createVesselIcon = (carrierName, isDelayed = false) => L.divIcon({
        className: '',
        html: `<div class="vessel-marker ${isDelayed ? 'delayed' : ''}">🚢 ${carrierName}</div>`,
        iconSize: [85, 24],
        iconAnchor: [42, 12]
    });

    const bounds = [];
    if (!isNaN(lat1) && !isNaN(lng1)) {
        const origCode = origin.code || 'PORT';
        originMarker = L.marker([lat1, lng1], { icon: createPortIcon(origCode) })
            .addTo(map)
            .bindPopup(`⚓ <b>Pelabuhan Asal:</b> [${origCode}] ${origin.name} (${origin.city})`);
        bounds.push([lat1, lng1]);
    }

    if (!isNaN(lat2) && !isNaN(lng2)) {
        const destCode = destination.code || 'PORT';
        destMarker = L.marker([lat2, lng2], { icon: createPortIcon(destCode) })
            .addTo(map)
            .bindPopup(`⚓ <b>Pelabuhan Tujuan:</b> [${destCode}] ${destination.name} (${destination.city})`);
        bounds.push([lat2, lng2]);
    }

    if (bounds.length === 2) {
        const isDelayed = Boolean(shipment?.is_delayed);
        const midLat = (bounds[0][0] + bounds[1][0]) / 2 + Math.abs(bounds[0][1] - bounds[1][1]) * 0.05;
        const midLng = (bounds[0][1] + bounds[1][1]) / 2;
        const midCoord = [midLat, midLng];

        const isCustomer = user && user.role === 'customer';
        const popupStatus = isCustomer ? 'Jalur Pelayaran Internasional' : `Status: ${isDelayed ? 'DELAYED' : 'IN TRANSIT'}`;
        vesselMarker = L.marker(midCoord, { icon: createVesselIcon(shipment?.carrier?.name || 'Vessel', isDelayed) })
            .addTo(map)
            .bindPopup(`🚢 <b>Kapal Kargo:</b> ${shipment?.carrier?.name || 'Ocean Carrier'}<br>${popupStatus}`);

        routeLine = L.polyline([bounds[0], midCoord, bounds[1]], {
            color: isDelayed ? '#EF4444' : '#0284C7',
            weight: 3.5,
            opacity: 0.85,
            dashArray: '6 6'
        }).addTo(map);

        map.fitBounds([bounds[0], midCoord, bounds[1]], { padding: [40, 40] });
    } else if (bounds.length === 1) {
        map.setView(bounds[0], 5);
    }
}

function plotCurrentPosition(events) {
    const withCoords = events.filter(e => e.latitude && e.longitude).slice(-1)[0];
    if (withCoords && map) {
        const lat = parseFloat(withCoords.latitude);
        const lng = parseFloat(withCoords.longitude);
        if (!isNaN(lat) && !isNaN(lng)) {
            L.circleMarker([lat, lng], { radius: 8, color: '#f59e0b', fillColor: '#f59e0b', fillOpacity: 1 })
                .addTo(map).bindPopup('<b>Last Known Tracking Position</b><br>' + (withCoords.description || ''));
        }
    }
}

async function loadShipment() {
    const res = await CargoTraceApi.get(`/shipments/${shipmentId}`);
    const s = res.data;

    document.getElementById('shipment-title').textContent = s.shipment_number;
    
    // Status Badge (Disembunyikan untuk Customer)
    const badgeEl = document.getElementById('shipment-status-badge');
    const isCustomer = user && user.role === 'customer';
    if (!isCustomer && s.current_status) {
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
    } else {
        badgeEl.classList.add('hidden');
    }

    document.getElementById('shipment-route').textContent = `⚓ [${s.origin.code}] ${s.origin.name} ➔ ⚓ [${s.destination.code}] ${s.destination.name} · 🚢 Carrier: ${s.carrier.name}`;

    // Shipment Specifications
    document.getElementById('shipment-details').innerHTML = `
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Shipper / Customer</dt><dd class="font-bold text-slate-900">${s.customer.name}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Carrier</dt><dd class="font-semibold text-slate-800">${s.carrier.name} (${s.carrier.code})</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Cargo Type</dt><dd class="font-medium text-slate-800">${s.cargo_type}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Total Weight</dt><dd class="text-slate-800">${s.weight_kg ? Number(s.weight_kg).toLocaleString() + ' kg' : '—'}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Volume</dt><dd class="text-slate-800">${s.volume_cbm ? s.volume_cbm + ' CBM' : '—'}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Expected Departure</dt><dd class="text-slate-800">${fmt(s.expected_departure)}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Target SLA Arrival</dt><dd class="text-slate-800">${fmt(s.expected_arrival)}</dd></div>
        <div class="flex justify-between py-1.5"><dt class="text-slate-500">Current ETA</dt><dd class="font-bold ${s.is_delayed ? 'text-rose-600' : 'text-emerald-600'}">${fmt(s.estimated_arrival)}</dd></div>
    `;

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
    return s;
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
    if (user && user.role === 'customer') {
        const timelineEl = document.getElementById('timeline');
        timelineEl.classList.remove('border-l', 'border-slate-200', 'ml-3', 'pl-4');
        timelineEl.innerHTML = `
            <div class="rounded-xl border border-slate-200/80 bg-slate-50/70 p-5 text-center space-y-2">
                <div class="inline-flex h-9 w-9 items-center justify-center rounded-full bg-slate-200 text-slate-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                </div>
                <h4 class="text-xs font-bold text-slate-800">Riwayat Perjalanan & Status Operasional Internal</h4>
                <p class="text-[11px] text-slate-500 max-w-md mx-auto">
                    Status operasional dan riwayat pergerakan kargo maritim dikelola secara internal oleh operator pelayaran. Pelanggan dapat memantau rute pelabuhan asal, tujuan, estimasi kedatangan (ETA), dan rincian manifest barang pada halaman ini.
                </p>
            </div>
        `;
        return [];
    }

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
                    ${fmt(e.event_time)}${e.location ? ' · ⚓ ' + e.location.name + ' (' + e.location.city + ')' : ''}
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
