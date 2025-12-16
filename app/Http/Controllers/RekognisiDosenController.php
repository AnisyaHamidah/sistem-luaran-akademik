<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\RekognisiDosen;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\RekognisiDosenExport;
use Illuminate\Support\Facades\Storage;

class RekognisiDosenController extends Controller
{
    /**
     * Menampilkan daftar rekognisi dosen dengan filter.
     */
    public function index(Request $request)
    {
        $query = RekognisiDosen::query();

        if ($request->filled('tahun_akademik')) {
            $query->where('tahun_akademik', $request->tahun_akademik);
        }
        if ($request->filled('program_studi')) {
            $query->where('prodi', $request->program_studi);
        }

        $rekognisiData = $query->orderBy('created_at', 'desc')->get();

        // Hitung statistik per bidang
        $jumlahPendidikan = $query->clone()->where('bidang_rekognisi', 'Pendidikan')->count();
        $jumlahPengabdian = $query->clone()->where('bidang_rekognisi', 'Pengabdian')->count();
        $jumlahPenelitian = $query->clone()->where('bidang_rekognisi', 'Penelitian')->count();

        $jumlahLainnya = $query->clone()->whereNotIn('bidang_rekognisi', [
            'Penelitian',
            'Pengabdian Masyarakat',
            'Penghargaan'
        ])->count();

        $data = [
            "title" => "Rekognisi Dosen",
            "menuRekognisiDosen" => "active",
            "rekognisiDosen" => $rekognisiData,
            "jumlahPendidikan" => $jumlahPendidikan,
            "jumlahPengabdian" => $jumlahPengabdian,
            "jumlahPenelitian" => $jumlahPenelitian,
        ];

        return view('dosen.rekognisi.index', $data);
    }

    /**
     * Menampilkan form untuk membuat rekognisi baru.
     */
    public function create()
    {
        $data = [
            'title' => 'Tambah Rekognisi Dosen',
            'menuRekognisiDosen' => 'active',
        ];
        return view('dosen.rekognisi.create', $data);
    }

    /**
     * Menyimpan rekognisi baru ke database.
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama_dosen' => 'required|string|max:255',
            'nuptk' => 'nullable|string|max:50',
            'prodi' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'bidang_rekognisi' => 'required|string|max:255',
            'tahun_akademik' => 'required|digits:4',
            'tanggal_rekognisi' => 'nullable|date',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png,docx|max:2048',
        ]);

        // Simpan file jika diupload
        if ($request->hasFile('file_bukti')) {
            $filePath = $request->file('file_bukti')->store('rekognisi-dosen-bukti', 'public');
            $validatedData['file_bukti'] = $filePath;
        }

        // ✅ Tambahkan baris ini untuk menyimpan ke database
        RekognisiDosen::create($validatedData);

        return redirect()->route('dosen.rekognisi.index')->with([
            'saved' => true,
            'message' => 'Data rekognisi berhasil disimpan!',
            'message_type' => 'success'
        ]);
    }


    /**
     * Menampilkan form untuk mengedit rekognisi.
     */
    public function edit(RekognisiDosen $rekognisi)
    {
        $data = [
            'title' => 'Edit Rekognisi Dosen',
            'menuRekognisiDosen' => 'active',
            'rekognisi' => $rekognisi,
        ];
        return view('dosen.rekognisi.edit', $data);
    }

    /**
     * Mengupdate rekognisi di database.
     */
    public function update(Request $request, RekognisiDosen $rekognisi)
    {
        $validatedData = $request->validate([
            'nama_dosen' => 'required|string|max:255',
            'nuptk' => 'nullable|string|max:50',
            'prodi' => 'required|string|max:255',
            'jabatan' => 'required|string|max:255',
            'bidang_rekognisi' => 'required|string|max:255',
            'tahun_akademik' => 'required|digits:4',
            'tanggal_rekognisi' => 'nullable|date',
            'file_bukti' => 'nullable|file|mimes:pdf,jpg,jpeg,png,docx|max:2048',
        ]);

        if ($request->hasFile('file_bukti')) {
            // Hapus file lama jika ada
            if ($rekognisi->file_bukti) {
                Storage::disk('public')->delete($rekognisi->file_bukti);
            }
            // Simpan file baru
            $filePath = $request->file('file_bukti')->store('rekognisi-dosen-bukti', 'public');
            $validatedData['file_bukti'] = $filePath;
        }

        $rekognisi->update($validatedData);

        return redirect()->route('dosen.rekognisi.index')
            ->with('saved', true)
            ->with('message_type', 'success')
            ->with('message', 'Data rekognisi berhasil diupdate!');
    }

    public function exportExcel()
    {
        return Excel::download(new RekognisiDosenExport, 'rekognisi-dosen.xlsx');
    }

    public function exportPDF()
    {
        $data = RekognisiDosen::all();
        $pdf = Pdf::loadView('exports.rekognisi_pdf', compact('data'))->setPaper('A4', 'landscape');
        return $pdf->download('rekognisi-dosen.pdf');
    }



    /**
     * Menghapus rekognisi dari database.
     */
    public function destroy(RekognisiDosen $rekognisi)
    {
        try {
            // Hapus file dari storage jika ada
            if ($rekognisi->file_bukti) {
                Storage::disk('public')->delete($rekognisi->file_bukti);
            }

            $namaDosen = $rekognisi->nama_dosen;
            $rekognisi->delete();

            return redirect()->route('dosen.rekognisi.index')
                ->with('message_type', 'success')
                ->with('message', 'Data rekognisi untuk <strong>' . $namaDosen . '</strong> berhasil dihapus.');
        } catch (\Exception $e) {
            return redirect()->route('dosen.rekognisi.index')
                ->with('message_type', 'danger')
                ->with('message', 'Terjadi kesalahan saat menghapus data.');
        }
    }
}
