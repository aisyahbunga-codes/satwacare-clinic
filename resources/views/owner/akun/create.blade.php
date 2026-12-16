@extends('layouts.app')

@section('content')

    <div class="max-w-2xl space-y-6">

        <div>
            <a href="/owner/akun"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-teal-600 transition-colors mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Manajemen Akun</span>
            </a>

            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Tambah Akun Pegawai
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Masukkan informasi akun Admin atau Dokter.
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

            <form action="/owner/akun" method="POST" autocomplete="off" class="space-y-5">
                @csrf

                {{-- Nama --}}
                <div>
                    <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Pegawai
                    </label>

                    <input type="text"
                           name="name"
                           id="name"
                           value="{{ old('name') }}"
                           placeholder="Masukkan nama lengkap"
                           autocomplete="off"
                           required
                           class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">

                    @error('name')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Email --}}
                <div>
                    <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Email
                    </label>

                    <input type="email"
                           name="email"
                           id="email"
                           value="{{ old('email') }}"
                           placeholder="Masukkan email pegawai"
                           autocomplete="off"
                           required
                           class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">

                    @error('email')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Role --}}
                <div>
                    <label for="role" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Role Pegawai
                    </label>

                    <select name="role"
                            id="role"
                            required
                            class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->has('role') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                        <option value="">-- Pilih Role --</option>
                        <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>
                        <option value="dokter" {{ old('role') === 'dokter' ? 'selected' : '' }}>
                            Dokter
                        </option>
                    </select>

                    @error('role')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Password --}}
                <div>
                    <label for="password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Password
                    </label>

                    <div class="flex rounded-xl border overflow-hidden focus-within:ring-2 transition {{ $errors->has('password') ? 'border-rose-400 focus-within:border-rose-500 focus-within:ring-rose-500/20' : 'border-slate-300 focus-within:border-teal-500 focus-within:ring-teal-500/20' }}">
                        <input type="password"
                               name="password"
                               id="password"
                               placeholder="Minimal 8 karakter"
                               autocomplete="new-password"
                               required
                               class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white placeholder:text-slate-400 focus:outline-none">

                        <button type="button"
                                onclick="togglePassword('password', this)"
                                aria-label="Tampilkan password"
                                class="px-3.5 bg-slate-50 border-l border-slate-200 text-slate-500 hover:text-slate-700 flex items-center cursor-pointer">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>

                    @error('password')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Konfirmasi Password --}}
                <div>
                    <label for="password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Konfirmasi Password
                    </label>

                    <div class="flex rounded-xl border border-slate-300 overflow-hidden focus-within:border-teal-500 focus-within:ring-2 focus-within:ring-teal-500/20 transition">
                        <input type="password"
                               name="password_confirmation"
                               id="password_confirmation"
                               placeholder="Ulangi password"
                               autocomplete="new-password"
                               required
                               class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white placeholder:text-slate-400 focus:outline-none">

                        <button type="button"
                                onclick="togglePassword('password_confirmation', this)"
                                aria-label="Tampilkan konfirmasi password"
                                class="px-3.5 bg-slate-50 border-l border-slate-200 text-slate-500 hover:text-slate-700 flex items-center cursor-pointer">
                            <i class="bi bi-eye"></i>
                        </button>
                    </div>
                </div>

                {{-- Tombol --}}
                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="/owner/akun"
                       class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                        Batal
                    </a>

                    <button type="submit"
                            class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                        Simpan Akun
                    </button>
                </div>

            </form>

        </div>

    </div>

@endsection

@push('scripts')
<script>
    function togglePassword(inputId, button) {
        const input = document.getElementById(inputId);
        const icon = button.querySelector('i');

        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
            button.setAttribute('aria-label', 'Sembunyikan password');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
            button.setAttribute('aria-label', 'Tampilkan password');
        }
    }
</script>
@endpush
