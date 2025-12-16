<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Storage;

class SerkomExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, ShouldAutoSize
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
            'Tingkatan',
            'File Upload',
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
            $item->tingkatan,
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
            'B' => 18, // NIM
            'C' => 25, // Nama
            'D' => 10, // Tahun
            'E' => 40, // Judul Karya
            'F' => 20, // Kegiatan
            'G' => 20, // Tingkatan
            'H' => 50, // File
        ];
    }
}
