@extends('layouts.app')

@section('content')

    <div class="max-w-4xl space-y-6">

        {{-- Header --}}
        <div>
            <a href="/admin/invoice"
               class="inline-flex items-center gap-1.5 text-sm font-medium text-slate-500 hover:text-teal-600 transition-colors mb-3">
                <i class="bi bi-arrow-left"></i>
                <span>Kembali ke Invoice</span>
            </a>

            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Buat Invoice
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Periksa data kunjungan dan tagihan sebelum membuat invoice.
            </p>
        </div>

        {{-- Pesan Error --}}
        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3.5 text-sm text-rose-800">
                <div class="font-semibold flex items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
                    <span>Periksa kembali data berikut:</span>
                </div>
                <ul class="list-disc list-inside mt-2 space-y-0.5 text-rose-700">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ url('/admin/invoice/' . $kunjungan->id) }}" method="POST" class="space-y-6">
            @csrf

            {{-- Informasi Kunjungan & Rincian Tagihan --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">

                <div>
                    <h2 class="font-heading text-lg font-bold text-slate-900 mb-4">
                        Informasi Kunjungan
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                            <p class="text-xs text-slate-500">Nama Hewan</p>
                            <p class="font-semibold text-slate-800 mt-0.5">
                                {{ $kunjungan->pasien->nama_hewan ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                            <p class="text-xs text-slate-500">Pemilik</p>
                            <p class="font-semibold text-slate-800 mt-0.5">
                                {{ $kunjungan->pasien->pemilik->nama ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                            <p class="text-xs text-slate-500">Dokter</p>
                            <p class="font-semibold text-slate-800 mt-0.5">
                                {{ $kunjungan->dokter->name ?? '-' }}
                            </p>
                        </div>

                        <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                            <p class="text-xs text-slate-500">Tanggal Kunjungan</p>
                            <p class="font-semibold text-slate-800 mt-0.5">
                                {{ $kunjungan->tanggal_kunjungan
                                    ? \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d/m/Y')
                                    : '-' }}
                            </p>
                        </div>
                    </div>
                </div>

                <hr class="border-slate-100">

                {{-- Rincian Tagihan --}}
                <div>
                    <h2 class="font-heading text-lg font-bold text-slate-900 mb-4">
                        Rincian Tagihan
                    </h2>

                    <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                                <tr>
                                    <th class="px-5 py-3 font-semibold">Nama Layanan</th>
                                    <th class="px-5 py-3 font-semibold text-right">Harga</th>
                                    <th class="px-5 py-3 font-semibold text-center">Jumlah</th>
                                    <th class="px-5 py-3 font-semibold text-right">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-slate-100 text-sm">
                                @forelse ($layanans as $layanan)
                                    <tr>
                                        <td class="px-5 py-3.5 text-slate-800 font-medium">
                                            {{ $layanan->nama_layanan }}
                                        </td>

                                        <td class="px-5 py-3.5 text-right text-slate-600 whitespace-nowrap">
                                            Rp {{ number_format((float) $layanan->harga, 0, ',', '.') }}
                                        </td>

                                        <td class="px-5 py-3.5 text-center text-slate-600">
                                            1
                                        </td>

                                        <td class="px-5 py-3.5 text-right font-semibold text-slate-800 whitespace-nowrap">
                                            Rp {{ number_format((float) $layanan->harga, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="px-5 py-6 text-center text-slate-400">
                                            Tidak ada layanan yang tersedia untuk ditagihkan.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                            <tfoot class="bg-slate-50 border-t border-slate-200/80 text-sm">
                                <tr>
                                    <th colspan="3" class="px-5 py-3.5 text-right font-semibold text-slate-700">
                                        Total Tagihan
                                    </th>
                                    <th class="px-5 py-3.5 text-right font-heading font-bold text-teal-700 text-base whitespace-nowrap">
                                        Rp {{ number_format((float) $totalHarga, 0, ',', '.') }}
                                    </th>
                                </tr>
                            </tfoot>
                        </table>
                    </div>

                    <div class="mt-4 rounded-xl bg-teal-50/80 border border-teal-200/70 px-4 py-3 text-sm text-teal-800 flex items-start gap-2.5">
                        <i class="bi bi-info-circle-fill text-teal-600 mt-0.5 shrink-0"></i>
                        <div>
                            <strong class="font-semibold">Perhatian:</strong>
                            Harga setiap layanan akan disimpan sebagai rincian invoice saat Admin mengonfirmasi pembuatan invoice.
                        </div>
                    </div>
                </div>

            </div>

            {{-- Informasi Pembayaran --}}
            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

                <h2 class="font-heading text-lg font-bold text-slate-900 mb-4">
                    Informasi Pembayaran
                </h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                    {{-- Metode Pembayaran --}}
                    <div>
                        <label for="metode_pembayaran" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Metode Pembayaran <span class="text-rose-500">*</span>
                        </label>

                        <select name="metode_pembayaran"
                                id="metode_pembayaran"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                            <option value="">-- Pilih Metode Pembayaran --</option>
                            <option value="tunai" {{ old('metode_pembayaran') === 'tunai' ? 'selected' : '' }}>
                                Tunai / Cash
                            </option>
                            <option value="transfer" {{ old('metode_pembayaran') === 'transfer' ? 'selected' : '' }}>
                                Transfer Bank
                            </option>
                            <option value="qris" {{ old('metode_pembayaran') === 'qris' ? 'selected' : '' }}>
                                QRIS
                            </option>
                        </select>
                    </div>

                    {{-- Status Pembayaran --}}
                    <div>
                        <label for="status_pembayaran" class="block text-sm font-semibold text-slate-700 mb-1.5">
                            Status Pembayaran <span class="text-rose-500">*</span>
                        </label>

                        <select name="status_pembayaran"
                                id="status_pembayaran"
                                required
                                class="w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-800 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20 transition">
                            <option value="belum_bayar" {{ old('status_pembayaran', 'belum_bayar') === 'belum_bayar' ? 'selected' : '' }}>
                                Belum Bayar
                            </option>
                            <option value="lunas" {{ old('status_pembayaran') === 'lunas' ? 'selected' : '' }}>
                                Lunas
                            </option>
                        </select>

                        <p class="text-xs text-slate-400 mt-1.5">
                            Pilih Lunas hanya jika pembayaran sudah diterima.
                        </p>
                    </div>

                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="flex items-center justify-end gap-3">
                <a href="/admin/invoice"
                   class="px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-slate-100 hover:bg-slate-200 transition-colors">
                    Batal
                </a>

                <button type="submit"
                        class="px-5 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                    Konfirmasi dan Simpan Invoice
                </button>
            </div>

        </form>

    </div>

@endsection
