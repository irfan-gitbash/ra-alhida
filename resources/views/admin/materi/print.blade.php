<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Data Materi</title>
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
            border-bottom: 2px solid #000;
            padding-bottom: 20px;
        }
        
        .header h1 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            font-weight: normal;
        }
        
        .info {
            margin-bottom: 20px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            vertical-align: top;
        }
        
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        
        .text-center {
            text-align: center;
        }
        
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        
        .signature {
            margin-top: 50px;
        }
        
        @media print {
            body {
                margin: 0;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RA AL-HIDA</h1>
        <h2>LAPORAN DATA MATERI PEMBELAJARAN</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <div class="info">
        <p><strong>Total Materi:</strong> {{ count($materi) }} materi</p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 5%;">No</th>
                <th style="width: 20%;">Judul Materi</th>
                <th style="width: 15%;">Mata Pelajaran</th>
                <th style="width: 15%;">Guru</th>
                <th style="width: 10%;">Kelas</th>
                <th style="width: 15%;">File Tersedia</th>
                <th style="width: 10%;">Tanggal</th>
                <th style="width: 10%;">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($materi as $index => $item)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>
                    <strong>{{ $item->judul_materi }}</strong>
                    @if($item->deskripsi)
                        <br><small>{{ Str::limit($item->deskripsi, 100) }}</small>
                    @endif
                </td>
                <td>{{ $item->mataPelajaran->nama_mapel ?? '-' }}</td>
                <td>{{ $item->guru->nama_lengkap ?? '-' }}</td>
                <td>{{ $item->kelas->nama_kelas ?? '-' }}</td>
                <td>
                    @php
                        $files = [];
                        if($item->file_pdf) $files[] = 'PDF';
                        if($item->gambar) $files[] = 'Gambar';
                        if($item->youtube_url) $files[] = 'YouTube';
                    @endphp
                    {{ implode(', ', $files) ?: '-' }}
                </td>
                <td class="text-center">{{ $item->tanggal_dibuat->format('d/m/Y') }}</td>
                <td class="text-center">{{ ucfirst($item->status) }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="signature">
            <p>Kepala Sekolah</p>
            <br><br><br>
            <p>_________________________</p>
        </div>
    </div>
</body>
</html>