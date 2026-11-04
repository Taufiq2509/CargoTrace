@extends('layouts.app')

@section('title', 'World News & Global Logistics — CargoTrace')
@section('page-title', 'World News & Global Supply Chain')

@section('content')
<div class="space-y-6 max-w-6xl">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <div class="flex items-center gap-3">
            <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#0F1E36] to-[#0284C7] text-white shadow-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/><path d="M2 12h20"/></svg>
            </span>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Warta Terkini Dunia & Rantai Pasok Global</h2>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200/60">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        LIVE WIRE 24/7
                    </span>
                    <span id="news-edition-badge" class="rounded-full bg-slate-100 px-2.5 py-0.5 text-[11px] font-medium text-slate-600">
                        Edisi Hari Ini
                    </span>
                </div>
                <p class="mt-0.5 text-xs text-slate-500">
                    Liputan komprehensif peristiwa dunia terkini: geopolitik internasional, ekonomi & pasar, energi, teknologi, cuaca ekstrem, serta koridor perdagangan global.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 text-xs">
            <span id="news-page-updated" class="text-slate-400 font-mono text-[11px]">Syncing realtime...</span>
            <button id="btn-reload-news" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
                Perbarui Berita Baru
            </button>
        </div>
    </div>

    <!-- Live Breaking News Ticker -->
    <div class="flex items-center gap-3 overflow-hidden rounded-xl bg-slate-900 px-4 py-2.5 text-xs text-white shadow-xs">
        <span class="flex shrink-0 items-center gap-1.5 rounded-md bg-rose-600 px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider text-white">
            <span class="h-1.5 w-1.5 rounded-full bg-white animate-pulse"></span>
            BREAKING
        </span>
        <div id="ticker-content" class="truncate font-medium text-slate-200 transition-opacity duration-300">
            Memuat siaran warta real-time global dan nasional...
        </div>
    </div>

    <!-- Scope Filter Tabs: All, Global, National -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 p-3 rounded-2xl bg-white border border-slate-200/80 shadow-xs">
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-slate-500 uppercase tracking-wider pl-1">Cakupan Berita:</span>
            <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-semibold">
                <button type="button" onclick="changeScope('all')" id="scope-btn-all" class="btn-scope rounded-lg px-3.5 py-1.5 transition-colors bg-[#0F1E36] text-white shadow-xs">
                    🌐 Semua (Global & Nasional)
                </button>
                <button type="button" onclick="changeScope('global')" id="scope-btn-global" class="btn-scope rounded-lg px-3.5 py-1.5 transition-colors text-slate-600 hover:text-slate-900">
                    🌍 Warta Global
                </button>
                <button type="button" onclick="changeScope('national')" id="scope-btn-national" class="btn-scope rounded-lg px-3.5 py-1.5 transition-colors text-slate-600 hover:text-slate-900">
                    🇮🇩 Nasional (Indonesia)
                </button>
            </div>
        </div>

        <div class="text-xs text-slate-500 font-medium pr-1 flex items-center gap-2">
            <span class="inline-block h-2 w-2 rounded-full bg-emerald-500"></span>
            <span id="news-scope-counter">Memuat artikel...</span>
        </div>
    </div>

    <!-- Category Filter Pills (Global & Maritime) -->
    <div class="flex flex-wrap items-center gap-2">
        <button onclick="filterNews('ALL')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-[#0B1727] text-white" data-cat="ALL">Semua Topik</button>
        <button onclick="filterNews('DUNIA & GEOPOLITIK')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="DUNIA & GEOPOLITIK">🌍 Dunia & Geopolitik</button>
        <button onclick="filterNews('EKONOMI & PASAR')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="EKONOMI & PASAR">📈 Ekonomi & Pasar</button>
        <button onclick="filterNews('LOGISTIK & MARITIM')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="LOGISTIK & MARITIM">🚢 Logistik & Maritim</button>
        <button onclick="filterNews('ENERGI & MINYAK')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="ENERGI & MINYAK">⚡ Energi & Minyak</button>
        <button onclick="filterNews('TEKNOLOGI & INDUSTRI')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="TEKNOLOGI & INDUSTRI">🤖 Teknologi & Semikonduktor</button>
        <button onclick="filterNews('IKLIM & CUACA')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="IKLIM & CUACA">🌪️ Iklim & Cuaca</button>
        <button onclick="filterNews('BEA CUKAI & REGULASI')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200" data-cat="BEA CUKAI & REGULASI">📑 Bea Cukai</button>
    </div>

    <!-- Featured Breaking News Banner (Clickable) -->
    <div id="featured-news-card" onclick="openFeaturedNews()" class="group relative overflow-hidden rounded-3xl bg-slate-900 text-white shadow-lg border border-slate-800 cursor-pointer hover:border-sky-500/50 hover:shadow-2xl transition-all duration-300">
        <div class="grid grid-cols-1 lg:grid-cols-12">
            <div class="lg:col-span-7 p-6 sm:p-8 flex flex-col justify-between space-y-4">
                <div class="space-y-3">
                    <div class="flex items-center gap-2">
                        <span class="rounded-md bg-rose-500/20 text-rose-300 border border-rose-400/30 px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider">
                            HEADLINE UTAMA DUNIA
                        </span>
                        <span id="feat-time" class="text-xs text-slate-400 font-mono">Baru saja</span>
                    </div>
                    <h3 id="feat-title" class="text-xl sm:text-2xl font-bold tracking-tight text-white leading-snug group-hover:text-sky-300 transition-colors">
                        Memuat warta dunia terkini...
                    </h3>
                    <p id="feat-summary" class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        ...
                    </p>
                </div>
                <div class="flex items-center justify-between text-xs text-slate-400 pt-3 border-t border-white/10">
                    <span id="feat-source" class="font-medium text-slate-300">📡 Global Wire</span>
                    <div class="flex items-center gap-2">
                        <span id="feat-impact" class="rounded-lg bg-rose-500/20 border border-rose-500/30 text-rose-300 px-2.5 py-1 text-[11px] font-bold">Dampak: Normal</span>
                        <a id="feat-web-btn" href="#" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()"
                           class="inline-flex items-center gap-1.5 rounded-xl bg-sky-500 hover:bg-sky-400 px-4 py-2 text-xs font-bold text-white transition-all shadow-md">
                            <span>Baca Berita di Web Sumber</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <div class="lg:col-span-5 h-64 lg:h-auto relative overflow-hidden bg-slate-800">
                <img id="feat-img" src="https://images.unsplash.com/photo-1541872703-74c5e44368f9?auto=format&fit=crop&w=1200&q=80"
                     alt="Cover Berita" class="h-full w-full object-cover object-center transform group-hover:scale-105 transition-transform duration-500">
                <div class="absolute inset-0 bg-gradient-to-t from-slate-900/80 via-transparent to-transparent lg:hidden"></div>
            </div>
        </div>
    </div>

    <!-- News Grid Cards (with Visual Images, Clickable) -->
    <div id="news-grid-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
        <p class="col-span-full p-12 text-center text-slate-400">Memuat warta dunia & rantai pasok terbaru...</p>
    </div>
