<?php

namespace App\Http\Controllers\Dosen;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonsultasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosen;

        $jadwal = JadwalKonsultasi::where('nip_dosen', $dosen->nip)
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        return view('dosen.jadwal.index', compact('jadwal'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required|after:jam_mulai',
            'kuota' => 'required|integer|min:1',
            'mode' => 'required|in:online,offline',
            'lokasi' => 'nullable|string|max:255',
        ]);

        $dosen = Auth::user()->dosen;

        $bentrok = JadwalKonsultasi::where('nip_dosen', $dosen->nip)
            ->where('tanggal', $request->tanggal)
            ->where('jam_mulai', '<', $request->jam_selesai)
            ->where('jam_selesai', '>', $request->jam_mulai)
            ->exists();

        if ($bentrok) {
            return back()->with('error', 'Jadwal bentrok dengan jadwal konsultasi lain.');
        }

        JadwalKonsultasi::create([
            'nip_dosen' => $dosen->nip,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kuota' => $request->kuota,
            'mode' => $request->mode,
            'lokasi' => $request->lokasi,
            'status_jadwal' => 'tersedia',
        ]);

        return back()->with('success', 'Jadwal konsultasi berhasil dibuat.');
    }

    public function update(Request $request, JadwalKonsultasi $jadwal)
    {
        $dosen = Auth::user()->dosen;

        if ($jadwal->nip_dosen !== $dosen->nip) {
            abort(403);
        }

        $request->validate([
            'tanggal'    => 'required|date',
            'jam_mulai'  => 'required',
            'jam_selesai'=> 'required|after:jam_mulai',
            'kuota'      => 'required|integer|min:1',
            'mode'       => 'required|in:online,offline',
            'lokasi'     => 'nullable|string|max:255',
        ]);

        $bentrok = JadwalKonsultasi::where('nip_dosen', $dosen->nip)
            ->where('id', '!=', $jadwal->id)
            ->where('tanggal', $request->tanggal)
            ->where('jam_mulai', '<', $request->jam_selesai)
            ->where('jam_selesai', '>', $request->jam_mulai)
            ->exists();

        if ($bentrok) {
            return back()->with('error', 'Jadwal bentrok dengan jadwal konsultasi lain.');
        }

        $jadwal->update([
            'tanggal'     => $request->tanggal,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'kuota'       => $request->kuota,
            'mode'        => $request->mode,
            'lokasi'      => $request->lokasi,
        ]);

        return back()->with('success', 'Jadwal berhasil diperbarui.');
    }

    public function destroy(JadwalKonsultasi $jadwal)
    {
        $dosen = Auth::user()->dosen;

        if ($jadwal->nip_dosen !== $dosen->nip) {
            abort(403);
        }

        $adaBookingAktif = $jadwal->booking()
            ->whereIn('status_booking', ['menunggu', 'disetujui'])
            ->exists();

        if ($adaBookingAktif) {
            return back()->with('error', 'Jadwal tidak bisa dihapus karena masih ada booking aktif.');
        }

        $jadwal->delete();

        return back()->with('success', 'Jadwal berhasil dihapus.');
    }
}
