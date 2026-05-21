<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Http\Controllers\Controller;
use App\Models\JadwalKonsultasi;
use App\Models\PembimbingMahasiswa;
use App\Models\BookingKonsultasi;
use App\Models\Logbook;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            abort(500, 'Data mahasiswa belum terhubung dengan akun user.');
        }

        $pembimbing = PembimbingMahasiswa::with('dosen')
            ->where('nim', $mahasiswa->nim)
            ->where('status', 'aktif')
            ->get();

        $bookingSaya = BookingKonsultasi::with(['jadwal', 'dosen', 'logbook'])
            ->where('nim', $mahasiswa->nim)
            ->latest()
            ->get();

        $historyBimbingan = Logbook::with(['dosen', 'booking'])
            ->where('nim', $mahasiswa->nim)
            ->latest()
            ->get();

        return view('mahasiswa.dashboard', compact(
            'mahasiswa',
            'pembimbing',
            'bookingSaya',
            'historyBimbingan'
        ));
    }

    public function jadwalTugasAkhir()
{
    $mahasiswa = Auth::user()->mahasiswa;

    if (!$mahasiswa) {
        abort(500, 'Data mahasiswa belum terhubung dengan akun user.');
    }

    $punyaPembimbing = PembimbingMahasiswa::where('nim', $mahasiswa->nim)
        ->whereIn('jenis_pembimbing', ['pembimbing_1', 'pembimbing_2'])
        ->where('status', 'aktif')
        ->exists();

    if (!$punyaPembimbing || $mahasiswa->status_magang !== 'selesai') {
        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('error', 'Menu Tugas Akhir / Lap Akhir hanya tersedia untuk mahasiswa yang sudah selesai magang dan memiliki dosen pembimbing.');
    }

    return $this->halamanJadwal('ta');
}

public function jadwalMagang()
{
    $mahasiswa = Auth::user()->mahasiswa;

    if (!$mahasiswa) {
        abort(500, 'Data mahasiswa belum terhubung dengan akun user.');
    }

    $punyaPembimbing = PembimbingMahasiswa::where('nim', $mahasiswa->nim)
        ->whereIn('jenis_pembimbing', ['pembimbing_1', 'pembimbing_2'])
        ->where('status', 'aktif')
        ->exists();

    if (!$punyaPembimbing || $mahasiswa->status_magang !== 'sedang') {
        return redirect()
            ->route('mahasiswa.dashboard')
            ->with('error', 'Menu Kerja Praktik / Magang hanya tersedia untuk mahasiswa yang sedang magang dan memiliki dosen pembimbing.');
    }

    return $this->halamanJadwal('magang');
}

    public function jadwalPa()
    {
        return $this->halamanJadwal('pa');
    }

    private function halamanJadwal(string $kategori)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if (!$mahasiswa) {
            abort(500, 'Data mahasiswa belum terhubung dengan akun user.');
        }

        if ($kategori === 'pa') {
            $jenisPembimbing = ['pa'];
            $jenisBooking = 'pa';
            $judulHalaman = 'Konsul dengan PA';
            $deskripsiHalaman = 'Konsultasi akademik dengan dosen PA/wali.';
        } elseif ($kategori === 'magang') {
            $jenisPembimbing = ['pembimbing_1', 'pembimbing_2'];
            $jenisBooking = 'pembimbing';
            $judulHalaman = 'Kerja Praktek / Magang';
            $deskripsiHalaman = 'Konsultasi kerja praktek atau magang dengan dosen pembimbing.';
        } else {
            $jenisPembimbing = ['pembimbing_1', 'pembimbing_2'];
            $jenisBooking = 'pembimbing';
            $judulHalaman = 'Tugas Akhir / Lap Akhir';
            $deskripsiHalaman = 'Bimbingan tugas akhir atau laporan akhir dengan dosen pembimbing.';
        }

        $pembimbing = PembimbingMahasiswa::with('dosen')
            ->where('nim', $mahasiswa->nim)
            ->whereIn('jenis_pembimbing', $jenisPembimbing)
            ->where('status', 'aktif')
            ->get();

        $nipDosen = $pembimbing->pluck('nip_dosen');

        $jadwalTersedia = JadwalKonsultasi::with(['dosen', 'booking'])
            ->whereIn('nip_dosen', $nipDosen)
            ->where('tanggal', '>=', now()->toDateString())
            ->where('status_jadwal', 'tersedia')
            ->orderBy('tanggal')
            ->orderBy('jam_mulai')
            ->get();

        $bookingSaya = BookingKonsultasi::with(['jadwal', 'dosen', 'logbook'])
            ->where('nim', $mahasiswa->nim)
            ->where('jenis_booking', $jenisBooking)
            ->latest()
            ->get();

        $bookingUntukHistory = BookingKonsultasi::with(['dosen', 'jadwal'])
            ->where('nim', $mahasiswa->nim)
            ->where('jenis_booking', $jenisBooking)
            ->where('status_booking', 'sedang_bimbingan')
            ->whereDoesntHave('logbook')
            ->get();

        $historyBimbingan = Logbook::with(['dosen', 'booking'])
            ->where('nim', $mahasiswa->nim)
            ->where('jenis_logbook', $jenisBooking)
            ->latest()
            ->get();

        return view('mahasiswa.jadwal.index', compact(
            'mahasiswa',
            'pembimbing',
            'jadwalTersedia',
            'bookingSaya',
            'bookingUntukHistory',
            'historyBimbingan',
            'kategori',
            'jenisBooking',
            'judulHalaman',
            'deskripsiHalaman'
        ));
    }
}