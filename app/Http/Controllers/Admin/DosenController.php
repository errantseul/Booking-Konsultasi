<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DosenController extends Controller
{
    public function index()
    {
        $dosens = Dosen::orderBy('nama_dosen')->get();

        return view('admin.dosen.index', compact('dosens'));
    }

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nip' => [
                'required',
                'max:30',
                'unique:dosens,nip',
                'unique:users,username',
            ],
            'nama_dosen' => 'required|string|max:255',
        ], [
            'nip.unique' => 'NIP sudah digunakan.',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'username' => $request->nip,
                'password' => Hash::make('password'),
                'role' => 'dosen',
                'status' => 'aktif',
            ]);

            Dosen::create([
                'nip' => $request->nip,
                'user_id' => $user->id,
                'nama_dosen' => $request->nama_dosen,
                'status' => 'aktif',
            ]);
        });

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan. Password default: password');
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
        $request->validate([
            'nama_dosen' => 'required|string|max:255',
        ]);

        $dosen->update([
            'nama_dosen' => $request->nama_dosen,
        ]);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui.');
    }

    public function destroy(Dosen $dosen)
    {
        DB::transaction(function () use ($dosen) {
            $user = $dosen->user;

            $dosen->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil dihapus.');
    }
}