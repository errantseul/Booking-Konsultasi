<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\AdminJurusan;
use App\Models\PembimbingMahasiswa;
use App\Models\JadwalKonsultasi;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | Admin Jurusan
        |--------------------------------------------------------------------------
        */

        $userAdmin = User::create([
            'username' => '197001010001',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'aktif',
        ]);

        AdminJurusan::create([
            'nip' => '197001010001',
            'user_id' => $userAdmin->id,
            'nama_admin' => 'Admin Jurusan',
            'email' => 'admin@polsri.ac.id',
            'jabatan' => 'Staf Jurusan',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Dosen PA
        |--------------------------------------------------------------------------
        */

        $userDosenPa = User::create([
            'username' => '198001010001',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'status' => 'aktif',
        ]);

        Dosen::create([
            'nip' => '198001010001',
            'user_id' => $userDosenPa->id,
            'nama_dosen' => 'Dr. Indarto, S.T., M.Cs.',
            'email' => 'indarto@polsri.ac.id',
            'no_hp' => '081234567001',
            'bidang_keahlian' => 'Sistem Informasi',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Dosen Pembimbing 1
        |--------------------------------------------------------------------------
        */

        $userDosenPembimbing1 = User::create([
            'username' => '198001010002',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'status' => 'aktif',
        ]);

        Dosen::create([
            'nip' => '198001010002',
            'user_id' => $userDosenPembimbing1->id,
            'nama_dosen' => 'Ir. A. Bahri Joni Malyan, M.Kom.',
            'email' => 'bahri@polsri.ac.id',
            'no_hp' => '081234567002',
            'bidang_keahlian' => 'Pemrograman Web',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Dosen Pembimbing 2
        |--------------------------------------------------------------------------
        */

        $userDosenPembimbing2 = User::create([
            'username' => '198001010003',
            'password' => Hash::make('password'),
            'role' => 'dosen',
            'status' => 'aktif',
        ]);

        Dosen::create([
            'nip' => '198001010003',
            'user_id' => $userDosenPembimbing2->id,
            'nama_dosen' => 'Erma Laila, S.Kom., M.Kom.',
            'email' => 'erma@polsri.ac.id',
            'no_hp' => '081234567003',
            'bidang_keahlian' => 'Analisis Sistem',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Mahasiswa
        |--------------------------------------------------------------------------
        */

        $userMahasiswa = User::create([
            'username' => '061540221067',
            'password' => Hash::make('password'),
            'role' => 'mahasiswa',
            'status' => 'aktif',
        ]);

        Mahasiswa::create([
            'nim' => '061540221067',
            'user_id' => $userMahasiswa->id,
            'nama_mahasiswa' => 'Muhammad Ilham',
            'kelas' => '6 MI A',
            'semester' => 6,
            'prodi' => 'D4 Manajemen Informatika',
            'angkatan' => 2022,
            'no_hp' => '081234567004',
            'email' => '061540221067@student.polsri.ac.id',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Pembagian PA dan Pembimbing
        |--------------------------------------------------------------------------
        */

        PembimbingMahasiswa::create([
            'nim' => '061540221067',
            'nip_dosen' => '198001010001',
            'jenis_pembimbing' => 'pa',
            'tahun_akademik' => '2025/2026',
            'status' => 'aktif',
        ]);

        PembimbingMahasiswa::create([
            'nim' => '061540221067',
            'nip_dosen' => '198001010002',
            'jenis_pembimbing' => 'pembimbing_1',
            'tahun_akademik' => '2025/2026',
            'status' => 'aktif',
        ]);

        PembimbingMahasiswa::create([
            'nim' => '061540221067',
            'nip_dosen' => '198001010003',
            'jenis_pembimbing' => 'pembimbing_2',
            'tahun_akademik' => '2025/2026',
            'status' => 'aktif',
        ]);

        /*
        |--------------------------------------------------------------------------
        | Jadwal Konsultasi
        |--------------------------------------------------------------------------
        */

        JadwalKonsultasi::create([
            'nip_dosen' => '198001010002',
            'tanggal' => '2026-03-10',
            'jam_mulai' => '09:00:00',
            'jam_selesai' => '11:00:00',
            'kuota' => 5,
            'mode' => 'offline',
            'lokasi' => 'Ruang B-205',
            'status_jadwal' => 'tersedia',
        ]);

        JadwalKonsultasi::create([
            'nip_dosen' => '198001010003',
            'tanggal' => '2026-04-13',
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '15:00:00',
            'kuota' => 5,
            'mode' => 'online',
            'lokasi' => 'Google Meet',
            'status_jadwal' => 'tersedia',
        ]);
    }
}