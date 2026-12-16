<?php

namespace App\Http\Controllers;

use App\Models\Pasien;
use App\Models\Pemilik;
use Illuminate\Http\Request;

class PasienController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));

        $pasiens = Pasien::with('pemilik')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_rm', 'like', "%{$search}%")
                        ->orWhere('nama_hewan', 'like', "%{$search}%")
                        ->orWhere('jenis', 'like', "%{$search}%")
                        ->orWhere('ras', 'like', "%{$search}%")
                        ->orWhereHas('pemilik', function ($pq) use ($search) {
                            $pq->where('nama', 'like', "%{$search}%");
                        });
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pasien.index', compact('pasiens', 'search'));
    }

    public function create()
    {
        $pemiliks = Pemilik::orderBy('nama')->get();

        return view('admin.pasien.create', compact('pemiliks'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pemilik_id' => 'required|exists:pemiliks,id',
            'nama_hewan' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'ras' => 'nullable|string|max:100',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'tanggal_lahir' => 'nullable|date',
        ]);

        Pasien::create($validated);

        return redirect('/admin/pasien')
            ->with('success', 'Data pasien berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pasien = Pasien::findOrFail($id);
        $pemiliks = Pemilik::orderBy('nama')->get();

        return view('admin.pasien.edit', compact('pasien', 'pemiliks'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'pemilik_id' => 'required|exists:pemiliks,id',
            'nama_hewan' => 'required|string|max:255',
            'jenis' => 'required|string|max:100',
            'ras' => 'nullable|string|max:100',
            'jenis_kelamin' => 'required|in:Jantan,Betina',
            'tanggal_lahir' => 'nullable|date',
        ]);

        $pasien = Pasien::findOrFail($id);
        $pasien->update($validated);

        return redirect('/admin/pasien')
            ->with('success', 'Data pasien berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pasien = Pasien::findOrFail($id);

        if ($pasien->kunjungans()->exists()) {
            return redirect('/admin/pasien')
                ->with('error', 'Pasien tidak dapat dihapus karena sudah memiliki riwayat kunjungan.');
        }

        $pasien->delete();

        return redirect('/admin/pasien')
            ->with('success', 'Data pasien berhasil dihapus.');
    }
}
