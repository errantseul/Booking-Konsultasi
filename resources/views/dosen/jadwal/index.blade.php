@extends('layouts.app')

@section('title', 'Jadwal Saya')
@section('page-title', 'Jadwal Saya')

@section('content')

{{-- Form Edit (tersembunyi, muncul saat tombol Edit diklik) --}}
<div 
    id="modal-edit" 
    data-action-base="{{ url('dosen/jadwal') }}"
    style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.4); z-index:999; align-items:center; justify-content:center;"
>
    <div style="background:#fff; border-radius:8px; padding:24px; width:500px; max-width:95%">
        <h3 style="margin-bottom:16px">Edit Jadwal</h3>
        <form id="form-edit" method="POST" class="form-grid">
            @csrf
            @method('PUT')
            <div>
                <label>Tanggal</label>
                <input type="date" name="tanggal" id="edit-tanggal" required>
            </div>
            <div>
                <label>Jam Mulai</label>
                <input type="time" name="jam_mulai" id="edit-jam-mulai" required>
            </div>
            <div>
                <label>Jam Selesai</label>
                <input type="time" name="jam_selesai" id="edit-jam-selesai" required>
            </div>
            <div>
                <label>Kuota</label>
                <input type="number" name="kuota" id="edit-kuota" min="1" required>
            </div>
            <div>
                <label>Mode</label>
                <select name="mode" id="edit-mode" required>
                    <option value="offline">Offline</option>
                    <option value="online">Online</option>
                </select>
            </div>
            <div>
                <label>Lokasi / Link Meeting</label>
                <input type="text" name="lokasi" id="edit-lokasi">
            </div>
            <div style="display:flex; gap:8px; grid-column:1/-1">
                <button type="submit" class="btn-primary">Simpan Perubahan</button>
                <button type="button" class="btn-logout" onclick="tutupEdit()">Batal</button>
            </div>
        </form>
    </div>
</div>

<div class="card">
    <h2>Buat Jadwal Konsultasi</h2>

    <form method="POST" action="{{ route('dosen.jadwal.store') }}" class="form-grid">
        @csrf

        <div>
            <label>Tanggal</label>
            <input type="date" name="tanggal" required>
        </div>

        <div>
            <label>Jam Mulai</label>
            <input type="time" name="jam_mulai" required>
        </div>

        <div>
            <label>Jam Selesai</label>
            <input type="time" name="jam_selesai" required>
        </div>

        <div>
            <label>Kuota</label>
            <input type="number" name="kuota" min="1" value="1" required>
        </div>

        <div>
            <label>Mode</label>
            <select name="mode" required>
                <option value="offline">Offline</option>
                <option value="online">Online</option>
            </select>
        </div>

        <div>
            <label>Lokasi / Link Meeting</label>
            <input type="text" name="lokasi">
        </div>

        <button class="btn-primary">Simpan Jadwal</button>
    </form>
</div>

<div class="card">
    <h2>Daftar Jadwal Saya</h2>

    <table class="table">
        <tr>
            <th>Tanggal</th>
            <th>Jam</th>
            <th>Mode</th>
            <th>Kuota</th>
            <th>Lokasi</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        @foreach($jadwal as $item)
            <tr>
                <td>{{ $item->tanggal }}</td>
                <td>{{ $item->jam_mulai }} - {{ $item->jam_selesai }}</td>
                <td>{{ ucfirst($item->mode) }}</td>
                <td>{{ $item->booking()->count() }} / {{ $item->kuota }}</td>
                <td>{{ $item->lokasi ?? '-' }}</td>
                <td>{{ ucfirst($item->status_jadwal) }}</td>
                <td style="white-space:nowrap">
                    <button 
    type="button"
    class="btn-primary"
    data-id="{{ $item->id }}"
    data-tanggal="{{ $item->tanggal }}"
    data-jam-mulai="{{ substr($item->jam_mulai, 0, 5) }}"
    data-jam-selesai="{{ substr($item->jam_selesai, 0, 5) }}"
    data-kuota="{{ $item->kuota }}"
    data-mode="{{ $item->mode }}"
    data-lokasi="{{ e($item->lokasi ?? '') }}"
    onclick="bukaEdit(this)"
>
    Edit
</button>

                    <form method="POST" action="{{ route('dosen.jadwal.destroy', $item->id) }}" style="display:inline"
                          onsubmit="return confirm('Yakin ingin menghapus jadwal ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn-danger">Hapus</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </table>
</div>

@endsection

@section('scripts')
<script>
function bukaEdit(button) {
    var modal = document.getElementById('modal-edit');
    var baseUrl = modal.dataset.actionBase;

    document.getElementById('form-edit').action = baseUrl + '/' + button.dataset.id;

    document.getElementById('edit-tanggal').value = button.dataset.tanggal;
    document.getElementById('edit-jam-mulai').value = button.dataset.jamMulai;
    document.getElementById('edit-jam-selesai').value = button.dataset.jamSelesai;
    document.getElementById('edit-kuota').value = button.dataset.kuota;
    document.getElementById('edit-mode').value = button.dataset.mode;
    document.getElementById('edit-lokasi').value = button.dataset.lokasi;

    modal.style.display = 'flex';
}

function tutupEdit() {
    document.getElementById('modal-edit').style.display = 'none';
}

document.getElementById('modal-edit').addEventListener('click', function(e) {
    if (e.target === this) {
        tutupEdit();
    }
});
</script>

@endsection