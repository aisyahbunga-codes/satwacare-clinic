@extends('layouts.app')

@section('content')

    @php
        $nameParts = preg_split('/\s+/', trim($user->name ?? 'User'));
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

    <div class="max-w-5xl space-y-6">

        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Pengaturan Akun
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Kelola foto profil, informasi akun, dan keamanan password Anda.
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

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">

            {{-- Form Informasi Profil & Foto --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                        <i class="bi bi-person-circle text-xl"></i>
                    </div>
                    <div>
                        <h2 class="font-heading text-lg font-bold text-slate-900">
                            Informasi Profil
                        </h2>
                        <p class="text-xs text-slate-500">
                            Perbarui foto profil, nama tampilan, dan alamat email Anda
                        </p>
                    </div>
                </div>

                @if ($user->foto_url)
                    <form id="form-hapus-foto"
                          action="{{ route('pengaturan.foto.destroy') }}"
                          method="POST"
                          onsubmit="return confirm('Yakin ingin menghapus foto profil?')"
                          class="hidden">
                        @csrf
                        @method('DELETE')
                    </form>
                @endif

                <form action="{{ route('pengaturan.profil') }}"
                      method="POST"
                      enctype="multipart/form-data"
                      class="space-y-4">
                    @csrf
                    @method('PUT')

                    {{-- Upload & Preview Foto Profil --}}
                    <div class="flex flex-wrap items-center gap-4 p-4 rounded-2xl bg-slate-50/80 border border-slate-200/70">
                        <div class="w-18 h-18 rounded-full bg-teal-600 text-white font-heading font-bold text-xl flex items-center justify-center shrink-0 overflow-hidden ring-4 ring-white shadow-xs">
                            <img id="preview-foto-img"
                                 src="{{ $user->foto_url ?? '' }}"
                                 alt="{{ $user->name }}"
                                 class="w-full h-full object-cover {{ $user->foto_url ? '' : 'hidden' }}">
                            <span id="preview-foto-initials"
                                  class="{{ $user->foto_url ? 'hidden' : '' }}">
                                {{ $initials }}
                            </span>
                        </div>

                        <div class="min-w-0 flex-1 space-y-2">
                            <div class="flex flex-wrap items-center gap-2">
                                <label for="foto"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200/80 transition-colors cursor-pointer">
                                    <i class="bi bi-camera"></i>
                                    <span>Pilih Foto</span>
                                </label>

                                @if ($user->foto_url)
                                    <button type="submit"
                                            form="form-hapus-foto"
                                            class="inline-flex items-center gap-1.5 px-3 py-2 rounded-xl text-xs font-medium text-rose-600 bg-rose-50 hover:bg-rose-100 border border-rose-200/70 transition-colors cursor-pointer">
                                        <i class="bi bi-trash"></i>
                                        <span>Hapus Foto</span>
                                    </button>
                                @endif
                            </div>

                            <input type="file"
                                   id="foto"
                                   name="foto"
                                   accept="image/png,image/jpeg,image/webp"
                                   class="hidden">

                            <p id="foto-filename" class="text-xs text-slate-500 whitespace-normal leading-relaxed break-words">
                                Format JPG, JPEG, PNG, atau WEBP (maks. 2 MB).
                            </p>

                            @if ($errors->profil->has('foto'))
                                <p class="text-xs text-rose-600">{{ $errors->profil->first('foto') }}</p>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label for="name" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Nama Lengkap
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $user->name) }}"
                               required
                               class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->profil->has('name') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                        @if ($errors->profil->has('name'))
                            <p class="text-xs text-rose-600 mt-1.5">{{ $errors->profil->first('name') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Email
                        </label>
                        <input type="email"
                               id="email"
                               name="email"
                               value="{{ old('email', $user->email) }}"
                               required
                               class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->profil->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                        @if ($errors->profil->has('email'))
                            <p class="text-xs text-rose-600 mt-1.5">{{ $errors->profil->first('email') }}</p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Role Akun
                        </label>
                        <input type="text"
                               value="{{ ucfirst($user->role) }}"
                               readonly
                               class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-2.5 text-sm text-slate-500 cursor-not-allowed">
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                            <i class="bi bi-check2"></i>
                            <span>Simpan Profil</span>
                        </button>
                    </div>
                </form>
            </div>

            {{-- Form Ubah Password --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-5">
                <div class="flex items-center gap-3 pb-4 border-b border-slate-100">
                    <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                        <i class="bi bi-shield-lock text-xl"></i>
                    </div>
                    <div>
                        <h2 class="font-heading text-lg font-bold text-slate-900">
                            Ubah Password
                        </h2>
                        <p class="text-xs text-slate-500">
                            Gunakan password minimal 8 karakter untuk keamanan akun
                        </p>
                    </div>
                </div>

                <form action="{{ route('pengaturan.password') }}" method="POST" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Password Saat Ini
                        </label>
                        <div class="flex rounded-xl border overflow-hidden focus-within:ring-2 transition {{ $errors->password->has('current_password') ? 'border-rose-400 focus-within:border-rose-500 focus-within:ring-rose-500/20' : 'border-slate-300 focus-within:border-teal-500 focus-within:ring-teal-500/20' }}">
                            <input type="password"
                                   id="current_password"
                                   name="current_password"
                                   placeholder="Masukkan password saat ini"
                                   autocomplete="current-password"
                                   required
                                   class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white placeholder:text-slate-400 focus:outline-none">
                            <button type="button"
                                    onclick="toggleSettingPassword('current_password', this)"
                                    aria-label="Tampilkan password"
                                    class="px-3.5 bg-slate-50 border-l border-slate-200 text-slate-500 hover:text-slate-700 flex items-center cursor-pointer">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @if ($errors->password->has('current_password'))
                            <p class="text-xs text-rose-600 mt-1.5">{{ $errors->password->first('current_password') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="new_password" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Password Baru
                        </label>
                        <div class="flex rounded-xl border overflow-hidden focus-within:ring-2 transition {{ $errors->password->has('password') ? 'border-rose-400 focus-within:border-rose-500 focus-within:ring-rose-500/20' : 'border-slate-300 focus-within:border-teal-500 focus-within:ring-teal-500/20' }}">
                            <input type="password"
                                   id="new_password"
                                   name="password"
                                   placeholder="Minimal 8 karakter"
                                   autocomplete="new-password"
                                   required
                                   class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white placeholder:text-slate-400 focus:outline-none">
                            <button type="button"
                                    onclick="toggleSettingPassword('new_password', this)"
                                    aria-label="Tampilkan password"
                                    class="px-3.5 bg-slate-50 border-l border-slate-200 text-slate-500 hover:text-slate-700 flex items-center cursor-pointer">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                        @if ($errors->password->has('password'))
                            <p class="text-xs text-rose-600 mt-1.5">{{ $errors->password->first('password') }}</p>
                        @endif
                    </div>

                    <div>
                        <label for="new_password_confirmation" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Konfirmasi Password Baru
                        </label>
                        <div class="flex rounded-xl border border-slate-300 overflow-hidden focus-within:border-teal-500 focus-within:ring-2 focus-within:ring-teal-500/20 transition">
                            <input type="password"
                                   id="new_password_confirmation"
                                   name="password_confirmation"
                                   placeholder="Ulangi password baru"
                                   autocomplete="new-password"
                                   required
                                   class="w-full px-4 py-2.5 text-sm text-slate-800 bg-white placeholder:text-slate-400 focus:outline-none">
                            <button type="button"
                                    onclick="toggleSettingPassword('new_password_confirmation', this)"
                                    aria-label="Tampilkan konfirmasi password"
                                    class="px-3.5 bg-slate-50 border-l border-slate-200 text-slate-500 hover:text-slate-700 flex items-center cursor-pointer">
                                <i class="bi bi-eye"></i>
                            </button>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                            <i class="bi bi-key"></i>
                            <span>Ubah Password</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div>

@endsection

@push('scripts')
<script>
    function toggleSettingPassword(inputId, button) {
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

    (function () {
        const fileInput = document.getElementById('foto');
        const previewImg = document.getElementById('preview-foto-img');
        const previewInitials = document.getElementById('preview-foto-initials');
        const filenameText = document.getElementById('foto-filename');

        if (!fileInput || !previewImg || !previewInitials) return;

        fileInput.addEventListener('change', function () {
            const file = this.files && this.files[0];
            if (!file) return;

            const objectUrl = URL.createObjectURL(file);
            previewImg.src = objectUrl;
            previewImg.classList.remove('hidden');
            previewInitials.classList.add('hidden');

            if (filenameText) {
                filenameText.textContent = 'File dipilih: ' + file.name;
            }
        });
    })();
</script>
@endpush
