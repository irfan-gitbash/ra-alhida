<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Slip Gaji - {{ $penggajian->guru->nama_lengkap }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            color: #333;
        }
        .header h2 {
            margin: 5px 0;
            color: #666;
        }
        .info-section {
            margin-bottom: 20px;
        }
        .info-row {
            display: flex;
            margin-bottom: 10px;
        }
        .info-label {
            width: 150px;
            font-weight: bold;
        }
        .info-value {
            flex: 1;
        }
        .gaji-section {
            margin-top: 30px;
            border: 1px solid #333;
            padding: 20px;
        }
        .gaji-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 5px 0;
        }
        .gaji-total {
            border-top: 2px solid #333;
            margin-top: 10px;
            padding-top: 10px;
            font-weight: bold;
            font-size: 18px;
        }
        .footer {
            margin-top: 50px;
            text-align: right;
        }
        .signature {
            margin-top: 80px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RA AL-HIDA</h1>
        <h2>SLIP GAJI GURU</h2>
        <p>Periode: {{ $penggajian->formatted_periode }}</p>
    </div>
    
    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Nama Lengkap</div>
            <div class="info-value">: {{ $penggajian->guru->nama_lengkap }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Jabatan</div>
            <div class="info-value">: {{ $penggajian->guru->jabatan }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Periode</div>
            <div class="info-value">: {{ $penggajian->formatted_periode }}</div>
        </div>
        <div class="info-row">
            <div class="info-label">Status</div>
            <div class="info-value">: {{ ucfirst($penggajian->status) }}</div>
        </div>
        @if($penggajian->tanggal_bayar)
        <div class="info-row">
            <div class="info-label">Tanggal Bayar</div>
            <div class="info-value">: {{ $penggajian->tanggal_bayar->format('d F Y') }}</div>
        </div>
        @endif
    </div>
    
    <div class="gaji-section">
        <h3 style="margin-top: 0;">RINCIAN GAJI</h3>
        
        <div class="gaji-row">
            <span>Gaji Pokok</span>
            <span>{{ $penggajian->formatted_gaji }}</span>
        </div>
        
        <div class="gaji-row gaji-total">
            <span>TOTAL GAJI</span>
            <span>{{ $penggajian->formatted_gaji }}</span>
        </div>
    </div>
    
    @if($penggajian->keterangan)
    <div class="info-section">
        <div class="info-row">
            <div class="info-label">Keterangan</div>
            <div class="info-value">: {{ $penggajian->keterangan }}</div>
        </div>
    </div>
    @endif
    
    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d F Y H:i') }}</p>
        
        <div class="signature">
            <p>Mengetahui,</p>
            <br><br><br>
            <p><strong>Kepala Sekolah</strong></p>
        </div>
    </div>
</body>
</html>