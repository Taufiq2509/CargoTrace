@extends('layouts.app')

@section('title', 'User & System Configuration — CargoTrace')
@section('page-title', 'User Management & System Configuration')

@section('content')
<!-- Header -->
<div class="mb-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
    <div>
        <div class="flex items-center gap-2">
            <h1 class="text-2xl font-bold text-slate-900">User Management & Konfigurasi Sistem</h1>
            <span class="rounded-full bg-purple-100 px-2.5 py-0.5 text-xs font-bold text-purple-800 uppercase tracking-wider">
                Admin Exclusive
            </span>
        </div>
        <p class="text-xs text-slate-500 mt-1">Kelola hak akses pengguna, status akun (aktif/nonaktif), dan parameter konfigurasi logistik global.</p>
    </div>
</div>

<!-- System Configuration Card (UAS Requirements) -->
<div class="mb-6 rounded-2xl bg-gradient-to-r from-[#0F1E36] to-[#103E5C] p-5 text-white shadow-sm border border-sky-900/40">
    <div class="flex items-center gap-2 mb-3">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-sky-400" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="3"/><path d="M19.4 15a1.65 1.65 0 0 0 .33 1.82l.06.06a2 2 0 0 1 0 2.83 2 2 0 0 1-2.83 0l-.06-.06a1.65 1.65 0 0 0-1.82-.33 1.65 1.65 0 0 0-1 1.51V21a2 2 0 0 1-2 2 2 2 0 0 1-2-2v-.09A1.65 1.65 0 0 0 9 19.4a1.65 1.65 0 0 0-1.82.33l-.06.06a2 2 0 0 1-2.83 0 2 2 0 0 1 0-2.83l.06-.06a1.65 1.65 0 0 0 .33-1.82 1.65 1.65 0 0 0-1.51-1H3a2 2 0 0 1-2-2 2 2 0 0 1 2-2h.09A1.65 1.65 0 0 0 4.6 9a1.65 1.65 0 0 0-.33-1.82l-.06-.06a2 2 0 0 1 0-2.83 2 2 0 0 1 2.83 0l.06.06a1.65 1.65 0 0 0 1.82.33H9a1.65 1.65 0 0 0 1-1.51V3a2 2 0 0 1 2-2 2 2 0 0 1 2 2v.09a1.65 1.65 0 0 0 1 1.51 1.65 1.65 0 0 0 1.82-.33l.06-.06a2 2 0 0 1 2.83 0 2 2 0 0 1 0 2.83l-.06.06a1.65 1.65 0 0 0-.33 1.82V9a1.65 1.65 0 0 0 1.51 1H21a2 2 0 0 1 2 2 2 2 0 0 1-2 2h-.09a1.65 1.65 0 0 0-1.51 1z"/></svg>
        <h2 class="text-sm font-bold uppercase tracking-wider text-sky-300">Konfigurasi Aturan SLA & Batas Keterlambatan Global</h2>
    </div>
    <div class="grid grid-cols-1 sm:grid-cols-4 gap-3 text-xs">
        <div class="rounded-xl bg-white/10 p-3 border border-white/10">
            <span class="text-slate-400 block text-[10px] uppercase font-bold">Cakupan Jalur Maritim</span>
            <span class="text-sm font-bold text-white mt-0.5 block">Global Oceanic Routes</span>
            <span class="text-[11px] text-slate-300">Antar pelabuhan internasional</span>
        </div>
        <div class="rounded-xl bg-white/10 p-3 border border-white/10">
            <span class="text-slate-400 block text-[10px] uppercase font-bold">Klasifikasi Delay SLA</span>
            <span class="text-sm font-bold text-amber-300 mt-0.5 block">0-6h / 6-24h / >24h</span>
            <span class="text-[11px] text-slate-300">Tingkat LOW / MEDIUM / HIGH</span>
        </div>
        <div class="rounded-xl bg-white/10 p-3 border border-white/10">
            <span class="text-slate-400 block text-[10px] uppercase font-bold">Deteksi Exception Otomatis</span>
            <span class="text-sm font-bold text-sky-300 mt-0.5 block">Multi-Category</span>
            <span class="text-[11px] text-slate-300">Customs, Weather, Port Congestion</span>
        </div>
        <div class="rounded-xl bg-white/10 p-3 border border-white/10">
            <span class="text-slate-400 block text-[10px] uppercase font-bold">Indikator Kinerja Utama (KPI)</span>
            <span class="text-sm font-bold text-emerald-300 mt-0.5 block">On-Time Delivery Rate</span>
            <span class="text-[11px] text-slate-300">Ketepatan waktu sandar & tiba</span>
        </div>
    </div>
