@extends('layouts.app')

@section('title', 'Edit Dosen')
@section('page-title', 'Edit Dosen')

@section('content')

<div class="card">
    <h2>Form Edit Dosen</h2>

    <form method="POST" action="{{ route('admin.dosen.update', $dosen->nip) }}" class="form-grid">
        @csrf
        @method('PUT')

        <div>
            <label>NIP</label>
            <input type="text" value="{{ $dosen->nip }}" readonly>
        </div>

        <div>
            <label>Nama Dosen</label>
            <input type="text" name="nama_dosen" value="{{ old('nama_dosen', $dosen->nama_dosen) }}" required>
        </div>

        <div style="grid-column:1/-1; display:flex; gap:8px;">
            <button type="submit" class="btn-primary">Simpan Perubahan</button>
            <a href="{{ route('admin.dosen.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>
</div>

@endsection