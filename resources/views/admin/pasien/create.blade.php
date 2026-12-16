@extends('layouts.app')

@section('content')

    <div class="max-w-2xl space-y-6">

        <div>
            <a href="/admin/pasien"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-teal-600 transition-colors mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Daftar Pasien</span>
            </a>

            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Tambah Pasien
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Tambahkan data pasien hewan baru (No. RM akan dibuat otomatis)
            </p>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

            <form action="/admin/pasien" method="POST" class="space-y-5">
                @csrf

                <div>
                    <label for="nama_hewan" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama Hewan
                    </label>
                    <input type="text"
                           id="nama_hewan"
                           name="nama_hewan"
                           value="{{ old('nama_hewan') }}"
                           placeholder="Masukkan nama hewan"
                           required
                           class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:ring-2 transition {{ $errors->has('nama_hewan') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                    @error('nama_hewan')
                        <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="jenis" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Jenis Hewan
                        </label>
                        <select id="jenis"
                                name="jenis"
                                required
                                class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->has('jenis') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                            <option value="">-- Pilih Jenis Hewan --</option>
                            @foreach (['Kucing', 'Anjing', 'Kelinci', 'Burung', 'Hamster', 'Lainnya'] as $opsiJenis)
                                <option value="{{ $opsiJenis }}" {{ old('jenis') == $opsiJenis ? 'selected' : '' }}>
                                    {{ $opsiJenis }}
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
                               value="{{ old('ras') }}"
                               placeholder="Contoh: Persia / Golden"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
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
                            <option value="Jantan" {{ old('jenis_kelamin') == 'Jantan' ? 'selected' : '' }}>Jantan</option>
                            <option value="Betina" {{ old('jenis_kelamin') == 'Betina' ? 'selected' : '' }}>Betina</option>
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
                               value="{{ old('tanggal_lahir') }}"
                               class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                        @error('tanggal_lahir')
                            <p class="text-xs text-rose-600 mt-1.5">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- PEMILIK -->
                <div>
                    <div class="flex items-center justify-between gap-2 mb-1.5">
                        <label for="pemilik_id" class="block text-sm font-semibold text-slate-700">
                            Pemilik
                        </label>

                        <button type="button"
                                id="btnOpenModalPemilik"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-teal-700 bg-teal-50 hover:bg-teal-100 border border-teal-200/70 transition-colors cursor-pointer">
                            <i class="bi bi-plus-lg"></i>
                            <span>Tambah Pemilik</span>
                        </button>
                    </div>

                    <select id="pemilik_id"
                            name="pemilik_id"
                            required
                            class="w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:ring-2 transition {{ $errors->has('pemilik_id') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-slate-300 focus:border-teal-500 focus:ring-teal-500/20' }}">
                        <option value="">-- Pilih Pemilik --</option>
                        @foreach ($pemiliks as $pemilik)
                            <option value="{{ $pemilik->id }}" {{ old('pemilik_id') == $pemilik->id ? 'selected' : '' }}>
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
                        Simpan
                    </button>
                </div>

            </form>

        </div>

    </div>

    <!-- MODAL TAMBAH PEMILIK (Vanilla JS + Tailwind) -->
    <div id="modalTambahPemilik"
         class="fixed inset-0 z-50 hidden items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs"
         role="dialog"
         aria-modal="true"
         aria-labelledby="modalTambahPemilikLabel">

        <div class="bg-white rounded-2xl border border-slate-200 shadow-xl w-full max-w-md overflow-hidden">

            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <h5 id="modalTambahPemilikLabel" class="font-heading text-lg font-bold text-slate-900">
                    Tambah Pemilik
                </h5>

                <button type="button"
                        id="btnCloseModalPemilik"
                        class="p-1.5 rounded-lg text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer"
                        aria-label="Tutup modal">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div id="modalPemilikError"
                     class="hidden rounded-xl bg-rose-50 border border-rose-200 px-3.5 py-2.5 text-xs text-rose-700"></div>

                <div>
                    <label for="namaPemilik" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Nama
                    </label>
                    <input type="text"
                           id="namaPemilik"
                           placeholder="Masukkan nama pemilik"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                </div>

                <div>
                    <label for="teleponPemilik" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        No. Telepon
                    </label>
                    <input type="text"
                           id="teleponPemilik"
                           placeholder="Masukkan nomor telepon"
                           class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                </div>

                <div>
                    <label for="alamatPemilik" class="block text-sm font-semibold text-slate-700 mb-1.5">
                        Alamat
                    </label>
                    <textarea id="alamatPemilik"
                              rows="3"
                              placeholder="Masukkan alamat pemilik"
                              class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition"></textarea>
                </div>
            </div>

            <div class="px-6 py-4 bg-slate-50 border-t border-slate-100 flex items-center justify-end gap-2.5">
                <button type="button"
                        id="btnCancelModalPemilik"
                        class="px-4 py-2 rounded-xl text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-100 transition-colors cursor-pointer">
                    Batal
                </button>

                <button type="button"
                        id="btnSimpanPemilik"
                        class="px-4 py-2 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                    Simpan
                </button>
            </div>

        </div>

    </div>

@endsection

@push('scripts')
<script>
    (function () {
        const modal = document.getElementById('modalTambahPemilik');
        const btnOpen = document.getElementById('btnOpenModalPemilik');
        const btnClose = document.getElementById('btnCloseModalPemilik');
        const btnCancel = document.getElementById('btnCancelModalPemilik');
        const btnSimpan = document.getElementById('btnSimpanPemilik');
        const errorBox = document.getElementById('modalPemilikError');

        const clearModalError = () => {
            if (!errorBox) return;
            errorBox.classList.add('hidden');
            errorBox.textContent = '';
        };

        const showModalError = (message) => {
            if (!errorBox) return;
            errorBox.textContent = message;
            errorBox.classList.remove('hidden');
        };

        const openModal = () => {
            clearModalError();
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.getElementById('namaPemilik').focus();
        };

        const closeModal = () => {
            clearModalError();
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        };

        btnOpen.addEventListener('click', openModal);
        btnClose.addEventListener('click', closeModal);
        btnCancel.addEventListener('click', closeModal);

        modal.addEventListener('click', function (e) {
            if (e.target === modal) {
                closeModal();
            }
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
                closeModal();
            }
        });

        btnSimpan.addEventListener('click', function () {
            clearModalError();

            const nama = document.getElementById('namaPemilik').value.trim();
            const noTelepon = document.getElementById('teleponPemilik').value.trim();
            const alamat = document.getElementById('alamatPemilik').value.trim();

            if (!nama) {
                showModalError('Nama pemilik wajib diisi.');
                document.getElementById('namaPemilik').focus();
                return;
            }

            btnSimpan.disabled = true;
            btnSimpan.textContent = 'Menyimpan...';

            fetch('/admin/pemilik/from-pasien', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Accept': 'application/json'
                },
                body: JSON.stringify({
                    nama: nama,
                    no_telepon: noTelepon,
                    alamat: alamat
                })
            })
            .then(async response => {
                const data = await response.json();
                if (!response.ok || !data.success) {
                    const firstError = data.errors ? Object.values(data.errors)[0][0] : (data.message || 'Gagal menyimpan data pemilik.');
                    throw new Error(firstError);
                }
                return data;
            })
            .then(data => {
                const dropdown = document.querySelector('select[name="pemilik_id"]');
                const option = document.createElement('option');

                option.value = data.pemilik.id;
                option.text = data.pemilik.nama;

                dropdown.appendChild(option);
                dropdown.value = data.pemilik.id;

                closeModal();

                document.getElementById('namaPemilik').value = '';
                document.getElementById('teleponPemilik').value = '';
                document.getElementById('alamatPemilik').value = '';
            })
            .catch(err => {
                showModalError(err.message || 'Terjadi kesalahan saat menyimpan pemilik.');
            })
            .finally(() => {
                btnSimpan.disabled = false;
                btnSimpan.textContent = 'Simpan';
            });
        });
    })();
</script>
@endpush
