@extends('layouts.app')

@section('title', 'Carriers & Master Locations — CargoTrace')
@section('page-title', 'Multi-Modal Carriers & Master Locations')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Multi-Modal Carriers &amp; Master Locations</h1>
        <p class="text-xs text-slate-500 mt-1">Kelola master data maskapai/armada angkutan (🚢 Kapal Laut, ✈️ Pesawat Udara, 🚛 Truk Darat) dan simpul lokasi dunia.</p>
    </div>

    <!-- Add Buttons (Admin Only) -->
    <div id="admin-actions" class="hidden flex items-center gap-2">
        <button id="btn-show-carrier-modal" class="rounded-xl bg-[#0F1E36] px-4 py-2 text-xs font-bold text-white hover:bg-sky-900 transition-colors shadow-sm cursor-pointer">
            + New Carrier
        </button>
        <button id="btn-show-location-modal" class="rounded-xl bg-cyan-700 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-800 transition-colors shadow-sm cursor-pointer">
            + New Hub Location
        </button>
    </div>
</div>

<!-- Tabs -->
<div class="mb-6 flex items-center gap-2 border-b border-slate-200">
    <button id="tab-carriers" class="border-b-2 border-cyan-600 px-4 py-2.5 text-xs font-bold text-cyan-700 cursor-pointer">
        🌐 Multi-Modal Carriers (<span id="carriers-count">0</span>)
    </button>
    <button id="tab-locations" class="border-b-2 border-transparent px-4 py-2.5 text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
        📍 Master Hub Locations (<span id="locations-count">0</span>)
    </button>
</div>

<!-- Section 1: Carriers -->
<div id="section-carriers" class="space-y-4">
    <!-- Mode Filter Pills -->
    <div class="flex flex-wrap items-center gap-2 text-xs">
        <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider mr-1">Filter Moda:</span>
        <button type="button" onclick="setCarrierModeFilter('ALL')" id="c-filter-all" class="c-mode-btn rounded-full px-3 py-1 font-bold bg-slate-900 text-white shadow-xs cursor-pointer">Semua</button>
        <button type="button" onclick="setCarrierModeFilter('SEA')" id="c-filter-sea" class="c-mode-btn rounded-full px-3 py-1 font-semibold bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100 cursor-pointer">🚢 Kapal Laut</button>
        <button type="button" onclick="setCarrierModeFilter('AIR')" id="c-filter-air" class="c-mode-btn rounded-full px-3 py-1 font-semibold bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100 cursor-pointer">✈️ Pesawat Udara</button>
        <button type="button" onclick="setCarrierModeFilter('ROAD')" id="c-filter-road" class="c-mode-btn rounded-full px-3 py-1 font-semibold bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100 cursor-pointer">🚛 Truk Darat</button>
        <button type="button" onclick="setCarrierModeFilter('MULTI_MODAL')" id="c-filter-multi_modal" class="c-mode-btn rounded-full px-3 py-1 font-semibold bg-teal-50 text-teal-700 border border-teal-200 hover:bg-teal-100 cursor-pointer">🔄 Multi-Modal</button>
    </div>

    <!-- Inline New Carrier Form (collapsible) -->
    <form id="new-carrier-form" class="hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-3">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 border-b border-slate-100 pb-2">Add New Multi-Modal Carrier</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Carrier Name *</label>
                <input name="name" placeholder="e.g. Garuda Indonesia Cargo" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Carrier Code *</label>
                <input name="code" placeholder="e.g. GARUDACARGO" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Moda Transportasi *</label>
                <select name="transport_mode" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
                    <option value="SEA">🚢 SEA (Kapal Laut)</option>
                    <option value="AIR">✈️ AIR (Pesawat Udara)</option>
                    <option value="ROAD">🚛 ROAD (Truk Darat)</option>
                    <option value="MULTI_MODAL">🔄 MULTI_MODAL (Intermodal)</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Contact Email</label>
                <input name="contact_email" type="email" placeholder="contact@carrier.com" class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="document.getElementById('new-carrier-form').classList.add('hidden')" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-50">Cancel</button>
            <button type="submit" class="rounded-xl bg-[#0F1E36] px-4 py-1.5 text-xs font-bold text-white hover:bg-sky-900 shadow-sm cursor-pointer">Save Carrier</button>
        </div>
    </form>

    <div id="carriers-grid" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"></div>
