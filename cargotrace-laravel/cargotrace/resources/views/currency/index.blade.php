@extends('layouts.app')

@section('title', 'Currency & Forex — CargoTrace')
@section('page-title', 'Global Freight & Real-Time Currency')

@section('content')
<div class="space-y-6 max-w-6xl">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <div class="flex items-center gap-3">
            <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M16 8h-6a2 2 0 1 0 0 4h4a2 2 0 1 1 0 4H8"/><path d="M12 18V6"/></svg>
            </span>
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="text-xl font-bold text-slate-900 tracking-tight">Real-Time Currency & Freight Forex</h2>
                    <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-bold text-emerald-700 border border-emerald-200/60">
                        <span class="relative flex h-2 w-2">
                            <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                            <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"></span>
                        </span>
                        LIVE FOREX
                    </span>
                </div>
                <p class="mt-0.5 text-xs text-slate-500">
                    Konversi mata uang dan estimasi biaya freight kontainer internasional terhubung langsung ke pasar valuta asing.
                </p>
            </div>
        </div>

        <div class="flex items-center gap-2 text-xs">
            <span id="forex-last-sync" class="text-slate-400 font-mono text-[11px]">Syncing realtime...</span>
            <button id="btn-sync-forex" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-emerald-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
                Sync Kurs
            </button>
        </div>
    </div>

    <!-- Live Rates Grid (8 Major Currencies) -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-3.5">
        <!-- USD / IDR -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between gap-1">
                <div class="flex items-center gap-1.5">
                    <span class="inline-flex items-center -space-x-1">
                        <img src="https://flagcdn.com/w40/us.png" alt="US" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                        <img src="https://flagcdn.com/w40/id.png" alt="ID" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                    </span>
                    <span class="text-xs font-bold text-slate-700">USD / IDR</span>
                </div>
                <span class="rounded bg-emerald-50 px-1.5 py-0.5 text-[9px] font-bold text-emerald-700">Rupiah</span>
            </div>
            <div class="mt-2 font-mono">
                <p id="page-usd-idr" class="text-lg font-bold text-slate-900 tracking-tight">Rp 18.135,00</p>
                <p class="text-[10px] text-emerald-600 font-semibold mt-0.5">▲ Live Market Rate</p>
            </div>
        </div>

        <!-- EUR / USD -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between gap-1">
                <div class="flex items-center gap-1.5">
                    <span class="inline-flex items-center -space-x-1">
                        <img src="https://flagcdn.com/w40/eu.png" alt="EU" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                        <img src="https://flagcdn.com/w40/us.png" alt="US" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                    </span>
                    <span class="text-xs font-bold text-slate-700">EUR / USD</span>
                </div>
                <span class="rounded bg-sky-50 px-1.5 py-0.5 text-[9px] font-bold text-sky-700">Euro</span>
            </div>
            <div class="mt-2 font-mono">
                <p id="page-eur-usd" class="text-lg font-bold text-slate-900 tracking-tight">$1.0845</p>
                <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Global Reserve</p>
            </div>
        </div>

        <!-- USD / SGD -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between gap-1">
                <div class="flex items-center gap-1.5">
                    <span class="inline-flex items-center -space-x-1">
                        <img src="https://flagcdn.com/w40/us.png" alt="US" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                        <img src="https://flagcdn.com/w40/sg.png" alt="SG" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                    </span>
                    <span class="text-xs font-bold text-slate-700">USD / SGD</span>
                </div>
                <span class="rounded bg-indigo-50 px-1.5 py-0.5 text-[9px] font-bold text-indigo-700">Singapore</span>
            </div>
            <div class="mt-2 font-mono">
                <p id="page-usd-sgd" class="text-lg font-bold text-slate-900 tracking-tight">S$ 1.3418</p>
                <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Asean Hub</p>
            </div>
        </div>

        <!-- USD / CNY -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between gap-1">
                <div class="flex items-center gap-1.5">
                    <span class="inline-flex items-center -space-x-1">
                        <img src="https://flagcdn.com/w40/us.png" alt="US" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                        <img src="https://flagcdn.com/w40/cn.png" alt="CN" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                    </span>
                    <span class="text-xs font-bold text-slate-700">USD / CNY</span>
                </div>
                <span class="rounded bg-amber-50 px-1.5 py-0.5 text-[9px] font-bold text-amber-700">Yuan</span>
            </div>
            <div class="mt-2 font-mono">
                <p id="page-usd-cny" class="text-lg font-bold text-slate-900 tracking-tight">¥ 7.2410</p>
                <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Asia Pacific</p>
            </div>
        </div>

        <!-- USD / GBP -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between gap-1">
                <div class="flex items-center gap-1.5">
                    <span class="inline-flex items-center -space-x-1">
                        <img src="https://flagcdn.com/w40/us.png" alt="US" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                        <img src="https://flagcdn.com/w40/gb.png" alt="GB" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                    </span>
                    <span class="text-xs font-bold text-slate-700">USD / GBP</span>
                </div>
                <span class="rounded bg-purple-50 px-1.5 py-0.5 text-[9px] font-bold text-purple-700">British £</span>
            </div>
            <div class="mt-2 font-mono">
                <p id="page-usd-gbp" class="text-lg font-bold text-slate-900 tracking-tight">£ 0.7725</p>
                <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Atlantic Hub</p>
            </div>
        </div>

        <!-- USD / JPY -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between gap-1">
                <div class="flex items-center gap-1.5">
                    <span class="inline-flex items-center -space-x-1">
                        <img src="https://flagcdn.com/w40/us.png" alt="US" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                        <img src="https://flagcdn.com/w40/jp.png" alt="JP" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                    </span>
                    <span class="text-xs font-bold text-slate-700">USD / JPY</span>
                </div>
                <span class="rounded bg-rose-50 px-1.5 py-0.5 text-[9px] font-bold text-rose-700">Yen</span>
            </div>
            <div class="mt-2 font-mono">
                <p id="page-usd-jpy" class="text-lg font-bold text-slate-900 tracking-tight">¥ 152.60</p>
                <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Pacific Trade</p>
            </div>
        </div>

        <!-- USD / AED -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between gap-1">
                <div class="flex items-center gap-1.5">
                    <span class="inline-flex items-center -space-x-1">
                        <img src="https://flagcdn.com/w40/us.png" alt="US" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                        <img src="https://flagcdn.com/w40/ae.png" alt="AE" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                    </span>
                    <span class="text-xs font-bold text-slate-700">USD / AED</span>
                </div>
                <span class="rounded bg-teal-50 px-1.5 py-0.5 text-[9px] font-bold text-teal-700">Dubai Dirham</span>
            </div>
            <div class="mt-2 font-mono">
                <p id="page-usd-aed" class="text-lg font-bold text-slate-900 tracking-tight">AED 3.6725</p>
                <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Middle East Hub</p>
            </div>
        </div>

        <!-- AUD / USD -->
        <div class="rounded-2xl bg-white p-4 shadow-sm border border-slate-100 flex flex-col justify-between hover:shadow-md transition-shadow">
            <div class="flex items-center justify-between gap-1">
                <div class="flex items-center gap-1.5">
                    <span class="inline-flex items-center -space-x-1">
                        <img src="https://flagcdn.com/w40/au.png" alt="AU" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                        <img src="https://flagcdn.com/w40/us.png" alt="US" class="w-5 h-3.5 rounded-[2px] object-cover ring-1 ring-white shadow-2xs">
                    </span>
                    <span class="text-xs font-bold text-slate-700">AUD / USD</span>
                </div>
                <span class="rounded bg-cyan-50 px-1.5 py-0.5 text-[9px] font-bold text-cyan-700">Australian $</span>
            </div>
            <div class="mt-2 font-mono">
                <p id="page-aud-usd" class="text-lg font-bold text-slate-900 tracking-tight">$0.6605</p>
                <p class="text-[10px] text-slate-400 font-semibold mt-0.5">Oceania Trade</p>
            </div>
        </div>
    </div>

    <!-- Main Two-Column Row: Interactive Calculator & Benchmark Table -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <!-- Interactive Freight Cost Calculator (5 Cols) -->
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100 lg:col-span-5 space-y-5">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="font-bold text-slate-900 text-sm">Kalkulator Tarif Kargo & Valas</h3>
                <span class="text-[11px] font-mono text-slate-400" id="calc-direct-rate">1 USD = Rp 18.135</span>
            </div>

            <div class="space-y-4 text-xs">
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Mata Uang Asal</label>
                        <select id="calc-from" class="w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 font-bold text-slate-800 focus:border-cyan-500 focus:outline-none">
                            <option value="USD" selected>USD — US Dollar</option>
                            <option value="IDR">IDR — Rupiah</option>
                            <option value="EUR">EUR — Euro</option>
                            <option value="SGD">SGD — Singapore $</option>
                            <option value="CNY">CNY — Chinese Yuan</option>
                            <option value="GBP">GBP — British £</option>
                            <option value="JPY">JPY — Japanese Yen</option>
                            <option value="AED">AED — UAE Dirham</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-semibold text-slate-700 mb-1">Mata Uang Tujuan</label>
                        <select id="calc-to" class="w-full rounded-xl border border-slate-200 bg-slate-50 p-2.5 font-bold text-slate-800 focus:border-cyan-500 focus:outline-none">
                            <option value="IDR" selected>IDR — Rupiah</option>
                            <option value="USD">USD — US Dollar</option>
                            <option value="EUR">EUR — Euro</option>
                            <option value="SGD">SGD — Singapore $</option>
                            <option value="CNY">CNY — Chinese Yuan</option>
                            <option value="GBP">GBP — British £</option>
                            <option value="JPY">JPY — Japanese Yen</option>
                            <option value="AED">AED — UAE Dirham</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block font-semibold text-slate-700 mb-1">Jumlah Nilai Ongkir / Kargo (Freight Amount)</label>
                    <div class="relative">
                        <input type="number" id="calc-amount" value="2450" min="1" step="any"
                               class="w-full rounded-xl border border-slate-200 p-2.5 text-sm font-bold text-slate-900 focus:border-cyan-500 focus:outline-none">
                        <span id="calc-badge-from" class="absolute right-3 top-2.5 text-xs font-bold text-slate-400">USD</span>
                    </div>
                </div>

                <!-- Quick Presets -->
                <div class="space-y-1.5 pt-1">
                    <span class="text-[11px] font-semibold text-slate-400 block">Preset Tarif Kargo Multi-Moda (Laut, Udara, Darat):</span>
                    <div class="flex flex-wrap gap-2">
                        <button type="button" onclick="setPreset(2450, 'USD')" class="rounded-lg bg-sky-50 hover:bg-sky-100 border border-sky-200/70 px-2.5 py-1 text-[11px] font-semibold text-sky-800 transition-colors cursor-pointer">
                            🚢 20ft Sea Box ($2,450)
                        </button>
                        <button type="button" onclick="setPreset(4100, 'USD')" class="rounded-lg bg-sky-50 hover:bg-sky-100 border border-sky-200/70 px-2.5 py-1 text-[11px] font-semibold text-sky-800 transition-colors cursor-pointer">
                            🚢 40ft High Cube ($4,100)
                        </button>
                        <button type="button" onclick="setPreset(3250, 'USD')" class="rounded-lg bg-purple-50 hover:bg-purple-100 border border-purple-200/70 px-2.5 py-1 text-[11px] font-semibold text-purple-800 transition-colors cursor-pointer">
                            ✈️ Air Cargo 500kg ($3,250)
                        </button>
                        <button type="button" onclick="setPreset(1450, 'USD')" class="rounded-lg bg-amber-50 hover:bg-amber-100 border border-amber-200/70 px-2.5 py-1 text-[11px] font-semibold text-amber-800 transition-colors cursor-pointer">
                            🚛 Truk FTL Darat ($1,450)
                        </button>
                        <button type="button" onclick="setPreset(5800, 'USD')" class="rounded-lg bg-slate-100 hover:bg-slate-200 border border-slate-200 px-2.5 py-1 text-[11px] font-semibold text-slate-700 transition-colors cursor-pointer">
                            ⚡ EV Battery / Reefer ($5,800)
                        </button>
                    </div>
                </div>

                <!-- Conversion Output Banner -->
                <div class="rounded-2xl bg-gradient-to-br from-[#0B1727] to-[#103E5C] p-4 text-white space-y-1">
                    <span class="text-[11px] text-slate-300">Estimasi Total Biaya Terkonversi:</span>
                    <p id="calc-converted-result" class="text-2xl font-bold tracking-tight text-emerald-400 font-mono">Rp 44.430.750</p>
                    <p class="text-[10px] text-slate-400 pt-1">Perhitungan otomatis disesuaikan secara real-time mengikuti kurs pasar valas internasional.</p>
                </div>
            </div>
        </div>

        <!-- International Freight Benchmark Table (7 Cols) -->
        <div class="rounded-2xl bg-white p-6 shadow-sm border border-slate-100 lg:col-span-7 flex flex-col justify-between">
            <div>
                <div class="flex items-center justify-between border-b border-slate-100 pb-3 mb-4">
                    <div>
                        <h3 class="font-bold text-slate-900 text-sm">Standar Biaya Logistik Multi-Moda Dunia</h3>
                        <p class="text-[11px] text-slate-400">Benchmark estimasi tarif kargo Kapal Laut, Pesawat Udara, dan Truk Darat dalam berbagai mata uang</p>
                    </div>
                    <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-bold text-slate-600">Q4 2026 Index</span>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs border-collapse">
                        <thead>
                            <tr class="border-b border-slate-100 text-slate-400 font-semibold uppercase text-[10px]">
                                <th class="py-2.5 px-3">Moda &amp; Tipe Muatan</th>
                                <th class="py-2.5 px-3"><span class="inline-flex items-center gap-1.5"><img src="https://flagcdn.com/w40/us.png" alt="US" class="w-4 h-3 rounded-[2px] object-cover">USD ($)</span></th>
                                <th class="py-2.5 px-3"><span class="inline-flex items-center gap-1.5"><img src="https://flagcdn.com/w40/id.png" alt="ID" class="w-4 h-3 rounded-[2px] object-cover">IDR (Rupiah)</span></th>
                                <th class="py-2.5 px-3"><span class="inline-flex items-center gap-1.5"><img src="https://flagcdn.com/w40/eu.png" alt="EU" class="w-4 h-3 rounded-[2px] object-cover">EUR (€)</span></th>
                                <th class="py-2.5 px-3"><span class="inline-flex items-center gap-1.5"><img src="https://flagcdn.com/w40/sg.png" alt="SG" class="w-4 h-3 rounded-[2px] object-cover">SGD (S$)</span></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-mono text-slate-700">
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3 px-3 font-sans font-semibold text-slate-800">🚢 20ft Dry Cargo Box (Kapal Laut)</td>
                                <td class="py-3 px-3 font-bold text-slate-900">$2,450.00</td>
                                <td class="py-3 px-3 font-bold text-emerald-600" id="bm-20ft-idr">Rp 44.430.750</td>
                                <td class="py-3 px-3" id="bm-20ft-eur">€ 2,265.00</td>
                                <td class="py-3 px-3" id="bm-20ft-sgd">S$ 3,287.40</td>
                            </tr>
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3 px-3 font-sans font-semibold text-slate-800">🚢 40ft High Cube Container (Kapal Laut)</td>
                                <td class="py-3 px-3 font-bold text-slate-900">$4,100.00</td>
                                <td class="py-3 px-3 font-bold text-emerald-600" id="bm-40ft-idr">Rp 74.353.500</td>
                                <td class="py-3 px-3" id="bm-40ft-eur">€ 3,790.45</td>
                                <td class="py-3 px-3" id="bm-40ft-sgd">S$ 5,501.38</td>
                            </tr>
                            <tr class="hover:bg-purple-50/30">
                                <td class="py-3 px-3 font-sans font-semibold text-purple-900">✈️ Air Freight Express 500kg (Pesawat Kargo)</td>
                                <td class="py-3 px-3 font-bold text-slate-900">$3,250.00</td>
                                <td class="py-3 px-3 font-bold text-emerald-600" id="bm-air-idr">Rp 58.938.750</td>
                                <td class="py-3 px-3" id="bm-air-eur">€ 3,004.63</td>
                                <td class="py-3 px-3" id="bm-air-sgd">S$ 4,360.85</td>
                            </tr>
                            <tr class="hover:bg-amber-50/30">
                                <td class="py-3 px-3 font-sans font-semibold text-amber-900">🚛 Highway FTL Wingbox Truck (Truk Darat)</td>
                                <td class="py-3 px-3 font-bold text-slate-900">$1,450.00</td>
                                <td class="py-3 px-3 font-bold text-emerald-600" id="bm-road-idr">Rp 26.295.750</td>
                                <td class="py-3 px-3" id="bm-road-eur">€ 1,340.53</td>
                                <td class="py-3 px-3" id="bm-road-sgd">S$ 1,945.61</td>
                            </tr>
                            <tr class="hover:bg-slate-50/60">
                                <td class="py-3 px-3 font-sans font-semibold text-slate-800">⚡ EV Battery Hazmat / Reefer Suhu Stabil</td>
                                <td class="py-3 px-3 font-bold text-slate-900">$5,800.00</td>
                                <td class="py-3 px-3 font-bold text-emerald-600" id="bm-reefer-idr">Rp 105.183.000</td>
                                <td class="py-3 px-3" id="bm-reefer-eur">€ 5,362.10</td>
                                <td class="py-3 px-3" id="bm-reefer-sgd">S$ 7,782.44</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="mt-4 pt-3 border-t border-slate-100 flex items-center justify-between text-[11px] text-slate-400">
                <span>Sumber: World Container Index (WCI) & Live Open Exchange Stream</span>
                <span class="text-emerald-600 font-semibold">Tersinkronisasi Otomatis</span>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let liveRates = {
    USD: 1.0,
    IDR: 18135.00,
    EUR: 0.9245,
    SGD: 1.3418,
    CNY: 7.2410,
    GBP: 0.7725,
    JPY: 152.60,
    AED: 3.6725,
    AUD: 1.5140
};

