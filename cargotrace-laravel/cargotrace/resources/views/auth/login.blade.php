<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — CargoTrace Global Shipment Visibility</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>body { font-family: 'Inter', sans-serif; }</style>
</head>
<body class="flex min-h-screen items-center justify-center bg-gradient-to-br from-[#0F1E36] via-[#103E5C] to-[#0A192F] p-4 text-slate-800 antialiased">
    <div class="w-full max-w-md rounded-3xl border border-white/10 bg-white/95 p-8 shadow-2xl backdrop-blur-md">
        <!-- Logo & Header -->
        <div class="mb-6 flex items-center gap-3.5">
            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#0F1E36] to-[#0284C7] text-white shadow-md ring-2 ring-sky-500/30">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 20a2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 1 2 1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1"/>
                    <path d="M4 17 2 11h20l-2 6"/>
                    <path d="M6 11V5a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/>
                    <path d="M10 8h4"/>
                </svg>
            </span>
            <div>
                <h1 class="text-xl font-black tracking-tight text-slate-900 leading-tight">CargoTrace</h1>
                <p class="text-xs font-medium text-slate-500">Global Shipment Visibility Platform</p>
            </div>
        </div>

        <div class="mb-5">
            <h2 class="text-lg font-bold text-slate-900">Selamat Datang Kembali</h2>
            <p class="text-xs text-slate-500 mt-0.5">Silakan masuk menggunakan kredensial akun Anda</p>
        </div>

        <!-- Alert Error Message -->
        <div id="login-error" class="hidden mb-4 rounded-xl bg-rose-50 border border-rose-200 p-3.5 text-xs font-semibold text-rose-700 flex items-start gap-2.5 animate-in fade-in">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
            </svg>
            <span id="login-error-text">Email atau password yang Anda masukkan tidak sesuai.</span>
        </div>

        <!-- Form Login -->
        <form id="login-form" class="space-y-4">
            <!-- Email Field -->
            <div>
                <label for="login-email" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Alamat Email
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/>
                            <polyline points="22,6 12,13 2,6"/>
                        </svg>
                    </span>
                    <input type="email" id="login-email" name="email" required autocomplete="email" autofocus
                           placeholder="nama@perusahaan.com"
                           class="w-full rounded-xl border border-slate-300 bg-white pl-10 pr-4 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none transition-all">
                </div>
            </div>

            <!-- Password Field -->
            <div>
                <label for="login-password" class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    Kata Sandi
                </label>
                <div class="relative">
                    <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                            <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                        </svg>
                    </span>
                    <input type="password" id="login-password" name="password" required autocomplete="current-password"
                           placeholder="Masukkan kata sandi Anda"
                           class="w-full rounded-xl border border-slate-300 bg-white pl-10 pr-10 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none transition-all">
                    <button type="button" id="toggle-password-btn" class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-600 focus:outline-none cursor-pointer">
                        <!-- Eye Icon (hidden by default) -->
                        <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/>
                        </svg>
                        <!-- Eye Slash Icon (visible by default) -->
                        <svg id="eye-slash-icon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-2">
                <button type="submit" id="btn-submit"
                        class="w-full flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#0F1E36] to-[#103E5C] hover:from-[#162A4D] hover:to-[#174F75] py-2.5 px-4 text-sm font-bold text-white transition-all shadow-md hover:shadow-lg active:scale-[0.99] cursor-pointer">
                    <span id="btn-text">Masuk ke Dashboard</span>
                    <svg id="btn-spinner" class="hidden animate-spin h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                </button>
            </div>
        </form>

        <!-- Register Link Footer -->
        <div class="mt-6 border-t border-slate-100 pt-4 text-center">
            <p class="text-xs text-slate-500">
                Belum memiliki akun?
                <a href="/register" class="font-bold text-[#0284C7] hover:text-[#0369A1] hover:underline transition-colors ml-1">
                    Daftar Akun Pelanggan Baru
                </a>
            </p>
        </div>
    </div>

    <script src="/js/api.js"></script>
    <script>
        // Password Visibility Toggle
        const passwordInput = document.getElementById('login-password');
        const toggleBtn = document.getElementById('toggle-password-btn');
        const eyeIcon = document.getElementById('eye-icon');
        const eyeSlashIcon = document.getElementById('eye-slash-icon');

        toggleBtn.addEventListener('click', () => {
            const isPassword = passwordInput.getAttribute('type') === 'password';
            passwordInput.setAttribute('type', isPassword ? 'text' : 'password');
            eyeIcon.classList.toggle('hidden', isPassword);
            eyeSlashIcon.classList.toggle('hidden', !isPassword);
        });

        // Form Submit Handler
        const loginForm = document.getElementById('login-form');
        const errorEl = document.getElementById('login-error');
        const errorText = document.getElementById('login-error-text');
        const btnSubmit = document.getElementById('btn-submit');
        const btnText = document.getElementById('btn-text');
        const btnSpinner = document.getElementById('btn-spinner');

        function setLoading(isLoading) {
            btnSubmit.disabled = isLoading;
            if (isLoading) {
                btnText.textContent = 'Memverifikasi...';
                btnSpinner.classList.remove('hidden');
                btnSubmit.classList.add('opacity-75', 'cursor-not-allowed');
            } else {
                btnText.textContent = 'Masuk ke Dashboard';
                btnSpinner.classList.add('hidden');
                btnSubmit.classList.remove('opacity-75', 'cursor-not-allowed');
            }
        }

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorEl.classList.add('hidden');

            const email = document.getElementById('login-email').value.trim();
            const password = document.getElementById('login-password').value;

            if (!email || !password) {
                errorText.textContent = 'Silakan isi alamat email dan kata sandi Anda.';
                errorEl.classList.remove('hidden');
                return;
            }

            setLoading(true);

            try {
                const data = await CargoTraceApi.post('/login', { email, password });
                if (data && data.user && data.token) {
                    CargoTraceApi.setSession(data.user, data.token);
                    window.location.href = '/dashboard';
                    return;
                } else {
                    throw new Error('Respon login tidak valid.');
                }
            } catch (err) {
                setLoading(false);
                let message = 'Email atau kata sandi yang Anda masukkan salah.';
                if (err && err.errors && err.errors.email) {
                    message = err.errors.email[0];
                } else if (err && err.message) {
                    message = err.message;
                }
                errorText.textContent = message;
                errorEl.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
