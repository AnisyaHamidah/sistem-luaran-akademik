@extends('layout/app')

@section('content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-edit mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header bg-primary">
            <a href="{{ route('dok-rek') }}" class="btn btn-sm btn-success">
                <i class="fas fa-arrow-left mr-2"></i>
                Kembali</a>
        </div>

        <div class="card-body">
            <!-- Display validation errors -->
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('dok-rek.update', $dokRek->id) }}" method="post" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="nomor_dokumen" class="form-label">Nomor Dokumen</label>
                        <input type="text" name="nomor_dokumen" class="form-control @error('nomor_dokumen') is-invalid @enderror"
                               value="{{ old('nomor_dokumen', $dokRek->nomor_dokumen) }}" required>
                        @error('nomor_dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="nama_dokumen" class="form-label">Nama Dokumen</label>
                        <input type="text" name="nama_dokumen" class="form-control @error('nama_dokumen') is-invalid @enderror"
                               value="{{ old('nama_dokumen', $dokRek->nama_dokumen) }}" required>
                        @error('nama_dokumen')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="di_upload" class="form-label">Di Upload Oleh</label>
                    <select name="di_upload" class="form-control @error('di_upload') is-invalid @enderror" required>
                        <option disabled>-- Pilih Unit --</option>
                        <option value="Rektorat" {{ old('di_upload', $dokRek->di_upload) == 'Rektorat' ? 'selected' : '' }}>Rektorat</option>
                        <option value="Fakultas" {{ old('di_upload', $dokRek->di_upload) == 'Fakultas' ? 'selected' : '' }}>Fakultas</option>
                        <option value="Prodi" {{ old('di_upload', $dokRek->di_upload) == 'Prodi' ? 'selected' : '' }}>Prodi</option>
                    </select>
                    @error('di_upload')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="tanggal_upload" class="form-label">Tanggal Upload</label>
                        <input type="date" name="tanggal_upload" class="form-control @error('tanggal_upload') is-invalid @enderror"
                               value="{{ old('tanggal_upload', $dokRek->tanggal_upload) }}" required>
                        @error('tanggal_upload')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="tanggal_pengesahan" class="form-label">Tanggal Pengesahan</label>
                        <input type="date" name="tanggal_pengesahan" class="form-control @error('tanggal_pengesahan') is-invalid @enderror"
                               value="{{ old('tanggal_pengesahan', $dokRek->tanggal_pengesahan) }}">
                        @error('tanggal_pengesahan')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select name="status" class="form-control @error('status') is-invalid @enderror" required>
                        <option disabled>-- Pilih Status --</option>
                        <option value="belum_validasi" {{ old('status', $dokRek->status) == 'belum_validasi' ? 'selected' : '' }}>Belum Di Validasi</option>
                        <option value="validasi" {{ old('status', $dokRek->status) == 'validasi' ? 'selected' : '' }}>Sudah Di Validasi</option>
                        <option value="ditolak" {{ old('status', $dokRek->status) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                    @error('status')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="deskripsi" class="form-label">Deskripsi</label>
                    <textarea name="deskripsi" class="form-control @error('deskripsi') is-invalid @enderror" rows="3"
                              placeholder="Masukkan deskripsi dokumen (opsional)">{{ old('deskripsi', $dokRek->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-4">
                    <label for="lampiran" class="form-label font-weight-bold d-block">
                        <i class="fas fa-paperclip text-primary me-2"></i> Upload Dokumen Pendukung
                    </label>

                    @if($dokRek->file_path)
                        <div class="mb-2">
                            <small class="text-muted">File saat ini: </small>
                            <a href="{{ asset($dokRek->file_path) }}" target="_blank" class="text-primary">
                                <i class="fas fa-file mr-1"></i>
                                {{ basename($dokRek->file_path) }}
                            </a>
                        </div>
                    @endif

                    <input type="file" name="lampiran" id="lampiran" class="form-control @error('lampiran') is-invalid @enderror"
                        style="padding: 10px; height: 48px;" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                    <small class="form-text text-muted mt-1">
                        Format: .pdf, .doc, .docx, .jpg, .jpeg, .png | Maks. ukuran 10MB
                        @if($dokRek->file_path)
                            <br><span class="text-warning">Kosongkan jika tidak ingin mengubah file</span>
                        @endif
                    </small>
                    @error('lampiran')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="text-left">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save mr-2"></i>
                        Update
                    </button>
                    <a href="{{ route('dok-rek') }}" class="btn btn-secondary ml-2">
                        <i class="fas fa-times mr-2"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
