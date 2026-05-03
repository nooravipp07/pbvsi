<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page { margin: 0; size: 85.6mm 54mm; }
        html, body { margin: 0; padding: 0; font-family: Arial, sans-serif; }
        .page-break { page-break-after: always; }

        .card {
            position: relative;
            width: 85.6mm;
            height: 54mm;
            overflow: hidden;
        }

        .bg {
            position: absolute;
            top: 0;
            left: 0;
            width: 85.6mm;
            height: 54mm;
            z-index: 0;
        }

        .layer {
            position: absolute;
            top: 0;
            left: 0;
            width: 85.6mm;
            height: 54mm;
            z-index: 1;
        }

        .logo-kta {
            position: absolute;
            left: 4.5mm;
            top: 3.8mm;
            width: 9mm;
            height: 9mm;
            object-fit: contain;
        }

        .logo-line {
            position: absolute;
            left: 4.5mm;
            top: 13.8mm;
            width: 76.6mm;
            height: 0.4mm;
            background: #0b4ea2;
            opacity: 0.9;
        }

        /* FRONT overlays (roughly aligned to the sample design) */
        .foto {
            position: absolute;
            left: 6.5mm;
            top: 16.5mm;
            width: 20mm;
            height: 22mm;
            object-fit: cover;
            border-radius: 1mm;
        }

        .title-kta {
            position: absolute;
            left: 0;
            top: 12.3mm;
            width: 85.6mm;
            text-align: center;
            font-weight: 800;
            font-size: 2.8mm;
            color: #1b4da6;
            letter-spacing: 0.2mm;
        }

        .qr {
            position: absolute;
            left: 10.5mm;
            top: 40.3mm;
            width: 9mm;
            height: 9mm;
            background: #ffffff;
            border: 0.7mm solid #ffffff;
            border-radius: 1mm;
            box-sizing: content-box;
        }

        .scan-me {
            position: absolute;
            left: 6.5mm;
            top: 50.5mm;
            width: 20mm;
            text-align: center;
            font-size: 1.8mm;
            font-weight: 700;
            color: #1d2d35;
        }

        .field-label {
            position: absolute;
            left: 31.8mm;
            width: 19mm;
            font-size: 2.0mm;
            font-weight: 700;
            color: #1d2d35;
            line-height: 1.1;
        }

        .dots {
            position: absolute;
            left: 50.8mm;
            width: 3mm;
            font-size: 2.0mm;
            font-weight: 700;
            color: #1d2d35;
            text-align: center;
            line-height: 1.1;
        }

        .field-value {
            position: absolute;
            left: 53.8mm;
            width: 28mm;
            font-size: 2.0mm;
            font-weight: 700;
            color: #1d2d35;
            line-height: 1.1;
            white-space: nowrap;
            overflow: hidden;
        }

        .value-strong {
            font-size: 2.25mm;
            text-transform: uppercase;
        }

        .issuer-block {
            position: absolute;
            left: 4.5mm;
            bottom: 3.2mm;
            width: 30mm;
            text-align: left;
            font-size: 1.75mm;
            font-weight: 800;
            color: #1d2d35;
            line-height: 1.2;
            text-transform: uppercase;
        }

        .issuer-name {
            font-size: 1.85mm;
            font-weight: 900;
            margin-top: 0.3mm;
            display: block;
        }

        .cap {
            position: absolute;
            right: 16.5mm;
            top: 40.2mm;
            width: 9.5mm;
            height: 9.5mm;
            object-fit: contain;
            opacity: 0.95;
        }

        .ttd {
            position: absolute;
            right: 2.5mm;
            top: 39.2mm;
            width: 16mm;
            height: 10mm;
            object-fit: contain;
            opacity: 0.95;
        }

        .sign-name {
            position: absolute;
            right: 2.5mm;
            top: 48.2mm;
            width: 24mm;
            text-align: right;
            font-size: 1.9mm;
            font-weight: 700;
            color: #1d2d35;
            white-space: nowrap;
            overflow: hidden;
        }

        /* BACK content (ketentuan already baked into image; keep minimal overlay if needed) */
    </style>
