@extends('layouts.app')

@section('title', 'Exceptions & Incidents — CargoTrace')
@section('page-title', 'Exception & Disruption Management')

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h1 id="exceptions-page-title" class="text-2xl font-bold text-slate-900">Exceptions & Disruptions</h1>
        <p id="exceptions-page-desc" class="text-xs text-slate-500 mt-1">Pemantauan dan penyelesaian kendala operasional pengiriman (Customs, Cuaca, Kongesti, dsb).</p>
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

<div id="exceptions-table" class="overflow-x-auto rounded-2xl border border-slate-200/80 bg-white shadow-sm"></div>

<!-- AI Exception Resolution Copilot Modal -->
<div id="ai-exception-modal" class="fixed inset-0 z-[9999] hidden bg-slate-950/80 backdrop-blur-md p-3 sm:p-6 overflow-y-auto flex items-center justify-center animate-in fade-in duration-200">
    <div class="relative w-full max-w-3xl overflow-hidden rounded-3xl bg-slate-900 border border-cyan-500/30 shadow-2xl my-auto text-white">
        <!-- Close Button -->
        <button onclick="closeAiExceptionModal()" class="absolute top-4 right-4 z-20 flex h-8 w-8 items-center justify-center rounded-full bg-white/10 text-white backdrop-blur-md hover:bg-white/20 transition-colors shadow-md cursor-pointer" title="Tutup (Esc)">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>

        <!-- Header -->
        <div class="bg-gradient-to-r from-[#0B1727] via-[#0F2E52] to-[#0A3D62] p-6 border-b border-cyan-500/20">
            <div class="flex flex-wrap items-center gap-2 mb-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-400/20 px-2.5 py-0.5 text-[10px] font-black uppercase tracking-wider text-cyan-300 border border-cyan-400/30">
                    <span class="h-1.5 w-1.5 rounded-full bg-cyan-400 animate-pulse"></span>
                    CARGOTRACE AI RESOLUTION COPILOT
                </span>
                <span id="ai-exc-type-badge" class="rounded-full bg-rose-500/20 text-rose-300 border border-rose-500/30 px-2 py-0.5 text-[10px] font-bold uppercase">
                    CUSTOMS_HOLD
                </span>
                <span id="ai-exc-sev-badge" class="rounded-full bg-amber-500/20 text-amber-300 border border-amber-500/30 px-2 py-0.5 text-[10px] font-mono">
                    SEVERITY: HIGH
                </span>
            </div>
            <h3 class="text-lg sm:text-xl font-black text-white" id="ai-exc-title">
                Analisis & Rekomendasi Solusi Exception: <span class="text-cyan-300" id="ai-exc-shipment-num">#SHP</span>
            </h3>
            <p class="text-xs text-cyan-200/80 mt-1 font-mono" id="ai-exc-location">
                Lokasi Deteksi: Pelabuhan Transit • Komoditas: General Cargo
            </p>
        </div>

        <!-- Body -->
        <div class="p-6 space-y-5 max-h-[68vh] overflow-y-auto custom-scrollbar">
            <!-- Loading indicator -->
            <div id="ai-exc-loading" class="py-12 flex flex-col items-center justify-center space-y-3">
                <div class="h-10 w-10 rounded-full border-4 border-t-cyan-400 border-r-transparent border-b-cyan-500 border-l-transparent animate-spin"></div>
                <p class="text-xs font-bold text-cyan-300 font-mono">Mengidentifikasi Akar Masalah & Merumuskan SOP Mitigasi...</p>
            </div>

            <!-- Content Area -->
            <div id="ai-exc-content" class="hidden space-y-5">
                <!-- Two Key Metrics -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    <div class="rounded-2xl bg-slate-800/80 p-4 border border-slate-700/80">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Estimasi Waktu Penyelesaian (Resolution ETA)</span>
                        <p id="ai-exc-resolution-eta" class="text-lg font-black text-amber-400 mt-1">2 - 4 Hari Kerja</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">Waktu penanganan rata-rata berdasarkan regulasi pelabuhan</p>
                    </div>
                    <div class="rounded-2xl bg-slate-800/80 p-4 border border-slate-700/80">
                        <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Risiko Biaya Demurrage / Penalti</span>
                        <p id="ai-exc-demurrage-risk" class="text-sm font-bold text-rose-300 mt-1">Tinggi (Berlaku penalti lapangan setelah 3 hari)</p>
                        <p class="text-[10px] text-slate-400 mt-0.5">Perlu percepatan tindak lanjut administratif</p>
                    </div>
                </div>

                <!-- Root Cause Diagnostics -->
                <div class="rounded-2xl bg-slate-800/50 p-4 border border-slate-700/60 space-y-1.5">
                    <h4 class="text-xs font-bold text-cyan-300 uppercase tracking-wider flex items-center gap-1.5">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                        <span>Diagnosa Akar Masalah (Root Cause Analysis):</span>
                    </h4>
                    <p id="ai-exc-root-cause" class="text-xs text-slate-200 leading-relaxed">
                        Memuat diagnosa...
                    </p>
                </div>

                <!-- Mitigation SOP Action Plan -->
                <div class="rounded-2xl bg-slate-800/60 p-4 border border-slate-700 space-y-2">
                    <h4 class="text-xs font-bold text-amber-300 uppercase tracking-wider flex items-center gap-1.5">
                        <span>📋 SOP Langkah Mitigasi Cepat (Operator Action Plan):</span>
                    </h4>
                    <ol id="ai-exc-sop-list" class="text-xs text-slate-200 space-y-2 list-decimal list-inside leading-relaxed">
                        <!-- Populated by JS -->
                    </ol>
                </div>

                <!-- Customer Message Draft with Copy Button -->
                <div class="rounded-2xl bg-cyan-950/30 p-4 border border-cyan-500/30 space-y-2.5">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-bold text-cyan-200 uppercase tracking-wider flex items-center gap-1.5">
                            <span>💬 Draf Notifikasi Resmi untuk Pelanggan (Customer Courtesy):</span>
                        </h4>
                        <button type="button" onclick="copyCustomerMessage()" id="btn-copy-draft" class="rounded-lg bg-cyan-600 hover:bg-cyan-500 text-white px-2.5 py-1 text-[11px] font-bold transition-all shadow-xs flex items-center gap-1 cursor-pointer">
                            <span id="copy-icon">📋</span>
                            <span id="copy-text">Salin Pesan</span>
                        </button>
                    </div>
                    <p id="ai-exc-customer-msg" class="text-xs text-cyan-100/90 bg-slate-900/80 p-3 rounded-xl border border-cyan-500/20 leading-relaxed font-sans select-all">
                        Memuat draf pesan...
                    </p>
                </div>

                <!-- Long-term Preventive Strategy -->
                <div class="rounded-2xl bg-slate-800/40 p-3.5 border border-slate-700/60 text-xs text-slate-300 flex items-start gap-2">
                    <span class="text-emerald-400 font-bold shrink-0">🛡️ Strategi Pencegahan:</span>
                    <span id="ai-exc-prevention">Pastikan verifikasi sebelum keberangkatan.</span>
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div class="flex items-center justify-between border-t border-slate-800 bg-slate-950/90 px-6 py-3.5 text-xs text-slate-400">
            <span>Didukung oleh CargoTrace AI Resolution Copilot</span>
            <button type="button" onclick="closeAiExceptionModal()" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-1.5 font-bold text-slate-300 hover:bg-slate-700 transition-colors cursor-pointer">
                Tutup
            </button>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const user = CargoTraceApi.getUser();
