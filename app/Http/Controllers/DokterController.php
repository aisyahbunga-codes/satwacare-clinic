<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Layanan;
use App\Models\Pasien;
use App\Models\RekamMedis;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DokterController extends Controller
{
    public function dashboard()
    {
        $kunjungans = Kunjungan::with([
            'pasien.pemilik',
            'dokter',
            'rekamMedis',
        ])
            ->where('dokter_id', Auth::id())
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->get();

        $kunjunganHariIni = Kunjungan::where('dokter_id', Auth::id())
            ->whereDate('tanggal_kunjungan', today())
            ->count();

        $kunjunganBelumDiperiksa = Kunjungan::where('dokter_id', Auth::id())
            ->whereDoesntHave('rekamMedis')
            ->count();

        $totalPasien = Kunjungan::where('dokter_id', Auth::id())
            ->distinct('pasien_id')
            ->count('pasien_id');

        $jadwalKontrolMendatang = RekamMedis::with([
            'kunjungan.pasien.pemilik',
        ])
            ->whereHas('kunjungan', function ($query) {
                $query->where('dokter_id', Auth::id());
            })
            ->whereNotNull('tanggal_kontrol')
            ->whereDate('tanggal_kontrol', '>=', today())
            ->orderBy('tanggal_kontrol')
            ->take(5)
            ->get();

        return view('dokter.dashboard', compact(
            'kunjungans',
            'kunjunganHariIni',
            'kunjunganBelumDiperiksa',
            'totalPasien',
            'jadwalKontrolMendatang'
        ));
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status', '');

        $kunjungans = Kunjungan::with([
            'pasien.pemilik',
            'dokter',
            'rekamMedis',
        ])
            ->where('dokter_id', Auth::id())
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('pasien', function ($pq) use ($search) {
                    $pq->where('nama_hewan', 'like', "%{$search}%")
                        ->orWhere('no_rm', 'like', "%{$search}%")
                        ->orWhereHas('pemilik', function ($oq) use ($search) {
                            $oq->where('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->when($status === 'sudah', fn ($q) => $q->whereHas('rekamMedis'))
            ->when($status === 'belum', fn ($q) => $q->whereDoesntHave('rekamMedis'))
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('dokter.kunjungan.index', compact('kunjungans', 'search', 'status'));
    }

    public function rekamMedis(Request $request)
    {
        $search = trim((string) $request->input('q', ''));

        $pasiens = Pasien::with('pemilik')
            ->whereHas('kunjungans', function ($query) {
                $query->where('dokter_id', Auth::id())
                    ->whereHas('rekamMedis');
            })
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_rm', 'like', "%{$search}%")
                        ->orWhere('nama_hewan', 'like', "%{$search}%")
                        ->orWhere('jenis', 'like', "%{$search}%")
                        ->orWhereHas('pemilik', function ($pq) use ($search) {
                            $pq->where('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->orderBy('nama_hewan')
            ->paginate(10)
            ->withQueryString();

        return view('dokter.rekam_medis.index', compact('pasiens', 'search'));
    }

    public function show($id)
    {
        $kunjungan = Kunjungan::with([
            'pasien.pemilik',
            'dokter',
            'rekamMedis.layanans',
        ])->findOrFail($id);

        return view('dokter.kunjungan.show', compact('kunjungan'));
    }

    public function createRekamMedis($id)
    {
        $kunjungan = Kunjungan::with([
            'pasien.pemilik',
            'dokter',
        ])
            ->where('dokter_id', Auth::id())
            ->findOrFail($id);

        $layanans = Layanan::where('aktif', true)
            ->orderBy('nama_layanan')
            ->get();

        return view('dokter.rekam_medis.create', compact(
            'kunjungan',
            'layanans'
        ));
    }

    public function storeRekamMedis(Request $request, $id)
    {
        $kunjungan = Kunjungan::where('dokter_id', Auth::id())->findOrFail($id);
        $this->saveRekamMedis($request, $kunjungan);

        return redirect('/dokter/kunjungan/' . $kunjungan->id)
            ->with('success', 'Rekam medis berhasil disimpan.');
    }

    public function editRekamMedis($id)
    {
        $kunjungan = Kunjungan::with([
            'pasien.pemilik',
            'dokter',
            'rekamMedis.layanans',
        ])
            ->where('dokter_id', Auth::id())
            ->findOrFail($id);

        $rekamMedis = $kunjungan->rekamMedis;
        abort_if(! $rekamMedis, 404);

        $selectedLayananNames = $rekamMedis->layanans->isNotEmpty()
            ? $rekamMedis->layanans->pluck('nama_layanan')->all()
            : array_values(array_filter(
                array_map('trim', explode(',', $rekamMedis->layanan ?? '')),
                fn ($n) => $n !== ''
            ));

        $layanans = Layanan::where('aktif', true)
            ->orWhereIn('nama_layanan', $selectedLayananNames)
            ->orderBy('nama_layanan')
            ->get();

        return view('dokter.rekam_medis.edit', compact(
            'kunjungan',
            'rekamMedis',
            'layanans',
            'selectedLayananNames'
        ));
    }

    public function updateRekamMedis(Request $request, $id)
    {
        $kunjungan = Kunjungan::where('dokter_id', Auth::id())->findOrFail($id);
        $rekamMedis = RekamMedis::where('kunjungan_id', $kunjungan->id)->firstOrFail();

        $this->saveRekamMedis($request, $kunjungan, $rekamMedis);

        return redirect('/dokter/kunjungan/' . $kunjungan->id)
            ->with('success', 'Rekam medis berhasil diperbarui.');
    }

    private function saveRekamMedis(Request $request, Kunjungan $kunjungan, ?RekamMedis $existing = null): RekamMedis
    {
        $validated = $request->validate([
            'berat_badan' => 'nullable|numeric|min:0',
            'suhu' => 'nullable|numeric|min:0',
            'keluhan' => 'nullable|string',
            'diagnosa' => 'nullable|string',
            'layanan' => 'nullable|array',
            'layanan.*' => 'required|string|distinct',
            'catatan' => 'nullable|string',
            'tanggal_kontrol' => 'nullable|date',
            'catatan_kontrol' => 'nullable|string|max:500',
        ]);

        $selectedNames = array_values(array_unique(array_filter(
            array_map('trim', $validated['layanan'] ?? []),
            fn ($nama) => $nama !== ''
        )));

        $layananTerpilihText = implode(', ', $selectedNames);

        return DB::transaction(function () use ($validated, $kunjungan, $existing, $selectedNames, $layananTerpilihText) {
            $payload = [
                'berat_badan' => $validated['berat_badan'] ?? null,
                'suhu' => $validated['suhu'] ?? null,
                'keluhan' => $validated['keluhan'] ?? null,
                'diagnosa' => $validated['diagnosa'] ?? null,
                'layanan' => $layananTerpilihText,
                'catatan' => $validated['catatan'] ?? null,
                'tanggal_kontrol' => $validated['tanggal_kontrol'] ?? null,
                'catatan_kontrol' => $validated['catatan_kontrol'] ?? null,
            ];

            if ($existing) {
                $existing->update($payload);
                $rekamMedis = $existing;
            } else {
                $rekamMedis = RekamMedis::updateOrCreate(
                    ['kunjungan_id' => $kunjungan->id],
                    $payload
                );
            }

            $layananIds = Layanan::whereIn('nama_layanan', $selectedNames)->pluck('id')->all();
            $rekamMedis->layanans()->sync($layananIds);

            return $rekamMedis;
        });
    }

    public function riwayatRekamMedis($id)
    {
        $pasien = Pasien::with('pemilik')->findOrFail($id);

        $kunjungans = Kunjungan::with([
            'rekamMedis.layanans',
            'dokter',
        ])
            ->where('pasien_id', $pasien->id)
            ->whereHas('rekamMedis')
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->get();

        return view(
            'dokter.pasien.riwayat_rekam_medis',
            compact('pasien', 'kunjungans')
        );
    }
}
