@extends('layouts.app')

@section('content')

    <div class="space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Invoice
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola tagihan dan pembayaran pasien.
                </p>
            </div>
        </div>

        {{-- Pesan error --}}
        @if (session('error'))
            <div data-alert
                 class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 flex items-center justify-between gap-3">
                <div class="flex items-center gap-2.5">
                    <i class="bi bi-exclamation-circle-fill text-rose-600"></i>
                    <span>{{ session('error') }}</span>
                </div>
                <button type="button"
                        onclick="this.closest('[data-alert]').remove()"
                        class="text-rose-600 hover:text-rose-800 p-1 rounded-lg cursor-pointer"
                        aria-label="Tutup">
                    <i class="bi bi-x-lg text-xs"></i>
                </button>
            </div>
        @endif

        {{-- Pesan sukses --}}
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

        {{-- Kunjungan siap dibuatkan invoice --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h2 class="font-heading text-lg font-bold text-slate-900">
                    Kunjungan Siap Ditagih
                </h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Kunjungan yang telah selesai diperiksa dan menunggu pembuatan invoice
                </p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">No.</th>
                            <th class="px-6 py-3.5 font-semibold">Tanggal Kunjungan</th>
                            <th class="px-6 py-3.5 font-semibold">Nama Hewan</th>
                            <th class="px-6 py-3.5 font-semibold">Pemilik</th>
                            <th class="px-6 py-3.5 font-semibold">Dokter</th>
                            <th class="px-6 py-3.5 font-semibold">Layanan</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($kunjunganSiapInvoice as $kunjungan)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-500">{{ $loop->iteration }}</td>

                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $kunjungan->tanggal_kunjungan
                                        ? \Carbon\Carbon::parse($kunjungan->tanggal_kunjungan)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $kunjungan->pasien->nama_hewan ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $kunjungan->pasien->pemilik->nama ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $kunjungan->dokter->name ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $kunjungan->rekamMedis->layanan ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="{{ url('/admin/invoice/' . $kunjungan->id . '/create') }}"
                                       class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-xl text-xs font-semibold bg-teal-600 hover:bg-teal-700 text-white shadow-xs transition-colors">
                                        <i class="bi bi-receipt"></i>
                                        <span>Buat Invoice</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                    Belum ada kunjungan yang siap ditagih.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Daftar invoice yang sudah dibuat --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h2 class="font-heading text-lg font-bold text-slate-900">
                        Riwayat Invoice
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Daftar seluruh invoice yang telah diterbitkan
                    </p>
                </div>

                <form action="/admin/invoice" method="GET" class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                    <div class="relative flex-1 sm:w-56">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                            <i class="bi bi-search text-sm"></i>
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ $search ?? '' }}"
                               placeholder="Cari No. Invoice, hewan..."
                               class="w-full pl-9 pr-3 py-2 text-sm rounded-xl border border-slate-300 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </div>

                    <select name="status"
                            onchange="this.form.submit()"
                            class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                        <option value="">Semua Status</option>
                        <option value="belum_bayar" {{ ($status ?? '') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                        <option value="lunas" {{ ($status ?? '') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                    </select>

                    <button type="submit"
                            class="px-4 py-2 rounded-xl text-sm font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors cursor-pointer">
                        Cari
                    </button>
                </form>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">No.</th>
                            <th class="px-6 py-3.5 font-semibold">Nomor Invoice</th>
                            <th class="px-6 py-3.5 font-semibold">Tanggal Kunjungan</th>
                            <th class="px-6 py-3.5 font-semibold">Nama Hewan</th>
                            <th class="px-6 py-3.5 font-semibold">Total Tagihan</th>
                            <th class="px-6 py-3.5 font-semibold">Status Pembayaran</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($invoices as $invoice)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-500">
                                    {{ ($invoices->currentPage() - 1) * $invoices->perPage() + $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-800 whitespace-nowrap">
                                    {{ $invoice->nomor_invoice }}
                                </td>

                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $invoice->kunjungan?->tanggal_kunjungan
                                        ? \Carbon\Carbon::parse($invoice->kunjungan->tanggal_kunjungan)->format('d/m/Y')
                                        : '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-700 font-medium">
                                    {{ $invoice->kunjungan->pasien->nama_hewan ?? '-' }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-800 whitespace-nowrap">
                                    Rp {{ number_format((float) $invoice->total_harga, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($invoice->status_pembayaran === 'lunas')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Lunas
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-amber-50 text-amber-700 border border-amber-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                            Belum Bayar
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        @if ($invoice->status_pembayaran !== 'lunas')
                                            <form action="{{ url('/admin/invoice/' . $invoice->id . '/lunas') }}"
                                                  method="POST"
                                                  onsubmit="return confirm('Tandai invoice {{ $invoice->nomor_invoice }} sebagai Lunas?')"
                                                  class="inline-block">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200/70 transition-colors cursor-pointer">
                                                    <i class="bi bi-check2-circle"></i>
                                                    <span>Tandai Lunas</span>
                                                </button>
                                            </form>
                                        @endif

                                        <a href="{{ url('/admin/invoice/' . $invoice->id) }}"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-teal-50 text-teal-700 hover:bg-teal-100 border border-teal-200/70 transition-colors">
                                            <i class="bi bi-eye"></i>
                                            <span>Detail</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-slate-400">
                                    Belum ada invoice yang dibuat.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($invoices->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $invoices->links() }}
                </div>
            @endif
        </div>

    </div>

@endsection
