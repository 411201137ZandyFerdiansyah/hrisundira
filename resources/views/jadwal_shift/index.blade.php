@extends('layouts.app')

@section('title', 'Jadwal Shift Bulanan')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-12">
            <div class="card shadow-sm">
                <div class="card-header bg-white py-3">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-primary">
                            <i class="fas fa-calendar-alt me-2"></i>Jadwal Shift Bulanan
                        </h5>
                        <div class="d-flex gap-2">
                            <form method="GET" action="{{ route('jadwal-shift.index') }}" class="d-flex gap-2">
                                <select name="bulan" class="form-select form-select-sm" style="width: auto;">
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ $bulan == $i ? 'selected' : '' }}>
                                            {{ Carbon\Carbon::create()->month($i)->format('F') }}
                                        </option>
                                    @endfor
                                </select>
                                <select name="tahun" class="form-select form-select-sm" style="width: auto;">
                                    @for($i = now()->year - 2; $i <= now()->year + 2; $i++)
                                        <option value="{{ $i }}" {{ $tahun == $i ? 'selected' : '' }}>
                                            {{ $i }}
                                        </option>
                                    @endfor
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary">
                                    <i class="fas fa-filter me-1"></i>Filter
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    @if($isLocked)
                        <div class="alert alert-warning">
                            <i class="fas fa-lock me-2"></i>
                            Bulan ini sudah dikunci dan tidak dapat diubah.
                        </div>
                    @endif

                    <div class="mb-3 d-flex gap-2 flex-wrap">
                        <form method="POST" action="{{ route('jadwal-shift.copy-previous') }}" class="d-inline">
                            @csrf
                            <input type="hidden" name="bulan" value="{{ $bulan }}">
                            <input type="hidden" name="tahun" value="{{ $tahun }}">
                            <button type="submit" class="btn btn-sm btn-info" {{ $isLocked ? 'disabled' : '' }}>
                                <i class="fas fa-copy me-1"></i>Salin dari Bulan Sebelumnya
                            </button>
                        </form>
                        <button type="button" class="btn btn-sm btn-success" data-bs-toggle="modal" data-bs-target="#generateModal" {{ $isLocked ? 'disabled' : '' }}>
                            <i class="fas fa-magic me-1"></i>Generate Jadwal
                        </button>
                        <button type="button" class="btn btn-sm btn-secondary" onclick="loadAllEmployees()" {{ $isLocked ? 'disabled' : '' }}>
                            <i class="fas fa-users me-1"></i>Tambah Pegawai
                        </button>
                        <button type="button" class="btn btn-sm btn-primary" onclick="saveAll()" {{ $isLocked ? 'disabled' : '' }}>
                            <i class="fas fa-save me-1"></i>Simpan Semua
                        </button>
                    </div>

                    <div class="table-responsive" style="overflow-x: auto;">
                        <table class="table table-bordered table-sm table-hover" id="jadwalTable">
                            <thead class="table-light sticky-top">
                                <tr>
                                    <th style="min-width: 200px; position: sticky; left: 0; background: #f8f9fa; z-index: 10;">Pegawai</th>
                                    @for($day = 1; $day <= $tanggalSelesai->day; $day++)
                                        @php
                                            $currentDate = Carbon\Carbon::create($tahun, $bulan, $day);
                                            $isWeekend = $currentDate->dayOfWeek === 0 || $currentDate->dayOfWeek === 6;
                                        @endphp
                                        <th style="min-width: 80px; text-align: center; {{ $isWeekend ? 'background: #e9ecef;' : '' }}">
                                            {{ $day }}
                                            <br>
                                            <small>{{ $currentDate->format('D') }}</small>
                                        </th>
                                    @endfor
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($karyawanList as $karyawan)
                                    <tr>
                                        <td style="position: sticky; left: 0; background: white; z-index: 5;">
                                            <div class="fw-bold">{{ $karyawan->nama_lengkap }}</div>
                                            <small class="text-muted">{{ $karyawan->jabatan->nama_jabatan ?? '-' }}</small>
                                        </td>
                                        @for($day = 1; $day <= $tanggalSelesai->day; $day++)
                                            @php
                                                $currentDate = Carbon\Carbon::create($tahun, $bulan, $day);
                                                $dateKey = $currentDate->format('Y-m-d');
                                                $scheduleKey = $karyawan->id . '_' . $dateKey;
                                                $schedule = $existingSchedules->get($scheduleKey);
                                                $isWeekend = $currentDate->dayOfWeek === 0 || $currentDate->dayOfWeek === 6;
                                            @endphp
                                            <td style="text-align: center; {{ $isWeekend ? 'background: #f8f9fa;' : '' }}">
                                                @if($isLocked)
                                                    @if($schedule && $schedule->shiftKerja)
                                                        <span class="badge" style="background-color: {{ $schedule->shiftKerja->warna }}; color: white;">
                                                            {{ $schedule->shiftKerja->kode_shift }}
                                                        </span>
                                                    @else
                                                        -
                                                    @endif
                                                @else
                                                    <select 
                                                        class="form-select form-select-sm shift-select" 
                                                        data-karyawan-id="{{ $karyawan->id }}"
                                                        data-tanggal="{{ $dateKey }}"
                                                        onchange="updateShift(this)"
                                                        {{ $isWeekend ? 'disabled' : '' }}
                                                    >
                                                        <option value="">-</option>
                                                        @foreach($shifts as $shift)
                                                            @if(in_array($shift->kode_shift, ['LIB', 'CB']))
                                                                @continue
                                                            @endif
                                                            <option 
                                                                value="{{ $shift->id }}" 
                                                                {{ $schedule && $schedule->shift_kerja_id == $shift->id ? 'selected' : '' }}
                                                                data-warna="{{ $shift->warna }}"
                                                            >
                                                                {{ $shift->kode_shift }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    @if($schedule && $schedule->is_khusus)
                                                        <small class="text-primary" style="font-size: 10px;">Khusus</small>
                                                    @endif
                                                @endif
                                            </td>
                                        @endfor
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-3">
                        <h6 class="fw-bold">Legenda Shift:</h6>
                        <div class="d-flex gap-3 flex-wrap">
                            @foreach($shifts as $shift)
                                @if(in_array($shift->kode_shift, ['LIB', 'CB']))
                                    @continue
                                @endif
                                <div class="d-flex align-items-center">
                                    <span class="badge me-2" style="background-color: {{ $shift->warna }}; color: white;">
                                        {{ $shift->kode_shift }}
                                    </span>
                                    <small>{{ $shift->nama_shift }}</small>
                                    @if($shift->jam_masuk_normal && $shift->jam_pulang_normal)
                                        <small class="text-muted ms-1">
                                            ({{ Carbon\Carbon::parse($shift->jam_masuk_normal)->format('H:i') }} - {{ Carbon\Carbon::parse($shift->jam_pulang_normal)->format('H:i') }})
                                        </small>
                                    @endif
                                </div>
                            @endforeach
                        </div>
                        <div class="mt-2 text-muted small">
                            <em>Catatan: Libur dan Cuti Bersama dikelola melalui Kalender Akademik/Tahunan, bukan melalui jadwal shift.</em>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Generate Modal -->
<div class="modal fade" id="generateModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Generate Jadwal Shift</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('jadwal-shift.generate') }}">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="bulan" value="{{ $bulan }}">
                    <input type="hidden" name="tahun" value="{{ $tahun }}">
                    <div class="mb-3">
                        <label class="form-label">Pilih Shift Default:</label>
                        <select name="shift_kerja_id" class="form-select" required>
                            @foreach($shifts as $shift)
                                @if($shift->jam_masuk_normal)
                                    <option value="{{ $shift->id }}">{{ $shift->nama_shift }} ({{ $shift->kode_shift }})</option>
                                @endif
                            @endforeach
                        </select>
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Jadwal akan digenerate untuk semua hari kerja (Senin-Jumat). Hari Sabtu dan Minggu akan dilewati.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Generate</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function updateShift(selectElement) {
    const karyawanId = selectElement.dataset.karyawanId;
    const tanggal = selectElement.dataset.tanggal;
    const shiftId = selectElement.value;
    const selectedOption = selectElement.options[selectElement.selectedIndex];
    const warna = selectedOption.dataset.warna;

    // Update cell color
    const cell = selectElement.closest('td');
    if (shiftId) {
        cell.style.backgroundColor = warna + '20'; // Add transparency
    } else {
        cell.style.backgroundColor = '';
    }

    // Send AJAX request
    fetch('{{ route('jadwal-shift.update') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            karyawan_id: karyawanId,
            tanggal: tanggal,
            shift_kerja_id: shiftId,
            is_khusus: false
        })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            // Show success indicator
            selectElement.classList.add('border-success');
            setTimeout(() => {
                selectElement.classList.remove('border-success');
            }, 1000);
        } else {
            alert(data.message || 'Gagal mengupdate jadwal');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat mengupdate jadwal');
    });
}

function saveAll() {
    const schedules = [];
    document.querySelectorAll('.shift-select').forEach(select => {
        if (select.value) {
            schedules.push({
                karyawan_id: select.dataset.karyawanId,
                tanggal: select.dataset.tanggal,
                shift_kerja_id: select.value,
                is_khusus: false
            });
        }
    });

    if (schedules.length === 0) {
        alert('Tidak ada jadwal untuk disimpan');
        return;
    }

    fetch('{{ route('jadwal-shift.bulk-update') }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        },
        body: JSON.stringify({ schedules: schedules })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            alert(`Berhasil menyimpan ${data.updated} jadwal`);
        } else {
            alert('Gagal menyimpan jadwal');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        alert('Terjadi kesalahan saat menyimpan jadwal');
    });
}

function loadAllEmployees() {
    // Reload the page to show all employees
    window.location.href = '{{ route('jadwal-shift.index', ['bulan' => $bulan, 'tahun' => $tahun]) }}';
}
</script>
@endsection
