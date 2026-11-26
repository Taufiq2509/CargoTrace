@extends('layouts.app')

@section('title', 'Maritime Weather — CargoTrace')
@section('page-title', 'Global Seaport & Maritime Weather')

@section('content')
<div class="space-y-6 max-w-7xl mx-auto">
    <!-- Header Card -->
    <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 rounded-3xl bg-gradient-to-r from-[#0B1727] via-[#0F2E52] to-[#0A3D62] p-6 text-white shadow-xl border border-sky-500/20 relative overflow-hidden">
        <div class="absolute -right-16 -top-16 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl pointer-events-none"></div>

        <div class="flex items-start sm:items-center gap-4 relative z-10">
            <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-cyan-500/20 border border-cyan-400/30 text-cyan-300 shadow-md">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17.5 19H9a7 7 0 1 1 6.71-9h1.79a4.5 4.5 0 1 1 0 9Z"/></svg>
            </span>
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="text-xl sm:text-2xl font-bold tracking-tight text-white">Real-Time Multi-Modal Global Weather</h2>
                    <span id="weather-provider-badge" class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold text-emerald-300 border border-emerald-400/30">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        LIVE MULTI-MODAL FEED
                    </span>
                    <span class="rounded-full bg-white/10 px-2.5 py-0.5 text-[11px] font-semibold text-sky-200 border border-white/10">
                        🚢 60 Pelabuhan · ✈️ 20 Bandara · 🚛 18 Hub Truk
                    </span>
                </div>
                <p class="mt-1 text-xs sm:text-sm text-slate-300 leading-relaxed max-w-3xl">
                    Pemantauan meteorologi logistik global lintas moda: Pelabuhan Samudra (ombak &amp; angin laut), Bandara Kargo (turbulensi &amp; jarak pandang landasan), serta Terminal Truk Darat (kondisi aspal &amp; jalan tol).
                </p>
            </div>
        </div>

        <div class="flex flex-row lg:flex-col items-center lg:items-end justify-between gap-2.5 pt-3 lg:pt-0 border-t lg:border-t-0 border-white/10 shrink-0 relative z-10">
            <span id="weather-last-sync" class="text-sky-300/80 font-mono text-[11px]">
                Sync: {{ now('Asia/Jakarta')->format('H:i') }} WIB
            </span>
            <button id="btn-sync-weather" type="button" class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/20 backdrop-blur-md px-4 py-2 text-xs font-bold text-white transition-all shadow-sm active:scale-95 cursor-pointer">
                <svg id="sync-weather-icon" xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-sky-300 transition-transform" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
                <span id="sync-weather-text">Perbarui Cuaca</span>
            </button>
        </div>
    </div>

    <!-- Overview Metrics Summary (4 Cards) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
        <!-- Metric 1: Pelabuhan Tenang -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-600">Laut Tenang (Calm)</span>
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600 text-xs">⚓</span>
            </div>
            <div class="mt-2">
                <p id="stat-calm-ports" class="text-2xl font-black text-emerald-600 tracking-tight">--</p>
                <p class="text-[10px] text-slate-400 font-medium mt-0.5">Angin &lt; 15 knots (Aman)</p>
            </div>
        </div>

        <!-- Metric 2: Laut Moderat -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-600">Laut Moderat</span>
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-amber-50 text-amber-600 text-xs">🌊</span>
            </div>
            <div class="mt-2">
                <p id="stat-moderate-ports" class="text-2xl font-black text-amber-600 tracking-tight">--</p>
                <p class="text-[10px] text-slate-400 font-medium mt-0.5">Angin 15 - 22 knots (Siaga)</p>
            </div>
        </div>

        <!-- Metric 3: Peringatan Gelombang -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-600">Peringatan Gelombang</span>
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-rose-50 text-rose-600 text-xs">⚠️</span>
            </div>
            <div class="mt-2">
                <p id="stat-rough-ports" class="text-2xl font-black text-rose-600 tracking-tight">--</p>
                <p class="text-[10px] text-slate-400 font-medium mt-0.5">Gelombang &gt; 2.5m / Gale</p>
            </div>
        </div>

        <!-- Metric 4: Rata-rata Suhu Maritim -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between">
                <span class="text-xs font-bold text-slate-600">Rata-rata Suhu Global</span>
                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-cyan-50 text-cyan-600 text-xs">🌡️</span>
            </div>
            <div class="mt-2">
                <p id="stat-avg-temp" class="text-2xl font-black text-slate-800 tracking-tight">--°C</p>
                <p id="stat-avg-wind" class="text-[10px] text-cyan-700 font-medium mt-0.5">Angin rata-rata: -- knots</p>
            </div>
        </div>
    </div>

    <!-- Spotlight Major Shipping Hubs -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <div>
                <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider">Pelabuhan Utama Dunia (Key Trade Hubs)</h3>
                <p class="text-[11px] text-slate-500">Kondisi cuaca terkini di 4 gerbang pelayaran kargo internasional tersibuk.</p>
            </div>
        </div>
        <div id="spotlight-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5">
            <!-- Dynamically populated spotlight cards -->
        </div>
    </div>

    <!-- Interactive Voyage Weather Risk Calculator -->
    <div class="rounded-3xl bg-white p-6 shadow-sm border border-slate-100 space-y-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 border-b border-slate-100 pb-3">
            <div>
                <h3 class="text-base font-bold text-slate-900 flex items-center gap-2">
                    <span class="flex h-7 w-7 items-center justify-center rounded-xl bg-cyan-100 text-cyan-800 text-sm">🧭</span>
                    <span>Kalkulator Risiko Cuaca Rute Pengiriman</span>
                </h3>
                <p class="text-xs text-slate-500">Pilih titik asal dan tujuan untuk mengestimasi dampak cuaca terhadap jadwal perjalanan armada.</p>
            </div>
            <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-bold text-slate-600">Simulasi Koridor Rute</span>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-center">
            <!-- Origin Select -->
            <div class="md:col-span-5 space-y-1.5">
                <label for="voyage-origin" class="text-xs font-bold text-slate-700">Pelabuhan Asal (Origin):</label>
                <select id="voyage-origin" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 p-2.5 text-xs text-slate-800 font-semibold focus:border-cyan-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-cyan-500">
                    <option value="IDTPP">[IDTPP] Tanjung Priok Port — Jakarta, Indonesia</option>
                    <option value="SGSIN">[SGSIN] Port of Singapore — Singapore</option>
                    <option value="CNSHA">[CNSHA] Port of Shanghai — Shanghai, China</option>
                    <option value="NLRTM">[NLRTM] Port of Rotterdam — Rotterdam, Netherlands</option>
                    <option value="USLAX">[USLAX] Port of Los Angeles — California, USA</option>
                    <option value="JPTYO">[JPTYO] Port of Tokyo Gateway — Tokyo, Japan</option>
                    <option value="AEDXB">[AEDXB] Jebel Ali Port — Dubai, UAE</option>
                </select>
            </div>

            <!-- Swap button / arrow -->
            <div class="md:col-span-2 flex justify-center pt-2 md:pt-4">
                <button id="btn-swap-voyage" type="button" class="flex h-10 w-10 items-center justify-center rounded-2xl bg-slate-100 hover:bg-slate-200 text-slate-600 transition-colors cursor-pointer" title="Tukar Asal dan Tujuan">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="m16 3 4 4-4 4"/><path d="M20 7H4"/><path d="m8 21-4-4 4-4"/><path d="M4 17h16"/></svg>
                </button>
            </div>

            <!-- Destination Select -->
            <div class="md:col-span-5 space-y-1.5">
                <label for="voyage-destination" class="text-xs font-bold text-slate-700">Pelabuhan Tujuan (Destination):</label>
                <select id="voyage-destination" class="w-full rounded-xl border border-slate-200 bg-slate-50/50 p-2.5 text-xs text-slate-800 font-semibold focus:border-cyan-500 focus:bg-white focus:outline-none focus:ring-1 focus:ring-cyan-500">
                    <option value="USLAX">[USLAX] Port of Los Angeles — California, USA</option>
                    <option value="NLRTM">[NLRTM] Port of Rotterdam — Rotterdam, Netherlands</option>
                    <option value="AEDXB">[AEDXB] Jebel Ali Port — Dubai, UAE</option>
                    <option value="IDTPP">[IDTPP] Tanjung Priok Port — Jakarta, Indonesia</option>
                    <option value="SGSIN">[SGSIN] Port of Singapore — Singapore</option>
                    <option value="CNSHA">[CNSHA] Port of Shanghai — Shanghai, China</option>
                    <option value="JPTYO">[JPTYO] Port of Tokyo Gateway — Tokyo, Japan</option>
                </select>
            </div>
        </div>

        <!-- Voyage Calculation Result Box -->
        <div id="voyage-result-card" class="rounded-2xl bg-slate-50 border border-slate-200/80 p-4 flex flex-col sm:flex-row items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span id="voyage-risk-badge" class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-800 font-bold text-base">
                    ✓
                </span>
                <div>
                    <h4 id="voyage-risk-title" class="font-bold text-sm text-slate-900">Kondisi Koridor: Optimal & Aman</h4>
                    <p id="voyage-risk-desc" class="text-xs text-slate-500 mt-0.5">Rute Tanjung Priok ➔ Los Angeles terpantau memiliki kecepatan angin rata-rata aman dengan tinggi gelombang normal.</p>
                </div>
            </div>
            <div class="flex items-center gap-4 shrink-0 text-right">
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400">Indeks Bahaya Laut</span>
                    <p id="voyage-risk-score" class="text-xl font-black text-emerald-600">18 / 100</p>
                </div>
                <div>
                    <span class="text-[10px] uppercase font-bold text-slate-400">Rekomendasi</span>
                    <p id="voyage-risk-action" class="text-xs font-bold text-slate-700">Pelayaran Normal</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Search, View Switcher & Filter Controls -->
    <div class="space-y-3">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-3">
            <!-- View Mode Switcher (4 Tabs: Ports, Airports, Trucking Hubs, Countries) -->
            <div class="inline-flex flex-wrap rounded-2xl bg-white p-1 border border-slate-200/80 shadow-xs text-xs font-bold gap-1">
                <button id="view-mode-ports" type="button" onclick="setViewMode('ports')"
                        class="view-btn flex items-center gap-1.5 rounded-xl px-3.5 py-2 bg-slate-900 text-white shadow-xs transition-all cursor-pointer">
                    ⚓ <span>Pelabuhan Dunia</span>
                    <span class="rounded-full bg-white/20 px-1.5 py-0.2 text-[10px]" id="count-badge-ports">60</span>
                </button>
                <button id="view-mode-airports" type="button" onclick="setViewMode('airports')"
                        class="view-btn flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-slate-600 hover:text-purple-700 hover:bg-purple-50/50 transition-all cursor-pointer">
                    ✈️ <span>Bandara Kargo</span>
                    <span class="rounded-full bg-purple-100 text-purple-800 px-1.5 py-0.2 text-[10px]" id="count-badge-airports">20</span>
                </button>
                <button id="view-mode-road" type="button" onclick="setViewMode('road')"
                        class="view-btn flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-slate-600 hover:text-amber-700 hover:bg-amber-50/50 transition-all cursor-pointer">
                    🚛 <span>Hub Truk Darat</span>
                    <span class="rounded-full bg-amber-100 text-amber-800 px-1.5 py-0.2 text-[10px]" id="count-badge-road">18</span>
                </button>
                <button id="view-mode-countries" type="button" onclick="setViewMode('countries')"
                        class="view-btn flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-slate-600 hover:text-slate-900 transition-all cursor-pointer">
                    🌍 <span>Cuaca per Negara</span>
                    <span class="rounded-full bg-slate-100 px-1.5 py-0.2 text-[10px]" id="count-badge-countries">38</span>
                </button>
            </div>

            <!-- Country Quick Selector Dropdown -->
            <div class="flex items-center gap-2">
                <label for="country-select" class="text-xs font-bold text-slate-600 shrink-0 hidden sm:inline">Pilih Negara:</label>
                <select id="country-select" onchange="setCountryFilter(this.value)"
                        class="rounded-2xl border border-slate-200 bg-white py-2 px-3 text-xs text-slate-800 font-semibold shadow-xs focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                    <option value="all">🌐 Semua Negara (Global)</option>
                    <option value="Indonesia">🇮🇩 Indonesia (5 Pelabuhan)</option>
                    <option value="Singapore">🇸🇬 Singapore</option>
                    <option value="Malaysia">🇲🇾 Malaysia</option>
                    <option value="China">🇨🇳 China</option>
                    <option value="Japan">🇯🇵 Japan</option>
                    <option value="South Korea">🇰🇷 South Korea</option>
                    <option value="United States">🇺🇸 United States (6 Pelabuhan)</option>
                    <option value="Netherlands">🇳🇱 Netherlands</option>
                    <option value="Germany">🇩🇪 Germany</option>
                    <option value="Belgium">🇧🇪 Belgium</option>
                    <option value="United Kingdom">🇬🇧 United Kingdom</option>
                    <option value="United Arab Emirates">🇦🇪 United Arab Emirates</option>
                    <option value="Saudi Arabia">🇸🇦 Saudi Arabia</option>
                    <option value="Egypt">🇪🇬 Egypt (Suez / Port Said)</option>
                    <option value="India">🇮🇳 India</option>
                    <option value="Australia">🇦🇺 Australia</option>
                    <option value="Brazil">🇧🇷 Brazil</option>
                    <option value="South Africa">🇿🇦 South Africa</option>
                </select>
            </div>
        </div>

        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <!-- Search Input -->
            <div class="relative flex-1 max-w-md">
                <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-slate-400">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.35-4.35"/></svg>
                </span>
                <input id="weather-search-input" type="text" placeholder="Cari pelabuhan atau negara (misal: Indonesia, Tanjung Priok, USLAX, Tokyo)..."
                       class="w-full rounded-2xl bg-white py-2.5 pl-9 pr-4 text-xs text-slate-800 placeholder-slate-400 border border-slate-200 shadow-sm focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500 transition-all">
            </div>

            <!-- Continent Filter Pills -->
            <div class="flex items-center gap-1.5 overflow-x-auto pb-1 sm:pb-0 text-xs font-medium">
                <button type="button" onclick="setContinentFilter('all')" class="continent-btn rounded-xl px-3 py-2 bg-slate-900 text-white font-bold transition-all shadow-xs cursor-pointer" data-continent="all">
                    Semua Benua
                </button>
                <button type="button" onclick="setContinentFilter('Asia')" class="continent-btn rounded-xl px-3 py-2 bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition-all cursor-pointer" data-continent="Asia">
                    Asia
                </button>
                <button type="button" onclick="setContinentFilter('Europe')" class="continent-btn rounded-xl px-3 py-2 bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition-all cursor-pointer" data-continent="Europe">
                    Europe
                </button>
                <button type="button" onclick="setContinentFilter('North America')" class="continent-btn rounded-xl px-3 py-2 bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition-all cursor-pointer" data-continent="North America">
                    North America
                </button>
                <button type="button" onclick="setContinentFilter('Middle East')" class="continent-btn rounded-xl px-3 py-2 bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition-all cursor-pointer" data-continent="Middle East">
                    Middle East
                </button>
                <button type="button" onclick="setContinentFilter('South America')" class="continent-btn rounded-xl px-3 py-2 bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition-all cursor-pointer" data-continent="South America">
                    South America
                </button>
            </div>
        </div>
    </div>

    <!-- Weather Content: Ports View & Country View -->
    <div>
        <div class="flex items-center justify-between mb-3">
            <span id="weather-count-label" class="text-xs font-bold text-slate-500 uppercase tracking-wider">
                Menampilkan 62 Pelabuhan
            </span>
            <span class="text-xs text-slate-400">Data cuaca maritim tersinkronisasi realtime</span>
        </div>

        <!-- Mode 1: Ports Weather Cards Grid -->
        <div id="weather-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <!-- Populated via JavaScript -->
            <div class="col-span-full py-16 text-center text-slate-400">
                <div class="inline-block h-8 w-8 animate-spin rounded-full border-4 border-solid border-cyan-600 border-r-transparent"></div>
                <p class="mt-2 text-xs font-medium">Memuat data cuaca pelabuhan dunia...</p>
            </div>
        </div>

        <!-- Mode 2: Airports Weather Cards Grid (Hidden by default) -->
        <div id="airports-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <!-- Populated via JavaScript -->
        </div>

        <!-- Mode 3: Trucking Hubs Weather Cards Grid (Hidden by default) -->
        <div id="road-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4">
            <!-- Populated via JavaScript -->
        </div>

        <!-- Mode 4: Countries Weather Cards Grid (Hidden by default) -->
        <div id="country-grid" class="hidden grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <!-- Populated via JavaScript -->
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let allPortsWeather = [];
let allAirportsWeather = [];
let allRoadHubsWeather = [];
let allCountriesWeather = [];
let currentContinent = 'all';
let currentCountry = 'all';
let currentViewMode = 'ports';
let searchQuery = '';

function renderFlagImg(code, name = '', size = 'sm') {
    const iso = (code || 'un').toLowerCase();
    const cls = size === 'lg'
        ? 'w-11 h-8 rounded-md object-cover shadow-sm border border-slate-200 shrink-0'
        : 'w-5 h-3.5 rounded-[3px] object-cover shadow-2xs border border-slate-200/80 shrink-0 inline-block';
    return `<img src="https://flagcdn.com/w80/${iso}.png" alt="${name || iso}" class="${cls}" loading="lazy" onerror="this.style.display='none'">`;
}

// Toast Notification
function showWeatherToast(message, type = 'success') {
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

// Fetch Weather Overview, Port List, and Countries Weather
async function loadWeatherData(showToast = false) {
    const syncBtn = document.getElementById('btn-sync-weather');
    const syncIcon = document.getElementById('sync-weather-icon');
    const syncText = document.getElementById('sync-weather-text');
    const lastSyncEl = document.getElementById('weather-last-sync');

    if (syncBtn) syncBtn.disabled = true;
    if (syncIcon) syncIcon.classList.add('animate-spin');
    if (syncText) syncText.textContent = 'Menyinkronkan...';

    try {
        const [overviewRes, portsRes, airportsRes, roadRes, countriesRes] = await Promise.all([
            CargoTraceApi.get('/weather/overview'),
            CargoTraceApi.get('/weather/ports', { limit: 62 }),
            CargoTraceApi.get('/weather/airports'),
            CargoTraceApi.get('/weather/trucking-hubs'),
            CargoTraceApi.get('/weather/countries')
        ]);

        if (overviewRes && overviewRes.status === 'success') {
            renderOverview(overviewRes);
        }

        if (portsRes && portsRes.ports) {
            allPortsWeather = portsRes.ports;
            const badgePorts = document.getElementById('count-badge-ports');
            if (badgePorts) badgePorts.textContent = allPortsWeather.length;
        }

        if (airportsRes && airportsRes.airports) {
            allAirportsWeather = airportsRes.airports;
            const badgeAirports = document.getElementById('count-badge-airports');
            if (badgeAirports) badgeAirports.textContent = allAirportsWeather.length;
        }

        if (roadRes && roadRes.hubs) {
            allRoadHubsWeather = roadRes.hubs;
            const badgeRoad = document.getElementById('count-badge-road');
            if (badgeRoad) badgeRoad.textContent = allRoadHubsWeather.length;
        }

        if (countriesRes && countriesRes.countries) {
            allCountriesWeather = countriesRes.countries;
            const badgeCountries = document.getElementById('count-badge-countries');
            if (badgeCountries) badgeCountries.textContent = allCountriesWeather.length;
            populateCountrySelect(allCountriesWeather);
        }

        renderCurrentView();
        updateVoyageRisk();

        const now = new Date();
        const timeStr = String(now.getHours()).padStart(2, '0') + ':' +
                        String(now.getMinutes()).padStart(2, '0') + ':' +
                        String(now.getSeconds()).padStart(2, '0');
        if (lastSyncEl) {
            lastSyncEl.textContent = `Sync: ${timeStr} WIB`;
        }

        if (showToast) {
            showWeatherToast(`✅ Cuaca Multi-Modal Diperbarui! (${allPortsWeather.length} pelabuhan, ${allAirportsWeather.length} bandara, ${allRoadHubsWeather.length} hub truk)`, 'success');
        }
    } catch (err) {
        console.error('Failed to load weather data:', err);
        if (showToast) {
            showWeatherToast('❌ Gagal memperbarui data cuaca: ' + (err.message || 'Periksa jaringan.'), 'error');
        }
    } finally {
        if (syncBtn) syncBtn.disabled = false;
        if (syncIcon) syncIcon.classList.remove('animate-spin');
        if (syncText) syncText.textContent = 'Perbarui Cuaca';
    }
}

// Populate Country Selector Dropdown
function populateCountrySelect(countries) {
    const sel = document.getElementById('country-select');
    if (!sel) return;

    const currentVal = sel.value;
    let html = `<option value="all">🌐 Semua Negara (${countries.length} Negara)</option>`;
    countries.forEach(c => {
        html += `<option value="${c.country}">${c.country_flag} ${c.country} (${c.ports_count} Pelabuhan)</option>`;
    });
    sel.innerHTML = html;
    if (currentVal) sel.value = currentVal;
}

// Switch between Ports, Airports, Road Hubs, and Countries View
window.setViewMode = function(mode) {
    currentViewMode = mode;
    const modes = ['ports', 'airports', 'road', 'countries'];
    const grids = {
        ports: document.getElementById('weather-grid'),
        airports: document.getElementById('airports-grid'),
        road: document.getElementById('road-grid'),
        countries: document.getElementById('country-grid'),
    };

    modes.forEach(m => {
        const btn = document.getElementById(`view-mode-${m}`);
        const grid = grids[m];
        if (btn) {
            if (m === mode) {
                btn.className = 'view-btn flex items-center gap-1.5 rounded-xl px-3.5 py-2 bg-slate-900 text-white shadow-xs transition-all cursor-pointer';
            } else {
                btn.className = 'view-btn flex items-center gap-1.5 rounded-xl px-3.5 py-2 text-slate-600 hover:text-slate-900 transition-all cursor-pointer';
            }
        }
        if (grid) {
            if (m === mode) grid.classList.remove('hidden');
            else grid.classList.add('hidden');
        }
    });

    renderCurrentView();
};

window.setCountryFilter = function(country) {
    currentCountry = country;
    renderCurrentView();
};

function renderCurrentView() {
    if (currentViewMode === 'countries') {
        renderCountriesGrid();
    } else if (currentViewMode === 'airports') {
        renderAirportsGrid();
    } else if (currentViewMode === 'road') {
        renderRoadGrid();
    } else {
        renderPortsGrid();
    }
}

// Render Overview Statistics & Spotlight
function renderOverview(data) {
    const stats = data.summary_stats || {};
    document.getElementById('stat-calm-ports').textContent = stats.calm_ports ?? 0;
    document.getElementById('stat-moderate-ports').textContent = stats.moderate_ports ?? 0;
    document.getElementById('stat-rough-ports').textContent = stats.advisory_risk_ports ?? 0;
    document.getElementById('stat-avg-temp').textContent = (stats.avg_temperature_c ?? 26) + '°C';
    document.getElementById('stat-avg-wind').textContent = `Angin rata-rata: ${stats.avg_wind_knots ?? 12} knots`;

    const providerBadge = document.getElementById('weather-provider-badge');
    if (providerBadge && data.has_openweather_key) {
        providerBadge.className = 'inline-flex items-center gap-1.5 rounded-full bg-emerald-500/20 px-2.5 py-0.5 text-[11px] font-bold text-emerald-300 border border-emerald-400/30';
        providerBadge.innerHTML = '🌐 OPENWEATHER API ACTIVE';
    }

    // Render Spotlight Major Hubs
    const spotlightContainer = document.getElementById('spotlight-grid');
    const majorHubs = data.major_hubs_weather || [];

    if (spotlightContainer && majorHubs.length > 0) {
        spotlightContainer.innerHTML = majorHubs.slice(0, 4).map(hub => {
            const w = hub.weather || {};
            const isCalm = (w.wind_knots || 0) <= 15;
            const badgeClass = isCalm ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200';
            const conditionEmoji = w.condition?.includes('Rain') ? '🌧️' : (w.condition?.includes('Breeze') ? '💨' : '☀️');
            const flag = hub.country_flag || '⚓';

            return `
                <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:border-cyan-400 hover:shadow-md transition-all">
                    <div>
                        <div class="flex items-center justify-between">
                            <span class="inline-flex items-center gap-1.5 rounded-md bg-slate-900 px-2 py-0.5 text-[10px] font-mono font-bold text-sky-300">${renderFlagImg(hub.country_code, hub.country, 'sm')} ${hub.code}</span>
                            <span class="rounded-full border px-2 py-0.5 text-[9px] font-bold ${badgeClass}">
                                ${w.sea_state?.split('(')[0]?.trim() || 'Sea State 2'}
                            </span>
                        </div>
                        <h4 class="font-bold text-slate-900 text-sm mt-2 leading-tight">${hub.name}</h4>
                        <p class="text-[11px] text-slate-500">${hub.city}, ${hub.country}</p>
                    </div>

                    <div class="mt-4 pt-3 border-t border-slate-100">
                        <div class="flex items-baseline justify-between">
                            <span class="text-2xl font-black text-slate-900">${w.temperature_c ?? 28}°C</span>
                            <span class="text-xs font-semibold text-slate-600">${conditionEmoji} ${w.condition || 'Clear'}</span>
                        </div>
                        <div class="mt-2 grid grid-cols-2 gap-2 text-[10px] text-slate-500">
                            <div>💨 Angin: <strong>${w.wind_knots ?? 10} kts</strong> (${w.wind_direction ?? 'NE'})</div>
                            <div>🌊 Ombak: <strong>${w.wave_height_m ?? 0.8}m</strong></div>
                        </div>
                    </div>
                </div>
            `;
        }).join('');
    }
}

// Render Ports Grid with Filters
function renderPortsGrid() {
    const grid = document.getElementById('weather-grid');
    const countLabel = document.getElementById('weather-count-label');
    if (!grid) return;

    let filtered = allPortsWeather.filter(p => {
        if (currentContinent !== 'all' && p.continent !== currentContinent) return false;
        if (currentCountry !== 'all' && p.country !== currentCountry && p.country_code !== currentCountry) return false;
        if (searchQuery) {
            const haystack = `${p.name} ${p.code} ${p.city} ${p.country} ${p.continent}`.toLowerCase();
            if (!haystack.includes(searchQuery)) return false;
        }
        return true;
    });

    if (countLabel) {
        const countryText = currentCountry !== 'all' ? `di ${currentCountry}` : 'Dunia';
        countLabel.textContent = `Menampilkan ${filtered.length} Pelabuhan ${countryText} (${allPortsWeather.length} Total)`;
    }

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full py-16 text-center space-y-2">
                <span class="text-3xl">🌊</span>
                <h4 class="text-sm font-bold text-slate-700">Tidak ada pelabuhan maritim yang cocok</h4>
                <p class="text-xs text-slate-400">Coba ubah kata kunci pencarian, filter negara, atau pilih benua lain di atas.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = filtered.map(p => {
        const w = p.weather || {};
        const wind = w.wind_knots ?? 10;
        const wave = w.wave_height_m ?? 0.8;
        const isSafe = wind <= 16 && wave <= 1.5;
        const isWarning = wind > 24 || wave > 2.5;

        const advisoryClass = isWarning
            ? 'bg-rose-50 text-rose-700 border-rose-200'
            : (isSafe ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200');

        const advisoryText = isWarning
            ? 'ROUGH SEAS ALERT'
            : (isSafe ? 'CALM NAVIGATION' : 'MODERATE BREEZE');

        const conditionEmoji = w.condition?.includes('Rain') ? '🌧️' : (w.condition?.includes('Breeze') ? '💨' : (w.condition?.includes('Thunder') ? '⛈️' : '☀️'));
        const flagImg = renderFlagImg(p.country_code, p.country, 'sm');

        return `
            <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-200/80 hover:border-sky-400 hover:shadow-lg transition-all flex flex-col justify-between group">
                <div>
                    <!-- Top row: Code + Country Flag + Continent -->
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-[#0F1E36] px-2.5 py-1 text-[11px] font-mono font-bold text-sky-300">
                            ${flagImg}
                            <span>⚓ ${p.code}</span>
                        </span>
                        <span class="rounded-md bg-slate-100 px-2 py-0.5 text-[9px] font-bold text-slate-500 uppercase">
                            ${p.continent}
                        </span>
                    </div>

                    <!-- Port & Country info -->
                    <h4 class="font-bold text-slate-900 text-sm mt-2.5 leading-tight group-hover:text-sky-600 transition-colors">
                        ${p.name}
                    </h4>
                    <p class="text-[11px] font-semibold text-slate-700 mt-1 flex items-center gap-1.5">
                        ${flagImg}
                        <span>${p.city}, <strong>${p.country}</strong></span>
                    </p>
                    <p class="text-[10px] text-cyan-700 mt-0.5 font-medium">
                        🌊 ${p.sea_basin || 'Perairan Regional'}
                    </p>

                    <!-- Main Weather Reading -->
                    <div class="mt-3 flex items-baseline justify-between">
                        <div>
                            <span class="text-2xl font-black text-slate-900">${w.temperature_c ?? 26}°C</span>
                            <span class="text-[11px] text-slate-400 font-medium ml-1">/ ${w.temperature_f ?? 78}°F</span>
                        </div>
                        <span class="text-xs font-semibold text-slate-700 flex items-center gap-1">
                            <span>${conditionEmoji}</span>
                            <span>${w.condition || 'Fair'}</span>
                        </span>
                    </div>

                    <!-- 4-Grid Meteorological Metrics -->
                    <div class="mt-3 grid grid-cols-2 gap-2 rounded-xl bg-slate-50 p-2 text-[10px] text-slate-600 border border-slate-100">
                        <div>💨 Angin: <strong>${w.wind_knots ?? 10} kts</strong> <span class="text-slate-400">(${w.wind_direction ?? 'NE'})</span></div>
                        <div>🌊 Ombak: <strong>${w.wave_height_m ?? 0.8}m</strong></div>
                        <div>💧 Lembab: <strong>${w.humidity ?? 70}%</strong></div>
                        <div>🧭 Tekanan: <strong>${w.pressure_hpa ?? 1012} hPa</strong></div>
                    </div>
                </div>

                <!-- Footer Advisory & Action -->
                <div class="mt-4 pt-3 border-t border-slate-100 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full border px-2 py-0.5 text-[9px] font-bold ${advisoryClass}">
                            ${advisoryText}
                        </span>
                        <span class="text-[10px] text-slate-400 font-mono">Vis: ${w.visibility_km ?? 10}km</span>
                    </div>
                    <div class="flex items-center justify-between pt-1 text-[11px]">
                        <a href="/shipments?search=${p.code}" class="font-bold text-sky-600 hover:text-sky-800 hover:underline">
                            Lihat Kargo &rarr;
                        </a>
                        <a href="/tracking" class="text-slate-400 hover:text-slate-700">
                            Tracking Map
                        </a>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Render Countries Weather Cards Grid
function renderCountriesGrid() {
    const grid = document.getElementById('country-grid');
    const countLabel = document.getElementById('weather-count-label');
    if (!grid) return;

    let filtered = allCountriesWeather.filter(c => {
        if (currentContinent !== 'all' && c.continent !== currentContinent) return false;
        if (currentCountry !== 'all' && c.country !== currentCountry) return false;
        if (searchQuery) {
            const haystack = `${c.country} ${c.country_code} ${c.continent} ${c.sea_basin}`.toLowerCase();
            if (!haystack.includes(searchQuery)) return false;
        }
        return true;
    });

    if (countLabel) {
        countLabel.textContent = `Menampilkan Cuaca Maritim untuk ${filtered.length} Negara`;
    }

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full py-16 text-center space-y-2">
                <span class="text-3xl">🌍</span>
                <h4 class="text-sm font-bold text-slate-700">Tidak ada negara yang cocok</h4>
                <p class="text-xs text-slate-400">Coba ubah kata kunci pencarian atau reset filter negara.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = filtered.map(c => {
        const isSafe = c.avg_wind_knots <= 16 && c.avg_wave_height_m <= 1.5;
        const isWarning = c.avg_wind_knots > 24 || c.avg_wave_height_m > 2.5;

        const advisoryBadge = isWarning
            ? '<span class="rounded-full bg-rose-100 text-rose-800 px-2 py-0.5 text-[10px] font-bold border border-rose-200">⚠️ WASPADA OMBAK</span>'
            : (isSafe
                ? '<span class="rounded-full bg-emerald-100 text-emerald-800 px-2 py-0.5 text-[10px] font-bold border border-emerald-200">✓ LAUT TENANG</span>'
                : '<span class="rounded-full bg-amber-100 text-amber-800 px-2 py-0.5 text-[10px] font-bold border border-amber-200">⚡ SIAGA MODERAT</span>');

        const portPills = (c.ports || []).map(p => `
            <button type="button" onclick="selectPortFromCountry('${p.code}')"
                    class="inline-flex items-center gap-1 rounded-lg bg-slate-100 hover:bg-sky-100 hover:text-sky-800 px-2 py-1 text-[10px] font-bold text-slate-700 transition-colors border border-slate-200/60 cursor-pointer"
                    title="${p.name}">
                <span>⚓ ${p.code}</span>
                <span class="text-sky-700">${p.weather?.temperature_c ?? 26}°C</span>
            </button>
        `).join('');

        return `
            <div class="rounded-3xl bg-white p-5 shadow-sm border border-slate-200/80 hover:shadow-lg transition-all flex flex-col justify-between">
                <div>
                    <!-- Header: Flag + Country Name + Continent -->
                    <div class="flex items-start justify-between gap-2 border-b border-slate-100 pb-3">
                        <div class="flex items-center gap-3">
                            ${renderFlagImg(c.country_code, c.country, 'lg')}
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <h3 class="font-bold text-base text-slate-900 leading-tight">${c.country}</h3>
                                    <span class="rounded bg-slate-900 px-1.5 py-0.2 text-[9px] font-mono font-bold text-sky-300">${c.country_code}</span>
                                </div>
                                <p class="text-[11px] text-slate-500">${c.continent} • ${c.ports_count} Gerbang Pelabuhan</p>
                            </div>
                        </div>
                        ${advisoryBadge}
                    </div>

                    <!-- Sea Basin -->
                    <div class="mt-3 rounded-xl bg-sky-50/70 p-2 text-[11px] text-sky-900 border border-sky-100 flex items-center gap-1.5">
                        <span>🌊</span>
                        <span>Wilayah Maritim: <strong>${c.sea_basin}</strong></span>
                    </div>

                    <!-- Country Average Weather Stats -->
                    <div class="mt-4 flex items-baseline justify-between">
                        <div>
                            <span class="text-3xl font-black text-slate-900">${c.avg_temperature_c}°C</span>
                            <span class="text-xs text-slate-500 font-medium ml-1">Rata-rata Pantai</span>
                        </div>
                        <div class="text-right">
                            <span class="text-xs font-bold text-slate-700">${c.dominant_condition}</span>
                            <p class="text-[10px] text-slate-400">${c.sea_state?.split('(')[0]?.trim() || 'Sea State'}</p>
                        </div>
                    </div>

                    <!-- Meteorological Grid -->
                    <div class="mt-3 grid grid-cols-2 gap-2 rounded-2xl bg-slate-50 p-2.5 text-[11px] text-slate-600 border border-slate-100">
                        <div>💨 Angin Pantai: <strong>${c.avg_wind_knots} kts</strong></div>
                        <div>🌊 Rata-rata Ombak: <strong>${c.avg_wave_height_m}m</strong></div>
                    </div>

                    <!-- Seaports in this Country -->
                    <div class="mt-4 space-y-1.5">
                        <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Pelabuhan Internasional di ${c.country}:</span>
                        <div class="flex flex-wrap gap-1.5">
                            ${portPills}
                        </div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-xs">
                    <a href="/shipments?search=${encodeURIComponent(c.country)}" class="font-bold text-sky-600 hover:text-sky-800 hover:underline">
                        Lihat Kargo ke ${c.country} &rarr;
                    </a>
                    <a href="/tracking" class="text-slate-400 hover:text-slate-700 text-[11px]">
                        Lacak di Peta Dunia ↗
                    </a>
                </div>
            </div>
        `;
    }).join('');
}

// Render Airports Aviation Weather Grid
function renderAirportsGrid() {
    const grid = document.getElementById('airports-grid');
    const countLabel = document.getElementById('weather-count-label');
    if (!grid) return;

    let filtered = allAirportsWeather.filter(a => {
        if (currentContinent !== 'all' && a.continent !== currentContinent) return false;
        if (currentCountry !== 'all' && a.country !== currentCountry && a.country_code !== currentCountry) return false;
        if (searchQuery) {
            const haystack = `${a.name} ${a.code} ${a.icao} ${a.city} ${a.country} ${a.continent}`.toLowerCase();
            if (!haystack.includes(searchQuery)) return false;
        }
        return true;
    });

    if (countLabel) {
        const countryText = currentCountry !== 'all' ? `di ${currentCountry}` : 'Dunia';
        countLabel.textContent = `Menampilkan ${filtered.length} Bandara Kargo ${countryText} (${allAirportsWeather.length} Total)`;
    }

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full py-16 text-center space-y-2">
                <span class="text-3xl">✈️</span>
                <h4 class="text-sm font-bold text-slate-700">Tidak ada bandara kargo yang cocok</h4>
                <p class="text-xs text-slate-400">Coba ubah kata kunci pencarian atau reset filter negara/benua.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = filtered.map(a => {
        const w = a.weather || {};
        const tele = a.aviation_telemetry || {};
        const wind = w.wind_knots ?? 10;
        const isSafe = wind <= 16;
        const isWarning = wind > 24;

        const advisoryClass = isWarning
            ? 'bg-rose-50 text-rose-700 border-rose-200'
            : (isSafe ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-amber-50 text-amber-700 border-amber-200');

        const flagImg = renderFlagImg(a.country_code, a.country, 'sm');
        const conditionEmoji = w.condition?.includes('Rain') ? '🌧️' : (w.condition?.includes('Breeze') ? '💨' : '☀️');

        return `
            <div class="rounded-2xl bg-white p-4 shadow-sm border border-purple-200/70 hover:border-purple-500 hover:shadow-lg transition-all flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-purple-950 px-2.5 py-1 text-[11px] font-mono font-bold text-purple-200">
                            ${flagImg}
                            <span>✈️ ${a.code} / ${a.icao}</span>
                        </span>
                        <span class="rounded-md bg-purple-50 px-2 py-0.5 text-[9px] font-bold text-purple-700 uppercase">
                            ${a.continent}
                        </span>
                    </div>

                    <h4 class="font-bold text-slate-900 text-sm mt-2.5 leading-tight group-hover:text-purple-700 transition-colors">
                        ${a.name}
                    </h4>
                    <p class="text-[11px] font-semibold text-slate-700 mt-1 flex items-center gap-1.5">
                        ${flagImg}
                        <span>${a.city}, <strong>${a.country}</strong></span>
                    </p>
                    <p class="text-[10px] text-purple-700 mt-0.5 font-medium">
                        🛫 ${a.corridor || 'Koridor Penerbangan Internasional'}
                    </p>

                    <div class="mt-3 flex items-baseline justify-between">
                        <div>
                            <span class="text-2xl font-black text-slate-900">${w.temperature_c ?? 24}°C</span>
                            <span class="text-[11px] text-slate-400 font-medium ml-1">/ ${w.temperature_f ?? 75}°F</span>
                        </div>
                        <span class="text-xs font-semibold text-slate-700 flex items-center gap-1">
                            <span>${conditionEmoji}</span>
                            <span>${w.condition || 'Clear'}</span>
                        </span>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2 rounded-xl bg-purple-50/50 p-2 text-[10px] text-slate-600 border border-purple-100">
                        <div>✈️ Turbulensi: <strong>${tele.turbulence_index || 'SMOOTH'}</strong></div>
                        <div>👁️ Runway Vis: <strong>${tele.runway_visibility_km ?? 10} km</strong></div>
                        <div>💨 Crosswind: <strong>${tele.crosswind_knots ?? 8} kts</strong></div>
                        <div>🧭 Flight Rule: <strong>${(tele.flight_category || 'VFR').split(' ')[0]}</strong></div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full border px-2 py-0.5 text-[9px] font-bold ${advisoryClass}">
                            ${tele.advisory || 'CLEAR FOR TAKEOFF'}
                        </span>
                        <span class="text-[10px] text-slate-400 font-mono">Jet: ${tele.jetstream_knots ?? 30} kts</span>
                    </div>
                    <div class="flex items-center justify-between pt-1 text-[11px]">
                        <a href="/shipments?transport_mode=AIR" class="font-bold text-purple-700 hover:text-purple-900 hover:underline">
                            Lihat Kargo Pesawat &rarr;
                        </a>
                        <a href="/tracking" class="text-slate-400 hover:text-slate-700">
                            Tracking Map
                        </a>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

// Render Trucking & Highway Weather Grid
function renderRoadGrid() {
    const grid = document.getElementById('road-grid');
    const countLabel = document.getElementById('weather-count-label');
    if (!grid) return;

    let filtered = allRoadHubsWeather.filter(h => {
        if (currentContinent !== 'all' && h.continent !== currentContinent) return false;
        if (currentCountry !== 'all' && h.country !== currentCountry && h.country_code !== currentCountry) return false;
        if (searchQuery) {
            const haystack = `${h.name} ${h.code} ${h.city} ${h.country} ${h.highway} ${h.continent}`.toLowerCase();
            if (!haystack.includes(searchQuery)) return false;
        }
        return true;
    });

    if (countLabel) {
        const countryText = currentCountry !== 'all' ? `di ${currentCountry}` : 'Dunia';
        countLabel.textContent = `Menampilkan ${filtered.length} Hub Truk Darat ${countryText} (${allRoadHubsWeather.length} Total)`;
    }

    if (filtered.length === 0) {
        grid.innerHTML = `
            <div class="col-span-full py-16 text-center space-y-2">
                <span class="text-3xl">🚛</span>
                <h4 class="text-sm font-bold text-slate-700">Tidak ada hub truk darat yang cocok</h4>
                <p class="text-xs text-slate-400">Coba ubah kata kunci pencarian atau reset filter negara/benua.</p>
            </div>
        `;
        return;
    }

    grid.innerHTML = filtered.map(h => {
        const w = h.weather || {};
        const tele = h.road_telemetry || {};
        const isWet = tele.surface_status === 'WET_SLIPPERY';
        const isHighWind = tele.crosswind_risk === 'HIGH_CROSSWIND';

        const advisoryClass = isHighWind
            ? 'bg-rose-50 text-rose-700 border-rose-200'
            : (isWet ? 'bg-amber-50 text-amber-800 border-amber-200' : 'bg-emerald-50 text-emerald-700 border-emerald-200');

        const flagImg = renderFlagImg(h.country_code, h.country, 'sm');
        const conditionEmoji = w.condition?.includes('Rain') ? '🌧️' : (w.condition?.includes('Breeze') ? '💨' : '☀️');

        return `
            <div class="rounded-2xl bg-white p-4 shadow-sm border border-amber-200/80 hover:border-amber-500 hover:shadow-lg transition-all flex flex-col justify-between group">
                <div>
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center gap-1.5 rounded-lg bg-amber-950 px-2.5 py-1 text-[11px] font-mono font-bold text-amber-300">
                            ${flagImg}
                            <span>🚛 ${h.code}</span>
                        </span>
                        <span class="rounded-md bg-amber-50 px-2 py-0.5 text-[9px] font-bold text-amber-800 uppercase">
                            ${h.continent}
                        </span>
                    </div>

                    <h4 class="font-bold text-slate-900 text-sm mt-2.5 leading-tight group-hover:text-amber-700 transition-colors">
                        ${h.name}
                    </h4>
                    <p class="text-[11px] font-semibold text-slate-700 mt-1 flex items-center gap-1.5">
                        ${flagImg}
                        <span>${h.city}, <strong>${h.country}</strong></span>
                    </p>
                    <p class="text-[10px] text-amber-700 mt-0.5 font-medium">
                        🛣️ ${h.highway || 'Koridor Tol Logistik'}
                    </p>

                    <div class="mt-3 flex items-baseline justify-between">
                        <div>
                            <span class="text-2xl font-black text-slate-900">${w.temperature_c ?? 28}°C</span>
                            <span class="text-[11px] text-slate-400 font-medium ml-1">/ Aspal ${tele.pavement_temp_c ?? 32}°C</span>
                        </div>
                        <span class="text-xs font-semibold text-slate-700 flex items-center gap-1">
                            <span>${conditionEmoji}</span>
                            <span>${w.condition || 'Clear'}</span>
                        </span>
                    </div>

                    <div class="mt-3 grid grid-cols-2 gap-2 rounded-xl bg-amber-50/50 p-2 text-[10px] text-slate-600 border border-amber-100">
                        <div>🛣️ Aspal: <strong>${isWet ? 'Basah Licin' : 'Kering'}</strong></div>
                        <div>👁️ Visibilitas: <strong>${tele.road_visibility_km ?? 9.8} km</strong></div>
                        <div>💨 Angin Tol: <strong>${w.wind_knots ?? 10} kts</strong></div>
                        <div>💧 Lembab: <strong>${w.humidity ?? 60}%</strong></div>
                    </div>
                </div>

                <div class="mt-4 pt-3 border-t border-slate-100 space-y-2">
                    <div class="flex items-center justify-between">
                        <span class="rounded-full border px-2 py-0.5 text-[9px] font-bold ${advisoryClass}">
                            ${tele.advisory || 'HIGHWAY OPTIMAL'}
                        </span>
                        <span class="text-[10px] text-slate-400 font-mono">Crosswind: ${tele.crosswind_risk === 'NORMAL' ? 'Aman' : 'Waspada'}</span>
                    </div>
                    <div class="flex items-center justify-between pt-1 text-[11px]">
                        <a href="/shipments?transport_mode=ROAD" class="font-bold text-amber-700 hover:text-amber-900 hover:underline">
                            Lihat Kargo Truk &rarr;
                        </a>
                        <a href="/tracking" class="text-slate-400 hover:text-slate-700">
                            Tracking Map
                        </a>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}

window.selectPortFromCountry = function(code) {
    window.setViewMode('ports');
    searchQuery = code.toLowerCase();
    const searchInput = document.getElementById('weather-search-input');
    if (searchInput) searchInput.value = code;
    renderPortsGrid();
};

// Continent Filter Handler
window.setContinentFilter = function(continent) {
    currentContinent = continent;
    document.querySelectorAll('.continent-btn').forEach(btn => {
        if (btn.dataset.continent === continent) {
            btn.className = 'continent-btn rounded-xl px-3 py-2 bg-slate-900 text-white font-bold transition-all shadow-xs cursor-pointer';
        } else {
            btn.className = 'continent-btn rounded-xl px-3 py-2 bg-white text-slate-700 hover:bg-slate-100 border border-slate-200 transition-all cursor-pointer';
        }
    });
    renderCurrentView();
};

// Search input handler
document.getElementById('weather-search-input').addEventListener('input', (e) => {
    searchQuery = e.target.value.toLowerCase().trim();
    renderCurrentView();
});

// Sync Button Handler
document.getElementById('btn-sync-weather').addEventListener('click', () => {
    loadWeatherData(true);
});

// Live In-Transit Voyage Weather Risk Calculator (3-Stage: Asal -> Laut Lepas -> Tujuan)
async function updateVoyageRisk() {
    const originCode = document.getElementById('voyage-origin').value;
    const destCode = document.getElementById('voyage-destination').value;

    const badgeEl = document.getElementById('voyage-risk-badge');
    const titleEl = document.getElementById('voyage-risk-title');
    const descEl = document.getElementById('voyage-risk-desc');
    const scoreEl = document.getElementById('voyage-risk-score');
    const actionEl = document.getElementById('voyage-risk-action');

    try {
        const res = await CargoTraceApi.get('/weather/voyage', { origin: originCode, destination: destCode });
        if (res && res.voyage) {
            const v = res.voyage;
            const orig = v.origin || {};
            const dest = v.destination || {};
            const sea = v.in_transit || {};
            const risk = v.corridor_risk || {};

            const maxWind = risk.max_wind_kts || 14;
            const maxWave = risk.max_wave_m || 1.2;
            const score = Math.min(95, Math.round((maxWind * 2.2) + (maxWave * 15)));

            scoreEl.textContent = `${score} / 100`;

            if (risk.level === 'WARNING') {
                badgeEl.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-rose-100 text-rose-700 font-bold text-base';
                badgeEl.textContent = '⚠️';
                titleEl.textContent = 'Kondisi Koridor: Waspada Deviasi / Gelombang Tinggi';
                scoreEl.className = 'text-xl font-black text-rose-600';
                actionEl.textContent = 'Mitigasi Cuaca Buruk';
            } else if (risk.level === 'CAUTION') {
                badgeEl.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-amber-100 text-amber-700 font-bold text-base';
                badgeEl.textContent = 'ℹ️';
                titleEl.textContent = 'Kondisi Koridor: Laut Moderat (Siaga)';
                scoreEl.className = 'text-xl font-black text-amber-600';
                actionEl.textContent = 'Operasional Terpantau';
            } else {
                badgeEl.className = 'flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-emerald-100 text-emerald-800 font-bold text-base';
                badgeEl.textContent = '✓';
                titleEl.textContent = 'Kondisi Koridor: Optimal & Laut Tenang';
                scoreEl.className = 'text-xl font-black text-emerald-600';
                actionEl.textContent = 'Pelayaran Normal';
            }

            descEl.innerHTML = `
                <div class="mt-1 space-y-1 text-xs">
                    <p class="font-medium text-slate-800">${v.voyage_summary}</p>
                    <p class="text-slate-500">
                        🌊 <strong>Koridor Samudra:</strong> ${sea.ocean_basin} • Ombak ${sea.wave_height_m}m • Angin ${sea.wind_knots} kts (${sea.sea_state})
                    </p>
                </div>
            `;
            return;
        }
    } catch (e) {
        console.warn('Voyage API error, using local fallback:', e);
    }
}

document.getElementById('voyage-origin').addEventListener('change', updateVoyageRisk);
document.getElementById('voyage-destination').addEventListener('change', updateVoyageRisk);

document.getElementById('btn-swap-voyage').addEventListener('click', () => {
    const origSelect = document.getElementById('voyage-origin');
    const destSelect = document.getElementById('voyage-destination');
    const tmp = origSelect.value;
    origSelect.value = destSelect.value;
    destSelect.value = tmp;
    updateVoyageRisk();
});

// Auto load on start
loadWeatherData(false);

document.getElementById('voyage-origin').addEventListener('change', updateVoyageRisk);
document.getElementById('voyage-destination').addEventListener('change', updateVoyageRisk);

document.getElementById('btn-swap-voyage').addEventListener('click', () => {
    const origSelect = document.getElementById('voyage-origin');
    const destSelect = document.getElementById('voyage-destination');
    const tmp = origSelect.value;
    origSelect.value = destSelect.value;
    destSelect.value = tmp;
    updateVoyageRisk();
});

// Auto load on start
loadWeatherData(false);
</script>
@endpush

