@extends('layouts.app')

@section('content')

    <div class="space-y-6">

        {{-- Judul Dashboard --}}
        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Dashboard Admin
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Selamat datang di Sistem Informasi Rekam Medis. Berikut ringkasan data sistem saat ini.
            </p>
        </div>

        {{-- Kartu Statistik --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">

            {{-- Total Pemilik --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-13 h-13 rounded-2xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-people-fill text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Pemilik</p>
                    <h3 class="font-heading text-3xl font-bold text-slate-800 mt-1">{{ $totalPemilik }}</h3>
                </div>
            </div>

            {{-- Total Pasien --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-13 h-13 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-heart-pulse-fill text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Total Pasien</p>
                    <h3 class="font-heading text-3xl font-bold text-slate-800 mt-1">{{ $totalPasien }}</h3>
                </div>
            </div>

            {{-- Kunjungan Hari Ini --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-13 h-13 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                    <i class="bi bi-calendar-check-fill text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Kunjungan Hari Ini</p>
                    <h3 class="font-heading text-3xl font-bold text-slate-800 mt-1">{{ $kunjunganHariIni }}</h3>
                </div>
            </div>

            {{-- Invoice Belum Lunas --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-13 h-13 rounded-2xl bg-rose-50 text-rose-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-receipt text-2xl"></i>
                </div>
                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">Invoice Belum Lunas</p>
                    <h3 class="font-heading text-3xl font-bold text-slate-800 mt-1">{{ $invoiceBelumLunas }}</h3>
                </div>
            </div>

        </div>

        {{-- Tabel Kunjungan Terbaru --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">

            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h2 class="font-heading text-lg font-bold text-slate-900">Kunjungan Terbaru</h2>
                    <p class="text-xs text-slate-500 mt-0.5">Ringkasan kunjungan pasien yang tercatat terakhir</p>
                </div>
                <a href="/admin/kunjungan"
                   class="text-xs font-semibold text-teal-600 hover:text-teal-700 inline-flex items-center gap-1">
                    <span>Kelola Kunjungan</span>
                    <i class="bi bi-arrow-right"></i>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">No.</th>
                            <th class="px-6 py-3.5 font-semibold">Tanggal Kunjungan</th>
                            <th class="px-6 py-3.5 font-semibold">Nama Hewan</th>
                            <th class="px-6 py-3.5 font-semibold">Pemilik</th>
                            <th class="px-6 py-3.5 font-semibold">Dokter</th>
                            <th class="px-6 py-3.5 font-semibold">Status Rekam Medis</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @php
                            $avatarColors = [
                                'bg-teal-100 text-teal-700',
                                'bg-amber-100 text-amber-700',
                                'bg-emerald-100 text-emerald-700',
                                'bg-sky-100 text-sky-700',
                                'bg-rose-100 text-rose-700',
                            ];
                        @endphp

                        @forelse ($kunjunganTerbaru as $kunjungan)
                            @php
                                $namaHewan = $kunjungan->pasien->nama_hewan ?? '-';
                                $inisialHewan = $namaHewan !== '-' ? mb_strtoupper(mb_substr($namaHewan, 0, 1)) : '?';
                                $warnaAvatar = $avatarColors[$loop->index % count($avatarColors)];
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d/m/Y') }}
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-full {{ $warnaAvatar }} font-semibold text-xs flex items-center justify-center shrink-0">
                                            {{ $inisialHewan }}
                                        </span>
                                        <span class="font-semibold text-slate-800">
                                            {{ $namaHewan }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $kunjungan->pasien->pemilik->nama ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $kunjungan->dokter->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($kunjungan->rekamMedis)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Sudah Diperiksa
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Belum Diperiksa
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-slate-400">
                                    Belum ada data kunjungan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="px-6 py-3.5 bg-slate-50/70 border-t border-slate-100 text-xs text-slate-500">
                Menampilkan maksimal 5 kunjungan terbaru.
            </div>

        </div>

        {{-- Jadwal Kontrol Ulang Mendatang --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="font-heading text-lg font-bold text-slate-900">
                    Jadwal Kontrol / Vaksinasi Mendatang
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Pasien yang dijadwalkan dokter untuk kontrol atau vaksinasi ulang
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">Tanggal Kontrol</th>
                            <th class="px-6 py-3.5 font-semibold">Hewan</th>
                            <th class="px-6 py-3.5 font-semibold">Pemilik</th>
                            <th class="px-6 py-3.5 font-semibold">Dokter</th>
                            <th class="px-6 py-3.5 font-semibold">Agenda</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($jadwalKontrolMendatang as $jadwal)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 font-semibold text-teal-700 whitespace-nowrap">
                                    {{ $jadwal->tanggal_kontrol->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $jadwal->kunjungan->pasien->nama_hewan ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $jadwal->kunjungan->pasien->pemilik->nama ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $jadwal->kunjungan->dokter->name ?? '-' }}
                                </td>
                                <td class="px-6 py-4 text-slate-600">
                                    {{ $jadwal->catatan_kontrol ?: 'Kontrol Ulang' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-slate-400">
                                    Belum ada jadwal kontrol ulang mendatang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

    </div>

@endsection
