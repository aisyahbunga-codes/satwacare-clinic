<?php

namespace App\Http\Controllers;

use App\Models\DetailGajiAdmin;
use App\Models\DetailGajiDokter;
use App\Models\Invoice;
use App\Models\Kunjungan;
use App\Models\PengaturanGajiAdmin;
use App\Models\PengeluaranOperasional;
use App\Models\TutupBuku;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class LaporanKeuanganController extends Controller
{
    private const DEFAULT_TARIF_DOKTER = 20000;

    /**
     * Hitung seluruh ringkasan keuangan untuk periode bulan & tahun tertentu.
     */
    private function hitungRingkasanPeriode(int $bulan, int $tahun): array
    {
        $tanggalMulai = Carbon::create($tahun, $bulan, 1)->startOfMonth();
        $tanggalAkhir = $tanggalMulai->copy()->endOfMonth();
        $periodeBulan = $tanggalMulai->toDateString();

        $tutupBuku = TutupBuku::whereDate('periode_bulan', $periodeBulan)->first();
        $sudahDitutup = $tutupBuku !== null;

        // 1. Pendapatan dari invoice lunas
        $invoices = Invoice::where('status_pembayaran', 'lunas')
            ->whereBetween('tanggal_pembayaran', [$tanggalMulai, $tanggalAkhir])
            ->with('kunjungan.pasien.pemilik')
            ->orderByDesc('tanggal_pembayaran')
            ->get();

        $totalPendapatan = $sudahDitutup
            ? $tutupBuku->total_pendapatan
            : $invoices->sum('total_harga');

        $jumlahTransaksi = $invoices->count();

        // 2. Perhitungan gaji dokter (otomatis Rp 20.000/pasien jika tarif belum dikustomisasi)
        if ($sudahDitutup) {
            $gajiDokters = DetailGajiDokter::whereDate('periode_bulan', $periodeBulan)
                ->get()
                ->map(function ($detail) {
                    return [
                        'dokter_id' => $detail->dokter_id,
                        'nama_dokter' => $detail->nama_dokter_snapshot,
                        'jumlah_kunjungan' => $detail->jumlah_kunjungan,
                        'tarif' => $detail->tarif_per_kunjungan,
                        'total_gaji' => $detail->total_gaji,
                    ];
                });
        } else {
            $dokters = User::where('role', 'dokter')
                ->with('tarifJasaDokter')
                ->orderBy('name')
                ->get();

            $gajiDokters = $dokters->map(function ($dokter) use ($tanggalMulai, $tanggalAkhir) {
                $jumlahKunjungan = Kunjungan::where('dokter_id', $dokter->id)
                    ->whereBetween('tanggal_kunjungan', [
                        $tanggalMulai->toDateString(),
                        $tanggalAkhir->toDateString(),
                    ])
                    ->whereHas('rekamMedis')
                    ->count();

                $tarif = (float) ($dokter->tarifJasaDokter->tarif_per_kunjungan ?? self::DEFAULT_TARIF_DOKTER);

                return [
                    'dokter_id' => $dokter->id,
                    'nama_dokter' => $dokter->name,
                    'jumlah_kunjungan' => $jumlahKunjungan,
                    'tarif' => $tarif,
                    'total_gaji' => $jumlahKunjungan * $tarif,
                ];
            });
        }

        $totalGajiDokter = $sudahDitutup
            ? $tutupBuku->total_gaji_dokter
            : $gajiDokters->sum('total_gaji');

        // 3. Perhitungan gaji admin
        if ($sudahDitutup) {
            $gajiAdmins = DetailGajiAdmin::whereDate('periode_bulan', $periodeBulan)
                ->get()
                ->map(function ($detail) {
                    return [
                        'admin_id' => $detail->admin_id,
                        'nama_admin' => $detail->nama_admin_snapshot,
                        'gaji_bulanan' => $detail->gaji_bulanan,
                    ];
                });
        } else {
            $admins = User::where('role', 'admin')
                ->with('pengaturanGajiAdmin')
                ->orderBy('name')
                ->get();

            $gajiAdmins = $admins->map(function ($admin) {
                $gaji = $admin->pengaturanGajiAdmin->gaji_bulanan ?? 0;

                return [
                    'admin_id' => $admin->id,
                    'nama_admin' => $admin->name,
                    'gaji_bulanan' => $gaji,
                ];
            });
        }

        $totalGajiAdmin = $sudahDitutup
            ? $tutupBuku->total_gaji_admin
            : $gajiAdmins->sum('gaji_bulanan');

        // 4. Pengeluaran operasional
        $pengeluaran = PengeluaranOperasional::whereBetween('tanggal', [
            $tanggalMulai->toDateString(),
            $tanggalAkhir->toDateString(),
        ])
            ->orderBy('tanggal')
            ->get();

        $totalPengeluaranOperasional = $sudahDitutup
            ? $tutupBuku->total_pengeluaran_operasional
            : $pengeluaran->sum('jumlah');

        // 5. Pendapatan bersih
        $pendapatanBersih = $sudahDitutup
            ? $tutupBuku->pendapatan_bersih
            : ($totalPendapatan - $totalGajiDokter - $totalGajiAdmin - $totalPengeluaranOperasional);

        return compact(
            'bulan',
            'tahun',
            'tanggalMulai',
            'tanggalAkhir',
            'periodeBulan',
            'totalPendapatan',
            'jumlahTransaksi',
            'invoices',
            'gajiDokters',
            'totalGajiDokter',
            'gajiAdmins',
            'totalGajiAdmin',
            'pengeluaran',
            'totalPengeluaranOperasional',
            'pendapatanBersih',
            'sudahDitutup',
            'tutupBuku'
        );
    }

    private function authorizeOwner(): void
    {
        abort_unless(Auth::check() && Auth::user()->role === 'owner', 403);
    }

    private function redirectPeriode(int $bulan, int $tahun, string $type, string $message)
    {
        return redirect('/owner/laporan-keuangan?' . http_build_query([
            'bulan' => $bulan,
            'tahun' => $tahun,
        ]))->with($type, $message);
    }

    public function index(Request $request)
    {
        $this->authorizeOwner();

        $bulan = (int) $request->input('bulan', now()->month);
        $tahun = (int) $request->input('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12 || $tahun < 2020 || $tahun > 2100) {
            return redirect('/owner/laporan-keuangan')
                ->with('error', 'Periode laporan tidak valid.');
        }

        $data = $this->hitungRingkasanPeriode($bulan, $tahun);
        $data['riwayatTutupBuku'] = TutupBuku::orderByDesc('periode_bulan')->get();

        return view('owner.laporan-keuangan.index', $data);
    }

    public function simpanGajiAdmin(Request $request)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'admin_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'admin'),
            ],
            'gaji_bulanan' => ['required', 'numeric', 'min:0'],
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2020,2100'],
        ]);

        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];
        $periodeBulan = Carbon::create($tahun, $bulan, 1)->startOfMonth()->toDateString();

        if (TutupBuku::whereDate('periode_bulan', $periodeBulan)->exists()) {
            return $this->redirectPeriode($bulan, $tahun, 'error', 'Periode ini sudah tutup buku dan tidak dapat diubah.');
        }

        PengaturanGajiAdmin::updateOrCreate(
            ['admin_id' => $validated['admin_id']],
            ['gaji_bulanan' => $validated['gaji_bulanan']]
        );

        return $this->redirectPeriode($bulan, $tahun, 'success', 'Gaji admin berhasil disimpan.');
    }

    public function simpanPengeluaran(Request $request)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'kategori' => ['required', 'string', 'max:255'],
            'jumlah' => ['required', 'numeric', 'min:0'],
            'keterangan' => ['nullable', 'string'],
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2020,2100'],
        ]);

        $tanggal = Carbon::parse($validated['tanggal']);
        $periodeTanggal = $tanggal->copy()->startOfMonth()->toDateString();

        $bulanRedirect = (int) ($validated['bulan'] ?? $tanggal->month);
        $tahunRedirect = (int) ($validated['tahun'] ?? $tanggal->year);

        if (TutupBuku::whereDate('periode_bulan', $periodeTanggal)->exists()) {
            return $this->redirectPeriode($bulanRedirect, $tahunRedirect, 'error', 'Bulan pada tanggal pengeluaran tersebut sudah tutup buku.');
        }

        PengeluaranOperasional::create([
            'tanggal' => $tanggal->toDateString(),
            'kategori' => $validated['kategori'],
            'jumlah' => $validated['jumlah'],
            'keterangan' => $validated['keterangan'] ?? null,
        ]);

        return $this->redirectPeriode($tanggal->month, $tanggal->year, 'success', 'Pengeluaran operasional berhasil ditambahkan.');
    }

    public function hapusPengeluaran(Request $request, $id)
    {
        $this->authorizeOwner();

        $pengeluaran = PengeluaranOperasional::findOrFail($id);
        $tanggal = Carbon::parse($pengeluaran->tanggal);
        $periodeTanggal = $tanggal->copy()->startOfMonth()->toDateString();

        $bulan = (int) $request->input('bulan', $tanggal->month);
        $tahun = (int) $request->input('tahun', $tanggal->year);

        if (TutupBuku::whereDate('periode_bulan', $periodeTanggal)->exists()) {
            return $this->redirectPeriode($bulan, $tahun, 'error', 'Pengeluaran pada periode yang sudah tutup buku tidak dapat dihapus.');
        }

        $pengeluaran->delete();

        return $this->redirectPeriode($bulan, $tahun, 'success', 'Pengeluaran operasional berhasil dihapus.');
    }

    public function tutupBuku(Request $request)
    {
        $this->authorizeOwner();

        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'between:2020,2100'],
        ]);

        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];
        $data = $this->hitungRingkasanPeriode($bulan, $tahun);

        if ($data['sudahDitutup']) {
            return $this->redirectPeriode($bulan, $tahun, 'error', 'Periode ini sudah pernah ditutup.');
        }

        DB::transaction(function () use ($data) {
            TutupBuku::create([
                'periode_bulan' => $data['periodeBulan'],
                'total_pendapatan' => $data['totalPendapatan'],
                'total_gaji_dokter' => $data['totalGajiDokter'],
                'total_gaji_admin' => $data['totalGajiAdmin'],
                'total_pengeluaran_operasional' => $data['totalPengeluaranOperasional'],
                'pendapatan_bersih' => $data['pendapatanBersih'],
                'ditutup_oleh' => Auth::id(),
                'tanggal_tutup' => now(),
            ]);

            foreach ($data['gajiDokters'] as $dokter) {
                DetailGajiDokter::create([
                    'dokter_id' => $dokter['dokter_id'],
                    'nama_dokter_snapshot' => $dokter['nama_dokter'],
                    'periode_bulan' => $data['periodeBulan'],
                    'jumlah_kunjungan' => $dokter['jumlah_kunjungan'],
                    'tarif_per_kunjungan' => $dokter['tarif'],
                    'total_gaji' => $dokter['total_gaji'],
                ]);
            }

            foreach ($data['gajiAdmins'] as $admin) {
                DetailGajiAdmin::create([
                    'admin_id' => $admin['admin_id'],
                    'nama_admin_snapshot' => $admin['nama_admin'],
                    'periode_bulan' => $data['periodeBulan'],
                    'gaji_bulanan' => $admin['gaji_bulanan'],
                ]);
            }
        });

        return $this->redirectPeriode($bulan, $tahun, 'success', 'Tutup buku periode berhasil disimpan.');
    }
}
