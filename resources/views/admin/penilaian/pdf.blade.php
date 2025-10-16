<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Penilaian</title>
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
            padding: 6px 8px;
            text-align: left;
            font-size: 10px;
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
        
        .grade {
            font-weight: bold;
            padding: 2px 6px;
            border-radius: 3px;
            color: white;
        }
        
        .grade-a { background-color: #28a745; }
        .grade-b { background-color: #17a2b8; }
        .grade-c { background-color: #ffc107; color: #333; }
        .grade-d { background-color: #fd7e14; }
        .grade-e { background-color: #dc3545; }
        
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
    </style>
</head>
<body>
    <div class="header">
        <h1>RA AL-HIDA</h1>
        <h2>LAPORAN DATA PENILAIAN SISWA</h2>
    </div>
    
    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y') }}</p>
        <p><strong>Total Data:</strong> {{ $penilaian->count() }} penilaian</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 25%;">Nama Siswa</th>
                <th style="width: 20%;">Mata Pelajaran</th>
                <th style="width: 15%;">Kategori</th>
                <th style="width: 10%;">Nilai</th>
                <th style="width: 8%;">Grade</th>
                <th style="width: 12%;">Tanggal</th>
                <th style="width: 5%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penilaian as $index => $p)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $p->siswa->nama_lengkap ?? '-' }}</td>
                    <td>{{ $p->mataPelajaran->nama_mapel ?? '-' }}</td>
                    <td class="text-center">{{ $p->jenis_penilaian }}</td>
                    <td class="text-center">{{ number_format($p->nilai, 1) }}</td>
                    <td class="text-center">
                        <span class="grade grade-{{ strtolower($p->grade) }}">{{ $p->grade }}</span>
                    </td>
                    <td class="text-center">{{ $p->tanggal_penilaian ? $p->tanggal_penilaian->format('d/m/Y') : '-' }}</td>
                    <td class="text-center">
                        @if($p->nilai >= 75)
                            <span style="color: green; font-weight: bold;">Lulus</span>
                        @else
                            <span style="color: red; font-weight: bold;">Belum Lulus</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; font-style: italic;">
                        Tidak ada data penilaian
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($penilaian->count() > 0)
        <div style="margin-top: 20px; font-size: 11px;">
            <h4 style="margin-bottom: 10px;">Ringkasan Statistik:</h4>
            <table style="width: 50%; border: none;">
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Total Penilaian:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $penilaian->count() }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Rata-rata Nilai:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ number_format($penilaian->avg('nilai'), 1) }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Nilai Tertinggi:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ number_format($penilaian->max('nilai'), 1) }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Nilai Terendah:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ number_format($penilaian->min('nilai'), 1) }}</strong></td>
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