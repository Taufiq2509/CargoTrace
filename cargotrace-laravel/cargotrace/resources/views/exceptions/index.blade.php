@extends('layouts.app')

@section('title', 'Exceptions & Incidents — CargoTrace')
@section('page-title', 'Exception & Disruption Management')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Exceptions & Disruptions</h1>
        <p class="text-xs text-slate-500 mt-1">Pemantauan dan penyelesaian kendala operasional pengiriman (Customs, Cuaca, Kongesti, dsb).</p>
    </div>
</div>

<!-- Filters Bar -->
<div class="mb-6 rounded-2xl border border-slate-200/80 bg-white p-4 sm:p-5 shadow-sm space-y-3">
    <div class="flex items-center justify-between border-b border-slate-100 pb-2">
        <span class="text-xs font-bold uppercase tracking-wider text-slate-500 flex items-center gap-1.5">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-rose-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="m21.73 18-8-14a2 2 0 0 0-3.48 0l-8 14A2 2 0 0 0 4 21h16a2 2 0 0 0 1.73-3Z"/><line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/></svg>
            Filter Gangguan Operasional
        </span>
        <button type="button" id="btn-reset-exc-filter" class="text-[11px] font-semibold text-rose-600 hover:text-rose-800 hover:underline cursor-pointer">
            Reset Filter
        </button>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Status Penanganan</label>
            <select id="f-status" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="">Semua Status (All Statuses)</option>
                <option value="OPEN">OPEN (Menunggu Tindakan)</option>
                <option value="INVESTIGATING">INVESTIGATING (Dalam Penanganan)</option>
                <option value="RESOLVED">RESOLVED (Terselesaikan)</option>
            </select>
        </div>

        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Jenis Gangguan (Exception Type)</label>
            <select id="f-type" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="">Semua Tipe Kendala</option>
                <option value="CUSTOMS_HOLD">CUSTOMS_HOLD (Penahanan Pabean)</option>
                <option value="WEATHER_DELAY">WEATHER_DELAY (Cuaca Buruk)</option>
                <option value="PORT_CONGESTION">PORT_CONGESTION (Kepadatan Pelabuhan)</option>
                <option value="DAMAGED">DAMAGED (Kerusakan Kargo)</option>
                <option value="MISROUTED">MISROUTED (Salah Rute)</option>
                <option value="DOCUMENTATION_ISSUE">DOCUMENTATION_ISSUE (Masalah Dokumen)</option>
            </select>
        </div>

        <div>
            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Tingkat Keparahan (Severity)</label>
            <select id="f-severity" class="w-full rounded-xl border border-slate-300 bg-white px-3 py-2 text-xs text-slate-800 focus:border-cyan-500 focus:outline-none">
                <option value="">Semua Tingkat Keparahan</option>
                <option value="LOW">LOW</option>
                <option value="MEDIUM">MEDIUM</option>
                <option value="HIGH">HIGH</option>
            </select>
        </div>
    </div>
</div>

<div id="exceptions-table" class="overflow-hidden rounded-2xl border border-slate-200/80 bg-white shadow-sm"></div>
@endsection

@push('scripts')
<script>
const user = CargoTraceApi.getUser();
const canManage = user && ['admin', 'operator'].includes(user.role);

function statusBadge(status) {
    const colors = {
        OPEN: 'bg-rose-50 text-rose-700 border-rose-200',
        INVESTIGATING: 'bg-amber-50 text-amber-700 border-amber-200',
        RESOLVED: 'bg-emerald-50 text-emerald-700 border-emerald-200'
    };
    return `<span class="inline-block rounded-md border px-2 py-0.5 text-[10px] font-bold uppercase tracking-wide ${colors[status] || 'bg-slate-100 border-slate-200'}">${status}</span>`;
}

function severityBadge(sev) {
    const colors = {
        HIGH: 'text-rose-600 bg-rose-50 border-rose-200 font-bold',
        MEDIUM: 'text-amber-600 bg-amber-50 border-amber-200 font-semibold',
        LOW: 'text-sky-600 bg-sky-50 border-sky-200 font-medium',
    };
    return `<span class="inline-block rounded border px-2 py-0.5 text-[10px] uppercase font-mono ${colors[sev] || 'text-slate-600'}">${sev}</span>`;
}