const role = user && user.role ? user.role.toLowerCase() : 'admin';
const canManage = user && ['admin', 'operator'].includes(user.role);

const pTitle = document.getElementById('exceptions-page-title');
const pDesc = document.getElementById('exceptions-page-desc');
if (role === 'customer') {
    if (pTitle) pTitle.textContent = 'Exceptions & Disruptions (Kendala Kargo Saya)';
    if (pDesc) pDesc.textContent = 'Pemantauan kendala dan gangguan operasional pada kargo milik akun Anda.';
}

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
                <td class="px-5 py-3.5 text-xs font-bold whitespace-nowrap">
                    <a class="text-cyan-700 hover:underline inline-flex items-center gap-1.5 whitespace-nowrap" href="/shipments/${x.shipment_id}">
                        <span>📦</span>
                        <span>${x.shipment_number || '#' + x.shipment_id}</span>
                    </a>
                </td>
                <td class="px-5 py-3.5 text-xs text-slate-800 font-semibold whitespace-nowrap">${x.type.replace('_', ' ')}</td>
                <td class="px-5 py-3.5 whitespace-nowrap">${severityBadge(x.severity)}</td>
                <td class="px-5 py-3.5 whitespace-nowrap">${statusBadge(x.status)}</td>
                <td class="px-5 py-3.5 text-xs text-slate-500 font-mono whitespace-nowrap">${fmt(x.detected_at)}</td>
                <td class="px-5 py-3.5 text-xs font-mono whitespace-nowrap ${x.resolved_at ? 'text-emerald-700 font-semibold' : 'text-slate-400'}">
                    ${fmt(x.resolved_at)}
                </td>
                <td class="px-5 py-3.5 text-xs text-slate-600 whitespace-nowrap">${x.reported_by ?? 'System'}</td>
                <td class="px-5 py-3.5 text-right text-xs whitespace-nowrap min-w-[210px]">
                    <div class="inline-flex items-center gap-1.5 justify-end whitespace-nowrap">
                        <button type="button" onclick="triggerAiResolution(${x.id})"
                                class="inline-flex items-center gap-1 rounded-lg bg-gradient-to-r from-cyan-600 to-sky-600 hover:from-cyan-500 hover:to-sky-500 text-white px-2.5 py-1 text-[10px] font-bold shadow-xs transition-all active:scale-95 cursor-pointer"
                                title="Buka Rekomendasi Solusi & SOP Mitigasi AI">
                            <span>⚡ AI Solusi</span>
                        </button>
                        ${canManage && x.status !== 'RESOLVED' ? `
                            ${x.status === 'OPEN' ? `
                                <button data-id="${x.id}" data-status="INVESTIGATING" class="act-btn rounded bg-amber-50 hover:bg-amber-100 text-amber-700 border border-amber-200 px-2 py-1 text-[10px] font-bold transition-colors cursor-pointer">
                                    Investigate
                                </button>
                            ` : ''}
                            <button data-id="${x.id}" data-status="RESOLVED" class="act-btn rounded bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 px-2 py-1 text-[10px] font-bold transition-colors cursor-pointer">
                                Resolve
                            </button>
                        ` : (x.shipment_id ? `
                            <a href="/shipments/${x.shipment_id}" class="inline-flex items-center gap-1 rounded bg-sky-50 hover:bg-sky-100 text-sky-700 border border-sky-200 px-2.5 py-1 text-[10px] font-bold transition-colors">
                                Detail &rarr;
                            </a>
                        ` : `<span class="text-[11px] text-slate-400">Terselesaikan</span>`)}
                    </div>
                </td>
            </tr>
        `).join('');

        document.getElementById('exceptions-table').innerHTML = `
            <table class="w-full min-w-[1020px] text-left">
                <thead class="bg-slate-50 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3 whitespace-nowrap">Shipment #</th>
                        <th class="px-5 py-3 whitespace-nowrap">Type</th>
                        <th class="px-5 py-3 whitespace-nowrap">Severity</th>
                        <th class="px-5 py-3 whitespace-nowrap">Status</th>
                        <th class="px-5 py-3 whitespace-nowrap">Detected At</th>
                        <th class="px-5 py-3 whitespace-nowrap">Resolved At</th>
                        <th class="px-5 py-3 whitespace-nowrap">Reported By</th>
                        <th class="px-5 py-3 text-right whitespace-nowrap min-w-[210px]">Action</th>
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

