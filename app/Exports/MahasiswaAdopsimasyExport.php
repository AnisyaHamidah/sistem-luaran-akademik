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

class MahasiswaAdopsimasyExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths, ShouldAutoSize
{
    protected $data;

    public function __construct($data)
    {
        $this->data = $data;
    }

    // Ambil koleksi data yang akan diexport
    public function collection()
    {
        return $this->data;
    }

    // Header kolom Excel
    public function headings(): array
    {
        return [
            'No',
            'Nama Mahasiswa',
            'Tahun',
            'Judul Karya',
            'Kegiatan',
            'File Lampiran',
        ];
    }

    // Mapping setiap baris data ke format array untuk Excel
    public function map($item): array
    {
        static $no = 1;
        return [
            $no++,
            $item->nm_mhs,
            $item->tahun,
            $item->judul_karya,
            $item->kegiatan,
            $item->file_upload ? Storage::url($item->file_upload) : 'Tidak ada file',
        ];
    }

    // Styling header (baris 1)
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['argb' => 'FFFFFFFF']],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF1976D2'], // Warna biru gelap
                ],
                'alignment' => ['horizontal' => 'center'],
            ],
        ];
    }

    // Lebar kolom
    public function columnWidths(): array
    {
        return [
            'A' => 5,   // No
            'B' => 25,  // Nama Mahasiswa
            'C' => 10,  // Tahun
            'D' => 50,  // Judul Karya
            'E' => 15,  // Kegiatan
            'F' => 50,  // File Lampiran (URL)
        ];
    }
}
