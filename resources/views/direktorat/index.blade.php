@extends('layouts.app')
@section('title', 'Data Direktorat')
@section('page-title', 'Data Direktorat')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Manajemen Direktorat</h5>
        <small class="text-muted">Total {{ $direktorat->count() }} direktorat terdaftar</small>
    </div>
    <a href="{{ route('master.direktorat.create') }}" class="btn btn-primary">
        <i class="fa-solid fa-plus me-1"></i> Tambah Direktorat
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show">
    {{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="card">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Direktorat</th>
                    <th>Direktur</th>
                    <th>Jumlah Dept</th>
                    <th>Status</th>
                    <th class="text-center" style="width:200px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($direktorat as $d)
                <tr>
                    <td><span class="badge bg-secondary">{{ $d->kode }}</span></td>
                    <td>
                        <div class="fw-semibold">{{ $d->nama_direktorat }}</div>
                        @if($d->deskripsi)
                        <small class="text-muted">{{ Str::limit($d->deskripsi, 50) }}</small>
                        @endif
                    </td>
                    <td>
                        @if($d->direktur)
                        <div class="d-flex align-items-center gap-2">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width:28px;height:28px;font-size:0.75rem;">
                                {{ strtoupper(substr($d->direktur->name, 0, 1)) }}
                            </div>
                            <span>{{ $d->direktur->name }}</span>
                        </div>
                        @else
                        <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge bg-info">{{ $d->departemen->count() }} Departemen</span>
                    </td>
                    <td>
                        @if($d->is_active)
                        <span class="badge bg-success">Aktif</span>
                        @else
                        <span class="badge bg-secondary">Non-aktif</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <div class="d-flex gap-1 justify-content-center">
                            <a href="{{ route('master.direktorat.edit', $d) }}" class="btn btn-sm btn-outline-primary" title="Edit">
                                <i class="fa-solid fa-pen"></i>
                            </a>
                            <form action="{{ route('master.direktorat.toggle-active', $d) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-sm {{ $d->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}" title="{{ $d->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                    <i class="fa-solid {{ $d->is_active ? 'fa-ban' : 'fa-check' }}"></i>
                                </button>
                            </form>
                            <form action="{{ route('master.direktorat.destroy', $d) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus direktorat ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                    <i class="fa-solid fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="fa-solid fa-building fa-3x mb-3 d-block opacity-25"></i>
                        Belum ada data direktorat
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