</div>

<!-- Filter Bar -->
<div class="mb-4 flex flex-wrap items-center justify-between gap-3 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
    <div class="flex flex-wrap items-center gap-3">
        <div class="relative w-64">
            <input type="text" id="user-search" placeholder="Cari nama atau email user..."
                   class="w-full rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs focus:bg-white focus:border-purple-500 focus:outline-none transition-colors">
            <span class="absolute right-3 top-2.5 text-slate-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/></svg>
            </span>
        </div>
        <select id="user-role-filter" class="rounded-xl border border-slate-200 bg-slate-50 px-3.5 py-2 text-xs font-medium text-slate-700 focus:bg-white focus:outline-none">
            <option value="">Semua Role (All Roles)</option>
            <option value="admin">Administrator</option>
            <option value="operator">Logistics Operator</option>
            <option value="customer">Customer</option>
        </select>
    </div>
    <div class="text-xs text-slate-500 font-medium">
        Total Terdaftar: <span id="user-count" class="font-bold text-slate-900">...</span> pengguna
    </div>
</div>

<!-- Users Table -->
<div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[760px] text-left text-xs">
            <thead class="bg-slate-50/80 text-[11px] font-bold text-slate-500 border-b border-slate-100 uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3.5">Pengguna / Akun</th>
                    <th class="px-5 py-3.5">Email</th>
                    <th class="px-5 py-3.5">Role Otorisasi</th>
                    <th class="px-5 py-3.5">Status Akun</th>
                    <th class="px-5 py-3.5">Terdaftar Sejak</th>
                    <th class="px-5 py-3.5 text-right">Tindakan Otorisasi</th>
                </tr>
            </thead>
            <tbody id="users-tbody" class="divide-y divide-slate-100 text-slate-700 font-medium">
                <tr>
                    <td colspan="6" class="px-5 py-8 text-center text-slate-400">Memuat data pengguna...</td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection

@push('scripts')
<script>
let usersList = [];

function getRoleBadge(role) {
    if (role === 'admin') {
        return `<span class="inline-flex items-center gap-1 rounded-full bg-purple-100 px-2.5 py-0.5 text-[11px] font-bold text-purple-800 uppercase tracking-wider border border-purple-200">
            👑 Administrator
        </span>`;
    } else if (role === 'operator') {
        return `<span class="inline-flex items-center gap-1 rounded-full bg-amber-100 px-2.5 py-0.5 text-[11px] font-bold text-amber-800 uppercase tracking-wider border border-amber-200">
            🚢 Operator
        </span>`;
    }
    return `<span class="inline-flex items-center gap-1 rounded-full bg-cyan-100 px-2.5 py-0.5 text-[11px] font-bold text-cyan-800 uppercase tracking-wider border border-cyan-200">
        👤 Customer
    </span>`;
}

function getStatusBadge(isActive) {
    if (isActive) {
        return `<span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-0.5 text-[11px] font-semibold text-emerald-700 border border-emerald-200">
            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Aktif
        </span>`;
    }
    return `<span class="inline-flex items-center gap-1.5 rounded-full bg-rose-50 px-2.5 py-0.5 text-[11px] font-semibold text-rose-700 border border-rose-200">
        <span class="h-1.5 w-1.5 rounded-full bg-rose-500"></span> Nonaktif
    </span>`;
}

