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
</style>
@endpush

@section('content')
<div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2">
    <div>
        <h1 id="tracking-page-title" class="text-xl font-bold text-slate-900">Live Global Seaport Tracking Network</h1>
        <p id="tracking-page-desc" class="text-xs text-slate-500">Peta pelacakan kontainer maritim internasional & pergerakan kapal kargo (UN/LOCODE ports & vessels).</p>
    </div>
    <div class="flex items-center flex-wrap gap-2">
        <span id="tracking-port-count-badge" class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-[#0F1E36] text-sky-300 text-xs font-bold border border-sky-700/50">
            ⚓ 62 Pelabuhan Dunia (Live API)
        </span>
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-sky-50 text-sky-700 text-xs font-medium border border-sky-100">
            🚢 On Schedule
        </span>
        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-red-50 text-red-700 text-xs font-medium border border-red-100">
            ⚠️ Delayed / SLA Risk
        </span>
    </div>
</div>

<!-- Global World Tracking Map -->
<div class="mb-6 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div id="tracking-map"></div>
</div>

<h2 id="tracking-list-heading" class="mb-3 text-sm font-bold text-slate-800 uppercase tracking-wide">In-Transit Seaport Voyages Across the Globe</h2>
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

        // Initialize World Map
        const map = L.map('tracking-map', {
            zoomControl: true,
            attributionControl: false,
            minZoom: 1.5,
            worldCopyJump: true,
        }).setView([20, 15], 2);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18 }).addTo(map);

        const routesLayer = L.layerGroup().addTo(map);
        const portsLayer = L.layerGroup().addTo(map);

        // Calculate oceanic curved midpoint
        const getMidCoord = (c1, c2) => {
            const lat1 = parseFloat(c1[0]), lon1 = parseFloat(c1[1]);
            const lat2 = parseFloat(c2[0]), lon2 = parseFloat(c2[1]);
            const midLat = (lat1 + lat2) / 2 + Math.abs(lat1 - lat2) * 0.08;
            const midLng = (lon1 + lon2) / 2;
            return [midLat, midLng];
        };

        const createPortBadgeIcon = (unLocode) => L.divIcon({
            className: '',
            html: `<div class="port-marker-badge">⚓ ${unLocode}</div>`,
            iconSize: [60, 22],
            iconAnchor: [30, 11]
        });

        const createPortDotIcon = (unLocode) => L.divIcon({
            className: '',
            html: `<div class="port-marker-dot" title="Pelabuhan: ${unLocode}"></div>`,
            iconSize: [14, 14],
            iconAnchor: [7, 7]
        });

        const createVesselIcon = (carrierName, isDelayed = false) => L.divIcon({
            className: '',
            html: `<div class="vessel-marker ${isDelayed ? 'delayed' : ''}">🚢 ${carrierName}</div>`,
            iconSize: [95, 26],
            iconAnchor: [47, 13]
        });

        // 1. Plot all World Seaports from API
        try {
            const portsRes = await CargoTraceApi.get('/ports');
            if (portsRes && portsRes.ports) {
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
                            <div class="rounded-lg bg-slate-50 p-1.5 text-[10px] text-slate-600 border border-slate-100">
                                <span>Cuaca: <strong>${p.weather?.temperature_c ?? 26}°C • ${p.weather?.condition ?? "Calm"}</strong></span><br>
                                <span>Angin: <strong>${p.weather?.wind_knots ?? 12} knots</strong></span>
                            </div>
                            <div class="pt-1 text-right">
                                <a href="/shipments?search=${p.code}" class="text-sky-600 font-bold text-[11px] hover:underline">Lihat Kargo &rarr;</a>
                            </div>
                        </div>
                    `);
                });
            }
        } catch (e) {
            console.error('Error plotting world ports:', e);
        }

        // 2. Plot Oceanic Sea Lanes & Sailing Vessels
        shipments.forEach(s => {
            if (!s.origin || !s.destination) return;
            const lat1 = parseFloat(s.origin.latitude);
            const lng1 = parseFloat(s.origin.longitude);
            const lat2 = parseFloat(s.destination.latitude);
            const lng2 = parseFloat(s.destination.longitude);

            if (isNaN(lat1) || isNaN(lng1) || isNaN(lat2) || isNaN(lng2)) return;

            const pOrig = [lat1, lng1];
            const pDest = [lat2, lng2];
            const pMid = getMidCoord(pOrig, pDest);

            const isDelayed = Boolean(s.is_delayed);
            const color = isDelayed ? '#EF4444' : '#0284C7';
            const origCode = s.origin.code || 'PORT';
            const destCode = s.destination.code || 'PORT';
            const carrier = s.carrier?.name || 'Ocean Vessel';

            // Vessel Marker (Center of Oceanic Lane)
            const mVessel = L.marker(pMid, { icon: createVesselIcon(carrier, isDelayed), zIndexOffset: 1000 }).addTo(routesLayer);

            const popupHtml = `
                <div class="text-xs space-y-1.5 p-1 min-w-[220px]">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-1">
                        <div class="flex items-center gap-1.5">
                            <span class="text-base">🚢</span>
                            <div>
                                <span class="font-bold text-slate-800 text-xs">${carrier}</span>
                                <p class="text-[10px] text-slate-400">Voyage #${s.shipment_number}</p>
                            </div>
                        </div>
                        <span class="rounded px-1.5 py-0.5 text-[9px] font-bold ${isDelayed ? 'bg-red-100 text-red-700' : 'bg-sky-100 text-sky-700'}">
                            ${isDelayed ? 'DELAYED' : 'IN TRANSIT'}
                        </span>
                    </div>
                    <div class="text-[11px] space-y-1 text-slate-600">
                        <p>⚓ <strong>Rute:</strong> [${origCode}] ${s.origin.city} ➔ [${destCode}] ${s.destination.city}</p>
                        <p>📦 <strong>Muatan:</strong> ${s.cargo_type || 'General Cargo'}</p>
                        ${isDelayed ? '<p class="text-red-600 font-semibold text-[10px] bg-red-50 p-1 rounded">⚠️ Deviasi Jadwal: Terdeteksi keterlambatan estimasi kedatangan</p>' : ''}
                    </div>
                    <div class="pt-1 border-t border-slate-100 text-right">
                        <a href="/shipments/${s.id}" class="text-sky-600 font-bold underline text-[11px]">Buka Detail Pelayaran &rarr;</a>
                    </div>
                </div>
            `;

            mVessel.bindPopup(popupHtml);

            // Polyline oceanic sea lane
            const line = L.polyline([pOrig, pMid, pDest], {
                color: color,
                weight: isDelayed ? 4 : 3,
                opacity: 0.85,
                dashArray: isDelayed ? '6, 8' : '2, 4',
            }).addTo(routesLayer);

            line.bindPopup(popupHtml);
        });

        // 3. Render Shipment Cards below map
        document.getElementById('tracking-list').innerHTML = shipments.map(s => `
            <a href="/shipments/${s.id}" class="block rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition hover:border-sky-400 hover:shadow-md">
                <div class="mb-2 flex items-center justify-between">
                    <span class="font-bold text-slate-800">${s.shipment_number}</span>
                    ${statusBadge(s.current_status)}
                </div>
                <p class="text-xs font-medium text-slate-600 flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full ${s.is_delayed ? 'bg-red-500' : 'bg-emerald-500'}"></span>
                    ${s.origin.city} ➔ ${s.destination.city}
                </p>
                <p class="mt-1 text-[11px] text-slate-400">${s.carrier.name} • ${s.customer.name}</p>
                ${s.is_delayed ? `<p class="mt-2 text-xs font-semibold text-red-600 flex items-center gap-1"><span>⚠️</span> Delayed (${s.delay_severity || 'HIGH'} severity)</p>` : `<p class="mt-2 text-xs font-medium text-emerald-600">✓ On schedule</p>`}
            </a>`).join('') || '<p class="text-sm text-slate-500">No shipments currently in transit.</p>';
    } catch (err) {
        console.error("Tracking map error:", err);
        document.getElementById('tracking-list').innerHTML = `<p class="text-sm text-red-600">${err.message}</p>`;
    }
})();
</script>
@endpush