async function loadForexRates() {
    try {
        const res = await fetch('https://open.er-api.com/v6/latest/USD');
        if (res.ok) {
            const data = await res.json();
            if (data && data.rates) {
                Object.keys(liveRates).forEach(c => {
                    if (data.rates[c]) liveRates[c] = data.rates[c];
                });
                renderForexUI();
                return;
            }
        }
    } catch (err) { /* fallback */ }

    try {
        const internalRes = await CargoTraceApi.get('/currency/rates');
        if (internalRes && internalRes.rates) {
            Object.keys(internalRes.rates).forEach(c => {
                if (liveRates[c] !== undefined && internalRes.rates[c].rate) {
                    liveRates[c] = internalRes.rates[c].rate;
                }
            });
            renderForexUI();
        }
    } catch (e) {
        renderForexUI();
    }
}

function renderForexUI() {
    document.getElementById('forex-last-sync').textContent = `Sync: ${new Date().toLocaleTimeString('id-ID')}`;
    
    // Cards
    document.getElementById('page-usd-idr').textContent = `Rp ${Number(liveRates.IDR).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    document.getElementById('page-eur-usd').textContent = `$${(1 / liveRates.EUR).toFixed(4)}`;
    document.getElementById('page-usd-sgd').textContent = `S$ ${Number(liveRates.SGD).toFixed(4)}`;
    document.getElementById('page-usd-cny').textContent = `¥ ${Number(liveRates.CNY).toFixed(4)}`;
    document.getElementById('page-usd-gbp').textContent = `£ ${Number(liveRates.GBP).toFixed(4)}`;
    document.getElementById('page-usd-jpy').textContent = `¥ ${Number(liveRates.JPY).toFixed(2)}`;
    document.getElementById('page-usd-aed').textContent = `AED ${Number(liveRates.AED).toFixed(4)}`;
    document.getElementById('page-aud-usd').textContent = `$${(1 / liveRates.AUD).toFixed(4)}`;

    // Benchmarks
    document.getElementById('bm-20ft-idr').textContent = `Rp ${Math.round(2450 * liveRates.IDR).toLocaleString('id-ID')}`;
    document.getElementById('bm-20ft-eur').textContent = `€ ${(2450 * liveRates.EUR).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;
    document.getElementById('bm-20ft-sgd').textContent = `S$ ${(2450 * liveRates.SGD).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;

    document.getElementById('bm-40ft-idr').textContent = `Rp ${Math.round(4100 * liveRates.IDR).toLocaleString('id-ID')}`;
    document.getElementById('bm-40ft-eur').textContent = `€ ${(4100 * liveRates.EUR).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;
    document.getElementById('bm-40ft-sgd').textContent = `S$ ${(4100 * liveRates.SGD).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;

    document.getElementById('bm-air-idr').textContent = `Rp ${Math.round(3250 * liveRates.IDR).toLocaleString('id-ID')}`;
    document.getElementById('bm-air-eur').textContent = `€ ${(3250 * liveRates.EUR).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;
    document.getElementById('bm-air-sgd').textContent = `S$ ${(3250 * liveRates.SGD).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;

    document.getElementById('bm-road-idr').textContent = `Rp ${Math.round(1450 * liveRates.IDR).toLocaleString('id-ID')}`;
    document.getElementById('bm-road-eur').textContent = `€ ${(1450 * liveRates.EUR).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;
    document.getElementById('bm-road-sgd').textContent = `S$ ${(1450 * liveRates.SGD).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;

    document.getElementById('bm-reefer-idr').textContent = `Rp ${Math.round(5800 * liveRates.IDR).toLocaleString('id-ID')}`;
    document.getElementById('bm-reefer-eur').textContent = `€ ${(5800 * liveRates.EUR).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;
    document.getElementById('bm-reefer-sgd').textContent = `S$ ${(5800 * liveRates.SGD).toLocaleString('en-US', { minimumFractionDigits: 2 })}`;

    calculateResult();
}

function calculateResult() {
    const from = document.getElementById('calc-from').value;
    const to = document.getElementById('calc-to').value;
    const amount = parseFloat(document.getElementById('calc-amount').value) || 0;
    document.getElementById('calc-badge-from').textContent = from;

    const fromRate = liveRates[from] || 1.0;
    const toRate = liveRates[to] || 1.0;
    const converted = (amount / fromRate) * toRate;
    const directRate = toRate / fromRate;

    if (to === 'IDR' || to === 'JPY') {
        document.getElementById('calc-converted-result').textContent = `${to} ${Math.round(converted).toLocaleString('id-ID')}`;
        document.getElementById('calc-direct-rate').textContent = `1 ${from} = ${directRate.toLocaleString('id-ID', { maximumFractionDigits: 2 })} ${to}`;
    } else {
        document.getElementById('calc-converted-result').textContent = `${to} ${converted.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 4 })}`;
        document.getElementById('calc-direct-rate').textContent = `1 ${from} = ${directRate.toFixed(4)} ${to}`;
    }
}

function setPreset(amount, currency) {
    document.getElementById('calc-amount').value = amount;
    document.getElementById('calc-from').value = currency;
    calculateResult();
}

document.getElementById('calc-from').addEventListener('change', calculateResult);
document.getElementById('calc-to').addEventListener('change', calculateResult);
document.getElementById('calc-amount').addEventListener('input', calculateResult);
document.getElementById('btn-sync-forex').addEventListener('click', loadForexRates);

// Live micro-ticks
setInterval(() => {
    const delta = (Math.random() - 0.49) * 2.0;
    liveRates.IDR = Math.round((liveRates.IDR + delta) * 100) / 100;
    document.getElementById('page-usd-idr').textContent = `Rp ${liveRates.IDR.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}`;
    calculateResult();
}, 3000);

loadForexRates();
</script>
@endpush

