<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\BookingKonsultasi;
use App\Models\Logbook;

class DashboardController extends Controller
{
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();
        $totalBooking = BookingKonsultasi::count();
        $totalLogbook = Logbook::count();

        $mahasiswa = Mahasiswa::with('pembimbing.dosen')->get();

        return view('admin.dashboard', compact(
            'totalMahasiswa',
            'totalDosen',
            'totalBooking',
            'totalLogbook',
            'mahasiswa'
        ));
    }
}
