@extends('layouts.app')

@section('title', 'Tambah Mahasiswa')
@section('page-title', 'Tambah Mahasiswa')

@section('content')

@php
    $kelasList = [
        '1 IA', '1 IB', '1 IC',
        '2 IA', '2 IB', '2 IC',
        '3 IA', '3 IB', '3 IC',
        '4 IA', '4 IB', '4 IC',
        '5 IA', '5 IB', '5 IC',
        '6 IA', '6 IB', '6 IC',
    ];

    $semesterList = [1, 2, 3, 4, 5, 6];

    $prodiList = [
        'D3 Manajemen Informatika',
        'D4 Manajemen Informatika',
    ];

    $angkatanList = range(date('Y'), date('Y') - 6);
@endphp

<div class="card">
    <h2>Form Tambah Mahasiswa</h2>

    <form method="POST" action="{{ route('admin.mahasiswa.store') }}" class="form-grid">
        @csrf

        <div>
            <label>NIM</label>
            <input type="text" name="nim" value="{{ old('nim') }}" required>
        </div>

        <div>
            <label>Nama Mahasiswa</label>
            <input type="text" name="nama_mahasiswa" value="{{ old('nama_mahasiswa') }}" required>
        </div>

        <div>
            <label>Kelas</label>
            <select name="kelas" required>
                <option value="">Pilih Kelas</option>
                @foreach($kelasList as $kelas)
                    <option value="{{ $kelas }}" @selected(old('kelas') == $kelas)>
                        {{ $kelas }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Semester</label>
            <select name="semester" required>
                <option value="">Pilih Semester</option>
                @foreach($semesterList as $semester)
                    <option value="{{ $semester }}" @selected(old('semester') == $semester)>
                        Semester {{ $semester }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Program Studi</label>
            <select name="prodi" required>
                <option value="">Pilih Program Studi</option>
                @foreach($prodiList as $prodi)
                    <option value="{{ $prodi }}" @selected(old('prodi', 'D3 Manajemen Informatika') == $prodi)>
                        {{ $prodi }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Angkatan</label>
            <select name="angkatan" required>
                <option value="">Pilih Angkatan</option>
                @foreach($angkatanList as $angkatan)
                    <option value="{{ $angkatan }}" @selected(old('angkatan') == $angkatan)>
                        {{ $angkatan }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
    <label>Status Magang</label>
    <select name="status_magang" required>
        <option value="belum" @selected(old('status_magang', 'belum') === 'belum')>
            Belum Magang
        </option>
        <option value="sedang" @selected(old('status_magang') === 'sedang')>
            Sedang Magang
        </option>
        <option value="selesai" @selected(old('status_magang') === 'selesai')>
            Selesai Magang
        </option>
    </select>
</div>

        <div>
            <label>Email <small style="font-weight: normal; color:#64748b;">(opsional)</small></label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <div>
            <label>Dosen PA</label>
            <select name="dosen_pa" required>
                <option value="">Pilih Dosen PA</option>
                @foreach($dosens as $dosen)
                    <option value="{{ $dosen->nip }}" @selected(old('dosen_pa') == $dosen->nip)>
                        {{ $dosen->nama_dosen }} - {{ $dosen->nip }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Pembimbing 1</label>
            <select name="pembimbing_1">
                <option value="">Pilih Pembimbing 1</option>
                @foreach($dosens as $dosen)
                    <option value="{{ $dosen->nip }}" @selected(old('pembimbing_1') == $dosen->nip)>
                        {{ $dosen->nama_dosen }} - {{ $dosen->nip }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label>Pembimbing 2</label>
            <select name="pembimbing_2">
                <option value="">Pilih Pembimbing 2</option>
                @foreach($dosens as $dosen)
                    <option value="{{ $dosen->nip }}" @selected(old('pembimbing_2') == $dosen->nip)>
                        {{ $dosen->nama_dosen }} - {{ $dosen->nip }}
                    </option>
                @endforeach
            </select>
        </div>

        <div style="grid-column:1/-1; display:flex; gap:8px;">
            <button type="submit" class="btn-primary">Simpan</button>
            <a href="{{ route('admin.mahasiswa.index') }}" class="btn-secondary">Kembali</a>
        </div>
    </form>
</div>

@endsection