<?php

namespace App\Http\Controllers;

use App\Http\Controllers\UserController;
use App\Models\Layanan;
use Illuminate\Http\Request;

class LayananController extends Controller
{
    // Menampilkan daftar layanan
    public function index(Request $request)
    {
        $search = trim((string) $request->input('q', ''));

        $layanans = Layanan::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where('nama_layanan', 'like', "%{$search}%");
            })
            ->orderBy('nama_layanan')
            ->paginate(10)
            ->withQueryString();

        return view('admin.layanan.index', compact('layanans', 'search'));
    }

    // Menampilkan form tambah layanan
    public function create()
    {
        return view('admin.layanan.create');
    }

    // Menyimpan layanan baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255|unique:layanans,nama_layanan',
            'harga' => 'required|numeric|min:0',
        ]);

        $validated['aktif'] = true;

        Layanan::create($validated);

        return redirect('/admin/layanan')
            ->with('success', 'Layanan berhasil ditambahkan.');
    }

    // Menampilkan form edit layanan
    public function edit($id)
    {
        $layanan = Layanan::findOrFail($id);

        return view('admin.layanan.edit', compact('layanan'));
    }

    // Menyimpan perubahan layanan
    public function update(Request $request, $id)
    {
        $layanan = Layanan::findOrFail($id);

        $validated = $request->validate([
            'nama_layanan' => 'required|string|max:255|unique:layanans,nama_layanan,' . $layanan->id,
            'harga' => 'required|numeric|min:0',
        ]);

        $layanan->update($validated);

        return redirect('/admin/layanan')
            ->with('success', 'Layanan berhasil diperbarui.');
    }

    // Mengaktifkan atau menonaktifkan layanan
    public function toggleAktif($id)
    {
        $layanan = Layanan::findOrFail($id);

        $layanan->update([
            'aktif' => !$layanan->aktif,
        ]);

        return redirect('/admin/layanan')
            ->with('success', 'Status layanan berhasil diperbarui.');
    }
}
