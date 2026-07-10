<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <style>
        @page {
            size: 54mm 85.6mm;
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
            background: url('{{ asset('images/id-card.png') }}') no-repeat center center;
            background-size: cover;
            position: relative;
            overflow: hidden;
            border-radius: 3mm;
        }
        
        .id-card-photo {
            position: absolute;
            top: 22%;
            left: 50%;
            transform: translateX(-50%);
            width: 50%;
            height: 38%;
            border-radius: 1.5mm;
            overflow: hidden;
            background: #f1f5f9;
            border: 0.5mm solid rgba(255,255,255,0.6);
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
            font-size: 4.5mm;
            font-weight: 800;
            color: white;
            margin-bottom: 1.5mm;
            line-height: 1.2;
            text-shadow: 0 0.5mm 1mm rgba(0,0,0,0.5);
        }
        
        .id-card-nip {
            font-size: 3.5mm;
            color: white;
            font-family: 'Courier New', monospace;
            font-weight: 700;
            letter-spacing: 0.2mm;
            margin-bottom: 2mm;
            text-shadow: 0 0.3mm 0.8mm rgba(0,0,0,0.5);
        }
        
        .id-card-info-row {
            margin-bottom: 1.5mm;
            font-size: 2mm;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .id-card-label {
            color: #64748b;
            font-weight: 500;
            text-transform: uppercase;
            letter-spacing: 0.1mm;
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
            font-size: 2mm;
            color: #475569;
            font-weight: 600;
            font-family: 'Courier New', monospace;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    @foreach($karyawan as $index => $k)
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
    
    @if($index < $karyawan->count() - 1)
    <div class="page-break"></div>
    @endif
    @endforeach
</body>
</html>
