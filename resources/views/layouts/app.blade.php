<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'SatwaCare Clinic - Sistem Rekam Medis' }}</title>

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

<body class="bg-slate-50 text-slate-800 font-sans antialiased">

    <div class="flex min-h-screen bg-slate-50">

        <!-- Backdrop Mobile Sidebar -->
        <div id="sidebar-backdrop"
             class="fixed inset-0 z-30 bg-slate-900/40 backdrop-blur-xs hidden lg:hidden print:hidden"></div>

        <!-- Sidebar Terang -->
        <aside id="app-sidebar"
               class="fixed inset-y-0 left-0 z-40 bg-white border-r border-slate-200 w-64 shrink-0 flex flex-col transform -translate-x-full transition-transform duration-200 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:self-start lg:translate-x-0 print:hidden">

            <!-- Logo Klinik -->
            <div class="px-5 py-5 border-b border-slate-100 flex items-center justify-between shrink-0">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-teal-50 border border-teal-100 flex items-center justify-center shrink-0 relative">
                        <i class="bi bi-heart-pulse-fill text-teal-600 text-xl"></i>
                        <span class="absolute -top-1 -right-1 w-3.5 h-3.5 rounded-full bg-amber-500 border-2 border-white"></span>
                    </div>
                    <div class="min-w-0">
                        <div class="font-heading font-bold text-slate-900 text-sm leading-tight truncate">
                            SatwaCare Clinic
                        </div>
                        <div class="text-xs text-slate-500 mt-0.5">
                            Sistem Rekam Medis
                        </div>
                    </div>
                </div>

                <button type="button"
                        id="btn-close-sidebar"
                        class="lg:hidden p-1.5 rounded-lg text-slate-500 hover:bg-slate-100 hover:text-slate-700"
                        aria-label="Tutup menu">
                    <i class="bi bi-x-lg text-base"></i>
                </button>
            </div>

            <!-- Navigasi per Role -->
            <nav class="flex-1 overflow-y-auto px-3 py-5" aria-label="Menu Utama">
                    <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-400">
                        Menu Utama
                    </p>

                    <ul class="space-y-1">
                        @if (auth()->check() && auth()->user()->role === 'admin')
                            <!-- SIDEBAR ADMIN -->
                            <li>
                                <a href="/admin"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('admin') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-grid-1x2{{ request()->is('admin') ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <li>
                                <a href="/admin/pemilik"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('admin/pemilik*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-people{{ request()->is('admin/pemilik*') ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Pemilik</span>
                                </a>
                            </li>

                            <li>
                                <a href="/admin/pasien"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('admin/pasien*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-heart-pulse{{ request()->is('admin/pasien*') ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Pasien</span>
                                </a>
                            </li>

                            <li>
                                <a href="/admin/kunjungan"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('admin/kunjungan*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-calendar2-check{{ request()->is('admin/kunjungan*') ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Kunjungan</span>
                                </a>
                            </li>

                            <li>
                                <a href="/admin/invoice"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('admin/invoice*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-receipt{{ request()->is('admin/invoice*') ? ' text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Invoice</span>
                                </a>
                            </li>

                            <li>
                                <a href="/admin/layanan"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('admin/layanan*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-bandaid{{ request()->is('admin/layanan*') ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Layanan</span>
                                </a>
                            </li>

                        @elseif (auth()->check() && auth()->user()->role === 'dokter')
                            <!-- SIDEBAR DOKTER -->
                            <li>
                                <a href="/dokter"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('dokter') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-grid-1x2{{ request()->is('dokter') ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <li>
                                <a href="/dokter/kunjungan"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('dokter/kunjungan*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-calendar2-check{{ request()->is('dokter/kunjungan*') ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Kunjungan</span>
                                </a>
                            </li>

                            <li>
                                <a href="/dokter/rekam-medis"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ (request()->is('dokter/rekam-medis*') || request()->is('dokter/pasien*')) ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-clipboard2-pulse{{ (request()->is('dokter/rekam-medis*') || request()->is('dokter/pasien*')) ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Rekam Medis</span>
                                </a>
                            </li>

                        @elseif (auth()->check() && auth()->user()->role === 'owner')
                            <!-- SIDEBAR OWNER -->
                            <li>
                                <a href="/owner"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('owner') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-grid-1x2{{ request()->is('owner') ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Dashboard</span>
                                </a>
                            </li>

                            <li>
                                <a href="/owner/laporan-keuangan"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('owner/laporan-keuangan*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-graph-up-arrow{{ request()->is('owner/laporan-keuangan*') ? ' text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Laporan Keuangan</span>
                                </a>
                            </li>

                            <li>
                                <a href="/owner/akun"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('owner/akun*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-person-gear{{ request()->is('owner/akun*') ? ' text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Manajemen Karyawan</span>
                                </a>
                            </li>
                        @endif

                        @if (auth()->check())
                            <li>
                                <a href="{{ route('pengaturan.index') }}"
                                   class="flex items-center gap-3 px-3.5 py-2.5 rounded-xl text-sm transition-colors {{ request()->is('pengaturan*') ? 'bg-teal-50 text-teal-700 font-semibold' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900 font-medium' }}">
                                    <i class="bi bi-gear{{ request()->is('pengaturan*') ? '-fill text-teal-600' : ' text-slate-400' }} text-base"></i>
                                    <span>Pengaturan</span>
                                </a>
                            </li>
                        @endif
                    </ul>
                </nav>

        </aside>

        <!-- Area Konten Utama -->
        <div class="flex-1 flex flex-col min-w-0">

            @php
                $userName = auth()->check() ? auth()->user()->name : 'Tamu';
                $userEmail = auth()->check() ? auth()->user()->email : '-';
                $userRole = auth()->check() ? ucfirst(auth()->user()->role) : 'Pengguna';
                $userFotoUrl = auth()->check() ? auth()->user()->foto_url : null;
                $nameParts = preg_split('/\s+/', trim($userName));
                $initials = '';
                foreach ($nameParts as $part) {
                    if ($part !== '') {
                        $initials .= mb_strtoupper(mb_substr($part, 0, 1));
                    }
                    if (mb_strlen($initials) >= 2) {
                        break;
                    }
                }
                if ($initials === '') {
                    $initials = 'U';
                }
            @endphp

            <!-- Top Header Bar -->
            <header class="sticky top-0 z-20 bg-white/80 backdrop-blur-md border-b border-slate-200 px-4 sm:px-8 py-4 flex items-center justify-between print:hidden">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            id="btn-open-sidebar"
                            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-slate-200 bg-white text-slate-600 hover:bg-slate-50"
                            aria-label="Buka menu">
                        <i class="bi bi-list text-xl"></i>
                    </button>

                    <div class="min-w-0">
                        <p class="text-sm font-semibold text-slate-800 truncate">
                            Halo, {{ $userName }}
                        </p>
                        <p class="text-xs text-slate-500 flex items-center gap-1.5">
                            <i class="bi bi-calendar3 text-teal-600"></i>
                            <span>{{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}</span>
                        </p>
                    </div>
                </div>

                <div class="flex items-center gap-3 shrink-0">
                    <span class="hidden sm:inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-teal-50 text-teal-700 border border-teal-200/70"
                          title="{{ auth()->user()->name ?? 'Tamu' }}">
                        <span class="w-1.5 h-1.5 rounded-full bg-teal-500 shrink-0"></span>
                        <span class="max-w-[200px] truncate">{{ auth()->user()->name ?? 'Tamu' }}</span>
                    </span>

                    <!-- Profile Avatar & Dropdown -->
                    <div id="profile-dropdown-wrapper" class="relative">
                        <button type="button"
                                id="btn-profile-menu"
                                aria-expanded="false"
                                aria-haspopup="true"
                                title="{{ $userName }}"
                                class="w-10 h-10 rounded-full bg-teal-600 hover:bg-teal-700 text-white font-heading font-bold text-sm flex items-center justify-center shadow-xs ring-2 ring-teal-50 hover:ring-teal-100 focus:outline-none focus:ring-4 focus:ring-teal-500/25 transition-all cursor-pointer overflow-hidden">
                            @if ($userFotoUrl)
                                <img src="{{ $userFotoUrl }}"
                                     alt="{{ $userName }}"
                                     class="w-full h-full object-cover">
                            @else
                                {{ $initials }}
                            @endif
                        </button>

                        <div id="profile-dropdown-menu"
                             role="menu"
                             aria-labelledby="btn-profile-menu"
                             class="absolute right-0 mt-2.5 w-64 rounded-2xl bg-white border border-slate-200/80 shadow-lg py-2 z-50 origin-top-right opacity-0 scale-95 pointer-events-none transition-all duration-150 ease-out">

                            <!-- Header Informasi Akun -->
                            <div class="px-4 py-3 flex items-center gap-3">
                                <div class="w-10 h-10 rounded-full bg-teal-600 text-white font-heading font-bold text-sm flex items-center justify-center shrink-0 overflow-hidden">
                                    @if ($userFotoUrl)
                                        <img src="{{ $userFotoUrl }}"
                                             alt="{{ $userName }}"
                                             class="w-full h-full object-cover">
                                    @else
                                        {{ $initials }}
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-slate-900 truncate">
                                        {{ $userName }}
                                    </p>
                                    <p class="text-xs text-slate-500 truncate mt-0.5">
                                        {{ $userEmail }}
                                    </p>
                                </div>
                            </div>

                            <!-- Garis Pemisah Tipis -->
                            <div class="border-t border-slate-100 my-1"></div>

                            <!-- Tombol Logout -->
                            @if (auth()->check())
                                <div class="px-2 pt-1">
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit"
                                                role="menuitem"
                                                class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium text-rose-600 hover:bg-rose-50 transition-colors cursor-pointer">
                                            <i class="bi bi-box-arrow-right text-base"></i>
                                            <span>Logout</span>
                                        </button>
                                    </form>
                                </div>
                            @else
                                <div class="px-2 pt-1">
                                    <a href="/login"
                                       role="menuitem"
                                       class="w-full flex items-center gap-2.5 px-3 py-2 rounded-xl text-sm font-medium text-teal-600 hover:bg-teal-50 transition-colors">
                                        <i class="bi bi-box-arrow-in-right text-base"></i>
                                        <span>Login</span>
                                    </a>
                                </div>
                            @endif

                        </div>
                    </div>
                </div>
            </header>

            <!-- Konten -->
            <main class="flex-1 p-4 sm:p-8 print:p-0">
                @yield('content')
            </main>

        </div>

    </div>

    <script>
        (function () {
            const sidebar = document.getElementById('app-sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const btnOpen = document.getElementById('btn-open-sidebar');
            const btnClose = document.getElementById('btn-close-sidebar');

            if (!sidebar || !backdrop) return;

            const openSidebar = () => {
                sidebar.classList.remove('-translate-x-full');
                backdrop.classList.remove('hidden');
            };

            const closeSidebar = () => {
                sidebar.classList.add('-translate-x-full');
                backdrop.classList.add('hidden');
            };

            if (btnOpen) btnOpen.addEventListener('click', openSidebar);
            if (btnClose) btnClose.addEventListener('click', closeSidebar);
            backdrop.addEventListener('click', closeSidebar);
        })();

        (function () {
            const wrapper = document.getElementById('profile-dropdown-wrapper');
            const button = document.getElementById('btn-profile-menu');
            const menu = document.getElementById('profile-dropdown-menu');

            if (!wrapper || !button || !menu) return;

            let isOpen = false;

            const openMenu = () => {
                isOpen = true;
                button.setAttribute('aria-expanded', 'true');
                menu.classList.remove('opacity-0', 'scale-95', 'pointer-events-none');
                menu.classList.add('opacity-100', 'scale-100');
            };

            const closeMenu = () => {
                if (!isOpen) return;
                isOpen = false;
                button.setAttribute('aria-expanded', 'false');
                menu.classList.add('opacity-0', 'scale-95', 'pointer-events-none');
                menu.classList.remove('opacity-100', 'scale-100');
            };

            button.addEventListener('click', function (e) {
                e.stopPropagation();
                if (isOpen) {
                    closeMenu();
                } else {
                    openMenu();
                }
            });

            document.addEventListener('click', function (e) {
                if (isOpen && !wrapper.contains(e.target)) {
                    closeMenu();
                }
            });

            document.addEventListener('keydown', function (e) {
                if (e.key === 'Escape') {
                    closeMenu();
                }
            });
        })();
    </script>

    @stack('scripts')

</body>

</html>
