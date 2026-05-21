<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>@yield('title') - Sistem Booking Konsultasi Akademik</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

@php
    $user = Auth::user();

    $namaLogin = $user->username;

    if ($user->role === 'admin') {
        $namaLogin = $user->adminJurusan?->nama_admin ?? 'Admin Jurusan';
    } elseif ($user->role === 'dosen') {
        $namaLogin = $user->dosen?->nama_dosen ?? 'Dosen';
    } elseif ($user->role === 'mahasiswa') {
        $namaLogin = $user->mahasiswa?->nama_mahasiswa ?? 'Mahasiswa';
    }
@endphp

@php
    $jumlahNotif = $user->notifikasi()
        ->where('dibaca', false)
        ->count();

    $notifikasiTerbaru = $user->notifikasi()
        ->latest()
        ->take(3)
        ->get();
@endphp

<div class="app">
    <aside class="sidebar">
        <div class="brand">
            <div class="logo-circle">P</div>
            <div>
                <h2>Sistem Booking<br>Konsultasi Akademik</h2>
                <p>Manajemen Informatika - Polsri</p>
            </div>
        </div>

        <nav>
    @if($user->role === 'admin')
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>
        <a href="{{ route('admin.mahasiswa.index') }}" class="{{ request()->routeIs('admin.mahasiswa.*') ? 'active' : '' }}">
            🎓 Data Mahasiswa
        </a>
        <a href="{{ route('admin.dosen.index') }}" class="{{ request()->routeIs('admin.dosen.*') ? 'active' : '' }}">
            👨‍🏫 Data Dosen
        </a>
        <a href="{{ route('admin.aktivitas.index') }}" class="{{ request()->routeIs('admin.aktivitas.*') ? 'active' : '' }}">
            📋 Monitoring Aktivitas
        </a>
        <a href="#">📁 History Bimbingan</a>
        <a href="#">📄 Laporan</a>

    @elseif($user->role === 'dosen')
        <a href="{{ route('dosen.dashboard') }}" class="{{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>
        <a href="{{ route('dosen.jadwal.index') }}" class="{{ request()->routeIs('dosen.jadwal.*') ? 'active' : '' }}">
            📅 Jadwal Saya
        </a>
        <a href="{{ route('dosen.dashboard') }}">
            📥 Booking Masuk
        </a>
        <a href="{{ route('dosen.logbook.index') }}" class="{{ request()->routeIs('dosen.logbook.*') ? 'active' : '' }}">
            📝 History Bimbingan
        </a>

    @elseif($user->role === 'mahasiswa')
        @php
            $mahasiswaLogin = $user->mahasiswa;

            $punyaPembimbing = false;
            $statusMagang = 'belum';

            if ($mahasiswaLogin) {
                $statusMagang = $mahasiswaLogin->status_magang ?? 'belum';

                $punyaPembimbing = \App\Models\PembimbingMahasiswa::where('nim', $mahasiswaLogin->nim)
                    ->whereIn('jenis_pembimbing', ['pembimbing_1', 'pembimbing_2'])
                    ->where('status', 'aktif')
                    ->exists();
            }

            $bolehAksesTA = $punyaPembimbing && $statusMagang === 'selesai';
            $bolehAksesMagang = $punyaPembimbing && $statusMagang === 'sedang';
        @endphp

        <a href="{{ route('mahasiswa.dashboard') }}" class="{{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">
            📊 Dashboard
        </a>
        <a href="{{ route('mahasiswa.dashboard') }}">
            👨‍🏫 Dosen Pembimbing
        </a>

        <div class="sidebar-group">
            <span class="sidebar-group-title">Jadwal Konsultasi</span>

            @if($bolehAksesTA)
                <a href="{{ route('mahasiswa.jadwal.ta') }}" class="sidebar-submenu {{ request()->routeIs('mahasiswa.jadwal.ta') ? 'active' : '' }}">
                    📜 Tugas Akhir / Lap Akhir
                </a>
            @endif

            @if($bolehAksesMagang)
                <a href="{{ route('mahasiswa.jadwal.magang') }}" class="sidebar-submenu {{ request()->routeIs('mahasiswa.jadwal.magang') ? 'active' : '' }}">
                    💼 Kerja Praktik / Magang
                </a>
            @endif

            <a href="{{ route('mahasiswa.jadwal.pa') }}" class="sidebar-submenu {{ request()->routeIs('mahasiswa.jadwal.pa') ? 'active' : '' }}">
                🗣️ Konsul dengan PA
            </a>
        </div>

        <a href="#">👤 Profil</a>
    @endif
</nav>

        <div class="sidebar-footer">
            <strong>Politeknik Negeri Sriwijaya</strong>
            <span>Program Studi Manajemen Informatika</span>
            <em>Unggul, Kreatif, dan Kompetitif</em>
        </div>
    </aside>

    <main class="content">
        <header class="topbar">
            <h1>@yield('page-title')</h1>

            <div class="topbar-right">
                <div class="notif-box">
    🔔
    @if($jumlahNotif > 0)
        <span class="notif-badge">{{ $jumlahNotif }}</span>
    @endif

    <div class="notif-dropdown">
        @forelse($notifikasiTerbaru as $notif)
            <a href="{{ $notif->link ?? '#' }}">
                <strong>{{ $notif->judul }}</strong>
                <small>{{ $notif->pesan }}</small>
            </a>
        @empty
            <small>Tidak ada notifikasi.</small>
        @endforelse
    </div>
</div>
                <div class="user-info">
                    <strong>{{ $namaLogin }}</strong>
                    <span>{{ $user->username }}</span>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn-logout">Logout</button>
                </form>
            </div>
        </header>

        @if(session('success'))
            <div class="alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert-error">{{ session('error') }}</div>
        @endif

        @if($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        @yield('content')
    </main>
</div>

@yield('scripts')
</body>
</html>