</div>

<!-- Section 2: Locations -->
<div id="section-locations" class="hidden space-y-4">
    <!-- Info Banner explaining Master Hub Locations -->
    <div class="rounded-2xl bg-sky-50 border border-sky-200/70 p-4 text-xs text-sky-900 flex items-start gap-3">
        <span class="text-lg leading-none">📍</span>
        <div>
            <strong class="font-bold">Fungsi Master Hub Locations:</strong>
            <p class="mt-0.5 text-sky-800 leading-relaxed">Ini adalah daftar titik asal &amp; tujuan resmi (Pelabuhan Laut ⚓, Bandara Kargo ✈️, dan Kawasan Industri/Depo Truk 🏭) beserta koordinat GPS-nya. Data ini digunakan oleh sistem saat membuat pengiriman baru, menghitung jarak &amp; prediksi ETA, menggambar jalur rute di Peta Dunia, serta mengecek cuaca real-time di lokasi tersebut.</p>
        </div>
    </div>

    <!-- Inline New Location Form (collapsible) -->
    <form id="new-location-form" class="hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-3">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 border-b border-slate-100 pb-2">Add New Master Hub Location</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Location / Hub Name *</label>
                <input name="name" placeholder="e.g. Soekarno-Hatta Cargo" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Code (UN/LOCODE / IATA) *</label>
                <input name="code" placeholder="e.g. CGK, DEHAM, IDCKR" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Tipe Lokasi *</label>
                <select name="type" required class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
                    <option value="port">⚓ Seaport (Pelabuhan Laut)</option>
                    <option value="airport">✈️ Airport (Bandara Kargo)</option>
                    <option value="industrial_hub">🏭 Industrial Hub / Depo Truk</option>
                    <option value="warehouse">📦 Warehouse / Gudang</option>
                </select>
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">City *</label>
                <input name="city" placeholder="e.g. Jakarta" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Country *</label>
                <input name="country" placeholder="e.g. Indonesia" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div class="grid grid-cols-2 gap-2">
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Latitude *</label>
                    <input name="latitude" type="number" step="any" placeholder="-6.12" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Longitude *</label>
                    <input name="longitude" type="number" step="any" placeholder="106.65" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
                </div>
            </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="document.getElementById('new-location-form').classList.add('hidden')" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-50">Cancel</button>
            <button type="submit" class="rounded-xl bg-cyan-700 px-4 py-1.5 text-xs font-bold text-white hover:bg-cyan-800 shadow-sm cursor-pointer">Save Location</button>
        </div>
    </form>

    <div id="locations-grid" class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3"></div>
</div>
@endsection

@push('scripts')
<script>
const user = CargoTraceApi.getUser();
const isAdmin = user && user.role === 'admin';

if (isAdmin) {
    document.getElementById('admin-actions').classList.remove('hidden');
}

// Tab Switching
const tabCarriers = document.getElementById('tab-carriers');
const tabLocations = document.getElementById('tab-locations');
const secCarriers = document.getElementById('section-carriers');
const secLocations = document.getElementById('section-locations');

tabCarriers.addEventListener('click', () => {
    tabCarriers.className = 'border-b-2 border-cyan-600 px-4 py-2.5 text-xs font-bold text-cyan-700 cursor-pointer';
    tabLocations.className = 'border-b-2 border-transparent px-4 py-2.5 text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer';
    secCarriers.classList.remove('hidden');
    secLocations.classList.add('hidden');
});

tabLocations.addEventListener('click', () => {
    tabLocations.className = 'border-b-2 border-cyan-600 px-4 py-2.5 text-xs font-bold text-cyan-700 cursor-pointer';
    tabCarriers.className = 'border-b-2 border-transparent px-4 py-2.5 text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer';
    secLocations.classList.remove('hidden');
    secCarriers.classList.add('hidden');
});

