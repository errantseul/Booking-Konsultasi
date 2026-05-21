<?php

namespace App\Http\Controllers;

use App\Models\BookingKonsultasi;
use App\Models\Logbook;
use App\Models\Notifikasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LogbookController extends Controller
{
    public function indexMahasiswa()
    {
        return redirect()->route('mahasiswa.dashboard');
    }

    public function store(Request $request)
    {
        $request->validate([
            'booking_konsultasi_id' => 'required|exists:booking_konsultasis,id',
            'subjek' => 'required|string|max:255',
            'uraian' => 'nullable|string',
        ]);

        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            abort(500, 'Data mahasiswa belum terhubung dengan akun user.');
        }

        $booking = BookingKonsultasi::with('dosen.user')
    ->where('id', $request->booking_konsultasi_id)
    ->where('nim', $mahasiswa->nim)
    ->where('status_booking', 'sedang_bimbingan')
    ->whereDoesntHave('logbook')
    ->firstOrFail();

        $history = Logbook::create([
    'booking_konsultasi_id' => $booking->id,
    'nim' => $mahasiswa->nim,
    'nip_dosen' => $booking->nip_dosen,
    'jenis_logbook' => $booking->jenis_booking,

    // otomatis
    'tanggal' => now()->toDateString(),
    'subjek' => $request->subjek,
    'uraian' => null,

    'presensi' => $booking->jenis_booking === 'pembimbing' ? 'hadir' : null,
    'status_logbook' => $booking->jenis_booking === 'pembimbing' ? 'menunggu' : null,
]);

        if ($booking->dosen?->user_id) {
            Notifikasi::create([
                'user_id' => $booking->dosen->user_id,
                'judul' => 'History Bimbingan Baru',
                'pesan' => $mahasiswa->nama_mahasiswa . ' mengisi history bimbingan dengan subjek: ' . $request->subjek,
                'link' => route('dosen.logbook.index'),
            ]);
        }

        return back()->with('success', 'History bimbingan berhasil ditambahkan.');
    }

    public function indexDosen()
    {
        $dosen = Auth::user()->dosen;

        if (!$dosen) {
            abort(500, 'Data dosen belum terhubung dengan akun user.');
        }

        $logbooks = Logbook::with(['mahasiswa', 'booking'])
            ->where('nip_dosen', $dosen->nip)
            ->latest()
            ->get();

        return view('dosen.logbook.index', compact('logbooks'));
    }

    public function validasi(Request $request, Logbook $logbook)
{
    $dosen = Auth::user()->dosen;

    if (!$dosen || $logbook->nip_dosen !== $dosen->nip) {
        abort(403);
    }

    if ($logbook->jenis_logbook === 'pa') {
        return back()->with('error', 'History dosen PA tidak membutuhkan status ACC/Revisi.');
    }

    $request->validate([
        'presensi' => 'required|in:hadir,tidak_hadir',
        'status_logbook' => 'required|in:acc,revisi',
        'uraian' => 'nullable|string',
        'catatan_dosen' => 'nullable|string',
    ]);

    $logbook->update([
        'presensi' => $request->presensi,
        'status_logbook' => $request->status_logbook,
        'uraian' => $request->uraian,
        'catatan_dosen' => $request->catatan_dosen,
    ]);

    if ($logbook->mahasiswa?->user_id) {
        \App\Models\Notifikasi::create([
            'user_id' => $logbook->mahasiswa->user_id,
            'judul' => 'Status History Bimbingan',
            'pesan' => 'History bimbingan "' . $logbook->subjek . '" diberi status ' . strtoupper($request->status_logbook),
            'link' => route('mahasiswa.dashboard'),
        ]);
    }

    return back()->with('success', 'History bimbingan berhasil divalidasi.');
}

    public function printMahasiswa($jenis, $nip = null)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        $query = Logbook::with('dosen')
            ->where('nim', $mahasiswa->nim);

        if ($jenis === 'pa') {
            $query->where('jenis_logbook', 'pa');
            $judul = 'History Konsultasi Akademik';
        } else {
            $query->where('jenis_logbook', 'pembimbing');
            $judul = 'History Bimbingan LA/TA / Magang';
        }

        if ($nip) {
            $query->where('nip_dosen', $nip);
        }

        $historyBimbingan = $query->orderBy('tanggal')->get();

        return view('mahasiswa.history.print', compact(
            'mahasiswa',
            'historyBimbingan',
            'judul'
        ));
    }
}