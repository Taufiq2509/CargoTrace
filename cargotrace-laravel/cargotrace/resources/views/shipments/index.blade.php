@extends('layouts.app')

@section('title', 'Shipments — CargoTrace')
@section('page-title', 'Shipment Management')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 id="shipments-page-title" class="text-2xl font-bold text-slate-900">Shipments</h1>
        <p id="shipments-page-desc" class="text-xs text-slate-500 mt-1">Sistem manajemen dan pemantauan siklus hidup pengiriman kargo maritim global.</p>
    </div>
    <a href="/shipments/create" id="create-link"
       class="hidden inline-flex items-center gap-2 rounded-xl bg-[#0F1E36] px-4 py-2.5 text-xs font-bold text-white hover:bg-sky-900 transition-colors shadow-sm">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 5v14"/><path d="M5 12h14"/></svg>
        <span>New Shipment</span>
    </a>
</div>

<!-- Comprehensive Search & Filter Panel (Slide 10 Requirements) -->
<div class="mb-6 rounded-2xl border border-slate-200/80 bg-white p-4 sm:p-5 shadow-sm space-y-3">
    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-cyan-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
            Filter & Pencarian Kargo (Server-Side)
        </span>
        <button type="button" id="btn-reset-filters" class="text-[11px] font-semibold text-rose-600 hover:text-rose-800 hover:underline cursor-pointer">
            Reset Filter
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 text-xs">
        <!-- Search Keyword -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Nomor Kargo / Kata Kunci</label>
            <input id="f-search" type="text" placeholder="e.g. SHP or electronics"
                   class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 placeholder-slate-400 focus:border-cyan-500 focus:outline-none">
        </div>

        <!-- Transport Mode Filter -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Moda Transportasi</label>
            <select id="f-mode" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="">Semua Moda Transportasi</option>
                <option value="AIR">✈️ AIR (Pesawat Kargo)</option>
                <option value="ROAD">🚛 ROAD (Truk Logistik Darat)</option>
                <option value="SEA">🚢 SEA (Kapal Laut)</option>
                <option value="MULTI_MODAL">🔄 MULTI_MODAL (Intermodal)</option>
            </select>
        </div>

        <!-- Cargo Category Filter -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Kategori Kargo</label>
            <select id="f-category" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="">Semua Kategori Kargo</option>
                <option value="AUTOMOTIVE">🚗 Komponen Otomotif</option>
                <option value="ELECTRONICS">🔌 Semikonduktor & Elektronik</option>
                <option value="EV_BATTERY">⚡ Baterai Kendaraan Listrik (EV)</option>
                <option value="PRECISION_TECH">🎯 Sensor LiDAR & ADAS Presisi</option>
            </select>
        </div>

        <!-- Status Filter -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status Pengiriman</label>
            <select id="f-status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="">Semua Status</option>
                <option value="CREATED">CREATED</option>
                <option value="BOOKED">BOOKED</option>
                <option value="PICKED_UP">PICKED_UP</option>
                <option value="IN_TRANSIT">IN_TRANSIT</option>
                <option value="DELIVERED">DELIVERED</option>
                <option value="CANCELLED">CANCELLED</option>
            </select>
        </div>

        <!-- Carrier Filter -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Jasa Angkut / Carrier</label>
            <select id="f-carrier" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="">Semua Carrier</option>
            </select>
        </div>

        <!-- Sorting -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Urutkan Berdasarkan</label>
            <select id="f-sort" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="created_at:desc">Terbaru (Newest First)</option>
                <option value="created_at:asc">Terlama (Oldest First)</option>
                <option value="expected_arrival:asc">Estimasi Tiba (Terdekat)</option>
                <option value="expected_arrival:desc">Estimasi Tiba (Terjauh)</option>
            </select>
        </div>

        <!-- Origin Hub Filter -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Lokasi Asal (Origin Hub)</label>
            <select id="f-origin" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="">Semua Lokasi Asal</option>
            </select>
        </div>

        <!-- Destination Hub Filter -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Lokasi Tujuan (Dest Hub)</label>
            <select id="f-destination" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="">Semua Lokasi Tujuan</option>
            </select>
        </div>

        <!-- Date Range: From -->
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Keberangkatan Dari (Date From)</label>
            <input id="f-date-from" type="date"
                   class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
        </div>

        <!-- Date Range: To & Delay Checkbox -->
        <div class="flex items-end gap-3">
            <div class="flex-1">
                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Kedatangan Hingga (Date To)</label>
                <input id="f-date-to" type="date"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
            </div>
            <label class="inline-flex items-center gap-1.5 pb-2 text-xs text-slate-700 cursor-pointer select-none">
                <input id="f-delayed" type="checkbox" class="h-4 w-4 rounded border-slate-300 text-cyan-600 focus:ring-cyan-500">
                <span class="font-medium whitespace-nowrap">Delayed only</span>
            </label>
        </div>
    </div>
