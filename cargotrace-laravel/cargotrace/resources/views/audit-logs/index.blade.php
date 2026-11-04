@extends('layouts.app')

@section('title', 'Audit Logs — CargoTrace')
@section('page-title', 'Audit Logs & Activity Trail')

@section('content')
<div class="space-y-6">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                </span>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">System Audit & Compliance Log</h2>
            </div>
            <p class="mt-1 text-sm text-slate-500">
                Immutable chronological record of critical system activities, actor identity, state transitions, and IP addresses.
            </p>
        </div>

        <!-- Filter Controls -->
        <div class="flex flex-wrap items-center gap-3">
            <select id="filter-action" class="rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-xs font-medium text-slate-700 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                <option value="">All Actions</option>
                <option value="CREATE">CREATE</option>
                <option value="STATUS_CHANGE">STATUS_CHANGE</option>
                <option value="UPDATE">UPDATE</option>
                <option value="DELETE">DELETE</option>
            </select>

            <select id="filter-entity" class="rounded-xl border border-slate-200 bg-slate-50/50 px-3 py-2 text-xs font-medium text-slate-700 focus:border-cyan-500 focus:outline-none focus:ring-1 focus:ring-cyan-500">
                <option value="">All Entities</option>
                <option value="Shipment">Shipment</option>
                <option value="ShipmentException">ShipmentException</option>
                <option value="TrackingEvent">TrackingEvent</option>
            </select>

            <button id="btn-refresh" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
                Refresh
            </button>
        </div>
    </div>

    <!-- Audit Logs Table Card -->
    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-slate-100 bg-slate-50/75 text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <th class="px-5 py-3.5">Timestamp</th>
                        <th class="px-5 py-3.5">Actor (User)</th>
                        <th class="px-5 py-3.5">Action</th>
                        <th class="px-5 py-3.5">Target Entity</th>
                        <th class="px-5 py-3.5">Description</th>
                        <th class="px-5 py-3.5">IP Address</th>
                    </tr>
                </thead>
                <tbody id="logs-tbody" class="divide-y divide-slate-100 text-xs text-slate-700">
                    <tr>
                        <td colspan="6" class="px-5 py-8 text-center text-slate-400">Loading audit records...</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <!-- Pagination Bar -->
        <div class="flex items-center justify-between border-t border-slate-100 px-6 py-3.5 bg-slate-50/50">
            <p id="page-info" class="text-xs text-slate-500">Showing records...</p>
            <div class="flex items-center gap-2">
                <button id="btn-prev" disabled class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 disabled:opacity-40 hover:bg-slate-50">Previous</button>
                <button id="btn-next" disabled class="rounded-lg border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-600 disabled:opacity-40 hover:bg-slate-50">Next</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentPage = 1;

const ACTION_COLORS = {
    'CREATE': 'bg-emerald-50 text-emerald-700 border-emerald-200',
    'STATUS_CHANGE': 'bg-sky-50 text-sky-700 border-sky-200',
    'UPDATE': 'bg-amber-50 text-amber-700 border-amber-200',
    'DELETE': 'bg-rose-50 text-rose-700 border-rose-200',
};

async function loadAuditLogs(page = 1) {
    currentPage = page;
    const action = document.getElementById('filter-action').value;
    const entity = document.getElementById('filter-entity').value;
    const tbody = document.getElementById('logs-tbody');

    tbody.innerHTML = `<tr><td colspan="6" class="px-5 py-8 text-center text-slate-400">Fetching audit logs...</td></tr>`;

    try {
        let url = `/audit-logs?page=${page}&per_page=15`;
        if (action) url += `&action=${encodeURIComponent(action)}`;
        if (entity) url += `&entity_type=${encodeURIComponent(entity)}`;

        const res = await CargoTraceApi.get(url);
        const data = res.data || [];
        const meta = res;

        if (data.length === 0) {
            tbody.innerHTML = `<tr><td colspan="6" class="px-5 py-10 text-center text-slate-400">No audit log entries recorded yet.</td></tr>`;
            document.getElementById('page-info').textContent = 'No records found';
            document.getElementById('btn-prev').disabled = true;
            document.getElementById('btn-next').disabled = true;
            return;
        }

        tbody.innerHTML = data.map(log => {
            const timeStr = new Date(log.created_at).toLocaleString('id-ID', {
                year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit', second: '2-digit'
            });
            const badgeClass = ACTION_COLORS[log.action] || 'bg-slate-100 text-slate-700 border-slate-200';
            const actorName = log.user ? log.user.name : 'System Automator';
            const actorEmail = log.user ? log.user.email : 'system@cargotrace.internal';
            const actorRole = log.user ? log.user.role : 'SYSTEM';

            return `
                <tr class="hover:bg-slate-50/60 transition-colors">
                    <td class="px-5 py-3.5 whitespace-nowrap font-mono text-[11px] text-slate-500">${timeStr}</td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <div class="font-semibold text-slate-900">${actorName}</div>
                        <div class="text-[11px] text-slate-400 flex items-center gap-1.5">
                            <span>${actorEmail}</span>
                            <span class="rounded bg-slate-100 px-1 py-0.2 text-[9px] font-bold uppercase text-slate-600">${actorRole}</span>
                        </div>
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap">
                        <span class="inline-flex items-center rounded-md border px-2 py-0.5 text-[11px] font-bold ${badgeClass}">
                            ${log.action}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap font-mono text-xs text-slate-800">
                        <span class="text-slate-500">${log.entity_type}</span> #${log.entity_id}
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-600 max-w-xs break-words">
                        ${log.description || '—'}
                    </td>
                    <td class="px-5 py-3.5 whitespace-nowrap font-mono text-[11px] text-slate-400">
                        ${log.ip_address || '127.0.0.1'}
                    </td>
                </tr>
            `;
        }).join('');

        // Pagination metadata
        const total = meta.total || data.length;
        const from = meta.from || 1;
        const to = meta.to || data.length;
        document.getElementById('page-info').textContent = `Showing ${from}–${to} of ${total} records`;
        document.getElementById('btn-prev').disabled = !meta.prev_page_url;
        document.getElementById('btn-next').disabled = !meta.next_page_url;

    } catch (err) {
        const isForbidden = err.status === 403 || (err.message && err.message.toLowerCase().includes('forbidden'));
        if (isForbidden) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="px-5 py-12 text-center">
                        <div class="max-w-md mx-auto space-y-3">
                            <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-amber-50 text-amber-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="18" height="11" x="3" y="11" rx="2" ry="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/></svg>
                            </span>
                            <h3 class="text-sm font-bold text-slate-800">Khusus Administrator</h3>
                            <p class="text-xs text-slate-500">
                                Sesuai aturan otorisasi sistem, halaman Audit Log hanya dapat dilihat oleh user dengan role <strong>Admin</strong>. Akun Anda saat ini tidak memiliki izin ini.
                            </p>
                            <a href="/login" class="inline-block rounded-xl bg-[#0B1727] px-4 py-2 text-xs font-semibold text-white shadow-sm hover:bg-[#162846] transition-colors">
                                Login sebagai Admin (Sarah Johnson)
                            </a>
                        </div>
                    </td>
                </tr>
            `;
        } else {
            tbody.innerHTML = `<tr><td colspan="6" class="px-5 py-8 text-center text-rose-500 font-medium">Failed to load audit logs: ${err.message}.</td></tr>`;
        }
    }
}

document.getElementById('filter-action').addEventListener('change', () => loadAuditLogs(1));
document.getElementById('filter-entity').addEventListener('change', () => loadAuditLogs(1));
document.getElementById('btn-refresh').addEventListener('click', () => loadAuditLogs(currentPage));
document.getElementById('btn-prev').addEventListener('click', () => loadAuditLogs(currentPage - 1));
document.getElementById('btn-next').addEventListener('click', () => loadAuditLogs(currentPage + 1));

// Initial load
loadAuditLogs(1);
</script>
@endpush
