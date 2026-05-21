@extends('layouts.app')

@section('title', 'Tambah Dosen')
@section('page-title', 'Tambah Dosen')

@section('content')

<div class="card">
    <h2>Form Tambah Dosen</h2>

    <form method="POST" action="{{ route('admin.dosen.store') }}" class="form-grid">
        @csrf

        <div>
            <label>NIP</label>
            <input type="text" name="nip" value="{{ old('nip') }}" required>
        </div>

        <div>
            <label>Nama Dosen</label>
            <input type="text" name="nama_dosen" value="{{ old('nama_dosen') }}" required>
        </div>

        <div style="grid-column:1/-1; display:flex; gap:8px;">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.dosen.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>
</div>

@endsection