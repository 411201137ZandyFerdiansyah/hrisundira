@extends('layouts.app')
@section('title', 'Jenis Cuti')
@section('page-title', 'Master Jenis Cuti')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0">Manajemen Jenis Cuti</h5>
    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addModal">
        <i class="fa-solid fa-plus me-1"></i>Tambah Jenis Cuti
    </button>
</div>

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr><th>Nama Cuti</th><th>Max Hari/Tahun</th><th>Perlu Dokumen</th><th>Potong Gaji</th><th title="Jika disetujui, hari ini dihitung hadir sehingga tunjangan kehadiran tidak dipotong">Dihitung Hadir <i class="fa-solid fa-circle-info text-muted fa-sm"></i></th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($jenis_cuti as $j)
                <tr>
                    <td class="fw-semibold">{{ $j->nama_cuti }}</td>
                    <td><span class="badge bg-primary">{{ $j->max_hari_pertahun }} hari</span></td>
                    <td>{!! $j->perlu_dokumen ? '<span class="badge bg-warning">Ya</span>' : '<span class="badge bg-light text-dark border">Tidak</span>' !!}</td>
                    <td>{!! $j->potong_gaji ? '<span class="badge bg-danger">Ya</span>' : '<span class="badge bg-light text-dark border">Tidak</span>' !!}</td>
                    <td>
                        @if($j->dihitung_hadir)
                            <span class="badge bg-success"><i class="fa-solid fa-check me-1"></i>Ya</span>
                            <div style="font-size:0.7rem;" class="text-muted">Tunjangan tidak dipotong</div>
                        @else
                            <span class="badge bg-warning text-dark"><i class="fa-solid fa-xmark me-1"></i>Tidak</span>
                            <div style="font-size:0.7rem;" class="text-muted">Tunjangan dipotong</div>
                        @endif
                    </td>
                    <td><span class="badge bg-{{ $j->is_active ? 'success' : 'secondary' }}">{{ $j->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td>
                        <button class="btn btn-sm btn-outline-warning" onclick="editJc({{ $j->id }}, '{{ addslashes($j->nama_cuti) }}', {{ $j->max_hari_pertahun }}, {{ $j->perlu_dokumen ? 1 : 0 }}, {{ $j->potong_gaji ? 1 : 0 }}, {{ $j->dihitung_hadir ? 1 : 0 }}, {{ $j->is_active ? 1 : 0 }})">
                            <i class="fa-solid fa-pen me-1"></i>Edit
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Belum ada jenis cuti</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1">
    <div class="modal-dialog"><form action="{{ route('master.jenis-cuti.store') }}" method="POST">@csrf
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold">Tambah Jenis Cuti</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Cuti *</label><input type="text" name="nama_cuti" class="form-control" required placeholder="Cuti Tahunan, Cuti Sakit..."></div>
                <div class="mb-3"><label class="form-label">Max Hari per Tahun</label><input type="number" name="max_hari_pertahun" class="form-control" value="12" min="1"></div>
                <div class="mb-3"><label class="form-label">Keterangan</label><textarea name="keterangan" class="form-control" rows="2"></textarea></div>
                <div class="d-flex gap-4 flex-wrap">
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="perlu_dokumen" value="1"><label class="form-check-label">Perlu Dokumen</label></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="potong_gaji" value="1"><label class="form-check-label">Potong Gaji</label></div>
                </div>
                <div class="form-check form-switch mt-2">
                    <input class="form-check-input" type="checkbox" name="dihitung_hadir" value="1">
                    <label class="form-check-label fw-semibold text-success">Dihitung Hadir (tunjangan kehadiran tidak dipotong)</label>
                    <div class="text-muted" style="font-size:0.78rem;">Contoh: Cuti Tahunan, Izin Sakit, Cuti Melahirkan, Cuti Bersama, Perbaikan Jam Kerja</div>
                </div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-primary">Simpan</button></div>
        </div>
    </form></div>
</div>

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" data-bs-backdrop="static">
    <div class="modal-dialog"><form id="editForm" method="POST" action="">@csrf @method('PUT')
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold">Edit Jenis Cuti</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3"><label class="form-label">Nama Cuti *</label><input type="text" name="nama_cuti" id="e_nama" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Max Hari per Tahun</label><input type="number" name="max_hari_pertahun" id="e_max" class="form-control" min="1"></div>
                <div class="d-flex gap-4 flex-wrap mb-2">
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="perlu_dokumen" id="e_dok" value="1"><label class="form-check-label">Perlu Dokumen</label></div>
                    <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="potong_gaji" id="e_pg" value="1"><label class="form-check-label">Potong Gaji</label></div>
                </div>
                <div class="form-check form-switch mb-2">
                    <input class="form-check-input" type="checkbox" name="dihitung_hadir" id="e_dh" value="1">
                    <label class="form-check-label fw-semibold text-success">Dihitung Hadir (tunjangan tidak dipotong)</label>
                </div>
                <div class="form-check form-switch"><input class="form-check-input" type="checkbox" name="is_active" id="e_active" value="1"><label class="form-check-label">Aktif</label></div>
            </div>
            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button type="submit" class="btn btn-warning">Update</button></div>
        </div>
    </form></div>
</div>
@endsection
@push('scripts')
<script>
function editJc(id, nama, max, dok, pg, dh, active) {
    var baseUrl = "{{ url('/master/jenis-cuti') }}";
    document.getElementById('editForm').action = baseUrl + '/' + id;
    document.getElementById('e_nama').value = nama;
    document.getElementById('e_max').value = max;
    document.getElementById('e_dok').checked = dok;
    document.getElementById('e_pg').checked = pg;
    document.getElementById('e_dh').checked = dh;
    document.getElementById('e_active').checked = active;
    
    // Reset dan tampilkan modal
    var modalEl = document.getElementById('editModal');
    var modal = bootstrap.Modal.getInstance(modalEl);
    if (!modal) {
        modal = new bootstrap.Modal(modalEl);
    }
    modal.show();
}
</script>
@endpush