// ==========================================
// AI EXCEPTION RESOLUTION COPILOT FUNCTIONS
// ==========================================
let currentExceptionList = [];
let currentCopilotCustomerDraft = '';

async function triggerAiResolution(exceptionId) {
    const modal = document.getElementById('ai-exception-modal');
    const loading = document.getElementById('ai-exc-loading');
    const content = document.getElementById('ai-exc-content');

    modal.classList.remove('hidden');
    loading.classList.remove('hidden');
    content.classList.add('hidden');
    document.body.classList.add('overflow-hidden');

    try {
        const res = await CargoTraceApi.post('/ai/exception-resolve', { exception_id: exceptionId });
        if (res && res.status === 'success') {
            document.getElementById('ai-exc-type-badge').textContent = res.exception_type || 'EXCEPTION';
            document.getElementById('ai-exc-sev-badge').textContent = `SEVERITY: ${res.severity || 'MEDIUM'}`;
            document.getElementById('ai-exc-shipment-num').textContent = `#${res.shipment_number || 'N/A'}`;
            document.getElementById('ai-exc-location').textContent = `Lokasi Deteksi: ${res.location || 'Pelabuhan'} • Komoditas: ${res.cargo_type || 'General Cargo'}`;
            
            document.getElementById('ai-exc-resolution-eta').textContent = res.resolution_eta || '1 - 3 Hari';
            document.getElementById('ai-exc-demurrage-risk').textContent = res.demurrage_risk || 'Sedang';
            document.getElementById('ai-exc-root-cause').textContent = res.root_cause_analysis || 'Menganalisis anomali operasional...';
            
            const sopUl = document.getElementById('ai-exc-sop-list');
            sopUl.innerHTML = (res.mitigation_sop || []).map(step => `<li class="leading-relaxed">${step}</li>`).join('');
            
            currentCopilotCustomerDraft = res.customer_message_draft || '';
            document.getElementById('ai-exc-customer-msg').textContent = currentCopilotCustomerDraft;
            document.getElementById('ai-exc-prevention').textContent = res.preventive_strategy || 'Lakukan verifikasi berkala.';
        }
    } catch (err) {
        console.error('AI Exception Copilot Error:', err);
    } finally {
        loading.classList.add('hidden');
        content.classList.remove('hidden');
    }
}

function closeAiExceptionModal() {
    const modal = document.getElementById('ai-exception-modal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

function copyCustomerMessage() {
    if (!currentCopilotCustomerDraft) return;
    navigator.clipboard.writeText(currentCopilotCustomerDraft).then(() => {
        const copyText = document.getElementById('copy-text');
        const copyIcon = document.getElementById('copy-icon');
        copyText.textContent = 'Tersalin!';
        copyIcon.textContent = '✓';
        setTimeout(() => {
            copyText.textContent = 'Salin Pesan';
            copyIcon.textContent = '📋';
        }, 2500);
    }).catch(err => {
        alert('Gagal menyalin teks ke clipboard');
    });
}

document.getElementById('ai-exception-modal').addEventListener('click', function(e) {
    if (e.target === this) closeAiExceptionModal();
});
document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeAiExceptionModal();
});
</script>
@endpush
