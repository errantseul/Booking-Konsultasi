@extends('layouts.app')

@section('title', 'Logbook Saya')
@section('page-title', 'Logbook Saya')

@section('content')

<div class="card">
    <h2>Tambah Logbook</h2>

    <form method="POST" action="{{ route('mahasiswa.logbook.store') }}" class="form-grid">
        @csrf

        <div>
            <label>Booking Selesai</label>
            <select name="booking_konsultasi_id" required>
                <option value="">Pilih booking</option>
                @foreach($bookingSelesai as $booking)
                    <option value="{{ $booking->id }}">
                        {{ $booking->dosen->nama_dosen }} - {{ $booking->topik }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Tanggal</label>
            <input type="date" name="tanggal" required>
        </div>

        <div>
            <label>Subjek</label>
            <input type="text" name="subjek" required placeholder="Contoh: Pengajuan Judul">
        </div>

        <div style="grid-column: 1 / -1;">
            <label>Uraian</label>
            <textarea name="uraian" rows="4" placeholder="Tulis uraian hasil konsultasi"></textarea>
        </div>

        <button class="btn-primary">Simpan Logbook</button>
    </form>
</div>

<div class="card">
    <h2>Logbook Dosen Pembimbing</h2>

    <table class="table">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Subjek</th>
            <th>Presensi</th>
            <th>Status</th>
            <th>Uraian</th>
        </tr>

        @foreach($logbooks->where('jenis_logbook', 'pembimbing') as $logbook)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $logbook->tanggal }}</td>
                <td>{{ $logbook->subjek }}</td>
                <td>
                    <span class="badge green">
                        {{ $logbook->presensi ? ucfirst(str_replace('_', ' ', $logbook->presensi)) : '-' }}
                    </span>
                </td>
                <td>
                    <span class="badge green">
                        {{ $logbook->status_logbook ? strtoupper($logbook->status_logbook) : 'MENUNGGU' }}
                    </span>
                </td>
                <td>{{ $logbook->uraian }}</td>
            </tr>
        @endforeach
    </table>
</div>

<div class="card">
    <h2>Logbook Dosen PA</h2>

    <table class="table">
        <tr>
            <th>No</th>
            <th>Tanggal</th>
            <th>Subjek</th>
            <th>Uraian</th>
        </tr>

        @foreach($logbooks->where('jenis_logbook', 'pa') as $logbook)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $logbook->tanggal }}</td>
                <td>{{ $logbook->subjek }}</td>
                <td>{{ $logbook->uraian }}</td>
            </tr>
        @endforeach
    </table>
</div>

@endsection