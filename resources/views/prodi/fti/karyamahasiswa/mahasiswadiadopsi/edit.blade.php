@extends('layout/app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit mr-2"></i>{{ $title }}
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('mahasiswa-diadopsi-fti') }}">Mahasiswa yg diadopsi</a>
                </li>
                <li class="breadcrumb-item active">Edit Data</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card shadow">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-edit mr-2"></i>Form Edit Data Karya Mahasiswa
                    </h6>
                    <a href="{{ route('mahasiswa-diadopsi-fti') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali
                    </a>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <h6><i class="fas fa-exclamation-triangle mr-2"></i>Terdapat kesalahan:</h6>
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('mahasiswa-diadopsi-fti.update', $karya->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group">
                            <label for="nm_mhs" class="font-weight-bold">Nama Lengkap Mahasiswa <span class="text-danger">*</span></label>
                            <input type="text" name="nm_mhs" id="nm_mhs"
                                class="form-control @error('nm_mhs') is-invalid @enderror"
                                value="{{ old('nm_mhs', $karya->nm_mhs) }}"
                                placeholder="Masukkan Nama Lengkap Mahasiswa" required>
                            @error('nm_mhs')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="tahun" class="font-weight-bold">Tahun Akademik <span class="text-danger">*</span></label>
                            <input type="text" name="tahun" id="tahun"
                                class="form-control @error('tahun') is-invalid @enderror"
                                value="{{ old('tahun', $karya->tahun) }}"
                                placeholder="Masukkan Tahun Akademik" required>
                            @error('tahun')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="judul_karya" class="font-weight-bold">Judul Karya <span class="text-danger">*</span></label>
                            <input type="text" name="judul_karya" id="judul_karya"
                                class="form-control @error('judul_karya') is-invalid @enderror"
                                value="{{ old('judul_karya', $karya->judul_karya) }}"
                                placeholder="Masukkan Judul Karya" required>
                            @error('judul_karya')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="kegiatan" class="font-weight-bold">Jenis Kegiatan <span class="text-danger">*</span></label>
                            <select name="kegiatan" id="kegiatan"
                                class="form-control @error('kegiatan') is-invalid @enderror" required>
                                <option value="">-- Pilih Jenis Kegiatan --</option>
                                <option value="Produk" {{ old('kegiatan', $karya->kegiatan) == 'Produk' ? 'selected' : '' }}>📝 Produk</option>
                                <option value="Jasa" {{ old('kegiatan', $karya->kegiatan) == 'Jasa' ? 'selected' : '' }}>🛠️ Jasa</option>
                            </select>
                            @error('kegiatan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="file_upload" class="font-weight-bold">Upload File Karya</label>
                            <input type="file" name="file_upload" id="file_upload"
                                class="form-control-file @error('file_upload') is-invalid @enderror"
                                accept=".pdf,.docx,.jpg,.jpeg">
                            @if ($karya->file_upload)
                                <small class="form-text text-muted">
                                    <i class="fas fa-paperclip mr-1"></i> File saat ini:
                                    <a href="{{ Storage::url($karya->file_upload) }}" target="_blank">
                                        {{ Str::after($karya->file_upload, 'karya-mahasiswa/') }}
                                    </a>
                                </small>
                            @endif
                            @error('file_upload')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="form-group text-right">
                            <a href="{{ route('mahasiswa-diadopsi-fti') }}" class="btn btn-secondary">
                                <i class="fas fa-times mr-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i>Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-lightbulb mr-2"></i>Panduan Pengisian
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">👨‍🎓 Nama Mahasiswa</h6>
                        <p class="small text-muted">Isi sesuai dengan nama lengkap yang terdaftar di kampus.</p>
                    </div>

                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">📅 Tahun Akademik</h6>
                        <p class="small text-muted">Masukkan tahun kegiatan dilakukan. Contoh: 2025</p>
                    </div>

                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">🎨 Judul Karya</h6>
                        <p class="small text-muted">Masukkan judul publikasi atau karya dengan lengkap dan sesuai.</p>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Catatan!</strong>
                        <ul class="mb-0 mt-2 small">
                            <li>File maksimal 2MB</li>
                            <li>Pastikan format file sesuai</li>
                            <li>Periksa kembali data sebelum simpan</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
