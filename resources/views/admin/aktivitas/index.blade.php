@extends('layouts.app')

@section('title', 'Monitoring Aktivitas')
@section('page-title', 'Monitoring Aktivitas')

@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <span>Total Jadwal</span>
        <strong>{{ $totalJadwal }}</strong>
    </div>

    <div class="stat-card green">
        <span>Total Booking</span>
        <strong>{{ $totalBooking }}</strong>
    </div>

    <div class="stat-card orange">
        <span>Konsultasi Selesai</span>
        <strong>{{ $totalSelesai }}</strong>
    </div>

    <div class="stat-card purple">
        <span>Total Logbook</span>
        <strong>{{ $totalLogbook }}</strong>
    </div>
</div>

<div class="card">
    <h2>Aktivitas Konsultasi Mahasiswa dan Dosen</h2>

    <table class="table">
        <tr>
            <th>Tanggal</th>
            <th>Mahasiswa</th>
            <th>Dosen</th>
            <th>Topik</th>
            <th>Jenis</th>
            <th>Status Booking</th>
            <th>Status Logbook</th>
        </tr>

        @forelse($booking as $item)
            <tr>
                <td>{{ $item->jadwal?->tanggal ?? '-' }}</td>
                <td>
                    {{ $item->mahasiswa?->nama_mahasiswa ?? '-' }}
                    <br>
                    <small>{{ $item->nim }}</small>
                </td>
                <td>
                    {{ $item->dosen?->nama_dosen ?? '-' }}
                    <br>
                    <small>{{ $item->nip_dosen }}</small>
                </td>
                <td>{{ $item->topik }}</td>
                <td>{{ ucfirst($item->jenis_booking) }}</td>
                <td>{{ ucfirst($item->status_booking) }}</td>
                <td>
                    @if($item->logbook)
                        {{ $item->logbook->status_logbook ? strtoupper($item->logbook->status_logbook) : 'Tercatat' }}
                    @else
                        Belum ada
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Belum ada aktivitas konsultasi.</td>
            </tr>
        @endforelse
    </table>
</div>

@endsection