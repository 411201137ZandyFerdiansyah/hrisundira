@extends('layouts.app')

@section('title', 'Jadwal Karyawan')
@section('page-title', 'Jadwal Karyawan')

@section('content')
<div class="container-fluid py-2">
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fa-solid fa-calendar-check me-2"></i>Jadwal Karyawan</h5>
            <a href="{{ route('jadwal.saya') }}" class="btn btn-sm btn-outline-primary">
                <i class="fa-solid fa-user-clock me-1"></i>Jadwal Saya
            </a>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('jadwal.index') }}" class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Karyawan</label>
                    <select name="karyawan_id" class="form-select">
                        <option value="">Pilih Karyawan</option>
                        @foreach($karyawanList as $k)
                        <option value="{{ $k->id }}" {{ $karyawanId == $k->id ? 'selected' : '' }}>
                            {{ $k->nama_lengkap }} ({{ $k->nip }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        @for($i=1; $i<=12; $i++)
                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>{{ DateTime::createFromFormat('!m', $i)->format('F') }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        @for($i=now()->year-2; $i<=now()->year+1; $i++)
                        <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">
                        <i class="fa-solid fa-filter me-1"></i>Tampilkan
                    </button>
                </div>
            </form>

            @if($karyawanSelected)
            <div class="alert alert-info">
                <i class="fa-solid fa-user me-2"></i>Jadwal: <strong>{{ $karyawanSelected->nama_lengkap }}</strong> - Bulan {{ DateTime::createFromFormat('!m', $bulan)->format('F') }} {{ $tahun }}
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>Tanggal</th>
                            <th>Hari</th>
                            <th>Shift</th>
                            <th>Jam Masuk</th>
                            <th>Jam Keluar</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($jadwalList as $j)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($j->tanggal)->format('d M Y') }}</td>
                            <td>{{ \Carbon\Carbon::parse($j->tanggal)->locale('id')->isoFormat('dddd') }}</td>
                            <td>{{ $j->shift?->nama_shift ?? '-' }}</td>
                            <td>{{ $j->shift?->jam_masuk ? substr($j->shift->jam_masuk, 0, 5) : '-' }}</td>
                            <td>{{ $j->shift?->jam_keluar ? substr($j->shift->jam_keluar, 0, 5) : '-' }}</td>
                            <td>
                                <span class="badge bg-{{ $j->status == 'kerja' ? 'primary' : ($j->status == 'libur' ? 'success' : 'warning') }}">
                                    {{ ucfirst($j->status) }}
                                </span>
                            </td>
                            <td>{{ $j->keterangan ?? '-' }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Belum ada jadwal untuk periode ini</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @else
            <div class="text-center text-muted py-5">
                <i class="fa-solid fa-calendar-days fa-3x mb-3"></i>
                <p>Pilih karyawan, bulan, dan tahun untuk melihat jadwal</p>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
