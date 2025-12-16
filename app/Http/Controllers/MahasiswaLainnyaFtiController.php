<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\MahasiswaLainnya;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class MahasiswaLainnyaFtiController extends Controller
{
    public function index()
    {
        $karya = MahasiswaLainnya::orderBy('created_at', 'desc')->get();

        $data = [
            'title' => 'Karya Mahasiswa Lainnya FTI',
            'prestasiMahasiswa' => $karya,
            // ✅ DIPERBAIKI: Menghitung berdasarkan jenis_publikasi, bukan kegiatan
            'jumlahArtikel' => $karya->where('jenis_publikasi', 'artikel')->count(),
            'jumlahBuku' => $karya->where('jenis_publikasi', 'buku')->count(),
            'jumlahPkm' => $karya->where('jenis_publikasi', 'pkm')->count(),
            'jumlahJurnal' => $karya->where('jenis_publikasi', 'jurnal')->count(),
        ];

        return view('prodi.fti.karyamahasiswa.karyalainnya.index', $data);
    }

    public function create()
    {
        return view('prodi.fti.karyamahasiswa.karyalainnya.create', [
            'title' => 'Tambah Karya Mahasiswa Lainnya FTI'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nm_mhs' => 'required|string|max:255',
            'tahun' => 'required|string|max:20',
            'judul_karya' => 'required|string|max:500',
            'kegiatan' => 'required|in:Publikasi,Karya,Produk,Hki',
            'jenis_publikasi' => 'required|in:artikel,buku,jurnal,pkm',
            'file_upload' => 'required|file|mimes:pdf,docx,jpg,jpeg|max:2048'
        ]);

        $fileName = null;
        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $fileName = time() . '_' . Str::slug($request->nm_mhs) . '.' . $file->extension();
            $file->storeAs('mahasiswalainnya', $fileName, 'public');
        }

        MahasiswaLainnya::create([
            'nm_mhs' => $request->nm_mhs,
            'tahun' => $request->tahun,
            'judul_karya' => $request->judul_karya,
            'kegiatan' => $request->kegiatan,
            'jenis_publikasi' => $request->jenis_publikasi,
            'file_upload' => $fileName ? 'mahasiswalainnya/' . $fileName : null
        ]);

        return redirect()->route('mahasiswa-lainnya-fti')->with('success', 'Data karya mahasiswa lainnya berhasil ditambahkan!');
    }

    public function show(MahasiswaLainnya $mahasiswaLainnya)
    {
        return view('mahasiswa-lainnya-fti.show', [
            'title' => 'Detail Mahasiswa Lainnya FTI',
            'karya' => $mahasiswaLainnya
        ]);
    }

    public function edit(MahasiswaLainnya $mahasiswaLainnya)
    {
        return view('prodi.fti.karyamahasiswa.karyalainnya.edit', [
            'title' => 'Edit Karya Mahasiswa Lainnya FTI',
            'karya' => $mahasiswaLainnya
        ]);
    }

    public function update(Request $request, MahasiswaLainnya $mahasiswaLainnya)
    {
        $request->validate([
            'nm_mhs' => 'required|string|max:255',
            'tahun' => 'required|string|max:20',
            'judul_karya' => 'required|string|max:500',
            'kegiatan' => 'required|in:Publikasi,Karya,Produk,Hki',
            // ✅ DIPERBAIKI: Konsisten menggunakan jenis_publikasi (huruf kecil)
            'jenis_publikasi' => 'required|in:artikel,buku,jurnal,pkm',
            'file_upload' => 'nullable|file|mimes:pdf,docx,jpg,jpeg|max:2048'
        ]);

        $fileName = $mahasiswaLainnya->file_upload;
        if ($request->hasFile('file_upload')) {
            if ($fileName && Storage::disk('public')->exists($fileName)) {
                Storage::disk('public')->delete($fileName);
            }

            $file = $request->file('file_upload');
            $fileName = time() . '_' . Str::slug($request->nm_mhs) . '.' . $file->extension();
            $file->storeAs('mahasiswalainnya', $fileName, 'public');
            $fileName = 'mahasiswalainnya/' . $fileName;
        }

        $mahasiswaLainnya->update([
            'nm_mhs' => $request->nm_mhs,
            'tahun' => $request->tahun,
            'judul_karya' => $request->judul_karya,
            'kegiatan' => $request->kegiatan,
            // ✅ DIPERBAIKI: Konsisten menggunakan jenis_publikasi
            'jenis_publikasi' => $request->jenis_publikasi,
            'file_upload' => $fileName
        ]);

        return redirect()->route('mahasiswa-lainnya-fti')->with('success', 'Data karya mahasiswa Lainnya berhasil diupdate!');
    }

    public function destroy(MahasiswaLainnya $mahasiswaLainnya)
    {
        try {
            if ($mahasiswaLainnya->file_upload && Storage::disk('public')->exists($mahasiswaLainnya->file_upload)) {
                Storage::disk('public')->delete($mahasiswaLainnya->file_upload);
            }

            $mahasiswaLainnya->delete();

            return redirect()->route('mahasiswa-lainnya-fti')->with('success', 'Data karya mahasiswa lainnya berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('mahasiswa-lainnya-fti')->with('error', 'Terjadi kesalahan saat menghapus data!');
        }
    }

    public function exportPdf(Request $request)
    {
        $query = MahasiswaLainnya::query();

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('publikasi')) {
            $query->where('jenis_publikasi', $request->jenis_publikasi);
        }

        if ($request->filled('search')) {
            $query->where('nm_mhs', 'like', '%' . $request->search . '%')
                ->orWhere('judul_karya', 'like', '%' . $request->search . '%');
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        $pdf = Pdf::loadView('karya-mahasiswa-lainnya-FTI.pdf', [
            'mahasiswalainnya' => $data,
            'title' => 'Laporan Karya Mahasiswa Lainnya FTI',
            'tanggal' => date('d F Y')
        ]);

        $filename = 'karyamahasiswa-Lainnya-fti-' . date('Y-m-d-H-i-s') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportExcel(Request $request)
    {
        $query = MahasiswaLainnya::query();

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        if ($request->filled('publikasi')) {
            $query->where('jenis_publikasi', $request->jenis_publikasi);
        }

        if ($request->filled('search')) {
            $query->where('nm_mhs', 'like', '%' . $request->search . '%')
                ->orWhere('judul_karya', 'like', '%' . $request->search . '%');
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        $filename = 'karyamahasiswa-lainnya-fti-' . date('Y-m-d-H-i-s') . '.xlsx';

        return Excel::download(new PrestasiMahasiswaExport($data), $filename);
    }

    public function validateDokumen()
    {
        return view('admin/dok-pendidikan/karya-mahasiswa/validate', [
            'title' => 'Validasi Dokumen Karya Mahasiswa'
        ]);
    }
}

