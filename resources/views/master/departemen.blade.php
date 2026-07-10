@extends('layouts.app')
@section('title', 'Master Departemen')
@section('page-title', 'Master Departemen')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Manajemen Departemen</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fa-solid fa-plus me-1"></i>Tambah Departemen
    </button>
</div>

<!-- Success Popup -->
<div class="modal fade" id="successModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-body text-center py-5">
                <div class="success-icon mb-3">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h5 class="fw-bold mb-2">Berhasil!</h5>
                <p class="text-muted mb-4" id="successMessage">Departemen berhasil ditambahkan.</p>
                <button type="button" class="btn btn-primary px-4" data-bs-dismiss="modal">OK</button>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    @forelse($departemen as $d)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-2">
                    <div>
                        @if($d->direktorat)
                        <span class="badge bg-dark mb-1">{{ $d->direktorat->kode }}</span>
                        @endif
                        <span class="badge bg-primary mb-1">{{ $d->kode }}</span>
                        <h6 class="fw-bold mb-0">{{ $d->nama_departemen }}</h6>
                        @if($d->direktorat)
                        <small class="text-muted d-block" style="font-size:0.75rem;">
                            <i class="fa-solid fa-building me-1"></i>{{ $d->direktorat->nama_direktorat }}
                        </small>
                        @endif
                    </div>
                    <span class="badge bg-{{ $d->is_active ? 'success' : 'secondary' }}">{{ $d->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                </div>
                <p class="text-muted mb-2" style="font-size:0.82rem;">{{ $d->deskripsi ?? 'Tidak ada deskripsi' }}</p>
                <div class="d-flex gap-3 text-muted" style="font-size:0.8rem;">
                    <span><i class="fa-solid fa-users me-1"></i>{{ $d->karyawan_count }} Karyawan</span>
                    <span><i class="fa-solid fa-sitemap me-1"></i>{{ $d->jabatan->count() }} Jabatan</span>
                </div>
            </div>
            <div class="card-footer bg-transparent d-flex gap-2">
                <button class="btn btn-sm btn-outline-warning flex-fill" onclick="editDept({{ $d->id }}, '{{ $d->kode }}', '{{ $d->nama_departemen }}', '{{ $d->deskripsi }}', {{ $d->is_active ? 1 : 0 }}, {{ $d->direktorat_id ?? 'null' }})">
                    <i class="fa-solid fa-pen me-1"></i>Edit
                </button>
                <form action="{{ route('master.departemen.destroy', $d) }}" method="POST" onsubmit="return confirm('Hapus departemen ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                </form>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card text-center py-5 text-muted">
            <i class="fa-solid fa-building fa-3x mb-3 d-block opacity-25"></i>
            <p>Belum ada departemen. Tambahkan departemen pertama.</p>
        </div>
    </div>
    @endforelse
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('master.departemen.store') }}" method="POST">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h6 class="modal-title fw-bold">Tambah Departemen</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Direktorat</label>
                        <select name="direktorat_id" class="form-select">
                            <option value="">- Pilih Direktorat -</option>
                            @foreach($direktorat as $dir)
                            <option value="{{ $dir->id }}">{{ $dir->kode }} - {{ $dir->nama_direktorat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">Kode *</label><input type="text" name="kode" class="form-control" required placeholder="Contoh: IT, HR, FIN"></div>
                    <div class="mb-3"><label class="form-label">Nama Departemen *</label><input type="text" name="nama_departemen" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" class="form-control" rows="2"></textarea></div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="editForm" method="POST">
            @csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header"><h6 class="modal-title fw-bold">Edit Departemen</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="mb-3"><label class="form-label">Direktorat</label>
                        <select name="direktorat_id" id="edit_direktorat_id" class="form-select">
                            <option value="">- Pilih Direktorat -</option>
                            @foreach($direktorat as $dir)
                            <option value="{{ $dir->id }}">{{ $dir->kode }} - {{ $dir->nama_direktorat }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3"><label class="form-label">Kode *</label><input type="text" name="kode" id="edit_kode" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Nama Departemen *</label><input type="text" name="nama_departemen" id="edit_nama" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Deskripsi</label><textarea name="deskripsi" id="edit_deskripsi" class="form-control" rows="2"></textarea></div>
                    <div class="mb-3">
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" name="is_active" id="edit_active" value="1">
                            <label class="form-check-label" for="edit_active">Aktif</label>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-warning">Update</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<style>
.success-icon {
    font-size: 4rem;
    color: #10b981;
    animation: successPop 0.6s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

@keyframes successPop {
    0% {
        transform: scale(0) rotate(-180deg);
        opacity: 0;
    }
    50% {
        transform: scale(1.2) rotate(10deg);
    }
    100% {
        transform: scale(1) rotate(0deg);
        opacity: 1;
    }
}

#successModal .modal-content {
    animation: slideUp 0.4s ease-out;
}

@keyframes slideUp {
    from {
        transform: translateY(50px);
        opacity: 0;
    }
    to {
        transform: translateY(0);
        opacity: 1;
    }
}
</style>
<script>
function editDept(id, kode, nama, deskripsi, isActive, direktoratId) {
    document.getElementById('editForm').action = `/master/departemen/${id}`;
    document.getElementById('edit_kode').value = kode;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_deskripsi').value = deskripsi || '';
    document.getElementById('edit_active').checked = isActive;
    document.getElementById('edit_direktorat_id').value = direktoratId || '';
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

// Show success modal on page load if there's a success message
document.addEventListener('DOMContentLoaded', function() {
    @if(session('success'))
    document.getElementById('successMessage').textContent = '{{ session('success') }}';
    new bootstrap.Modal(document.getElementById('successModal')).show();
    @endif
});
</script>
@endpush
