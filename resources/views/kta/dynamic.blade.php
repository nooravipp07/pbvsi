<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <style>
        @page { margin: 0; size: {{ $paperWidth }}mm {{ $paperHeight }}mm; }
        html, body { margin: 0; padding: 0; font-family: Arial, sans-serif; }
        .page-break { page-break-after: always; }

        .card { position: relative; width: {{ $paperWidth }}mm; height: {{ $paperHeight }}mm; overflow: hidden; }
        .bg { position: absolute; top: 0; left: 0; width: {{ $paperWidth }}mm; height: {{ $paperHeight }}mm; z-index: 0; }
        .layer { position: absolute; top: 0; left: 0; width: {{ $paperWidth }}mm; height: {{ $paperHeight }}mm; z-index: 1; }

        .el { position: absolute; z-index: 2; overflow: hidden; }
    </style>
</head>
<body>
@php
    /**
     * Resolve common dynamic keys quickly (simple & safe).
     */
    $resolve = function(array $ctx, ?string $key) {
        if (!$key) return null;
        $key = trim($key);
        if ($key === '') return null;

        // Primary: full dot-notation keys (peserta.nama_lengkap, club.nama_club, settings.nama_ketua, computed.ttl, etc.)
        $val = data_get($ctx, $key);
        if ($val !== null && $val !== '') return $val;

        // Backward/forgiving mode: allow short keys like "nama_lengkap" or "nisn"
        if (!str_contains($key, '.')) {
            foreach (['peserta', 'club', 'kta', 'settings', 'computed', 'assets'] as $prefix) {
                $val = data_get($ctx, $prefix . '.' . $key);
                if ($val !== null && $val !== '') return $val;
            }
        }

        return null;
    };
@endphp

@php
    // Builder canvas uses 4x scale for easier dragging (pxPerMm=4).
    // Stored coordinates/sizes end up 4x larger than real mm, so we scale down for printing.
    $builderScale = 0.25;
@endphp

