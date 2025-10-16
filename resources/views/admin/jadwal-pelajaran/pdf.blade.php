<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Jadwal Pelajaran - RA Al-Hida</title>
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
            padding-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 18px;
            color: #333;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 16px;
            color: #666;
        }
        .header p {
            margin: 5px 0;
            color: #888;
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
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        .text-center {
            text-align: center;
        }
        .badge {
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 10px;
            font-weight: bold;
        }
        .badge-success {
            background-color: #28a745;
            color: white;
        }
        .badge-secondary {
            background-color: #6c757d;
            color: white;
        }
        .footer {
            margin-top: 30px;
            text-align: center;
            font-size: 10px;
            color: #666;
        }
        .signature {
            margin-top: 50px;
            text-align: right;
        }
        .signature p {
            margin: 5px 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RAUDHATUL ATHFAL AL-HIDA</h1>
        <h2>JADWAL PELAJARAN</h2>
        <p>Tahun Ajaran {{ date('Y') }}/{{ date('Y')+1 }}</p>
        <p>Dicetak pada: {{ date('d F Y') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="10%">Hari</th>
                <th width="12%">Tanggal</th>
                <th width="12%">Waktu</th>
                <th width="20%">Guru</th>
                <th width="15%">Kelas</th>
                <th width="18%">Mata Pelajaran</th>
                <th width="8%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($jadwalPelajaran as $index => $jadwal)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $jadwal->hari_indonesia }}</td>
                <td class="text-center">{{ $jadwal->tanggal->format('d/m/Y') }}</td>
                <td class="text-center">{{ $jadwal->waktuMengajar->waktu }}</td>
                <td>{{ $jadwal->guru->nama_lengkap }}</td>
                <td>{{ $jadwal->kelas->nama_kelas }}</td>
                <td>{{ $jadwal->mataPelajaran->nama_mapel }}</td>
                <td class="text-center">
                    <span class="badge badge-{{ $jadwal->status == 'aktif' ? 'success' : 'secondary' }}">
                        {{ ucfirst($jadwal->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada data jadwal pelajaran</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total Data: {{ count($jadwalPelajaran) }} jadwal pelajaran</p>
    </div>

    <div class="signature">
        <p>{{ date('d F Y') }}</p>
        <p>Kepala Sekolah</p>
        <br><br><br>
        <p>(_________________________)</p>
    </div>
</body>
</html>