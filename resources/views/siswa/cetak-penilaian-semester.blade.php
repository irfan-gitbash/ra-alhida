<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penilaian Semester {{ $semester }} - {{ $siswa->nama_lengkap }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 20px;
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
        .student-info {
            margin-bottom: 20px;
            background-color: #f8f9fa;
            padding: 15px;
            border-radius: 5px;
        }
        .student-info table {
            width: 100%;
        }
        .student-info td {
            padding: 3px 0;
        }
        .student-info .label {
            font-weight: bold;
            width: 150px;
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
        }
        .text-center {
            text-align: center;
        }
        .grade-a { color: #28a745; font-weight: bold; }
        .grade-b { color: #007bff; font-weight: bold; }
        .grade-c { color: #ffc107; font-weight: bold; }
        .grade-d { color: #dc3545; font-weight: bold; }
        .footer {
            margin-top: 30px;
            text-align: right;
        }
        .signature {
            margin-top: 50px;
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>RA AL-HIDA</h1>
        <h2>LAPORAN PENILAIAN SEMESTER {{ $semester }}</h2>
        <p>Tahun Akademik: {{ $tahun_akademik }}</p>
    </div>

    <div class="student-info">
        <table>
            <tr>
                <td class="label">Nama Lengkap</td>
                <td>: {{ $siswa->nama_lengkap }}</td>
                <td class="label">NISN</td>
                <td>: {{ $siswa->nisn }}</td>
            </tr>
            <tr>
                <td class="label">Kelas</td>
                <td>: {{ $siswa->kelas->nama_kelas ?? 'Belum ditentukan' }}</td>
                <td class="label">Semester</td>
                <td>: {{ $semester }}</td>
            </tr>
            <tr>
                <td class="label">Tahun Akademik</td>
                <td>: {{ $tahun_akademik }}</td>
                <td class="label">Tanggal Cetak</td>
                <td>: {{ date('d F Y') }}</td>
            </tr>
        </table>
    </div>

    @if($penilaian->count() > 0)
        <table>
            <thead>
                <tr>
                    <th width="10%">No</th>
                    <th width="15%">Tanggal</th>
                    <th width="25%">Mata Pelajaran</th>
                    <th width="15%">Jenis Penilaian</th>
                    <th width="10%">Nilai</th>
                    <th width="8%">Grade</th>
                    <th width="17%">Catatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($penilaian as $index => $item)
                    <tr>
                        <td class="text-center">{{ $index + 1 }}</td>
                        <td>{{ $item->tanggal_penilaian->format('d/m/Y') }}</td>
                        <td>{{ $item->mataPelajaran->nama_mapel ?? 'Mata Pelajaran' }}</td>
                        <td>{{ $item->jenis_penilaian }}</td>
                        <td class="text-center">{{ $item->nilai }}</td>
                        <td class="text-center grade-{{ strtolower($item->grade) }}">{{ $item->grade }}</td>
                        <td>{{ $item->catatan ?? '-' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="margin-top: 20px;">
            <table style="width: 50%; border: none;">
                <tr style="border: none;">
                    <td style="border: none; font-weight: bold;">Statistik Semester {{ $semester }}:</td>
                    <td style="border: none;"></td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none;">Rata-rata Nilai:</td>
                    <td style="border: none; font-weight: bold;">{{ number_format($penilaian->avg('nilai'), 1) }}</td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none;">Nilai Tertinggi:</td>
                    <td style="border: none; font-weight: bold;">{{ $penilaian->max('nilai') }}</td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none;">Nilai Terendah:</td>
                    <td style="border: none; font-weight: bold;">{{ $penilaian->min('nilai') }}</td>
                </tr>
                <tr style="border: none;">
                    <td style="border: none;">Total Penilaian:</td>
                    <td style="border: none; font-weight: bold;">{{ $penilaian->count() }}</td>
                </tr>
            </table>
        </div>
    @else
        <p style="text-align: center; margin-top: 50px; color: #666;">Belum ada data penilaian untuk semester {{ $semester }}.</p>
    @endif

    <div class="signature">
        <p>{{ date('d F Y') }}</p>
        <br><br><br>
        <p>_________________________</p>
        <p>Kepala Sekolah</p>
    </div>
</body>
</html>