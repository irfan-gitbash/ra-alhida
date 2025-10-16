<!DOCTYPE html>
<html>
<head>
    <title>Data Guru - RA Al-Hida</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header h2 {
            margin: 5px 0;
            font-size: 18px;
            font-weight: normal;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
            font-size: 12px;
        }
        th {
            background-color: #f0f0f0;
            font-weight: bold;
            text-align: center;
        }
        .no {
            text-align: center;
            width: 5%;
        }
        .nama {
            width: 20%;
        }
        .jabatan {
            width: 15%;
            text-align: center;
        }
        .ttl {
            width: 20%;
        }
        .alamat {
            width: 25%;
        }
        .hp {
            width: 10%;
        }
        .pendidikan {
            width: 15%;
        }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        @media print {
            body {
                margin: 0;
            }
            .no-print {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RA AL-HIDA</h1>
        <h2>DATA GURU</h2>
        <p>Tanggal Cetak: {{ date('d/m/Y H:i:s') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th class="no">No</th>
                <th class="nama">Nama Lengkap</th>
                <th class="jabatan">Jabatan</th>
                <th class="ttl">Tempat, Tanggal Lahir</th>
                <th class="alamat">Alamat</th>
                <th class="hp">No HP</th>
                <th class="pendidikan">Pendidikan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($gurus as $index => $guru)
                <tr>
                    <td class="no">{{ $index + 1 }}</td>
                    <td class="nama">{{ $guru->nama_lengkap }}</td>
                    <td class="jabatan">{{ $guru->jabatan }}</td>
                    <td class="ttl">{{ $guru->tempat_tanggal_lahir }}</td>
                    <td class="alamat">{{ $guru->alamat }}</td>
                    <td class="hp">{{ $guru->no_handphone }}</td>
                    <td class="pendidikan">{{ $guru->pendidikan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align: center;">Tidak ada data guru</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Total Guru: {{ $gurus->count() }} orang</p>
        <br><br>
        <p>Kepala Sekolah</p>
        <br><br><br>
        <p>(_____________________)</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>