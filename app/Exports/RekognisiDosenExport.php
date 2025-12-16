<?php

namespace App\Exports;

use App\Models\RekognisiDosen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class RekognisiDosenExport implements
    FromCollection,
    WithHeadings,
    WithMapping,
    WithStyles,
    WithColumnWidths,
    ShouldAutoSize
{
    /**
     * Ambil data dari database
     */
    public function collection()
    {
        return RekognisiDosen::select(
            'nama_dosen',
            'nuptk',
            'prodi',
            'jabatan',
            'bidang_rekognisi',
            'tahun_akademik',
            'tanggal_rekognisi',
            'file_bukti'
        )->get();
    }

    /**
     * Judul kolom
     */
    public function headings(): array
    {
        return [
            'Nama Dosen',
            'NUPTK',
            'Program Studi',
            'Jabatan',
            'Bidang Rekognisi',
            'Tahun Akademik',
            'Tanggal Rekognisi',
            'File Bukti'
        ];
    }

    /**
     * Mapping setiap baris
     */
    public function map($item): array
    {
        return [
            $item->nama_dosen,
            $item->nuptk,
            $item->prodi,
            $item->jabatan,
            $item->bidang_rekognisi,
            $item->tahun_akademik,
            $item->tanggal_rekognisi ? date('d-m-Y', strtotime($item->tanggal_rekognisi)) : '',
            $item->file_bukti,
        ];
    }

    /**
     * Styling baris pertama (header)
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => [
                    'bold' => true,
                    'color' => ['argb' => 'FFFFFFFF'],
                ],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FF4CAF50'], // hijau
                ],
            ],
        ];
    }

    /**
     * Set lebar kolom (opsional karena juga pakai ShouldAutoSize)
     */
    public function columnWidths(): array
    {
        return [
            'A' => 25,
            'B' => 15,
            'C' => 25,
            'D' => 20,
            'E' => 25,
            'F' => 15,
            'G' => 18,
            'H' => 30,
        ];
    }
}
