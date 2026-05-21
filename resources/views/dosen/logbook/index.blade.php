@extends('layouts.app')

@section('title', 'History Bimbingan')
@section('page-title', 'History Bimbingan')

@section('content')

<div class="card">
    <h2>History Bimbingan Mahasiswa</h2>

    <table class="table">
        <tr>
            <th>Mahasiswa</th>
            <th>Tanggal</th>
            <th>Subjek</th>
            <th>Jenis</th>
            <th>Presensi</th>
            <th>Status</th>
            <th>Uraian</th>
            <th>Catatan Dosen</th>
            <th>Aksi</th>
        </tr>

        @forelse($logbooks as $logbook)
            <tr>
                <td>{{ $logbook->mahasiswa->nama_mahasiswa ?? '-' }}</td>
                <td>{{ $logbook->tanggal }}</td>
                <td>{{ $logbook->subjek }}</td>
                <td>{{ ucfirst($logbook->jenis_logbook) }}</td>

                @if($logbook->presensi === 'hadir')
                    <td><span class="badge green">Hadir</span></td>
                @elseif($logbook->presensi === 'tidak_hadir')
                    <td><span class="badge orange">Tidak Hadir</span></td>
                @else
                    <td>-</td>
                @endif

                @if($logbook->status_logbook === 'acc')
                    <td><span class="badge green">ACC</span></td>
                @elseif($logbook->status_logbook === 'revisi')
                    <td><span class="badge orange">Revisi</span></td>
                @else
                    <td><span class="badge orange">Menunggu</span></td>
                @endif

                <td>{{ $logbook->uraian ?? '-' }}</td>
                <td>{{ $logbook->catatan_dosen ?? '-' }}</td>

                <td style="min-width: 280px;">
                    @if($logbook->jenis_logbook === 'pembimbing')
                        <form method="POST" action="{{ route('dosen.logbook.validasi', $logbook->id) }}">
                            @csrf

                            <label>Presensi</label>
                            <select name="presensi" required>
                                <option value="hadir" @selected($logbook->presensi === 'hadir')>
                                    Hadir
                                </option>
                                <option value="tidak_hadir" @selected($logbook->presensi === 'tidak_hadir')>
                                    Tidak Hadir
                                </option>
                            </select>

                            <label>Status</label>
                            <select name="status_logbook" required>
                                <option value="acc" @selected($logbook->status_logbook === 'acc')>
                                    ACC
                                </option>
                                <option value="revisi" @selected($logbook->status_logbook === 'revisi')>
                                    Revisi
                                </option>
                            </select>

                            <label>Uraian</label>
                            <textarea 
                                name="uraian" 
                                rows="3" 
                                placeholder="Contoh: Lanjutkan ke program dan laporan"
                            >{{ old('uraian', $logbook->uraian) }}</textarea>

                            <label>Catatan Dosen</label>
                            <textarea 
                                name="catatan_dosen" 
                                rows="3" 
                                placeholder="Catatan tambahan dari dosen"
                            >{{ old('catatan_dosen', $logbook->catatan_dosen) }}</textarea>

                            <button type="submit" class="btn-primary">
                                Validasi
                            </button>
                        </form>
                    @else
                        Konsultasi PA
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="9">Belum ada history bimbingan mahasiswa.</td>
            </tr>
        @endforelse
    </table>
</div>

@endsection