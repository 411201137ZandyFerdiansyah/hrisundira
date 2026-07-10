@extends('layouts.app')
@section('title', 'Detail Rekrutmen')
@section('page-title', 'Detail Rekrutmen')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h5 class="fw-bold mb-0">{{ $rekrutmen->judul_posisi }}</h5>
        <small class="text-muted">{{ $rekrutmen->departemen?->nama_departemen }} &bull; Dibuka: {{ $rekrutmen->tanggal_buka?->format('d M Y') ?? '-' }}</small>
    </div>
    <div class="d-flex gap-2">
        {!! $rekrutmen->status_badge !!}
        <a href="{{ route('rekrutmen.index') }}" class="btn btn-outline-secondary btn-sm"><i class="fa-solid fa-arrow-left me-1"></i>Kembali</a>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <!-- Stats Pelamar - Pipeline Seleksi -->
        <div class="row g-2 mb-3">
            @php
            $pipeline = [
                'applied'         => ['Applied',         '#64748b', '#f1f5f9'],
                'screening'       => ['Screening',       '#0891b2', '#e0f2fe'],
                'test_invitation' => ['Undangan Test',   '#7c3aed', '#ede9fe'],
                'interview'       => ['Wawancara',       '#2563eb', '#dbeafe'],
                'offering'        => ['Offering',        '#ea580c', '#ffedd5'],
                'approved'        => ['Disetujui',       '#0891b2', '#cffafe'],
                'sk_pengangkatan' => ['SK Pengangkatan', '#0d9488', '#ccfbf1'],
                'hired'           => ['Diterima',        '#16a34a', '#dcfce7'],
                'rejected'        => ['Tidak Lolos',     '#dc2626', '#fee2e2'],
            ];
            @endphp
            @foreach($pipeline as $s => $info)
            <div class="col">
                <div class="card text-center py-2" style="border-bottom:3px solid {{ $info[1] }};">
                    <div class="fw-bold fs-5" style="color:{{ $info[1] }};">{{ $stats[$s] }}</div>
                    <small class="text-muted" style="font-size:0.68rem;white-space:nowrap;">{{ $info[0] }}</small>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Progress Pipeline -->
        @if($stats['total'] > 0)
        <div class="mb-3 p-3" style="background:#f8fafc;border-radius:12px;border:1px solid #e2e8f0;">
            <div class="d-flex align-items-center gap-1 flex-wrap">
                <small class="fw-semibold text-muted me-1">Pipeline:</small>
                @foreach($pipeline as $s => $info)
                @if($stats[$s] > 0)
                <span class="badge" style="background:{{ $info[1] }};font-size:0.72rem;">{{ $info[0] }}: {{ $stats[$s] }}</span>
                @endif
                @endforeach
            </div>
        </div>
        @endif

        <!-- Deskripsi -->
        <div class="card mb-3">
            <div class="card-header"><h6 class="fw-semibold mb-0">Deskripsi Pekerjaan</h6></div>
            <div class="card-body" style="white-space:pre-line;">{{ $rekrutmen->deskripsi_pekerjaan }}</div>
        </div>
        <div class="card mb-3">
            <div class="card-header"><h6 class="fw-semibold mb-0">Persyaratan</h6></div>
            <div class="card-body" style="white-space:pre-line;">{{ $rekrutmen->persyaratan }}</div>
        </div>

        <!-- Daftar Pelamar -->
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h6 class="fw-semibold mb-0">
                    <i class="fa-solid fa-users me-2"></i>Daftar Pelamar
                    <span class="badge bg-primary rounded-pill ms-1">{{ $rekrutmen->pelamar->count() }}</span>
                </h6>
                @if(auth()->user()->isAdminOrHrd())
                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addPelamarModal" id="addPelamarBtn">
                    <i class="fa-solid fa-plus me-1"></i>Tambah Manual
                </button>
                @endif
            </div>

            @forelse($rekrutmen->pelamar as $p)
            <div class="border-bottom p-3">
                <div class="row align-items-start g-2">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <div style="width:34px;height:34px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#7c3aed);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700;font-size:0.85rem;flex-shrink:0;">
                                {{ strtoupper(substr($p->nama_lengkap,0,1)) }}
                            </div>
                            <div>
                                <div class="fw-bold" style="font-size:0.88rem;">{{ $p->nama_lengkap }}</div>
                                <div style="font-size:0.75rem;color:#64748b;">{{ $p->email }}</div>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap gap-1 mt-1">
                            <span style="background:#f1f5f9;border-radius:6px;padding:2px 8px;font-size:0.72rem;color:#64748b;">
                                {{ $p->pendidikan_terakhir ?? '-' }} · {{ $p->universitas ?? '-' }}
                            </span>
                            <span style="background:#f1f5f9;border-radius:6px;padding:2px 8px;font-size:0.72rem;color:#64748b;">
                                {{ $p->pengalaman_tahun }} thn pengalaman
                            </span>
                            @if($p->user_id)
                            <span style="background:#dcfce7;color:#16a34a;border-radius:6px;padding:2px 8px;font-size:0.72rem;font-weight:600;">
                                <i class="fa-solid fa-globe me-1"></i>Online
                            </span>
                            @else
                            <span style="background:#f3e8ff;color:#7c3aed;border-radius:6px;padding:2px 8px;font-size:0.72rem;font-weight:600;">
                                <i class="fa-solid fa-user-plus me-1"></i>Manual
                            </span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-3">
                        <!-- Dokumen -->
                        <div style="font-size:0.72rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:6px;">Dokumen</div>
                        <div class="d-flex flex-wrap gap-1">
                            @foreach([
                                ['cv_path','fa-file-lines','CV','#2563eb'],
                                ['ktp_path','fa-id-card','KTP','#7c3aed'],
                                ['ijazah_path','fa-graduation-cap','Ijazah','#16a34a'],
                                ['transkrip_path','fa-file-invoice','Transkrip','#d97706'],
                            ] as $doc)
                            @if($p->{$doc[0]})
                            <a href="{{ asset('storage/'.$p->{$doc[0]}) }}" target="_blank"
                                title="{{ $doc[2] }}"
                                style="background:{{ $doc[3] }}1a;border:1px solid {{ $doc[3] }}44;border-radius:7px;padding:4px 9px;font-size:0.72rem;color:{{ $doc[3] }};font-weight:600;text-decoration:none;display:inline-flex;align-items:center;gap:4px;">
                                <i class="fa-solid {{ $doc[1] }} fa-xs"></i>{{ $doc[2] }}
                            </a>
                            @else
                            <span style="background:#f1f5f9;border-radius:7px;padding:4px 9px;font-size:0.72rem;color:#cbd5e1;font-weight:500;">
                                {{ $doc[2] }}
                            </span>
                            @endif
                            @endforeach
                        </div>
                        <div style="font-size:0.72rem;color:#94a3b8;margin-top:6px;">
                            <i class="fa-solid fa-clock fa-xs me-1"></i>{{ $p->created_at->diffForHumans() }}
                        </div>
                    </div>

                    <div class="col-md-3">
                        <div style="font-size:0.72rem;color:#94a3b8;font-weight:600;text-transform:uppercase;letter-spacing:0.8px;margin-bottom:6px;">Status & Jadwal</div>
                        {!! $p->status_badge !!}
                        @if($p->status === 'test_invitation')
                        @php
                            $pLinks   = is_array(json_decode($p->link_gsuite_test ?? '', true)) ? json_decode($p->link_gsuite_test, true) : [];
                            $pJawaban = is_array(json_decode($p->jawaban_soal ?? '', true)) ? json_decode($p->jawaban_soal, true) : [];
                        @endphp
                        @if(count($pLinks))
                        <div style="margin-top:4px;">
                            <span style="font-size:0.73rem;color:#7c3aed;background:#f5f3ff;border-radius:6px;padding:3px 8px;display:inline-block;">
                                <i class="fa-solid fa-link fa-xs me-1"></i>{{ count($pLinks) }} Soal
                            </span>
                        </div>
                        @endif
                        @if($p->test_confirmation === 'accepted' && count($pJawaban))
                        <div style="margin-top:4px;">
                            <span style="font-size:0.73rem;color:#15803d;background:#dcfce7;border-radius:6px;padding:3px 8px;display:inline-block;cursor:pointer;"
                                data-bs-toggle="modal" data-bs-target="#jawabanSoalModal{{ $p->id }}">
                                <i class="fa-solid fa-inbox fa-xs me-1"></i>Jawaban Masuk
                            </span>
                        </div>
                        @elseif(!count($pLinks))
                        <div style="margin-top:4px;">
                            <span style="font-size:0.73rem;color:#92400e;background:#fef3c7;border-radius:6px;padding:3px 8px;display:inline-block;">
                                <i class="fa-solid fa-clock fa-xs me-1"></i>Soal belum dikirim
                            </span>
                        </div>
                        @else
                        <div style="margin-top:4px;">
                            <span style="font-size:0.73rem;color:#64748b;background:#f1f5f9;border-radius:6px;padding:3px 8px;display:inline-block;">
                                <i class="fa-solid fa-clock fa-xs me-1"></i>Menunggu jawaban
                            </span>
                        </div>
                        @endif
                        @endif
                        @if($p->status === 'interview')
                        <div style="margin-top:5px;">{!! $p->interview_confirmation_badge !!}</div>
                        @endif
                        @if($p->tanggal_interview)
                        <div style="margin-top:5px;background:#eff6ff;border-radius:6px;padding:4px 8px;font-size:0.75rem;color:#1e40af;font-weight:500;">
                            <i class="fa-solid fa-calendar-check me-1"></i>Wawancara: {{ $p->tanggal_interview->format('d M Y') }}
                        </div>
                        @endif
                        @if($p->status === 'offering')
                        @if($p->offering_status === 'signed')
                        <div style="margin-top:5px;background:#dcfce7;border-radius:6px;padding:4px 8px;font-size:0.75rem;color:#15803d;font-weight:600;">
                            <i class="fa-solid fa-file-signature me-1"></i>Offering ditandatangani
                            <a href="{{ Storage::url($p->file_offering_letter) }}" target="_blank" class="ms-1" title="Lihat file"><i class="fa-solid fa-eye"></i></a>
                        </div>
                        @else
                        <div style="margin-top:5px;background:#fef3c7;border-radius:6px;padding:4px 8px;font-size:0.75rem;color:#d97706;font-weight:600;">
                            <i class="fa-solid fa-clock me-1"></i>Menunggu tanda tangan
                        </div>
                        @endif
                        @endif
                        @if($p->status === 'sk_pengangkatan' && $p->file_sk_pengangkatan)
                        <div style="margin-top:5px;background:#ccfbf1;border-radius:6px;padding:4px 8px;font-size:0.75rem;color:#0d9488;font-weight:600;">
                            <i class="fa-solid fa-file-contract me-1"></i>SK Tersedia
                            <a href="{{ Storage::url($p->file_sk_pengangkatan) }}" target="_blank" class="ms-1"><i class="fa-solid fa-eye"></i></a>
                        </div>
                        @endif
                        @if($p->catatan)
                        <div style="margin-top:5px;font-size:0.75rem;color:#64748b;background:#f8fafc;padding:4px 8px;border-radius:6px;max-width:200px;" title="{{ $p->catatan }}">
                            <i class="fa-solid fa-comment fa-xs me-1"></i>{{ Str::limit($p->catatan, 40) }}
                        </div>
                        @endif
                    </div>

                    <div class="col-md-2 text-md-end">
                        @if(auth()->user()->canApprove())
                        <button class="btn btn-sm btn-outline-primary mb-1 w-100"
                            onclick="openUpdateModal(this)"
                            data-id="{{ $p->id }}"
                            data-status="{{ $p->status }}"
                            data-link-meet="{{ $p->link_meet ?? '' }}"
                            data-interview="{{ $p->tanggal_interview ? $p->tanggal_interview->format('Y-m-d') : '' }}"
                            data-link-offering="{{ $p->link_offering ?? '' }}"
                            data-catatan="{{ addslashes($p->catatan ?? '') }}">
                            <i class="fa-solid fa-pen fa-xs me-1"></i>Update
                        </button>
                        @if($p->status === 'test_invitation' && auth()->user()->isAdminOrHrd())
                        <button class="btn btn-sm mb-1 w-100" style="background:#7c3aed;color:#fff;border:none;"
                            data-bs-toggle="modal" data-bs-target="#linkSoalModal{{ $p->id }}">
                            <i class="fa-solid fa-link fa-xs me-1"></i>{{ $p->link_gsuite_test ? 'Edit Link Soal' : 'Kirim Link Soal' }}
                        </button>
                        @endif
                        @if($p->status === 'sk_pengangkatan' && auth()->user()->isAdminOrHrd())
                        <button class="btn btn-sm btn-outline-teal mb-1 w-100" style="border-color:#0d9488;color:#0d9488;"
                            data-bs-toggle="modal" data-bs-target="#skModal{{ $p->id }}">
                            <i class="fa-solid fa-file-contract fa-xs me-1"></i>Upload SK
                        </button>
                        @endif
                        @endif
                        @if($p->cover_letter)
                        <button class="btn btn-sm btn-outline-secondary w-100 mb-1"
                            data-bs-toggle="modal" data-bs-target="#coverLetterModal{{ $p->id }}">
                            <i class="fa-solid fa-envelope-open fa-xs me-1"></i>Surat
                        </button>
                        @endif
                        @if(auth()->user()->isAdminOrHrd())
                        <form action="{{ route('pelamar.destroy', $p) }}" method="POST"
                            onsubmit="return confirm('Hapus data pelamar {{ addslashes($p->nama_lengkap) }}? Tindakan ini tidak dapat dibatalkan.')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger w-100">
                                <i class="fa-solid fa-trash fa-xs me-1"></i>Hapus
                            </button>
                        </form>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Cover Letter Modal -->
            @if($p->cover_letter)
            <div class="modal fade" id="coverLetterModal{{ $p->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title fw-bold">Surat Lamaran — {{ $p->nama_lengkap }}</h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            <div style="white-space:pre-line;font-size:0.9rem;line-height:1.7;background:#f8fafc;padding:20px;border-radius:10px;">{{ $p->cover_letter }}</div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Hasil Test Modal -->
            @if($p->status === 'test')
            <div class="modal fade" id="hasilTestModal{{ $p->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('pelamar.hasil-test', $p) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title fw-bold"><i class="fa-solid fa-flask me-2 text-warning"></i>Input Hasil Test — {{ $p->nama_lengkap }}</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="fa-brands fa-google me-1 text-primary"></i>Link Google Workspace Test <span class="text-danger">*</span>
                                    </label>
                                    <input type="url" name="link_gsuite_test" class="form-control"
                                        placeholder="https://docs.google.com/..." value="{{ $p->link_gsuite_test }}" required>
                                    <div class="form-text">Link hasil tes dari Google Forms/Sheets/Drive.</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="fa-solid fa-language me-1 text-info"></i>Hasil English Test <span class="text-danger">*</span>
                                    </label>
                                    @if($p->file_english_test)
                                    <div class="mb-1">
                                        <a href="{{ Storage::url($p->file_english_test) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="fa-solid fa-file me-1"></i>Lihat File Saat Ini
                                        </a>
                                        <small class="text-muted ms-2">Upload baru untuk mengganti</small>
                                    </div>
                                    @endif
                                    <input type="file" name="file_english_test" class="form-control"
                                        accept=".pdf,.jpg,.jpeg,.png" {{ $p->file_english_test ? '' : 'required' }}>
                                    <div class="form-text">PDF atau gambar, maks. 5MB.</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="fa-solid fa-brain me-1 text-purple"></i>Hasil Kepribadian Test <span class="text-danger">*</span>
                                    </label>
                                    @if($p->file_kepribadian_test)
                                    <div class="mb-1">
                                        <a href="{{ Storage::url($p->file_kepribadian_test) }}" target="_blank" class="btn btn-sm btn-outline-info">
                                            <i class="fa-solid fa-file me-1"></i>Lihat File Saat Ini
                                        </a>
                                        <small class="text-muted ms-2">Upload baru untuk mengganti</small>
                                    </div>
                                    @endif
                                    <input type="file" name="file_kepribadian_test" class="form-control"
                                        accept=".pdf,.jpg,.jpeg,.png" {{ $p->file_kepribadian_test ? '' : 'required' }}>
                                    <div class="form-text">PDF atau gambar, maks. 5MB.</div>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">
                                        <i class="fa-solid fa-link me-1 text-secondary"></i>Link Hasil Test Lainnya
                                        <small class="text-muted fw-normal">(Study Case / Desain / Portfolio / dll)</small>
                                    </label>
                                    <input type="url" name="link_hasil_lainnya" class="form-control"
                                        placeholder="https://..." value="{{ $p->link_hasil_lainnya }}">
                                    <div class="form-text">Opsional. Link Google Drive, Figma, GitHub, dll.</div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-warning text-dark fw-semibold">
                                    <i class="fa-solid fa-save me-1"></i>Simpan Hasil Test
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <!-- Modal Upload SK Pengangkatan -->
            @if($p->status === 'sk_pengangkatan' && auth()->user()->isAdminOrHrd())
            <div class="modal fade" id="skModal{{ $p->id }}" tabindex="-1">
                <div class="modal-dialog">
                    <form action="{{ route('pelamar.upload-sk', $p) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title fw-bold"><i class="fa-solid fa-file-contract me-2" style="color:#0d9488;"></i>Upload SK Pengangkatan — {{ $p->nama_lengkap }}</h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                @if($p->file_sk_pengangkatan)
                                <div class="mb-3">
                                    <a href="{{ Storage::url($p->file_sk_pengangkatan) }}" target="_blank" class="btn btn-sm btn-outline-teal" style="border-color:#0d9488;color:#0d9488;">
                                        <i class="fa-solid fa-eye me-1"></i>Lihat SK Saat Ini
                                    </a>
                                    <small class="text-muted ms-2">Upload baru untuk mengganti.</small>
                                </div>
                                @endif
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">File SK Pengangkatan (PDF) <span class="text-danger">*</span></label>
                                    <input type="file" name="file_sk_pengangkatan" class="form-control" accept=".pdf" required>
                                    <div class="form-text">Format PDF, maks. 10MB.</div>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn fw-semibold" style="background:#0d9488;color:#fff;">
                                    <i class="fa-solid fa-upload me-1"></i>Upload SK
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <!-- Modal Kirim/Edit Link Soal (multi-link) -->
            @if($p->status === 'test_invitation' && auth()->user()->isAdminOrHrd())
            @php
                $existingLinks = [];
                if ($p->link_gsuite_test) {
                    $decoded = json_decode($p->link_gsuite_test, true);
                    $existingLinks = is_array($decoded) ? $decoded : [['judul'=>'Soal Test','url'=>$p->link_gsuite_test]];
                }
            @endphp
            <div class="modal fade" id="linkSoalModal{{ $p->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <form action="{{ route('pelamar.kirim-link-soal', $p) }}" method="POST">
                        @csrf
                        <div class="modal-content">
                            <div class="modal-header">
                                <h6 class="modal-title fw-bold">
                                    <i class="fa-solid fa-link me-2" style="color:#7c3aed;"></i>
                                    Link Soal — {{ $p->nama_lengkap }}
                                </h6>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                <p style="font-size:0.85rem;color:#64748b;margin-bottom:16px;">
                                    Tambahkan satu atau beberapa link soal. Pelamar akan melihat semua link di portal mereka.
                                </p>
                                <div id="linkList_{{ $p->id }}">
                                    @forelse($existingLinks as $lnk)
                                    <div class="link-item d-flex gap-2 mb-2 align-items-start">
                                        <div class="flex-grow-1">
                                            <input type="text" name="link_judul[]" class="form-control form-control-sm mb-1"
                                                placeholder="Judul soal (misal: Tes Logika)" value="{{ $lnk['judul'] ?? '' }}">
                                            <input type="url" name="link_url[]" class="form-control form-control-sm"
                                                placeholder="https://forms.google.com/..." value="{{ $lnk['url'] ?? '' }}" required>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removeLinkItem(this)" title="Hapus">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                    @empty
                                    <div class="link-item d-flex gap-2 mb-2 align-items-start">
                                        <div class="flex-grow-1">
                                            <input type="text" name="link_judul[]" class="form-control form-control-sm mb-1" placeholder="Judul soal (misal: Tes Logika)">
                                            <input type="url" name="link_url[]" class="form-control form-control-sm" placeholder="https://forms.google.com/..." required>
                                        </div>
                                        <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removeLinkItem(this)" title="Hapus">
                                            <i class="fa-solid fa-xmark"></i>
                                        </button>
                                    </div>
                                    @endforelse
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-secondary mt-1"
                                    onclick="addLinkItem('linkList_{{ $p->id }}')">
                                    <i class="fa-solid fa-plus me-1"></i>Tambah Link
                                </button>
                                <div class="form-text mt-2">Pastikan semua link dapat diakses publik (tidak private/login required).</div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn fw-semibold" style="background:#7c3aed;color:#fff;">
                                    <i class="fa-solid fa-paper-plane me-1"></i>Kirim ke Pelamar
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            @endif

            <!-- Modal Lihat Jawaban Soal -->
            @if($p->test_confirmation === 'accepted' && $p->jawaban_soal)
            @php
                $mLinks   = is_array(json_decode($p->link_gsuite_test ?? '', true)) ? json_decode($p->link_gsuite_test, true) : [];
                $mJawaban = is_array(json_decode($p->jawaban_soal, true)) ? json_decode($p->jawaban_soal, true) : [];
            @endphp
            <div class="modal fade" id="jawabanSoalModal{{ $p->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <div class="modal-header">
                            <h6 class="modal-title fw-bold">
                                <i class="fa-solid fa-inbox me-2" style="color:#15803d;"></i>
                                Jawaban Soal — {{ $p->nama_lengkap }}
                            </h6>
                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            @foreach($mLinks as $mi => $ml)
                            @php $mj = $mJawaban[$mi] ?? []; @endphp
                            <div style="background:#f8fafc;border:1.5px solid #e2e8f0;border-radius:10px;padding:16px;margin-bottom:14px;">
                                <div style="font-weight:700;font-size:0.88rem;color:#4c1d95;margin-bottom:10px;">
                                    <i class="fa-solid fa-circle-dot me-1"></i>{{ $ml['judul'] ?: 'Soal '.($mi+1) }}
                                    <a href="{{ $ml['url'] }}" target="_blank" class="ms-2" style="font-size:0.78rem;color:#7c3aed;">
                                        <i class="fa-solid fa-arrow-up-right-from-square fa-xs"></i> Buka Soal
                                    </a>
                                </div>
                                @if(!empty($mj['jawaban']))
                                <div style="font-size:0.83rem;color:#374151;background:#fff;border-radius:8px;padding:10px 14px;white-space:pre-line;border:1px solid #e2e8f0;">{{ $mj['jawaban'] }}</div>
                                @else
                                <div style="font-size:0.8rem;color:#94a3b8;font-style:italic;">Tidak ada jawaban teks.</div>
                                @endif
                                @if(!empty($mj['file']))
                                <div style="margin-top:8px;">
                                    <a href="{{ Storage::url($mj['file']) }}" target="_blank" class="btn btn-sm btn-outline-primary py-0">
                                        <i class="fa-solid fa-file-arrow-down me-1"></i>Download File Jawaban
                                    </a>
                                </div>
                                @endif
                            </div>
                            @endforeach
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            @empty
            <div class="p-5 text-center text-muted">
                <i class="fa-solid fa-users fa-2x mb-3"></i>
                <p>Belum ada pelamar. Bagikan link lowongan ini kepada calon pelamar.</p>
            </div>
            @endforelse
        </div>

        <!-- Link Pendaftaran Online -->
        <div class="card mt-3" style="background:linear-gradient(135deg,#eff6ff,#f3e8ff);border:1.5px solid #c7d2fe;">
            <div class="card-body">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#2563eb,#7c3aed);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid fa-link" style="color:#fff;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="fw-bold" style="font-size:0.88rem;color:#1e40af;">Link Pendaftaran Online</div>
                        <code style="font-size:0.78rem;color:#4c1d95;word-break:break-all;">{{ url('/lamar/'.$rekrutmen->id) }}</code>
                    </div>
                    <button class="btn btn-sm" style="background:#2563eb;color:#fff;border-radius:8px;font-size:0.8rem;white-space:nowrap;"
                        onclick="navigator.clipboard.writeText('{{ url('/lamar/'.$rekrutmen->id) }}');this.innerHTML='<i class=\'fa-solid fa-check me-1\'></i>Disalin!'">
                        <i class="fa-solid fa-copy me-1"></i>Salin Link
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="card">
            <div class="card-header"><h6 class="fw-semibold mb-0">Detail Lowongan</h6></div>
            <div class="card-body">
                <table class="table table-sm table-borderless mb-0">
                    <tr><td class="text-muted">Status</td><td>{!! $rekrutmen->status_badge !!}</td></tr>
                    <tr><td class="text-muted">Departemen</td><td>{{ $rekrutmen->departemen?->nama_departemen ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Jabatan</td><td>{{ $rekrutmen->jabatan?->nama_jabatan ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Jenis</td><td>{{ str_replace('_',' ',ucfirst($rekrutmen->jenis_pekerjaan)) }}</td></tr>
                    <tr><td class="text-muted">Dibutuhkan</td><td>{{ $rekrutmen->jumlah_dibutuhkan }} orang</td></tr>
                    @if($rekrutmen->gaji_min)
                    <tr><td class="text-muted">Gaji</td><td class="text-success fw-semibold">Rp {{ number_format($rekrutmen->gaji_min/1000000,1) }}jt - {{ number_format($rekrutmen->gaji_max/1000000,1) }}jt</td></tr>
                    @endif
                    <tr><td class="text-muted">Buka</td><td>{{ $rekrutmen->tanggal_buka?->format('d M Y') ?? '-' }}</td></tr>
                    <tr><td class="text-muted">Tutup</td><td class="{{ $rekrutmen->tanggal_tutup?->isPast() ? 'text-danger' : '' }}">{{ $rekrutmen->tanggal_tutup?->format('d M Y') ?? '-' }}</td></tr>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Update Status Pelamar Modal -->
<div class="modal fade" id="updatePelamarModal" tabindex="-1">
    <div class="modal-dialog"><form id="updatePelamarForm" method="POST">@csrf @method('PATCH')
        <div class="modal-content">
            <div class="modal-header"><h6 class="modal-title fw-bold">Update Status Pelamar</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Status Seleksi</label>
                    <select name="status" id="u_status" class="form-select" onchange="handleStatusChange(this.value)">
                        @foreach([
                            'applied'         => '1. Lamaran Diterima',
                            'screening'       => '2. Screening Dokumen',
                            'test_invitation' => '3. Undangan Test',
                            'interview'       => '4. Wawancara',
                            'offering'        => '5. Offering Letter',
                            'approved'        => '6. Persetujuan',
                            'sk_pengangkatan' => '7. SK Pengangkatan',
                            'hired'           => '8. DITERIMA',
                            'rejected'        => '✗ Tidak Lolos',
                        ] as $v=>$l)
                        <option value="{{ $v }}">{{ $l }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3" id="interviewLinkWrap" style="display:none;">
                    <label class="form-label fw-semibold"><i class="fa-solid fa-video me-1 text-primary"></i>Link Meeting Wawancara</label>
                    <input type="url" name="link_meet" id="u_link_meet" class="form-control" placeholder="https://meet.google.com/... atau https://zoom.us/...">
                    <div class="form-text">Link Google Meet, Zoom, atau platform lainnya.</div>
                </div>
                <div class="mb-3" id="interviewDateWrap" style="display:none;">
                    <label class="form-label fw-semibold"><i class="fa-solid fa-calendar-check me-1 text-primary"></i>Tanggal Wawancara</label>
                    <input type="date" name="tanggal_interview" id="u_interview" class="form-control">
                </div>
                <div class="mb-3" id="offeringLinkWrap" style="display:none;">
                    <label class="form-label fw-semibold"><i class="fa-solid fa-file-contract me-1 text-success"></i>Link Offering Letter</label>
                    <input type="url" name="link_offering" id="u_link_offering" class="form-control" placeholder="https://drive.google.com/... atau link dokumen lainnya">
                    <div class="form-text">Pelamar akan melihat link ini dan wajib mengembalikan dokumen yang sudah ditandatangani.</div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Catatan untuk Pelamar</label>
                    <textarea name="catatan" id="u_catatan" class="form-control" rows="3" placeholder="Catatan proses seleksi..."></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </div>
    </form></div>
</div>

<!-- Add Pelamar Modal -->
<div class="modal fade" id="addPelamarModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <form action="{{ route('rekrutmen.pelamar.store', $rekrutmen) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="modal-content">
                <div class="modal-header"><h6 class="modal-title fw-bold">Tambah Pelamar</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Nama Lengkap *</label><input type="text" name="nama_lengkap" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">No. Telepon</label><input type="text" name="no_telepon" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Pendidikan</label><select name="pendidikan_terakhir" class="form-select"><option value="">Pilih</option><option>SMA</option><option>D3</option><option>S1</option><option>S2</option></select></div>
                        <div class="col-md-6"><label class="form-label">Universitas</label><input type="text" name="universitas" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label">Pengalaman (tahun)</label><input type="number" name="pengalaman_tahun" class="form-control" value="0" min="0"></div>
                        <div class="col-12"><label class="form-label">Upload CV (PDF)</label><input type="file" name="cv_path" class="form-control" accept=".pdf"></div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tambah Pelamar</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
@push('scripts')
<script>
function addLinkItem(listId) {
    const list = document.getElementById(listId);
    const div = document.createElement('div');
    div.className = 'link-item d-flex gap-2 mb-2 align-items-start';
    div.innerHTML = `
        <div class="flex-grow-1">
            <input type="text" name="link_judul[]" class="form-control form-control-sm mb-1" placeholder="Judul soal (misal: Tes Kepribadian)">
            <input type="url" name="link_url[]" class="form-control form-control-sm" placeholder="https://forms.google.com/..." required>
        </div>
        <button type="button" class="btn btn-sm btn-outline-danger mt-1" onclick="removeLinkItem(this)" title="Hapus">
            <i class="fa-solid fa-xmark"></i>
        </button>`;
    list.appendChild(div);
}

function removeLinkItem(btn) {
    const list = btn.closest('[id^="linkList_"]');
    const items = list.querySelectorAll('.link-item');
    if (items.length > 1) {
        btn.closest('.link-item').remove();
    }
}

function handleStatusChange(val) {
    document.getElementById('interviewLinkWrap').style.display =
        val === 'interview' ? 'block' : 'none';
    document.getElementById('interviewDateWrap').style.display =
        val === 'interview' ? 'block' : 'none';
    document.getElementById('offeringLinkWrap').style.display =
        val === 'offering' ? 'block' : 'none';
}

function openUpdateModal(btn) {
    const id           = btn.dataset.id;
    const status       = btn.dataset.status;
    const linkMeet     = btn.dataset.linkMeet || '';
    const interview    = btn.dataset.interview || '';
    const linkOffering = btn.dataset.linkOffering || '';
    const catatan      = btn.dataset.catatan || '';
    const baseUrl      = '{{ url('/pelamar') }}';
    document.getElementById('updatePelamarForm').action     = baseUrl + '/' + id;
    document.getElementById('u_status').value               = status;
    document.getElementById('u_link_meet').value            = linkMeet;
    document.getElementById('u_interview').value            = interview;
    document.getElementById('u_link_offering').value        = linkOffering;
    document.getElementById('u_catatan').value              = catatan;
    handleStatusChange(status);
    bootstrap.Modal.getOrCreateInstance(document.getElementById('updatePelamarModal')).show();
}
</script>
@endpush