function fmt(dt) { return dt ? new Date(dt).toLocaleString('id-ID', { dateStyle: 'short', timeStyle: 'short' }) : '—'; }

async function load() {
    try {
        const params = {
            status: document.getElementById('f-status').value,
            type: document.getElementById('f-type').value,
            severity: document.getElementById('f-severity').value,
            per_page: 50
        };

        const res = await CargoTraceApi.get('/exceptions', params);
        const exceptions = res.data || [];

        const rows = exceptions.map(x => `
            <tr class="border-t border-slate-100 hover:bg-slate-50/80 transition-colors">
                <td class="px-5 py-3.5 text-xs font-bold">
                    <a class="text-cyan-700 hover:underline flex items-center gap-1.5" href="/shipments/${x.shipment_id}">
                        <span>📦</span>
                        <span>${x.shipment_number || '#' + x.shipment_id}</span>
                    </a>
                </td>
                <td class="px-5 py-3.5 text-xs text-slate-800 font-semibold">${x.type.replace('_', ' ')}</td>
                <td class="px-5 py-3.5">${severityBadge(x.severity)}</td>
                <td class="px-5 py-3.5">${statusBadge(x.status)}</td>
                <td class="px-5 py-3.5 text-xs text-slate-500 font-mono">${fmt(x.detected_at)}</td>
                <td class="px-5 py-3.5 text-xs font-mono ${x.resolved_at ? 'text-emerald-700 font-semibold' : 'text-slate-400'}">
                    ${fmt(x.resolved_at)}
                </td>
                <td class="px-5 py-3.5 text-xs text-slate-600">${x.reported_by ?? 'System'}</td>
                <td class="px-5 py-3.5 text-right text-xs">
                    ${canManage && x.status !== 'RESOLVED' ? `
                        <div class="inline-flex items-center gap-1.5">
                            ${x.status === 'OPEN' ? `
                                <button data-id="${x.id}" data-status="INVESTIGATING" class="act-btn rounded bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-2 py-1 text-[10px] font-bold transition-colors cursor-pointer">
                                    Investigate
                                </button>
                            ` : ''}
                            <button data-id="${x.id}" data-status="RESOLVED" class="act-btn rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-2 py-1 text-[10px] font-bold transition-colors cursor-pointer">
                                Resolve
                            </button>
                        </div>
                    ` : `<span class="text-[11px] text-slate-400">Terselesaikan</span>`}
                </td>
            </tr>
        `).join('');

        document.getElementById('exceptions-table').innerHTML = `
            <table class="w-full min-w-[850px] text-left">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3">Shipment #</th>
                        <th class="px-5 py-3">Type</th>
                        <th class="px-5 py-3">Severity</th>
                        <th class="px-5 py-3">Status</th>
                        <th class="px-5 py-3">Detected At</th>
                        <th class="px-5 py-3">Resolved At</th>
                        <th class="px-5 py-3">Reported By</th>
                        <th class="px-5 py-3 text-right">Action</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">${rows || '<tr><td class="px-5 py-8 text-center text-xs text-slate-400" colspan="8">Tidak ada catatan exception yang sesuai dengan filter.</td></tr>'}</tbody>
            </table>`;

        document.querySelectorAll('.act-btn').forEach(btn => btn.addEventListener('click', async () => {
            const nextStatus = btn.dataset.status;
            try {
                await CargoTraceApi.patch(`/exceptions/${btn.dataset.id}`, { status: nextStatus });
                load();
            } catch (err) {
                alert(err.message || 'Gagal mengubah status exception');
            }
        }));
    } catch (err) {
        document.getElementById('exceptions-table').innerHTML = `<p class="p-6 text-center text-xs text-rose-600">${err.message}</p>`;
    }
}

['f-status', 'f-type', 'f-severity'].forEach(id => {
    document.getElementById(id).addEventListener('change', load);
});

document.getElementById('btn-reset-exc-filter').addEventListener('click', () => {
    document.getElementById('f-status').value = '';
    document.getElementById('f-type').value = '';
    document.getElementById('f-severity').value = '';
    load();
});

load();
</script>
@endpush
