<?php

namespace App\Http\Controllers;

use App\Http\Controllers\UserController;
use App\Models\Invoice;
use App\Models\Kunjungan;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class OwnerController extends Controller
{

    public function dashboard()
    {
        // Total pendapatan dari invoice yang sudah lunas
        $totalPendapatan = Invoice::where(
            'status_pembayaran',
            'lunas'
        )->sum('total_harga');

        // Kunjungan sudah diperiksa tetapi belum dibuatkan invoice
        $kunjunganBelumDitagih = Kunjungan::whereHas('rekamMedis')
            ->whereDoesntHave('invoice')
            ->count();

        // Tahun yang ditampilkan pada grafik
        $tahun = (int) request('tahun', now()->year);

        // Ambil pendapatan lunas berdasarkan bulan pembayaran (kompatibel MySQL & SQLite)
        $pendapatanBulanan = Invoice::where(
            'status_pembayaran',
            'lunas'
        )
            ->whereNotNull('tanggal_pembayaran')
            ->whereYear('tanggal_pembayaran', $tahun)
            ->get(['tanggal_pembayaran', 'total_harga']);

        // Siapkan 12 bulan, termasuk bulan tanpa pendapatan
        $dataGrafik = array_fill(0, 12, 0);

        foreach ($pendapatanBulanan as $item) {
            $bulanIdx = (int) $item->tanggal_pembayaran->month - 1;
            $dataGrafik[$bulanIdx] += (float) $item->total_harga;
        }

        $labelBulan = [
            'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember',
        ];

        return view('owner.dashboard', compact(
            'totalPendapatan',
            'kunjunganBelumDitagih',
            'tahun',
            'labelBulan',
            'dataGrafik'
        ));
    }
}