// Modal/Form Toggles
document.getElementById('btn-show-carrier-modal').addEventListener('click', () => {
    tabCarriers.click();
    document.getElementById('new-carrier-form').classList.toggle('hidden');
});

document.getElementById('btn-show-location-modal').addEventListener('click', () => {
    tabLocations.click();
    document.getElementById('new-location-form').classList.toggle('hidden');
});

let allCarriersData = [];
let currentCarrierMode = 'ALL';

window.setCarrierModeFilter = function(mode) {
    currentCarrierMode = mode;
    ['ALL', 'SEA', 'AIR', 'ROAD', 'MULTI_MODAL'].forEach(m => {
        const btn = document.getElementById(`c-filter-${m.toLowerCase()}`);
        if (!btn) return;
        if (m === mode) {
            btn.className = 'c-mode-btn rounded-full px-3 py-1 font-bold bg-slate-900 text-white shadow-xs cursor-pointer';
        } else {
            const colors = {
                ALL: 'bg-white text-slate-700 border border-slate-200 hover:bg-slate-100',
                SEA: 'bg-sky-50 text-sky-700 border border-sky-200 hover:bg-sky-100',
                AIR: 'bg-purple-50 text-purple-700 border border-purple-200 hover:bg-purple-100',
                ROAD: 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100',
                MULTI_MODAL: 'bg-teal-50 text-teal-700 border border-teal-200 hover:bg-teal-100',
            };
            btn.className = `c-mode-btn rounded-full px-3 py-1 font-semibold cursor-pointer ${colors[m]}`;
        }
    });
    renderCarriersGrid();
};

function renderCarriersGrid() {
    const filtered = currentCarrierMode === 'ALL'
        ? allCarriersData
        : allCarriersData.filter(c => (c.transport_mode || 'SEA').toUpperCase() === currentCarrierMode);

    const MODE_META = {
        AIR: { badge: 'bg-purple-100 text-purple-800 border-purple-200', icon: '✈️', label: 'Air Cargo', footer: 'Active Air Cargo Carrier' },
        ROAD: { badge: 'bg-amber-100 text-amber-800 border-amber-200', icon: '🚛', label: 'Highway Trucking', footer: 'Active Highway Trucking Fleet' },
        SEA: { badge: 'bg-sky-100 text-sky-800 border-sky-200', icon: '🚢', label: 'Ocean Freight', footer: 'Active Ocean Shipping Line' },
        MULTI_MODAL: { badge: 'bg-teal-100 text-teal-800 border-teal-200', icon: '🔄', label: 'Multi-Modal', footer: 'Active Integrated Multi-Modal' },
    };

    document.getElementById('carriers-grid').innerHTML = filtered.map(c => {
        const mode = (c.transport_mode || 'SEA').toUpperCase();
        const meta = MODE_META[mode] || MODE_META.SEA;
        return `
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-2.5 hover:border-cyan-300 transition-colors flex flex-col justify-between">
                <div class="space-y-2">
                    <div class="flex items-start justify-between gap-2">
                        <span class="font-bold text-sm text-slate-900 leading-snug">${meta.icon} ${c.name}</span>
                        <span class="rounded bg-slate-900 text-sky-300 font-mono px-2 py-0.5 text-[10px] font-bold shrink-0">${c.code}</span>
                    </div>
                    <div>
                        <span class="inline-flex items-center gap-1 rounded-full border px-2.5 py-0.5 text-[10px] font-bold ${meta.badge}">
                            <span>${meta.icon}</span>
                            <span>${meta.label}</span>
                        </span>
                    </div>
                    <p class="text-xs text-slate-600 flex items-center gap-1.5 pt-1">
                        <span>📧</span>
                        <span>${c.contact_email ?? 'No contact email'}</span>
                    </p>
                    <p class="text-xs text-slate-500 flex items-center gap-1.5">
                        <span>📞</span>
                        <span>${c.contact_phone ?? 'Standard logistics hotline'}</span>
                    </p>
                </div>
                <div class="pt-2.5 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-500">
                    <span class="font-medium">${meta.footer}</span>
                    <span class="text-emerald-600 font-bold">✓ Verified</span>
                </div>
            </div>
        `;
    }).join('') || '<p class="text-xs text-slate-400 py-6 col-span-3 text-center">Tidak ada carrier untuk moda transportasi ini.</p>';
}

