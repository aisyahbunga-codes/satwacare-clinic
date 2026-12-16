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
                Pemeriksaan Pasien
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Informasi pasien yang akan diperiksa
            </p>
        </div>

        @if (session('success'))
            <div data-alert
                 class="rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between gap-3">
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
                        @if ($kunjungan->pasien?->no_rm)
                            <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                                {{ $kunjungan->pasien->no_rm }}
                            </span>
                        @endif
                    </div>

                    <div class="space-y-3.5 text-sm">
                        <div>
                            <div class="text-xs text-slate-400">Nama Hewan</div>
                            <div class="font-semibold text-slate-800 mt-0.5">
                                {{ $kunjungan->pasien->nama_hewan ?? '-' }}
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <div class="text-xs text-slate-400">Jenis</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $kunjungan->pasien->jenis ?? '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="text-xs text-slate-400">Ras</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $kunjungan->pasien->ras ?? '-' }}
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-3">
                            <div>
                                <div class="text-xs text-slate-400">Jenis Kelamin</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $kunjungan->pasien->jenis_kelamin ?? '-' }}
                                </div>
                            </div>

                            <div>
                                <div class="text-xs text-slate-400">Tanggal Lahir</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    @if ($kunjungan->pasien->tanggal_lahir)
                                        {{ \Carbon\Carbon::parse($kunjungan->pasien->tanggal_lahir)->format('d-m-Y') }}
                                    @else
                                        -
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div>
                            <div class="text-xs text-slate-400">Umur</div>
                            <div class="font-semibold text-slate-800 mt-0.5">
                                @if ($kunjungan->pasien->tanggal_lahir)
                                    @php
                                        $tanggalLahir = \Carbon\Carbon::parse($kunjungan->pasien->tanggal_lahir);
                                        $tanggalKunjungan = \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan);
                                        $diff = $tanggalLahir->diff($tanggalKunjungan);
                                        $umur = [];
                                        if ($diff->y > 0) $umur[] = $diff->y . ' tahun';
                                        if ($diff->m > 0) $umur[] = $diff->m . ' bulan';
                                        if ($diff->d > 0) $umur[] = $diff->d . ' hari';
                                        echo !empty($umur) ? implode(' ', $umur) : '0 hari';
                                    @endphp
                                @else
                                    -
                                @endif
                            </div>
                        </div>

                        <div>
                            <div class="text-xs text-slate-400">Pemilik</div>
                            <div class="font-semibold text-slate-800 mt-0.5">
                                {{ $kunjungan->pasien->pemilik->nama ?? '-' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- INFORMASI KUNJUNGAN -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 space-y-5">
                    <div class="flex flex-wrap items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center">
                                <i class="bi bi-clipboard2-pulse"></i>
                            </div>
                            <h2 class="font-heading text-lg font-bold text-slate-900">
                                Informasi Kunjungan
                            </h2>
                        </div>

                        @if (Auth::id() != $kunjungan->dokter_id)
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                <i class="bi bi-eye"></i>
                                <span>Mode Baca (Dokter Lain)</span>
                            </span>
                        @endif
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                            <div class="text-xs text-slate-400">Dokter</div>
                            <div class="font-semibold text-slate-800 mt-0.5">
                                {{ $kunjungan->dokter->name ?? '-' }}
                            </div>
                        </div>

                        <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                            <div class="text-xs text-slate-400">Tanggal Kunjungan</div>
                            <div class="font-semibold text-slate-800 mt-0.5">
                                {{ \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d-m-Y') }}
                            </div>
                        </div>
                    </div>

                    <hr class="border-slate-100">

                    @if ($kunjungan->rekamMedis)

                        <h3 class="font-heading text-base font-bold text-slate-900">
                            Hasil Rekam Medis
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                            <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                                <div class="text-xs text-slate-400">Berat Badan</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $kunjungan->rekamMedis->berat_badan ?? '-' }} kg
                                </div>
                            </div>

                            <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                                <div class="text-xs text-slate-400">Suhu</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $kunjungan->rekamMedis->suhu ?? '-' }} °C
                                </div>
                            </div>

                            <div class="sm:col-span-2 rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                                <div class="text-xs text-slate-400">Keluhan</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $kunjungan->rekamMedis->keluhan ?? '-' }}
                                </div>
                            </div>

                            <div class="sm:col-span-2 rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                                <div class="text-xs text-slate-400">Diagnosa</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $kunjungan->rekamMedis->diagnosa ?? '-' }}
                                </div>
                            </div>

                            <div class="sm:col-span-2 rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                                <div class="text-xs text-slate-400">Layanan / Tindakan</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    @if ($kunjungan->rekamMedis->layanans->isNotEmpty())
                                        {{ $kunjungan->rekamMedis->layanans->pluck('nama_layanan')->implode(', ') }}
                                    @else
                                        {{ $kunjungan->rekamMedis->layanan ?: '-' }}
                                    @endif
                                </div>
                            </div>

                            <div class="sm:col-span-2 rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                                <div class="text-xs text-slate-400">Catatan</div>
                                <div class="font-semibold text-slate-800 mt-0.5">
                                    {{ $kunjungan->rekamMedis->catatan ?? '-' }}
                                </div>
                            </div>

                            @if ($kunjungan->rekamMedis->tanggal_kontrol)
                                <div class="sm:col-span-2 rounded-xl bg-teal-50/80 border border-teal-200/70 p-3.5">
                                    <div class="text-xs font-semibold text-teal-700 flex items-center gap-1.5">
                                        <i class="bi bi-calendar2-check"></i>
                                        <span>Jadwal Kontrol / Vaksinasi Berikutnya</span>
                                    </div>
                                    <div class="font-semibold text-slate-800 mt-1">
                                        {{ $kunjungan->rekamMedis->tanggal_kontrol->format('d-m-Y') }}
                                        @if ($kunjungan->rekamMedis->catatan_kontrol)
                                            — {{ $kunjungan->rekamMedis->catatan_kontrol }}
                                        @endif
                                    </div>
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <a href="/dokter/kunjungan"
                               class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                                Kembali
                            </a>

                            <div class="flex flex-wrap items-center gap-2.5">
                                <a href="/dokter/pasien/{{ $kunjungan->pasien->id }}/riwayat-rekam-medis"
                                   class="px-4 py-2.5 rounded-xl text-sm font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200/70 transition-colors">
                                    Lihat Riwayat Pemeriksaan
                                </a>

                                {{-- Tombol edit hanya muncul untuk dokter penanggung jawab kunjungan ini --}}
                                @if (Auth::id() == $kunjungan->dokter_id)
                                    <a href="/dokter/kunjungan/{{ $kunjungan->id }}/rekam-medis/edit"
                                       class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors">
                                        Edit Rekam Medis
                                    </a>
                                @endif
                            </div>
                        </div>

                    @else

                        <div class="flex flex-wrap items-center justify-between gap-3 pt-2">
                            <a href="/dokter/kunjungan"
                               class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                                Kembali
                            </a>

                            <div class="flex flex-wrap items-center gap-2.5">
                                <a href="/dokter/pasien/{{ $kunjungan->pasien->id }}/riwayat-rekam-medis"
                                   class="px-4 py-2.5 rounded-xl text-sm font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200/70 transition-colors">
                                    Lihat Riwayat Pasien
                                </a>

                                {{-- Tombol isi rekam medis hanya muncul untuk dokter penanggung jawab kunjungan ini --}}
                                @if (Auth::id() == $kunjungan->dokter_id)
                                    <a href="/dokter/kunjungan/{{ $kunjungan->id }}/rekam-medis"
                                       class="px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors">
                                        Isi Rekam Medis
                                    </a>
                                @endif
                            </div>
                        </div>

                    @endif
                </div>
            </div>

        </div>

    </div>

@endsection
