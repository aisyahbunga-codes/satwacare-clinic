@extends('layouts.app')

@section('content')

    <div class="space-y-6">

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                    Rekam Medis
                </h1>
                <p class="text-sm text-slate-500 mt-1">
                    Daftar pasien yang memiliki rekam medis
                </p>
            </div>

            <form action="/dokter/rekam-medis" method="GET" class="flex items-center gap-2 w-full sm:w-auto">
                <div class="relative flex-1 sm:w-64">
                    <span class="absolute inset-y-0 left-0 pl-3 flex items-center text-slate-400 pointer-events-none">
                        <i class="bi bi-search text-sm"></i>
                    </span>
                    <input type="text"
                           name="q"
                           value="{{ $search ?? '' }}"
                           placeholder="Cari No. RM, hewan, pemilik..."
                           class="w-full pl-9 pr-3 py-2 text-sm rounded-xl border border-slate-300 bg-white text-slate-800 placeholder:text-slate-400 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                </div>
                <button type="submit"
                        class="px-4 py-2 rounded-xl text-sm font-semibold text-white bg-teal-600 hover:bg-teal-700 transition-colors cursor-pointer">
                    Cari
                </button>
            </form>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                        <tr>
                            <th class="px-6 py-3.5 font-semibold">No</th>
                            <th class="px-6 py-3.5 font-semibold">No. RM</th>
                            <th class="px-6 py-3.5 font-semibold">Nama Hewan</th>
                            <th class="px-6 py-3.5 font-semibold">Jenis</th>
                            <th class="px-6 py-3.5 font-semibold">Ras</th>
                            <th class="px-6 py-3.5 font-semibold">Jenis Kelamin</th>
                            <th class="px-6 py-3.5 font-semibold">Pemilik</th>
                            <th class="px-6 py-3.5 font-semibold text-right">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-slate-100 text-sm">
                        @php
                            $avatarColors = [
                                'bg-teal-100 text-teal-700',
                                'bg-amber-100 text-amber-700',
                                'bg-emerald-100 text-emerald-700',
                                'bg-sky-100 text-sky-700',
                                'bg-rose-100 text-rose-700',
                            ];
                        @endphp

                        @forelse ($pasiens as $pasien)
                            @php
                                $namaHewan = $pasien->nama_hewan ?? '-';
                                $inisialHewan = $namaHewan !== '-' ? mb_strtoupper(mb_substr($namaHewan, 0, 1)) : '?';
                                $warnaAvatar = $avatarColors[$loop->index % count($avatarColors)];
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="px-6 py-4 text-slate-500">
                                    {{ ($pasiens->currentPage() - 1) * $pasiens->perPage() + $loop->iteration }}
                                </td>

                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2.5 py-1 rounded-lg text-xs font-semibold bg-slate-100 text-slate-700">
                                        {{ $pasien->no_rm ?? '-' }}
                                    </span>
                                </td>

                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="w-8 h-8 rounded-full {{ $warnaAvatar }} font-semibold text-xs flex items-center justify-center shrink-0">
                                            {{ $inisialHewan }}
                                        </span>
                                        <span class="font-semibold text-slate-800">
                                            {{ $namaHewan }}
                                        </span>
                                    </div>
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $pasien->jenis ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $pasien->ras ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $pasien->jenis_kelamin ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-slate-600">
                                    {{ $pasien->pemilik->nama ?? '-' }}
                                </td>

                                <td class="px-6 py-4 text-right whitespace-nowrap">
                                    <a href="/dokter/pasien/{{ $pasien->id }}/riwayat-rekam-medis"
                                       class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold bg-teal-50 text-teal-700 hover:bg-teal-100 border border-teal-200/70 transition-colors">
                                        <i class="bi bi-clock-history"></i>
                                        <span>Riwayat</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-10 text-center text-slate-400">
                                    Belum ada pasien yang memiliki rekam medis.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($pasiens->hasPages())
                <div class="px-6 py-4 border-t border-slate-100">
                    {{ $pasiens->links() }}
                </div>
            @endif
        </div>

    </div>

@endsection
