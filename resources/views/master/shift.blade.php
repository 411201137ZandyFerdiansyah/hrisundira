@extends('layouts.app')
@section('title', 'Shift Kerja')
@section('page-title', 'Master Shift Kerja')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Manajemen Shift Kerja</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fa-solid fa-plus me-1"></i>Tambah Shift
    </button>
</div>

<div class="row g-3">
    @forelse($shift as $s)
    <div class="col-md-4">
        <div class="card">
            <div class="card-body">
                <div class="d-flex justify-content-between mb-3">
                    <div class="p-2 rounded bg-primary bg-opacity-10"><i class="fa-solid fa-clock text-primary"></i></div>
                    <span class="badge bg-{{ $s->is_active ? 'success' : 'secondary' }}">{{ $s->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <small class="text-muted">Kode: <strong>{{ $s->kode_shift }}</strong></small>
                <h6 class="fw-bold">{{ $s->nama_shift }}</h6>
                <div class="d-flex gap-3 text-muted" style="font-size:0.85rem;">
                    <span><i class="fa-solid fa-arrow-right me-1 text-success"></i>Masuk: <strong>{{ $s->jam_masuk }}</strong></span>
                    <span><i class="fa-solid fa-arrow-left me-1 text-danger"></i>Keluar: <strong>{{ $s->jam_keluar }}</strong></span>
                </div>
                <small class="text-muted">Toleransi: {{ $s->toleransi_terlambat }} menit (hadir normal sampai {{ \Carbon\Carbon::parse($s->jam_masuk)->addMinutes($s->toleransi_terlambat)->format('H:i') }})</small><br>
                <small class="text-muted">Batas maks: {{ $s->batas_terlambat ?? 120 }} menit — masuk setelah <strong>{{ \Carbon\Carbon::parse($s->jam_masuk)->addMinutes($s->batas_terlambat ?? 120)->format('H:i') }}</strong> = potong 100% tunjangan</small>
            </div>
            <div class="card-footer bg-transparent d-flex gap-2">
                <button class="btn btn-sm btn-outline-warning flex-fill" onclick="editShift({{ $s->id }}, '{{ $s->kode_shift }}', '{{ $s->nama_shift }}', '{{ $s->jam_masuk }}', '{{ $s->jam_keluar }}', {{ $s->toleransi_terlambat }}, {{ $s->batas_terlambat ?? 120 }}, {{ $s->is_active ? 1 : 0 }})">
                    <i class="fa-solid fa-pen me-1"></i>Edit
                </button>
                <form action="{{ route('master.shift.destroy', $s) }}" method="POST" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12"><div class="card text-center py-5 text-muted">Belum ada shift. Tambahkan shift kerja.</div></div>
    @endforelse
</div>

<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog"><form action="{{ route('master.shift.store') }}" method="POST">@csrf
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold">Tambah Shift Kerja</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Kode Shift *</label><input type="text" name="kode_shift" class="form-control" required placeholder="SHIFT1, SHIFT2..."></div>
                <div class="mb-3"><label class="form-label">Nama Shift *</label><input type="text" name="nama_shift" class="form-control" required placeholder="Shift Pagi, Shift Sore..."></div>
                <div class="row g-3">
                    <div class="col-6"><label class="form-label">Jam Masuk *</label><input type="time" name="jam_masuk" class="form-control" required></div>
                    <div class="col-6"><label class="form-label">Jam Keluar *</label><input type="time" name="jam_keluar" class="form-control" required></div>
                </div>
                <div class="mt-3"><label class="form-label">Toleransi Terlambat (menit) <span class="text-muted small">— masih dihitung hadir</span></label><input type="number" name="toleransi_terlambat" class="form-control" value="15" min="0" max="120"></div>
                <div class="mt-3"><label class="form-label">Batas Maks Terlambat (menit) <span class="text-muted small">— jika lebih dari ini, tunjangan dipotong 100%</span></label><input type="number" name="batas_terlambat" class="form-control" value="120" min="1"><div class="form-text">Default 120 menit = jika masuk jam 08:00 maka batas pukul 10:00</div></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </div>
    </form></div>
</div>

<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog"><form id="editForm" method="POST">@csrf @method('PUT')
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold">Edit Shift Kerja</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Kode Shift *</label><input type="text" name="kode_shift" id="e_kode" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Nama Shift *</label><input type="text" name="nama_shift" id="e_nama" class="form-control" required></div>
                <div class="row g-3">
                    <div class="col-6"><label class="form-label">Jam Masuk</label><input type="time" name="jam_masuk" id="e_masuk" class="form-control"></div>
                    <div class="col-6"><label class="form-label">Jam Keluar</label><input type="time" name="jam_keluar" id="e_keluar" class="form-control"></div>
                </div>
                <div class="mt-3"><label class="form-label">Toleransi (menit) <span class="text-muted small">— masih dihitung hadir</span></label><input type="number" name="toleransi_terlambat" id="e_tol" class="form-control" min="0"></div>
                <div class="mt-3"><label class="form-label">Batas Maks Terlambat (menit) <span class="text-muted small">— potong 100% tunjangan</span></label><input type="number" name="batas_terlambat" id="e_batas" class="form-control" min="1"></div>
                <div class="mt-3 form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" id="e_active" value="1"><label class="form-check-label" for="e_active">Aktif</label></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Update</button></div>
        </div>
    </form></div>
</div>
@endsection
@push('scripts')
<script>
function editShift(id, kode, nama, masuk, keluar, tol, batas, active) {
    document.getElementById('editForm').action = `/master/shift/${id}`;
    document.getElementById('e_kode').value = kode;
    document.getElementById('e_nama').value = nama;
    document.getElementById('e_masuk').value = masuk;
    document.getElementById('e_keluar').value = keluar;
    document.getElementById('e_tol').value = tol;
    document.getElementById('e_batas').value = batas;
    document.getElementById('e_active').checked = active;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush
