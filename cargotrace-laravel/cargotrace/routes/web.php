<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Frontend (Blade + Tailwind) pages.
|--------------------------------------------------------------------------
| These pages render shell HTML only; all data comes from the JSON API in
| routes/api.php via public/js/api.js (Bearer token stored in localStorage).
| Auth is enforced client-side (CargoTraceApi.requireAuth() redirects to
| /login) and, more importantly, server-side by the API itself -- a page
| rendering is never a substitute for the API's own auth/RBAC checks.
*/

Route::get('/', fn () => redirect('/dashboard'));

Route::get('/login', fn () => view('auth.login'));
Route::get('/register', fn () => view('auth.register'));

Route::get('/dashboard', fn () => view('dashboard.index'));

Route::get('/shipments', fn () => view('shipments.index'));
Route::get('/shipments/create', fn () => view('shipments.create'));
Route::get('/shipments/{id}', fn ($id) => view('shipments.show'))->where('id', '[0-9]+');

Route::get('/tracking', fn () => view('tracking.index'));
Route::get('/exceptions', fn () => view('exceptions.index'));
Route::get('/carriers', fn () => view('carriers.index'));
Route::get('/users', fn () => view('users.index'));
Route::get('/reports', fn () => view('reports.index'));
Route::get('/notifications', fn () => view('notifications.index'));
Route::get('/audit-logs', fn () => view('audit-logs.index'));
Route::get('/weather', fn () => view('weather.index'));
Route::get('/currency', fn () => view('currency.index'));
Route::get('/news', function (\App\Services\NewsService $newsService) {
    $newsData = $newsService->getLatestNews('all', 30);
    return view('news.index', [
        'initialNews' => $newsData['news'] ?? [],
        'formattedDate' => $newsData['formatted_date'] ?? now('Asia/Jakarta')->isoFormat('dddd, D MMMM Y'),
        'serverTime' => $newsData['server_time'] ?? now('Asia/Jakarta')->toIso8601String(),
        'hasGnewsKey' => $newsData['has_gnews_key'] ?? false,
        'newsProvider' => $newsData['provider'] ?? 'Google News Live Feed',
    ]);
});
