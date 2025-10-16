<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Kategori Nilai</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 0;
            padding: 20px;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 15px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
            color: #333;
        }
        
        .header h2 {
            margin: 5px 0 0 0;
            font-size: 16px;
            font-weight: normal;
            color: #666;
        }
        
        .info {
            margin-bottom: 20px;
        }
        
        .info p {
            margin: 2px 0;
            font-size: 11px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        
        th, td {
            border: 1px solid #333;
            padding: 8px;
            text-align: left;
            font-size: 11px;
        }
        
        th {
            background-color: #f5f5f5;
            font-weight: bold;
            text-align: center;
        }
        
        .text-center {
            text-align: center;
        }
        
        .text-right {
            text-align: right;
        }
        
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 11px;
        }
        
        .signature {
            margin-top: 50px;
            text-align: right;
        }
        
        .signature-box {
            display: inline-block;
            text-align: center;
            margin-left: 50px;
        }
        
        .signature-line {
            border-bottom: 1px solid #333;
            width: 200px;
            margin: 50px auto 5px auto;
        }
        
        .kode-badge {
            background-color: #007bff;
            color: white;
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RA AL-HIDA</h1>
        <h2>LAPORAN DATA KATEGORI NILAI</h2>
    </div>
    
    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y') }}</p>
        <p><strong>Total Data:</strong> {{ $kategoriNilai->count() }} kategori nilai</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 10%;">No</th>
                <th style="width: 25%;">Kode Kategori</th>
                <th style="width: 65%;">Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kategoriNilai as $index => $kategori)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center">
                        <span class="kode-badge">{{ $kategori->kode_kategori }}</span>
                    </td>
                    <td>{{ $kategori->deskripsi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center" style="padding: 20px; font-style: italic;">
                        Tidak ada data kategori nilai
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($kategoriNilai->count() > 0)
        <div style="margin-top: 20px; font-size: 11px;">
            <h4 style="margin-bottom: 10px;">Ringkasan Statistik:</h4>
            <table style="width: 50%; border: none;">
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Total Kategori Nilai:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $kategoriNilai->count() }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Tanggal Laporan:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ date('d F Y') }}</strong></td>
                </tr>
            </table>
        </div>
    @endif
    
    <div class="signature">
        <div class="signature-box">
            <p>{{ date('d F Y') }}</p>
            <p>Kepala Sekolah</p>
            <div class="signature-line"></div>
            <p><strong>(.............................)</strong></p>
        </div>
    </div>
    
    <div class="footer">
        <p>Dicetak pada: {{ date('d F Y H:i:s') }}</p>
    </div>
</body>
</html>