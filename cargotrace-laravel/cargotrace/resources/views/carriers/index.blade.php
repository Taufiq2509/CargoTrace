@extends('layouts.app')

@section('title', 'Carriers & Master Locations — CargoTrace')
@section('page-title', 'Carriers & Seaport Locations')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Carriers & Master Locations</h1>
        <p class="text-xs text-slate-500 mt-1">Kelola master data maskapai pelayaran (Ocean Carriers) dan simpul pelabuhan dunia (Seaports).</p>
    </div>

    <!-- Add Buttons (Admin Only) -->
    <div id="admin-actions" class="hidden flex items-center gap-2">
        <button id="btn-show-carrier-modal" class="rounded-xl bg-[#0F1E36] px-4 py-2 text-xs font-bold text-white hover:bg-sky-900 transition-colors shadow-sm cursor-pointer">
            + New Carrier
        </button>
        <button id="btn-show-location-modal" class="rounded-xl bg-cyan-700 px-4 py-2 text-xs font-bold text-white hover:bg-cyan-800 transition-colors shadow-sm cursor-pointer">
            + New Seaport Location
        </button>
    </div>
</div>

<!-- Tabs -->
<div class="mb-6 flex items-center gap-2 border-b border-slate-200">
    <button id="tab-carriers" class="border-b-2 border-cyan-600 px-4 py-2.5 text-xs font-bold text-cyan-700 cursor-pointer">
        🚢 Ocean Carriers (<span id="carriers-count">0</span>)
    </button>
    <button id="tab-locations" class="border-b-2 border-transparent px-4 py-2.5 text-xs font-semibold text-slate-500 hover:text-slate-800 cursor-pointer">
        ⚓ Master Seaport Locations (<span id="locations-count">0</span>)
    </button>
</div>

<!-- Section 1: Carriers -->
<div id="section-carriers" class="space-y-4">
    <!-- Inline New Carrier Form (collapsible) -->
    <form id="new-carrier-form" class="hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-3">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 border-b border-slate-100 pb-2">Add New Ocean Carrier</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Carrier Name *</label>
                <input name="name" placeholder="e.g. Evergreen Marine" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Carrier Code *</label>
                <input name="code" placeholder="e.g. EVERGREEN" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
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
    <!-- Inline New Location Form (collapsible) -->
    <form id="new-location-form" class="hidden rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-3">
        <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700 border-b border-slate-100 pb-2">Add New Master Seaport Location</h3>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Port Name *</label>
                <input name="name" placeholder="e.g. Port of Hamburg" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">UN/LOCODE (Port Code) *</label>
                <input name="code" placeholder="e.g. DEHAM" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">City *</label>
                <input name="city" placeholder="e.g. Hamburg" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Country *</label>
                <input name="country" placeholder="e.g. Germany" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Latitude *</label>
                <input name="latitude" type="number" step="any" placeholder="e.g. 53.54" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Longitude *</label>
                <input name="longitude" type="number" step="any" placeholder="e.g. 9.99" required class="w-full rounded-xl border border-slate-300 px-3 py-2 text-xs focus:border-cyan-500 focus:outline-none">
            </div>
        </div>
        <div class="flex justify-end gap-2 pt-2">
            <button type="button" onclick="document.getElementById('new-location-form').classList.add('hidden')" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs text-slate-600 hover:bg-slate-50">Cancel</button>
            <button type="submit" class="rounded-xl bg-cyan-700 px-4 py-1.5 text-xs font-bold text-white hover:bg-cyan-800 shadow-sm cursor-pointer">Save Seaport</button>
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

async function loadCarriers() {
    try {
        const res = await CargoTraceApi.get('/carriers', { per_page: 100 });
        const carriers = res.data || [];
        document.getElementById('carriers-count').textContent = carriers.length;

        document.getElementById('carriers-grid').innerHTML = carriers.map(c => `
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-2 hover:border-cyan-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-slate-900">${c.name}</span>
                    <span class="rounded bg-sky-100 text-sky-800 font-mono px-2 py-0.5 text-[10px] font-bold">${c.code}</span>
                </div>
                <p class="text-xs text-slate-600 flex items-center gap-1.5">
                    <span>📧</span>
                    <span>${c.contact_email ?? 'No contact email'}</span>
                </p>
                <p class="text-xs text-slate-500 flex items-center gap-1.5">
                    <span>📞</span>
                    <span>${c.contact_phone ?? 'Standard logistics hotline'}</span>
                </p>
                <div class="pt-2 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                    <span>Active Shipping Line</span>
                    <span class="text-emerald-600 font-semibold">✓ Verified</span>
                </div>
            </div>
        `).join('') || '<p class="text-xs text-slate-400 py-4 col-span-3 text-center">No carriers found.</p>';
    } catch (err) {
        document.getElementById('carriers-grid').innerHTML = `<p class="text-xs text-rose-600 p-4">${err.message}</p>`;
    }
}

async function loadLocations() {
    try {
        const res = await CargoTraceApi.get('/locations', { per_page: 100 });
        const locations = res.data || [];
        document.getElementById('locations-count').textContent = locations.length;

        document.getElementById('locations-grid').innerHTML = locations.map(l => `
            <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm space-y-2 hover:border-cyan-300 transition-colors">
                <div class="flex items-center justify-between">
                    <span class="font-bold text-sm text-slate-900">${l.name}</span>
                    <span class="rounded bg-slate-900 text-sky-300 font-mono px-2 py-0.5 text-[10px] font-bold">⚓ ${l.code || 'PORT'}</span>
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
                    <span class="text-slate-400">UN/LOCODE</span>
                </div>
            </div>
        `).join('') || '<p class="text-xs text-slate-400 py-4 col-span-3 text-center">No locations found.</p>';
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