</div>

<!-- Shipments Table -->
<div id="shipments-table" class="overflow-x-auto rounded-2xl border border-slate-200/80 bg-white shadow-sm"></div>

<!-- Pagination -->
<div id="pagination" class="mt-4 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500"></div>
@endsection

@push('scripts')
<script>
const user = CargoTraceApi.getUser();
const role = user && user.role ? user.role.toLowerCase() : 'admin';

const pageTitle = document.getElementById('shipments-page-title');
const pageDesc = document.getElementById('shipments-page-desc');

if (role === 'customer') {
    if (pageTitle) pageTitle.textContent = 'My Shipments (Pengiriman Kargo Saya)';
    if (pageDesc) pageDesc.textContent = 'Daftar pengiriman kargo milik akun Anda dengan status perjalanan, estimasi tiba (ETA), dan rute laut.';
} else if (role === 'operator') {
    if (pageTitle) pageTitle.textContent = 'Operational Shipments (Pengiriman Operasional)';
    if (pageDesc) pageDesc.textContent = 'Kelola pengiriman operasional, perbarui status kargo, dan rekam riwayat tracking perjalanan.';
} else {
    if (pageTitle) pageTitle.textContent = 'All Shipments (Global Fleet)';
    if (pageDesc) pageDesc.textContent = 'Monitoring dan administrasi seluruh pengiriman internasional antar benua.';
}

if (['admin', 'operator'].includes(role)) {
    document.getElementById('create-link').classList.remove('hidden');
}

function statusBadge(status) {
    const colors = {
        CREATED: 'bg-slate-100 text-slate-700 border-slate-200',
        BOOKED: 'bg-blue-50 text-blue-700 border-blue-200',
        PICKED_UP: 'bg-indigo-50 text-indigo-700 border-indigo-200',
        IN_TRANSIT: 'bg-amber-50 text-amber-700 border-amber-200',
        DELIVERED: 'bg-emerald-50 text-emerald-700 border-emerald-200',
        CANCELLED: 'bg-rose-50 text-rose-700 border-rose-200',
    };
    return `<span class="inline-block rounded-md border px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide ${colors[status] || 'bg-slate-100 text-slate-700 border-slate-200'}">${status}</span>`;
}

let currentPage = 1;

// Populate filter dropdowns from backend
(async () => {
    try {
        const [carriersRes, locationsRes] = await Promise.all([
            CargoTraceApi.get('/carriers', { per_page: 100 }).catch(() => ({ data: [] })),
            CargoTraceApi.get('/locations', { per_page: 100 }).catch(() => ({ data: [] })),
        ]);

        const carrierSel = document.getElementById('f-carrier');
        (carriersRes.data || []).forEach(c => {
            const opt = document.createElement('option');
            opt.value = c.id;
            opt.textContent = `${c.name} (${c.code})`;
            carrierSel.appendChild(opt);
        });

        const originSel = document.getElementById('f-origin');
        const destSel = document.getElementById('f-destination');
        (locationsRes.data || []).forEach(l => {
            const opt1 = document.createElement('option');
            opt1.value = l.id;
            opt1.textContent = `[${l.code || 'PORT'}] ${l.name} (${l.city})`;
            originSel.appendChild(opt1);

            const opt2 = document.createElement('option');
            opt2.value = l.id;
            opt2.textContent = `[${l.code || 'PORT'}] ${l.name} (${l.city})`;
            destSel.appendChild(opt2);
        });
    } catch (e) {
        console.error('Filter dropdown error:', e);
    }
})();

// Prefill from ?search= if any
const presetSearch = new URLSearchParams(window.location.search).get('search');
if (presetSearch) document.getElementById('f-search').value = presetSearch;

