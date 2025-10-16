<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Tahun Akademik - RA AL-HIDA</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            font-size: 12px;
            line-height: 1.4;
        }
        
        .header {
            text-align: center;
            margin-bottom: 30px;
            border-bottom: 2px solid #333;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 24px;
            color: #333;
            font-weight: bold;
        }
        
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
            color: #666;
            font-weight: normal;
        }
        
        .header p {
            margin: 5px 0;
            font-size: 12px;
            color: #888;
        }
        
        .content {
            margin-top: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
            vertical-align: middle;
        }
        
        th {
            background-color: #f8f9fa;
            font-weight: bold;
            text-align: center;
            color: #333;
        }
        
        td {
            font-size: 11px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
            color: white;
        }
        
        .badge-success {
            background-color: #28a745;
        }
        
        .badge-secondary {
            background-color: #6c757d;
        }
        
        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 15px;
        }
        
        .info-box {
            background-color: #f8f9fa;
            border: 1px solid #dee2e6;
            border-radius: 5px;
            padding: 15px;
            margin-bottom: 20px;
        }
        
        .info-box h3 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #333;
        }
        
        .info-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 5px;
        }
        
        .no-data {
            text-align: center;
            padding: 20px;
            color: #666;
            font-style: italic;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RA AL-HIDA</h1>
        <h2>LAPORAN DATA TAHUN AKADEMIK</h2>
        <p>Dicetak pada: {{ date('d F Y, H:i:s') }} WIB</p>
    </div>

    <div class="content">
        <div class="info-box">
            <h3>Informasi Laporan</h3>
            <div class="info-row">
                <span><strong>Total Data:</strong></span>
                <span>{{ $tahunAkademik->count() }} tahun akademik</span>
            </div>
            <div class="info-row">
                <span><strong>Status Aktif:</strong></span>
                <span>{{ $tahunAkademik->where('status', 'aktif')->count() }} tahun akademik</span>
            </div>
            <div class="info-row">
                <span><strong>Status Tidak Aktif:</strong></span>
                <span>{{ $tahunAkademik->where('status', 'tidak_aktif')->count() }} tahun akademik</span>
            </div>
        </div>

        @if($tahunAkademik->count() > 0)
            <table>
                <thead>
                    <tr>
                        <th width="8%">No</th>
                        <th width="25%">Tahun Akademik</th>
                        <th width="20%">Tanggal Mulai</th>
                        <th width="20%">Tanggal Selesai</th>
                        <th width="15%">Status</th>
                        <th width="12%">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($tahunAkademik as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td><strong>{{ $item->tahun }}</strong></td>
                        <td class="text-center">
                            {{ $item->tanggal_mulai ? \Carbon\Carbon::parse($item->tanggal_mulai)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="text-center">
                            {{ $item->tanggal_selesai ? \Carbon\Carbon::parse($item->tanggal_selesai)->format('d/m/Y') : '-' }}
                        </td>
                        <td class="text-center">
                            @if($item->status === 'aktif')
                                <span class="badge badge-success">AKTIF</span>
                            @else
                                <span class="badge badge-secondary">TIDAK AKTIF</span>
                            @endif
                        </td>
                        <td>{{ $item->keterangan ?? '-' }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        @else
            <div class="no-data">
                <p>Tidak ada data tahun akademik yang tersedia.</p>
            </div>
        @endif
    </div>

    <div class="footer">
        <p><strong>RA AL-HIDA</strong></p>
        <p>Sistem Informasi Manajemen Sekolah</p>
        <p>Dokumen ini digenerate secara otomatis pada {{ date('d F Y, H:i:s') }} WIB</p>
    </div>
</body>
</html>