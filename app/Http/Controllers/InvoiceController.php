<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Kunjungan;
use App\Models\Layanan;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status', '');

        // Kunjungan yang sudah diperiksa dan belum memiliki invoice
        $kunjunganSiapInvoice = Kunjungan::with([
            'pasien.pemilik',
            'dokter',
            'rekamMedis',
        ])
            ->whereHas('rekamMedis')
            ->whereDoesntHave('invoice')
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->get();

        // Invoice yang sudah pernah dibuat
        $invoices = Invoice::with([
            'kunjungan.pasien.pemilik',
            'details',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nomor_invoice', 'like', "%{$search}%")
                        ->orWhereHas('kunjungan.pasien', function ($pq) use ($search) {
                            $pq->where('nama_hewan', 'like', "%{$search}%")
                                ->orWhere('no_rm', 'like', "%{$search}%")
                                ->orWhereHas('pemilik', function ($oq) use ($search) {
                                    $oq->where('nama', 'like', "%{$search}%");
                                });
                        });
                });
            })
            ->when(in_array($status, ['lunas', 'belum_bayar'], true), function ($query) use ($status) {
                $query->where('status_pembayaran', $status);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.invoice.index', compact(
            'kunjunganSiapInvoice',
            'invoices',
            'search',
            'status'
        ));
    }

    /**
     * Resolve active services from pivot relation first, falling back to comma-separated string.
     *
     * @return array{layanans: Collection, error: ?string}
     */
    private function resolveLayanansForKunjungan(Kunjungan $kunjungan): array
    {
        $rekamMedis = $kunjungan->rekamMedis;
        $pivotLayanans = $rekamMedis->layanans()->orderBy('nama_layanan')->get();

        if ($pivotLayanans->isNotEmpty()) {
            $nonAktif = $pivotLayanans->where('aktif', false);
            if ($nonAktif->isNotEmpty()) {
                return [
                    'layanans' => collect(),
                    'error' => 'Ada layanan pada rekam medis yang sudah tidak aktif. Periksa data layanan terlebih dahulu.',
                ];
            }

            return [
                'layanans' => $pivotLayanans,
                'error' => null,
            ];
        }

        $namaLayanan = array_values(array_filter(
            array_map('trim', explode(',', $rekamMedis->layanan ?? '')),
            fn ($nama) => $nama !== ''
        ));

        if (empty($namaLayanan)) {
            return [
                'layanans' => collect(),
                'error' => 'Rekam medis belum memiliki layanan.',
            ];
        }

        $layanans = Layanan::whereIn('nama_layanan', $namaLayanan)
            ->where('aktif', true)
            ->orderBy('nama_layanan')
            ->get();

        $layananTidakDitemukan = array_diff(
            $namaLayanan,
            $layanans->pluck('nama_layanan')->all()
        );

        if (! empty($layananTidakDitemukan)) {
            return [
                'layanans' => collect(),
                'error' => 'Ada layanan pada rekam medis yang kosong, tidak ditemukan, atau tidak aktif. Periksa kembali data layanan.',
            ];
        }

        return [
            'layanans' => $layanans,
            'error' => null,
        ];
    }

    public function create($id)
    {
        $kunjungan = Kunjungan::with([
            'pasien.pemilik',
            'dokter',
            'rekamMedis',
        ])
            ->whereHas('rekamMedis')
            ->whereDoesntHave('invoice')
            ->findOrFail($id);

        $resolved = $this->resolveLayanansForKunjungan($kunjungan);

        if ($resolved['error']) {
            return redirect('/admin/invoice')
                ->with('error', $resolved['error']);
        }

        $layanans = $resolved['layanans'];
        $totalHarga = $layanans->sum('harga');

        return view('admin.invoice.create', compact(
            'kunjungan',
            'layanans',
            'totalHarga'
        ));
    }

    public function store(Request $request, $id)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
            'status_pembayaran' => 'required|in:belum_bayar,lunas',
        ]);

        $kunjungan = Kunjungan::with('rekamMedis')
            ->whereHas('rekamMedis')
            ->whereDoesntHave('invoice')
            ->findOrFail($id);

        $resolved = $this->resolveLayanansForKunjungan($kunjungan);

        if ($resolved['error']) {
            return redirect('/admin/invoice')
                ->with('error', $resolved['error']);
        }

        $layanans = $resolved['layanans'];
        $totalHarga = $layanans->sum('harga');

        $invoice = DB::transaction(function () use (
            $kunjungan,
            $layanans,
            $totalHarga,
            $request
        ) {
            $invoice = Invoice::create([
                'kunjungan_id' => $kunjungan->id,
                'nomor_invoice' => 'TEMP-' . Str::uuid(),
                'total_harga' => $totalHarga,
                'metode_pembayaran' => $request->metode_pembayaran,
                'status_pembayaran' => $request->status_pembayaran,
                'tanggal_pembayaran' => $request->status_pembayaran === 'lunas' ? now() : null,
            ]);

            $invoice->nomor_invoice = 'INV-'
                . $invoice->created_at->format('Ymd')
                . '-'
                . str_pad($invoice->id, 6, '0', STR_PAD_LEFT);

            $invoice->save();

            foreach ($layanans as $layanan) {
                $harga = (float) $layanan->harga;

                $invoice->details()->create([
                    'layanan_id' => $layanan->id,
                    'nama_layanan' => $layanan->nama_layanan,
                    'harga_satuan' => $harga,
                    'jumlah' => 1,
                    'subtotal' => $harga,
                ]);
            }

            return $invoice;
        });

        return redirect('/admin/invoice')
            ->with('success', 'Invoice ' . $invoice->nomor_invoice . ' berhasil dibuat.');
    }

    public function show($id)
    {
        $invoice = Invoice::with([
            'kunjungan.pasien.pemilik',
            'kunjungan.dokter',
            'details',
        ])->findOrFail($id);

        return view('admin.invoice.show', compact('invoice'));
    }

    public function tandaiLunas(Request $request, $id)
    {
        $invoice = Invoice::findOrFail($id);

        if ($invoice->status_pembayaran === 'lunas') {
            return back()->with('error', 'Invoice ini sudah berstatus lunas.');
        }

        $validated = $request->validate([
            'metode_pembayaran' => 'nullable|in:tunai,transfer,qris',
        ]);

        $invoice->update([
            'status_pembayaran' => 'lunas',
            'metode_pembayaran' => $validated['metode_pembayaran'] ?? $invoice->metode_pembayaran ?? 'tunai',
            'tanggal_pembayaran' => now(),
        ]);

        return back()->with('success', 'Pembayaran invoice ' . $invoice->nomor_invoice . ' berhasil ditandai lunas.');
    }
}
