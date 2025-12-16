@extends('layout/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-file-alt mr-2"></i>
        {{ $title }}
    </h1>

    <form id="validasi-form" action="{{ route('valid-serkom.validasi', $sertifikasiKomp->id) }}" method="POST">
        @csrf
        <div class="card">
            <div class="card-body">

                <!-- Info Dokumen -->
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="nama_mahasiswa">Nama Mahasiswa</label>
                        <input type="text" class="form-control" id="nama_mahasiswa" value="{{ $sertifikasiKomp->nm_mhs }}" readonly>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="nim">NIM</label>
                        <input type="text" class="form-control" id="nim" value="{{ $sertifikasiKomp->nim }}" readonly>
                    </div>
                </div>

                <!-- Info Upload -->
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="tahun">Tahun</label>
                        <input type="text" class="form-control" id="tahun" value="{{ $sertifikasiKomp->tahun }}" readonly>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="judul_karya">Judul Karya</label>
                        <input type="text" class="form-control" id="judul_karya" value="{{ $sertifikasiKomp->judul_karya }}" readonly>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="kegiatan">Kegiatan</label>
                        <input type="text" class="form-control" id="kegiatan" value="Sertifikasi Kompetensi" readonly>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="tingkatan">Tingkatan</label>
                        <input type="text" class="form-control" id="tingkatan" value="{{ $sertifikasiKomp->tingkatan }}" readonly>
                    </div>
                </div>

                <!-- Status -->
                {{-- <div class="form-group">
                    <label for="status">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="">-- Pilih Status --</option>
                        <option value="Belum Di Validasi" selected>Belum Di Validasi</option>
                        <option value="Sudah Di Validasi">Sudah Di Validasi</option>
                    </select>
                </div> --}}

                <!-- Lampiran -->
                <div class="form-group">
                    <label for="lampiran">Lampiran</label>
                    <div class="p-3 border rounded bg-light d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-file-pdf fa-2x text-danger mr-3"></i>
                            <span class="text-dark">STATUTA_UCIC.pdf</span>
                        </div>
                        <a href="{{ asset('path/to/statuta_ucic.pdf') }}" target="_blank" class="btn btn-info btn-sm">
                            <i class="fas fa-eye mr-1"></i> Lihat Lampiran
                        </a>
                    </div>
                </div>


                <!-- Deskripsi -->
                <div class="form-group">
                    <label for="Deskripsi">Deskripsi</label>
                    <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"
                        placeholder="Masukkan deskripsi dokumen..." required></textarea>
                </div>

                <!-- Tombol Validasi -->
                <!-- Tombol Validasi -->
                <button type="submit" class="btn btn-success" name="type_verifikasi" value="terverifikasi">
                    ✔ Validasi Sekarang
                </button>
                <button type="submit" class="btn btn-danger" name="type_verifikasi" value="ditolak">
                    ❌ Tolak
                </button>
            </div>
        </div>
    </form>
@endsection

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    function validasiDokumen() {
        Swal.fire({
            icon: 'success',
            title: 'Sukses',
            text: 'Dokumen berhasil divalidasi!',
            confirmButtonText: 'OK',
            confirmButtonColor: '#6C5DD3',
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "{{ route('valid-serkom') }}";
            }
        });
    }
</script>