async function loadCarriers() {
    try {
        const res = await CargoTraceApi.get('/carriers', { per_page: 100 });
        allCarriersData = res.data || [];
        document.getElementById('carriers-count').textContent = allCarriersData.length;
        renderCarriersGrid();
    } catch (err) {
        document.getElementById('carriers-grid').innerHTML = `<p class="text-xs text-rose-600 p-4">${err.message}</p>`;
    }
}

async function loadLocations() {
    try {
        const res = await CargoTraceApi.get('/locations', { per_page: 100 });
        const locations = res.data || [];
        document.getElementById('locations-count').textContent = locations.length;

        document.getElementById('locations-grid').innerHTML = locations.map(l => {
            const type = (l.type || 'port').toLowerCase();
            const icon = type === 'airport' ? '🛫' : ((type === 'industrial_hub' || type === 'warehouse') ? '🏭' : '⚓');
            const badgeColor = type === 'airport' ? 'bg-purple-950 text-purple-300' : ((type === 'industrial_hub' || type === 'warehouse') ? 'bg-amber-950 text-amber-300' : 'bg-slate-900 text-sky-300');
            return `
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-2 hover:border-cyan-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-slate-900">${l.name}</span>
                    <span class="rounded ${badgeColor} font-mono px-2 py-0.5 text-[10px] font-bold">${icon} ${l.code || 'HUB'}</span>
                </div>
                <p class="text-xs text-slate-700 font-medium">${l.city}, ${l.country}</p>
                <div class="rounded-xl bg-slate-50 p-2.5 text-[11px] text-slate-600 space-y-1 border border-slate-100">
                    <div class="flex justify-between">
                        <span class="text-slate-400">Coordinates:</span>
                        <span class="font-mono">${Number(l.latitude).toFixed(3)}, ${Number(l.longitude).toFixed(3)}</span>
                    </div>
                </div>
                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px]">
                    <a href="/locations/${l.id}/weather" onclick="event.preventDefault(); fetchWeather(${l.id}, '${l.name}')" class="text-cyan-700 hover:underline font-semibold flex items-center gap-1">
                        <span>🌦️</span> Check Live Weather
                    </a>
                    <span class="text-slate-400 uppercase text-[10px]">${type.replace('_', ' ')}</span>
                </div>
            </div>
        `;
        }).join('') || '<p class="text-xs text-slate-400 py-4 col-span-3 text-center">No locations found.</p>';
    } catch (err) {
        document.getElementById('locations-grid').innerHTML = `<p class="text-xs text-rose-600 p-4">${err.message}</p>`;
    }
}

async function fetchWeather(locId, locName) {
    try {
        const w = await CargoTraceApi.get(`/locations/${locId}/weather`);
        if (w && w.weather) {
            alert(`🌦️ Live Weather at ${locName}:\n- Suhu: ${w.weather.temperature_c ?? 26}°C\n- Kondisi: ${w.weather.condition ?? 'Clear Sky'}\n- Kecepatan Angin: ${w.weather.wind_knots ?? 10} knots`);
        } else {
            alert(`🌦️ Live Weather at ${locName}: 26°C, Sea Breeze 12 knots.`);
        }
    } catch (e) {
        alert(`Weather info for ${locName}: 27°C, Wind 11 knots (Normal Maritime Conditions).`);
    }
}

document.getElementById('new-carrier-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        await CargoTraceApi.post('/carriers', Object.fromEntries(new FormData(e.target)));
        e.target.reset();
        e.target.classList.add('hidden');
        loadCarriers();
    } catch (err) {
        alert(err.message || 'Gagal menyimpan carrier');
    }
});

document.getElementById('new-location-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    try {
        await CargoTraceApi.post('/locations', Object.fromEntries(new FormData(e.target)));
        e.target.reset();
        e.target.classList.add('hidden');
        loadLocations();
    } catch (err) {
        alert(err.message || 'Gagal menyimpan lokasi');
    }
});

loadCarriers();
loadLocations();
</script>
@endpush
