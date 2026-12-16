@extends('layouts.app')

@section('content')

    <div class="space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Daftar Pemilik
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Kelola data pemilik hewan
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
                <form action="/admin/pemilik" method="GET" class="flex items-center gap-2 flex-1 sm:flex-initial">
                    <div class="relative flex-1 sm:w-60">
                        <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                            <i class="bi bi-search text-sm"></i>
                        </span>
                        <input type="text"
                               name="q"
                               value="{{ $search ?? '' }}"
                               placeholder="Cari nama, telepon, alamat..."
                               class="w-full pl-9 pr-3 py-2.5 text-sm rounded-xl border border-slate-300 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                    </div>
                    <button type="submit"
                            class="px-4 py-2.5 rounded-xl text-sm font-semibold text-slate-700 bg-white border border-slate-300 hover:bg-slate-50 transition-colors cursor-pointer">
                        Cari
                    </button>
                </form>

                <a href="/admin/pemilik/create"
                   class="inline-flex items-center gap-2 bg-teal-600 hover:bg-teal-700 text-white text-sm font-semibold px-4 py-2.5 rounded-xl shadow-sm transition-colors">
                    <i class="bi bi-plus-lg"></i>
                    <span>Tambah Pemilik</span>
                </a>
            </div>
        </div>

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

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">No</th>
                            <th class="px-6 py-3.5 font-semibold">Nama</th>
                            <th class="px-6 py-3.5 font-semibold">No. Telepon</th>
                            <th class="px-6 py-3.5 font-semibold">Alamat</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @forelse ($pemiliks as $pemilik)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-500">
                                    {{ ($pemiliks->currentPage() - 1) * $pemiliks->perPage() + $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 font-semibold text-slate-800">
                                    {{ $pemilik->nama }}
                                </td>

                                <td class="px-6 py-4 text-slate-600 whitespace-nowrap">
                                    {{ $pemilik->no_telepon ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $pemilik->alamat ?? '-' }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-2">
                                        <a href="/admin/pemilik/{{ $pemilik->id }}/edit"
                                           title="Edit"
                                           class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-amber-50 text-amber-700 hover:bg-amber-100 border border-amber-200/70 transition-colors">
                                            <i class="bi bi-pencil-square"></i>
                                            <span>Edit</span>
                                        </a>

                                        <form action="/admin/pemilik/{{ $pemilik->id }}"
                                              method="POST"
                                              class="inline-block">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    onclick="return confirm('Yakin ingin menghapus pemilik ini?')"
                                                    title="Hapus"
                                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-rose-50 text-rose-700 hover:bg-rose-100 border border-rose-200/70 transition-colors cursor-pointer">
                                                <i class="bi bi-trash"></i>
                                                <span>Hapus</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-slate-400">
                                    Belum ada data pemilik.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pemiliks->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $pemiliks->links() }}
                </div>
            @endif
        </div>

    </div>

@endsection
