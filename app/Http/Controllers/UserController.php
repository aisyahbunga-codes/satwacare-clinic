<?php

namespace App\Http\Controllers;

use App\Models\Kunjungan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::whereIn('role', ['admin', 'dokter'])
            ->orderBy('role')
            ->orderBy('name')
            ->get();

        return view('owner.akun.index', compact('users'));
    }

    public function create()
    {
        return view('owner.akun.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email',
            ],
            'role' => ['required', Rule::in(['admin', 'dokter'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
        ]);

        return redirect('/owner/akun')
            ->with('success', 'Akun pegawai berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        abort_unless(in_array($user->role, ['admin', 'dokter']), 404);

        return view('owner.akun.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        abort_unless(in_array($user->role, ['admin', 'dokter']), 404);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                'unique:users,email,' . $user->id,
            ],
            'role' => ['required', Rule::in(['admin', 'dokter'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];
        $user->role = $validated['role'];

        if (! empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect('/owner/akun')
            ->with('success', 'Akun pegawai berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        abort_unless(in_array($user->role, ['admin', 'dokter']), 404);

        if ($user->role === 'dokter' && Kunjungan::where('dokter_id', $user->id)->exists()) {
            return redirect('/owner/akun')
                ->with('error', 'Akun dokter tidak dapat dihapus karena masih memiliki riwayat kunjungan & rekam medis.');
        }

        if ($user->foto && Storage::disk('public')->exists($user->foto)) {
            Storage::disk('public')->delete($user->foto);
        }

        $user->delete();

        return redirect('/owner/akun')
            ->with('success', 'Akun pegawai berhasil dihapus.');
    }
}
