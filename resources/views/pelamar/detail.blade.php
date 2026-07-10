<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Lamaran — HRIS UNDIRA</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * { font-family: 'Inter', sans-serif; }
        body { background: #f1f5f9; }
        .topbar { background: linear-gradient(135deg,#0f172a,#1e3a8a); padding: 14px 0; position:sticky;top:0;z-index:100; }
        .detail-card { background: #fff; border-radius: 18px; border: 1px solid #e2e8f0; padding: 28px; margin-bottom: 20px; }
        .section-title { font-size: 0.78rem; font-weight: 700; color: #2563eb; text-transform: uppercase; letter-spacing: 1.2px; margin-bottom: 18px; padding-bottom: 10px; border-bottom: 2px solid #eff6ff; }
        .doc-btn { display:flex; align-items:center; gap:12px; padding:14px 16px; background:#f8fafc; border:1.5px solid #e2e8f0; border-radius:12px; text-decoration:none; color:#374151; transition:all 0.2s; }
        .doc-btn:hover { border-color:#2563eb; background:#eff6ff; color:#1e40af; }
        .doc-icon { width:40px;height:40px;border-radius:10px;display:flex;align-items:center;justify-content:center;flex-shrink:0; }
        .timeline-step { display:flex; gap:16px; padding-bottom:24px; position:relative; }
        .timeline-step::before { content:''; position:absolute; left:15px; top:32px; bottom:0; width:2px; background:#e2e8f0; }
        .timeline-step:last-child::before { display:none; }
        .step-icon { width:32px;height:32px;border-radius:50%;display:flex;align-items:center;justify-content:center;flex-shrink:0;font-size:0.8rem;font-weight:700; }
    </style>
</head>
<body>

<div class="topbar">
    <div class="container d-flex justify-content-between align-items-center">
        <a href="{{ route('pelamar.dashboard') }}" class="text-decoration-none d-flex align-items-center gap-2">
            <i class="fa-solid fa-arrow-left" style="color:rgba(255,255,255,0.7);"></i>
            <span style="color:rgba(255,255,255,0.7);font-size:0.88rem;">Kembali ke Dashboard</span>
        </a>
        <span style="color:rgba(255,255,255,0.9);font-size:0.88rem;font-weight:600;">Detail Lamaran</span>
    </div>
</div>

@php
    $statusMap = [
        'applied'          => ['label'=>'Lamaran Diterima',  'color'=>'#0284c7','bg'=>'#e0f2fe','icon'=>'fa-inbox'],
        'screening'        => ['label'=>'Screening Dokumen', 'color'=>'#6366f1','bg'=>'#e0e7ff','icon'=>'fa-magnifying-glass'],
        'test_invitation'  => ['label'=>'Undangan Test',     'color'=>'#7c3aed','bg'=>'#ede9fe','icon'=>'fa-envelope-open-text'],
        'interview'        => ['label'=>'Tahap Wawancara',   'color'=>'#2563eb','bg'=>'#dbeafe','icon'=>'fa-comments'],
        'offering'         => ['label'=>'Offering Letter',   'color'=>'#ea580c','bg'=>'#ffedd5','icon'=>'fa-handshake'],
        'approved'         => ['label'=>'Disetujui',         'color'=>'#0891b2','bg'=>'#cffafe','icon'=>'fa-circle-check'],
        'sk_pengangkatan'  => ['label'=>'SK Pengangkatan',   'color'=>'#0d9488','bg'=>'#ccfbf1','icon'=>'fa-file-contract'],
        'hired'            => ['label'=>'DITERIMA!',         'color'=>'#16a34a','bg'=>'#dcfce7','icon'=>'fa-trophy'],
        'rejected'         => ['label'=>'Tidak Lolos',       'color'=>'#dc2626','bg'=>'#fee2e2','icon'=>'fa-circle-xmark'],
    ];
    $st = $statusMap[$pelamar->status] ?? $statusMap['applied'];
@endphp

<div class="container py-4">
    <div class="row g-4">

        <!-- Left -->
        <div class="col-lg-8">

            <!-- Status Banner -->
            <div style="background:{{ $st['bg'] }};border:1.5px solid {{ $st['color'] }}33;border-radius:18px;padding:24px 28px;margin-bottom:20px;">
                <div class="d-flex align-items-center gap-3">
                    <div style="width:56px;height:56px;border-radius:14px;background:{{ $st['color'] }};display:flex;align-items:center;justify-content:center;">
                        <i class="fa-solid {{ $st['icon'] }}" style="color:#fff;font-size:1.4rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.78rem;color:{{ $st['color'] }};font-weight:700;text-transform:uppercase;letter-spacing:1px;">Status Lamaran</div>
                        <div style="font-size:1.4rem;font-weight:800;color:{{ $st['color'] }};">{{ $st['label'] }}</div>
                    </div>
                </div>
                @if($pelamar->catatan)
                <div style="margin-top:16px;padding:14px;background:rgba(255,255,255,0.7);border-radius:10px;font-size:0.88rem;color:#374151;">
                    <strong><i class="fa-solid fa-comment me-2"></i>Catatan dari HRD:</strong><br>
                    {{ $pelamar->catatan }}
                </div>
                @endif
                @if($pelamar->tanggal_interview && in_array($pelamar->status, ['interview']))
                <div style="margin-top:14px;padding:14px;background:#fff;border:1.5px solid #2563eb;border-radius:10px;font-size:0.88rem;color:#1e40af;font-weight:600;">
                    <i class="fa-solid fa-calendar-check me-2"></i>
                    Jadwal Interview: <strong>{{ $pelamar->tanggal_interview->isoFormat('dddd, D MMMM Y') }}</strong>
                </div>
                @endif
            </div>

            {{-- ═══ SECTION AKSI BERDASARKAN STATUS ═══ --}}

            {{-- TEST INVITATION: Soal + form jawaban --}}
            @if($pelamar->status === 'test_invitation')
            @php
                $linkSoalArr = [];
                if ($pelamar->link_gsuite_test) {
                    $dec = json_decode($pelamar->link_gsuite_test, true);
                    $linkSoalArr = is_array($dec) ? $dec : [['judul'=>'Soal Test','url'=>$pelamar->link_gsuite_test]];
                }
                $jawabanArr = [];
                if ($pelamar->jawaban_soal) {
                    $jdec = json_decode($pelamar->jawaban_soal, true);
                    $jawabanArr = is_array($jdec) ? $jdec : [];
                }
                $sudahKirim = $pelamar->test_confirmation === 'accepted' && count($jawabanArr);
            @endphp
            <div class="detail-card" style="border:1.5px solid #7c3aed33;">
                <div class="section-title"><i class="fa-solid fa-file-pen"></i> Undangan Test Seleksi</div>

                @if(session('success'))
                <div class="alert alert-success py-2 px-3 mb-3" style="font-size:0.85rem;border-radius:10px;">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                </div>
                @endif

                @if(!count($linkSoalArr))
                {{-- Link belum disiapkan --}}
                <div style="background:#faf5ff;border:1.5px dashed #c4b5fd;border-radius:12px;padding:24px;text-align:center;">
                    <i class="fa-solid fa-hourglass-half" style="font-size:1.8rem;color:#a78bfa;margin-bottom:10px;display:block;"></i>
                    <div style="font-size:0.9rem;color:#6d28d9;font-weight:700;">Soal sedang disiapkan oleh HRD</div>
                    <div style="font-size:0.8rem;color:#7c3aed;margin-top:4px;">Mohon tunggu, kami akan segera mengirimkan soal.</div>
                </div>
                @else
                @if($sudahKirim)
                <div style="background:#f0fdf4;border:1.5px solid #16a34a;border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:0.85rem;color:#15803d;font-weight:600;">
                    <i class="fa-solid fa-circle-check me-2"></i>Jawaban Anda sudah terkirim. Anda masih bisa memperbarui di bawah.
                </div>
                @endif

                <form action="{{ route('pelamar.kirim-jawaban', $pelamar) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @foreach($linkSoalArr as $i => $lnk)
                    @php $jwb = $jawabanArr[$i] ?? []; @endphp
                    <div style="background:#faf5ff;border:1.5px solid #e9d5ff;border-radius:12px;padding:18px;margin-bottom:16px;">
                        {{-- Header soal --}}
                        <div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:10px;margin-bottom:14px;">
                            <div style="font-weight:700;font-size:0.92rem;color:#4c1d95;">
                                <i class="fa-solid fa-circle-dot me-2" style="color:#7c3aed;"></i>{{ $lnk['judul'] ?: 'Soal ' . ($i+1) }}
                            </div>
                            <a href="{{ $lnk['url'] }}" target="_blank"
                                style="display:inline-flex;align-items:center;gap:7px;background:#7c3aed;color:#fff;padding:7px 16px;border-radius:7px;font-weight:600;font-size:0.82rem;text-decoration:none;">
                                <i class="fa-solid fa-arrow-up-right-from-square fa-xs"></i> Buka Soal
                            </a>
                        </div>
                        {{-- Jawaban teks --}}
                        <div class="mb-2">
                            <label class="form-label" style="font-size:0.82rem;font-weight:600;color:#374151;">Jawaban / Catatan</label>
                            <textarea name="jawaban[{{ $i }}]" class="form-control" rows="3"
                                placeholder="Tuliskan jawaban atau catatan Anda di sini...">{{ old("jawaban.$i", $jwb['jawaban'] ?? '') }}</textarea>
                        </div>
                        {{-- Upload file --}}
                        <div>
                            <label class="form-label" style="font-size:0.82rem;font-weight:600;color:#374151;">
                                Upload File Jawaban <small class="fw-normal text-muted">(PDF, Word, gambar, ZIP — maks 10MB)</small>
                            </label>
                            @if(!empty($jwb['file']))
                            <div class="mb-1 d-flex align-items-center gap-2">
                                <a href="{{ Storage::url($jwb['file']) }}" target="_blank"
                                    class="btn btn-sm btn-outline-primary py-0">
                                    <i class="fa-solid fa-file me-1"></i>File saat ini
                                </a>
                                <small class="text-muted">Upload baru untuk mengganti.</small>
                            </div>
                            @endif
                            <input type="file" name="file_soal[{{ $i }}]" class="form-control form-control-sm"
                                accept=".pdf,.doc,.docx,.jpg,.jpeg,.png,.zip">
                        </div>
                    </div>
                    @endforeach

                    <button type="submit" class="btn fw-bold px-5 py-2" style="background:#7c3aed;color:#fff;border-radius:10px;font-size:0.95rem;">
                        <i class="fa-solid fa-paper-plane me-2"></i>Kirim Jawaban
                    </button>
                </form>
                @endif
            </div>
            @endif

            {{-- INTERVIEW: Link meeting + konfirmasi kehadiran --}}
            @if($pelamar->status === 'interview')
            <div class="detail-card" style="border:1.5px solid #2563eb33;">
                <div class="section-title"><i class="fa-solid fa-comments"></i> Konfirmasi Wawancara</div>

                {{-- Link meeting --}}
                @if($pelamar->link_meet)
                <div style="background:linear-gradient(135deg,#eff6ff,#dbeafe);border:1.5px solid #2563eb;border-radius:12px;padding:16px;margin-bottom:16px;">
                    <div style="font-size:0.82rem;color:#1e40af;font-weight:700;margin-bottom:10px;">
                        <i class="fa-solid fa-video me-2"></i>Link Meeting Wawancara
                    </div>
                    <a href="{{ $pelamar->link_meet }}" target="_blank"
                        style="display:inline-flex;align-items:center;gap:8px;background:#2563eb;color:#fff;padding:10px 20px;border-radius:8px;font-weight:700;font-size:0.9rem;text-decoration:none;">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        Bergabung ke Meeting
                    </a>
                    @if($pelamar->tanggal_interview)
                    <div style="margin-top:10px;font-size:0.8rem;color:#1d4ed8;">
                        <i class="fa-solid fa-calendar-check me-1"></i>
                        Jadwal: <strong>{{ $pelamar->tanggal_interview->isoFormat('dddd, D MMMM Y') }}</strong>
                    </div>
                    @endif
                </div>
                @elseif($pelamar->tanggal_interview)
                <div style="background:#eff6ff;border:1.5px solid #bfdbfe;border-radius:10px;padding:12px 16px;margin-bottom:16px;font-size:0.85rem;color:#1e40af;">
                    <i class="fa-solid fa-calendar-check me-2"></i>
                    Jadwal wawancara: <strong>{{ $pelamar->tanggal_interview->isoFormat('dddd, D MMMM Y') }}</strong>
                </div>
                @endif

                @if(session('success'))
                <div class="alert alert-success py-2 px-3 mb-3" style="font-size:0.85rem;border-radius:10px;">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                </div>
                @endif

                @if($pelamar->interview_confirmation === 'pending')
                <p style="font-size:0.85rem;color:#374151;margin-bottom:14px;">
                    Apakah Anda bersedia hadir untuk wawancara sesuai jadwal yang ditentukan?
                </p>
                <div class="d-flex gap-2">
                    <form action="{{ route('pelamar.konfirmasi-wawancara', $pelamar) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="konfirmasi" value="accepted">
                        <button type="submit" class="btn btn-success fw-semibold px-3">
                            <i class="fa-solid fa-check me-1"></i>Ya, Saya Bersedia
                        </button>
                    </form>
                    <form action="{{ route('pelamar.konfirmasi-wawancara', $pelamar) }}" method="POST" class="d-inline">
                        @csrf
                        <input type="hidden" name="konfirmasi" value="declined">
                        <button type="submit" class="btn btn-outline-danger fw-semibold px-3"
                            onclick="return confirm('Apakah Anda yakin tidak bersedia mengikuti wawancara?')">
                            <i class="fa-solid fa-xmark me-1"></i>Tidak Bersedia
                        </button>
                    </form>
                </div>
                @elseif($pelamar->interview_confirmation === 'accepted')
                <div style="background:#f0fdf4;border:1.5px solid #16a34a;border-radius:10px;padding:14px;font-size:0.88rem;color:#15803d;font-weight:600;">
                    <i class="fa-solid fa-circle-check me-2"></i>Anda telah konfirmasi <strong>bersedia</strong> hadir wawancara.
                </div>
                @elseif($pelamar->interview_confirmation === 'declined')
                <div style="background:#fff1f2;border:1.5px solid #dc2626;border-radius:10px;padding:14px;font-size:0.88rem;color:#b91c1c;font-weight:600;">
                    <i class="fa-solid fa-circle-xmark me-2"></i>Anda menyatakan <strong>tidak bersedia</strong>. Tim HRD akan menghubungi Anda.
                </div>
                @endif
            </div>
            @endif

            {{-- OFFERING: Download link + upload yang sudah ditandatangani --}}
            @if($pelamar->status === 'offering')
            <div class="detail-card" style="border:1.5px solid #ea580c33;">
                <div class="section-title"><i class="fa-solid fa-file-signature"></i> Offering Letter</div>

                {{-- Link offering dari HRD --}}
                @if($pelamar->link_offering)
                <div style="background:linear-gradient(135deg,#fff7ed,#ffedd5);border:1.5px solid #ea580c;border-radius:12px;padding:16px;margin-bottom:18px;">
                    <div style="font-size:0.82rem;color:#9a3412;font-weight:700;margin-bottom:10px;">
                        <i class="fa-solid fa-file-contract me-2"></i>Offering Letter dari HRD
                    </div>
                    <a href="{{ $pelamar->link_offering }}" target="_blank"
                        style="display:inline-flex;align-items:center;gap:8px;background:#ea580c;color:#fff;padding:10px 20px;border-radius:8px;font-weight:700;font-size:0.9rem;text-decoration:none;">
                        <i class="fa-solid fa-arrow-up-right-from-square"></i>
                        Buka & Download Offering Letter
                    </a>
                    <div style="margin-top:10px;font-size:0.8rem;color:#c2410c;">
                        <i class="fa-solid fa-circle-info me-1"></i>
                        Buka link, download dokumen, tandatangani, lalu upload kembali di bawah.
                    </div>
                </div>
                @else
                <div style="background:#fff7ed;border:1.5px dashed #fdba74;border-radius:12px;padding:16px;margin-bottom:18px;">
                    <div style="font-size:0.85rem;color:#c2410c;font-weight:600;">
                        <i class="fa-solid fa-hourglass-half me-2"></i>Offering letter sedang disiapkan oleh HRD.
                    </div>
                </div>
                @endif

                @if($pelamar->offering_status === 'signed')
                <div style="background:#f0fdf4;border:1.5px solid #16a34a;border-radius:10px;padding:14px;font-size:0.88rem;color:#15803d;font-weight:600;margin-bottom:14px;">
                    <i class="fa-solid fa-circle-check me-2"></i>Offering letter <strong>berhasil diupload</strong>. Menunggu verifikasi HRD.
                </div>
                <a href="{{ Storage::url($pelamar->file_offering_letter) }}" target="_blank" class="btn btn-sm btn-outline-success me-2 mb-3">
                    <i class="fa-solid fa-eye me-1"></i>Lihat File yang Diupload
                </a>
                @endif

                @if(session('success'))
                <div class="alert alert-success py-2 px-3 mb-3" style="font-size:0.85rem;border-radius:10px;">
                    <i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}
                </div>
                @endif

                <form action="{{ route('pelamar.upload-offering', $pelamar) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="font-size:0.85rem;">Upload Offering Letter yang Sudah Ditandatangani <span class="text-danger">*</span></label>
                        <input type="file" name="file_offering_letter" class="form-control" accept=".pdf,.jpg,.jpeg,.png" required>
                        <div class="form-text">PDF atau gambar, maks. 5MB.{{ $pelamar->offering_status === 'signed' ? ' Upload baru akan mengganti file sebelumnya.' : '' }}</div>
                    </div>
                    <button type="submit" class="btn fw-semibold" style="background:#ea580c;color:#fff;">
                        <i class="fa-solid fa-upload me-2"></i>{{ $pelamar->offering_status === 'signed' ? 'Upload Ulang' : 'Upload Offering Letter' }}
                    </button>
                </form>
            </div>
            @endif

            {{-- SK PENGANGKATAN: Tampilkan download SK --}}
            @if($pelamar->status === 'sk_pengangkatan' && $pelamar->file_sk_pengangkatan)
            <div class="detail-card" style="border:1.5px solid #0d948833;">
                <div class="section-title"><i class="fa-solid fa-file-contract"></i> SK Pengangkatan</div>
                <p style="font-size:0.85rem;color:#374151;margin-bottom:14px;">Surat Keputusan Pengangkatan Anda telah tersedia. Silakan download dan simpan.</p>
                <a href="{{ Storage::url($pelamar->file_sk_pengangkatan) }}" target="_blank" class="btn fw-semibold" style="background:#0d9488;color:#fff;">
                    <i class="fa-solid fa-file-arrow-down me-2"></i>Download SK Pengangkatan
                </a>
            </div>
            @elseif($pelamar->status === 'sk_pengangkatan')
            <div class="detail-card" style="border:1.5px solid #0d948833;">
                <div class="section-title"><i class="fa-solid fa-file-contract"></i> SK Pengangkatan</div>
                <p class="text-muted mb-0" style="font-size:0.85rem;"><i class="fa-solid fa-clock me-2"></i>SK Pengangkatan sedang disiapkan oleh HRD. Anda akan diberitahu segera.</p>
            </div>
            @endif

            <!-- Progress Steps (for non-rejected) -->
            @if($pelamar->status !== 'rejected')
            <div class="detail-card">
                <div class="section-title"><i class="fa-solid fa-stairs"></i> Tahapan Seleksi</div>
                @php
                    $stages = [
                        ['applied',         'fa-inbox',              'Lamaran Diterima',  'Dokumen lamaran Anda telah diterima oleh tim HRD.'],
                        ['screening',       'fa-magnifying-glass',   'Screening Dokumen', 'HRD sedang memeriksa kelengkapan dokumen Anda.'],
                        ['test_invitation',  'fa-envelope-open-text', 'Undangan Test',     'Anda mendapatkan tugas seleksi yang harus diselesaikan.'],
                        ['interview',       'fa-comments',           'Wawancara',         'Tahap wawancara dengan tim HRD. Konfirmasi kehadiran diperlukan.'],
                        ['offering',        'fa-handshake',          'Offering Letter',   'Penawaran kerja. Upload offering letter yang telah ditandatangani.'],
                        ['approved',        'fa-circle-check',       'Persetujuan',       'Offering disetujui. Proses administrasi berjalan.'],
                        ['sk_pengangkatan', 'fa-file-contract',      'SK Pengangkatan',   'Surat Keputusan Pengangkatan telah disiapkan untuk Anda.'],
                        ['hired',           'fa-trophy',             'Diterima',          'Selamat! Anda resmi bergabung dengan UNDIRA.'],
                    ];
                    $statusOrder = ['applied'=>0,'screening'=>1,'test_invitation'=>2,'interview'=>3,'offering'=>4,'approved'=>5,'sk_pengangkatan'=>6,'hired'=>7,'rejected'=>-1];
                    $currentOrder = $statusOrder[$pelamar->status] ?? 0;
                @endphp
                <div class="d-flex flex-column gap-0">
                    @foreach($stages as $sg)
                    @php
                        $sgOrder  = $statusOrder[$sg[0]] ?? 0;
                        $isCurrent = $sg[0] === $pelamar->status;
                        $isDone    = $sgOrder < $currentOrder;
                        $isFuture  = $sgOrder > $currentOrder;
                        $stageColors = [
                            'applied'=>'#0284c7','screening'=>'#6366f1','test_invitation'=>'#7c3aed',
                            'interview'=>'#2563eb','offering'=>'#ea580c','approved'=>'#0891b2',
                            'sk_pengangkatan'=>'#0d9488','hired'=>'#16a34a',
                        ];
                        $bgColor = $isDone ? '#16a34a' : ($isCurrent ? ($stageColors[$sg[0]] ?? '#2563eb') : null);
                    @endphp
                    <div class="timeline-step">
                        <div class="step-icon" style="{{ $bgColor ? 'background:'.$bgColor.';color:#fff;' : 'background:#f1f5f9;color:#94a3b8;' }}">
                            <i class="fa-solid {{ $isDone ? 'fa-check' : $sg[1] }}"></i>
                        </div>
                        <div class="flex-grow-1 pt-1">
                            <div style="font-weight:{{ $isCurrent?'700':'500' }};font-size:0.9rem;color:{{ !$isFuture?'#0f172a':'#94a3b8' }};">
                                {{ $sg[2] }}
                                @if($isCurrent)
                                <span style="background:{{ ($stageColors[$sg[0]]??'#2563eb') }}1a;color:{{ $stageColors[$sg[0]]??'#2563eb' }};font-size:0.72rem;font-weight:700;padding:2px 8px;border-radius:100px;margin-left:8px;">SAAT INI</span>
                                @endif
                            </div>
                            <div style="font-size:0.8rem;color:#94a3b8;margin-top:2px;">{{ $sg[3] }}</div>
                            {{-- Tampilkan tanggal jadwal di step yang relevan --}}
                            @if($isCurrent || $isDone)
                                @if($sg[0]==='interview' && $pelamar->tanggal_interview)
                                <div style="margin-top:5px;background:#eff6ff;border-radius:7px;padding:4px 10px;font-size:0.78rem;color:#1e40af;font-weight:600;display:inline-block;">
                                    <i class="fa-solid fa-calendar-check me-1"></i>{{ $pelamar->tanggal_interview->format('d M Y') }}
                                </div>
                                @endif
                            @endif
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            @endif

            <!-- Dokumen -->
            <div class="detail-card">
                <div class="section-title"><i class="fa-solid fa-paperclip"></i> Dokumen yang Diunggah</div>
                <div class="row g-3">
                    @php
                        $docs = [
                            ['cv_path','fa-file-lines','#2563eb','#dbeafe','Curriculum Vitae (CV)'],
                            ['ktp_path','fa-id-card','#7c3aed','#ede9fe','Fotokopi KTP'],
                            ['ijazah_path','fa-graduation-cap','#16a34a','#dcfce7','Fotokopi Ijazah'],
                            ['transkrip_path','fa-file-invoice','#d97706','#fef3c7','Transkrip Nilai'],
                        ];
                    @endphp
                    @foreach($docs as $d)
                    <div class="col-md-6">
                        @if($pelamar->{$d[0]})
                        <a href="{{ asset('storage/'.$pelamar->{$d[0]}) }}" target="_blank" class="doc-btn">
                            <div class="doc-icon" style="background:{{ $d[3] }}">
                                <i class="fa-solid {{ $d[1] }}" style="color:{{ $d[2] }};"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:0.88rem;">{{ $d[4] }}</div>
                                <div style="font-size:0.75rem;color:#94a3b8;"><i class="fa-solid fa-external-link fa-xs me-1"></i>Klik untuk buka</div>
                            </div>
                            <i class="fa-solid fa-circle-check ms-auto" style="color:#16a34a;"></i>
                        </a>
                        @else
                        <div class="doc-btn" style="opacity:0.5;cursor:default;">
                            <div class="doc-icon" style="background:#f1f5f9;">
                                <i class="fa-solid {{ $d[1] }}" style="color:#94a3b8;"></i>
                            </div>
                            <div>
                                <div style="font-weight:600;font-size:0.88rem;">{{ $d[4] }}</div>
                                <div style="font-size:0.75rem;color:#94a3b8;">Belum diunggah</div>
                            </div>
                        </div>
                        @endif
                    </div>
                    @endforeach
                </div>
            </div>

            <!-- Cover Letter -->
            <div class="detail-card">
                <div class="section-title"><i class="fa-solid fa-pen-to-square"></i> Surat Lamaran / Cover Letter</div>
                <div style="background:#f8fafc;border-radius:12px;padding:20px;font-size:0.9rem;color:#374151;line-height:1.7;white-space:pre-line;">{{ $pelamar->cover_letter }}</div>
            </div>
        </div>

        <!-- Right -->
        <div class="col-lg-4">

            <!-- Info Posisi -->
            <div style="background:linear-gradient(135deg,#1e3a8a,#7c3aed);border-radius:18px;padding:24px;margin-bottom:20px;color:#fff;">
                <div style="font-size:0.72rem;color:rgba(255,255,255,0.55);text-transform:uppercase;letter-spacing:1px;font-weight:700;margin-bottom:10px;">
                    <i class="fa-solid fa-briefcase me-1"></i> Posisi Dilamar
                </div>
                <h5 style="font-weight:800;margin-bottom:6px;">{{ $pelamar->rekrutmen->judul_posisi }}</h5>
                <p style="color:rgba(255,255,255,0.7);font-size:0.85rem;margin-bottom:20px;">
                    {{ $pelamar->rekrutmen->departemen?->nama_departemen }}
                    &bull; {{ str_replace('_',' ',ucfirst($pelamar->rekrutmen->jenis_pekerjaan)) }}
                </p>
                <div style="background:rgba(255,255,255,0.1);border-radius:10px;padding:12px;">
                    <div style="font-size:0.78rem;color:rgba(255,255,255,0.6);margin-bottom:4px;">Tanggal Melamar</div>
                    <div style="font-size:0.9rem;font-weight:600;">{{ $pelamar->created_at->isoFormat('D MMMM Y, HH:mm') }}</div>
                </div>
            </div>

            <!-- Data Pelamar -->
            <div class="detail-card">
                <div class="section-title"><i class="fa-solid fa-user"></i> Data Diri Anda</div>
                @foreach([
                    ['fa-user','Nama','nama_lengkap'],
                    ['fa-envelope','Email','email'],
                    ['fa-phone','Telepon','no_telepon'],
                    ['fa-graduation-cap','Pendidikan','pendidikan_terakhir'],
                    ['fa-university','Institusi','universitas'],
                    ['fa-briefcase','Pengalaman','pengalaman_tahun'],
                ] as $f)
                <div class="d-flex gap-3 align-items-start mb-3">
                    <div style="width:32px;height:32px;border-radius:8px;background:#eff6ff;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                        <i class="fa-solid {{ $f[0] }}" style="color:#2563eb;font-size:0.8rem;"></i>
                    </div>
                    <div>
                        <div style="font-size:0.74rem;color:#94a3b8;font-weight:500;">{{ $f[1] }}</div>
                        <div style="font-size:0.88rem;font-weight:600;color:#0f172a;">
                            {{ $f[2]==='pengalaman_tahun' ? $pelamar->{$f[2]}.' tahun' : $pelamar->{$f[2]} }}
                        </div>
                    </div>
                </div>
                @endforeach
            </div>

            <a href="{{ route('pelamar.dashboard') }}" class="btn w-100" style="background:#f1f5f9;color:#475569;border-radius:12px;font-weight:600;padding:12px;">
                <i class="fa-solid fa-arrow-left me-2"></i>Kembali ke Dashboard
            </a>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
