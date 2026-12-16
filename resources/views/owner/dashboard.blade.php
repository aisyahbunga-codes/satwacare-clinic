@extends('layouts.app')

@section('content')

    <div class="space-y-6">

        <div>
            <h1 class="font-heading text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                Dashboard Owner
            </h1>
            <p class="text-sm text-slate-500 mt-1">
                Selamat datang, {{ auth()->user()->name }}
            </p>
        </div>

        {{-- Statistik Owner --}}
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-2 gap-5">

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                    <i class="bi bi-wallet2 text-2xl"></i>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Total Pendapatan
                    </p>
                    <h3 class="font-heading text-3xl font-bold text-slate-800 mt-1">
                        Rp {{ number_format($totalPendapatan, 0, ',', '.') }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Akumulasi seluruh invoice lunas
                    </p>
                </div>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6 flex items-center gap-4">
                <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center shrink-0">
                    <i class="bi bi-clipboard-check text-2xl"></i>
                </div>

                <div>
                    <p class="text-xs font-medium text-slate-500 uppercase tracking-wider">
                        Kunjungan Belum Ditagih
                    </p>
                    <h3 class="font-heading text-3xl font-bold text-slate-800 mt-1">
                        {{ $kunjunganBelumDitagih }}
                    </h3>
                    <p class="text-xs text-slate-400 mt-1">
                        Sudah diperiksa, invoice belum dibuat
                    </p>
                </div>
            </div>

        </div>

        {{-- Grafik Pendapatan --}}
        <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm p-6">

            <div class="flex flex-wrap justify-between items-center gap-4 mb-6">
                <div>
                    <h2 class="font-heading text-lg font-bold text-slate-900">
                        Grafik Pendapatan Bulanan
                    </h2>
                    <p class="text-xs text-slate-500 mt-0.5">
                        Pendapatan dari invoice yang sudah lunas
                    </p>
                </div>

                <form method="GET" action="/owner">
                    <div class="flex items-center gap-2.5">
                        <label for="tahun" class="text-xs font-medium text-slate-500">
                            Tahun
                        </label>

                        <select name="tahun"
                                id="tahun"
                                onchange="this.form.submit()"
                                class="rounded-xl border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-700 focus:outline-none focus:border-teal-500 focus:ring-2 focus:ring-teal-500/20">
                            @for ($i = now()->year; $i >= now()->year - 4; $i--)
                                <option value="{{ $i }}"
                                    {{ (int) $tahun === $i ? 'selected' : '' }}>
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </div>
                </form>
            </div>

            <div class="relative h-80 w-full">
                <canvas id="grafikPendapatan"></canvas>
            </div>

        </div>

    </div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const labelBulan = @json($labelBulan);
    const dataPendapatan = @json($dataGrafik);

    const formatRupiah = (angka) => {
        return 'Rp ' + new Intl.NumberFormat('id-ID', {
            maximumFractionDigits: 0
        }).format(angka);
    };

    const canvas = document.getElementById('grafikPendapatan');
    const ctx = canvas.getContext('2d');
    const gradient = ctx.createLinearGradient(0, 0, 0, 320);
    gradient.addColorStop(0, 'rgba(13, 148, 136, 0.25)');
    gradient.addColorStop(1, 'rgba(13, 148, 136, 0.0)');

    new Chart(ctx, {
        type: 'line',

        data: {
            labels: labelBulan,
            datasets: [{
                label: 'Pendapatan',
                data: dataPendapatan,
                borderColor: '#0D9488',
                backgroundColor: gradient,
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#0D9488',
                pointBorderColor: '#FFFFFF',
                pointBorderWidth: 2,
                pointRadius: 4,
                pointHoverRadius: 6
            }]
        },

        options: {
            responsive: true,
            maintainAspectRatio: false,

            plugins: {
                legend: {
                    display: false
                },

                tooltip: {
                    backgroundColor: '#0F172A',
                    padding: 10,
                    cornerRadius: 10,
                    callbacks: {
                        label: function(context) {
                            return formatRupiah(context.raw);
                        }
                    }
                }
            },

            scales: {
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        color: '#64748B'
                    }
                },
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(148, 163, 184, 0.15)'
                    },
                    ticks: {
                        color: '#64748B',
                        callback: function(value) {
                            return formatRupiah(value);
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
