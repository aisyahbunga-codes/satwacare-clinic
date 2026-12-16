<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\Pasien;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KunjunganController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));
        $status = $request->input('status', '');

        $kunjungans = Kunjungan::with([
            'pasien.pemilik',
            'dokter',
            'rekamMedis',
        ])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('pasien', function ($pq) use ($search) {
                        $pq->where('nama_hewan', 'like', "%{$search}%")
                            ->orWhere('no_rm', 'like', "%{$search}%")
                            ->orWhereHas('pemilik', function ($oq) use ($search) {
                                $oq->where('nama', 'like', "%{$search}%");
                            });
                    })->orWhereHas('dokter', function ($dq) use ($search) {
                        $dq->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->when($status === 'sudah', fn ($q) => $q->whereHas('rekamMedis'))
            ->when($status === 'belum', fn ($q) => $q->whereDoesntHave('rekamMedis'))
            ->latest('tanggal_kunjungan')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kunjungan.index', compact('kunjungans', 'search', 'status'));
    }

    public function create()
    {
        $pasiens = Pasien::with('pemilik')->orderBy('nama_hewan')->get();
        $dokters = User::where('role', 'dokter')->orderBy('name')->get();

        return view('admin.kunjungan.create', compact('pasiens', 'dokters'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pasien_id' => ['required', 'exists:pasiens,id'],
            'dokter_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'dokter'),
            ],
        ]);

        Kunjungan::create([
            'pasien_id' => $validated['pasien_id'],
            'dokter_id' => $validated['dokter_id'],
            'tanggal_kunjungan' => now()->toDateString(),
        ]);

        return redirect('/admin/kunjungan')
            ->with('success', 'Kunjungan baru berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);
        $pasiens = Pasien::with('pemilik')->orderBy('nama_hewan')->get();
        $dokters = User::where('role', 'dokter')->orderBy('name')->get();

        return view('admin.kunjungan.edit', compact('kunjungan', 'pasiens', 'dokters'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'pasien_id' => ['required', 'exists:pasiens,id'],
            'dokter_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', 'dokter'),
            ],
        ]);

        $kunjungan = Kunjungan::findOrFail($id);
        $kunjungan->update([
            'pasien_id' => $validated['pasien_id'],
            'dokter_id' => $validated['dokter_id'],
        ]);

        return redirect('/admin/kunjungan')
            ->with('success', 'Data kunjungan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $kunjungan = Kunjungan::findOrFail($id);

        if ($kunjungan->rekamMedis()->exists() || $kunjungan->invoice()->exists()) {
            return redirect('/admin/kunjungan')
                ->with('error', 'Kunjungan tidak dapat dihapus karena sudah memiliki rekam medis atau invoice.');
        }

        $kunjungan->delete();

        return redirect('/admin/kunjungan')
            ->with('success', 'Data kunjungan berhasil dihapus.');
    }
}
