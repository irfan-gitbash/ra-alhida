<!DOCTYPE html>
<html>
<head>
    <title>Kwitansi Pembayaran</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; }
        .header { text-align: center; margin-bottom: 30px; }
        .content { margin: 20px 0; }
        .row { display: flex; margin: 10px 0; }
        .label { width: 150px; font-weight: bold; }
        .value { flex: 1; }
        .amount { font-size: 18px; font-weight: bold; color: #2c5aa0; }
        .footer { margin-top: 50px; text-align: right; }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()" class="btn btn-primary">Print</button>
        <button onclick="window.close()" class="btn btn-secondary">Tutup</button>
    </div>
    
    <div class="header">
        <h2>KWITANSI PEMBAYARAN</h2>
        <p>RA AL-HIDA</p>
    </div>
    
    <div class="content">
        <div class="row">
            <div class="label">Nama Siswa:</div>
            <div class="value">{{ $tagihan->siswa->nama_lengkap }}</div>
        </div>
        <div class="row">
            <div class="label">Kelas:</div>
            <div class="value">{{ $tagihan->siswa->kelas->nama_kelas ?? '-' }}</div>
        </div>
        <div class="row">
            <div class="label">Jenis Pembayaran:</div>
            <div class="value">{{ $tagihan->jenis_pembayaran }}</div>
        </div>
        <div class="row">
            <div class="label">Periode:</div>
            <div class="value">{{ $tagihan->periode }}</div>
        </div>
        <div class="row">
            <div class="label">Jumlah:</div>
            <div class="value amount">Rp {{ number_format($tagihan->jumlah, 0, ',', '.') }}</div>
        </div>
        <div class="row">
            <div class="label">Tanggal Bayar:</div>
            <div class="value">{{ $tagihan->tanggal_pembayaran->format('d/m/Y') }}</div>
        </div>
        <div class="row">
            <div class="label">Metode:</div>
            <div class="value">{{ ucfirst($tagihan->metode_pembayaran) }}</div>
        </div>
    </div>
    
    <div class="footer">
        <p>{{ now()->format('d/m/Y') }}</p>
        <br><br>
        <p>(_________________)</p>
        <p>Petugas Keuangan</p>
    </div>
</body>
</html>