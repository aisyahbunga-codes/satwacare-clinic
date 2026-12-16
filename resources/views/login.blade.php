<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SatwaCare Clinic</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <!-- Google Fonts: Plus Jakarta Sans & Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">

    <!-- Bootstrap Icons CDN (Ikon saja) -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-5xl rounded-3xl shadow-xl overflow-hidden bg-white border border-slate-200/80 grid grid-cols-1 lg:grid-cols-2">

        <!-- Kolom Kiri: Form Login -->
        <div class="p-8 sm:p-12 flex flex-col justify-center">

            <div class="mb-8">
                <div class="inline-flex items-center gap-2.5 px-3 py-1.5 rounded-full bg-teal-50 border border-teal-100 text-teal-700 text-xs font-semibold mb-4">
                    <i class="bi bi-heart-pulse-fill text-teal-600"></i>
                    <span>Sistem Informasi Rekam Medis</span>
                </div>

                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Selamat Datang Kembali
                </h1>
                <p class="text-sm text-slate-500 mt-1.5">
                    Silakan masuk menggunakan akun klinik Anda untuk melanjutkan.
                </p>
            </div>

            @if (session('status'))
                <div class="mb-6 rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-start gap-2.5">
                    <i class="bi bi-check-circle-fill text-emerald-600 mt-0.5 shrink-0"></i>
                    <span>{{ session('status') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700 flex items-start gap-2.5">
                    <i class="bi bi-exclamation-circle-fill text-rose-500 mt-0.5 shrink-0"></i>
                    <span>{{ $errors->first() }}</span>
                </div>
            @endif

            <form action="/login" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Email
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                            <i class="bi bi-envelope"></i>
                        </span>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email') }}"
                               placeholder="Masukkan email"
                               required
                               class="w-full pl-10 pr-4 py-2.5 text-sm rounded-xl border border-slate-300 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                    </div>
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-sm font-medium text-slate-700">
                            Password
                        </label>
                        <a href="{{ route('password.request') }}"
                           class="text-xs font-semibold text-teal-600 hover:text-teal-700 transition-colors">
                            Lupa password?
                        </a>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-slate-400 pointer-events-none">
                            <i class="bi bi-lock"></i>
                        </span>
                        <input type="password"
                               id="password"
                               name="password"
                               placeholder="Masukkan password"
                               required
                               class="w-full pl-10 pr-11 py-2.5 text-sm rounded-xl border border-slate-300 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                        <button type="button"
                                id="toggle-login-password"
                                class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600 cursor-pointer"
                                aria-label="Tampilkan password">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                <button type="submit"
                        class="w-full bg-teal-600 hover:bg-teal-700 text-white font-semibold text-sm py-3 px-4 rounded-xl shadow-sm transition-colors flex items-center justify-center gap-2 cursor-pointer">
                    <span>Masuk ke Sistem</span>
                    <i class="bi bi-arrow-right"></i>
                </button>
            </form>

            <p class="text-xs text-slate-400 mt-8">
                &copy; {{ date('Y') }} SatwaCare Clinic. Klinik Dokter Hewan.
            </p>
        </div>

        <!-- Kolom Kanan: Panel Visual Klinik -->
        <div class="bg-gradient-to-br from-teal-600 to-emerald-700 p-8 sm:p-12 text-white flex flex-col justify-between relative overflow-hidden">
            <div class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-white/10 blur-2xl pointer-events-none"></div>
            <div class="absolute -bottom-24 -left-16 w-72 h-72 rounded-full bg-amber-400/15 blur-2xl pointer-events-none"></div>

            <div class="relative z-10">
                <div class="w-14 h-14 rounded-2xl bg-white/15 backdrop-blur-sm border border-white/20 flex items-center justify-center mb-6">
                    <i class="bi bi-hospital text-3xl text-amber-300"></i>
                </div>

                <h2 class="font-heading text-2xl sm:text-3xl font-bold leading-snug">
                    SatwaCare Clinic
                </h2>
                <p class="text-teal-100 text-sm mt-3 leading-relaxed max-w-sm">
                    Platform terpadu untuk pencatatan pasien hewan, rekam medis pemeriksaan dokter, tagihan invoice, hingga laporan keuangan klinik.
                </p>
            </div>

            <div class="relative z-10 mt-10 space-y-3">
                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-3.5">
                    <div class="w-9 h-9 rounded-xl bg-amber-400/20 text-amber-300 flex items-center justify-center shrink-0">
                        <i class="bi bi-clipboard2-pulse"></i>
                    </div>
                    <div>
                        <div class="text-sm font-semibold">Rekam Medis Terstruktur</div>
                        <div class="text-xs text-teal-100">Riwayat kesehatan &amp; tindakan tersimpan rapi.</div>
                    </div>
                </div>

                <div class="flex items-center gap-3 bg-white/10 backdrop-blur-xs border border-white/15 rounded-2xl p-3.5">
                    <div class="w-9 h-9 rounded-xl bg-white/15 text-teal-100 flex items-center justify-center shrink-0">
                        <i class="bi bi-receipt"></i>
                    </div>
                    <div>
                        <div class="text-sm font-semibold">Penagihan &amp; Laporan Akurat</div>
                        <div class="text-xs text-teal-100">Pantau invoice dan pendapatan secara real-time.</div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <script>
        (function () {
            const btn = document.getElementById('toggle-login-password');
            const input = document.getElementById('password');
            if (!btn || !input) return;

            btn.addEventListener('click', function () {
                const icon = btn.querySelector('i');
                if (input.type === 'password') {
                    input.type = 'text';
                    icon.classList.replace('bi-eye', 'bi-eye-slash');
                    btn.setAttribute('aria-label', 'Sembunyikan password');
                } else {
                    input.type = 'password';
                    icon.classList.replace('bi-eye-slash', 'bi-eye');
                    btn.setAttribute('aria-label', 'Tampilkan password');
                }
            });
        })();
    </script>

</body>

</html>
