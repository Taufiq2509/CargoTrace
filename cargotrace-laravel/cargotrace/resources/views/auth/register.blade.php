<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Akun Pelanggan — CargoTrace</title>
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
            <h2 class="text-lg font-bold text-slate-900">Pendaftaran Akun Baru</h2>
            <p class="text-xs text-slate-500 mt-0.5">Daftarkan akun pelanggan untuk memantau status pengiriman kargo Anda</p>
        </div>

        <!-- Alert Error Message -->
        <ul id="register-errors" class="hidden mb-4 rounded-xl bg-rose-50 border border-rose-200 p-3.5 text-xs font-semibold text-rose-700 list-disc list-inside space-y-1"></ul>

        <!-- Form Register -->
        <form id="register-form" class="space-y-3.5">
            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Nama Lengkap / Perusahaan</label>
                <input type="text" name="name" required placeholder="Contoh: PT Global Industri Logistik"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Alamat Email</label>
                <input type="email" name="email" required placeholder="nama@perusahaan.com"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Kata Sandi (Min. 8 Karakter)</label>
                <input type="password" name="password" required minlength="8" placeholder="••••••••"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none transition-all">
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1">Konfirmasi Kata Sandi</label>
                <input type="password" name="password_confirmation" required minlength="8" placeholder="••••••••"
                       class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2.5 text-sm text-slate-900 placeholder-slate-400 focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none transition-all">
            </div>

            <div class="pt-2">
                <button type="submit" id="reg-btn"
                        class="w-full flex items-center justify-center gap-2 rounded-xl bg-gradient-to-r from-[#0F1E36] to-[#103E5C] hover:from-[#162A4D] hover:to-[#174F75] py-2.5 px-4 text-sm font-bold text-white transition-all shadow-md hover:shadow-lg active:scale-[0.99] cursor-pointer">
                    <span id="reg-btn-text">Daftar Akun Pelanggan</span>
                </button>
            </div>
        </form>

        <!-- Login Link Footer -->
        <div class="mt-6 border-t border-slate-100 pt-4 text-center">
            <p class="text-xs text-slate-500">
                Sudah memiliki akun?
                <a href="/login" class="font-bold text-[#0284C7] hover:text-[#0369A1] hover:underline transition-colors ml-1">
                    Masuk Sekarang
                </a>
            </p>
        </div>
    </div>

    <script src="/js/api.js"></script>
    <script>
        document.getElementById('register-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const errorsEl = document.getElementById('register-errors');
            const regBtn = document.getElementById('reg-btn');
            const regBtnText = document.getElementById('reg-btn-text');

            errorsEl.classList.add('hidden');
            errorsEl.innerHTML = '';

            regBtn.disabled = true;
            regBtnText.textContent = 'Mendaftarkan akun...';

            const form = new FormData(e.target);
            try {
                const data = await CargoTraceApi.post('/register', Object.fromEntries(form));
                if (data && data.user && data.token) {
                    CargoTraceApi.setSession(data.user, data.token);
                    window.location.href = '/dashboard';
                }
            } catch (err) {
                regBtn.disabled = false;
                regBtnText.textContent = 'Daftar Akun Pelanggan';

                const messages = Object.values(err.errors || {}).flat();
                errorsEl.innerHTML = (messages.length ? messages : [err.message || 'Pendaftaran gagal.']).map(m => `<li>${m}</li>`).join('');
                errorsEl.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
