@extends('layouts.app')

@section('content')

    <div class="max-w-2xl space-y-6">

        <div>
            <a href="/admin/pasien"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-teal-600 transition-colors mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Pasien</span>
            </a>

            <div class="flex flex-wrap items-center gap-3">
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Edit Pasien
                </h1>
                @if ($pasien->no_rm)
                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                        {{ $pasien->no_rm }}
                    </span>
                @endif
            </div>
            <p class="text-sm text-slate-500 mt-1">
                Perbarui data pasien hewan
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

            <form action="/admin/pasien/{{ $pasien->id }}" method="POST" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="nama_hewan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Hewan
                    </label>
                    <input type="text"
                           id="nama_hewan"
                           name="nama_hewan"
                           value="{{ old('nama_hewan', $pasien->nama_hewan) }}"
                           required
                           class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->has('nama_hewan') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                    @error('nama_hewan')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="jenis" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Jenis Hewan
                        </label>
                        @php
                            $jenisOpsi = ['Kucing', 'Anjing', 'Kelinci', 'Burung', 'Hamster', 'Lainnya'];
                            $selectedJenis = old('jenis', $pasien->jenis);
                            if ($selectedJenis && ! in_array($selectedJenis, $jenisOpsi, true)) {
                                $jenisOpsi[] = $selectedJenis;
                            }
                        @endphp
                        <select id="jenis"
                                name="jenis"
                                required
                                class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->has('jenis') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                            <option value="">-- Pilih Jenis Hewan --</option>
                            @foreach ($jenisOpsi as $opsi)
                                <option value="{{ $opsi }}" {{ $selectedJenis == $opsi ? 'selected' : '' }}>
                                    {{ $opsi }}
                                </option>
                            @endforeach
                        </select>
                        @error('jenis')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="ras" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Ras
                        </label>
                        <input type="text"
                               id="ras"
                               name="ras"
                               value="{{ old('ras', $pasien->ras) }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                        @error('ras')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="jenis_kelamin" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Jenis Kelamin
                        </label>
                        <select id="jenis_kelamin"
                                name="jenis_kelamin"
                                required
                                class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->has('jenis_kelamin') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                            <option value="">-- Pilih --</option>
                            <option value="Jantan" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Jantan' ? 'selected' : '' }}>
                                Jantan
                            </option>
                            <option value="Betina" {{ old('jenis_kelamin', $pasien->jenis_kelamin) == 'Betina' ? 'selected' : '' }}>
                                Betina
                            </option>
                        </select>
                        @error('jenis_kelamin')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="tanggal_lahir" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Tanggal Lahir
                        </label>
                        <input type="date"
                               id="tanggal_lahir"
                               name="tanggal_lahir"
                               value="{{ old('tanggal_lahir', $pasien->tanggal_lahir) }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                        @error('tanggal_lahir')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="pemilik_id" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Pemilik
                    </label>
                    <select id="pemilik_id"
                            name="pemilik_id"
                            required
                            class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->has('pemilik_id') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                        <option value="">-- Pilih Pemilik --</option>
                        @foreach ($pemiliks as $pemilik)
                            <option value="{{ $pemilik->id }}"
                                {{ old('pemilik_id', $pasien->pemilik_id) == $pemilik->id ? 'selected' : '' }}>
                                {{ $pemilik->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('pemilik_id')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="/admin/pasien"
                       class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Kembali
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                        Update
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection
