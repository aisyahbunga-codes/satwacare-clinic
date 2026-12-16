@extends('layouts.app')

@section('content')

    <div class="space-y-6">

        <div>
            <a href="/dokter/kunjungan/{{ $kunjungan->id }}"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-teal-600 transition-colors mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Detail Kunjungan</span>
            </a>

            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Edit Rekam Medis
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Perbarui hasil pemeriksaan pasien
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

            <!-- FORM EDIT REKAM MEDIS -->
            <div class="lg:col-span-7">
                <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

                    <h2 class="font-heading text-lg font-bold text-slate-900 pb-3 border-b border-slate-100 mb-5">
                        Hasil Pemeriksaan
                    </h2>

                    <form action="/dokter/kunjungan/{{ $kunjungan->id }}/rekam-medis"
                          method="POST"
                          class="space-y-5">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                            <div>
                                <label for="berat_badan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Berat Badan
                                </label>

                                <div class="flex rounded-xl border border-slate-300 overflow-hidden focus-within:border-teal-500 focus-within:ring-2 focus-within:ring-teal-500/20 transition">
                                    <input type="number"
                                           id="berat_badan"
                                           name="berat_badan"
                                           step="0.01"
                                           min="0"
                                           value="{{ old('berat_badan', $rekamMedis->berat_badan) }}"
                                           placeholder="Contoh: 3.50"
                                           class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white placeholder:text-slate-400 focus:outline-none">
                                    <span class="px-3.5 py-2.5 bg-slate-50 border-l border-slate-200 text-xs font-semibold text-slate-500 flex items-center">
                                        kg
                                    </span>
                                </div>
                                @error('berat_badan')
                                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="suhu" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                    Suhu
                                </label>

                                <div class="flex rounded-xl border border-slate-300 overflow-hidden focus-within:border-teal-500 focus-within:ring-2 focus-within:ring-teal-500/20 transition">
                                    <input type="number"
                                           id="suhu"
                                           name="suhu"
                                           step="0.1"
                                           min="0"
                                           value="{{ old('suhu', $rekamMedis->suhu) }}"
                                           placeholder="Contoh: 38.5"
                                           class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white placeholder:text-slate-400 focus:outline-none">
                                    <span class="px-3.5 py-2.5 bg-slate-50 border-l border-slate-200 text-xs font-semibold text-slate-500 flex items-center">
                                        °C
                                    </span>
                                </div>
                                @error('suhu')
                                    <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="keluhan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Keluhan
                            </label>
                            <textarea id="keluhan"
                                      name="keluhan"
                                      rows="3"
                                      placeholder="Masukkan keluhan pasien"
                                      class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">{{ old('keluhan', $rekamMedis->keluhan) }}</textarea>
                            @error('keluhan')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="diagnosa" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Diagnosa
                            </label>
                            <textarea id="diagnosa"
                                      name="diagnosa"
                                      rows="3"
                                      placeholder="Masukkan hasil diagnosa"
                                      class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">{{ old('diagnosa', $rekamMedis->diagnosa) }}</textarea>
                            @error('diagnosa')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- LAYANAN / TINDAKAN MULTIPLE --}}
                        <div>
                            <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Layanan / Tindakan
                            </label>

                            @php
                                $checkedLayanan = old('layanan', $selectedLayananNames ?? []);
                            @endphp

                            <div class="rounded-xl border border-slate-200 bg-slate-50/50 p-4 space-y-2.5">
                                @forelse ($layanans as $layanan)
                                    <label for="layanan_{{ $layanan->id }}"
                                           class="flex items-center gap-3 text-sm text-slate-700 cursor-pointer select-none">
                                        <input type="checkbox"
                                               name="layanan[]"
                                               id="layanan_{{ $layanan->id }}"
                                               value="{{ $layanan->nama_layanan }}"
                                               {{ in_array($layanan->nama_layanan, $checkedLayanan) ? 'checked' : '' }}
                                               class="w-4 h-4 rounded border-slate-300 text-teal-600 focus:ring-teal-500">
                                        <span>{{ $layanan->nama_layanan }}</span>
                                    </label>
                                @empty
                                    <p class="text-xs text-slate-400">
                                        Belum ada layanan yang tersedia.
                                    </p>
                                @endforelse
                            </div>

                            <p class="text-xs text-slate-400 mt-1.5">
                                Centang satu atau beberapa layanan sesuai hasil pemeriksaan pasien.
                            </p>

                            @error('layanan')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                            @error('layanan.*')
                                <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="catatan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                                Catatan
                            </label>
                            <textarea id="catatan"
                                      name="catatan"
                                      rows="3"
                                      placeholder="Masukkan catatan tambahan"
                                      class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">{{ old('catatan', $rekamMedis->catatan) }}</textarea>
                            @error('catatan')
                                <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- JADWAL KONTROL / VAKSINASI BERIKUTNYA --}}
                        <div class="rounded-2xl border border-teal-200/70 bg-teal-50/40 p-4 space-y-4">
                            <div class="flex items-center gap-2 text-sm font-semibold text-teal-800">
                                <i class="bi bi-calendar2-plus text-teal-600"></i>
                                <span>Jadwal Kontrol Ulang / Vaksinasi Berikutnya (Opsional)</span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                <div>
                                    <label for="tanggal_kontrol" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        Tanggal Kontrol
                                    </label>
                                    <input type="date"
                                           id="tanggal_kontrol"
                                           name="tanggal_kontrol"
                                           value="{{ old('tanggal_kontrol', $rekamMedis->tanggal_kontrol?->format('Y-m-d')) }}"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                                    @error('tanggal_kontrol')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="catatan_kontrol" class="block text-xs font-semibold text-slate-700 mb-1.5">
                                        Agenda Kontrol / Vaksinasi
                                    </label>
                                    <input type="text"
                                           id="catatan_kontrol"
                                           name="catatan_kontrol"
                                           value="{{ old('catatan_kontrol', $rekamMedis->catatan_kontrol) }}"
                                           placeholder="Contoh: Vaksin Booster / Lepas Jahitan"
                                           class="w-full rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                                    @error('catatan_kontrol')
                                        <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-between gap-3 pt-2">
                            <a href="/dokter/kunjungan/{{ $kunjungan->id }}"
                               class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                                Kembali
                            </a>

                            <button type="submit"
                                    class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                                Simpan Perubahan
                            </button>
                        </div>

                    </form>

                </div>
            </div>

        </div>

    </div>

@endsection
