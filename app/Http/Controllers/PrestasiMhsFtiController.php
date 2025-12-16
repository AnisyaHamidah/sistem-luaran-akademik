<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\PrestasiMahasiswa;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;
use App\Exports\PrestasiMahasiswaExport;

class PrestasiMhsFtiController extends Controller
{
    public function index()
    {
        $karya = PrestasiMahasiswa::whereNotNull('status')->orderBy('created_at', 'desc')->get();

        $data = [
            'title' => 'Prestasi Mahasiswa',
            'prestasiMahasiswa' => $karya,
            'jumlahPrestasiAkademik' => $karya->where('prestasi', 'prestasi-akademik')->count(),
            'jumlahPrestasiNon' => $karya->where('prestasi', 'prestasi-non-akademik')->count(),
        ];

        return view('prodi.fti.karyamahasiswa.prestasimahasiswa.index', $data);
    }

    public function create()
    {
        return view('prodi.fti.karyamahasiswa.prestasimahasiswa.create', [
            'title' => 'Tambah Prestasi Mahasiswa'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nm_mhs' => 'required|string|max:255',
            'nim' => 'required|string|max:20',
            'tahun' => 'required|string|max:20',
            'judul_karya' => 'required|string|max:500',
            'tingkat' => 'required|in:local-wilayah,nasional,internasional',
            'prestasi' => 'required|in:prestasi-akademik,prestasi-non-akademik',
            'file_upload' => 'required|file|mimes:pdf,docx,jpg,jpeg|max:2048'
        ]);

        $fileName = null;
        if ($request->hasFile('file_upload')) {
            $file = $request->file('file_upload');
            $fileName = time() . '_' . Str::slug($request->nm_mhs) . '.' . $file->extension();
            $file->storeAs('prestasimahasiswa', $fileName, 'public');
        }

        PrestasiMahasiswa::create([
            'nm_mhs' => $request->nm_mhs,
            'nim' => $request->nim,
            'tahun' => $request->tahun,
            'judul_karya' => $request->judul_karya,
            'tingkat' => $request->tingkat,
            'prestasi' => $request->prestasi,
            'file_upload' => $fileName ? 'prestasimahasiswa/' . $fileName : null
        ]);

        return redirect()->route('prestasi-mahasiswa-fti')->with('success', 'Data karya mahasiswa berhasil ditambahkan!');
    }

    public function show(PrestasiMahasiswa $prestasiMahasiswa)
    {
        return view('prestasi-mahasiswa-fti.show', [
            'title' => 'Detail Karya Mahasiswa',
            'karya' => $prestasiMahasiswa
        ]);
    }

    public function edit(PrestasiMahasiswa $prestasiMahasiswa)
    {
        return view('prodi.fti.karyamahasiswa.prestasimahasiswa.edit', [
            'title' => 'Edit Prestasi Mahasiswa',
            'karya' => $prestasiMahasiswa
        ]);
    }

    public function update(Request $request, PrestasiMahasiswa $prestasiMahasiswa)
    {
        $request->validate([
            'nm_mhs' => 'required|string|max:255',
            'nim' => 'required|string|max:20',
            'tahun' => 'required|string|max:20',
            'judul_karya' => 'required|string|max:500',
            'tingkat' => 'required|in:local-wilayah,nasional,internasional',
            'prestasi' => 'required|in:prestasi-akademik,prestasi-non-akademik',
            'file_upload' => 'nullable|file|mimes:pdf,docx,jpg,jpeg|max:2048'
        ]);

        $fileName = $prestasiMahasiswa->file_upload;
        if ($request->hasFile('file_upload')) {
            if ($fileName && Storage::disk('public')->exists($fileName)) {
                Storage::disk('public')->delete($fileName);
            }

            $file = $request->file('file_upload');
            $fileName = time() . '_' . Str::slug($request->nm_mhs) . '.' . $file->extension();
            $file->storeAs('prestasimahasiswa', $fileName, 'public');
            $fileName = 'prestasimahasiswa/' . $fileName;
        }

        $prestasiMahasiswa->update([
            'nm_mhs' => $request->nm_mhs,
            'nim' => $request->nim,
            'tahun' => $request->tahun,
            'judul_karya' => $request->judul_karya,
            'tingkat' => $request->tingkat,
            'prestasi' => $request->prestasi,
            'file_upload' => $fileName
        ]);

        return redirect()->route('prestasi-mahasiswa-fti')->with('success', 'Data karya mahasiswa berhasil diupdate!');
    }

    public function destroy(PrestasiMahasiswa $prestasiMahasiswa)
    {
        try {
            if ($prestasiMahasiswa->file_upload && Storage::disk('public')->exists($prestasiMahasiswa->file_upload)) {
                Storage::disk('public')->delete($prestasiMahasiswa->file_upload);
            }

            $prestasiMahasiswa->delete();

            return redirect()->route('prestasi-mahasiswa-fti')->with('success', 'Data karya mahasiswa berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('prestasi-mahasiswa-fti')->with('error', 'Terjadi kesalahan saat menghapus data!');
        }
    }

    public function exportPdf(Request $request)
    {
        $query = PrestasiMahasiswa::query();

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->filled('prestasi')) {
            $query->where('prestasi', $request->prestasi);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nm_mhs', 'like', '%' . $request->search . '%')
                    ->orWhere('judul_karya', 'like', '%' . $request->search . '%');
            });
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        // Cek jika view tersedia untuk mencegah error "view not found"
        if (!view()->exists('prodi.fti.karyamahasiswa.prestasimahasiswa.pdf')) {
            return back()->with('error', 'View PDF tidak ditemukan: prodi.fti.karyamahasiswa.prestasimahasiswa.pdf');
        }

        $pdf = Pdf::loadView('prodi.fti.karyamahasiswa.prestasimahasiswa.pdf', [
            'prestasiMahasiswa' => $data,
            'title' => 'Laporan Prestasi Mahasiswa',
            'tanggal' => now()->format('d F Y')
        ]);

        $filename = 'prestasi-mahasiswa-fti-' . now()->format('Y-m-d-H-i-s') . '.pdf';

        return $pdf->download($filename);
    }


    public function exportExcel(Request $request)
    {
        $query = PrestasiMahasiswa::query();

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->filled('prestasi')) {
            $query->where('prestasi', $request->prestasi);
        }

        if ($request->filled('search')) {
            $query->where('nm_mhs', 'like', '%' . $request->search . '%')
                ->orWhere('judul_karya', 'like', '%' . $request->search . '%');
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        $filename = 'prestasi-mahasiswa-fti-' . date('Y-m-d-H-i-s') . '.xlsx';

        return Excel::download(new PrestasiMahasiswaExport($data), $filename);
    }


}
