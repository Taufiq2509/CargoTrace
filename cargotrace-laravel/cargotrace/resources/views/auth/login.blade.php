<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk — CargoTrace | Global Multi-Modal Logistics Tracking</title>
    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24' fill='%230284C7'><path d='M2 20a2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 1 2 1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1'/><path d='M4 17 2 11h20l-2 6'/><path d='M6 11V5a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6'/><path d='M10 8h4'/></svg>">
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
        .bg-login-custom {
            background-image: url('/images/login-bg.jpg?v={{ file_exists(public_path('images/login-bg.jpg')) ? filemtime(public_path('images/login-bg.jpg')) : 1 }}');
            background-size: cover;
            background-position: center center;
            background-repeat: no-repeat;
        }
    </style>
</head>
<body class="min-h-screen bg-slate-900 bg-login-custom text-slate-800 antialiased flex flex-col justify-center relative selection:bg-sky-500 selection:text-white">
    <!-- Left-to-right gradient scrim for crisp hero typography readability -->
    <div class="absolute inset-0 bg-gradient-to-b lg:bg-gradient-to-r from-[#061121]/85 via-[#07182E]/50 to-[#061121]/15 pointer-events-none"></div>

    <!-- Main Container -->
    <div class="relative z-10 w-full max-w-7xl mx-auto min-h-screen flex flex-col lg:flex-row items-center justify-center lg:justify-between px-5 sm:px-10 lg:px-14 py-10 gap-8 lg:gap-12">

        <!-- Left Hero Branding & Theme Title -->
        <div class="w-full lg:max-w-[580px] text-center lg:text-left space-y-5">
            <!-- Live Multi-Modal Badge -->
            <div class="inline-flex items-center gap-2 rounded-full bg-white/10 backdrop-blur-md border border-white/20 px-4 py-1.5 text-[11px] font-bold tracking-wider uppercase text-sky-300 shadow-lg">
                <span class="relative flex h-2 w-2">
                    <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"></span>
                    <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-400"></span>
                </span>
                <span>Multi-Modal Global Logistics Platform</span>
            </div>

            <!-- Main Title -->
            <h1 class="text-3xl sm:text-4xl xl:text-[46px] font-black tracking-tight text-white leading-[1.12] drop-shadow-md">
                Platform Pelacakan Kargo<br>
                <span class="bg-gradient-to-r from-sky-300 via-cyan-200 to-emerald-300 bg-clip-text text-transparent">
                    Global &amp; Multi-Moda
                </span>
            </h1>

            <!-- Description -->
            <p class="text-xs sm:text-sm xl:text-base text-slate-200/95 leading-relaxed max-w-xl mx-auto lg:mx-0 font-normal drop-shadow">
                Visibilitas pengiriman global <em class="not-italic font-semibold text-white">real-time</em> melalui jalur <strong class="text-sky-200">Laut, Udara, Darat, &amp; Multi-Moda</strong> yang terintegrasi dengan cuaca rute, kurs valas, berita maritim, dan analitik AI.
            </p>

            <!-- 3 Multi-Modal Mode Cards -->
            <div class="hidden sm:grid grid-cols-3 gap-3 pt-2 max-w-xl mx-auto lg:mx-0 text-left">
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-3 text-white shadow-lg">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">🚢</span>
                        <span class="text-xs font-bold text-sky-200">Ocean Freight</span>
                    </div>
                    <p class="text-[10px] text-slate-300 mt-1">Kapal Kontainer &amp; Ro-Ro</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-3 text-white shadow-lg">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">✈️</span>
                        <span class="text-xs font-bold text-purple-200">Air Cargo</span>
                    </div>
                    <p class="text-[10px] text-slate-300 mt-1">Pesawat Kargo Ekspres</p>
                </div>
                <div class="rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 p-3 text-white shadow-lg">
                    <div class="flex items-center gap-2">
                        <span class="text-lg">🚛</span>
                        <span class="text-xs font-bold text-amber-200">Highway Haul</span>
                    </div>
                    <p class="text-[10px] text-slate-300 mt-1">Armada Truk Darat JIT</p>
                </div>
            </div>

            <!-- Capability Strip -->
            <div class="hidden lg:flex flex-wrap items-center gap-x-5 gap-y-2 pt-1 text-[11px] font-medium text-slate-300">
                <span class="inline-flex items-center gap-1.5"><span class="text-emerald-400 font-bold">✓</span> Live World Tracking Map</span>
                <span class="inline-flex items-center gap-1.5"><span class="text-emerald-400 font-bold">✓</span> Telemetri Cuaca 38 Negara</span>
                <span class="inline-flex items-center gap-1.5"><span class="text-emerald-400 font-bold">✓</span> AI Copilot &amp; Prediksi ETA</span>
            </div>
        </div>
        
        <!-- Glassmorphism Login Card -->
        <div class="w-full max-w-[440px] shrink-0 rounded-[32px] border border-white/80 bg-white/92 backdrop-blur-xl p-7 sm:p-9 shadow-2xl shadow-sky-950/30 transition-all">
            
            <!-- Logo & Brand Header inside Card -->
            <div class="flex items-center gap-3">
                <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-tr from-[#0284C7] to-[#0092B3] text-white shadow-md shadow-sky-500/20 ring-2 ring-sky-400/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M2 20a2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 1 2 1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1 2.4 2.4 0 0 1 2-1 2.4 2.4 0 0 0 2 1 2.4 2.4 0 0 0 2-1"/>
                        <path d="M4 17 2 11h20l-2 6"/>
                        <path d="M6 11V5a1 1 0 0 1 1-1h10a1 1 0 0 1 1 1v6"/>
                        <path d="M10 8h4"/>
                    </svg>
                </span>
                <div>
                    <h2 class="text-xl sm:text-2xl font-black tracking-tight text-[#0B1727] leading-tight">CargoTrace</h2>
                    <p class="text-[11px] font-semibold text-sky-700">Global Shipment Visibility Platform</p>
                </div>
            </div>

            <!-- Greeting Headline -->
            <div class="mt-5 mb-5">
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Selamat Datang Kembali!</h2>
                <p class="text-xs font-medium text-slate-500 mt-1">Silakan masuk menggunakan kredensial akun Anda</p>
            </div>

            <!-- Alert Error Message -->
            <div id="login-error" class="hidden mb-4 rounded-2xl bg-rose-50 border border-rose-200/80 p-3.5 text-xs font-semibold text-rose-700 flex items-start gap-2.5 animate-in fade-in duration-200">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0 text-rose-600 mt-0.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                </svg>
                <span id="login-error-text">Email atau password yang Anda masukkan tidak sesuai.</span>
            </div>

            <!-- Login Form -->
            <form id="login-form" class="space-y-4">
                <!-- Email Field -->
                <div>
                    <label for="login-email" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        ALAMAT EMAIL
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <input type="email" id="login-email" name="email" required autocomplete="email" autofocus
                               value="sarah.johnson@cargotrace.test"
                               placeholder="sarah.johnson@cargotrace.test"
                               class="w-full rounded-2xl border border-slate-200 bg-[#F1F5F9]/70 pl-10 pr-4 py-2.5 text-xs sm:text-sm text-slate-900 font-medium placeholder-slate-400 focus:bg-white focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none transition-all">
                    </div>
                </div>

                <!-- Password Field -->
                <div>
                    <label for="login-password" class="block text-[11px] font-bold uppercase tracking-wider text-slate-600 mb-1.5">
                        KATA SANDI
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3.5 pointer-events-none text-slate-400">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <rect x="3" y="11" width="18" height="11" rx="2" ry="2"/>
                                <path d="M7 11V7a5 5 0 0 1 10 0v4"/>
                            </svg>
                        </span>
                        <input type="password" id="login-password" name="password" required autocomplete="current-password"
                               value="password"
                               placeholder="••••••••"
                               class="w-full rounded-2xl border border-slate-200 bg-[#F1F5F9]/70 pl-10 pr-11 py-2.5 text-xs sm:text-sm text-slate-900 font-medium placeholder-slate-400 focus:bg-white focus:border-[#0284C7] focus:ring-2 focus:ring-[#0284C7]/20 focus:outline-none transition-all">
                        
                        <!-- Toggle Password Visibility Button -->
                        <button type="button" id="toggle-password-btn"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 hover:text-slate-700 transition-colors cursor-pointer"
                                title="Lihat kata sandi">
                            <svg id="eye-icon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg id="eye-slash-icon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l18 18"/>
                            </svg>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between text-xs pt-1">
                    <label class="flex items-center gap-2 cursor-pointer select-none">
                        <input type="checkbox" id="remember-me" checked
                               class="h-4 w-4 rounded-md border-slate-300 text-[#0284C7] focus:ring-[#0284C7] focus:ring-offset-0 cursor-pointer accent-[#0284C7]">
                        <span class="font-medium text-slate-700 text-xs">Ingat saya</span>
                    </label>

                    <button type="button" onclick="showForgotPasswordAlert()"
                            class="font-semibold text-[#0284C7] hover:text-[#0369A1] hover:underline transition-colors text-xs">
                        Lupa kata sandi?
                    </button>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button type="submit" id="btn-submit"
                            class="w-full flex items-center justify-center gap-2 rounded-2xl bg-gradient-to-r from-[#0284C7] via-[#0077D4] to-[#0066CC] hover:from-[#0369A1] hover:to-[#005299] py-3 px-4 text-xs sm:text-sm font-bold text-white transition-all shadow-lg shadow-sky-500/25 hover:shadow-sky-500/40 active:scale-[0.99] cursor-pointer">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M15 3h4a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-4"/>
                            <polyline points="10 17 15 12 10 7"/>
                            <line x1="15" y1="12" x2="3" y2="12"/>
                        </svg>
                        <span id="btn-text">Masuk ke Dashboard ➔</span>
                        <svg id="btn-spinner" class="hidden animate-spin h-4 w-4 text-white ml-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                    </button>
                </div>
            </form>

            <!-- Divider: atau -->
            <div class="relative my-4 flex items-center justify-center">
                <div class="w-full border-t border-slate-200/80"></div>
                <span class="bg-white/95 px-3 text-[11px] text-slate-400 font-semibold tracking-wide uppercase">atau</span>
            </div>

            <!-- Register Link Footer -->
            <div class="text-center">
                <p class="text-xs text-slate-600">
                    Belum memiliki akun?
                    <a href="/register" class="font-bold text-[#0284C7] hover:text-[#0369A1] hover:underline transition-colors ml-1">
                        Daftar Akun Pelanggan Baru
                    </a>
                </p>
            </div>
        </div>
    </div>

    <!-- Script API & Interactivity -->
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

        // Remember Me Email LocalStorage Support
        const emailInput = document.getElementById('login-email');
        const rememberCheckbox = document.getElementById('remember-me');
        const savedEmail = localStorage.getItem('cargotrace_saved_email');
        if (savedEmail) {
            emailInput.value = savedEmail;
        }

        function showForgotPasswordAlert() {
            alert('Untuk keperluan demo UAS CargoTrace, silakan gunakan akun Admin (sarah.johnson@cargotrace.test), Operator (operator@cargotrace.test), atau Customer (taufiq.250180009@mhs.unimal.ac.id) dengan password: password');
        }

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
                btnText.textContent = 'Memverifikasi Kredensial...';
                btnSpinner.classList.remove('hidden');
                btnSubmit.classList.add('opacity-80', 'cursor-not-allowed');
            } else {
                btnText.textContent = 'Masuk ke Dashboard ➔';
                btnSpinner.classList.add('hidden');
                btnSubmit.classList.remove('opacity-80', 'cursor-not-allowed');
            }
        }

        loginForm.addEventListener('submit', async (e) => {
            e.preventDefault();
            errorEl.classList.add('hidden');

            const email = emailInput.value.trim();
            const password = passwordInput.value;

            if (!email || !password) {
                errorText.textContent = 'Silakan masukkan alamat email dan kata sandi Anda.';
                errorEl.classList.remove('hidden');
                return;
            }

            if (rememberCheckbox.checked) {
                localStorage.setItem('cargotrace_saved_email', email);
            } else {
                localStorage.removeItem('cargotrace_saved_email');
            }

            setLoading(true);

            try {
                const data = await CargoTraceApi.post('/login', { email, password });
                if (data && data.user && data.token) {
                    CargoTraceApi.setSession(data.user, data.token);
                    window.location.href = '/dashboard';
                    return;
                } else {
                    throw new Error('Respon login dari server tidak valid.');
                }
            } catch (err) {
                setLoading(false);
                let message = 'Email atau kata sandi yang Anda masukkan tidak sesuai.';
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
