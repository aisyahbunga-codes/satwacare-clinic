@extends('layouts.app')

@section('content')

    <div class="max-w-2xl space-y-6">

        <div>
            <a href="/admin/layanan"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-teal-600 transition-colors mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Layanan</span>
            </a>

            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Tambah Layanan
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Masukkan nama dan harga layanan praktik dokter hewan.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

            <form action="/admin/layanan" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="nama_layanan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Layanan
                    </label>

                    <input type="text"
                           name="nama_layanan"
                           id="nama_layanan"
                           placeholder="Contoh: Pemeriksaan Umum"
                           value="{{ old('nama_layanan') }}"
                           required
                           class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('nama_layanan') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">

                    @error('nama_layanan')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="harga" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Harga Layanan (Rp)
                    </label>

                    <input type="number"
                           name="harga"
                           id="harga"
                           placeholder="Contoh: 50000"
                           value="{{ old('harga') }}"
                           min="0"
                           step="1"
                           required
                           class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('harga') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">

                    @error('harga')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror

                    <p class="text-xs text-slate-400 mt-1.5">
                        Masukkan nominal harga tanpa titik atau tanda Rp.
                    </p>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="/admin/layanan"
                       class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                        Simpan Layanan
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection
