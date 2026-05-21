@extends('layouts.app')

@section('title', $judulHalaman)
@section('page-title', $judulHalaman)

@section('content')

@php
    $subjekPa = [
        'Konsultasi Nilai',
        'Evaluasi Studi',
        'Konsultasi KRS',
        'Konsultasi KHS',
        'Kendala Perkuliahan',
        'Rencana Studi Semester Berikutnya',
        'Lainnya',
    ];

    $subjekPembimbing = [
        'Pengajuan Judul',
        'Pengesahan Judul',
        'Surat Permintaan Data ke Perusahaan',
        'Surat Balasan Perusahaan',
        'Bab 1',
        'Bab 2',
        'Bab 3',
        'Bab 4',
        'Bab 5',
        'Revisi Laporan',
        'Finalisasi Laporan',
        'Lainnya',
    ];

    if ($kategori === 'pa') {
        $subjekList = $subjekPa;
    } elseif ($kategori === 'magang') {
        $subjekList = [
            'Pengajuan Tempat Magang',
            'Surat Pengantar Magang',
            'Surat Balasan Perusahaan',
            'Laporan Mingguan Magang',
            'Bimbingan Laporan Magang',
            'Revisi Laporan Magang',
            'Finalisasi Laporan Magang',
            'Lainnya',
        ];
    } else {
        $subjekList = $subjekPembimbing;
    }
@endphp

<div class="card">
    <h2>{{ $judulHalaman }}</h2>
    <p style="color:#64748b; margin-top:0;">
        {{ $deskripsiHalaman }}
    </p>

    <div class="advisor-grid">
        @forelse($pembimbing as $item)
            <div class="advisor-card">
                <small>
                    @if($item->jenis_pembimbing === 'pa')
                        Dosen PA/Wali
                    @elseif($item->jenis_pembimbing === 'pembimbing_1')
                        Pembimbing 1
                    @else
                        Pembimbing 2
                    @endif
                </small>
                <strong>{{ $item->dosen->nama_dosen ?? '-' }}</strong>
            </div>
        @empty
            <div class="advisor-card">
                <small>Belum ada dosen</small>
                <strong>Hubungi admin jurusan.</strong>
            </div>
        @endforelse
    </div>
</div>

<div class="card">
    <h2>Jadwal Tersedia</h2>

    <table class="table">
        <tr>
            <th>Dosen</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Mode</th>
            <th>Kuota</th>
            <th>Lokasi</th>
            <th>Aksi</th>
        </tr>

        @forelse($jadwalTersedia as $jadwal)
            <tr>
                <td>{{ $jadwal->dosen->nama_dosen ?? '-' }}</td>
                <td>{{ $jadwal->tanggal }}</td>
                <td>{{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}</td>
                <td>
                    <span class="badge blue">{{ ucfirst($jadwal->mode) }}</span>
                </td>
                <td>{{ $jadwal->booking()->count() }} / {{ $jadwal->kuota }}</td>
                <td>{{ $jadwal->lokasi ?? '-' }}</td>
                <td>
                    <form method="POST" action="{{ route('mahasiswa.booking.store', $jadwal->id) }}">
    @csrf

    <input type="hidden" name="kategori_konsultasi" value="{{ $kategori }}">

    <button type="submit" class="btn-primary">
        Booking
    </button>
</form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Belum ada jadwal tersedia.</td>
            </tr>
        @endforelse
    </table>
</div>

<div class="card">
    <h2>Booking Saya</h2>

    <table class="table">
        <tr>
            <th>Dosen</th>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Kategori</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @forelse($bookingSaya as $booking)
            <tr>
                <td>{{ $booking->dosen->nama_dosen ?? '-' }}</td>
                <td>{{ $booking->jadwal?->tanggal ?? '-' }}</td>
                <td>{{ $booking->jadwal?->jam_mulai ?? '-' }} - {{ $booking->jadwal?->jam_selesai ?? '-' }}</td>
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
                    @php
                        $warna = match($booking->status_booking) {
                            'menunggu'  => 'orange',
                            'disetujui' => 'green',
                            'selesai'   => 'blue',
                            default     => 'orange',
                        };
                    @endphp
                    <span class="badge {{ $warna }}">{{ ucfirst($booking->status_booking) }}</span>
                    @if($booking->status_booking === 'ditolak' && $booking->alasan_penolakan)
                        <br><small style="color:#888">Alasan: {{ $booking->alasan_penolakan }}</small>
                    @endif
                </td>
                <td>
                    @if($booking->status_booking === 'menunggu')
                        <form method="POST" action="{{ route('mahasiswa.booking.batal', $booking->id) }}"
                              onsubmit="return confirm('Yakin ingin membatalkan booking ini?')">
                            @csrf
                            <button type="submit" class="btn-danger">Batalkan</button>
                        </form>
                    @else
                        -
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">Belum ada booking.</td>
            </tr>
        @endforelse
    </table>
</div>

<div class="card">
    <h2>Tambah History Bimbingan</h2>

    @if($bookingUntukHistory->count() > 0)
        <form method="POST" action="{{ route('mahasiswa.logbook.store') }}" class="form-grid">
            @csrf

            <div>
                <label>Booking Sedang Bimbingan</label>
                <select name="booking_konsultasi_id" required>
                    <option value="">Pilih Booking</option>
                    @foreach($bookingUntukHistory as $booking)
                        <option value="{{ $booking->id }}">
                            {{ $booking->dosen->nama_dosen ?? '-' }}
                            -
                            {{ $booking->jadwal?->tanggal ?? '-' }}
                            -
                            {{ $booking->jadwal?->jam_mulai ?? '-' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label>Subjek</label>
                <select name="subjek" required>
                    <option value="">Pilih Subjek</option>
                    @foreach($subjekList as $subjek)
                        <option value="{{ $subjek }}">{{ $subjek }}</option>
                    @endforeach
                </select>
            </div>

            <div style="grid-column:1/-1;">
                <button type="submit" class="btn-primary">
                    Simpan History
                </button>
            </div>
        </form>
    @else
        <div class="alert-error">
            Belum ada booking dengan status sedang bimbingan.
        </div>
    @endif
</div>

@if($jenisBooking === 'pembimbing')
    @foreach($pembimbing as $itemPembimbing)
        @php
            $historyDosen = $historyBimbingan->where('nip_dosen', $itemPembimbing->nip_dosen);
        @endphp

        <div class="card">
            <div class="card-header">
                <h2>History Bimbingan - {{ $itemPembimbing->dosen->nama_dosen ?? '-' }}</h2>

                <a 
                    href="{{ route('mahasiswa.history.print', ['pembimbing', $itemPembimbing->nip_dosen]) }}" 
                    class="btn-primary" 
                    target="_blank"
                >
                    Print
                </a>
            </div>

            <table class="table">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Subjek</th>
                    <th>Presensi</th>
                    <th>Status</th>
                    <th>Uraian</th>
                    <th>Catatan Dosen</th>
                </tr>

                @forelse($historyDosen as $history)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $history->tanggal }}</td>
                        <td>{{ $history->subjek }}</td>
                        <td>
                            @if($history->presensi === 'hadir')
                                <span class="badge green">Hadir</span>
                            @elseif($history->presensi === 'tidak_hadir')
                                <span class="badge orange">Tidak Hadir</span>
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            @if($history->status_logbook === 'acc')
                                <span class="badge green">ACC</span>
                            @elseif($history->status_logbook === 'revisi')
                                <span class="badge orange">Revisi</span>
                            @else
                                <span class="badge orange">Menunggu</span>
                            @endif
                        </td>
                        <td>{{ $history->uraian ?? '-' }}</td>
                        <td>{{ $history->catatan_dosen ?? '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7">
                            Belum ada history bimbingan dengan dosen ini.
                        </td>
                    </tr>
                @endforelse
            </table>
        </div>
    @endforeach
@else
    <div class="card">
        <div class="card-header">
            <h2>History Konsultasi Akademik</h2>

            <a 
                href="{{ route('mahasiswa.history.print', ['pa']) }}" 
                class="btn-primary" 
                target="_blank"
            >
                Print
            </a>
        </div>

        <table class="table">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Dosen PA</th>
                <th>Subjek</th>
                <th>Uraian</th>
            </tr>

            @forelse($historyBimbingan as $history)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $history->tanggal }}</td>
                    <td>{{ $history->dosen->nama_dosen ?? '-' }}</td>
                    <td>{{ $history->subjek }}</td>
                    <td>{{ $history->uraian ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">
                        Belum ada history konsultasi akademik.
                    </td>
                </tr>
            @endforelse
        </table>
    </div>
@endif

@endsection