@extends('layouts.app')

@section('title', 'New Shipment — CargoTrace')
@section('page-title', 'Create New Shipment')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Create New Shipment</h1>
            <p class="text-xs text-slate-500 mt-1">Registrasi kargo dan kontainer pengiriman maritim baru dalam sistem CargoTrace.</p>
        </div>
        <a href="/shipments" class="rounded-xl border border-slate-300 bg-white px-4 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors shadow-xs">
            ← Back to Shipments
        </a>
    </div>

    <form id="shipment-form" class="space-y-6">
        <!-- Section 1: Customer & Carrier -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
                1. Customer, Carrier & Multi-Modal Mode
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Customer (Shipper / Consignee) *
                    </label>
                    <select name="customer_id" id="f-customer" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                        <option value="">Loading customers...</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Carrier Mitra Logistik *
                    </label>
                    <select name="carrier_id" id="f-carrier" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                        <option value="">Loading carriers...</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Moda Transportasi Utama *
                    </label>
                    <select name="transport_mode" id="f-transport-mode" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                        <option value="AIR">✈️ AIR (Pesawat Kargo)</option>
                        <option value="ROAD">🚛 ROAD (Truk Logistik Darat)</option>
                        <option value="SEA" selected>🚢 SEA (Kapal Laut)</option>
                        <option value="MULTI_MODAL">🔄 MULTI_MODAL (Intermodal)</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Kategori Barang *
                    </label>
                    <select name="cargo_category" id="f-cargo-category" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                        <option value="AUTOMOTIVE">🚗 Komponen Otomotif & Powertrain</option>
                        <option value="ELECTRONICS">🔌 Semikonduktor & Elektronik</option>
                        <option value="EV_BATTERY">⚡ Baterai Kendaraan Listrik (EV)</option>
                        <option value="PRECISION_TECH">🎯 Sensor LiDAR & ADAS Presisi</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 2: Origin, Destination & Schedule -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
                2. Route & Schedule (Pelabuhan Asal, Tujuan & Jadwal)
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Origin Seaport (Pelabuhan Asal) *
                    </label>
                    <select name="origin_location_id" id="f-origin" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                        <option value="">Loading origin ports...</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Destination Seaport (Pelabuhan Tujuan) *
                    </label>
                    <select name="destination_location_id" id="f-destination" required
                            class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                        <option value="">Loading destination ports...</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Expected Departure Date & Time *
                    </label>
                    <input name="expected_departure" id="f-expected-dep" type="datetime-local" required
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Expected Arrival Date & Time (SLA Target) *
                    </label>
                    <input name="expected_arrival" id="f-expected-arr" type="datetime-local" required
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                </div>

                <!-- Smart Route ETA Forecasting Box -->
                <div id="route-forecast-box" class="hidden rounded-xl border border-sky-200 bg-gradient-to-r from-sky-50 via-cyan-50 to-indigo-50/40 p-4 sm:col-span-2 shadow-sm">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="flex items-start gap-3">
                            <div class="p-2.5 rounded-xl bg-sky-600 text-white shadow-sm mt-0.5">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="text-xs font-bold text-sky-950 uppercase tracking-wider">Predictive Route & ETA Forecast Engine</span>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold bg-sky-200/80 text-sky-800">Great-Circle Haversine</span>
                                </div>
                                <p class="text-xs text-sky-900 mt-1">
                                    Estimasi Jarak Pelayaran: <strong id="forecast-dist" class="font-bold text-sky-700">0 NM</strong> • Durasi: <strong id="forecast-days" class="font-bold text-sky-700">0 hari</strong>
                                </p>
                                <p class="text-[11px] text-sky-700 mt-0.5">
                                    Rekomendasi Waktu Tiba: <strong id="forecast-eta-str" class="text-slate-900 font-bold">-</strong>
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" id="btn-apply-forecast"
                                    class="rounded-xl bg-sky-600 hover:bg-sky-700 text-white text-xs font-bold px-4 py-2.5 transition-colors shadow-sm cursor-pointer whitespace-nowrap">
                                Gunakan Rekomendasi ETA
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 3: Cargo Specifications -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-4">
            <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide border-b border-slate-100 pb-2">
                3. Cargo Specifications (Spesifikasi Muatan Kargo)
            </h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Cargo Type / Detail Muatan *
                    </label>
                    <input name="cargo_type" placeholder="e.g. Microchips, Powertrain Parts" required
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Nama / Registrasi Armada (Vehicle ID)
                    </label>
                    <input name="vehicle_identifier" placeholder="e.g. Boeing 777F #PK-CRG, Scania R500"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Total Weight (kg)
                    </label>
                    <input name="weight_kg" type="number" step="0.01" min="0" placeholder="e.g. 14200.5"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                </div>

                <div>
                    <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-1">
                        Volume (CBM)
                    </label>
                    <input name="volume_cbm" type="number" step="0.01" min="0" placeholder="e.g. 65.4"
                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                </div>
            </div>
        </div>

        <!-- Section 4: Shipment Items (Manifest Barang - Slide 11) -->
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-2">
                <div>
                    <h2 class="text-sm font-bold text-slate-800 uppercase tracking-wide">
                        4. Cargo Manifest & Items (<code class="text-cyan-700">shipment_items</code>)
                    </h2>
                    <p class="text-[11px] text-slate-500">Rincian komoditas barang kargo di dalam kontainer.</p>
                </div>
                <button type="button" id="btn-add-item"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-sky-50 px-3 py-1.5 text-xs font-bold text-sky-700 hover:bg-sky-100 transition-colors border border-sky-200 cursor-pointer">
                    + Add Item
                </button>
            </div>

            <div id="items-container" class="space-y-3">
                <!-- Dynamically rendered item rows -->
            </div>
        </div>

        <!-- Error Summary -->
        <div id="form-errors" class="hidden rounded-2xl bg-rose-50 border border-rose-200 p-4 text-xs text-rose-700 space-y-1"></div>

        <!-- Actions -->
        <div class="flex items-center justify-end gap-3 pt-2">
            <a href="/shipments" class="rounded-xl border border-slate-300 bg-white px-5 py-2.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 transition-colors">
                Cancel
            </a>
            <button type="submit" id="btn-submit"
                    class="rounded-xl bg-[#0F1E36] px-6 py-2.5 text-xs font-bold text-white hover:bg-sky-900 transition-colors shadow-sm cursor-pointer">
                Create Shipment
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const user = CargoTraceApi.getUser();
if (!user || !['admin', 'operator'].includes(user.role)) {
    window.location.href = '/shipments';
}

