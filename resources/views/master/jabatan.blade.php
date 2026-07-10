@extends('layouts.app')
@section('title', 'Master Jabatan')
@section('page-title', 'Master Jabatan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Manajemen Jabatan</h5>
    <div>
        <a href="{{ route('master.jabatan.generate-default') }}" class="btn btn-success me-2" onclick="return confirm('Buat jabatan default untuk semua departemen?')">
            <i class="fa-solid fa-bolt me-1"></i>Generate Jabatan Default
        </a>
        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
            <i class="fa-solid fa-plus me-1"></i>Tambah Jabatan
        </button>
    </div>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 datatable">
            <thead>
                <tr><th>Kode</th><th>Nama Jabatan</th><th>Direktorat</th><th>Departemen</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($jabatan as $j)
                <tr>
                    <td><code>{{ $j->kode }}</code></td>
                    <td class="fw-semibold">{{ $j->nama_jabatan }}</td>
                    <td>{{ $j->departemen->direktorat->kode ?? '-' }}</td>
                    <td>{{ $j->departemen->nama_departemen }}</td>
                    <td><span class="badge bg-{{ $j->is_active ? 'success' : 'secondary' }}">{{ $j->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <div class="btn-group btn-group-sm">
                            <button class="btn btn-outline-warning" onclick="editJab({{ $j->id }}, '{{ $j->kode }}', '{{ $j->nama_jabatan }}', {{ $j->departemen_id ?? 'null' }}, {{ $j->departemen->direktorat_id ?? 'null' }})">
                                <i class="fa-solid fa-pen"></i>
                            </button>
                            <form action="{{ route('master.jabatan.destroy', $j) }}" method="POST" onsubmit="return confirm('Hapus?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data jabatan</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('master.jabatan.store') }}" method="POST">@csrf
            <div class="modal-content">
                <div class="modal-header"><h6 class="modal-title fw-bold">Tambah Jabatan</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Kode <small class="text-muted">(kosongkan untuk otomatis)</small></label><input type="text" name="kode" class="form-control" maxlength="50" placeholder="Contoh: LAB ILKOM-STF"></div>
                        <div class="col-md-8">
                            <label class="form-label">Nama Jabatan *</label>
                            <select name="nama_jabatan_select" id="nama_jabatan_select" class="form-select" onchange="toggleManualJabatan('add')">
                                <option value="">Pilih Jabatan</option>
                                <option value="Staff">Staff</option>
                                <option value="Kepala Sub Bagian">Kepala Sub Bagian</option>
                                <option value="Kepala Bagian">Kepala Bagian</option>
                                <option value="Kepala Biro">Kepala Biro</option>
                                <option value="Direktur">Direktur</option>
                                <option value="Dekan">Dekan</option>
                                <option value="Wakil Rektor">Wakil Rektor</option>
                                <option value="Rektor">Rektor</option>
                                <option value="lainnya">Lainnya (Input Manual)</option>
                            </select>
                            <input type="text" name="nama_jabatan" id="nama_jabatan_manual" class="form-control mt-2 d-none" placeholder="Masukkan nama jabatan">
                        </div>
                        <div class="col-md-6"><label class="form-label">Direktorat *</label>
                            <select name="direktorat_id" id="a_direktorat" class="form-select" required onchange="filterDepartemen('add')">
                                <option value="">Pilih Direktorat</option>
                                @foreach($direktorat as $dir)<option value="{{ $dir->id }}">{{ $dir->kode }} - {{ $dir->nama_direktorat }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Departemen *</label>
                            <select name="departemen_id" id="a_departemen" class="form-select" required>
                                <option value="">Pilih Direktorat dulu</option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Gaji Min</label><div class="input-group"><span class="input-group-text">Rp</span><input type="number" name="gaji_min" class="form-control" value="0" min="0"></div></div>
                        <div class="col-md-6"><label class="form-label">Gaji Max</label><div class="input-group"><span class="input-group-text">Rp</span><input type="number" name="gaji_max" class="form-control" value="0" min="0"></div></div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
            </div>
        </form>
    </div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form id="editForm" method="POST">@csrf @method('PUT')
            <div class="modal-content">
                <div class="modal-header"><h6 class="modal-title fw-bold">Edit Jabatan</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-4"><label class="form-label">Kode *</label><input type="text" name="kode" id="e_kode" class="form-control" required maxlength="50"></div>
                        <div class="col-md-8">
                            <label class="form-label">Nama Jabatan *</label>
                            <select name="nama_jabatan_select" id="e_nama_select" class="form-select" onchange="toggleManualJabatan('edit')">
                                <option value="">Pilih Jabatan</option>
                                <option value="Staff">Staff</option>
                                <option value="Kepala Sub Bagian">Kepala Sub Bagian</option>
                                <option value="Kepala Bagian">Kepala Bagian</option>
                                <option value="Kepala Biro">Kepala Biro</option>
                                <option value="Direktur">Direktur</option>
                                <option value="Dekan">Dekan</option>
                                <option value="Wakil Rektor">Wakil Rektor</option>
                                <option value="Rektor">Rektor</option>
                                <option value="lainnya">Lainnya (Input Manual)</option>
                            </select>
                            <input type="text" name="nama_jabatan" id="e_nama_manual" class="form-control mt-2 d-none" placeholder="Masukkan nama jabatan">
                        </div>
                        <div class="col-md-6"><label class="form-label">Direktorat *</label>
                            <select name="direktorat_id" id="e_direktorat" class="form-select" required onchange="filterDepartemen('edit')">
                                <option value="">Pilih Direktorat</option>
                                @foreach($direktorat as $dir)<option value="{{ $dir->id }}">{{ $dir->kode }} - {{ $dir->nama_direktorat }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label">Departemen *</label>
                            <select name="departemen_id" id="e_departemen" class="form-select" required>
                                <option value="">Pilih Direktorat dulu</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Update</button></div>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
const departemenData = @json($departemen);

function toggleManualJabatan(mode) {
    const selectId = mode === 'add' ? 'nama_jabatan_select' : 'e_nama_select';
    const manualId = mode === 'add' ? 'nama_jabatan_manual' : 'e_nama_manual';
    const select = document.getElementById(selectId);
    const manualInput = document.getElementById(manualId);

    if (select.value === 'lainnya') {
        manualInput.classList.remove('d-none');
        manualInput.required = true;
    } else {
        manualInput.classList.add('d-none');
        manualInput.required = false;
        manualInput.value = '';
    }
}

function filterDepartemen(mode) {
    const dirId = mode === 'add' ? document.getElementById('a_direktorat').value : document.getElementById('e_direktorat').value;
    const deptSelect = mode === 'add' ? document.getElementById('a_departemen') : document.getElementById('e_departemen');
    
    deptSelect.innerHTML = '<option value="">Pilih Departemen</option>';
    
    if (!dirId) return;
    
    const filtered = departemenData.filter(d => d.direktorat_id == dirId);
    filtered.forEach(d => {
        deptSelect.innerHTML += `<option value="${d.id}">${d.nama_departemen}</option>`;
    });
}

function editJab(id, kode, nama, dept, dirId) {
    document.getElementById('editForm').action = `/master/jabatan/${id}`;
    document.getElementById('e_kode').value = kode;
    document.getElementById('e_direktorat').value = dirId || '';
    
    filterDepartemen('edit');
    document.getElementById('e_departemen').value = dept || '';

    const predefinedValues = ['Staff', 'Kepala Sub Bagian', 'Kepala Bagian', 'Kepala Biro', 'Direktur', 'Dekan', 'Wakil Rektor', 'Rektor'];
    const selectEl = document.getElementById('e_nama_select');
    const manualInput = document.getElementById('e_nama_manual');

    if (predefinedValues.includes(nama)) {
        selectEl.value = nama;
        manualInput.classList.add('d-none');
        manualInput.required = false;
    } else {
        selectEl.value = 'lainnya';
        manualInput.classList.remove('d-none');
        manualInput.required = true;
        manualInput.value = nama;
    }

    new bootstrap.Modal(document.getElementById('editModal')).show();
}

document.getElementById('addModal').addEventListener('submit', function(e) {
    const select = document.getElementById('nama_jabatan_select');
    const manualInput = document.getElementById('nama_jabatan_manual');
    if (select.value !== 'lainnya') {
        manualInput.value = select.value;
    }
});

document.getElementById('editModal').addEventListener('submit', function(e) {
    const select = document.getElementById('e_nama_select');
    const manualInput = document.getElementById('e_nama_manual');
    if (select.value !== 'lainnya') {
        manualInput.value = select.value;
    }
});
</script>
@endpush
