@extends('layouts.app')

@section('content')

    <div class="space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Data Layanan
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola nama dan harga layanan praktik dokter hewan.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <form action="/admin/layanan" method="GET" class="flex items-center gap-2 flex-1 sm:flex-initial">
                    <div class="relative flex-1 sm:w-56">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                            <i class="bi bi-search text-sm"></i>
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ $search ?? '' }}"
                               placeholder="Cari nama layanan..."
                               class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl border border-slate-300 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </div>
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors cursor-pointer">
                        Cari
                    </button>
                </form>

                <a href="/admin/layanan/create"
                   class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-colors">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Layanan</span>
                </a>
            </div>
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

        @if ($errors->any())
            <div class="rounded-xl bg-rose-50 border border-rose-200 px-4 py-3 text-sm text-rose-800">
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold w-20">No.</th>
                            <th class="px-6 py-3.5 font-semibold">Nama Layanan</th>
                            <th class="px-6 py-3.5 font-semibold">Harga</th>
                            <th class="px-6 py-3.5 font-semibold">Status</th>
                            <th class="px-6 py-3.5 font-semibold text-right w-56">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($layanans as $layanan)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-500">
                                    {{ ($layanans->currentPage() - 1) * $layanans->perPage() + $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $layanan->nama_layanan }}
                                </td>

                                <td class="px-6 py-4 font-medium text-slate-700 whitespace-nowrap">
                                    Rp {{ number_format((float) $layanan->harga, 0, ',', '.') }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if ($layanan->aktif)
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                            Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium bg-slate-100 text-slate-600 border border-slate-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span>
                                            Nonaktif
                                        </span>
                                    @endif
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="/admin/layanan/{{ $layanan->id }}/edit"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200/70 transition-colors">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Edit</span>
                                        </a>

                                        <form action="/admin/layanan/{{ $layanan->id }}/toggle-aktif"
                                              method="POST"
                                              onsubmit="return confirm('Yakin ingin mengubah status layanan ini?')">
                                            @csrf
                                            @method('PATCH')

                                            <button type="submit"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium transition-colors cursor-pointer {{ $layanan->aktif ? 'bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200/70' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100 border border-emerald-200/70' }}">
                                                <i class="bi {{ $layanan->aktif ? 'bi-pause-circle' : 'bi-check-circle' }}"></i>
                                                <span>{{ $layanan->aktif ? 'Nonaktifkan' : 'Aktifkan' }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <p class="text-slate-400 text-sm mb-3">
                                        Belum ada data layanan.
                                    </p>
                                    <a href="/admin/layanan/create"
                                       class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-semibold text-white bg-teal-600 hover:bg-teal-700 transition-colors">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Tambah Layanan Pertama</span>
                                    </a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($layanans->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $layanans->links() }}
                </div>
            @endif
        </div>

    </div>

@endsection
