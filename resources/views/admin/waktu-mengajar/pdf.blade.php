<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Waktu Mengajar - RA AL-HIDA</title>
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
        
        .text-right {
            text-align: right;
        }
        
        .summary {
            margin-top: 30px;
            padding: 15px;
            background-color: #f8f9fa;
            border-radius: 5px;
        }
        
        .summary h4 {
            margin: 0 0 10px 0;
            font-size: 14px;
            color: #333;
        }
        
        .summary table {
            margin-top: 10px;
            border: none;
        }
        
        .summary td {
            border: none;
            padding: 2px 0;
            font-size: 11px;
        }
        
        .signature {
            margin-top: 50px;
            text-align: right;
        }
        
        .signature-box {
            display: inline-block;
            text-align: center;
            min-width: 200px;
        }
        
        .signature-line {
            border-bottom: 1px solid #333;
            margin: 50px 0 10px 0;
        }
        
        .footer {
            position: fixed;
            bottom: 20px;
            left: 20px;
            right: 20px;
            text-align: center;
            font-size: 10px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
        
        .page-break {
            page-break-after: always;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RA AL-HIDA</h1>
        <h2>Data Waktu Mengajar</h2>
        <p>Laporan Data Waktu Pelajaran</p>
        <p>Dicetak pada: {{ date('d F Y') }}</p>
    </div>

    <div class="content">
        <table>
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th width="20%">Jam Ke</th>
                    <th width="35%">Waktu Mulai</th>
                    <th width="35%">Waktu Selesai</th>
                </tr>
            </thead>
            <tbody>
                @forelse($waktuMengajar as $index => $waktu)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td class="text-center">{{ $waktu->jam_ke }}</td>
                        <td class="text-center">{{ $waktu->waktu_mulai->format('H:i') }}</td>
                        <td class="text-center">{{ $waktu->waktu_selesai->format('H:i') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data waktu mengajar</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($waktuMengajar->count() > 0)
        <div class="summary">
            <h4>Ringkasan Data</h4>
            <table style="width: 100%;">
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0; width: 30%;">Total Jam Pelajaran:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $waktuMengajar->count() }} Jam</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Jam Pelajaran Pertama:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $waktuMengajar->first()->waktu_mulai->format('H:i') }}</strong></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none; padding: 2px 0;">Jam Pelajaran Terakhir:</td>
                    <td style="border: none; padding: 2px 0;"><strong>{{ $waktuMengajar->last()->waktu_selesai->format('H:i') }}</strong></td>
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
        <p>Dokumen ini digenerate secara otomatis pada {{ date('d F Y, H:i:s') }} WIB</p>
    </div>
</body>
</html>