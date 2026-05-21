@extends('layouts.app')

@section('title', 'Dashboard Mahasiswa')
@section('page-title', 'Dashboard Mahasiswa')

@section('content')

@php
    $dosenPa    = $pembimbing->firstWhere('jenis_pembimbing', 'pa');
    $pembimbing1 = $pembimbing->firstWhere('jenis_pembimbing', 'pembimbing_1');
    $pembimbing2 = $pembimbing->firstWhere('jenis_pembimbing', 'pembimbing_2');
    $punyaPembimbing = $pembimbing->whereIn('jenis_pembimbing', ['pembimbing_1', 'pembimbing_2'])->count() > 0;
@endphp

<div class="stats-grid">
    <div class="stat-card">
        <span>Dosen PA</span>
        <strong>{{ $dosenPa ? 1 : 0 }}</strong>
    </div>

    <div class="stat-card green">
        <span>Pembimbing Aktif</span>
        <strong>{{ $pembimbing->whereIn('jenis_pembimbing', ['pembimbing_1', 'pembimbing_2'])->count() }}</strong>
    </div>

    <div class="stat-card orange">
        <span>Total Booking</span>
        <strong>{{ $bookingSaya->count() }}</strong>
    </div>

    <div class="stat-card purple">
        <span>History Bimbingan</span>
        <strong>{{ $historyBimbingan->count() }}</strong>
    </div>
</div>

<div class="card">
    <h2>Data Bimbingan Saya</h2>

    <table class="table">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Program Studi</th>
        </tr>

        <tr>
            <td>{{ $mahasiswa->nim }}</td>
            <td>{{ $mahasiswa->nama_mahasiswa }}</td>
            <td>{{ $mahasiswa->kelas }}</td>
            <td>{{ $mahasiswa->prodi }}</td>
        </tr>
    </table>

    <div class="advisor-grid">
        <div class="advisor-card">
            <small>Dosen PA</small>
            <strong>{{ $dosenPa?->dosen?->nama_dosen ?? '-' }}</strong>
        </div>

        <div class="advisor-card">
            <small>Pembimbing 1</small>
            <strong>{{ $pembimbing1?->dosen?->nama_dosen ?? '-' }}</strong>
        </div>

        <div class="advisor-card">
            <small>Pembimbing 2</small>
            <strong>{{ $pembimbing2?->dosen?->nama_dosen ?? '-' }}</strong>
        </div>
    </div>
</div>

<div class="card">
    <h2>Menu Jadwal Konsultasi</h2>

    <div class="advisor-grid">
        @if($punyaPembimbing && $mahasiswa->status_magang === 'selesai')
            <a href="{{ route('mahasiswa.jadwal.ta') }}" class="advisor-card">
                <small>Tugas Akhir / Lap Akhir</small>
                <strong>Bimbingan dengan dosen pembimbing</strong>
            </a>
        @endif

        @if($punyaPembimbing && $mahasiswa->status_magang === 'sedang')
            <a href="{{ route('mahasiswa.jadwal.magang') }}" class="advisor-card">
                <small>Kerja Praktek / Magang</small>
                <strong>Konsultasi magang dengan dosen pembimbing</strong>
            </a>
        @endif

        <a href="{{ route('mahasiswa.jadwal.pa') }}" class="advisor-card">
            <small>Konsul dengan PA</small>
            <strong>Konsultasi akademik dengan dosen PA/wali</strong>
        </a>
    </div>
</div>

@endsection