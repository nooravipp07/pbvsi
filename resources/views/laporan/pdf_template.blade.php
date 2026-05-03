<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Laporan Peserta PBVSI Kab. Bandung</title>
    <style>
        @page {
            margin: 1cm;
            size: a4 landscape;
        }
        body {
            font-family: Arial, sans-serif;
            font-size: 8pt;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #004085;
            padding-bottom: 10px;
        }
        .header h1 {
            margin: 0;
            font-size: 14pt;
            color: #004085;
            text-transform: uppercase;
        }
        .header p {
            margin: 5px 0 0;
            font-size: 9pt;
            color: #666;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            text-align: left;
        }
        th {
            background-color: #0D6EFD;
            color: white;
            font-weight: bold;
            text-align: center;
        }
        .text-center { text-align: center; }
        .text-bold { font-weight: bold; }
        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 8pt;
        }
        .footer-date {
            margin-bottom: 50px;
        }
        .footer-name {
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN DATA PESERTA DIDIK CLUB VOLI</h1>
        <h1>PENGCAB PBVSI KABUPATEN BANDUNG</h1>
        <p>Dicetak pada: {{ date('d/m/Y H:i') }}</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="30">No</th>
                <th>No. Registrasi</th>
                <th>Nama Lengkap</th>
                <th>NISN</th>
                <th>Club</th>
                <th>Kecamatan</th>
                <th>Posisi</th>
                <th>Tgl. Daftar</th>
                <th>Status</th>
                <th>Berlaku s/d</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pesertas as $index => $peserta)
            <tr>
                <td class="text-center">{{ $index + 1 }}</td>
                <td>{{ $peserta->no_registrasi }}</td>
                <td class="text-bold">{{ $peserta->nama_lengkap }}</td>
                <td>{{ $peserta->nisn ?: '-' }}</td>
                <td>{{ $peserta->club->nama_club }}</td>
                <td>{{ $peserta->kecamatan }}</td>
                <td>{{ $peserta->posisi_bermain ?: '-' }}</td>
                <td class="text-center">{{ $peserta->tgl_registrasi->format('d/m/Y') }}</td>
                <td class="text-center">{{ strtoupper($peserta->status) }}</td>
                <td class="text-center">{{ $peserta->tgl_berlaku_sd->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        <div class="footer-date">Bandung, {{ date('d F Y') }}</div>
        <div class="footer-title">{{ config('pbvsi.jabatan_ketua') }}</div>
        <div style="height: 60px;"></div>
        <div class="footer-name">{{ config('pbvsi.nama_ketua_pengcab') ?: '..........................................' }}</div>
    </div>
</body>
</html>
