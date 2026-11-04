@extends('layouts.app')

@section('title', 'Reports & Intelligence — CargoTrace')

@section('content')
<div class="space-y-6">
    <div>
        <h1 class="mb-1 text-2xl font-bold text-slate-900 tracking-tight">Reports & Supply Chain Analytics</h1>
        <p class="text-xs text-slate-500">Metrik kinerja rantai pasok global: On-time delivery rate, threshold deviasi ETA, rasio keterlambatan antar maskapai pengiriman, serta warta intelijen maritim real-time.</p>
    </div>

    <!-- KPI Metric Cards -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">On-time delivery rate (KPI)</p>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 text-xs font-bold">✓</span>
            </div>
            <p id="otd-rate" class="mt-2 text-3xl font-black text-slate-900">—</p>
            <p class="mt-1 text-xs text-slate-500">Proporsi pengiriman tanpa deviasi jadwal delay</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Delay threshold</p>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-amber-50 text-amber-600 text-xs font-bold">⏱</span>
            </div>
            <p id="threshold" class="mt-2 text-3xl font-black text-slate-900">—</p>
            <p class="mt-1 text-xs text-slate-500">Ambang batas deviasi ETA (High severity classification)</p>
        </div>
        <div class="rounded-2xl border border-slate-200/80 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-[11px] uppercase tracking-wider font-bold text-slate-400">Open exceptions</p>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-rose-50 text-rose-600 text-xs font-bold">⚠️</span>
            </div>
            <p id="open-exceptions" class="mt-2 text-3xl font-black text-slate-900">—</p>
            <p class="mt-1 text-xs text-slate-500">Insiden operasional yang membutuhkan investigasi</p>
        </div>
    </div>

    <!-- Carrier Performance Table -->
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-100 px-6 py-4 flex items-center justify-between bg-slate-50/50">
            <div>
                <h2 class="font-bold text-slate-900 text-sm">Delay Rate by Ocean Carrier</h2>
                <p class="text-xs text-slate-500">Evaluasi performa ketepatan waktu armada pelayaran mitra</p>
            </div>
            <span class="text-xs font-medium text-slate-400">Data Terverifikasi</span>
        </div>
        <div id="carrier-table" class="overflow-x-auto"></div>
    </div>

    <!-- ============================================================== -->
    <!-- PREDICTIVE ETA & 7-DAY DELAY RISK FORECASTING ENGINE           -->
    <!-- ============================================================== -->
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden space-y-5 p-6">
        <!-- Header -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#0F1E36] to-[#0284C7] text-white shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 3v18h18"/><path d="m19 9-5 5-4-4-3 3"/></svg>
                </span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-bold text-slate-900 text-base">Predictive ETA & 7-Day Delay Risk Forecasting Engine</h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-sky-50 px-2.5 py-0.5 text-[10px] font-bold text-sky-800 border border-sky-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-sky-500 animate-pulse"></span>
                            ACTIVE FORECAST MODEL
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Proyeksi kedatangan kargo 7 hari ke depan, matriks probabilitas deviasi maskapai, dan pemantauan kargo berisiko tinggi.</p>
                </div>
            </div>

            <div class="text-xs font-semibold text-slate-500 flex items-center gap-2">
                <span class="text-[11px] text-slate-400">Model: Deterministik Historis</span>
                <span class="rounded-lg bg-emerald-50 px-2.5 py-1 text-emerald-700 border border-emerald-200 text-[11px] font-bold">Confidence: 92.4%</span>
            </div>
        </div>

        <!-- 4 KPI Summary Cards -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3.5 text-xs">
            <div class="rounded-xl border border-slate-100 bg-slate-50/70 p-3.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-slate-400">Proyeksi Kedatangan (7 Hari)</p>
                <p id="f-total-arrivals" class="mt-1 text-2xl font-black text-slate-900">—</p>
                <p class="text-[11px] text-slate-500 mt-0.5">Total shipment dijadwalkan tiba</p>
            </div>
            <div class="rounded-xl border border-emerald-100 bg-emerald-50/50 p-3.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-emerald-700">Projected On-Time Rate</p>
                <p id="f-ontime-rate" class="mt-1 text-2xl font-black text-emerald-700">—</p>
                <p class="text-[11px] text-emerald-600 mt-0.5">Prediksi tepat waktu tanpa deviasi</p>
            </div>
            <div class="rounded-xl border border-amber-100 bg-amber-50/50 p-3.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-amber-700">At-Risk Shipments</p>
                <p id="f-atrisk-count" class="mt-1 text-2xl font-black text-amber-700">—</p>
                <p class="text-[11px] text-amber-600 mt-0.5">Rawan deviasi (open exception/cuaca)</p>
            </div>
            <div class="rounded-xl border border-rose-100 bg-rose-50/50 p-3.5">
                <p class="text-[10px] font-bold uppercase tracking-wider text-rose-700">Predicted Delayed</p>
                <p id="f-delayed-count" class="mt-1 text-2xl font-black text-rose-700">—</p>
                <p class="text-[11px] text-rose-600 mt-0.5">Estimasi melebihi batas threshold</p>
            </div>
        </div>

        <!-- 7-Day Arrival Horizon Timeline Visualizer -->
        <div class="rounded-2xl border border-slate-100 bg-slate-50/40 p-4 space-y-3">
            <div class="flex items-center justify-between">
                <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Proyeksi Jadwal Kedatangan Harian (7-Day Horizon)</h3>
                <div class="flex items-center gap-3 text-[11px] font-medium text-slate-500">
                    <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-emerald-500"></span> On-Time</span>
                    <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-amber-500"></span> At-Risk</span>
                    <span class="flex items-center gap-1"><span class="h-2 w-2 rounded-full bg-rose-500"></span> Delayed</span>
                </div>
            </div>
            <div id="f-timeline-cards" class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-7 gap-2.5">
                <!-- Day cards rendered dynamically -->
            </div>
        </div>

        <!-- Two Columns: Carrier Risk Matrix & High-Risk Priority Watchlist -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 pt-2">
            <!-- Carrier Risk Matrix (Col 7) -->
            <div class="lg:col-span-7 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Matriks Ramalan Risiko Keterlambatan per Maskapai</h3>
                    <span class="text-[11px] text-slate-400">Analisis Deviasi Historis</span>
                </div>
                <div class="overflow-x-auto rounded-xl border border-slate-200">
                    <table class="w-full text-left text-xs">
                        <thead class="bg-slate-50 text-[10px] font-bold uppercase tracking-wider text-slate-500 border-b border-slate-200">
                            <tr>
                                <th class="px-3.5 py-2.5">Carrier</th>
                                <th class="px-3 py-2.5 text-center">Aktif</th>
                                <th class="px-3 py-2.5 text-center">Probabilitas Delay</th>
                                <th class="px-3.5 py-2.5">Tingkat Risiko</th>
                                <th class="px-3.5 py-2.5">Faktor Risiko Utama</th>
                            </tr>
                        </thead>
                        <tbody id="f-carrier-matrix-body" class="divide-y divide-slate-100">
                            <!-- Rendered dynamically -->
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- High Risk Shipments Watchlist (Col 5) -->
            <div class="lg:col-span-5 space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-bold uppercase tracking-wider text-slate-700">Kargo Berisiko Tinggi Butuh Tindak Lanjut</h3>
                    <span class="rounded bg-rose-50 px-2 py-0.5 text-[10px] font-bold text-rose-700 border border-rose-200">Watchlist Prioritas</span>
                </div>
                <div id="f-high-risk-list" class="space-y-2.5">
                    <!-- High risk cards rendered dynamically -->
                </div>
            </div>
        </div>
    </div>

    <!-- Real-Time Global & National Maritime Intelligence Section -->
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-sm overflow-hidden">
        <div class="border-b border-slate-100 p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 bg-gradient-to-r from-slate-50 to-white">
            <div class="flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#0F1E36] to-[#0284C7] text-white shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
                </span>
                <div>
                    <div class="flex flex-wrap items-center gap-2">
                        <h2 class="font-bold text-slate-900 text-base">Real-Time Maritime & Trade Intelligence</h2>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                            LIVE NEWS API
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-0.5">Penarikan siaran berita global dan nasional secara langsung untuk mitigasi risiko disrupsi logistik kargo.</p>
                </div>
            </div>

            <!-- Scope Toggle Controls & Link -->
            <div class="flex flex-wrap items-center gap-2.5">
                <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-semibold">
                    <button type="button" onclick="loadReportNews('all')" id="rep-scope-all" class="rep-scope-btn rounded-lg px-3 py-1.5 transition-colors bg-[#0F1E36] text-white shadow-xs">
                        🌐 Semua
                    </button>
                    <button type="button" onclick="loadReportNews('global')" id="rep-scope-global" class="rep-scope-btn rounded-lg px-3 py-1.5 transition-colors text-slate-600 hover:text-slate-900">
                        🌍 Global
                    </button>
                    <button type="button" onclick="loadReportNews('national')" id="rep-scope-national" class="rep-scope-btn rounded-lg px-3 py-1.5 transition-colors text-slate-600 hover:text-slate-900">
                        🇮🇩 Nasional RI
                    </button>
                </div>

                <a href="/news" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-1.5 text-xs font-bold text-[#0284C7] hover:bg-sky-50 transition-colors shadow-xs">
                    <span>Portal Berita Lengkap</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                </a>
            </div>
        </div>

        <!-- Live Intelligence Stream Cards -->
        <div id="report-news-container" class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
            <p class="col-span-full py-8 text-center text-xs text-slate-400">Menghubungkan ke API berita maritim...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentReportScope = 'all';

async function loadReportNews(scope = 'all') {
    currentReportScope = scope;
    ['all', 'global', 'national'].forEach(s => {
        const btn = document.getElementById(`rep-scope-${s}`);
        if (!btn) return;
        if (s === scope) {
            btn.className = 'rep-scope-btn rounded-lg px-3 py-1.5 transition-colors bg-[#0F1E36] text-white shadow-xs';
        } else {
            btn.className = 'rep-scope-btn rounded-lg px-3 py-1.5 transition-colors text-slate-600 hover:text-slate-900';
        }
    });

    const container = document.getElementById('report-news-container');
    container.innerHTML = '<p class="col-span-full py-8 text-center text-xs text-slate-400"><span class="inline-block animate-spin mr-2">⟳</span>Memuat siaran berita real-time...</p>';

    try {
        const res = await CargoTraceApi.get('/news/latest', { scope, limit: 6 });
        const items = res.news || [];

        if (items.length === 0) {
            container.innerHTML = '<p class="col-span-full py-8 text-center text-xs text-slate-400">Tidak ada berita yang ditemukan.</p>';
            return;
        }

        container.innerHTML = items.map(item => {
            const isNational = item.scope === 'NASIONAL';
            const scopeBadge = isNational
                ? '<span class="rounded px-1.5 py-0.5 text-[9px] font-black uppercase tracking-wider bg-rose-600 text-white">🇮🇩 NASIONAL RI</span>'
                : '<span class="rounded px-1.5 py-0.5 text-[9px] font-black uppercase tracking-wider bg-[#0F1E36] text-white">🌍 GLOBAL</span>';

            const impactBadge = item.impact.includes('Kritis') || item.impact.includes('Tinggi')
                ? 'text-rose-600 bg-rose-50 border-rose-200' 
                : (item.impact.includes('Sedang') ? 'text-amber-600 bg-amber-50 border-amber-200' : 'text-slate-600 bg-slate-50 border-slate-200');

            return `
                <div class="rounded-xl border border-slate-100 bg-slate-50/50 p-4 flex flex-col justify-between hover:bg-white hover:border-sky-300 hover:shadow-md transition-all group">
                    <div class="space-y-2.5">
                        <div class="flex items-center justify-between gap-2">
                            <div class="flex items-center gap-1.5">
                                ${scopeBadge}
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wide truncate max-w-[130px]">${item.category}</span>
                            </div>
                            <span class="text-[10px] text-slate-400 font-mono">${item.time_ago}</span>
                        </div>

                        <h4 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug group-hover:text-cyan-700 transition-colors line-clamp-2">
                            ${item.title}
                        </h4>

                        <p class="text-xs text-slate-600 line-clamp-2 leading-relaxed">
                            ${item.summary}
                        </p>
                    </div>

                    <div class="pt-3 mt-3 border-t border-slate-100 flex items-center justify-between text-[11px]">
                        <span class="text-slate-500 font-medium truncate max-w-[140px]">📡 ${item.source}</span>
                        <a href="${item.source_url || '/news'}" target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-1 rounded-lg bg-sky-50 hover:bg-[#0284C7] text-[#0284C7] hover:text-white px-2.5 py-1 font-bold text-xs transition-colors shadow-xs">
                            <span>Buka Web Berita</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
                    </div>
                </div>
            `;
        }).join('');
    } catch (e) {
        container.innerHTML = '<p class="col-span-full py-8 text-center text-xs text-rose-500 font-medium">Gagal menarik feed berita.</p>';
    }
}

// Initialize KPI summary and Real-Time News
(async () => {
    try {
        const summary = await CargoTraceApi.get('/dashboard/summary');
        const otd = summary.total_shipments > 0 ? (100 - summary.delay_rate).toFixed(1) : '0.0';

        document.getElementById('otd-rate').textContent = `${otd}%`;
        document.getElementById('threshold').textContent = `${summary.delay_threshold_hours}h`;
        document.getElementById('open-exceptions').textContent = summary.open_exceptions;

        const carriers = Object.keys(summary.delay_rate_by_carrier || {});
        const rates = summary.delay_rate_by_carrier || {};
        const counts = summary.shipments_by_carrier || {};

        document.getElementById('carrier-table').innerHTML = `
            <table class="w-full text-left">
                <thead class="bg-slate-50 text-xs uppercase tracking-wide text-slate-500">
                    <tr><th class="px-6 py-3">Carrier</th><th class="px-6 py-3">Shipments</th><th class="px-6 py-3">Delay rate</th></tr>
                </thead>
                <tbody class="divide-y divide-slate-100">${carriers.map(c => `
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-6 py-3.5 text-xs sm:text-sm font-semibold text-slate-800">${c}</td>
                        <td class="px-6 py-3.5 text-xs sm:text-sm text-slate-600">${counts[c] ?? 0} unit</td>
                        <td class="px-6 py-3.5 text-xs sm:text-sm font-bold ${rates[c] > 20 ? 'text-rose-600' : 'text-emerald-600'}">${rates[c]}%</td>
                    </tr>`).join('') || '<tr><td class="px-6 py-6 text-sm text-slate-500" colspan="3">No data yet.</td></tr>'}
                </tbody>
            </table>`;
    } catch (err) {
        console.error(err);
    }

    // Load real-time news feed on reports page
    await loadReportNews('all');

    // Load predictive forecasting engine data
    await loadForecastingData();
})();

async function loadForecastingData() {
    try {
        const res = await CargoTraceApi.get('/reports/forecasting');
        if (!res || !res.data) return;
        const d = res.data;
        const s = d.summary;

        // KPI Summary
        document.getElementById('f-total-arrivals').textContent = `${s.projected_total_arrivals} Unit`;
        document.getElementById('f-ontime-rate').textContent = `${s.projected_on_time_rate}%`;
        document.getElementById('f-atrisk-count').textContent = `${s.projected_at_risk_count} Unit`;
        document.getElementById('f-delayed-count').textContent = `${s.projected_delayed_count} Unit`;

        // 7-Day Timeline Cards
        const tlContainer = document.getElementById('f-timeline-cards');
        if (tlContainer && d.daily_timeline) {
            tlContainer.innerHTML = d.daily_timeline.map(day => {
                const total = day.total || 0;
                const onTimePct = total > 0 ? (day.on_time / total) * 100 : 0;
                const atRiskPct = total > 0 ? (day.at_risk / total) * 100 : 0;
                const delayedPct = total > 0 ? (day.delayed / total) * 100 : 0;

                return `
                    <div class="rounded-xl border border-slate-200/80 bg-white p-3 flex flex-col justify-between shadow-xs hover:border-sky-300 transition-colors">
                        <div>
                            <div class="flex items-center justify-between mb-1.5">
                                <span class="text-[11px] font-bold text-slate-800">${day.label}</span>
                                <span class="rounded bg-slate-100 px-1.5 py-0.2 text-[10px] font-bold text-slate-700">${total}</span>
                            </div>
                            <div class="h-2 w-full rounded-full bg-slate-100 flex overflow-hidden mb-2">
                                <div style="width: ${onTimePct}%" class="bg-emerald-500 h-full" title="On-time: ${day.on_time}"></div>
                                <div style="width: ${atRiskPct}%" class="bg-amber-400 h-full" title="At-risk: ${day.at_risk}"></div>
                                <div style="width: ${delayedPct}%" class="bg-rose-500 h-full" title="Delayed: ${day.delayed}"></div>
                            </div>
                        </div>
                        <div class="grid grid-cols-3 gap-0.5 text-[9px] font-mono text-center">
                            <span class="text-emerald-700 font-bold">${day.on_time}</span>
                            <span class="text-amber-700 font-bold">${day.at_risk}</span>
                            <span class="text-rose-700 font-bold">${day.delayed}</span>
                        </div>
                    </div>
                `;
            }).join('');
        }

        // Carrier Risk Matrix Table
        const carrierMatrixEl = document.getElementById('f-carrier-matrix-body');
        if (carrierMatrixEl && d.carrier_risk_matrix) {
            carrierMatrixEl.innerHTML = d.carrier_risk_matrix.map(c => {
                const riskBadge = c.risk_tier === 'HIGH'
                    ? '<span class="rounded px-2 py-0.5 text-[10px] font-bold bg-rose-50 text-rose-700 border border-rose-200">HIGH RISK</span>'
                    : (c.risk_tier === 'MEDIUM'
                        ? '<span class="rounded px-2 py-0.5 text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200">MEDIUM</span>'
                        : '<span class="rounded px-2 py-0.5 text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">LOW RISK</span>');

                return `
                    <tr class="hover:bg-slate-50/50 transition-colors">
                        <td class="px-3.5 py-3 font-semibold text-slate-900">
                            <div>${c.name}</div>
                            <div class="text-[10px] text-slate-400 font-mono">${c.code}</div>
                        </td>
                        <td class="px-3 py-3 text-center font-bold text-slate-700">${c.active_shipments}</td>
                        <td class="px-3 py-3 text-center font-bold ${c.delay_probability > 20 ? 'text-rose-600' : 'text-slate-800'}">${c.delay_probability}%</td>
                        <td class="px-3.5 py-3">${riskBadge}</td>
                        <td class="px-3.5 py-3 text-slate-600">
                            <p class="font-medium text-[11px] text-slate-800">${c.primary_risk_factor}</p>
                            <p class="text-[10px] text-slate-400 mt-0.5">${c.mitigation_recommendation}</p>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        // High Risk Shipments Watchlist
        const highRiskEl = document.getElementById('f-high-risk-list');
        if (highRiskEl && d.high_risk_shipments) {
            if (d.high_risk_shipments.length === 0) {
                highRiskEl.innerHTML = '<p class="text-slate-400 text-xs py-4 text-center">Tidak ada pengiriman berisiko tinggi saat ini.</p>';
            } else {
                highRiskEl.innerHTML = d.high_risk_shipments.map(s => `
                    <div class="rounded-xl border border-rose-100 bg-rose-50/30 p-3 flex flex-col justify-between hover:bg-rose-50/60 transition-colors">
                        <div class="flex items-start justify-between gap-2 mb-1.5">
                            <div>
                                <span class="font-mono font-bold text-xs text-rose-900">${s.shipment_number}</span>
                                <span class="text-[10px] text-slate-500 ml-1.5">(${s.carrier})</span>
                            </div>
                            <span class="rounded bg-rose-100 text-rose-800 text-[10px] font-bold px-1.5 py-0.2">+${s.delay_hours}h delay</span>
                        </div>
                        <p class="text-[11px] font-medium text-slate-700 truncate mb-1">Rute: ${s.route}</p>
                        <div class="flex items-center justify-between text-[10px] text-slate-500 pt-1.5 border-t border-rose-100/60">
                            <span>Faktor: <strong class="text-rose-900">${s.primary_exception}</strong></span>
                            <a href="/tracking?search=${s.shipment_number}" class="font-bold text-[#0284C7] hover:underline">
                                Lacak di Peta →
                            </a>
                        </div>
                    </div>
                `).join('');
            }
        }
    } catch (e) {
        console.error('Forecasting load error:', e);
    }
}
</script>
@endpush
