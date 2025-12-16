<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MahasiswaHki;
use App\Exports\MahasiswaHkiExport;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Storage;

class MahasiswaHkiFtiController extends Controller
{
    public function index()
    {
        $mahasiswaHki = MahasiswaHki::orderBy('created_at', 'desc')->get();
        $jumlahHki = MahasiswaHki::where('kegiatan', 'HKI')->count();

        return view('prodi.fti.karyamahasiswa.mahasiswaHKI.index', [
            'title' => 'Data Karya Mahasiswa yang mendapatkan HKI',
            'mahasiswaHki' => $mahasiswaHki,
            'jumlahHki' => $jumlahHki
        ]);
    }

    public function create()
    {
        return view('prodi.fti.karyamahasiswa.mahasiswaHKI.create', [
            'title' => 'Tambah Data Karya Mahasiswa yang mendapatkan HKI'
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nm_mhs' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'tahun' => 'required|string|max:20',
            'judul_karya' => 'required|string|max:500',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $filePath = null;
        if ($request->hasFile('file_upload')) {
            $filePath = $request->file('file_upload')->store('uploads/hki');
        }

        MahasiswaHki::create([
            'nm_mhs' => $request->nm_mhs,
            'nim' => $request->nim,
            'tahun' => $request->tahun,
            'judul_karya' => $request->judul_karya,
            'kegiatan' => 'HKI',
            'file_upload' => $filePath,
        ]);

        return redirect()->route('mahasiswa-hki-fti')->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(MahasiswaHki $mahasiswaHki)
    {
        return view('prodi.fti.karyamahasiswa.mahasiswaHKI.edit', [
            'title' => 'Edit Data Karya Mahasiswa yang mendapatkan HKI',
            'karyaMahasiswa' => $mahasiswaHki, // harus match nama di Blade
        ]);
    }


    public function update(Request $request, $id)
    {
        $item = MahasiswaHki::findOrFail($id);

        $request->validate([
            'nm_mhs' => 'required|string|max:255',
            'nim' => 'required|string|max:50',
            'tahun' => 'required|string|max:20',
            'judul_karya' => 'required|string|max:500',
            'file_upload' => 'nullable|file|mimes:pdf,doc,docx,jpg,jpeg,png|max:2048',
        ]);

        $filePath = $item->file_upload;
        if ($request->hasFile('file_upload')) {
            if ($filePath && Storage::exists($filePath)) {
                Storage::delete($filePath);
            }
            $filePath = $request->file('file_upload')->store('uploads/hki');
        }

        $item->update([
            'nm_mhs' => $request->nm_mhs,
            'nim' => $request->nim,
            'tahun' => $request->tahun,
            'judul_karya' => $request->judul_karya,
            'kegiatan' => 'HKI', // ✅ ditambahkan di sini juga
            'file_upload' => $filePath,
        ]);

        return redirect()->route('mahasiswa-hki-fti')->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $item = MahasiswaHki::findOrFail($id);

        if ($item->file_upload && Storage::exists($item->file_upload)) {
            Storage::delete($item->file_upload);
        }

        $item->delete();

        return redirect()->route('mahasiswa-hki-fti')->with('success', 'Data berhasil dihapus.');
    }

    public function exportExcel(Request $request)
    {
        $query = MahasiswaHki::query();

        if ($request->filled('tahun')) {
            $query->whereYear('created_at', $request->tahun);
        }

        if ($request->filled('search')) {
            $query->where('nm_mhs', 'like', '%' . $request->search . '%')
                ->orWhere('judul_karya', 'like', '%' . $request->search . '%');
        }

        $data = $query->orderBy('created_at', 'desc')->get();

        $filename = 'mahasiswa-hki-fti-' . date('Y-m-d-H-i-s') . '.xlsx';

        return Excel::download(new MahasiswaHkiExport($data), $filename);
    }

    public function exportPdf(Request $request)
    {
        $query = MahasiswaHki::where('kegiatan', 'HKI');

        if ($request->filled('tahun')) {
            $query->where('tahun', $request->tahun);
        }

        if ($request->filled('search')) {
            $query->where('judul_karya', 'like', '%' . $request->search . '%');
        }

        $karya = $query->get();

        $pdf = Pdf::loadView('prodi.fti.karyamahasiswa.mahasiswaHki.pdf', [
            'title' => 'Data Karya Mahasiswa - HKI',
            'tanggal' => now()->translatedFormat('d F Y'),
            'mahasiswaHki' => $karya,
        ])->setPaper('A4', 'landscape');

        return $pdf->download('dataMahasiswa_hki.pdf');
    }
}
