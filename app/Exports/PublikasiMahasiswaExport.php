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

class PublikasiMahasiswaExport implements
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
            'Nama Mahasiswa',
            'NIM',
            'Tahun',
            'Judul Karya',
            'Jenis Publikasi',
            'Kegiatan',
            'Lampiran',
        ];
    }

    public function map($item): array
    {
        static $no = 1;

        return [
            $no++,
            $item->nm_mhs,
            $item->nim ?? '-',
            $item->tahun,
            $item->judul_karya,
            $item->jenis_publikasi,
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
                    'startColor' => ['argb' => 'FF2196F3'] // Biru
                ],
                'font' => ['color' => ['argb' => 'FFFFFFFF']],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

    public function columnWidths(): array
    {
        return [
            'A' => 5,
            'B' => 18,
            'C' => 25,
            'D' => 40,
            'E' => 20,
            'F' => 25,
            'G' => 10,
            'H' => 35,
            'I' => 50,
        ];
    }
}
