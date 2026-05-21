@extends('layouts.app')

@section('title', 'Data Dosen')
@section('page-title', 'Data Dosen')

@section('content')

<div class="card">
    <div class="card-header">
        <h2>Data Dosen</h2>

        <a href="{{ route('admin.dosen.create') }}" class="btn-primary">
            + Tambah Dosen
        </a>
    </div>

    <table class="table">
        <tr>
            <th>NIP</th>
            <th>Nama Dosen</th>
            <th>Aksi</th>
        </tr>

        @forelse($dosens as $dosen)
            <tr>
                <td>{{ $dosen->nip }}</td>
                <td>{{ $dosen->nama_dosen }}</td>
                <td style="white-space:nowrap">
                    <a href="{{ route('admin.dosen.edit', $dosen->nip) }}" class="btn-primary">
                        Edit
                    </a>

                    <form 
                        method="POST" 
                        action="{{ route('admin.dosen.destroy', $dosen->nip) }}" 
                        style="display:inline"
                        onsubmit="return confirm('Yakin ingin menghapus dosen ini?')"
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
                <td colspan="3">Belum ada data dosen.</td>
            </tr>
        @endforelse
    </table>
</div>

@endsection