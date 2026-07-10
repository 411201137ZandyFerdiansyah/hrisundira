@extends('layouts.app')
@section('title', 'Template KPI')
@section('page-title', 'Template KPI')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Template KPI</h5>
        <small class="text-muted">Kelola template indikator penilaian KPI</small>
    </div>
    <a href="{{ route('kpi.template.create') }}" class="btn btn-primary btn-sm">
        <i class="fa-solid fa-plus me-1"></i> Buat Template
    </a>
</div>

@if(session('success'))
<div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="card">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>Nama Template</th>
                        <th>Periode</th>
                        <th>Indikator</th>
                        <th>Status</th>
                        <th>Dibuat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($templates as $t)
                    <tr>
                        <td>
                            <div class="fw-semibold">{{ $t->nama_template }}</div>
                            @if($t->deskripsi)<small class="text-muted">{{ Str::limit($t->deskripsi, 50) }}</small>@endif
                        </td>
                        <td><span class="badge bg-primary-subtle text-primary">{{ $t->kuartal }} {{ $t->tahun }}</span></td>
                        <td><span class="badge bg-secondary">{{ $t->items->count() }} indikator</span></td>
                        <td>
                            @if($t->is_active)
                                <span class="badge bg-success">Aktif</span>
                            @else
                                <span class="badge bg-secondary">Nonaktif</span>
                            @endif
                        </td>
                        <td>{{ $t->dibuatOleh?->name ?? '-' }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('kpi.template.show', $t) }}" class="btn btn-outline-info"><i class="fa-solid fa-eye"></i></a>
                                <form action="{{ route('kpi.template.toggle', $t) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-outline-{{ $t->is_active ? 'warning' : 'success' }}" title="{{ $t->is_active ? 'Nonaktifkan' : 'Aktifkan' }}">
                                        <i class="fa-solid fa-{{ $t->is_active ? 'pause' : 'play' }}"></i>
                                    </button>
                                </form>
                                <form action="{{ route('kpi.template.destroy', $t) }}" method="POST" onsubmit="return confirm('Hapus template ini?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="text-center text-muted py-4">Belum ada template KPI</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $templates->links() }}
    </div>
</div>
@endsection
