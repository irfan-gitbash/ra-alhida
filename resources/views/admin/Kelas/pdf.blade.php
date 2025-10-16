<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Kelas</title>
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
        
        .status-badge {
            padding: 2px 6px;
            border-radius: 3px;
            font-weight: bold;
            color: white;
            font-size: 9px;
        }
        
        .status-aktif { background-color: #28a745; }
        .status-nonaktif { background-color: #6c757d; }
        
        .mata-pelajaran-list {
            font-size: 9px;
            line-height: 1.2;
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
    </style>
</head>
<body>
    <div class="header">
        <h1>RA AL-HIDA</h1>
        <h2>LAPORAN DATA KELAS</h2>
    </div>
    
    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ date('d F Y') }}</p>
        <p><strong>Total Data:</strong> {{ $kelas->count() }} kelas</p>
        <p><strong>Kelas Aktif:</strong> {{ $kelas->where('status', 'aktif')->count() }} kelas</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 12%;">Kode Kelas</th>
                <th style="width: 18%;">Nama Kelas</th>
                <th style="width: 20%;">Wali Kelas</th>
                <th style="width: 8%;">Jml Siswa</th>
                <th style="width: 8%;">Jml Mapel</th>
                <th style="width: 22%;">Mata Pelajaran</th>
                <th style="width: 7%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kelas as $index => $k)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td class="text-center"><strong>{{ $k->kode_kelas }}</strong></td>
                    <td>{{ $k->nama_kelas }}</td>
                    <td>{{ $k->waliKelas ? $k->waliKelas->nama_lengkap : '-' }}</td>
                    <td class="text-center">{{ $k->siswa->count() }}</td>
                    <td class="text-center">{{ $k->jumlah_pelajaran ?? 0 }}</td>
                    <td>
                        <div class="mata-pelajaran-list">
                            @if($k->mataPelajaran->count() > 0)
                                @foreach($k->mataPelajaran->take(3) as $mp)
                                    • {{ $mp->nama_mapel }}<br>
                                @endforeach
                                @if($k->mataPelajaran->count() > 3)
                                    <em>+{{ $k->mataPelajaran->count() - 3 }} lainnya</em>
                                @endif
                            @else
                                -
                            @endif
                        </div>
                    </td>
                    <td class="text-center">
                        <span class="status-badge status-{{ $k->status }}">
                            {{ ucfirst($k->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="text-center" style="padding: 20px; font-style: italic;">
                        Tidak ada data kelas
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
    
    @if($kelas->count() > 0)
        <div style="margin-top: 20px; font-size: 11px;">
            <h4 style="margin-bottom: 10px;">Ringkasan Statistik:</h4>
            <table style="width: 60%; border: none;">
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Total Kelas:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $kelas->count() }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Kelas Aktif:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $kelas->where('status', 'aktif')->count() }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Total Siswa:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $kelas->sum(function($k) { return $k->siswa->count(); }) }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Rata-rata Siswa per Kelas:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $kelas->count() > 0 ? number_format($kelas->sum(function($k) { return $k->siswa->count(); }) / $kelas->count(), 1) : 0 }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Kelas dengan Wali Kelas:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $kelas->whereNotNull('wali_kelas_id')->count() }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Total Mata Pelajaran Diajarkan:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $kelas->sum('jumlah_pelajaran') }}</strong></td>
                </tr>
            </table>
        </div>
        
        @if($kelas->where('keterangan', '!=', null)->count() > 0)
            <div style="margin-top: 20px; font-size: 11px;">
                <h4 style="margin-bottom: 10px;">Keterangan Kelas:</h4>
                <table style="width: 100%; border: none;">
                    @foreach($kelas->where('keterangan', '!=', null) as $k)
                        <tr style="border: none;">
                            <td style="border: none; padding: 2px 0; width: 20%;"><strong>{{ $k->kode_kelas }}:</strong></td>
                            <td style="border: none; padding: 2px 0;">{{ $k->keterangan }}</td>
                        </tr>
                    @endforeach
                </table>
            </div>
        @endif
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