let itemIndex = 0;

function addItemRow(name = '', qty = 1, weight = '', desc = '') {
    const container = document.getElementById('items-container');
    const rowId = `item-row-${itemIndex++}`;
    const div = document.createElement('div');
    div.id = rowId;
    div.className = 'grid grid-cols-1 sm:grid-cols-12 gap-2.5 p-3 rounded-xl bg-slate-50 border border-slate-200/70 items-center';
    div.innerHTML = `
        <div class="sm:col-span-4">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Item Name / Part *</label>
            <input type="text" name="items[${itemIndex}][item_name]" value="${name}" required placeholder="e.g. Circuit Boards Box #1"
                   class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-cyan-500">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Qty *</label>
            <input type="number" name="items[${itemIndex}][quantity]" value="${qty}" min="1" required
                   class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-cyan-500">
        </div>
        <div class="sm:col-span-2">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Weight (kg)</label>
            <input type="number" step="0.01" name="items[${itemIndex}][weight_kg]" value="${weight}" placeholder="e.g. 50"
                   class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-cyan-500">
        </div>
        <div class="sm:col-span-3">
            <label class="block text-[10px] font-bold text-slate-500 uppercase mb-0.5">Description / SKU</label>
            <input type="text" name="items[${itemIndex}][description]" value="${desc}" placeholder="Pallet ID / Batch"
                   class="w-full rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-xs text-slate-800 focus:outline-none focus:border-cyan-500">
        </div>
        <div class="sm:col-span-1 flex items-end justify-center pt-3 sm:pt-0">
            <button type="button" onclick="document.getElementById('${rowId}').remove()" title="Hapus Item"
                    class="p-1.5 rounded-lg text-rose-500 hover:bg-rose-100 hover:text-rose-700 transition-colors cursor-pointer">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 6h18"/><path d="M19 6v14c0 1-1 2-2 2H7c-1 0-2-1-2-2V6"/><path d="M8 6V4c0-1 1-2 2-2h4c1 0 2 1 2 2v2"/></svg>
            </button>
        </div>
    `;
    container.appendChild(div);
}

