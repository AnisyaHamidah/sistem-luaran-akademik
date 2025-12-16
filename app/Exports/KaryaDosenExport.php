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

class KaryaDosenExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, ShouldAutoSize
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
            'Nama Dosen',
            'Judul Karya',
            'Program Studi',
            'Jenis Karya',
            'Tahun Pembuatan',
            'Deskripsi',
            'Lampiran',
        ];
    }

    public function map($item): array
    {
        static $no = 1;

        return [
            $no++,
            $item->nama_dosen,
            $item->judul_karya,
            $item->prodi,
            $item->jenis_karya,
            $item->tahun_pembuatan,
            $item->deskripsi,
            $item->file_karya ? Storage::url($item->file_karya) : 'Tidak ada file',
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
            'B' => 25,
            'C' => 40,
            'D' => 20,
            'E' => 18,
            'F' => 14,
            'G' => 35,
            'H' => 45,
        ];
    }
}
