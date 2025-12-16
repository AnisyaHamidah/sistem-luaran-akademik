<?php

namespace App\Exports;

use App\Models\DokRek;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class DokRekExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, ShouldAutoSize
{
    protected $dokReks;

    public function __construct($dokReks = null)
    {
        $this->dokReks = $dokReks;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        if ($this->dokReks) {
            return collect($this->dokReks);
        }

        return DokRek::with(['createdBy', 'updatedBy'])->get();
    }

    /**
     * Mapping data untuk setiap row
     */
    public function map($dokRek): array
    {
        return [
            $dokRek->nomor_dokumen,
            $dokRek->nama_dokumen,
            $dokRek->di_upload,
            $dokRek->tanggal_upload ? date('d/m/Y', strtotime($dokRek->tanggal_upload)) : '-',
            $dokRek->tanggal_pengesahan ? date('d/m/Y', strtotime($dokRek->tanggal_pengesahan)) : '-',
            $this->getStatusLabel($dokRek->status),
            $dokRek->deskripsi ?? '-',
            $dokRek->file_path ? 'Ada' : 'Tidak Ada',
            $dokRek->createdBy->name ?? '-',
            $dokRek->updatedBy->name ?? '-',
            $dokRek->created_at ? date('d/m/Y H:i', strtotime($dokRek->created_at)) : '-',
            $dokRek->updated_at ? date('d/m/Y H:i', strtotime($dokRek->updated_at)) : '-',
        ];
    }

    /**
     * Header kolom
     */
    public function headings(): array
    {
        return [
            'Nomor Dokumen',
            'Nama Dokumen',
            'Di Upload Oleh',
            'Tanggal Upload',
            'Tanggal Pengesahan',
            'Status',
            'Deskripsi',
            'File Lampiran',
            'Dibuat Oleh',
            'Diperbarui Oleh',
            'Tanggal Dibuat',
            'Tanggal Diperbarui',
        ];
    }

    /**
     * Styling untuk worksheet
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style untuk header
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['rgb' => 'FFFFFF'],
                    'size' => 11,
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4472C4'],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER,
                ],
                'borders' => [
                    'allBorders' => [
                        'borderStyle' => Border::BORDER_THIN,
                        'color' => ['rgb' => '000000'],
                    ],
                ],
            ],
        ];
    }

    /**
     * Lebar kolom
     */
    public function columnWidths(): array
    {
        return [
            'A' => 20, // Nomor Dokumen
            'B' => 30, // Nama Dokumen
            'C' => 20, // Di Upload Oleh
            'D' => 15, // Tanggal Upload
            'E' => 15, // Tanggal Pengesahan
            'F' => 15, // Status
            'G' => 40, // Deskripsi
            'H' => 15, // File Lampiran
            'I' => 20, // Dibuat Oleh
            'J' => 20, // Diperbarui Oleh
            'K' => 18, // Tanggal Dibuat
            'L' => 18, // Tanggal Diperbarui
        ];
    }

    /**
     * Mengubah status menjadi label yang mudah dibaca
     */
    private function getStatusLabel($status)
    {
        switch ($status) {
            case 'belum_validasi':
                return 'Belum Validasi';
            case 'validasi':
                return 'Validasi';
            case 'ditolak':
                return 'Ditolak';
            default:
                return $status;
        }
    }
}
