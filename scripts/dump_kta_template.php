<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$template = App\Models\KtaTemplate::query()->latest()->first();
if (!$template) {
    echo "No kta_templates found.\n";
    exit(0);
}

echo "template_id={$template->id}\n";
echo "name={$template->name}\n";
echo "is_active=" . ($template->is_active ? '1' : '0') . "\n";
echo "paper={$template->paper_width_mm}x{$template->paper_height_mm}mm\n";

$frontEls = $template->front['elements'] ?? [];
$backEls = $template->back['elements'] ?? [];
echo "front.bg_path=" . ($template->front['bg_path'] ?? '-') . "\n";
echo "back.bg_path=" . ($template->back['bg_path'] ?? '-') . "\n";
echo "front.elements=" . count($frontEls) . "\n";
echo "back.elements=" . count($backEls) . "\n";

foreach (['front' => $frontEls, 'back' => $backEls] as $side => $els) {
    foreach (array_slice($els, 0, 10) as $i => $el) {
        $type = $el['type'] ?? '-';
        $dataKey = $el['dataKey'] ?? ($el['data_key'] ?? null);
        $text = $el['text'] ?? '';
        $x = $el['x'] ?? null;
        $y = $el['y'] ?? null;
        $w = $el['w'] ?? null;
        $h = $el['h'] ?? null;
        $fs = $el['fontSizeMm'] ?? null;
        echo "{$side}[{$i}] type={$type} dataKey=" . ($dataKey ?? '-') . " x={$x} y={$y} w={$w} h={$h} fs={$fs} text=" . ($text !== '' ? $text : '-') . "\n";
    }
}

// Also dump one peserta sample to validate keys
$peserta = App\Models\PesertaDidik::with('club')->latest()->first();
if (!$peserta) {
    echo "No peserta_didik found.\n";
    exit(0);
}

echo "sample_peserta_id={$peserta->id}\n";
echo "peserta.no_registrasi={$peserta->no_registrasi}\n";
echo "peserta.nama_lengkap={$peserta->nama_lengkap}\n";
echo "peserta.nik={$peserta->nik}\n";
echo "peserta.nisn={$peserta->nisn}\n";
echo "peserta.tgl_lahir=" . optional($peserta->tgl_lahir)->format('Y-m-d') . "\n";
echo "club.nama_club=" . ($peserta->club->nama_club ?? '-') . "\n";