document.getElementById('btn-add-item').addEventListener('click', () => addItemRow());

(async () => {
    try {
        // Fetch all required resources concurrently
        const [usersRes, carriersRes, locationsRes] = await Promise.all([
            CargoTraceApi.get('/users').catch(() => ({ data: [] })),
            CargoTraceApi.get('/carriers', { per_page: 100 }),
            CargoTraceApi.get('/locations', { per_page: 100 }),
        ]);

        // Filter customers
        const allUsers = usersRes.data || [];
        const customers = allUsers.filter(u => u.role === 'customer');
        const customerSelect = document.getElementById('f-customer');
        if (customers.length > 0) {
            customerSelect.innerHTML = `<option value="">Select customer shipper...</option>` +
                customers.map(c => `<option value="${c.id}">${c.name} (${c.email})</option>`).join('');
        } else {
            customerSelect.innerHTML = `<option value="">Tidak ada akun customer</option>`;
        }

        // Carriers
        const carrierSelect = document.getElementById('f-carrier');
        carrierSelect.innerHTML = `<option value="">Select ocean carrier...</option>` +
            (carriersRes.data || []).map(c => `<option value="${c.id}">${c.name} (${c.code})</option>`).join('');

        // Locations
        const locations = locationsRes.data || [];
        const originSelect = document.getElementById('f-origin');
        const destSelect = document.getElementById('f-destination');
        const locOptions = `<option value="">Select seaport...</option>` +
            locations.map(l => `<option value="${l.id}">[${l.code || 'PORT'}] ${l.name} (${l.city}, ${l.country})</option>`).join('');
        originSelect.innerHTML = locOptions;
        destSelect.innerHTML = locOptions;

        // Default item row
        addItemRow('Standard Freight Package A', 10, '500.00', 'Palletized components');

        // Prepopulate default times (now + 1 day, now + 14 days)
        const now = new Date();
        const departure = new Date(now.getTime() + 24 * 3600 * 1000);
        const arrival = new Date(now.getTime() + 14 * 24 * 3600 * 1000);
        document.getElementById('f-expected-dep').value = departure.toISOString().slice(0, 16);
        document.getElementById('f-expected-arr').value = arrival.toISOString().slice(0, 16);

        // Initial check if defaults exist
        if (originSelect.value && destSelect.value) {
            checkRouteForecast();
        }

    } catch (err) {
        console.error('Initialization error:', err);
    }
})();

// Route & SLA Forecasting Engine Handler
let currentForecastEtaIso = null;

async function checkRouteForecast() {
    const originId = document.getElementById('f-origin').value;
    const destId = document.getElementById('f-destination').value;
    const depVal = document.getElementById('f-expected-dep').value;
    const forecastBox = document.getElementById('route-forecast-box');

    if (!originId || !destId || originId === destId) {
        forecastBox.classList.add('hidden');
        return;
    }

    try {
        const res = await CargoTraceApi.post('/forecast/route', {
            origin_location_id: originId,
            destination_location_id: destId,
            departure_date: depVal || null
        });

        if (res && res.data) {
            const data = res.data;
            currentForecastEtaIso = data.forecasted_arrival;
            document.getElementById('forecast-dist').textContent = `${Number(data.distance_nm).toLocaleString()} NM (${Number(data.distance_km).toLocaleString()} km)`;
            document.getElementById('forecast-days').textContent = `${data.estimated_transit_days} hari (${data.transit_days_sea}h pelayaran + ${data.port_buffer_days}h handling)`;
            document.getElementById('forecast-eta-str').textContent = data.forecasted_arrival_formatted;
            forecastBox.classList.remove('hidden');
        }
    } catch (e) {
        console.warn('Forecast fetch failed:', e);
    }
}

