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

class PrestasiMahasiswaExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, ShouldAutoSize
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
            'NIM Mahasiswa', // ✅ Tambahan
            'Nama Mahasiswa',
            'Tahun',
            'Judul Karya',
            'Tingkat',
            'Jenis Prestasi',
            'Lampiran',
        ];
    }

    public function map($item): array
    {
        static $no = 1;

        return [
            $no++,
            $item->nim, // ✅ Tambahan
            $item->nm_mhs,
            $item->tahun,
            $item->judul_karya,
            $item->tingkat,
            $item->prestasi,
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
            'B' => 18, // ✅ NIM Mahasiswa
            'C' => 25,
            'D' => 10,
            'E' => 40,
            'F' => 20,
            'G' => 25,
            'H' => 50, // Lampiran
        ];
    }
}
