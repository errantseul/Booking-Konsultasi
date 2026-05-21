<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Login - Sistem Booking Konsultasi Akademik</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body class="login-page">

<div class="login-wrapper">
    <div class="login-left">
        <div class="brand-row">
            <div class="logo-circle">P</div>
            <div>
                <h1>SiBIMA: Bimbingan<br>dan Konsultasi Mahasiswa</h1>
                <p>Manajemen Informatika - Polsri</p>
            </div>
        </div>

        <p class="login-description">
            Kelola jadwal konsultasi mahasiswa dengan dosen secara teratur,
            tercatat, dan tanpa bentrok.
        </p>

        <div class="feature-grid">
            <div class="feature-card">
                <h3>Booking Konsultasi</h3>
                <p>Ajukan konsultasi dengan dosen kapan saja.</p>
            </div>
            <div class="feature-card">
                <h3>Jadwal Teratur</h3>
                <p>Atur jadwal konsultasi tanpa bentrok.</p>
            </div>
            <div class="feature-card">
                <h3>Catatan Bimbingan</h3>
                <p>Catat hasil konsultasi secara digital.</p>
            </div>
        </div>
    </div>

    <div class="login-card">
        <h2>Login SiBIMA<br>Bimbingan dan Konsultasi Mahasiswa</h2>

        @if ($errors->any())
            <div class="alert-error">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.process') }}">
            @csrf

            <label>NIM / NIP</label>
            <input type="text" name="username" value="{{ old('username') }}" placeholder="Masukkan NIM atau NIP Anda">

            <label>Password</label>
            <input type="password" name="password" placeholder="Masukkan password Anda">

            <div class="form-row">
                <label class="checkbox-label">
                    <input type="checkbox" name="remember">
                    Ingat saya
                </label>

                <a href="#">Lupa password?</a>
            </div>

            <button type="submit" class="btn-primary full">Masuk</button>
        </form>

        <div class="login-note">
            Mahasiswa login menggunakan NIM, Dosen dan Admin menggunakan NIP.
        </div>
    </div>
</div>

</body>
</html>