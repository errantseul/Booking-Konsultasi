@extends('layouts.app')

@section('title', 'Dashboard Dosen')
@section('page-title', 'Dashboard Dosen')

@section('content')

<div class="stats-grid">
    <div class="stat-card">
        <span>Mahasiswa Bimbingan</span>
        <strong>{{ $mahasiswaBimbingan->count() }}</strong>
    </div>
    <div class="stat-card green">
        <span>Jadwal Minggu Ini</span>
        <strong>{{ $jadwalMingguIni->count() }}</strong>
    </div>
    <div class="stat-card orange">
        <span>Booking Menunggu</span>
        <strong>{{ $bookingTerbaru->where('status_booking', 'menunggu')->count() }}</strong>
    </div>
    <div class="stat-card purple">
        <span>Logbook</span>
        <strong>{{ $dosen->logbook()->count() }}</strong>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Booking Konsultasi Terbaru</h2>
    </div>

    <table class="table">
        <tr>
            <th>Mahasiswa</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($bookingTerbaru as $booking)
            <tr>
                <td>{{ $booking->mahasiswa->nama_mahasiswa }}</td>
                <td>{{ $booking->jadwal->tanggal }}</td>
                <td>{{ $booking->jadwal->jam_mulai }} - {{ $booking->jadwal->jam_selesai }}</td>
                <td>
    @if($booking->kategori_konsultasi === 'pa')
        Konsul dengan PA
    @elseif($booking->kategori_konsultasi === 'magang')
        Kerja Praktik / Magang
    @else
        Tugas Akhir / Lap Akhir
    @endif
</td>
                <td>
                    {{ ucfirst($booking->status_booking) }}
                    @if($booking->status_booking === 'ditolak' && $booking->alasan_penolakan)
                        <br><small style="color:#888">Alasan: {{ $booking->alasan_penolakan }}</small>
                    @endif
                </td>
                <td>
                    @if($booking->status_booking === 'menunggu')
    <form method="POST" action="{{ route('dosen.booking.setujui', $booking->id) }}" style="display:inline">
        @csrf
        <button type="submit" class="btn-primary">Setujui Bimbingan</button>
    </form>

    <button type="button" class="btn-danger" onclick="tampilFormTolak(this)">
        Tolak
    </button>
@elseif($booking->status_booking === 'sedang_bimbingan')
    <form method="POST" action="{{ route('dosen.booking.selesai', $booking->id) }}">
        @csrf
        <button type="submit" class="btn-success">Selesai</button>
    </form>
@else
    -
@endif
                </td>
            </tr>
            @if($booking->status_booking === 'menunggu')
            <tr class="form-tolak-row" id="form-tolak-{{ $booking->id }}" style="display:none; background:#fff8f8">
                <td colspan="6">
                    <form method="POST" action="{{ route('dosen.booking.tolak', $booking->id) }}" style="display:flex; gap:8px; align-items:center; padding:8px 0">
                        @csrf
                        <input type="text" name="alasan_penolakan" placeholder="Tuliskan alasan penolakan..." style="flex:1; padding:6px 10px; border:1px solid #ddd; border-radius:4px" required>
                        <button type="submit" class="btn-danger">Konfirmasi Tolak</button>
                        <button 
    type="button" 
    class="btn-secondary" 
    data-booking-id="{{ $booking->id }}"
    onclick="tutupFormTolak(this)"
>
    Batal
</button>
                    </form>
                </td>
            </tr>
            @endif
        @endforeach
    </table>
</div>

<div class="card">
    <h2>Jadwal Saya Minggu Ini</h2>

    <table class="table">
        <tr>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Mode</th>
            <th>Kuota</th>
            <th>Lokasi</th>
        </tr>

        @foreach($jadwalMingguIni as $jadwal)
            <tr>
                <td>{{ $jadwal->tanggal }}</td>
                <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                <td>{{ ucfirst($jadwal->mode) }}</td>
                <td>{{ $jadwal->booking()->count() }} / {{ $jadwal->kuota }}</td>
                <td>{{ $jadwal->lokasi }}</td>
            </tr>
        @endforeach
    </table>
</div>

@endsection

@section('scripts')
<script>
function tampilFormTolak(btn) {
    var row = btn.closest('tr');
    var nextRow = row.nextElementSibling;

    if (nextRow && nextRow.classList.contains('form-tolak-row')) {
        nextRow.style.display = 'table-row';
    }
}

function tutupFormTolak(btn) {
    var id = btn.dataset.bookingId;
    var row = document.getElementById('form-tolak-' + id);

    if (row) {
        row.style.display = 'none';
    }
}
</script>
@endsection