async function loadShipments(page = 1) {
    currentPage = page;
    const [sortBy, sortDir] = document.getElementById('f-sort').value.split(':');

    const params = {
        search: document.getElementById('f-search').value.trim(),
        status: document.getElementById('f-status').value,
        transport_mode: document.getElementById('f-mode')?.value || '',
        cargo_category: document.getElementById('f-category')?.value || '',
        carrier_id: document.getElementById('f-carrier').value,
        origin_location_id: document.getElementById('f-origin').value,
        destination_location_id: document.getElementById('f-destination').value,
        date_from: document.getElementById('f-date-from').value,
        date_to: document.getElementById('f-date-to').value,
        delayed_only: document.getElementById('f-delayed').checked ? 1 : '',
        sort_by: sortBy,
        sort_dir: sortDir,
        page,
        per_page: 10,
    };

    try {
        const res = await CargoTraceApi.get('/shipments', params);
        const shipments = res.data || [];
        const meta = res.meta || {};

        const rows = shipments.map(s => {
            const mode = (s.transport_mode || 'SEA').toUpperCase();
            const modeIcon = mode === 'AIR' ? '✈️' : (mode === 'ROAD' ? '🚛' : '🚢');
            const modeBg = mode === 'AIR' ? 'bg-purple-100 text-purple-800 border-purple-200' : (mode === 'ROAD' ? 'bg-amber-100 text-amber-800 border-amber-200' : 'bg-sky-100 text-sky-800 border-sky-200');

            const CAT_ICONS = {
                AUTOMOTIVE: '🚗',
                ELECTRONICS: '🔌',
                EV_BATTERY: '⚡',
                PRECISION_TECH: '🎯',
            };
            const catIcon = CAT_ICONS[s.cargo_category] || '📦';
            const catLabel = s.cargo_category ? s.cargo_category.replace('_', ' ') : 'AUTOMOTIVE';

            return `
            <tr class="border-t border-slate-100 hover:bg-slate-50/80 transition-colors">
                <td class="px-5 py-3.5 text-xs font-bold whitespace-nowrap">
                    <a class="text-cyan-700 hover:text-cyan-900 hover:underline inline-flex items-center gap-1.5 whitespace-nowrap" href="/shipments/${s.id}">
                        <span class="rounded px-1.5 py-0.5 text-[10px] font-bold border ${modeBg}">${modeIcon}</span>
                        <span>${s.shipment_number}</span>
                    </a>
                </td>
                <td class="px-5 py-3.5 text-xs text-slate-700 font-medium whitespace-nowrap">
                    <div>${s.customer ? s.customer.name : '—'}</div>
                    <div class="text-[10px] text-slate-400 font-mono">${s.vehicle_identifier ? s.vehicle_identifier.split(' ')[0] : ''}</div>
                </td>
                <td class="px-5 py-3.5 text-xs text-slate-600 whitespace-nowrap">
                    <span class="font-bold text-slate-800">[${s.origin?.code || 'HUB'}]</span> ${s.origin?.city || '—'}
                    <span class="text-slate-400 mx-1">➔</span>
                    <span class="font-bold text-slate-800">[${s.destination?.code || 'HUB'}]</span> ${s.destination?.city || '—'}
                </td>
                <td class="px-5 py-3.5 text-xs text-slate-700 whitespace-nowrap">
                    <div>${s.carrier ? s.carrier.name : '—'}</div>
                    <div class="inline-flex items-center gap-1 text-[10px] font-semibold text-slate-500">
                        <span>${catIcon}</span>
                        <span>${catLabel}</span>
                    </div>
                </td>
                <td class="px-5 py-3.5 whitespace-nowrap">${statusBadge(s.current_status)}</td>
                <td class="px-5 py-3.5 text-xs whitespace-nowrap">
                    ${s.is_delayed
                        ? `<span class="inline-flex items-center gap-1 font-bold text-rose-600 bg-rose-50 px-2 py-0.5 rounded border border-rose-200">
                            ⚠️ Delayed (${s.delay_severity || 'HIGH'})
                           </span>`
                        : `<span class="inline-flex items-center gap-1 font-medium text-emerald-600">
                            ✓ On Time
                           </span>`
                    }
                </td>
                <td class="px-5 py-3.5 text-xs text-slate-500 font-mono whitespace-nowrap">
                    ${s.open_exceptions_count > 0
                        ? `<span class="font-bold text-rose-600">${s.open_exceptions_count} Open</span>`
                        : `<span class="text-slate-400">0</span>`}
                </td>
                <td class="px-5 py-3.5 text-right text-xs whitespace-nowrap">
                    <a href="/shipments/${s.id}" class="rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 px-2.5 py-1 font-medium transition-colors">
                        Details →
                    </a>
                </td>
            </tr>
            `;
        }).join('');

        document.getElementById('shipments-table').innerHTML = `
            <table class="w-full min-w-[950px] text-left">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 whitespace-nowrap">Shipment #</th>
                        <th class="px-5 py-3 whitespace-nowrap">Customer</th>
                        <th class="px-5 py-3 whitespace-nowrap">Route (Origin ➔ Dest)</th>
                        <th class="px-5 py-3 whitespace-nowrap">Carrier</th>
                        <th class="px-5 py-3 whitespace-nowrap">Status</th>
                        <th class="px-5 py-3 whitespace-nowrap">SLA Status</th>
                        <th class="px-5 py-3 whitespace-nowrap">Exceptions</th>
                        <th class="px-5 py-3 text-right whitespace-nowrap min-w-[100px]">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">${rows || '<tr><td colspan="8" class="p-8 text-center text-slate-400 text-xs">Tidak ada data kargo yang sesuai dengan filter.</td></tr>'}</tbody>
            </table>
        `;

        renderPagination(meta);
    } catch (err) {
        document.getElementById('shipments-table').innerHTML = `<p class="p-6 text-center text-xs text-rose-600">${err.message}</p>`;
    }
}