@foreach($data as $item)
    @php
        $peserta = $item['peserta'];
        $club = $peserta->club;
        $ctx = [
            'peserta' => $peserta,
            'club' => $club,
            'kta' => $item['kta'] ?? null,
            'settings' => $settings,
            'computed' => [
                'ttl' => trim(($peserta->tempat_lahir ?? '-') . ', ' . optional($peserta->tgl_lahir)->locale('id')->translatedFormat('j F Y')),
                'alamat' => trim(($peserta->alamat_lengkap ?? '-') . ' - ' . ($peserta->kecamatan ?? '-') . ' ' . ($peserta->kabupaten_kota ?? '')),
            ],
            'assets' => [
                'qr_svg_base64' => $item['qrImage'],
            ],
        ];

        $frontBg = data_get($template->front, 'bg_path');
        $backBg = data_get($template->back, 'bg_path');
        $frontBgAbs = $frontBg ? storage_path('app/public/' . $frontBg) : null;
        $backBgAbs = $backBg ? storage_path('app/public/' . $backBg) : null;

        $frontEls = data_get($template->front, 'elements', []) ?: [];
        $backEls = data_get($template->back, 'elements', []) ?: [];
    @endphp

    <!-- FRONT -->
    <div class="card">
        @if($frontBgAbs)
            <img class="bg" src="{{ $frontBgAbs }}" alt="Front">
        @endif
        <div class="layer">
            @foreach($frontEls as $el)
                @php
                    $type = $el['type'] ?? null;
                    $x = (float)($el['x'] ?? 0) * $builderScale;
                    $y = (float)($el['y'] ?? 0) * $builderScale;
                    $w = (float)($el['w'] ?? 10) * $builderScale;
                    $h = (float)($el['h'] ?? 10) * $builderScale;
                    $style = "left:{$x}mm;top:{$y}mm;width:{$w}mm;height:{$h}mm;";
                    if ($type === 'qr') {
                        $style .= "overflow:visible;";
                    }
                @endphp
                <div class="el" style="{{ $style }}">
                    @if($type === 'text')
                        @php
                            $text = $el['text'] ?? '';
                            $dataKey = $el['dataKey'] ?? null;
                            $val = $dataKey ? $resolve($ctx, $dataKey) : null;
                            $content = ($val !== null && $val !== '') ? $val : $text;
                            $fontSize = (float)($el['fontSizeMm'] ?? 2.8) * $builderScale;
                            $color = $el['color'] ?? '#1d2d35';
                            $weight = (int)($el['fontWeight'] ?? 800);
                            $align = $el['align'] ?? 'left';
                        @endphp
                        <div style="font-size:{{ $fontSize }}mm;color:{{ $color }};font-weight:{{ $weight }};text-align:{{ $align }};">
                            {{ $content }}
                        </div>
                    @elseif($type === 'line')
                        @php $color = $el['color'] ?? '#0b4ea2'; @endphp
                        <div style="width:100%;height:100%;background:{{ $color }};"></div>
                    @elseif($type === 'photo')
                        @if(!empty($peserta->foto_path))
                            <img src="{{ storage_path('app/public/' . $peserta->foto_path) }}" style="width:100%;height:100%;object-fit:cover;">
                        @endif
                    @elseif($type === 'qr')
                        <div style="width:100%;height:100%;background:#fff;border-radius:1mm;box-sizing:border-box;padding:0.3mm;">
                            <img src="data:image/svg+xml;base64,{{ $item['qrImage'] }}" style="width:100%;height:100%;display:block;">
                        </div>
                    @elseif($type === 'image')
                        @php
                            $srcType = $el['srcType'] ?? 'upload'; // upload|setting
                            $srcPath = $el['src'] ?? null;         // for upload
                            $srcKey = $el['srcKey'] ?? null;       // for setting (logo_pengcab, cap_pengcab, ttd_ketua, etc)
                            $resolvedPath = null;
                            if ($srcType === 'setting' && $srcKey) {
                                $resolvedPath = $settings[$srcKey] ?? null;
                            } else {
                                $resolvedPath = $srcPath;
                            }
                            $abs = $resolvedPath ? storage_path('app/public/' . $resolvedPath) : null;
                        @endphp
                        @if($abs)
                            <img src="{{ $abs }}" style="width:100%;height:100%;object-fit:contain;">
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    <div class="page-break"></div>

    <!-- BACK -->
    <div class="card">
        @if($backBgAbs)
            <img class="bg" src="{{ $backBgAbs }}" alt="Back">
        @endif
        <div class="layer">
            @foreach($backEls as $el)
                @php
                    $type = $el['type'] ?? null;
                    $x = (float)($el['x'] ?? 0) * $builderScale;
                    $y = (float)($el['y'] ?? 0) * $builderScale;
                    $w = (float)($el['w'] ?? 10) * $builderScale;
                    $h = (float)($el['h'] ?? 10) * $builderScale;
                    $style = "left:{$x}mm;top:{$y}mm;width:{$w}mm;height:{$h}mm;";
                    if ($type === 'qr') {
                        $style .= "overflow:visible;";
                    }
                @endphp
                <div class="el" style="{{ $style }}">
                    @if($type === 'text')
                        @php
                            $text = $el['text'] ?? '';
                            $dataKey = $el['dataKey'] ?? null;
                            $val = $dataKey ? $resolve($ctx, $dataKey) : null;
                            $content = ($val !== null && $val !== '') ? $val : $text;
                            $fontSize = (float)($el['fontSizeMm'] ?? 2.8) * $builderScale;
                            $color = $el['color'] ?? '#1d2d35';
                            $weight = (int)($el['fontWeight'] ?? 800);
                            $align = $el['align'] ?? 'left';
                        @endphp
                        <div style="font-size:{{ $fontSize }}mm;color:{{ $color }};font-weight:{{ $weight }};text-align:{{ $align }};">
                            {{ $content }}
                        </div>
                    @elseif($type === 'line')
                        @php $color = $el['color'] ?? '#0b4ea2'; @endphp
                        <div style="width:100%;height:100%;background:{{ $color }};"></div>
                    @elseif($type === 'qr')
                        <div style="width:100%;height:100%;background:#fff;border-radius:1mm;box-sizing:border-box;padding:0.3mm;">
                            <img src="data:image/svg+xml;base64,{{ $item['qrImage'] }}" style="width:100%;height:100%;display:block;">
                        </div>
                    @elseif($type === 'image')
                        @php
                            $srcType = $el['srcType'] ?? 'upload';
                            $srcPath = $el['src'] ?? null;
                            $srcKey = $el['srcKey'] ?? null;
                            $resolvedPath = null;
                            if ($srcType === 'setting' && $srcKey) {
                                $resolvedPath = $settings[$srcKey] ?? null;
                            } else {
                                $resolvedPath = $srcPath;
                            }
                            $abs = $resolvedPath ? storage_path('app/public/' . $resolvedPath) : null;
                        @endphp
                        @if($abs)
                            <img src="{{ $abs }}" style="width:100%;height:100%;object-fit:contain;">
                        @endif
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    @if(!$loop->last)
        <div class="page-break"></div>
    @endif
@endforeach
</body>
</html>

