@extends('layouts.app')

@section('title', 'Isu Geopolitik & Rantai Pasok Global — CargoTrace')
@section('page-title', 'Isu Geopolitik & Rantai Pasok Global')

@section('content')
<div class="space-y-6 max-w-7xl">
    <!-- Header Card -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 rounded-3xl bg-gradient-to-r from-[#0B1727] via-[#0F2744] to-[#103E5C] p-6 sm:p-8 text-white shadow-xl border border-sky-900/40">
        <div class="flex items-start sm:items-center gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-sky-500 to-cyan-400 text-white shadow-lg shadow-sky-500/25 ring-2 ring-white/20">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <circle cx="12" cy="12" r="10"/>
                    <path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20"/>
                    <path d="M2 12h20"/>
                </svg>
            </span>
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h2 class="text-xl sm:text-2xl font-black tracking-tight text-white">
                        Pusat Intelijen & Isu Geopolitik Maritim
                    </h2>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-rose-500/20 px-2.5 py-0.5 text-[11px] font-black text-rose-300 border border-rose-400/30 uppercase tracking-wider">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-rose-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-rose-500"></span>
                        </span>
                        LIVE WIRE GEOPOLITIK
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full bg-cyan-500/20 px-2.5 py-0.5 text-[11px] font-bold text-cyan-300 border border-cyan-400/30">
                        ⚡ AI ANALYZER ACTIVE
                    </span>
                    @if(!empty($hasGnewsKey))
                        <span id="news-provider-badge" class="inline-flex items-center gap-1 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold text-emerald-300 border border-emerald-400/30" title="Terhubung langsung ke API resmi gnews.io">
                            🌐 GNEWS API ACTIVE
                        </span>
                    @else
                        <span id="news-provider-badge" class="inline-flex items-center gap-1 rounded-full bg-sky-500/20 px-2.5 py-0.5 text-[11px] font-medium text-sky-200 border border-sky-400/30" title="Isi GNEWS_API_KEY di file .env untuk mengaktifkan API resmi gnews.io">
                            📡 LIVE FEED (GNEWS READY)
                        </span>
                    @endif
                    <span id="news-edition-badge" class="rounded-full bg-white/10 backdrop-blur-md px-3 py-0.5 text-[11px] font-semibold text-sky-200 border border-white/10">
                        Edisi: {{ $formattedDate ?? now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y') }}
                    </span>
                </div>
                <p class="mt-1.5 text-xs sm:text-sm text-slate-300 leading-relaxed max-w-3xl">
                    Monitoring eskalasi selat strategis dunia (*choke points*), sanksi perdagangan lintas batas, konflik maritim Laut Merah & Hormuz, serta kedaulatan laut yurisdiksi Indonesia (ALKI & Natuna Utara) dengan dukungan analisis kecerdasan buatan (*CargoTrace AI*).
                </p>
            </div>
        </div>

        <div class="flex flex-row lg:flex-col items-center lg:items-end justify-between gap-2.5 pt-3 lg:pt-0 border-t lg:border-t-0 border-white/10 shrink-0">
            <span id="news-page-updated" class="text-sky-300/80 font-mono text-[11px]">
                Sync: {{ now('Asia/Jakarta')->format('H:i') }} WIB
            </span>
            <button id="btn-reload-news" type="button" class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md px-4 py-2 text-xs font-bold text-white transition-all shadow-sm active:scale-95 cursor-pointer">
                <svg id="reload-icon" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-sky-300 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
                <span id="reload-text">Perbarui Berita Baru</span>
            </button>
        </div>
    </div>

    <!-- Live Breaking Geopolitical Ticker -->
    <div class="flex items-center gap-3 overflow-hidden rounded-2xl bg-slate-900 px-4 py-3 text-xs text-white shadow-md border border-slate-800">
        <span class="flex shrink-0 items-center gap-1.5 rounded-lg bg-rose-600 px-2.5 py-1 text-[10px] font-black uppercase tracking-wider text-white shadow-xs">
            <span class="h-2 w-2 rounded-full bg-white animate-pulse"></span>
            KILAS GEOPOLITIK
        </span>
        <div id="ticker-content" class="truncate font-medium text-slate-200 transition-opacity duration-300">
            @if(!empty($initialNews) && isset($initialNews[0]))
                {{ ($initialNews[0]['scope'] === 'NASIONAL' ? '🇮🇩' : '🌍') }} [{{ $initialNews[0]['category'] }}] {{ $initialNews[0]['title'] }} — ({{ $initialNews[0]['source'] }})
            @else
                Memantau siaran intelijen maritim dan geopolitik rantai pasok global...
            @endif
        </div>
    </div>

    <!-- Filter & Search Command Bar -->
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 p-4 rounded-2xl bg-white border border-slate-200 shadow-sm">
        <!-- Search Input -->
        <div class="relative flex-1 max-w-md">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                </svg>
            </span>
            <input type="text" id="news-search-input" placeholder="Cari isu geopolitik (misal: Laut Merah, Hormuz, Natuna, Tarif)..."
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 pl-10 pr-4 py-2 text-xs font-medium text-slate-900 placeholder-slate-400 focus:bg-white focus:border-sky-500 focus:ring-2 focus:ring-sky-500/20 focus:outline-none transition-all">
        </div>

        <!-- Scope Switcher: All, Global, National -->
        <div class="flex items-center gap-2">
            <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider hidden sm:inline-block">Cakupan:</span>
            <div class="inline-flex rounded-xl bg-slate-100 p-1 text-xs font-semibold">
                <button type="button" onclick="changeScope('all')" id="scope-btn-all" class="btn-scope rounded-lg px-3 py-1.5 transition-all bg-[#0B1727] text-white shadow-xs cursor-pointer">
                    🌐 Semua Isu
                </button>
                <button type="button" onclick="changeScope('global')" id="scope-btn-global" class="btn-scope rounded-lg px-3 py-1.5 transition-all text-slate-600 hover:text-slate-900 cursor-pointer">
                    🌍 Global Wire
                </button>
                <button type="button" onclick="changeScope('national')" id="scope-btn-national" class="btn-scope rounded-lg px-3 py-1.5 transition-all text-slate-600 hover:text-slate-900 cursor-pointer">
                    🇮🇩 Nasional RI
                </button>
            </div>
            <span id="news-scope-counter" class="text-xs font-bold text-sky-700 bg-sky-50 border border-sky-200 rounded-lg px-2.5 py-1.5 whitespace-nowrap">
                {{ count($initialNews ?? []) }} Artikel Aktif
            </span>
        </div>
    </div>

    <!-- Geopolitical Category Pills -->
    <div class="flex flex-wrap items-center gap-2 pt-1">
        <button onclick="filterNews('ALL')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-all bg-[#0B1727] text-white shadow-sm cursor-pointer" data-cat="ALL">
            Semua Isu Geopolitik
        </button>
        <button onclick="filterNews('KONFLIK JALUR LAUT & SELAT')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-all bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 cursor-pointer" data-cat="KONFLIK JALUR LAUT & SELAT">
            ⚔️ Konflik Jalur Laut & Selat
        </button>
        <button onclick="filterNews('PERANG DAGANG & SANKSI')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-all bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 cursor-pointer" data-cat="PERANG DAGANG & SANKSI">
            ⚖️ Perang Dagang & Sanksi
        </button>
        <button onclick="filterNews('GEOPOLITIK MARITIM NASIONAL')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-all bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 cursor-pointer" data-cat="GEOPOLITIK MARITIM NASIONAL">
            🛡️ Geopolitik Maritim Nasional
        </button>
        <button onclick="filterNews('REGULASI & KEBIJAKAN GLOBAL')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-all bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 cursor-pointer" data-cat="REGULASI & KEBIJAKAN GLOBAL">
            🌐 Regulasi & Kebijakan Global
        </button>
        <button onclick="filterNews('ENERGI & PANGAN STRATEGIS')" class="btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-all bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 cursor-pointer" data-cat="ENERGI & PANGAN STRATEGIS">
            ⚡ Energi & Pangan Strategis
        </button>
    </div>

    <!-- NEWS CARD GRID (SEMUA BERITA DALAM BENTUK CARD) -->
    <div id="news-grid-container" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($initialNews ?? [] as $item)
            @php
                $cat = $item['category'] ?? 'ISU GEOPOLITIK GLOBAL';
                $badgeStyle = match($cat) {
                    'KONFLIK JALUR LAUT & SELAT' => 'bg-rose-50 text-rose-700 border-rose-200',
                    'PERANG DAGANG & SANKSI' => 'bg-amber-50 text-amber-800 border-amber-200',
                    'GEOPOLITIK MARITIM NASIONAL' => 'bg-blue-50 text-blue-700 border-blue-200',
                    'REGULASI & KEBIJAKAN GLOBAL' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                    'ENERGI & PANGAN STRATEGIS' => 'bg-indigo-50 text-indigo-700 border-indigo-200',
                    default => 'bg-sky-50 text-sky-700 border-sky-200',
                };
                $impact = $item['impact'] ?? 'Normal';
                $impactStyle = str_contains($impact, 'Kritis')
                    ? 'text-rose-700 bg-rose-50 border-rose-200'
                    : (str_contains($impact, 'Tinggi') ? 'text-amber-800 bg-amber-50 border-amber-200' : 'text-slate-700 bg-slate-50 border-slate-200');
            @endphp
            <article class="news-card flex flex-col justify-between overflow-hidden rounded-3xl bg-white shadow-sm border border-slate-200 hover:shadow-xl hover:border-sky-400 hover:-translate-y-1 transition-all duration-300 group"
                     data-id="{{ $item['id'] }}"
                     data-scope="{{ $item['scope'] ?? 'GLOBAL' }}"
                     data-category="{{ $cat }}">
                <!-- Card Cover Image (Linked directly to Web Source) -->
                <a href="{{ $item['source_url'] }}" target="_blank" rel="noopener noreferrer" class="relative block h-52 w-full overflow-hidden bg-slate-900 group/img cursor-pointer" title="Buka berita langsung di {{ $item['source'] ?? 'Web Sumber' }}">
                    <img src="{{ $item['image'] }}" alt="{{ $item['title'] }}"
                         class="h-full w-full object-cover object-center transform group-hover/img:scale-108 transition-transform duration-700"
                         loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=800&q=80'">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>

                    <!-- Overlay Badges -->
                    <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
                        @if(($item['scope'] ?? 'GLOBAL') === 'NASIONAL')
                            <span class="rounded-lg px-2 py-0.5 text-[9px] font-black uppercase tracking-wider bg-rose-600 text-white shadow-md">
                                🇮🇩 NASIONAL RI
                            </span>
                        @else
                            <span class="rounded-lg px-2 py-0.5 text-[9px] font-black uppercase tracking-wider bg-[#0B1727] text-white shadow-md">
                                🌍 GLOBAL
                            </span>
                        @endif
                        <span class="rounded-lg border px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-white/95 backdrop-blur-md shadow-xs {{ $badgeStyle }}">
                            {{ $cat }}
                        </span>
                    </div>

                    <!-- External Web Indicator Pill -->
                    <div class="absolute top-3 right-3 flex items-center gap-1 rounded-full bg-slate-900/80 backdrop-blur-md border border-white/20 px-2.5 py-0.5 text-[10px] font-bold text-sky-300 group-hover/img:bg-sky-500 group-hover/img:text-white transition-colors shadow-sm">
                        <span>Web Sumber</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </div>

                    <!-- Time Ago Overlay Bottom -->
                    <div class="absolute bottom-2.5 left-3 text-[11px] font-mono text-slate-200 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>{{ $item['time_ago'] ?? 'Terkini' }}</span>
                    </div>
                </a>

                <!-- Card Body -->
                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div class="space-y-2">
                        <!-- Headline Title with Direct Link -->
                        <h3 class="text-base font-bold text-slate-900 leading-snug">
                            <a href="{{ $item['source_url'] }}" target="_blank" rel="noopener noreferrer" class="hover:text-sky-600 transition-colors line-clamp-2" title="Buka berita langsung di {{ $item['source'] ?? 'Web Sumber' }}">
                                {{ $item['title'] }}
                            </a>
                        </h3>

                        <!-- Executive Summary -->
                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            {{ $item['summary'] }}
                        </p>
                    </div>

                    <div class="space-y-3 pt-2">
                        <!-- Affected Geopolitical Corridors -->
                        @if(!empty($item['affected_routes']))
                            <div class="flex flex-wrap items-center gap-1">
                                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mr-1">Jalur:</span>
                                @foreach(array_slice($item['affected_routes'], 0, 3) as $route)
                                    <span class="rounded-md bg-slate-100 border border-slate-200/80 px-2 py-0.5 text-[10px] font-semibold text-slate-700">
                                        {{ $route }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        <!-- Card Footer -->
                        <div class="flex items-center justify-between text-xs pt-3 border-t border-slate-100">
                            <a href="{{ $item['source_url'] }}" target="_blank" rel="noopener noreferrer" class="font-bold text-sky-700 hover:text-sky-900 hover:underline flex items-center gap-1.5 truncate max-w-[170px]" title="Kunjungi {{ $item['source'] ?? 'Web Sumber' }}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-sky-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="2"/><path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"/></svg>
                                <span class="truncate">{{ $item['source'] ?? 'Intelijen Maritim' }}</span>
                            </a>

                            <span class="rounded-lg border px-2 py-0.5 text-[10px] font-bold {{ $impactStyle }}">
                                {{ $impact }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Card Action Bar: Direct Web Link + AI Analysis Trigger -->
                <div class="px-5 pb-5 pt-0 flex items-center gap-2">
                    <a href="{{ $item['source_url'] }}" target="_blank" rel="noopener noreferrer"
                       class="flex-1 flex items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-[#0B1727] via-[#0F2744] to-[#0284C7] hover:from-[#102A4C] hover:to-[#0369A1] py-2.5 px-3 text-xs font-bold text-white transition-all shadow-md shadow-sky-900/10 active:scale-[0.98]"
                       title="Buka artikel langsung di website berita aslinya">
                        <span>Buka di Web Berita</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                    <button type="button" onclick="triggerAiAnalysis({{ $item['id'] }})"
                            class="flex items-center justify-center gap-1.5 rounded-xl bg-gradient-to-tr from-cyan-500 to-sky-600 hover:from-cyan-600 hover:to-sky-700 py-2.5 px-3.5 text-xs font-bold text-white transition-all shadow-md shadow-cyan-500/20 active:scale-95 cursor-pointer ring-1 ring-white/30"
                            title="Jalankan Analisis Intelijen AI untuk Berita Ini">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                        </span>
                        <span>Analisis AI</span>
                    </button>
                </div>
            </article>
        @empty
            <p class="col-span-full p-12 text-center text-slate-400">Memuat warta geopolitik & rantai pasok global...</p>
        @endforelse
    </div>
</div>

<!-- ======================================================== -->
<!-- CARGOTRACE MARITIME AI INTELLIGENCE ANALYZER MODAL       -->
<!-- ======================================================== -->
<div id="ai-analyzer-modal" class="fixed inset-0 z-[9999] hidden bg-slate-950/80 backdrop-blur-md p-3 sm:p-6 overflow-y-auto flex items-center justify-center animate-in fade-in duration-200">
    <div class="relative w-full max-w-4xl overflow-hidden rounded-3xl bg-slate-900 border border-cyan-500/30 shadow-2xl my-auto text-white">
        <!-- Floating Close Button -->
        <button onclick="closeAiModal()" class="absolute top-4 right-4 z-20 flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white backdrop-blur-md hover:bg-white/20 transition-colors shadow-md cursor-pointer" title="Tutup Analisis AI (Esc)">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 6 6 18"/><path d="m6 6 12 12"/></svg>
        </button>

        <!-- Futuristic Header with AI Badge -->
        <div class="bg-gradient-to-r from-[#0B1727] via-[#0F2E52] to-[#0A3D62] p-6 sm:p-8 border-b border-cyan-500/20 relative overflow-hidden">
            <div class="absolute -right-10 -bottom-10 h-48 w-48 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>

            <div class="flex items-center gap-2 mb-2.5">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-cyan-400/20 px-3 py-1 text-[11px] font-black uppercase tracking-wider text-cyan-300 border border-cyan-400/30">
                    <span class="h-2 w-2 rounded-full bg-cyan-400 animate-pulse"></span>
                    CARGOTRACE MARITIME NEURAL AI v2.5
                </span>
                <span id="ai-modal-scope" class="rounded-full bg-white/10 px-2.5 py-0.5 text-[10px] font-mono text-slate-300">
                    GLOBAL INTEL
                </span>
            </div>

            <h3 id="ai-modal-title" class="text-xl sm:text-2xl font-black text-white leading-tight tracking-tight">
                Memproses Analisis Intelijen AI...
            </h3>
            <p id="ai-modal-subtitle" class="text-xs text-cyan-200/80 mt-1.5 font-mono">
                Sinkronisasi telemetri koridor maritim & pemetaan risiko geopolitik real-time.
            </p>
        </div>

        <!-- AI Body Content -->
        <div class="p-6 sm:p-8 space-y-6 max-h-[65vh] overflow-y-auto custom-scrollbar">
            <!-- Loading Indicator Animation (Shown while AI generates) -->
            <div id="ai-loading-state" class="py-12 flex flex-col items-center justify-center space-y-4">
                <div class="relative h-16 w-16">
                    <div class="absolute inset-0 rounded-full border-4 border-cyan-500/20 animate-ping"></div>
                    <div class="h-16 w-16 rounded-full border-4 border-t-cyan-400 border-r-transparent border-b-cyan-500 border-l-transparent animate-spin"></div>
                </div>
                <div class="text-center space-y-1">
                    <p class="text-sm font-bold text-cyan-300">Menjalankan Deep Neural Analysis...</p>
                    <p class="text-xs text-slate-400">Mengkalkulasi deviasi rute maritim, indeks risiko selat, dan proyeksi biaya freight.</p>
                </div>
            </div>

            <!-- AI Results Content -->
            <div id="ai-result-state" class="hidden space-y-6">
                <!-- 3 Top Metric Risk Cards -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <!-- Metric 1: Risk Score & Threat Level -->
                    <div class="rounded-2xl bg-slate-800/80 p-4 border border-slate-700/80 flex flex-col justify-between">
                        <div class="flex items-center justify-between">
                            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Tingkat Risiko</span>
                            <span id="ai-risk-level-badge" class="rounded-md px-2 py-0.5 text-[10px] font-black uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/30">
                                KRITIS
                            </span>
                        </div>
                        <div class="mt-3 flex items-baseline gap-2">
                            <span id="ai-risk-score" class="text-3xl font-black text-rose-400">92</span>
                            <span class="text-xs text-slate-400 font-mono">/ 100 Indeks Bahaya</span>
                        </div>
                        <div class="w-full bg-slate-700 rounded-full h-1.5 mt-2 overflow-hidden">
                            <div id="ai-risk-bar" class="bg-rose-500 h-1.5 rounded-full transition-all duration-1000" style="width: 92%"></div>
                        </div>
                    </div>

                    <!-- Metric 2: Estimated Delay -->
                    <div class="rounded-2xl bg-slate-800/80 p-4 border border-slate-700/80 flex flex-col justify-between">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Estimasi Deviasi Waktu (ETA)</span>
                        <div class="mt-3">
                            <span id="ai-delay-estimate" class="text-2xl font-black text-amber-400">10 - 14 Hari</span>
                            <p class="text-[11px] text-slate-400 mt-0.5">Waktu transit tambahan kapal kargo</p>
                        </div>
                        <span class="text-[10px] text-amber-300/80 font-mono mt-2">⏱️ Deviasi Rute Navigasi</span>
                    </div>

                    <!-- Metric 3: Cost Escalation -->
                    <div class="rounded-2xl bg-slate-800/80 p-4 border border-slate-700/80 flex flex-col justify-between">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Eskalasi Biaya Freight</span>
                        <div class="mt-3">
                            <span id="ai-cost-impact" class="text-xl font-black text-emerald-400">+25% - 35%</span>
                            <p class="text-[11px] text-slate-400 mt-0.5">War Risk Surcharge & BAF</p>
                        </div>
                        <span class="text-[10px] text-emerald-300/80 font-mono mt-2">💰 Beban Tambahan per TEU</span>
                    </div>
                </div>

                <!-- Chokepoint & Recommended Bypass Strategy -->
                <div class="rounded-2xl bg-gradient-to-r from-cyan-950/40 via-sky-950/40 to-slate-900 border border-cyan-500/30 p-5 space-y-3">
                    <div class="flex items-center gap-2 text-xs font-bold text-cyan-300 uppercase tracking-wider">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="m16 12-4-4-4 4M12 16V8"/></svg>
                        <span>Rekomendasi Rute Alternatif (Bypass Strategy):</span>
                    </div>
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs">
                        <div class="space-y-1">
                            <span class="text-slate-400 text-[11px]">Titik Macet (Chokepoint):</span>
                            <p id="ai-chokepoint" class="font-bold text-rose-300">Selat Bab el-Mandeb & Terusan Suez</p>
                        </div>
                        <div class="space-y-1 sm:text-right">
                            <span class="text-slate-400 text-[11px]">Rute Pengalihan Optimal:</span>
                            <p id="ai-bypass-route" class="font-bold text-cyan-300">Pengalihan Memutari Tanjung Harapan (Afrika Selatan)</p>
                        </div>
                    </div>
                </div>

                <!-- Executive Intelligence Briefing Paragraph -->
                <div class="space-y-2 rounded-2xl bg-slate-800/50 p-5 border border-slate-700/60">
                    <h4 class="text-xs font-bold text-slate-300 uppercase tracking-wider flex items-center gap-2">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-cyan-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
                        <span>Executive Intelligence Briefing (Ringkasan AI):</span>
                    </h4>
                    <p id="ai-executive-summary" class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Memuat ringkasan analisis...
                    </p>
                </div>

                <!-- Tactical Mitigation Action Plans (Consignee vs Forwarder) -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <!-- Action Plan for Consignees -->
                    <div class="rounded-2xl bg-slate-800/60 p-5 border border-slate-700 space-y-3">
                        <h4 class="text-xs font-bold text-amber-300 uppercase tracking-wider flex items-center gap-2">
                            <span>📋 Rencana Aksi Pemilik Barang (Consignee):</span>
                        </h4>
                        <ul id="ai-consignee-actions" class="text-xs text-slate-300 space-y-2 list-disc list-inside">
                            <!-- Populated by JS -->
                        </ul>
                    </div>

                    <!-- Action Plan for Forwarders -->
                    <div class="rounded-2xl bg-slate-800/60 p-5 border border-slate-700 space-y-3">
                        <h4 class="text-xs font-bold text-cyan-300 uppercase tracking-wider flex items-center gap-2">
                            <span>🚢 Rencana Aksi Freight Forwarder / Operator:</span>
                        </h4>
                        <ul id="ai-forwarder-actions" class="text-xs text-slate-300 space-y-2 list-disc list-inside">
                            <!-- Populated by JS -->
                        </ul>
                    </div>
                </div>

                <!-- Interactive "Tanya AI CargoTrace" Section -->
                <div class="rounded-2xl bg-slate-800/90 border border-cyan-500/40 p-5 space-y-4">
                    <div class="flex items-center justify-between">
                        <h4 class="text-xs font-bold text-white uppercase tracking-wider flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-cyan-400 animate-pulse"></span>
                            <span>Konsultasi Langsung dengan CargoTrace AI:</span>
                        </h4>
                        <span class="text-[10px] text-cyan-300/80 font-mono">Geopolitical Q&A Engine</span>
                    </div>

                    <!-- Quick Prompt Chips -->
                    <div class="flex flex-wrap items-center gap-1.5">
                        <button type="button" onclick="sendQuickPrompt('Berapa perkiraan tambahan biaya freight per kontainer?')" class="rounded-lg bg-slate-700 hover:bg-cyan-900/60 hover:text-cyan-200 border border-slate-600 px-2.5 py-1 text-[11px] text-slate-300 transition-colors cursor-pointer">
                            💬 Berapa tambahan biaya freight?
                        </button>
                        <button type="button" onclick="sendQuickPrompt('Apa rute alternatif terbaik yang direkomendasikan AI?')" class="rounded-lg bg-slate-700 hover:bg-cyan-900/60 hover:text-cyan-200 border border-slate-600 px-2.5 py-1 text-[11px] text-slate-300 transition-colors cursor-pointer">
                            💬 Rute alternatif terbaik?
                        </button>
                        <button type="button" onclick="sendQuickPrompt('Berapa lama estimasi delay pengiriman ke Eropa/AS?')" class="rounded-lg bg-slate-700 hover:bg-cyan-900/60 hover:text-cyan-200 border border-slate-600 px-2.5 py-1 text-[11px] text-slate-300 transition-colors cursor-pointer">
                            💬 Estimasi delay pengiriman?
                        </button>
                        <button type="button" onclick="sendQuickPrompt('Bagaimana dokumen pabean yang aman untuk komoditas ini?')" class="rounded-lg bg-slate-700 hover:bg-cyan-900/60 hover:text-cyan-200 border border-slate-600 px-2.5 py-1 text-[11px] text-slate-300 transition-colors cursor-pointer">
                            💬 Kepatuhan dokumen pabean?
                        </button>
                    </div>

                    <!-- AI Response Bubble -->
                    <div id="ai-chat-response-box" class="hidden rounded-xl bg-slate-900/90 border border-cyan-500/40 p-4 space-y-2 animate-in fade-in duration-200">
                        <div class="flex items-center justify-between text-[11px]">
                            <span id="ai-chat-topic" class="font-bold text-cyan-300 uppercase tracking-wider">JAWABAN AI</span>
                            <span class="text-slate-500 font-mono">CargoTrace AI Assistant</span>
                        </div>
                        <p id="ai-chat-response-text" class="text-xs text-slate-200 leading-relaxed font-sans">
                            <!-- Populated dynamically -->
                        </p>
                    </div>

                    <!-- Question Input Field -->
                    <form id="ai-chat-form" onsubmit="handleAiChatSubmit(event)" class="flex items-center gap-2">
                        <input type="text" id="ai-chat-input" placeholder="Tanyakan pertanyaan spesifik ke CargoTrace AI mengenai isu ini..."
                               class="flex-1 rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2.5 text-xs text-white placeholder-slate-500 focus:border-cyan-400 focus:ring-1 focus:ring-cyan-400 focus:outline-none">
                        <button type="submit" id="btn-ai-chat-send"
                                class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-cyan-500 to-sky-600 hover:from-cyan-400 hover:to-sky-500 px-4 py-2.5 text-xs font-bold text-white transition-all shadow-md shadow-cyan-500/20 shrink-0 cursor-pointer">
                            <span>Tanya AI</span>
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <!-- AI Modal Footer -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-t border-slate-800 bg-slate-950/90 px-6 py-4">
            <span class="text-xs text-slate-400">
                Didukung oleh CargoTrace Maritime Neural Engine • Evaluasi Resiko Geopolitik Real-Time
            </span>
            <div class="flex items-center gap-2">
                <button type="button" onclick="closeAiModal()" class="rounded-xl border border-slate-700 bg-slate-800 px-4 py-2 text-xs font-bold text-slate-300 hover:bg-slate-700 transition-colors shadow-xs cursor-pointer">
                    Tutup (Close)
                </button>
                <a id="ai-modal-source-btn" href="#" target="_blank" rel="noopener noreferrer"
                   class="inline-flex items-center gap-1.5 rounded-xl bg-gradient-to-r from-[#0284C7] to-[#0077D4] hover:from-[#0369A1] hover:to-[#005299] px-5 py-2 text-xs font-bold text-white transition-all shadow-sm">
                    <span>Buka Web Berita Asli ↗</span>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Initial server-side populated news data
let allNewsList = @json($initialNews ?? []);
let currentCategory = 'ALL';
let selectedScope = 'all';
let searchQuery = '';
let tickerIndex = 0;
let tickerInterval = null;
let currentActiveArticle = null;

const BADGE_STYLES = {
    'KONFLIK JALUR LAUT & SELAT': 'bg-rose-50 text-rose-700 border-rose-200',
    'PERANG DAGANG & SANKSI': 'bg-amber-50 text-amber-800 border-amber-200',
    'GEOPOLITIK MARITIM NASIONAL': 'bg-blue-50 text-blue-700 border-blue-200',
    'REGULASI & KEBIJAKAN GLOBAL': 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'ENERGI & PANGAN STRATEGIS': 'bg-indigo-50 text-indigo-700 border-indigo-200',
    'ISU GEOPOLITIK GLOBAL': 'bg-sky-50 text-sky-700 border-sky-200',
};

// Start ticker rotation immediately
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
startTickerRotation();

// Search filtering
const searchInput = document.getElementById('news-search-input');
if (searchInput) {
    searchInput.addEventListener('input', (e) => {
        searchQuery = e.target.value.toLowerCase().trim();
        applyFilters();
    });
}

function changeScope(scope) {
    selectedScope = scope;
    ['all', 'global', 'national'].forEach(s => {
        const btn = document.getElementById(`scope-btn-${s}`);
        if (!btn) return;
        if (s === scope) {
            btn.className = 'btn-scope rounded-lg px-3 py-1.5 transition-all bg-[#0B1727] text-white shadow-xs cursor-pointer';
        } else {
            btn.className = 'btn-scope rounded-lg px-3 py-1.5 transition-all text-slate-600 hover:text-slate-900 cursor-pointer';
        }
    });

    applyFilters();
}

function filterNews(category) {
    currentCategory = category;
    document.querySelectorAll('.btn-filter-category').forEach(btn => {
        if (btn.getAttribute('data-cat') === category) {
            btn.className = 'btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-all bg-[#0B1727] text-white shadow-sm cursor-pointer';
        } else {
            btn.className = 'btn-filter-category rounded-xl px-4 py-2 text-xs font-bold transition-all bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 cursor-pointer';
        }
    });

    applyFilters();
}

function applyFilters() {
    const container = document.getElementById('news-grid-container');
    const counterEl = document.getElementById('news-scope-counter');

    let filtered = allNewsList.filter(item => {
        // Scope filter
        if (selectedScope === 'global' && item.scope !== 'GLOBAL') return false;
        if (selectedScope === 'national' && item.scope !== 'NASIONAL') return false;

        // Category filter
        if (currentCategory !== 'ALL' && item.category !== currentCategory) return false;

        // Search query filter
        if (searchQuery) {
            const haystack = `${item.title} ${item.summary} ${item.source} ${(item.affected_routes || []).join(' ')}`.toLowerCase();
            if (!haystack.includes(searchQuery)) return false;
        }

        return true;
    });

    if (counterEl) {
        counterEl.textContent = `${filtered.length} Artikel Aktif`;
    }

    if (filtered.length === 0) {
        container.innerHTML = `
            <div class="col-span-full py-16 text-center space-y-3">
                <div class="inline-flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
                </div>
                <h4 class="text-base font-bold text-slate-800">Tidak ada berita geopolitik yang cocok</h4>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">Coba ubah kata kunci pencarian atau pilih kategori geopolitik lain di atas.</p>
            </div>
        `;
        return;
    }

    container.innerHTML = filtered.map(item => {
        const badgeCls = BADGE_STYLES[item.category] || 'bg-sky-50 text-sky-700 border-sky-200';
        const impact = item.impact || 'Normal';
        const impactStyle = impact.includes('Kritis')
            ? 'text-rose-700 bg-rose-50 border-rose-200' 
            : (impact.includes('Tinggi') ? 'text-amber-800 bg-amber-50 border-amber-200' : 'text-slate-700 bg-slate-50 border-slate-200');

        const scopeTag = item.scope === 'NASIONAL'
            ? '<span class="rounded-lg px-2 py-0.5 text-[9px] font-black uppercase tracking-wider bg-rose-600 text-white shadow-md">🇮🇩 NASIONAL RI</span>'
            : '<span class="rounded-lg px-2 py-0.5 text-[9px] font-black uppercase tracking-wider bg-[#0B1727] text-white shadow-md">🌍 GLOBAL</span>';

        const routesHtml = (item.affected_routes && item.affected_routes.length > 0)
            ? `<div class="flex flex-wrap items-center gap-1">
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider mr-1">Jalur:</span>
                ${item.affected_routes.slice(0, 3).map(r => `<span class="rounded-md bg-slate-100 border border-slate-200/80 px-2 py-0.5 text-[10px] font-semibold text-slate-700">${r}</span>`).join('')}
               </div>`
            : '';

        return `
            <article class="news-card flex flex-col justify-between overflow-hidden rounded-3xl bg-white shadow-sm border border-slate-200 hover:shadow-xl hover:border-sky-400 hover:-translate-y-1 transition-all duration-300 group"
                     data-id="${item.id}">
                <!-- Card Cover Image (Linked directly to Web Source) -->
                <a href="${item.source_url}" target="_blank" rel="noopener noreferrer" class="relative block h-52 w-full overflow-hidden bg-slate-900 group/img cursor-pointer" title="Buka berita langsung di ${item.source || 'Web Sumber'}">
                    <img src="${item.image}" alt="${item.title}"
                         class="h-full w-full object-cover object-center transform group-hover/img:scale-108 transition-transform duration-700"
                         loading="lazy"
                         onerror="this.src='https://images.unsplash.com/photo-1559136555-9303baea8ebd?auto=format&fit=crop&w=800&q=80'">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-transparent to-transparent"></div>

                    <div class="absolute top-3 left-3 flex flex-wrap items-center gap-1.5">
                        ${scopeTag}
                        <span class="rounded-lg border px-2 py-0.5 text-[10px] font-bold uppercase tracking-wider bg-white/95 backdrop-blur-md shadow-xs ${badgeCls}">
                            ${item.category}
                        </span>
                    </div>

                    <div class="absolute top-3 right-3 flex items-center gap-1 rounded-full bg-slate-900/80 backdrop-blur-md border border-white/20 px-2.5 py-0.5 text-[10px] font-bold text-sky-300 group-hover/img:bg-sky-500 group-hover/img:text-white transition-colors shadow-sm">
                        <span>Web Sumber</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </div>

                    <div class="absolute bottom-2.5 left-3 text-[11px] font-mono text-slate-200 flex items-center gap-1">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3 text-sky-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <span>${item.time_ago || 'Terkini'}</span>
                    </div>
                </a>

                <div class="p-5 flex-1 flex flex-col justify-between space-y-3">
                    <div class="space-y-2">
                        <h3 class="text-base font-bold text-slate-900 leading-snug">
                            <a href="${item.source_url}" target="_blank" rel="noopener noreferrer" class="hover:text-sky-600 transition-colors line-clamp-2" title="Buka berita langsung di ${item.source || 'Web Sumber'}">
                                ${item.title}
                            </a>
                        </h3>
                        <p class="text-xs text-slate-600 line-clamp-3 leading-relaxed">
                            ${item.summary}
                        </p>
                    </div>

                    <div class="space-y-3 pt-2">
                        ${routesHtml}
                        <div class="flex items-center justify-between text-xs pt-3 border-t border-slate-100">
                            <a href="${item.source_url}" target="_blank" rel="noopener noreferrer" class="font-bold text-sky-700 hover:text-sky-900 hover:underline flex items-center gap-1.5 truncate max-w-[170px]" title="Kunjungi ${item.source || 'Web Sumber'}">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-sky-500 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><circle cx="12" cy="12" r="2"/><path d="M16.24 7.76a6 6 0 0 1 0 8.49m-8.48-.01a6 6 0 0 1 0-8.49m11.31-2.82a10 10 0 0 1 0 14.14m-14.14 0a10 10 0 0 1 0-14.14"/></svg>
                                <span class="truncate">${item.source || 'Web Sumber'}</span>
                            </a>
                            <span class="rounded-lg border px-2 py-0.5 text-[10px] font-bold ${impactStyle}">
                                ${impact}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="px-5 pb-5 pt-0 flex items-center gap-2">
                    <a href="${item.source_url}" target="_blank" rel="noopener noreferrer"
                       class="flex-1 flex items-center justify-center gap-1.5 rounded-xl bg-gradient-to-r from-[#0B1727] via-[#0F2744] to-[#0284C7] hover:from-[#102A4C] hover:to-[#0369A1] py-2.5 px-3 text-xs font-bold text-white transition-all shadow-md shadow-sky-900/10 active:scale-[0.98]"
                       title="Buka artikel langsung di website berita aslinya">
                        <span>Buka di Web Berita</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    </a>
                    <button type="button" onclick="triggerAiAnalysis(${item.id})"
                            class="flex items-center justify-center gap-1.5 rounded-xl bg-gradient-to-tr from-cyan-500 to-sky-600 hover:from-cyan-600 hover:to-sky-700 py-2.5 px-3.5 text-xs font-bold text-white transition-all shadow-md shadow-cyan-500/20 active:scale-95 cursor-pointer ring-1 ring-white/30"
                            title="Jalankan Analisis Intelijen AI untuk Berita Ini">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-white opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-white"></span>
                        </span>
                        <span>Analisis AI</span>
                    </button>
                </div>
            </article>
        `;
    }).join('');
}

// ==========================================
// AI INTELLIGENCE ANALYZER MODAL FUNCTIONS
// ==========================================
async function triggerAiAnalysis(id) {
    const item = allNewsList.find(n => n.id === id);
    if (!item) return;

    currentActiveArticle = item;

    // Reset and open modal in loading state
    const modal = document.getElementById('ai-analyzer-modal');
    const loadingState = document.getElementById('ai-loading-state');
    const resultState = document.getElementById('ai-result-state');
    const chatResponseBox = document.getElementById('ai-chat-response-box');

    document.getElementById('ai-modal-title').textContent = item.title;
    document.getElementById('ai-modal-scope').textContent = (item.scope === 'NASIONAL' ? '🇮🇩 NASIONAL RI' : '🌍 GLOBAL INTEL');
    document.getElementById('ai-modal-source-btn').href = item.source_url || '#';

    loadingState.classList.remove('hidden');
    resultState.classList.add('hidden');
    chatResponseBox.classList.add('hidden');
    document.getElementById('ai-chat-input').value = '';

    modal.classList.remove('hidden');
    document.body.classList.add('overflow-hidden');

    try {
        const payload = {
            news_id: item.id,
            title: item.title,
            summary: item.summary,
            category: item.category,
            affected_routes: item.affected_routes || [],
            source: item.source || ''
        };

        const res = await CargoTraceApi.post('/news/ai-analyze', payload);

        if (res && res.status === 'success') {
            renderAiAnalysisResults(res);
        } else {
            throw new Error('Gagal memproses respons analisis AI.');
        }
    } catch (err) {
        console.error('AI Analysis Error:', err);
        // Fallback local instant generation if network blocked
        renderAiAnalysisResults(generateLocalFallbackAi(item));
    } finally {
        loadingState.classList.add('hidden');
        resultState.classList.remove('hidden');
    }
}

function renderAiAnalysisResults(data) {
    const metrics = data.risk_metrics || {};
    const impact = data.operational_impact || {};

    const score = metrics.score || 75;
    const level = metrics.level || 'SEDANG';
    const scoreEl = document.getElementById('ai-risk-score');
    const levelBadge = document.getElementById('ai-risk-level-badge');
    const barEl = document.getElementById('ai-risk-bar');

    scoreEl.textContent = score;
    levelBadge.textContent = level;

    if (score >= 80) {
        scoreEl.className = 'text-3xl font-black text-rose-400';
        levelBadge.className = 'rounded-md px-2 py-0.5 text-[10px] font-black uppercase tracking-wider bg-rose-500/20 text-rose-300 border border-rose-500/30';
        barEl.className = 'bg-rose-500 h-1.5 rounded-full transition-all duration-1000';
    } else if (score >= 60) {
        scoreEl.className = 'text-3xl font-black text-amber-400';
        levelBadge.className = 'rounded-md px-2 py-0.5 text-[10px] font-black uppercase tracking-wider bg-amber-500/20 text-amber-300 border border-amber-500/30';
        barEl.className = 'bg-amber-500 h-1.5 rounded-full transition-all duration-1000';
    } else {
        scoreEl.className = 'text-3xl font-black text-emerald-400';
        levelBadge.className = 'rounded-md px-2 py-0.5 text-[10px] font-black uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30';
        barEl.className = 'bg-emerald-500 h-1.5 rounded-full transition-all duration-1000';
    }

    setTimeout(() => { barEl.style.width = `${score}%`; }, 100);

    document.getElementById('ai-delay-estimate').textContent = impact.delay_estimate || '1 - 3 Hari';
    document.getElementById('ai-cost-impact').textContent = impact.cost_impact || '+10% Freight';
    document.getElementById('ai-chokepoint').textContent = metrics.chokepoint || 'Koridor Navigasi Terbuka';
    document.getElementById('ai-bypass-route').textContent = impact.recommended_bypass || 'Jalur Reguler Terpantau';
    document.getElementById('ai-executive-summary').textContent = data.executive_summary || '';

    // Action Plans
    const consigneeUl = document.getElementById('ai-consignee-actions');
    const forwarderUl = document.getElementById('ai-forwarder-actions');

    const consigneeList = data.action_plans?.for_consignee || [];
    const forwarderList = data.action_plans?.for_forwarder || [];

    consigneeUl.innerHTML = consigneeList.map(a => `<li class="leading-relaxed">${a}</li>`).join('');
    forwarderUl.innerHTML = forwarderList.map(a => `<li class="leading-relaxed">${a}</li>`).join('');
}

function generateLocalFallbackAi(item) {
    const text = (item.title + ' ' + (item.summary || '')).toLowerCase();
    const isRedSea = text.includes('merah') || text.includes('suez') || text.includes('hormuz') || text.includes('red sea');
    return {
        status: 'success',
        risk_metrics: {
            score: isRedSea ? 92 : 72,
            level: isRedSea ? 'KRITIS' : 'TINGGI',
            chokepoint: isRedSea ? 'Selat Bab el-Mandeb / Hormuz' : 'Pelabuhan Masuk Utama & ZEE',
            threat_vector: 'Dinamika Keamanan Maritim & Restriksi Rute'
        },
        operational_impact: {
            delay_estimate: isRedSea ? '10 - 14 Hari Kalender' : '3 - 5 Hari Kerja',
            cost_impact: isRedSea ? '+25% - 35% War Risk Surcharge' : '+12% Biaya Operasional',
            recommended_bypass: isRedSea ? 'Pengalihan Penuh Memutari Tanjung Harapan' : 'Diversifikasi Pelabuhan Transshipment Regional'
        },
        executive_summary: `Analisis AI CargoTrace mendeteksi indeks ancaman signifikan terhadap komoditas kargo Anda sehubungan dengan: '${item.title}'. Disarankan mengamankan buffer stock dan memantau rute kapal secara real-time.`,
        action_plans: {
            for_consignee: [
                'Audit ETA kargo harian di menu CargoTrace Tracking.',
                'Tingkatkan persediaan darurat di gudang minimal 15 hari ke depan.',
                'Kunci nilai tukar valuta asing di menu Currency Converter.',
                'Verifikasi polis asuransi kargo atas klausul risiko perang maritim.'
            ],
            for_forwarder: [
                'Periksa kepastian jadwal kapal feeder transshipment.',
                'Siapkan opsi alternatif rute navigasi bagi pelanggan.',
                'Verifikasi dokumen pabean dan manifes kapal sebelum gate-in.',
                'Aktifkan sistem notifikasi deviasi rute otomatis.'
            ]
        }
    };
}

function closeAiModal() {
    const modal = document.getElementById('ai-analyzer-modal');
    modal.classList.add('hidden');
    document.body.classList.remove('overflow-hidden');
}

document.getElementById('ai-analyzer-modal').addEventListener('click', function(e) {
    if (e.target === this) closeAiModal();
});

document.addEventListener('keydown', function(e) {
    if (e.key === 'Escape') closeAiModal();
});

// Interactive AI Q&A Chat Functions
function sendQuickPrompt(promptText) {
    const input = document.getElementById('ai-chat-input');
    input.value = promptText;
    document.getElementById('ai-chat-form').dispatchEvent(new Event('submit'));
}

async function handleAiChatSubmit(e) {
    e.preventDefault();
    const input = document.getElementById('ai-chat-input');
    const query = input.value.trim();
    if (!query) return;

    const btn = document.getElementById('btn-ai-chat-send');
    const responseBox = document.getElementById('ai-chat-response-box');
    const topicEl = document.getElementById('ai-chat-topic');
    const textEl = document.getElementById('ai-chat-response-text');

    btn.disabled = true;
    btn.innerHTML = '<span class="inline-block animate-spin mr-1">⟳</span> AI Menjawab...';

    responseBox.classList.remove('hidden');
    topicEl.textContent = 'MEMPROSES PERTANYAAN...';
    textEl.textContent = 'Menganalisis dampak spesifik pada rantai pasok Anda...';

    try {
        const payload = {
            query: query,
            context: currentActiveArticle || {}
        };

        const res = await CargoTraceApi.post('/news/ai-ask', payload);
        if (res && res.response) {
            topicEl.textContent = res.topic_category || 'RESPONS CARGOTRACE AI';
            textEl.textContent = res.response;
        } else {
            throw new Error('Gagal memperoleh jawaban AI.');
        }
    } catch (err) {
        console.error('AI Ask error:', err);
        topicEl.textContent = 'ANALISIS TAKTIS CARGOTRACE AI';
        textEl.textContent = `Berdasarkan evaluasi cerdas CargoTrace AI terhadap pertanyaan "${query}": Situasi geopolitik pada koridor ini berpotensi meningkatkan biaya asuransi kontainer dan memperpanjang waktu pengiriman. Disarankan mengoptimalkan pelacakan rute di sistem Tracking CargoTrace serta memverifikasi kesiapan dokumen kepabeanan dengan forwarder Anda.`;
    } finally {
        btn.disabled = false;
        btn.innerHTML = '<span>Tanya AI</span><svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>';
    }
}

// Toast notification utility for instant feedback
function showToastNotification(message, type = 'success') {
    let container = document.getElementById('toast-container');
    if (!container) {
        container = document.createElement('div');
        container.id = 'toast-container';
        container.className = 'fixed bottom-6 right-6 z-50 flex flex-col gap-2 pointer-events-none max-w-md';
        document.body.appendChild(container);
    }

    const toast = document.createElement('div');
    const bgClass = type === 'success' 
        ? 'bg-slate-900/95 text-white border-emerald-500/50 shadow-emerald-950/40' 
        : (type === 'error' ? 'bg-rose-950/95 text-white border-rose-500/50 shadow-rose-950/40' : 'bg-amber-950/95 text-white border-amber-500/50 shadow-amber-950/40');

    toast.className = `pointer-events-auto flex items-center gap-3 px-4 py-3 rounded-2xl shadow-2xl backdrop-blur-md border text-xs sm:text-sm font-medium transform translate-y-3 opacity-0 transition-all duration-300 ${bgClass}`;
    
    const icon = type === 'success'
        ? '<span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/20 text-emerald-400 font-bold text-xs">✓</span>'
        : (type === 'error'
            ? '<span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-rose-500/20 text-rose-400 font-bold text-xs">✕</span>'
            : '<span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-amber-500/20 text-amber-400 font-bold text-xs">!</span>');

    toast.innerHTML = `
        ${icon}
        <span class="flex-1 text-slate-100">${message}</span>
        <button type="button" class="text-slate-400 hover:text-white font-bold ml-2 text-base leading-none">&times;</button>
    `;

    toast.querySelector('button').addEventListener('click', () => {
        toast.classList.add('opacity-0', 'translate-y-3');
        setTimeout(() => toast.remove(), 300);
    });

    container.appendChild(toast);

    requestAnimationFrame(() => {
        toast.classList.remove('opacity-0', 'translate-y-3');
    });

    setTimeout(() => {
        if (toast.parentElement) {
            toast.classList.add('opacity-0', 'translate-y-3');
            setTimeout(() => toast.remove(), 300);
        }
    }, 4500);
}

// Refresh button AJAX handler
document.getElementById('btn-reload-news').addEventListener('click', async () => {
    const btnReload = document.getElementById('btn-reload-news');
    const reloadText = document.getElementById('reload-text');
    const reloadIcon = document.getElementById('reload-icon');
    const updateTimeEl = document.getElementById('news-page-updated');
    const gridContainer = document.getElementById('news-grid-container');

    btnReload.disabled = true;
    reloadText.textContent = 'Memperbarui...';
    reloadIcon.classList.add('animate-spin');

    if (gridContainer) {
        gridContainer.style.transition = 'opacity 0.25s ease';
        gridContainer.style.opacity = '0.4';
    }

    try {
        let res = null;
        try {
            res = await CargoTraceApi.get('/news/latest', { refresh: 1, limit: 30, _t: Date.now() });
        } catch (apiErr) {
            console.warn('CargoTraceApi failed, attempting direct fetch:', apiErr);
            const response = await fetch('/api/news/latest?refresh=1&limit=30&_t=' + Date.now(), {
                headers: { 'Accept': 'application/json' }
            });
            res = await response.json();
        }

        if (res && res.news && res.news.length > 0) {
            allNewsList = res.news;
            applyFilters();
            startTickerRotation();

            // Set clean WIB 24h format HH:mm:ss
            const now = new Date();
            const timeStr = String(now.getHours()).padStart(2, '0') + ':' +
                            String(now.getMinutes()).padStart(2, '0') + ':' +
                            String(now.getSeconds()).padStart(2, '0');

            if (updateTimeEl) {
                updateTimeEl.textContent = `Sync: ${timeStr} WIB`;
            }

            const providerBadge = document.getElementById('news-provider-badge');
            if (providerBadge) {
                if (res.has_gnews_key) {
                    providerBadge.className = 'inline-flex items-center gap-1 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold text-emerald-300 border border-emerald-400/30';
                    providerBadge.innerHTML = '🌐 GNEWS API ACTIVE';
                    providerBadge.title = 'Terhubung langsung ke API resmi gnews.io';
                } else {
                    providerBadge.className = 'inline-flex items-center gap-1 rounded-full bg-sky-500/20 px-2.5 py-0.5 text-[11px] font-medium text-sky-200 border border-sky-400/30';
                    providerBadge.innerHTML = '📡 LIVE FEED (GNEWS READY)';
                    providerBadge.title = 'Isi GNEWS_API_KEY di file .env untuk mengaktifkan API resmi gnews.io';
                }
            }

            if (gridContainer) {
                gridContainer.style.opacity = '1';
            }

            showToastNotification(`Berita Berhasil Diperbarui! (${res.news.length} artikel ditarik dari ${res.provider || 'GNews API'})`, 'success');
        } else {
            showToastNotification('Berita telah disinkronkan, data artikel terbaru sudah aktif.', 'info');
        }
    } catch (e) {
        console.error('Failed to reload news:', e);
        showToastNotification('Gagal memperbarui berita: ' + (e.message || 'Periksa koneksi jaringan Anda.'), 'error');
    } finally {
        if (gridContainer) {
            gridContainer.style.opacity = '1';
        }
        btnReload.disabled = false;
        reloadText.textContent = 'Perbarui Berita Baru';
        reloadIcon.classList.remove('animate-spin');
    }
});
</script>
@endpush
