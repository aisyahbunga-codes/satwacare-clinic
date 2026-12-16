<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lupa Password - SatwaCare Clinic</title>

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800 font-sans antialiased min-h-screen flex items-center justify-center p-4 sm:p-6">

    <div class="w-full max-w-md rounded-3xl shadow-xl bg-white border border-slate-200/80 p-8 sm:p-10 space-y-6">

        <div>
            <a href="{{ route('login') }}"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-teal-600 transition-colors mb-4">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Login</span>
            </a>

            <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center mb-4">
                <i class="bi bi-envelope-check text-2xl"></i>
            </div>

            <h1 class="font-heading text-2xl font-bold text-slate-900 tracking-tight">
                Lupa Password?
            </h1>
            <p class="text-sm text-slate-500 mt-1.5">
                Masukkan alamat email akun Anda untuk menerima tautan reset password.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-start gap-2.5">
                <i class="bi bi-check-circle-fill text-emerald-600 mt-0.5 shrink-0"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-700 flex items-start gap-2.5">
                <i class="bi bi-exclamation-circle-fill text-rose-500 mt-0.5 shrink-0"></i>
                <span>{{ $errors->first() }}</span>
            </div>
        @endif

        <form id="forgot-password-form" action="{{ route('password.email') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                    Email
                </label>
                <input type="email"
                       id="email"
                       name="email"
                       value="{{ old('email') }}"
                       placeholder="Masukkan email akun"
                       required
                       class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
            </div>

            <button type="submit"
                    id="btn-send-reset"
                    class="w-full bg-teal-600 hover:bg-teal-700 disabled:opacity-60 disabled:cursor-not-allowed text-white font-semibold text-sm py-3 px-4 rounded-xl shadow-sm transition-colors cursor-pointer">
                Kirim Tautan Reset Password
            </button>
        </form>

    </div>

    <script>
        (function () {
            const form = document.getElementById('forgot-password-form');
            const btn = document.getElementById('btn-send-reset');
            if (!form || !btn) return;
            form.addEventListener('submit', function () {
                btn.disabled = true;
                btn.textContent = 'Mengirim tautan...';
            });
        })();
    </script>

</body>

</html>
