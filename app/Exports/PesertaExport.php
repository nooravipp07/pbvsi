<?php

namespace App\Exports;

use App\Models\PesertaDidik;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class PesertaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    protected $filters;
    private $rowNumber = 0;

    public function __construct($filters)
    {
        $this->filters = $filters;
    }

    public function collection()
    {
        $query = PesertaDidik::with('club');

        if (!empty($this->filters['id_club'])) {
            $query->where('id_club', $this->filters['id_club']);
        }
        
        if (!empty($this->filters['created_by'])) {
            $query->where('created_by', $this->filters['created_by']);
        }

        if (!empty($this->filters['kecamatan'])) {
            $query->where('kecamatan', $this->filters['kecamatan']);
        }

        if (!empty($this->filters['posisi'])) {
            $query->where('posisi_bermain', $this->filters['posisi']);
        }

        if (!empty($this->filters['status'])) {
            $query->where('status', $this->filters['status']);
        }

        if (!empty($this->filters['start_date']) && !empty($this->filters['end_date'])) {
            $query->whereBetween('tgl_registrasi', [$this->filters['start_date'], $this->filters['end_date']]);
        }

        return $query->get();
    }

    public function headings(): array
    {
        return [
            'No',
            'No. Registrasi',
            'Nama Lengkap',
            'NISN',
            'Club',
            'Kecamatan',
            'Posisi',
            'Tgl. Lahir',
            'Tgl. Daftar',
            'Status',
            'Berlaku s/d'
        ];
    }

    public function map($peserta): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            $peserta->no_registrasi,
            $peserta->nama_lengkap,
            $peserta->nisn ?: '-',
            $peserta->club->nama_club,
            $peserta->kecamatan,
            $peserta->posisi_bermain ?: '-',
            $peserta->tgl_lahir->format('d/m/Y'),
            $peserta->tgl_registrasi->format('d/m/Y'),
            strtoupper($peserta->status),
            $peserta->tgl_berlaku_sd->format('d/m/Y'),
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as header
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '0D6EFD'] // Bootstrap Blue
                ],
                'alignment' => ['horizontal' => \PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER],
            ],
        ];
    }
}