document.getElementById('f-origin').addEventListener('change', checkRouteForecast);
document.getElementById('f-destination').addEventListener('change', checkRouteForecast);
document.getElementById('f-expected-dep').addEventListener('change', checkRouteForecast);

document.getElementById('btn-apply-forecast').addEventListener('click', () => {
    if (currentForecastEtaIso) {
        const d = new Date(currentForecastEtaIso);
        const pad = n => String(n).padStart(2, '0');
        const formatted = `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}`;
        document.getElementById('f-expected-arr').value = formatted;

        const btn = document.getElementById('btn-apply-forecast');
        const origText = btn.textContent;
        btn.textContent = '✓ Rekomendasi Diterapkan!';
        btn.classList.remove('bg-sky-600', 'hover:bg-sky-700');
        btn.classList.add('bg-emerald-600', 'hover:bg-emerald-700');
        setTimeout(() => {
            btn.textContent = origText;
            btn.classList.remove('bg-emerald-600', 'hover:bg-emerald-700');
            btn.classList.add('bg-sky-600', 'hover:bg-sky-700');
        }, 1600);
    }
});

document.getElementById('shipment-form').addEventListener('submit', async (e) => {
    e.preventDefault();
    const btnSubmit = document.getElementById('btn-submit');
    const errorsEl = document.getElementById('form-errors');
    errorsEl.classList.add('hidden');
    errorsEl.innerHTML = '';

    btnSubmit.disabled = true;
    btnSubmit.textContent = 'Saving shipment...';

    const form = new FormData(e.target);
    const payload = {
        customer_id: form.get('customer_id'),
        carrier_id: form.get('carrier_id'),
        transport_mode: form.get('transport_mode') || 'SEA',
        cargo_category: form.get('cargo_category') || 'AUTOMOTIVE',
        vehicle_identifier: form.get('vehicle_identifier') || null,
        origin_location_id: form.get('origin_location_id'),
        destination_location_id: form.get('destination_location_id'),
        cargo_type: form.get('cargo_type'),
        weight_kg: form.get('weight_kg') || null,
        volume_cbm: form.get('volume_cbm') || null,
        expected_departure: form.get('expected_departure'),
        expected_arrival: form.get('expected_arrival'),
        items: []
    };

    // Collect dynamic item rows
    const container = document.getElementById('items-container');
    const rows = container.children;
    for (let r of rows) {
        const nameInput = r.querySelector('input[name*="[item_name]"]');
        const qtyInput = r.querySelector('input[name*="[quantity]"]');
        const weightInput = r.querySelector('input[name*="[weight_kg]"]');
        const descInput = r.querySelector('input[name*="[description]"]');

        if (nameInput && nameInput.value.trim()) {
            payload.items.push({
                item_name: nameInput.value.trim(),
                quantity: parseInt(qtyInput ? qtyInput.value : 1, 10),
                weight_kg: weightInput && weightInput.value ? parseFloat(weightInput.value) : null,
                description: descInput ? descInput.value.trim() : null,
            });
        }
    }

    try {
        const res = await CargoTraceApi.post('/shipments', payload);
        const createdId = res.data ? res.data.id : res.id;
        window.location.href = `/shipments/${createdId}`;
    } catch (err) {
        btnSubmit.disabled = false;
        btnSubmit.textContent = 'Create Shipment';
        errorsEl.classList.remove('hidden');

        if (err.errors) {
            const list = Object.values(err.errors).flat().map(msg => `<li>${msg}</li>`).join('');
            errorsEl.innerHTML = `<p class="font-bold">Validation Error:</p><ul class="list-disc list-inside mt-1">${list}</ul>`;
        } else {
            errorsEl.innerHTML = `<p class="font-bold">Error:</p><p class="mt-1">${err.message || 'Failed to create shipment'}</p>`;
        }
    }
});
</script>
@endpush
