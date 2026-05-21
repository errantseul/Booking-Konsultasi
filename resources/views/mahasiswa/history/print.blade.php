<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>{{ $judul }}</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            color: #111827;
        }

        h2, h3 {
            text-align: center;
            margin: 0;
        }

        .info {
            margin: 24px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 16px;
        }

        th {
            background: #d9edf7;
        }

        th, td {
            border: 1px solid #999;
            padding: 8px;
            font-size: 13px;
            vertical-align: top;
        }

        .print-button {
            margin-bottom: 16px;
        }

        @media print {
            .print-button {
                display: none;
            }
        }
    </style>
</head>
<body>

<button onclick="window.print()" class="print-button">
    Print
</button>

<h2>{{ $judul }}</h2>
<h3>Sistem Booking Konsultasi Akademik</h3>

<div class="info">
    <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
    <p><strong>Nama:</strong> {{ $mahasiswa->nama_mahasiswa }}</p>
    <p><strong>Kelas:</strong> {{ $mahasiswa->kelas }}</p>
    <p><strong>Program Studi:</strong> {{ $mahasiswa->prodi }}</p>
</div>

<table>
    <tr>
        <th>No</th>
        <th>Tanggal</th>
        <th>Dosen</th>
        <th>Subjek</th>
        <th>Presensi</th>
        <th>Status</th>
        <th>Uraian</th>
        <th>Catatan Dosen</th>
    </tr>

    @foreach($historyBimbingan as $history)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $history->tanggal }}</td>
            <td>{{ $history->dosen->nama_dosen ?? '-' }}</td>
            <td>{{ $history->subjek }}</td>
            <td>{{ $history->presensi ?? '-' }}</td>
            <td>{{ $history->status_logbook ? strtoupper($history->status_logbook) : '-' }}</td>
            <td>{{ $history->uraian }}</td>
            <td>{{ $history->catatan_dosen ?? '-' }}</td>
        </tr>
    @endforeach
</table>

</body>
</html>