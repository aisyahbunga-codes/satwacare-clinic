@extends('layouts.app')

@section('content')

    <div class="max-w-4xl space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-4 print:hidden">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Detail Invoice
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Informasi lengkap tagihan pasien.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-2.5">
                <a href="/admin/invoice"
                   class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-600 bg-white border border-slate-200 hover:bg-slate-50 transition-colors">
                    <i class="bi bi-arrow-left"></i>
                    <span>Kembali</span>
                </a>

                @if ($invoice->status_pembayaran !== 'lunas')
                    <form action="{{ url('/admin/invoice/' . $invoice->id . '/lunas') }}"
                          method="POST"
                          onsubmit="return confirm('Konfirmasi pelunasan invoice {{ $invoice->nomor_invoice }}?')"
                          class="inline-flex items-center gap-2">
                        @csrf
                        @method('PATCH')
                        <select name="metode_pembayaran"
                                class="rounded-xl border border-slate-300 bg-white px-3 py-2 text-sm text-slate-700 focus:outline-none focus:border-teal-500">
                            <option value="tunai" {{ $invoice->metode_pembayaran === 'tunai' ? 'selected' : '' }}>Tunai</option>
                            <option value="transfer" {{ $invoice->metode_pembayaran === 'transfer' ? 'selected' : '' }}>Transfer</option>
                            <option value="qris" {{ $invoice->metode_pembayaran === 'qris' ? 'selected' : '' }}>QRIS</option>
                        </select>
                        <button type="submit"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 shadow-sm transition-colors cursor-pointer">
                            <i class="bi bi-check2-circle"></i>
                            <span>Tandai Lunas</span>
                        </button>
                    </form>
                @endif

                <button type="button"
                        onclick="window.print()"
                        class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 shadow-sm transition-colors cursor-pointer">
                    <i class="bi bi-printer"></i>
                    <span>Cetak Invoice</span>
                </button>
            </div>
        </div>

        @if (session('error'))
            <div data-alert
                 class="print:hidden rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800 flex items-center justify-between gap-3">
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

        @if (session('success'))
            <div data-alert
                 class="print:hidden rounded-xl bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between gap-3">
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

        <div id="invoice-print"
             class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 sm:p-10 space-y-8">

            {{-- Header invoice --}}
            <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-6">
                <div>
                    <div class="inline-flex items-center gap-2 text-teal-600 font-semibold text-xs uppercase tracking-wider mb-1">
                        <i class="bi bi-heart-pulse-fill"></i>
                        <span>SatwaCare Clinic</span>
                    </div>
                    <h2 class="font-heading text-xl font-bold text-slate-900">
                        KLINIK DOKTER HEWAN
                    </h2>
                    <div class="text-sm text-slate-600 mt-0.5">
                        Layanan Kesehatan &amp; Rekam Medis Hewan
                    </div>
                    <div class="text-xs text-slate-500 mt-2">
                        Jl. Merdeka No. 123 - (021) 555-0123
                    </div>
                </div>

                <div class="sm:text-right space-y-1 text-sm">
                    <h3 class="font-heading text-2xl font-extrabold text-teal-700 tracking-tight">
                        INVOICE
                    </h3>
                    <div>
                        <span class="text-slate-500">Nomor:</span>
                        <strong class="text-slate-800">{{ $invoice->nomor_invoice }}</strong>
                    </div>
                    <div>
                        <span class="text-slate-500">Tanggal Invoice:</span>
                        <span class="text-slate-700">{{ $invoice->created_at?->format('d/m/Y') ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="text-slate-500">Tanggal Kunjungan:</span>
                        <span class="text-slate-700">
                            {{ $invoice->kunjungan?->tanggal_kunjungan
                                ? \Carbon\Carbon::parse($invoice->kunjungan->tanggal_kunjungan)->format('d/m/Y')
                                : '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            {{-- Informasi pasien --}}
            <div>
                <h4 class="font-heading text-base font-bold text-slate-900 mb-3">
                    Informasi Pasien
                </h4>

                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4">
                    <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                        <div class="text-xs text-slate-500">No. RM</div>
                        <div class="font-semibold text-slate-800 mt-0.5">
                            {{ $invoice->kunjungan?->pasien?->no_rm ?? '-' }}
                        </div>
                    </div>

                    <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                        <div class="text-xs text-slate-500">Nama Hewan</div>
                        <div class="font-semibold text-slate-800 mt-0.5">
                            {{ $invoice->kunjungan?->pasien?->nama_hewan ?? '-' }}
                        </div>
                    </div>

                    <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                        <div class="text-xs text-slate-500">Nama Pemilik</div>
                        <div class="font-semibold text-slate-800 mt-0.5">
                            {{ $invoice->kunjungan?->pasien?->pemilik?->nama ?? '-' }}
                        </div>
                    </div>

                    <div class="rounded-xl bg-slate-50/80 border border-slate-100 p-3.5">
                        <div class="text-xs text-slate-500">Dokter</div>
                        <div class="font-semibold text-slate-800 mt-0.5">
                            {{ $invoice->kunjungan?->dokter?->name ?? '-' }}
                        </div>
                    </div>
                </div>
            </div>

            {{-- Rincian tagihan --}}
            <div>
                <h4 class="font-heading text-base font-bold text-slate-900 mb-3">
                    Rincian Tagihan
                </h4>

                <div class="overflow-x-auto rounded-xl border border-slate-200/80">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Nama Layanan</th>
                                <th class="px-5 py-3 font-semibold text-center">Jumlah</th>
                                <th class="px-5 py-3 font-semibold text-right">Harga Satuan</th>
                                <th class="px-5 py-3 font-semibold text-right">Subtotal</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 text-sm">
                            @forelse ($invoice->details as $detail)
                                <tr>
                                    <td class="px-5 py-3.5 font-medium text-slate-800">{{ $detail->nama_layanan }}</td>
                                    <td class="px-5 py-3.5 text-center text-slate-600">{{ $detail->jumlah }}</td>
                                    <td class="px-5 py-3.5 text-right text-slate-600 whitespace-nowrap">
                                        Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5 text-right font-semibold text-slate-800 whitespace-nowrap">
                                        Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-6 text-center text-slate-400">
                                        Belum ada rincian tagihan.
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
                                    Rp {{ number_format((float) $invoice->total_harga, 0, ',', '.') }}
                                </th>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>

            {{-- Informasi pembayaran --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-2">
                <div class="rounded-xl border border-slate-200/70 p-4">
                    <h5 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">
                        Metode Pembayaran
                    </h5>
                    <p class="font-semibold text-slate-800 text-sm">
                        @switch($invoice->metode_pembayaran)
                            @case('tunai')
                                Tunai / Cash
                                @break
                            @case('transfer')
                                Transfer Bank
                                @break
                            @case('qris')
                                QRIS
                                @break
                            @default
                                -
                        @endswitch
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200/70 p-4">
                    <h5 class="text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">
                        Status Pembayaran
                    </h5>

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

                    <div class="mt-2.5 text-xs text-slate-500">
                        Tanggal Pembayaran:
                        <span class="font-medium text-slate-700">
                            {{ $invoice->tanggal_pembayaran?->format('d/m/Y H:i') ?? '-' }}
                        </span>
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            <div class="text-center text-xs text-slate-400">
                Terima kasih telah mempercayakan kesehatan hewan kesayangan Anda.
            </div>

        </div>

    </div>

    <style>
        @media print {
            body * {
                visibility: hidden;
            }

            #invoice-print,
            #invoice-print * {
                visibility: visible;
            }

            #invoice-print {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                box-shadow: none !important;
                border: none !important;
            }

            @page {
                size: A4;
                margin: 15mm;
            }
        }
    </style>

@endsection
