<?php

namespace App\Exports;

use App\Models\RataIpk;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class RataIpkExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, ShouldAutoSize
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
            'NIM',
            'Nama',
            'Prodi',
            'Tahun Lulus',
            'Tanggal Lulus',
            'IPK',
            'Predikat',
        ];
    }

    public function map($item): array
    {
        static $no = 1;
        return [
            $no++,
            $item->nim,
            $item->nama,
            $item->prodi,
            $item->tahun_lulus,
            $item->tanggal_lulus->format('d-m-Y'),
            $item->ipk,
            $item->predikat,
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1976D2'],
                ],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,    // No
            'B' => 15,   // NIM
            'C' => 25,   // Nama
            'D' => 20,   // Prodi
            'E' => 15,   // Tahun Lulus
            'F' => 20,   // Tanggal Lulus
            'G' => 10,   // IPK
            'H' => 20,   // Predikat
        ];
    }
}