function renderPagination(meta) {
    const el = document.getElementById('pagination');
    if (!meta || !meta.total) {
        el.innerHTML = '';
        return;
    }

    const current = meta.current_page || 1;
    const last = meta.last_page || 1;
    const total = meta.total || 0;
    const from = meta.from || 1;
    const to = meta.to || total;

    el.innerHTML = `
        <div>Menampilkan <strong class="text-slate-800">${from}–${to}</strong> dari total <strong class="text-slate-800">${total}</strong> pengiriman kargo</div>
        <div class="flex items-center gap-1.5">
            <button ${current <= 1 ? 'disabled class="opacity-40 cursor-not-allowed"' : ''}
                    onclick="loadShipments(${current - 1})"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                ← Prev
            </button>
            <span class="px-2 text-xs font-medium text-slate-600">Hal ${current} / ${last}</span>
            <button ${current >= last ? 'disabled class="opacity-40 cursor-not-allowed"' : ''}
                    onclick="loadShipments(${current + 1})"
                    class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                Next →
            </button>
        </div>
    `;
}

// Event Listeners for Filter Inputs
['f-search', 'f-date-from', 'f-date-to'].forEach(id => {
    let timeout;
    document.getElementById(id).addEventListener('input', () => {
        clearTimeout(timeout);
        timeout = setTimeout(() => loadShipments(1), 300);
    });
});

['f-status', 'f-mode', 'f-category', 'f-carrier', 'f-origin', 'f-destination', 'f-sort', 'f-delayed'].forEach(id => {
    const el = document.getElementById(id);
    if (el) el.addEventListener('change', () => loadShipments(1));
});

// Reset Filter Button
document.getElementById('btn-reset-filters').addEventListener('click', () => {
    document.getElementById('f-search').value = '';
    document.getElementById('f-status').value = '';
    if (document.getElementById('f-mode')) document.getElementById('f-mode').value = '';
    if (document.getElementById('f-category')) document.getElementById('f-category').value = '';
    document.getElementById('f-carrier').value = '';
    document.getElementById('f-origin').value = '';
    document.getElementById('f-destination').value = '';
    document.getElementById('f-date-from').value = '';
    document.getElementById('f-date-to').value = '';
    document.getElementById('f-delayed').checked = false;
    document.getElementById('f-sort').value = 'created_at:desc';
    loadShipments(1);
});

// Read initial URL query parameters
const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('delayed_only') === '1' || urlParams.get('delayed') === '1') {
    const fDelayed = document.getElementById('f-delayed');
    if (fDelayed) fDelayed.checked = true;
}
if (urlParams.get('status')) {
    const fStatus = document.getElementById('f-status');
    if (fStatus) fStatus.value = urlParams.get('status');
}
if (urlParams.get('search')) {
    const fSearch = document.getElementById('f-search');
    if (fSearch) fSearch.value = urlParams.get('search');
}

loadShipments(1);
</script>
@endpush
