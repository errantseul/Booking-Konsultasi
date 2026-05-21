@extends('layouts.app')

@section('title', 'Dashboard Admin Jurusan')
@section('page-title', 'Dashboard Admin Jurusan')

@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <span>Total Mahasiswa</span>
        <strong>{{ $totalMahasiswa }}</strong>
    </div>
    <div class="stat-card green">
        <span>Total Dosen</span>
        <strong>{{ $totalDosen }}</strong>
    </div>
    <div class="stat-card orange">
        <span>Total Booking</span>
        <strong>{{ $totalBooking }}</strong>
    </div>
    <div class="stat-card purple">
        <span>Total Logbook</span>
        <strong>{{ $totalLogbook }}</strong>
    </div>
</div>

<div class="card">
    <h2>Monitoring Mahasiswa</h2>

    <table class="table">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Dosen PA</th>
            <th>Pembimbing 1</th>
            <th>Pembimbing 2</th>
        </tr>

        @foreach($mahasiswa as $mhs)
            @php
                $pa = $mhs->pembimbing->firstWhere('jenis_pembimbing', 'pa');
                $p1 = $mhs->pembimbing->firstWhere('jenis_pembimbing', 'pembimbing_1');
                $p2 = $mhs->pembimbing->firstWhere('jenis_pembimbing', 'pembimbing_2');
            @endphp

            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama_mahasiswa }}</td>
                <td>{{ $mhs->kelas }}</td>
                <td>{{ $pa?->dosen?->nama_dosen ?? '-' }}</td>
                <td>{{ $p1?->dosen?->nama_dosen ?? '-' }}</td>
                <td>{{ $p2?->dosen?->nama_dosen ?? '-' }}</td>
            </tr>
        @endforeach
    </table>
</div>

@endsection