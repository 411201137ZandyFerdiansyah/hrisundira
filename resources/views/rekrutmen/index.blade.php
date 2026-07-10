@extends('layouts.app')
@section('title', 'Rekrutmen')
@section('page-title', 'Rekrutmen & Seleksi')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">Rekrutmen Online</h5>
        <small class="text-muted">Kelola lowongan dan proses seleksi kandidat</small>
    </div>
    @if(auth()->user()->isAdminOrHrd())
    <a href="{{ route('rekrutmen.create') }}" class="btn btn-primary"><i class="fa-solid fa-plus me-1"></i>Buka Lowongan</a>
    @endif
</div>

<!-- Filter -->
<div class="card mb-3">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-3">
                <select name="departemen_id" class="form-select form-select-sm">
                    <option value="">Semua Departemen</option>
                    @foreach($departemen as $d)
                        <option value="{{ $d->id }}" {{ request('departemen_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_departemen }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    @foreach(['draft','aktif','ditutup','selesai'] as $s)
                        <option value="{{ $s }}" {{ request('status') == $s ? 'selected' : '' }}>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="fa-solid fa-search"></i></button>
                <a href="{{ route('rekrutmen.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-xmark"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="row g-3">
    @forelse($rekrutmen as $r)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div class="p-2 rounded" style="background:#ede9fe;">
                        <i class="fa-solid fa-briefcase" style="color:#7c3aed;"></i>
                    </div>
                    {!! $r->status_badge !!}
                </div>
                <h6 class="fw-bold mb-1">{{ $r->judul_posisi }}</h6>
                <p class="text-muted mb-2" style="font-size:0.82rem;">
                    <i class="fa-solid fa-building me-1"></i>{{ $r->departemen?->nama_departemen ?? '-' }} &bull;
                    <span class="badge bg-light text-dark border">{{ str_replace('_',' ',ucfirst($r->jenis_pekerjaan)) }}</span>
                </p>
                <div class="d-flex gap-3 mb-3" style="font-size:0.8rem;">
                    <span class="text-muted"><i class="fa-solid fa-calendar me-1"></i>Tutup: {{ $r->tanggal_tutup->format('d M Y') }}</span>
                    <span class="text-primary fw-semibold"><i class="fa-solid fa-users me-1"></i>{{ $r->pelamar->count() }} Pelamar</span>
                </div>
                @if($r->gaji_min && $r->gaji_max)
                <div class="text-success fw-semibold" style="font-size:0.82rem;">
                    <i class="fa-solid fa-money-bill me-1"></i>
                    Rp {{ number_format($r->gaji_min/1000000,1) }}jt - Rp {{ number_format($r->gaji_max/1000000,1) }}jt
                </div>
                @endif
            </div>
            <div class="card-footer bg-transparent d-flex gap-2">
                <a href="{{ route('rekrutmen.show', $r) }}" class="btn btn-sm btn-primary flex-fill">Lihat Detail</a>
                @if(auth()->user()->isAdminOrHrd())
                <a href="{{ route('rekrutmen.edit', $r) }}" class="btn btn-sm btn-outline-secondary"><i class="fa-solid fa-pen"></i></a>
                <form action="{{ route('rekrutmen.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus lowongan ini?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger"><i class="fa-solid fa-trash"></i></button>
                </form>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="card text-center py-5 text-muted">
            <i class="fa-solid fa-user-plus fa-3x mb-3 d-block opacity-25"></i>
            <p>Belum ada lowongan rekrutmen</p>
            @if(auth()->user()->isAdminOrHrd())
            <div><a href="{{ route('rekrutmen.create') }}" class="btn btn-primary btn-sm">Buka Lowongan Pertama</a></div>
            @endif
        </div>
    </div>
    @endforelse
</div>

@if($rekrutmen->hasPages())
<div class="mt-3">{{ $rekrutmen->links() }}</div>
@endif
@endsection
