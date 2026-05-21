<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BookingKonsultasi;
use App\Models\JadwalKonsultasi;
use App\Models\Logbook;

class AktivitasController extends Controller
{
    public function index()
    {
        $booking = BookingKonsultasi::with(['mahasiswa', 'dosen', 'jadwal', 'logbook'])
            ->latest()
            ->get();

        $totalJadwal = JadwalKonsultasi::count();
        $totalBooking = BookingKonsultasi::count();
        $totalSelesai = BookingKonsultasi::where('status_booking', 'selesai')->count();
        $totalLogbook = Logbook::count();

        return view('admin.aktivitas.index', compact(
            'booking',
            'totalJadwal',
            'totalBooking',
            'totalSelesai',
            'totalLogbook'
        ));
    }
}