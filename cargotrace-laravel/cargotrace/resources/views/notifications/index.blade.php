@extends('layouts.app')

@section('title', 'Notifications — CargoTrace')
@section('page-title', 'In-App Notifications')

@section('content')
<div class="space-y-6 max-w-5xl">
    <!-- Header Card -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl bg-white p-6 shadow-sm border border-slate-100">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-cyan-50 text-cyan-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                </span>
                <h2 class="text-xl font-bold text-slate-900 tracking-tight">System & Shipment Notifications</h2>
            </div>
            <p class="mt-1 text-sm text-slate-500">
                In-app alerts for milestone updates, exception alerts, ETA recalculations, and delivery confirmations.
            </p>
        </div>

        <div class="flex items-center gap-3">
            <button id="btn-mark-all" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5 text-cyan-600" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="20 6 9 17 4 12"/></svg>
                Mark All as Read
            </button>
            <button id="btn-refresh-notifs" class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-sm hover:bg-slate-50 transition-colors">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 0 1 9-9 9.75 9.75 0 0 1 6.74 2.74L21 8"/><path d="M21 3v5h-5"/><path d="M21 12a9 9 0 0 1-9 9 9.75 9.75 0 0 1-6.74-2.74L3 16"/><path d="M3 21v-5h5"/></svg>
                Refresh
            </button>
        </div>
    </div>

    <!-- Filter Pills -->
    <div class="flex items-center gap-2">
        <button id="filter-all" class="rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-[#0B1727] text-white">All Alerts</button>
        <button id="filter-unread" class="rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200">Unread Only</button>
    </div>

    <!-- Notification Feed Card -->
    <div class="rounded-2xl bg-white shadow-sm border border-slate-100 overflow-hidden">
        <div id="notifications-container" class="divide-y divide-slate-100 text-sm">
            <p class="p-8 text-center text-slate-400">Loading notifications...</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
let currentFilter = 'all';
let allNotifs = [];

async function fetchFullNotifications() {
    const container = document.getElementById('notifications-container');
    container.innerHTML = `<p class="p-8 text-center text-slate-400">Fetching notifications...</p>`;

    try {
        const res = await CargoTraceApi.get('/notifications');
        allNotifs = res.data || [];
        renderNotificationsList();
    } catch (err) {
        container.innerHTML = `
            <div class="p-8 text-center">
                <p class="text-rose-500 font-medium">Failed to load notifications: ${err.message}</p>
                <p class="text-xs text-slate-400 mt-1">Please ensure you are logged in.</p>
            </div>
        `;
    }
}

function renderNotificationsList() {
    const container = document.getElementById('notifications-container');
    let list = allNotifs;
    if (currentFilter === 'unread') {
        list = allNotifs.filter(n => !n.is_read);
    }

    if (list.length === 0) {
        container.innerHTML = `
            <div class="p-12 text-center text-slate-400">
                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-10 w-10 text-slate-300 mb-2" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg>
                <p class="font-medium">No ${currentFilter === 'unread' ? 'unread ' : ''}notifications at this moment.</p>
            </div>
        `;
        return;
    }

    const typeIcons = {
        'DELAY': '<span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg></span>',
        'EXCEPTION': '<span class="flex h-9 w-9 items-center justify-center rounded-xl bg-rose-50 text-rose-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg></span>',
        'DELIVERY': '<span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/></svg></span>',
        'DEFAULT': '<span class="flex h-9 w-9 items-center justify-center rounded-xl bg-cyan-50 text-cyan-600"><svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 8a6 6 0 0 1 12 0c0 7 3 9 3 9H3s3-2 3-9"/><path d="M10.3 21a1.94 1.94 0 0 0 3.4 0"/></svg></span>'
    };

    container.innerHTML = list.map(n => {
        const timeAgo = new Date(n.created_at).toLocaleString('id-ID', {
            year: 'numeric', month: 'short', day: 'numeric', hour: '2-digit', minute: '2-digit'
        });
        const icon = typeIcons[n.type] || typeIcons['DEFAULT'];
        const isUnread = !n.is_read;
        const bgClass = isUnread ? 'bg-cyan-50/20' : 'bg-white';

        return `
            <div class="p-5 flex items-start justify-between gap-4 transition-colors hover:bg-slate-50/70 ${bgClass}">
                <div class="flex items-start gap-4">
                    ${icon}
                    <div class="space-y-1">
                        <div class="flex items-center gap-2">
                            <h3 class="font-bold text-slate-900">${n.title}</h3>
                            ${isUnread ? '<span class="h-2 w-2 rounded-full bg-cyan-500"></span>' : ''}
                            <span class="rounded bg-slate-100 px-2 py-0.5 text-[10px] font-bold uppercase text-slate-600">${n.type || 'INFO'}</span>
                        </div>
                        <p class="text-xs text-slate-600 leading-relaxed">${n.message}</p>
                        <p class="text-[11px] text-slate-400 font-mono pt-1">${timeAgo}</p>
                    </div>
                </div>

                <div class="shrink-0">
                    ${isUnread ? `
                        <button onclick="markSingleRead(${n.id})" class="text-xs font-semibold text-cyan-600 hover:text-cyan-800 bg-cyan-50 hover:bg-cyan-100 px-3 py-1.5 rounded-lg transition-colors">
                            Mark Read
                        </button>
                    ` : `
                        <span class="text-xs text-slate-400 italic">Read</span>
                    `}
                </div>
            </div>
        `;
    }).join('');
}

async function markSingleRead(id) {
    try {
        await CargoTraceApi.patch(`/notifications/${id}/read`, {});
        const target = allNotifs.find(n => n.id === id);
        if (target) target.is_read = true;
        renderNotificationsList();
        if (typeof loadNotifications === 'function') loadNotifications();
    } catch (e) {
        alert('Failed to mark as read: ' + e.message);
    }
}

document.getElementById('btn-mark-all').addEventListener('click', async () => {
    try {
        await CargoTraceApi.post('/notifications/read-all', {});
        allNotifs.forEach(n => n.is_read = true);
        renderNotificationsList();
        if (typeof loadNotifications === 'function') loadNotifications();
    } catch (e) {
        alert('Failed: ' + e.message);
    }
});

document.getElementById('btn-refresh-notifs').addEventListener('click', fetchFullNotifications);

document.getElementById('filter-all').addEventListener('click', function() {
    currentFilter = 'all';
    this.className = 'rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-[#0B1727] text-white';
    document.getElementById('filter-unread').className = 'rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200';
    renderNotificationsList();
});

document.getElementById('filter-unread').addEventListener('click', function() {
    currentFilter = 'unread';
    this.className = 'rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-[#0B1727] text-white';
    document.getElementById('filter-all').className = 'rounded-xl px-4 py-2 text-xs font-bold transition-colors bg-white text-slate-600 hover:bg-slate-100 border border-slate-200';
    renderNotificationsList();
});

fetchFullNotifications();
</script>
@endpush