</div>

<!-- ========================================== -->
<!-- NEWS READER MODAL (BACA BERITA LENGKAP)    -->
<!-- ========================================== -->
<div id="news-reader-modal" class="fixed inset-0 z-50 hidden bg-slate-950/70 backdrop-blur-sm p-3 sm:p-6 overflow-y-auto flex items-center justify-center animate-in fade-in duration-200">
    <div class="relative w-full max-w-3xl overflow-hidden rounded-3xl bg-white shadow-2xl border border-slate-100 my-auto text-slate-900">
        <!-- Close Button (Floating Top Right) -->
        <button onclick="closeNewsModal()" class="absolute top-4 right-4 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-slate-900/60 text-white backdrop-blur-md hover:bg-slate-900 transition-colors shadow-md" title="Tutup Berita (Esc)">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>

        <!-- Cover Photo with Gradient -->
        <div class="relative h-64 sm:h-72 w-full overflow-hidden bg-slate-900">
            <img id="modal-img" src="" alt="Cover Berita" class="h-full w-full object-cover object-center">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/40 to-transparent"></div>
            <div class="absolute bottom-4 left-5 right-5 text-white">
                <div class="flex flex-wrap items-center gap-2 mb-2">
                    <span id="modal-category" class="rounded-lg px-2.5 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-sky-500 text-white">
                        KATEGORI
                    </span>
                    <span id="modal-time" class="text-xs text-slate-300 font-mono">12 menit yang lalu</span>
                    <span id="modal-impact" class="rounded-lg px-2.5 py-0.5 text-[10px] font-bold bg-rose-500 text-white">
                        Dampak
                    </span>
                </div>
                <h3 id="modal-title" class="text-lg sm:text-2xl font-bold text-white leading-snug drop-shadow-sm">
                    Judul Berita
                </h3>
            </div>
        </div>

        <!-- Article Body & Intelligence -->
        <div class="p-6 sm:p-8 space-y-6 max-h-[60vh] overflow-y-auto">
            <!-- Author / Source Wire Meta -->
            <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-slate-100 text-xs">
                <div class="flex items-center gap-2">
                    <span class="flex h-8 w-8 items-center justify-center rounded-full bg-slate-100 text-slate-700 font-bold">📡</span>
                    <div>
                        <p id="modal-source" class="font-bold text-slate-800">Reuters Global Wire</p>
                        <p class="text-[11px] text-emerald-600 font-medium">✓ Sumber Resmi Internasional Terverifikasi</p>
                    </div>
                </div>
                <a id="modal-source-link" href="#" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-[#0284C7] hover:bg-[#0369A1] text-white px-4 py-2 text-xs font-bold transition-all shadow-md">
                    <span>Buka Web Berita Asli</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>
            </div>

            <!-- Content Paragraphs -->
            <div id="modal-content" class="space-y-4 text-sm text-slate-700 leading-relaxed"></div>

            <!-- Logistics & Business Impact Box -->
            <div class="rounded-2xl bg-amber-50/80 border border-amber-200/80 p-4 sm:p-5 space-y-2.5">
                <div class="flex items-center gap-2">
                    <span class="flex h-6 w-6 items-center justify-center rounded-md bg-amber-500 text-white text-xs">🌐</span>
                    <h4 class="font-bold text-amber-950 text-xs uppercase tracking-wide">Analisis Dampak bagi Pengguna CargoTrace</h4>
                </div>
                <p id="modal-impact-analysis" class="text-xs text-amber-900 leading-relaxed font-medium"></p>
                <div class="pt-2 border-t border-amber-200/60 flex flex-wrap items-center gap-1.5">
                    <span class="text-[11px] font-semibold text-amber-800">Wilayah / Rute Terkait:</span>
                    <div id="modal-routes" class="flex flex-wrap gap-1"></div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="flex items-center justify-between border-t border-slate-100 bg-slate-50/70 px-6 py-4">
            <span class="text-xs text-slate-400">CargoTrace Global & National Wire</span>
            <div class="flex items-center gap-2">
                <button onclick="closeNewsModal()" class="rounded-xl border border-slate-200 bg-white px-4 py-2 text-xs font-bold text-slate-700 hover:bg-slate-100 transition-colors shadow-xs">
                    Tutup (Close)
                </button>
                <a id="modal-bottom-link" href="#" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-[#0F1E36] to-[#0284C7] hover:from-[#162A4D] hover:to-[#0369A1] px-5 py-2 text-xs font-bold text-white transition-all shadow-sm">
                    <span>Lanjut Baca di Website Berita Asli</span>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let allNewsList = [];
let currentCategory = 'ALL';
let selectedScope = 'all';
let featuredNewsItem = null;
let tickerIndex = 0;
let tickerInterval = null;

const BADGE_STYLES = {
    'DUNIA & GEOPOLITIK': 'bg-sky-50 text-sky-700 border-sky-200',
    'EKONOMI & PASAR': 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'LOGISTIK & MARITIM': 'bg-blue-50 text-blue-700 border-blue-200',
    'ENERGI & MINYAK': 'bg-amber-50 text-amber-700 border-amber-200',
    'TEKNOLOGI & INDUSTRI': 'bg-indigo-50 text-indigo-700 border-indigo-200',
    'IKLIM & CUACA': 'bg-teal-50 text-teal-700 border-teal-200',
    'BEA CUKAI & REGULASI': 'bg-rose-50 text-rose-700 border-rose-200',
    'PELABUHAN & TERMINAL': 'bg-purple-50 text-purple-700 border-purple-200',
    'EKSPOR & IMPOR': 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'LOGISTIK NASIONAL': 'bg-blue-50 text-blue-700 border-blue-200',
    'IKLIM & CUACA MARITIM': 'bg-teal-50 text-teal-700 border-teal-200',
};

// Format and display today's live date immediately
function initTodayDateHeader() {
    try {
        const todayStr = new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        const editionBadge = document.getElementById('news-edition-badge');
        if (editionBadge) editionBadge.textContent = `Edisi: ${todayStr}`;
    } catch (e) {}
}
initTodayDateHeader();

async function changeScope(scope) {
    selectedScope = scope;
    ['all', 'global', 'national'].forEach(s => {
        const btn = document.getElementById(`scope-btn-${s}`);
        if (!btn) return;
        if (s === scope) {
            btn.className = 'btn-scope rounded-lg px-3.5 py-1.5 transition-colors bg-[#0F1E36] text-white shadow-xs';
        } else {
            btn.className = 'btn-scope rounded-lg px-3.5 py-1.5 transition-colors text-slate-600 hover:text-slate-900';
        }
    });

    await loadMaritimeNews(false);
}

async function loadMaritimeNews(forceRefresh = false) {
    const container = document.getElementById('news-grid-container');
    const btnReload = document.getElementById('btn-reload-news');
    const updateTimeEl = document.getElementById('news-page-updated');

    if (btnReload && forceRefresh) {
        btnReload.disabled = true;
        btnReload.innerHTML = `
            <svg class="animate-spin h-3.5 w-3.5 text-sky-600 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
            </svg>
            Menarik Berita Terbaru...
        `;
    }

    if (updateTimeEl) {
        updateTimeEl.textContent = forceRefresh ? 'Mengambil warta live...' : 'Syncing realtime...';
    }

    if (!allNewsList || allNewsList.length === 0) {
        container.innerHTML = '<p class="col-span-full p-12 text-center text-slate-400"><span class="inline-block animate-spin mr-2">⟳</span>Memuat warta real-time...</p>';
    }

    try {
        const queryParams = { scope: selectedScope };
        if (forceRefresh) {
            queryParams.refresh = 1;
            queryParams._t = Date.now();
        }

        const res = await CargoTraceApi.get('/news/latest', queryParams);
        allNewsList = (res && res.news) ? res.news : [];
        
        // Show today's live date & sync timestamp
        const todayStr = new Date().toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        const editionBadge = document.getElementById('news-edition-badge');
        if (editionBadge) editionBadge.textContent = `Edisi: ${todayStr}`;
        
        if (updateTimeEl) {
            updateTimeEl.textContent = `Sync: ${new Date().toLocaleTimeString('id-ID')} WIB`;
        }
        
        const counterEl = document.getElementById('news-scope-counter');
        if (counterEl) {
            const scopeLabel = selectedScope === 'global' ? 'Warta Global' : (selectedScope === 'national' ? 'Nasional RI' : 'Global & Nasional');
            counterEl.textContent = `${allNewsList.length} artikel live (${scopeLabel})`;
        }

        renderNewsGrid();
        startTickerRotation();
    } catch (e) {
        console.error('Failed to load news:', e);
        if (!allNewsList || allNewsList.length === 0) {
            container.innerHTML = '<p class="col-span-full p-8 text-center text-rose-500 font-medium">Gagal memuat berita terkini. Silakan coba klik tombol Perbarui Berita Baru.</p>';
        }
    } finally {
        if (btnReload) {
            btnReload.disabled = false;
            btnReload.innerHTML = `
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-sky-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
                Perbarui Berita Baru
            `;
        }
    }
}

function startTickerRotation() {
    if (!allNewsList || allNewsList.length === 0) return;
    const tickerEl = document.getElementById('ticker-content');
    if (!tickerEl) return;

    if (tickerInterval) clearInterval(tickerInterval);

    tickerInterval = setInterval(() => {
        tickerIndex = (tickerIndex + 1) % allNewsList.length;
        tickerEl.style.opacity = '0';
        setTimeout(() => {
            const item = allNewsList[tickerIndex];
            const flag = item.scope === 'NASIONAL' ? '🇮🇩' : '🌍';
            tickerEl.textContent = `${flag} [${item.category}] ${item.title} — (${item.source})`;
            tickerEl.style.opacity = '1';
        }, 300);
    }, 5000);
}

function renderNewsGrid() {
    const container = document.getElementById('news-grid-container');
    let filtered = allNewsList;
    if (currentCategory !== 'ALL') {
        filtered = allNewsList.filter(n => n.category === currentCategory);
    }

    if (filtered.length === 0) {
        container.innerHTML = '<p class="col-span-full p-12 text-center text-slate-400 font-medium">Tidak ada berita untuk kategori ini saat ini.</p>';
        return;
    }

    // Set featured headline
    if (allNewsList.length > 0) {
        featuredNewsItem = allNewsList[0];
        document.getElementById('feat-title').textContent = featuredNewsItem.title;
        document.getElementById('feat-summary').textContent = featuredNewsItem.summary;
        document.getElementById('feat-source').textContent = `📡 ${featuredNewsItem.source}`;
        document.getElementById('feat-time').textContent = featuredNewsItem.time_ago;
        document.getElementById('feat-impact').textContent = `Dampak: ${featuredNewsItem.impact}`;
        if (featuredNewsItem.image) document.getElementById('feat-img').src = featuredNewsItem.image;

        const featWebBtn = document.getElementById('feat-web-btn');
        if (featWebBtn && featuredNewsItem.source_url) {
            featWebBtn.href = featuredNewsItem.source_url;
        }
    }

    container.innerHTML = filtered.map(item => {
        const badgeCls = BADGE_STYLES[item.category] || 'bg-slate-100 text-slate-700 border-slate-200';
        const impactBadge = item.impact.includes('Kritis') || item.impact.includes('Tinggi')
            ? 'text-rose-600 bg-rose-50 border-rose-200' 
            : (item.impact.includes('Sedang') ? 'text-amber-600 bg-amber-50 border-amber-200' : 'text-slate-600 bg-slate-50 border-slate-200');

        const scopeTag = item.scope === 'NASIONAL'
            ? '<span class="rounded-md px-1.5 py-0.5 text-[9px] font-black uppercase tracking-wider bg-rose-600 text-white shadow-xs">🇮🇩 NASIONAL RI</span>'
            : '<span class="rounded-md px-1.5 py-0.5 text-[9px] font-black uppercase tracking-wider bg-[#0F1E36] text-white shadow-xs">🌍 GLOBAL</span>';

        return `
            <article onclick="openNewsModal(${item.id})"
                     class="flex flex-col justify-between overflow-hidden rounded-2xl bg-white shadow-sm border border-slate-100 hover:shadow-xl hover:border-sky-300 transition-all duration-200 group cursor-pointer">
                <!-- Image with Category Badge Overlay -->
                <div class="relative h-48 w-full overflow-hidden bg-slate-100">
                    <img src="${item.image}" alt="${item.title}"
                         class="h-full w-full object-cover object-center transform group-hover:scale-108 transition-transform duration-500"
                         loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=800&q=80'">
                    
                    <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
                        ${scopeTag}
                        <span class="rounded-lg border px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-white/95 backdrop-blur-xs shadow-xs ${badgeCls}">
                            ${item.category}
                        </span>
                    </div>

                    <div class="absolute bottom-2 right-2 bg-slate-900/80 backdrop-blur-xs text-white text-[10px] font-mono px-2 py-0.5 rounded-md">
                        ${item.time_ago}
                    </div>
                </div>

                <!-- Body -->
                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div class="space-y-2">
                        <h4 class="font-bold text-slate-900 text-sm leading-snug group-hover:text-cyan-700 transition-colors line-clamp-2">
                            ${item.title}
                        </h4>
                        <p class="text-xs text-slate-600 leading-relaxed line-clamp-3">
                            ${item.summary}
                        </p>
                    </div>

                    <!-- Footer Info -->
                    <div class="pt-3 border-t border-slate-100 space-y-2">
                        <div class="flex items-center justify-between text-[11px]">
                            <span class="text-slate-500 font-medium truncate max-w-[170px]" title="${item.source}">
                                📡 ${item.source}
                            </span>
                            <span class="rounded-md border px-2 py-0.5 text-[10px] font-bold ${impactBadge}">
                                ${item.impact}
                            </span>
                        </div>
                        <div class="flex items-center justify-between pt-1">
                            <span class="text-xs font-semibold text-slate-500 group-hover:text-slate-800 transition-colors">
                                Ringkasan Berita
                            </span>
                            <a href="${item.source_url || '#'}" target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()"
                               class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-[#0F1E36] to-[#0284C7] hover:from-[#162A4D] hover:to-[#0369A1] px-3 py-1.5 text-xs font-bold text-white transition-all shadow-xs">
                                <span>Buka Web Berita</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        `;
    }).join('');
}
}

function filterNews(cat) {
    currentCategory = cat;
    document.querySelectorAll('.btn-filter-category').forEach(btn => {
        if (btn.getAttribute('data-cat') === cat) {
            btn.className = 'btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-[#0B1727] text-white';
        } else {
            btn.className = 'btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200';
        }
    });
    renderNewsGrid();
}

function openFeaturedNews() {
    if (featuredNewsItem) {
        openNewsModal(featuredNewsItem.id);
    }
}

function openNewsModal(newsId) {
    const item = allNewsList.find(n => n.id === newsId);
    if (!item) return;

    document.getElementById('modal-img').src = item.image;
    document.getElementById('modal-title').textContent = item.title;
    document.getElementById('modal-category').textContent = item.category;
    document.getElementById('modal-time').textContent = item.time_ago;
    document.getElementById('modal-impact').textContent = item.impact;
    document.getElementById('modal-source').textContent = item.source;
    
    const sourceLink = document.getElementById('modal-source-link');
    const bottomLink = document.getElementById('modal-bottom-link');
    if (item.source_url) {
        sourceLink.href = item.source_url;
        sourceLink.classList.remove('hidden');
        if (bottomLink) {
            bottomLink.href = item.source_url;
            bottomLink.classList.remove('hidden');
        }
    } else {
        sourceLink.classList.add('hidden');
        if (bottomLink) bottomLink.classList.add('hidden');
    }

    const contentEl = document.getElementById('modal-content');
    if (Array.isArray(item.content)) {
        contentEl.innerHTML = item.content.map(p => `<p>${p}</p>`).join('');
    } else if (item.content) {
        contentEl.innerHTML = `<p>${item.content}</p>`;
    } else {
        contentEl.innerHTML = `<p>${item.summary}</p>`;
    }

    document.getElementById('modal-impact-analysis').textContent = item.cargo_impact_analysis || item.summary;

    const routesEl = document.getElementById('modal-routes');
    if (item.affected_routes && item.affected_routes.length > 0) {
        routesEl.innerHTML = item.affected_routes.map(r => `
            <span class="rounded-md bg-amber-200/80 px-2 py-0.5 text-[10px] font-bold text-amber-900">${r}</span>
        `).join('');
    } else {
        routesEl.innerHTML = '<span class="text-[10px] text-amber-800 italic">Rute Global</span>';
    }

    const modal = document.getElementById('news-reader-modal');
    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');
}

function closeNewsModal() {
    const modal = document.getElementById('news-reader-modal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

document.getElementById('news-reader-modal').addEventListener('click', function(e) {
    if (e.target === this) closeNewsModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeNewsModal();
});

document.getElementById('btn-reload-news').addEventListener('click', () => loadMaritimeNews(true));

// Auto-refresh news every 60 seconds
setInterval(() => loadMaritimeNews(false), 60000);

loadMaritimeNews(false);
</script>
@endpush
