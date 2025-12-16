<?php

namespace App\Exports;

use App\Models\MahasiswaHki;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Storage;

class MahasiswaHkiExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    ShouldAutoSize
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data;
    }

    public function headings(): array
    {
        return [
            'No',
            'NIM Mahasiswa',
            'Nama Mahasiswa',
            'Tahun',
            'Judul Karya',
            'Kegiatan',
            'Lampiran',
        ];
    }

    public function map($item): array
    {
        static $no = 1;

        return [
            $no++,
            $item->nim,
            $item->nm_mhs,
            $item->tahun,
            $item->judul_karya,
            $item->kegiatan,
            $item->file_upload ? Storage::url($item->file_upload) : 'Tidak ada file',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF4CAF50']
                ],
                'font' => ['color' => ['argb' => 'FFFFFFFF']],
                'alignment' => ['horizontal' => 'center']
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 18,
            'C' => 25,
            'D' => 10,
            'E' => 40,
            'F' => 15,
            'G' => 50,
        ];
    }
}
