<?php

namespace App\Http\Controllers\Dosen;

use App\Models\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\BookingKonsultasi;
use App\Models\JadwalKonsultasi;
use App\Models\PembimbingMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $dosen = Auth::user()->dosen;

        $bookingTerbaru = BookingKonsultasi::with(['mahasiswa', 'jadwal'])
            ->where('nip_dosen', $dosen->nip)
            ->latest()
            ->get();

        $jadwalMingguIni = JadwalKonsultasi::where('nip_dosen', $dosen->nip)
            ->whereBetween('tanggal', [
                now()->startOfWeek()->toDateString(),
                now()->endOfWeek()->toDateString(),
            ])
            ->orderBy('tanggal')
            ->get();

        $mahasiswaBimbingan = PembimbingMahasiswa::with('mahasiswa')
            ->where('nip_dosen', $dosen->nip)
            ->where('status', 'aktif')
            ->get();

        return view('dosen.dashboard', compact(
            'dosen',
            'bookingTerbaru',
            'jadwalMingguIni',
            'mahasiswaBimbingan'
        ));
    }

    public function setujuiBooking(BookingKonsultasi $booking)
{
    $dosen = Auth::user()->dosen;

    if ($booking->nip_dosen !== $dosen->nip) {
        abort(403);
    }

    $booking->update([
        'status_booking' => 'sedang_bimbingan',
        'alasan_penolakan' => null,
    ]);

    if ($booking->mahasiswa?->user_id) {
        Notifikasi::create([
            'user_id' => $booking->mahasiswa->user_id,
            'judul' => 'Bimbingan Dimulai',
            'pesan' => 'Booking kamu dengan ' . $dosen->nama_dosen . ' sudah disetujui dan sedang bimbingan.',
            'link' => route('mahasiswa.dashboard'),
        ]);
    }

    return back()->with('success', 'Booking disetujui. Status berubah menjadi sedang bimbingan.');
}

    public function tolakBooking(Request $request, BookingKonsultasi $booking)
{
    $request->validate([
        'alasan_penolakan' => 'required|string|max:255',
    ]);

    $dosen = Auth::user()->dosen;

    if ($booking->nip_dosen !== $dosen->nip) {
        abort(403);
    }

    $booking->update([
        'status_booking' => 'ditolak',
        'alasan_penolakan' => $request->alasan_penolakan,
    ]);

    if ($booking->mahasiswa?->user_id) {
        Notifikasi::create([
            'user_id' => $booking->mahasiswa->user_id,
            'judul' => 'Booking Ditolak',
            'pesan' => 'Booking kamu ditolak. Alasan: ' . $request->alasan_penolakan,
            'link' => route('mahasiswa.dashboard'),
        ]);
    }

    return back()->with('success', 'Booking berhasil ditolak.');
}

    public function selesaiBooking(BookingKonsultasi $booking)
{
    $dosen = Auth::user()->dosen;

    if ($booking->nip_dosen !== $dosen->nip) {
        abort(403);
    }

    $booking->update([
        'status_booking' => 'selesai',
    ]);

    if ($booking->mahasiswa?->user_id) {
        Notifikasi::create([
            'user_id' => $booking->mahasiswa->user_id,
            'judul' => 'Bimbingan Selesai',
            'pesan' => 'Bimbingan dengan ' . $dosen->nama_dosen . ' sudah ditandai selesai.',
            'link' => route('mahasiswa.dashboard'),
        ]);
    }

    return back()->with('success', 'Bimbingan ditandai selesai.');
}
}