</head>
<body>
    @foreach($data as $item)
        @php
            $peserta = $item['peserta'];
            $club = $peserta->club;
            $ttl = trim(($peserta->tempat_lahir ?? '-') . ', ' . optional($peserta->tgl_lahir)->locale('id')->translatedFormat('j F Y'));
            $alamatLine = trim(($peserta->alamat_lengkap ?? '-') . ' - ' . ($peserta->kecamatan ?? '-') . ' ' . ($peserta->kabupaten_kota ?? ''));
            $bgDepan = !empty($settings['kta_bg_depan'])
                ? storage_path('app/public/' . $settings['kta_bg_depan'])
                : public_path('assets/kta/kta-depan.png');
            $bgBelakang = !empty($settings['kta_bg_belakang'])
                ? storage_path('app/public/' . $settings['kta_bg_belakang'])
                : public_path('assets/kta/kta-belakang.png');
        @endphp

        <!-- FRONT -->
        <div class="card">
            <img class="bg" src="{{ $bgDepan }}" alt="KTA Depan">

            <div class="layer">
                @if(!empty($settings['logo_pengcab']))
                    <img class="logo-kta" src="{{ storage_path('app/public/' . $settings['logo_pengcab']) }}" alt="Logo">
                    <div class="logo-line"></div>
                @endif

                <div class="title-kta">KARTU TANDA ANGGOTA</div>
                @if(!empty($peserta->foto_path))
                    <img class="foto" src="{{ storage_path('app/public/' . $peserta->foto_path) }}" alt="Foto">
                @endif

                <div class="qr" aria-label="QR" style="padding:0.3mm; box-sizing:border-box;">
                    <img src="data:image/svg+xml;base64,{{ $item['qrImage'] }}" style="width:100%;height:100%;display:block;" alt="QR">
                </div>
                <div class="scan-me">Scan Me</div>

                <div class="field-label" style="top: 15.2mm;">No Anggota</div>
                <div class="dots" style="top: 15.2mm;">:</div>
                <div class="field-value" style="top: 15.2mm;">{{ $peserta->no_registrasi }}</div>

                <div class="field-label" style="top: 18.3mm;">Asal Club</div>
                <div class="dots" style="top: 18.3mm;">:</div>
                <div class="field-value" style="top: 18.3mm;">{{ $club->nama_singkat ?: $club->nama_club }}</div>

                <div class="field-label" style="top: 21.4mm;">Nama siswa</div>
                <div class="dots" style="top: 21.4mm;">:</div>
                <div class="field-value value-strong" style="top: 21.4mm;">{{ $peserta->nama_lengkap }}</div>

                <div class="field-label" style="top: 24.6mm;">NIK</div>
                <div class="dots" style="top: 24.6mm;">:</div>
                <div class="field-value" style="top: 24.6mm;">{{ $peserta->nik }}</div>

                <div class="field-label" style="top: 27.8mm;">NISN</div>
                <div class="dots" style="top: 27.8mm;">:</div>
                <div class="field-value" style="top: 27.8mm;">{{ $peserta->nisn ?: '-' }}</div>

                <div class="field-label" style="top: 31mm;">TTL</div>
                <div class="dots" style="top: 31mm;">:</div>
                <div class="field-value" style="top: 31mm;">{{ $ttl }}</div>

                <div class="field-label" style="top: 34.2mm;">Alamat</div>
                <div class="dots" style="top: 34.2mm;">:</div>
                <div class="field-value" style="top: 34.2mm;">{{ $alamatLine }}</div>

                <div class="issuer-block">
                    PENGKAB PBVSI BANDUNG<br>
                    KETUA PBVSI KAB. BANDUNG
                    <span class="issuer-name">{{ $settings['nama_ketua'] ?? config('pbvsi.nama_ketua_pengcab') }}</span>
                </div>

                @if(!empty($settings['cap_pengcab']))
                    <img class="cap" src="{{ storage_path('app/public/' . $settings['cap_pengcab']) }}" alt="Cap">
                @endif
                @if(!empty($settings['ttd_ketua']))
                    <img class="ttd" src="{{ storage_path('app/public/' . $settings['ttd_ketua']) }}" alt="TTD">
                @endif

                <div class="sign-name">{{ $settings['nama_ketua'] ?? config('pbvsi.nama_ketua_pengcab') }}</div>
            </div>
        </div>

        <div class="page-break"></div>

        <!-- BACK -->
        <div class="card">
            <img class="bg" src="{{ $bgBelakang }}" alt="KTA Belakang">
        </div>

        @if(!$loop->last)
            <div class="page-break"></div>
        @endif
    @endforeach
</body>
</html>
