<?php

namespace App\Services;

use App\Models\PesertaDidik;
use App\Models\KtaLog;
use App\Models\Club;
use App\Models\Setting;
use App\Models\KtaTemplate;
use App\Services\QrCodeService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Config;

class KtaService
{
    private const CR80_PAPER = [0, 0, 242.65, 153.07]; // 85.6mm x 54mm in points

    private function fallbackSettingValue(string $key, string $default): string
    {
        $value = Setting::getValue($key);
        if (is_string($value) && trim($value) !== '') {
            return $value;
        }

        return $default;
    }

    /**
     * Generate KTA for a single member: Create Log + Generate PDF.
     */
    public function generateKta($pesertaId, ?int $templateId = null)
    {
        $peserta = PesertaDidik::with('club')->findOrFail($pesertaId);
        $noKta = $this->generateNomorKta($peserta);
        $year = date('Y');

        // 1. Create Log Entry
        $diterbitkanOleh = $this->fallbackSettingValue(
            'nama_ketua',
            (string) config('pbvsi.nama_ketua_pengcab', 'Ketua Pengcab PBVSI')
        );
        $jabatanTtd = $this->fallbackSettingValue(
            'jabatan_ketua',
            (string) config('pbvsi.jabatan_ketua', 'Ketua Pengcab PBVSI Kab. Bandung')
        );

        $ktaLog = KtaLog::create([
            'id_peserta' => $peserta->id,
            'no_kta' => $noKta,
            'tgl_terbit' => now(),
            'tgl_berlaku' => $peserta->tgl_berlaku_sd,
            'diterbitkan_oleh' => $diterbitkanOleh,
            'jabatan_ttd' => $jabatanTtd,
            'status_kta' => 'valid',
        ]);

        // 2. Generate PDF (Single)
        $qrImage = QrCodeService::generateQrImage($peserta->qr_code_token);
        $settings = Setting::where('group', 'kta')->pluck('value', 'key')->toArray();
        $activeTemplate = $templateId
            ? KtaTemplate::query()->find($templateId)
            : KtaTemplate::active();

        $view = $activeTemplate ? 'kta.dynamic' : 'kta.template';
        $payload = [
            'data' => [
                [
                    'peserta' => $peserta,
                    'kta' => $ktaLog,
                    'qrImage' => $qrImage
                ]
            ],
            'settings' => $settings,
        ];

        if ($activeTemplate) {
            $payload['template'] = $activeTemplate;
            $payload['paperWidth'] = (float) $activeTemplate->paper_width_mm;
            $payload['paperHeight'] = (float) $activeTemplate->paper_height_mm;
        }

        $pdf = Pdf::loadView($view, $payload)->setPaper(self::CR80_PAPER);

        // 3. Save to Storage
        $filePath = "kta/{$year}/{$noKta}.pdf";
        Storage::disk('local')->put($filePath, $pdf->output());

        // 4. Update log with path
        $ktaLog->update(['file_kta_path' => $filePath]);

        // 5. Update Peserta Status to Active if it was pending
        if ($peserta->status === 'pending') {
            $peserta->update(['status' => 'aktif']);
        }

        return $ktaLog;
    }

    /**
     * Generate Bulk PDF for multiple members (4 per A4 Landscape).
     */
    public function generatePdf($pesertaIds, ?int $templateId = null)
    {
        $pesertas = PesertaDidik::with('club')->whereIn('id', $pesertaIds)->get();
        $items = [];

        foreach ($pesertas as $peserta) {
            // Get latest valid KTA log or create temporary one for display
            $kta = KtaLog::where('id_peserta', $peserta->id)->where('status_kta', 'valid')->latest()->first();
            
            $items[] = [
                'peserta' => $peserta,
                'kta' => $kta,
                'qrImage' => QrCodeService::generateQrImage($peserta->qr_code_token)
            ];
        }

        $settings = Setting::where('group', 'kta')->pluck('value', 'key')->toArray();
        $activeTemplate = $templateId
            ? KtaTemplate::query()->find($templateId)
            : KtaTemplate::active();

        $view = $activeTemplate ? 'kta.dynamic' : 'kta.template';
        $payload = [
            'data' => $items,
            'settings' => $settings,
        ];
        if ($activeTemplate) {
            $payload['template'] = $activeTemplate;
            $payload['paperWidth'] = (float) $activeTemplate->paper_width_mm;
            $payload['paperHeight'] = (float) $activeTemplate->paper_height_mm;
        }
        return Pdf::loadView($view, $payload)->setPaper(self::CR80_PAPER);
    }

    /**
     * Format: KTA-KBB-[KODE]-[TAHUN]-[NNNN]
     */
    public function generateNomorKta($peserta)
    {
        $year = date('Y');
        $kodeClub = $peserta->club->kode_club;
        $kab = config('pbvsi.kode_kabupaten');

        $count = KtaLog::whereYear('tgl_terbit', $year)->count() + 1;
        $sequence = str_pad($count, 4, '0', STR_PAD_LEFT);

        return "KTA-{$kab}-{$kodeClub}-{$year}-{$sequence}";
    }
}
