<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use App\Models\PembimbingMahasiswa;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class MahasiswaController extends Controller
{
    public function index()
    {
        $mahasiswa = Mahasiswa::with('pembimbing.dosen')
            ->orderBy('nim')
            ->get();

        return view('admin.mahasiswa.index', compact('mahasiswa'));
    }

    public function create()
    {
        $dosens = Dosen::orderBy('nama_dosen')->get();

        return view('admin.mahasiswa.create', compact('dosens'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => [
                'required',
                'max:20',
                'unique:mahasiswas,nim',
                'unique:users,username',
            ],
            'nama_mahasiswa' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'semester' => 'nullable|integer|min:1|max:14',
            'prodi' => 'nullable|string|max:255',
            'angkatan' => 'nullable|digits:4',
            'email' => 'nullable|email|max:255',

            'dosen_pa' => 'required|exists:dosens,nip',
            'pembimbing_1' => 'nullable|exists:dosens,nip',
'pembimbing_2' => [
    'nullable',
    'exists:dosens,nip',
    'different:pembimbing_1',
],
        ], [
            'nim.unique' => 'NIM sudah digunakan.',
            'dosen_pa.required' => 'Dosen PA wajib dipilih.',
            'pembimbing_1.required' => 'Pembimbing 1 wajib dipilih.',
            'pembimbing_2.required' => 'Pembimbing 2 wajib dipilih.',
            'pembimbing_2.different' => 'Pembimbing 2 tidak boleh sama dengan Pembimbing 1.',
        ]);

        DB::transaction(function () use ($request) {
            $user = User::create([
                'username' => $request->nim,
                'password' => Hash::make('password'),
                'role' => 'mahasiswa',
                'status' => 'aktif',
            ]);

            Mahasiswa::create([
                'nim' => $request->nim,
                'user_id' => $user->id,
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'kelas' => $request->kelas,
                'semester' => $request->semester,
                'prodi' => $request->prodi ?? 'D4 Manajemen Informatika',
                'angkatan' => $request->angkatan,
                'email' => $request->email,
                'status' => 'aktif',
                'status_magang' => $request->status_magang
            ]);

            $this->simpanPembimbing(
                $request->nim,
                $request->dosen_pa,
                $request->pembimbing_1,
                $request->pembimbing_2
            );
        });

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil ditambahkan. Password default: password');
    }

    public function edit(Mahasiswa $mahasiswa)
    {
        $mahasiswa->load('pembimbing');

        $dosens = Dosen::orderBy('nama_dosen')->get();

        $pa = $mahasiswa->pembimbing
            ->firstWhere('jenis_pembimbing', 'pa')?->nip_dosen;

        $pembimbing1 = $mahasiswa->pembimbing
            ->firstWhere('jenis_pembimbing', 'pembimbing_1')?->nip_dosen;

        $pembimbing2 = $mahasiswa->pembimbing
            ->firstWhere('jenis_pembimbing', 'pembimbing_2')?->nip_dosen;

        return view('admin.mahasiswa.edit', compact(
            'mahasiswa',
            'dosens',
            'pa',
            'pembimbing1',
            'pembimbing2'
        ));
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'nama_mahasiswa' => 'required|string|max:255',
            'kelas' => 'nullable|string|max:50',
            'semester' => 'nullable|integer|min:1|max:14',
            'prodi' => 'nullable|string|max:255',
            'angkatan' => 'nullable|digits:4',
            'email' => 'nullable|email|max:255',

            'dosen_pa' => 'required|exists:dosens,nip',
            'pembimbing_1' => 'required|exists:dosens,nip',
            'pembimbing_2' => [
                'required',
                'exists:dosens,nip',
                'different:pembimbing_1',
            ],
        ], [
            'pembimbing_2.different' => 'Pembimbing 2 tidak boleh sama dengan Pembimbing 1.',
        ]);

        DB::transaction(function () use ($request, $mahasiswa) {
            $mahasiswa->update([
                'nama_mahasiswa' => $request->nama_mahasiswa,
                'kelas' => $request->kelas,
                'semester' => $request->semester,
                'prodi' => $request->prodi ?? 'D4 Manajemen Informatika',
                'angkatan' => $request->angkatan,
                'email' => $request->email,
                'status_magang' => $request->status_magang,
            ]);

            $this->simpanPembimbing(
                $mahasiswa->nim,
                $request->dosen_pa,
                $request->pembimbing_1,
                $request->pembimbing_2
            );
        });

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil diperbarui.');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        DB::transaction(function () use ($mahasiswa) {
            $user = $mahasiswa->user;

            $mahasiswa->delete();

            if ($user) {
                $user->delete();
            }
        });

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Data mahasiswa berhasil dihapus.');
    }

    private function simpanPembimbing($nim, $dosenPa, $pembimbing1 = null, $pembimbing2 = null): void
{
    PembimbingMahasiswa::where('nim', $nim)->delete();

    $tahunAkademik = date('Y') . '/' . (date('Y') + 1);

    PembimbingMahasiswa::create([
        'nim' => $nim,
        'nip_dosen' => $dosenPa,
        'jenis_pembimbing' => 'pa',
        'tahun_akademik' => $tahunAkademik,
        'status' => 'aktif',
    ]);

    if ($pembimbing1) {
        PembimbingMahasiswa::create([
            'nim' => $nim,
            'nip_dosen' => $pembimbing1,
            'jenis_pembimbing' => 'pembimbing_1',
            'tahun_akademik' => $tahunAkademik,
            'status' => 'aktif',
        ]);
    }

    if ($pembimbing2) {
        PembimbingMahasiswa::create([
            'nim' => $nim,
            'nip_dosen' => $pembimbing2,
            'jenis_pembimbing' => 'pembimbing_2',
            'tahun_akademik' => $tahunAkademik,
            'status' => 'aktif',
        ]);
    }
}
}