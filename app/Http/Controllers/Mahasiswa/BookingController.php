<?php

namespace App\Http\Controllers\Mahasiswa;

use App\Models\Notifikasi;
use App\Http\Controllers\Controller;
use App\Models\BookingKonsultasi;
use App\Models\JadwalKonsultasi;
use App\Models\PembimbingMahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;


class BookingController extends Controller
{
    public function store(Request $request, JadwalKonsultasi $jadwal)
    {
        $request->validate([
    'kategori_konsultasi' => 'nullable|in:ta,magang,pa',
]);

        $mahasiswa = Auth::user()->mahasiswa;

        $relasiPembimbing = PembimbingMahasiswa::where('nim', $mahasiswa->nim)
            ->where('nip_dosen', $jadwal->nip_dosen)
            ->where('status', 'aktif')
            ->first();

        if (!$relasiPembimbing) {
            return back()->with('error', 'Kamu hanya bisa booking dosen PA atau dosen pembimbing yang sudah ditentukan jurusan.');
        }

        $jenisBooking = $relasiPembimbing->jenis_pembimbing === 'pa'
            ? 'pa'
            : 'pembimbing';

        $bentrok = BookingKonsultasi::where('nim', $mahasiswa->nim)
            ->whereIn('status_booking', ['menunggu', 'disetujui'])
            ->whereHas('jadwal', function ($query) use ($jadwal) {
                $query->where('tanggal', $jadwal->tanggal)
                    ->where('jam_mulai', '<', $jadwal->jam_selesai)
                    ->where('jam_selesai', '>', $jadwal->jam_mulai);
            })
            ->exists();

        if ($bentrok) {
            return back()->with('error', 'Kamu sudah memiliki booking lain pada waktu yang sama.');
        }

        return DB::transaction(function () use ($request, $jadwal, $mahasiswa, $jenisBooking) {
            $jumlahBooking = BookingKonsultasi::where('jadwal_konsultasi_id', $jadwal->id)
                ->whereIn('status_booking', ['menunggu', 'disetujui'])
                ->count();

            if ($jumlahBooking >= $jadwal->kuota) {
                $jadwal->update([
                    'status_jadwal' => 'penuh',
                ]);

                return back()->with('error', 'Kuota jadwal sudah penuh.');
            }

  $booking = BookingKonsultasi::create([
    'jadwal_konsultasi_id' => $jadwal->id,
    'nim' => $mahasiswa->nim,
    'nip_dosen' => $jadwal->nip_dosen,
    'jenis_booking' => $jenisBooking,
    'kategori_konsultasi' => $request->kategori_konsultasi ?? ($jenisBooking === 'pa' ? 'pa' : 'ta'),

    // Booking belum punya subjek.
    // Subjek baru dipilih saat status sedang_bimbingan.
    'topik' => $jenisBooking === 'pa' ? 'Konsultasi Akademik' : 'Bimbingan',
    'keterangan' => null,

    'status_booking' => 'menunggu',
]);

if ($jadwal->dosen?->user_id) {
    Notifikasi::create([
        'user_id' => $jadwal->dosen->user_id,
        'judul' => 'Booking Konsultasi Baru',
        'pesan' => $mahasiswa->nama_mahasiswa . ' mengajukan booking konsultasi.',
        'link' => route('dosen.dashboard'),
    ]);
}

            return back()->with('success', 'Booking berhasil dibuat. Menunggu persetujuan dosen.');
        });
    }

    public function batal(BookingKonsultasi $booking)
    {
        $mahasiswa = Auth::user()->mahasiswa;

        if ($booking->nim !== $mahasiswa->nim) {
            abort(403);
        }

        if ($booking->status_booking !== 'menunggu') {
            return back()->with('error', 'Hanya booking dengan status menunggu yang bisa dibatalkan.');
        }

        $booking->update(['status_booking' => 'dibatalkan']);

        $jadwal = $booking->jadwal;
        $bookingAktif = BookingKonsultasi::where('jadwal_konsultasi_id', $jadwal->id)
            ->whereIn('status_booking', ['menunggu', 'disetujui'])
            ->count();

        if ($bookingAktif < $jadwal->kuota && $jadwal->status_jadwal === 'penuh') {
            $jadwal->update(['status_jadwal' => 'tersedia']);
        }

        return back()->with('success', 'Booking berhasil dibatalkan.');
    }
}
