@extends('layouts.app')

@section('title', 'Data Mahasiswa')
@section('page-title', 'Data Mahasiswa')

@section('content')

<div class="card">
    <div class="card-header">
        <h2>Data Mahasiswa</h2>

        <a href="{{ route('admin.mahasiswa.create') }}" class="btn-primary">
            + Tambah Mahasiswa
        </a>
    </div>

    <table class="table">
        <tr>
            <th>NIM</th>
            <th>Nama</th>
            <th>Kelas</th>
            <th>Dosen PA</th>
            <th>Pembimbing 1</th>
            <th>Pembimbing 2</th>
            <th>Aksi</th>
        </tr>

        @forelse($mahasiswa as $mhs)
            @php
                $pa = $mhs->pembimbing->firstWhere('jenis_pembimbing', 'pa');
                $p1 = $mhs->pembimbing->firstWhere('jenis_pembimbing', 'pembimbing_1');
                $p2 = $mhs->pembimbing->firstWhere('jenis_pembimbing', 'pembimbing_2');
            @endphp

            <tr>
                <td>{{ $mhs->nim }}</td>
                <td>{{ $mhs->nama_mahasiswa }}</td>
                <td>{{ $mhs->kelas ?? '-' }}</td>
                <td>{{ $pa?->dosen?->nama_dosen ?? '-' }}</td>
                <td>{{ $p1?->dosen?->nama_dosen ?? '-' }}</td>
                <td>{{ $p2?->dosen?->nama_dosen ?? '-' }}</td>
                <td style="white-space:nowrap">
                    <a href="{{ route('admin.mahasiswa.edit', $mhs->nim) }}" class="btn-primary">
                        Edit
                    </a>

                    <form 
                        method="POST" 
                        action="{{ route('admin.mahasiswa.destroy', $mhs->nim) }}" 
                        style="display:inline"
                        onsubmit="return confirm('Yakin ingin menghapus mahasiswa ini?')"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">Belum ada data mahasiswa.</td>
            </tr>
        @endforelse
    </table>
</div>

@endsection