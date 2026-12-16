<?php

namespace App\Http\Controllers;

use App\Models\Pemilik;
use Illuminate\Http\Request;

class PemilikController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));

        $pemiliks = Pemilik::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")
                        ->orWhere('no_telepon', 'like', "%{$search}%")
                        ->orWhere('alamat', 'like', "%{$search}%");
                });
            })
            ->orderBy('nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.pemilik.index', compact('pemiliks', 'search'));
    }

    public function create()
    {
        return view('admin.pemilik.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
        ]);

        Pemilik::create($validated);

        return redirect('/admin/pemilik')
            ->with('success', 'Data pemilik berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $pemilik = Pemilik::findOrFail($id);

        return view('admin.pemilik.edit', compact('pemilik'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
        ]);

        $pemilik = Pemilik::findOrFail($id);
        $pemilik->update($validated);

        return redirect('/admin/pemilik')
            ->with('success', 'Data pemilik berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $pemilik = Pemilik::findOrFail($id);

        if ($pemilik->pasiens()->exists()) {
            return redirect('/admin/pemilik')
                ->with('error', 'Pemilik tidak dapat dihapus karena masih memiliki data pasien.');
        }

        $pemilik->delete();

        return redirect('/admin/pemilik')
            ->with('success', 'Data pemilik berhasil dihapus.');
    }

    public function storeFromPasien(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'no_telepon' => 'nullable|string|max:50',
            'alamat' => 'nullable|string',
        ]);

        $pemilik = Pemilik::create($validated);

        return response()->json([
            'success' => true,
            'pemilik' => $pemilik,
        ]);
    }
}
