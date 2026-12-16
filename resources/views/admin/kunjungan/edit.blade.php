@extends('layouts.app')

@section('content')

    <div class="max-w-2xl space-y-6">

        <div>
            <a href="/admin/kunjungan"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-teal-600 transition-colors mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Kunjungan</span>
            </a>

            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Edit Kunjungan
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Perbarui data kunjungan pasien
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

            <form action="/admin/kunjungan/{{ $kunjungan->id }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                {{-- Pasien --}}
                <div>
                    <label for="pasien_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Pasien
                    </label>
                    <select id="pasien_id"
                            name="pasien_id"
                            required
                            class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->has('pasien_id') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                        <option value="">-- Pilih Pasien --</option>
                        @foreach ($pasiens as $pasien)
                            <option value="{{ $pasien->id }}"
                                {{ old('pasien_id', $kunjungan->pasien_id) == $pasien->id ? 'selected' : '' }}>
                                {{ $pasien->no_rm ? $pasien->no_rm . ' - ' : '' }}{{ $pasien->nama_hewan }} ({{ $pasien->pemilik->nama ?? '-' }})
                            </option>
                        @endforeach
                    </select>
                    @error('pasien_id')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Dokter --}}
                <div>
                    <label for="dokter_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Dokter
                    </label>
                    <select id="dokter_id"
                            name="dokter_id"
                            required
                            class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->has('dokter_id') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                        <option value="">-- Pilih Dokter --</option>
                        @foreach ($dokters as $dokter)
                            <option value="{{ $dokter->id }}"
                                {{ old('dokter_id', $kunjungan->dokter_id) == $dokter->id ? 'selected' : '' }}>
                                {{ $dokter->name }}
                            </option>
                        @endforeach
                    </select>
                    @error('dokter_id')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Tanggal --}}
                <div>
                    <label for="tanggal_kunjungan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Tanggal Kunjungan
                    </label>
                    <input type="text"
                           id="tanggal_kunjungan"
                           value="{{ $kunjungan->tanggal_kunjungan }}"
                           readonly
                           class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-500 cursor-not-allowed">
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="/admin/kunjungan"
                       class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                        Simpan Perubahan
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection
