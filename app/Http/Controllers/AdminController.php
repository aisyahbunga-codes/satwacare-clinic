<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\Pemilik;
use App\Models\RekamMedis;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalPemilik = Pemilik::count();
        $totalPasien = Pasien::count();

        $kunjunganHariIni = Kunjungan::whereDate('tanggal_kunjungan', today())->count();

        $invoiceBelumLunas = Invoice::where('status_pembayaran', 'belum_bayar')->count();

        $kunjunganTerbaru = Kunjungan::with([
            'pasien.pemilik',
            'dokter',
            'rekamMedis',
        ])
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->take(5)
            ->get();

        $jadwalKontrolMendatang = RekamMedis::with([
            'kunjungan.pasien.pemilik',
            'kunjungan.dokter',
        ])
            ->whereNotNull('tanggal_kontrol')
            ->whereDate('tanggal_kontrol', '>=', today())
            ->orderBy('tanggal_kontrol')
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPemilik',
            'totalPasien',
            'kunjunganHariIni',
            'invoiceBelumLunas',
            'kunjunganTerbaru',
            'jadwalKontrolMendatang'
        ));
    }
}
