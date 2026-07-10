<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            size: 85.6mm 54mm;
            margin: 0;
        }
        
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: #f0f0f0;
        }
        
        .id-card {
            width: 54mm;
            height: 85.6mm;
            background: linear-gradient(180deg, #0f172a 0%, #1e3a8a 20%, #1e40af 50%, #3b82f6 80%, #06b6d4 100%);
            position: relative;
            overflow: hidden;
            border-radius: 3mm;
            border: 0.5mm solid #1e40af;
        }
        
        .id-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 40%;
            background: linear-gradient(135deg, rgba(255,255,255,0.15) 0%, transparent 60%);
            border-radius: 2.5mm 2.5mm 0 0;
        }
        
        .id-card::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 25%;
            background: linear-gradient(180deg, transparent 0%, rgba(0,0,0,0.2) 100%);
            border-radius: 0 0 2.5mm 2.5mm;
        }
        
        .id-card-header {
            position: absolute;
            top: 4%;
            left: 0;
            right: 0;
            text-align: center;
            z-index: 2;
        }
        
        .id-card-logo {
            font-size: 7mm;
            margin-bottom: 1mm;
        }
        
        .id-card-company {
            font-size: 2.5mm;
            font-weight: 700;
            letter-spacing: 0.5mm;
            text-transform: uppercase;
            color: white;
        }
        
        .id-card-photo {
            position: absolute;
            top: 18%;
            left: 50%;
            transform: translateX(-50%);
            width: 62%;
            height: 32%;
            border-radius: 2mm;
            overflow: hidden;
            background: white;
            border: 0.5mm solid rgba(255,255,255,0.9);
            z-index: 3;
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
            font-size: 10mm;
            font-weight: 700;
            color: #1e40af;
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
        }
        
        .id-card-body {
            position: absolute;
            top: 54%;
            left: 8%;
            right: 8%;
            background: rgba(255,255,255,0.98);
            border-radius: 2mm;
            padding: 2mm;
            z-index: 3;
        }
        
        .id-card-name {
            font-size: 3.5mm;
            font-weight: 700;
            color: #0f172a;
            margin-bottom: 1mm;
            line-height: 1.2;
            text-align: center;
        }
        
        .id-card-nip {
            font-size: 2.5mm;
            color: #475569;
            font-family: 'Courier New', monospace;
            letter-spacing: 0.2mm;
            margin-bottom: 1.5mm;
            text-align: center;
            background: #f1f5f9;
            padding: 0.5mm 1mm;
            border-radius: 1mm;
            font-weight: 600;
        }
        
        .id-card-divider {
            height: 0.2mm;
            background: linear-gradient(90deg, transparent, #e2e8f0, transparent);
            margin: 1.5mm 0;
        }
        
        .id-card-info-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1mm;
            font-size: 2mm;
        }
        
        .id-card-label {
            color: #64748b;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1mm;
        }
        
        .id-card-value {
            color: #0f172a;
            font-weight: 600;
            text-align: right;
        }
        
        .id-card-footer {
            position: absolute;
            bottom: 6%;
            left: 8%;
            right: 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 3;
        }
        
        .id-card-id {
            font-size: 2.5mm;
            color: white;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            background: rgba(0,0,0,0.4);
            padding: 0.5mm 1.5mm;
            border-radius: 1mm;
        }
        
        .id-card-valid {
            font-size: 2mm;
            color: rgba(255,255,255,0.95);
            text-transform: uppercase;
            letter-spacing: 0.2mm;
            font-weight: 600;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    @foreach($karyawan as $index => $k)
    <div class="id-card">
        <!-- Header -->
        <div class="id-card-header">
            <div class="id-card-logo">🏢</div>
            <div class="id-card-company">HRIS SYSTEM</div>
        </div>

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
            
            <div class="id-card-divider"></div>
            
            <div class="id-card-info-row">
                <span class="id-card-label">Departemen</span>
                <span class="id-card-value">{{ $k->departemen?->nama_departemen ?? '-' }}</span>
            </div>
            <div class="id-card-info-row">
                <span class="id-card-label">Jabatan</span>
                <span class="id-card-value">{{ $k->jabatan?->nama_jabatan ?? '-' }}</span>
            </div>
        </div>

        <!-- Footer -->
        <div class="id-card-footer">
            <div class="id-card-id">ID: {{ str_pad($k->id, 5, '0', STR_PAD_LEFT) }}</div>
            <div class="id-card-valid">VALID</div>
        </div>
    </div>
    
    @if($index < $karyawan->count() - 1)
    <div class="page-break"></div>
    @endif
    @endforeach
</body>
</html>
