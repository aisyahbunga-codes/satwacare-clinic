@extends('layouts.app')

@section('content')

    <div class="space-y-6">

        <div>
            <a href="/dokter/kunjungan"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-teal-600 transition-colors mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Kunjungan</span>
            </a>

            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Riwayat Rekam Medis
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Riwayat pemeriksaan pasien
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- INFORMASI PASIEN -->
            <div class="lg:col-span-5">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center">
                                <i class="bi bi-heart-pulse"></i>
                            </div>
                            <h2 class="font-heading text-lg font-bold text-slate-900">
                                Informasi Pasien
                            </h2>
                        </div>
                        @if ($pasien->no_rm)
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                                {{ $pasien->no_rm }}
                            </span>
                        @endif
                    </div>

                    <div class="space-y-3.5 text-sm">
                        <div>
                            <div class="text-xs text-slate-400">Nama Hewan</div>
                            <div class="font-semibold text-slate-800 mt-0.5">
                                {{ $pasien->nama_hewan ?? '-' }}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <div class="text-xs text-slate-400">Jenis</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $pasien->jenis ?? '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="text-xs text-slate-400">Ras</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $pasien->ras ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <div class="text-xs text-slate-400">Jenis Kelamin</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $pasien->jenis_kelamin ?? '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="text-xs text-slate-400">Tanggal Lahir</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    @if ($pasien->tanggal_lahir)
                                        {{ \Carbon\Carbon::parse($pasien->tanggal_lahir)->format('d-m-Y') }}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="text-xs text-slate-400">Pemilik</div>
                            <div class="font-semibold text-slate-800 mt-0.5">
                                {{ $pasien->pemilik->nama ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- RIWAYAT REKAM MEDIS -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center">
                            <i class="bi bi-journal-medical"></i>
                        </div>
                        <h2 class="font-heading text-lg font-bold text-slate-900">
                            Riwayat Pemeriksaan
                        </h2>
                    </div>

                    <div class="space-y-4">
                        @forelse ($kunjungans as $kunjungan)
                            <div class="rounded-2xl border border-slate-200/80 bg-slate-50/40 p-4 sm:p-5 space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <div class="font-heading font-bold text-slate-900">
                                            Pemeriksaan {{ $loop->iteration }}
                                        </div>
                                        <div class="text-xs text-slate-500 mt-0.5">
                                            {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d-m-Y') }}
                                        </div>
                                    </div>

                                    <a href="/dokter/kunjungan/{{ $kunjungan->id }}"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200/70 transition-colors">
                                        <i class="bi bi-eye"></i>
                                        <span>Lihat Detail</span>
                                    </a>
                                </div>

                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5 text-sm">
                                    <div>
                                        <div class="text-xs text-slate-400">Dokter</div>
                                        <div class="font-semibold text-slate-800 mt-0.5">
                                            {{ $kunjungan->dokter->name ?? '-' }}
                                        </div>
                                    </div>

                                    <div>
                                        <div class="text-xs text-slate-400">Layanan / Tindakan</div>
                                        <div class="font-semibold text-slate-800 mt-0.5">
                                            @if ($kunjungan->rekamMedis?->layanans->isNotEmpty())
                                                {{ $kunjungan->rekamMedis->layanans->pluck('nama_layanan')->implode(', ') }}
                                            @else
                                                {{ $kunjungan->rekamMedis->layanan ?: '-' }}
                                            @endif
                                        </div>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <div class="text-xs text-slate-400">Keluhan</div>
                                        <div class="font-semibold text-slate-800 mt-0.5">
                                            {{ $kunjungan->rekamMedis->keluhan ?? '-' }}
                                        </div>
                                    </div>

                                    <div class="sm:col-span-2">
                                        <div class="text-xs text-slate-400">Diagnosa</div>
                                        <div class="font-semibold text-slate-800 mt-0.5">
                                            {{ $kunjungan->rekamMedis->diagnosa ?? '-' }}
                                        </div>
                                    </div>

                                    @if ($kunjungan->rekamMedis?->tanggal_kontrol)
                                        <div class="sm:col-span-2 rounded-xl bg-teal-50/70 border border-teal-200/60 px-3 py-2">
                                            <span class="text-xs font-semibold text-teal-700">
                                                Kontrol Berikutnya: {{ $kunjungan->rekamMedis->tanggal_kontrol->format('d-m-Y') }}
                                            </span>
                                            @if ($kunjungan->rekamMedis->catatan_kontrol)
                                                <span class="text-xs text-slate-600">
                                                    — {{ $kunjungan->rekamMedis->catatan_kontrol }}
                                                </span>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div class="py-10 text-center space-y-1">
                                <p class="text-sm font-medium text-slate-500">
                                    Belum ada riwayat rekam medis.
                                </p>
                                <p class="text-xs text-slate-400">
                                    Rekam medis akan muncul setelah dokter melakukan pemeriksaan.
                                </p>
                            </div>
                        @endforelse
                    </div>

                    <div class="pt-2">
                        <a href="/dokter/kunjungan"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                            Kembali
                        </a>
                    </div>
                </div>
            </div>

        </div>

    </div>

@endsection
