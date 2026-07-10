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

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0 datatable">
            <thead>
                <tr><th>Pengguna</th><th>Email</th><th>Role</th><th>Karyawan</th><th>Status</th><th class="text-center">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($users as $u)
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="avatar-placeholder bg-primary bg-opacity-10 text-primary">
                                {{ strtoupper(substr($u->name, 0, 1)) }}
                            </div>
                            <div class="fw-semibold" style="font-size:0.85rem;">{{ $u->name }}</div>
                        </div>
                    </td>
                    <td style="font-size:0.85rem;">{{ $u->email }}</td>
                    <td>
                        @php
                            $roleColors = [
                            'superadmin'=>'danger','hrd'=>'warning','manager'=>'info','karyawan'=>'secondary',
                            'staff'=>'secondary','kepala_sub_bagian'=>'primary','kepala_bagian'=>'primary',
                            'kepala_biro'=>'primary','direktur'=>'primary-emphasis','kepala_lab'=>'primary',
                            'kepala_pusat'=>'primary','wakil_rektor'=>'dark','rektor'=>'dark',
                            'sekretaris_rektor'=>'dark','ketua_prodi'=>'primary','sekretaris_prodi'=>'primary',
                        ];
                        @endphp
                        <span class="badge bg-{{ $roleColors[$u->role] ?? 'secondary' }}">{{ $u->role_label }}</span>
                    </td>
                    <td style="font-size:0.85rem;">{{ $u->karyawan?->nama_lengkap ?? '<span class="text-muted">-</span>' }}</td>
                    <td>
                        <span class="badge bg-{{ $u->is_active ? 'success' : 'secondary' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                    </td>
                    <td class="text-center">
                        @if($u->id !== auth()->id())
                        <button class="btn btn-sm btn-outline-primary"
                            onclick="editUser({{ $u->id }}, '{{ $u->role }}', {{ $u->is_active ? 1 : 0 }})">
                            <i class="fa-solid fa-pen me-1"></i>Edit Role
                        </button>
                        @else
                        <span class="badge bg-light text-dark border">Akun Anda</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center py-4 text-muted">Tidak ada pengguna</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($users->hasPages())
    <div class="card-footer">{{ $users->links() }}</div>
    @endif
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
                <div class="form-check form-switch">
                    <input class="form-check-input" type="checkbox" name="is_active" id="e_active" value="1">
                    <label class="form-check-label">Akun Aktif</label>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </div>
    </form></div>
</div>
@endsection
@push('scripts')
<script>
function editUser(id, role, isActive) {
    document.getElementById('editForm').action = `/master/pengguna/${id}`;
    document.getElementById('e_role').value = role;
    document.getElementById('e_active').checked = isActive;
    new bootstrap.Modal(document.getElementById('editModal')).show();
}
</script>
@endpush
