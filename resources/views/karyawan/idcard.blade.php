@extends('layouts.app')
@section('title', 'ID Card Karyawan')
@section('page-title', 'ID Card Karyawan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">ID Card Karyawan</h5>
        <small class="text-muted">Total {{ $karyawan->count() }} karyawan</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('karyawan.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="fa-solid fa-arrow-left me-1"></i> Kembali
        </a>
    </div>
</div>

<!-- Filter -->
<div class="card mb-4">
    <div class="card-body py-3">
        <form method="GET" class="row g-2 align-items-end">
            <div class="col-md-4">
                <input type="text" name="search" class="form-control form-control-sm" placeholder="Cari nama, NIP..." value="{{ request('search') }}">
            </div>
            <div class="col-md-3">
                <select name="departemen_id" class="form-select form-select-sm">
                    <option value="">Semua Departemen</option>
                    @foreach($departemen as $d)
                        <option value="{{ $d->id }}" {{ request('departemen_id') == $d->id ? 'selected' : '' }}>{{ $d->nama_departemen }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <select name="status_aktif" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="aktif" {{ request('status_aktif') == 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ request('status_aktif') == 'nonaktif' ? 'selected' : '' }}>Non-aktif</option>
                    <option value="resign" {{ request('status_aktif') == 'resign' ? 'selected' : '' }}>Resign</option>
                </select>
            </div>
            <div class="col-md-2 d-flex gap-1">
                <button type="submit" class="btn btn-primary btn-sm flex-fill"><i class="fa-solid fa-search"></i> Filter</button>
                <a href="{{ route('karyawan.idcard') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-xmark"></i></a>
            </div>
        </form>
    </div>
</div>

<div class="row g-4">
    @forelse($karyawan as $k)
    <div class="col-6 col-md-4 col-lg-3">
        <div class="id-card">
            <!-- Photo -->
            <div class="id-card-photo">
                @if($k->foto)
                    <img src="{{ asset('storage/'.$k->foto) }}" alt="{{ $k->nama_lengkap }}">
                @else
                    <div class="id-card-photo-placeholder">
                        {{ strtoupper(substr($k->nama_lengkap, 0, 1)) }}
                    </div>
                @endif
            </div>

            <!-- Employee Info -->
            <div class="id-card-body">
                <div class="id-card-name">{{ $k->nama_lengkap }}</div>
                <div class="id-card-nip">{{ $k->nip }}</div>
            </div>

            <!-- Footer -->
            <div class="id-card-footer">
                <div class="id-card-footer-text">
                    ID: {{ str_pad($k->id, 5, '0', STR_PAD_LEFT) }}
                </div>
            </div>
        </div>
        <div class="text-center mt-3">
            <a href="{{ route('karyawan.idcard.single.pdf', $k->id) }}" class="btn btn-primary btn-sm">
                <i class="fa-solid fa-file-pdf me-1"></i> Download PDF
            </a>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center py-5">
            <i class="fa-solid fa-id-card fa-3x mb-3 d-block opacity-25"></i>
            Tidak ada data karyawan aktif
        </div>
    </div>
    @endforelse
</div>

<style>
.id-card {
    background: url('{{ asset('images/id-card.png') }}') no-repeat center center;
    background-size: cover;
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    transition: transform 0.3s ease, box-shadow 0.3s ease;
    width: 100%;
    position: relative;
    aspect-ratio: 54 / 85.6;
}

.id-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 30px rgba(0,0,0,0.25);
}

.id-card-photo {
    position: absolute;
    top: 22%;
    left: 50%;
    transform: translateX(-50%);
    width: 50%;
    height: 38%;
    border-radius: 6px;
    overflow: hidden;
    background: #f1f5f9;
    border: 2px solid rgba(255,255,255,0.6);
    box-shadow: 0 4px 15px rgba(0,0,0,0.25);
}

.id-card-photo img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.id-card-photo-placeholder {
    width: 100%;
    height: 100%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 36px;
    font-weight: 700;
    color: #64748b;
    background: linear-gradient(135deg, #e2e8f0 0%, #cbd5e1 100%);
}

.id-card-body {
    position: absolute;
    top: 64%;
    left: 8%;
    right: 8%;
    text-align: center;
}

.id-card-name {
    font-size: 18px;
    font-weight: 800;
    color: white;
    margin-bottom: 6px;
    line-height: 1.3;
    text-shadow: 0 2px 4px rgba(0,0,0,0.5);
}

.id-card-nip {
    font-size: 14px;
    color: white;
    font-family: 'Courier New', monospace;
    font-weight: 700;
    letter-spacing: 0.5px;
    margin-bottom: 10px;
    text-shadow: 0 1px 3px rgba(0,0,0,0.5);
}

.id-card-info-row {
    margin-bottom: 6px;
    font-size: 10px;
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.id-card-label {
    color: #64748b;
    font-weight: 500;
    text-transform: uppercase;
    letter-spacing: 0.2px;
}

.id-card-value {
    color: #1e293b;
    font-weight: 600;
}

.id-card-footer {
    position: absolute;
    bottom: 8%;
    left: 10%;
    right: 10%;
    text-align: center;
}

.id-card-footer-text {
    font-size: 9px;
    color: #475569;
    font-weight: 600;
    font-family: 'Courier New', monospace;
}

@media print {
    #sidebar, .topbar, .d-flex.justify-content-between, .alert, .card.mb-4 {
        display: none !important;
    }
    #main-content {
        margin-left: 0 !important;
    }
    .content-area {
        padding: 0 !important;
    }
    .id-card {
        break-inside: avoid;
        box-shadow: none;
        border: 1px solid #e2e8f0;
    }
    .row {
        display: flex;
        flex-wrap: wrap;
    }
    .col-6, .col-md-4, .col-lg-3 {
        flex: 0 0 50%;
        max-width: 50%;
    }
    @media (min-width: 768px) {
        .col-md-4 {
            flex: 0 0 33.333333%;
            max-width: 33.333333%;
        }
    }
    @media (min-width: 992px) {
        .col-lg-3 {
            flex: 0 0 25%;
            max-width: 25%;
        }
    }
}
</style>
@endsection











