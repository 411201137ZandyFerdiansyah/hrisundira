@extends('layouts.app')
@section('title', 'Manajemen Pengguna')
@section('page-title', 'Manajemen Pengguna')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Manajemen Pengguna & Akses</h5>
        <small class="text-muted">Kelola role dan hak akses pengguna sistem</small>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover mb-0 datatable" style="border-collapse: separate; border-spacing: 0;">
                <thead>
                    <tr>
                        <th style="border-bottom: 2px solid #e2e8f0; font-weight: 600; font-size: 0.85rem; color: #64748b;">Pengguna</th>
                        <th style="border-bottom: 2px solid #e2e8f0; font-weight: 600; font-size: 0.85rem; color: #64748b;">Email</th>
                        <th style="border-bottom: 2px solid #e2e8f0; font-weight: 600; font-size: 0.85rem; color: #64748b;">Role</th>
                        <th style="border-bottom: 2px solid #e2e8f0; font-weight: 600; font-size: 0.85rem; color: #64748b;">Karyawan</th>
                        <th style="border-bottom: 2px solid #e2e8f0; font-weight: 600; font-size: 0.85rem; color: #64748b;">Status</th>
                        <th style="border-bottom: 2px solid #e2e8f0; font-weight: 600; font-size: 0.85rem; color: #64748b;" class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                    <tr style="transition: background-color 0.2s;">
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <div class="avatar-placeholder rounded-circle d-flex align-items-center justify-content-center" 
                                     style="width: 40px; height: 40px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; font-weight: 600; font-size: 0.9rem;">
                                    {{ strtoupper(substr($u->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-semibold" style="font-size: 0.875rem; color: #1e293b;">{{ $u->name }}</div>
                                    <small class="text-muted" style="font-size: 0.75rem;">ID: {{ $u->id }}</small>
                                </div>
                            </div>
                        </td>
                        <td style="font-size: 0.85rem; color: #64748b;">{{ $u->email }}</td>
                    <td>
                        @php
                            $roleColors = [
                            'superadmin'=>'danger',
                            'hrd'=>'primary',
                            'manager'=>'info',
                            'karyawan'=>'info',
                            'staff'=>'secondary',
                            'dosen_tetap'=>'success',
                            'kepala_sub_bagian'=>'warning',
                            'kepala_bagian'=>'warning',
                            'kepala_biro'=>'warning',
                            'direktur'=>'warning',
                            'kepala_lab'=>'warning',
                            'kepala_pusat'=>'warning',
                            'wakil_rektor'=>'warning',
                            'rektor'=>'dark',
                            'sekretaris_rektor'=>'warning',
                            'ketua_prodi'=>'warning',
                            'sekretaris_prodi'=>'warning',
                            'dekan'=>'warning',
                        ];
                        @endphp
                        <span class="badge bg-{{ $roleColors[$u->role] ?? 'secondary' }}">{{ $u->role_label }}</span>
                    </td>
                        <td style="font-size: 0.85rem; color: #64748b;">
                            @if($u->karyawan)
                                <span class="fw-medium">{{ $u->karyawan->nama_lengkap }}</span>
                            @else
                                <span class="badge bg-secondary" data-bs-toggle="tooltip" data-bs-title="User belum dikaitkan dengan data karyawan.">Belum Terhubung</span>
                            @endif
                        </td>
                        <td>
                            <span class="badge bg-{{ $u->is_active ? 'success' : 'secondary' }}" style="font-size: 0.8rem;">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                        </td>
                        <td class="text-center">
                            @if($u->id !== auth()->id())
                            <button class="btn btn-sm btn-outline-primary" style="border-radius: 6px; font-size: 0.8rem;"
                                onclick="editUser({{ $u->id }}, '{{ $u->role }}', {{ $u->is_active ? 1 : 0 }}, {{ $u->karyawan?->id ?? 'null' }})">
                                <i class="fa-solid fa-pen me-1"></i>Edit Role
                            </button>
                            @else
                            <span class="badge bg-light text-dark border" style="font-size: 0.8rem;">Akun Anda</span>
                            @endif
                        </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-5 text-muted">
                    <i class="fa-solid fa-users-slash mb-2" style="font-size: 2rem; opacity: 0.5;"></i>
                    <div class="fw-medium">Tidak ada pengguna</div>
                    <small>Silakan tambahkan pengguna baru</small>
                </td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Edit Role Modal -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog"><form id="editForm" method="POST">@csrf @method('PUT')
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold">Edit Role Pengguna</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="alert alert-warning py-2 mb-3">
                    <i class="fa-solid fa-triangle-exclamation me-2"></i>
                    Perubahan role akan langsung mempengaruhi hak akses pengguna.
                </div>
                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" id="e_role" class="form-select">
                        <optgroup label="Staff">
                            <option value="karyawan">Karyawan</option>
                            <option value="staff">Staff</option>
                            <option value="dosen_tetap">Dosen Tetap</option>
                        </optgroup>
                        <optgroup label="Pejabat Struktural (bisa approve lembur/KPI)">
                            <option value="kepala_sub_bagian">Kepala Sub Bagian</option>
                            <option value="kepala_bagian">Kepala Bagian</option>
                            <option value="kepala_biro">Kepala Biro</option>
                            <option value="direktur">Direktur / Dekan</option>
                            <option value="kepala_lab">Kepala Lab</option>
                            <option value="kepala_pusat">Kepala Pusat</option>
                            <option value="ketua_prodi">Ketua Program Studi</option>
                            <option value="sekretaris_prodi">Sekretaris Program Studi</option>
                            <option value="wakil_rektor">Wakil Rektor</option>
                            <option value="rektor">Rektor</option>
                            <option value="sekretaris_rektor">Sekretaris Rektor</option>
                        </optgroup>
                        <optgroup label="Admin Sistem">
                            <option value="manager">Manager</option>
                            <option value="hrd">HRD</option>
                            <option value="superadmin">Super Admin</option>
                        </optgroup>
                    </select>
                    <small class="text-muted mt-1 d-block">
                        Pejabat struktural dapat menyetujui lembur &amp; menilai KPI karyawan di bawahnya.
                    </small>
                </div>
                <div class="mb-3">
                    <label class="form-label">Hubungkan Karyawan</label>
                    <select name="karyawan_id" id="e_karyawan_id" class="form-select">
                        <option value="">-- Pilih Karyawan --</option>
                        @foreach($availableKaryawan ?? [] as $k)
                        <option value="{{ $k->id }}">{{ $k->nama_lengkap }}</option>
                        @endforeach
                    </select>
                    <small class="text-muted mt-1 d-block">
                        Pilih karyawan untuk dihubungkan dengan akun ini. Hanya karyawan yang belum memiliki akun yang tersedia.
                    </small>
                </div>
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="e_active" value="1">
                    <label class="form-check-label">Akun Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary" id="saveBtn">Simpan Perubahan</button>
            </div>
        </div>
    </form></div>
</div>
@endsection
@push('scripts')
<script>
function editUser(id, role, isActive, karyawanId = null) {
    document.getElementById('editForm').action = `/master/pengguna/${id}`;
    document.getElementById('e_role').value = role;
    document.getElementById('e_active').checked = isActive;
    document.getElementById('e_karyawan_id').value = karyawanId || '';
    new bootstrap.Modal(document.getElementById('editModal')).show();
}

// Initialize tooltips
document.addEventListener('DOMContentLoaded', function() {
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
});

document.getElementById('editForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const form = this;
    const btn = document.getElementById('saveBtn');
    btn.disabled = true;
    btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin me-1"></i> Menyimpan...';

    fetch(form.action, {
        method: 'PUT',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        },
        body: new URLSearchParams(new FormData(form))
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            bootstrap.Modal.getInstance(document.getElementById('editModal')).hide();
            location.reload();
        } else {
            alert(data.message || 'Terjadi kesalahan');
            btn.disabled = false;
            btn.innerHTML = 'Simpan Perubahan';
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menyimpan data');
        btn.disabled = false;
        btn.innerHTML = 'Simpan Perubahan';
    });
});
</script>
@endpush
