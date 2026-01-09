<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Hasil Seleksi Beasiswa</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 12pt;
            line-height: 1.5;
            padding: 20mm;
        }
        .header {
            text-align: center;
            border-bottom: 3px double #000;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header h1 {
            font-size: 16pt;
            margin-bottom: 5px;
        }
        .header h2 {
            font-size: 14pt;
            margin-bottom: 5px;
        }
        .header p {
            font-size: 10pt;
        }
        .info {
            margin-bottom: 20px;
        }
        .info table {
            width: auto;
        }
        .info td {
            padding: 2px 10px 2px 0;
        }
        .main-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .main-table th,
        .main-table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        .main-table th {
            background-color: #f0f0f0;
            font-weight: bold;
        }
        .main-table .left {
            text-align: left;
        }
        .status-lolos {
            font-weight: bold;
            color: #155724;
        }
        .status-tidak {
            color: #721c24;
        }
        .footer {
            margin-top: 40px;
            text-align: right;
        }
        .footer .signature {
            margin-top: 60px;
        }
        @media print {
            body {
                padding: 10mm;
            }
            @page {
                size: A4;
                margin: 10mm;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>SMK TEKNOLOGI</h1>
        <h2>LAPORAN HASIL SELEKSI BEASISWA</h2>
        <p>Metode Simple Additive Weighting (SAW)</p>
    </div>

    <div class="info">
        <table>
            <tr>
                <td>Tanggal Cetak</td>
                <td>:</td>
                <td>{{ now()->format('d F Y') }}</td>
            </tr>
            <tr>
                <td>Total Peserta</td>
                <td>:</td>
                <td>{{ count($ranking) }} Siswa</td>
            </tr>
            <tr>
                <td>Kuota Penerima</td>
                <td>:</td>
                <td>{{ $kuota }} Siswa</td>
            </tr>
        </table>
    </div>

    <table class="main-table">
        <thead>
            <tr>
                <th style="width: 5%">Rank</th>
                <th style="width: 15%">NISN</th>
                <th style="width: 25%">Nama Siswa</th>
                <th style="width: 10%">Kelas</th>
                <th style="width: 20%">Jurusan</th>
                <th style="width: 10%">Nilai</th>
                <th style="width: 15%">Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($ranking as $r)
                <tr>
                    <td>{{ $r['rank'] }}</td>
                    <td>{{ $r['siswa']->nisn }}</td>
                    <td class="left">{{ $r['siswa']->nama }}</td>
                    <td>{{ $r['siswa']->kelas }}</td>
                    <td class="left">{{ $r['siswa']->jurusan }}</td>
                    <td>{{ number_format($r['nilai'], 4) }}</td>
                    <td class="{{ $r['status'] === 'Lolos' ? 'status-lolos' : 'status-tidak' }}">
                        {{ $r['status'] }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <p>Disetujui oleh,</p>
        <p>Kepala Sekolah</p>
        <p class="signature">_______________________</p>
        <p>NIP. _______________</p>
    </div>

    <script>
        window.onload = function() {
            window.print();
        }
    </script>
</body>
</html>
