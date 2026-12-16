@extends('layouts.app')

@section('content')

    <style>
        .print-header {
            display: none;
        }

        @media print {
            @page {
                size: A4 portrait;
                margin: 15mm;
            }

            /* Sembunyikan semua elemen halaman */
            body * {
                visibility: hidden !important;
            }

            /* Tampilkan hanya area laporan */
            #area-laporan,
            #area-laporan * {
                visibility: visible !important;
            }

            /* Posisikan laporan memenuhi halaman cetak */
            #area-laporan {
                position: absolute !important;
                left: 0 !important;
                top: 0 !important;
                width: 100% !important;
                margin: 0 !important;
                padding: 0 !important;
                background: white !important;
            }

            /* Sembunyikan tombol dan filter */
            #area-laporan .no-print {
                display: none !important;
            }

            #area-laporan .print-header {
                display: block !important;
            }

            #area-laporan .print-card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
                break-inside: avoid;
            }

            #area-laporan .print-table-wrap {
                overflow: visible !important;
            }

            #area-laporan table {
                width: 100% !important;
                font-size: 10px !important;
                border-collapse: collapse !important;
            }

            #area-laporan th,
            #area-laporan td {
                border: 1px solid #ccc !important;
                padding: 6px !important;
            }

            #area-laporan .print-summary-grid {
                display: grid !important;
                grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
                gap: 12px !important;
            }

            #area-laporan h1 {
                font-size: 22px !important;
            }

            body {
                background: white !important;
                margin: 0 !important;
                padding: 0 !important;
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>

    @php
        $namaBulanList = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];
        $namaBulanAktif = $namaBulanList[(int) $bulan] ?? '-';
    @endphp

    <div id="area-laporan" class="space-y-6">

        {{-- Judul halaman --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        Laporan Keuangan
                    </h1>

                    @if ($sudahDitutup)
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                            Sudah Tutup Buku
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Periode Berjalan
                        </span>
                    @endif
                </div>

                <p class="text-sm text-slate-500 mt-1">
                    Ringkasan pendapatan, penggajian, pengeluaran operasional, dan laba bersih bulanan.
                </p>
            </div>

            <div class="no-print flex flex-wrap items-center gap-2.5">
                @if (! $sudahDitutup)
                    <form action="/owner/laporan-keuangan/tutup-buku"
                          method="POST"
                          onsubmit="return confirm('Tutup buku untuk periode {{ $namaBulanAktif }} {{ $tahun }}? Setelah ditutup, data periode ini terkunci.')">
                        @csrf
                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                        <input type="hidden" name="tahun" value="{{ $tahun }}">
                        <button type="submit"
                                class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-colors cursor-pointer">
                            <i class="bi bi-lock"></i>
                            <span>Tutup Buku Periode Ini</span>
                        </button>
                    </form>
                @endif

                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-2 bg-rose-600 hover:bg-rose-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-colors cursor-pointer">
                    <i class="bi bi-printer"></i>
                    <span>Cetak Laporan</span>
                </button>
            </div>
        </div>

        {{-- Alert Session & Validation --}}
        @if (session('error'))
            <div data-alert
                 class="no-print rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button"
                        onclick="this.closest('[data-alert]').remove()"
                        class="text-rose-600 hover:text-rose-800 p-1 rounded-lg cursor-pointer"
                        aria-label="Tutup">
                    <i class="bi bi-x-lg text-xs"></i>
                </button>
            </div>
        @endif

        @if (session('success'))
            <div data-alert
                 class="no-print rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <i class="bi bi-check-circle-fill text-emerald-600"></i>
                    <span>{{ session('success') }}</span>
                </div>
                <button type="button"
                        onclick="this.closest('[data-alert]').remove()"
                        class="text-emerald-600 hover:text-emerald-800 p-1 rounded-lg cursor-pointer"
                        aria-label="Tutup">
                    <i class="bi bi-x-lg text-xs"></i>
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div data-alert
                 class="no-print rounded-xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm text-rose-800">
                <div class="flex items-center justify-between gap-3">
                    <div class="font-semibold flex items-center gap-2">
                        <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
                        <span>Periksa kembali input Anda:</span>
                    </div>
                    <button type="button"
                            onclick="this.closest('[data-alert]').remove()"
                            class="text-rose-600 hover:text-rose-800 p-1 rounded-lg cursor-pointer"
                            aria-label="Tutup">
                        <i class="bi bi-x-lg text-xs"></i>
                    </button>
                </div>
                <ul class="list-disc list-inside mt-2 space-y-0.5 text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- Header khusus cetak --}}
        <div class="print-header mb-4">
            <h2 class="font-heading text-xl font-bold text-center text-slate-900">LAPORAN KEUANGAN</h2>
            <p class="text-center text-sm text-slate-700 mt-1">Klinik Hewan SatwaCare Clinic</p>
            <p class="text-center text-xs text-slate-600 mt-1">
                Periode: {{ $namaBulanAktif }} {{ $tahun }}
                ({{ $tanggalMulai->format('d/m/Y') }} – {{ $tanggalAkhir->format('d/m/Y') }})
            </p>
            <hr class="border-slate-300 mt-3">
        </div>

        {{-- Filter Bulan & Tahun --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 no-print">
            <form action="/owner/laporan-keuangan"
                  method="GET"
                  class="flex flex-wrap items-end gap-4">

                <div class="w-full sm:w-52">
                    <label for="bulan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Bulan
                    </label>

                    <select name="bulan"
                            id="bulan"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                        @foreach ($namaBulanList as $angkaBulan => $namaBulan)
                            <option value="{{ $angkaBulan }}" {{ (int) $bulan === $angkaBulan ? 'selected' : '' }}>
                                {{ $namaBulan }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="w-full sm:w-40">
                    <label for="tahun" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Tahun
                    </label>

                    <select name="tahun"
                            id="tahun"
                            class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                        @for ($i = now()->year; $i >= now()->year - 5; $i--)
                            <option value="{{ $i }}" {{ (int) $tahun === $i ? 'selected' : '' }}>
                                {{ $i }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                        Tampilkan Laporan
                    </button>
                </div>

            </form>
        </div>

        <p class="text-xs font-medium text-slate-500 flex items-center gap-1.5">
            <i class="bi bi-calendar-range text-teal-600"></i>
            <span>
                Periode: {{ $namaBulanAktif }} {{ $tahun }} ({{ $tanggalMulai->format('d/m/Y') }} – {{ $tanggalAkhir->format('d/m/Y') }})
            </span>
        </p>

        {{-- Ringkasan Utama --}}
        <div class="print-summary-grid grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

            <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0 no-print">
                    <i class="bi bi-wallet2 text-2xl"></i>
                </div>
                <div>
                    <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Total Pendapatan
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-emerald-600 mt-1">
                        Rp {{ number_format((float) $totalPendapatan, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        {{ $jumlahTransaksi }} transaksi invoice lunas
                    </p>
                </div>
            </div>

            <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0 no-print">
                    <i class="bi bi-heart-pulse text-2xl"></i>
                </div>
                <div>
                    <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Total Gaji Dokter
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-slate-800 mt-1">
                        Rp {{ number_format((float) $totalGajiDokter, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Otomatis Rp 20.000 / pasien yang diperiksa
                    </p>
                </div>
            </div>

            <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center shrink-0 no-print">
                    <i class="bi bi-person-badge text-2xl"></i>
                </div>
                <div>
                    <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Total Gaji Admin
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-slate-800 mt-1">
                        Rp {{ number_format((float) $totalGajiAdmin, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Gaji bulanan staf administrasi
                    </p>
                </div>
            </div>

            <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0 no-print">
                    <i class="bi bi-cash-stack text-2xl"></i>
                </div>
                <div>
                    <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Pengeluaran Operasional
                    </div>
                    <h3 class="font-heading text-2xl font-bold text-rose-600 mt-1">
                        Rp {{ number_format((float) $totalPengeluaranOperasional, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Total biaya operasional klinik
                    </p>
                </div>
            </div>

            <div class="print-card bg-white rounded-2xl border border-teal-200/80 shadow-sm p-6 flex items-center gap-4 md:col-span-2 lg:col-span-2">
                <div class="w-12 h-12 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0 no-print">
                    <i class="bi bi-graph-up-arrow text-2xl"></i>
                </div>
                <div>
                    <div class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Pendapatan Bersih
                    </div>
                    <h3 class="font-heading text-3xl font-bold {{ $pendapatanBersih >= 0 ? 'text-teal-700' : 'text-rose-600' }} mt-1">
                        Rp {{ number_format((float) $pendapatanBersih, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Pendapatan dikurangi gaji dokter, gaji admin, dan pengeluaran operasional
                    </p>
                </div>
            </div>

        </div>

        {{-- Rincian Gaji Dokter & Input Gaji Admin --}}
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Gaji Dokter (Otomatis 20k/pasien) --}}
            <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h2 class="font-heading text-lg font-bold text-slate-900">
                            Rincian Gaji Dokter
                        </h2>
                        <p class="text-xs text-slate-500 mt-0.5">
                            Otomatis terhitung dari jumlah pasien yang ditangani (Rp 20.000/pasien)
                        </p>
                    </div>
                </div>

                <div class="print-table-wrap overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5 font-semibold">Nama Dokter</th>
                                <th class="px-6 py-3.5 font-semibold text-center">Pasien</th>
                                <th class="px-6 py-3.5 font-semibold text-right">Tarif/Pasien</th>
                                <th class="px-6 py-3.5 font-semibold text-right">Total Gaji</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($gajiDokters as $dokter)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-slate-800">
                                        {{ $dokter['nama_dokter'] }}
                                    </td>
                                    <td class="px-6 py-4 text-center text-slate-600">
                                        {{ $dokter['jumlah_kunjungan'] }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-slate-600 whitespace-nowrap">
                                        Rp {{ number_format((float) $dokter['tarif'], 0, ',', '.') }}
                                    </td>
                                    <td class="px-6 py-4 text-right font-semibold text-slate-800 whitespace-nowrap">
                                        Rp {{ number_format((float) $dokter['total_gaji'], 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-8 text-center text-slate-400">
                                        Belum ada data dokter.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Gaji Admin (Bisa Input Langsung) --}}
            <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="px-6 py-4 border-b border-slate-100">
                    <h2 class="font-heading text-lg font-bold text-slate-900">
                        Rincian &amp; Input Gaji Admin
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        @if ($sudahDitutup)
                            Data gaji admin periode ini telah dikunci (Tutup Buku).
                        @else
                            Atur nominal gaji bulanan untuk masing-masing staf admin.
                        @endif
                    </p>
                </div>

                <div class="print-table-wrap overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-3.5 font-semibold">Nama Admin</th>
                                <th class="px-6 py-3.5 font-semibold text-right">Gaji Bulanan (Rp)</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($gajiAdmins as $admin)
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-6 py-4 font-semibold text-slate-800">
                                        {{ $admin['nama_admin'] }}
                                    </td>
                                    <td class="px-6 py-4 text-right">
                                        @if ($sudahDitutup || ! $admin['admin_id'])
                                            <span class="font-semibold text-slate-800 whitespace-nowrap">
                                                Rp {{ number_format((float) $admin['gaji_bulanan'], 0, ',', '.') }}
                                            </span>
                                        @else
                                            <form action="/owner/laporan-keuangan/gaji-admin"
                                                  method="POST"
                                                  class="no-print inline-flex items-center justify-end gap-2">
                                                @csrf
                                                <input type="hidden" name="admin_id" value="{{ $admin['admin_id'] }}">
                                                <input type="hidden" name="bulan" value="{{ $bulan }}">
                                                <input type="hidden" name="tahun" value="{{ $tahun }}">

                                                <input type="number"
                                                       name="gaji_bulanan"
                                                       min="0"
                                                       step="1000"
                                                       value="{{ (int) $admin['gaji_bulanan'] }}"
                                                       required
                                                       class="w-36 rounded-xl border border-slate-300 bg-white px-3 py-1.5 text-sm text-right text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">

                                                <button type="submit"
                                                        class="px-3 py-1.5 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 transition-colors cursor-pointer">
                                                    Simpan
                                                </button>
                                            </form>
                                            <span class="hidden print:inline font-semibold text-slate-800">
                                                Rp {{ number_format((float) $admin['gaji_bulanan'], 0, ',', '.') }}
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="2" class="px-6 py-8 text-center text-slate-400">
                                        Belum ada akun admin.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </div>

        {{-- Pengeluaran Operasional (Form Input + Tabel) --}}
        <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="font-heading text-lg font-bold text-slate-900">
                    Pengeluaran Operasional
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Catat biaya operasional klinik (listrik, air, obat, perlengkapan, dll.)
                </p>
            </div>

            @if (! $sudahDitutup)
                <div class="p-6 border-b border-slate-100 bg-slate-50/50 no-print">
                    <form action="/owner/laporan-keuangan/pengeluaran"
                          method="POST"
                          class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
                        @csrf
                        <input type="hidden" name="bulan" value="{{ $bulan }}">
                        <input type="hidden" name="tahun" value="{{ $tahun }}">

                        <div class="lg:col-span-2">
                            <label for="tanggal_pengeluaran" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Tanggal
                            </label>
                            <input type="date"
                                   id="tanggal_pengeluaran"
                                   name="tanggal"
                                   value="{{ old('tanggal', $tanggalMulai->copy()->setDay(min(now()->day, $tanggalAkhir->day))->toDateString()) }}"
                                   required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        </div>

                        <div class="lg:col-span-3">
                            <label for="kategori_pengeluaran" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Kategori
                            </label>
                            <input type="text"
                                   id="kategori_pengeluaran"
                                   name="kategori"
                                   value="{{ old('kategori') }}"
                                   placeholder="Contoh: Listrik &amp; Air"
                                   required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        </div>

                        <div class="lg:col-span-2">
                            <label for="jumlah_pengeluaran" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Jumlah (Rp)
                            </label>
                            <input type="number"
                                   id="jumlah_pengeluaran"
                                   name="jumlah"
                                   min="0"
                                   step="1"
                                   value="{{ old('jumlah') }}"
                                   placeholder="Contoh: 150000"
                                   required
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        </div>

                        <div class="lg:col-span-3">
                            <label for="keterangan_pengeluaran" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                Keterangan
                            </label>
                            <input type="text"
                                   id="keterangan_pengeluaran"
                                   name="keterangan"
                                   value="{{ old('keterangan') }}"
                                   placeholder="Opsional"
                                   class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        </div>

                        <div class="lg:col-span-2">
                            <button type="submit"
                                    class="w-full inline-flex items-center justify-center gap-1.5 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2 rounded-xl shadow-xs transition-colors cursor-pointer">
                                <i class="bi bi-plus-lg"></i>
                                <span>Tambah</span>
                            </button>
                        </div>
                    </form>
                </div>
            @endif

            <div class="print-table-wrap overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">No.</th>
                            <th class="px-6 py-3.5 font-semibold">Tanggal</th>
                            <th class="px-6 py-3.5 font-semibold">Kategori</th>
                            <th class="px-6 py-3.5 font-semibold">Keterangan</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Jumlah</th>
                            @if (! $sudahDitutup)
                                <th class="px-6 py-3.5 font-semibold text-right no-print">Aksi</th>
                            @endif
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($pengeluaran as $item)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>
                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($item->tanggal)->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $item->kategori }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $item->keterangan ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-rose-600 whitespace-nowrap">
                                    Rp {{ number_format((float) $item->jumlah, 0, ',', '.') }}
                                </td>
                                @if (! $sudahDitutup)
                                    <td class="px-6 py-4 text-right whitespace-nowrap no-print">
                                        <form action="/owner/laporan-keuangan/pengeluaran/{{ $item->id }}"
                                              method="POST"
                                              class="inline-block"
                                              onsubmit="return confirm('Yakin ingin menghapus pengeluaran ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <input type="hidden" name="bulan" value="{{ $bulan }}">
                                            <input type="hidden" name="tahun" value="{{ $tahun }}">
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200/70 transition-colors cursor-pointer">
                                                <i class="bi bi-trash"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </td>
                                @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="{{ $sudahDitutup ? 5 : 6 }}" class="px-6 py-8 text-center text-slate-400">
                                    Belum ada pengeluaran operasional pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Tabel Transaksi Invoice --}}
        <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h2 class="font-heading text-lg font-bold text-slate-900">
                    Rincian Transaksi Invoice Lunas
                </h2>
                <span class="text-xs text-slate-500 font-medium">
                    {{ $jumlahTransaksi }} transaksi
                </span>
            </div>

            <div class="print-table-wrap overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">No.</th>
                            <th class="px-6 py-3.5 font-semibold">No. Invoice</th>
                            <th class="px-6 py-3.5 font-semibold">Pasien</th>
                            <th class="px-6 py-3.5 font-semibold">Tanggal Pembayaran</th>
                            <th class="px-6 py-3.5 font-semibold">Metode Pembayaran</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Total</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($invoices as $invoice)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>

                                <td class="px-6 py-4 font-semibold text-slate-800 whitespace-nowrap">
                                    {{ $invoice->nomor_invoice }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $invoice->kunjungan?->pasien?->nama_hewan ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $invoice->tanggal_pembayaran
                                        ? $invoice->tanggal_pembayaran->format('d/m/Y H:i')
                                        : '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $invoice->metode_pembayaran
                                        ? ucfirst($invoice->metode_pembayaran)
                                        : '-' }}
                                </td>

                                <td class="px-6 py-4 text-right font-semibold text-slate-800 whitespace-nowrap">
                                    Rp {{ number_format((float) $invoice->total_harga, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                    Belum ada transaksi lunas pada periode ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Riwayat Tutup Buku --}}
        <div class="print-card bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden no-print">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="font-heading text-lg font-bold text-slate-900">
                    Riwayat Tutup Buku
                </h2>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">Periode</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Pendapatan</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Gaji Dokter</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Gaji Admin</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Operasional</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Laba Bersih</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($riwayatTutupBuku as $riwayat)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 font-semibold text-slate-800 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($riwayat->periode_bulan)->locale('id')->translatedFormat('F Y') }}
                                </td>
                                <td class="px-6 py-4 text-right text-slate-600 whitespace-nowrap">
                                    Rp {{ number_format((float) $riwayat->total_pendapatan, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-slate-600 whitespace-nowrap">
                                    Rp {{ number_format((float) $riwayat->total_gaji_dokter, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-slate-600 whitespace-nowrap">
                                    Rp {{ number_format((float) $riwayat->total_gaji_admin, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right text-slate-600 whitespace-nowrap">
                                    Rp {{ number_format((float) $riwayat->total_pengeluaran_operasional, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right font-semibold text-teal-700 whitespace-nowrap">
                                    Rp {{ number_format((float) $riwayat->pendapatan_bersih, 0, ',', '.') }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-8 text-center text-slate-400">
                                    Belum ada riwayat tutup buku.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

@endsection