async function loadUsers() {
    const search = document.getElementById('user-search').value.trim();
    const role = document.getElementById('user-role-filter').value;

    try {
        const query = { per_page: 50 };
        if (search) query.search = search;
        if (role) query.role = role;

        const res = await CargoTraceApi.get('/users', query);
        usersList = res.data || [];
        document.getElementById('user-count').textContent = res.total ?? usersList.length;

        const tbody = document.getElementById('users-tbody');
        if (usersList.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Tidak ada pengguna ditemukan.</td></tr>`;
            return;
        }

        tbody.innerHTML = usersList.map(u => {
            const initials = u.name.split(' ').map(p => p[0]).slice(0, 2).join('').toUpperCase();
            return `
                <tr class="hover:bg-slate-50/70 transition-colors">
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-slate-900 text-sky-400 font-bold text-xs shadow-2xs">
                                ${initials}
                            </span>
                            <div>
                                <p class="font-bold text-slate-900">${u.name}</p>
                                <p class="text-[11px] text-slate-400">ID: #${u.id}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 font-mono text-[11px] text-slate-600">${u.email}</td>
                    <td class="px-5 py-3.5">${getRoleBadge(u.role)}</td>
                    <td class="px-5 py-3.5">${getStatusBadge(u.is_active)}</td>
                    <td class="px-5 py-3.5 text-slate-500 text-[11px]">${u.created_at ? new Date(u.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' }) : '-'}</td>
                    <td class="px-5 py-3.5 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <select onchange="updateUserRole(${u.id}, this.value)" class="rounded-lg border border-slate-200 bg-white px-2 py-1 text-[11px] font-semibold text-slate-700 hover:bg-slate-50">
                                <option value="admin" ${u.role === 'admin' ? 'selected' : ''}>Role: Admin</option>
                                <option value="operator" ${u.role === 'operator' ? 'selected' : ''}>Role: Operator</option>
                                <option value="customer" ${u.role === 'customer' ? 'selected' : ''}>Role: Customer</option>
                            </select>
                            <button onclick="toggleUserStatus(${u.id}, ${!u.is_active})" class="rounded-lg border ${u.is_active ? 'border-rose-200 text-rose-600 hover:bg-rose-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50'} px-2.5 py-1 text-[11px] font-bold transition-colors">
                                ${u.is_active ? 'Nonaktifkan' : 'Aktifkan'}
                            </button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('');
    } catch (err) {
        document.getElementById('users-tbody').innerHTML = `<tr><td colspan="6" class="px-5 py-8 text-center text-rose-600 font-semibold">${err.message || 'Gagal memuat pengguna (Akses Terbatas untuk Admin).'}</td></tr>`;
    }
}

async function updateUserRole(userId, newRole) {
    if (!confirm(`Ubah role pengguna #${userId} menjadi ${newRole.toUpperCase()}?`)) {
        loadUsers();
        return;
    }
    try {
        await CargoTraceApi.patch(`/users/${userId}`, { role: newRole });
        loadUsers();
    } catch (err) {
        alert(err.message || 'Gagal mengubah role pengguna.');
        loadUsers();
    }
}

async function toggleUserStatus(userId, newStatus) {
    const actionText = newStatus ? 'mengaktifkan' : 'menonaktifkan';
    if (!confirm(`Konfirmasi ${actionText} akun #${userId}?`)) return;
    try {
        await CargoTraceApi.patch(`/users/${userId}`, { is_active: newStatus });
        loadUsers();
    } catch (err) {
        alert(err.message || 'Gagal mengubah status akun pengguna.');
    }
}

document.getElementById('user-search').addEventListener('input', () => {
    clearTimeout(window._searchTimer);
    window._searchTimer = setTimeout(loadUsers, 350);
});

document.getElementById('user-role-filter').addEventListener('change', loadUsers);

loadUsers();
</script>
@endpush

