@extends('layout/app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-plus mr-2"></i>{{ $title }}
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="{{ route('dok-rek') }}">Dokumen Kebijakan</a>
                </li>
                <li class="breadcrumb-item active">Tambah Dokumen</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-xl-8">
            <div class="card shadow">
                <div class="card-header py-3 d-flex align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-file-plus mr-2"></i>Form Input Dokumen
                    </h6>
                    <a href="{{ route('dok-rek') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>Kembali
                    </a>
                </div>

                <div class="card-body">
                    {{-- Info Alert --}}
                    <div class="alert alert-info border-left-info">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x text-info mr-3"></i>
                            <div>
                                <h6 class="font-weight-bold mb-1">Informasi Penting</h6>
                                <p class="mb-0">Dokumen akan otomatis berstatus <strong>"Menunggu Validasi"</strong> setelah disubmit dan akan diproses oleh admin.</p>
                            </div>
                        </div>
                    </div>

                    {{-- Error Alert --}}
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

                    {{-- Form --}}
                    <form action="{{ route('dok-rek.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="row">
                            {{-- Nomor Dokumen --}}
                            <div class="col-md-6 mb-3">
                                <label for="nomor_dokumen" class="font-weight-bold">
                                    Nomor Dokumen <span class="text-danger">*</span>
                                </label>
                                <input type="text"
                                       name="nomor_dokumen"
                                       id="nomor_dokumen"
                                       class="form-control @error('nomor_dokumen') is-invalid @enderror"
                                       value="{{ old('nomor_dokumen') }}"
                                       placeholder="Contoh: DOK-001/2025"
                                       required>
                                @error('nomor_dokumen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Nama Dokumen --}}
                            <div class="col-md-6 mb-3">
                                <label for="nama_dokumen" class="font-weight-bold">
                                    Nama Dokumen <span class="text-danger">*</span>
                                </label>
                                <select name="nama_dokumen"
                                        id="nama_dokumen"
                                        class="form-control @error('nama_dokumen') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Nama Dokumen --</option>
                                    @foreach ($masterDokumens as $dokumen)
                                        <option value="{{ $dokumen->nama }}"
                                                {{ old('nama_dokumen') == $dokumen->nama ? 'selected' : '' }}>
                                            {{ $dokumen->nama }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('nama_dokumen')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- Unit Pengunggah --}}
                            <div class="col-md-6 mb-3">
                                <label for="di_upload" class="font-weight-bold">
                                    Unit Pengunggah <span class="text-danger">*</span>
                                </label>
                                <select name="di_upload"
                                        id="di_upload"
                                        class="form-control @error('di_upload') is-invalid @enderror"
                                        required>
                                    <option value="">-- Pilih Unit --</option>
                                    <option value="Rektorat" {{ old('di_upload') == 'Rektorat' ? 'selected' : '' }}>
                                        Rektorat
                                    </option>
                                    <option value="Fakultas" {{ old('di_upload') == 'Fakultas' ? 'selected' : '' }}>
                                        Fakultas
                                    </option>
                                    <option value="Prodi" {{ old('di_upload') == 'Prodi' ? 'selected' : '' }}>
                                        Program Studi
                                    </option>
                                </select>
                                @error('di_upload')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Tanggal Upload --}}
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_upload" class="font-weight-bold">
                                    Tanggal Upload <span class="text-danger">*</span>
                                </label>
                                <input type="date"
                                       name="tanggal_upload"
                                       id="tanggal_upload"
                                       class="form-control @error('tanggal_upload') is-invalid @enderror"
                                       value="{{ old('tanggal_upload', date('Y-m-d')) }}"
                                       required>
                                @error('tanggal_upload')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <div class="row">
                            {{-- Tanggal Pengesahan --}}
                            <div class="col-md-6 mb-3">
                                <label for="tanggal_pengesahan" class="font-weight-bold">
                                    Tanggal Pengesahan
                                </label>
                                <input type="date"
                                       name="tanggal_pengesahan"
                                       id="tanggal_pengesahan"
                                       class="form-control @error('tanggal_pengesahan') is-invalid @enderror"
                                       value="{{ old('tanggal_pengesahan') }}">
                                <small class="form-text text-muted">
                                    <i class="fas fa-info-circle mr-1"></i>Opsional - Diisi jika dokumen sudah disahkan
                                </small>
                                @error('tanggal_pengesahan')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- Status Info (Read-only) --}}
                            <div class="col-md-6 mb-3">
                                <label class="font-weight-bold text-muted">Status Dokumen</label>
                                <div class="form-control-plaintext bg-light border rounded p-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-clock text-warning fa-lg mr-2"></i>
                                        <div>
                                            <span class="font-weight-bold text-warning">Menunggu Validasi</span>
                                            <small class="d-block text-muted">Status otomatis setelah submit</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Upload Dokumen --}}
                        <div class="mb-4">
                            <label for="lampiran" class="font-weight-bold">
                                <i class="fas fa-paperclip text-primary mr-1"></i>Upload Dokumen
                            </label>
                            <input type="file"
                                   name="lampiran"
                                   id="lampiran"
                                   class="form-control-file @error('lampiran') is-invalid @enderror"
                                   accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle mr-1"></i>
                                Format yang diperbolehkan: PDF, DOC, DOCX, JPG, JPEG, PNG (Maksimal 10MB)
                            </small>
                            @error('lampiran')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Submit Buttons --}}
                        <div class="form-group text-right">
                            <a href="{{ route('dok-rek') }}" class="btn btn-secondary mr-2">
                                <i class="fas fa-times mr-1"></i>Batal
                            </a>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save mr-1"></i>Simpan Dokumen
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar Info --}}
        <div class="col-xl-4">
            <div class="card shadow">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-info">
                        <i class="fas fa-lightbulb mr-2"></i>Panduan Pengisian
                    </h6>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">📋 Nomor Dokumen</h6>
                        <p class="small text-muted">
                            Gunakan format: DOK-XXX/YYYY<br>
                            Contoh: DOK-001/2025
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">📄 Nama Dokumen</h6>
                        <p class="small text-muted">
                            Pilih dari daftar master dokumen yang sudah tersedia di sistem.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">🏢 Unit Pengunggah</h6>
                        <p class="small text-muted">
                            Pilih unit organisasi yang bertanggung jawab atas dokumen ini.
                        </p>
                    </div>

                    <div class="mb-3">
                        <h6 class="font-weight-bold text-primary">📅 Tanggal</h6>
                        <p class="small text-muted">
                            <strong>Upload:</strong> Tanggal dokumen diinput ke sistem<br>
                            <strong>Pengesahan:</strong> Tanggal resmi dokumen disahkan (jika ada)
                        </p>
                    </div>

                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Penting!</strong>
                        <ul class="mb-0 mt-2 small">
                            <li>Dokumen akan otomatis berstatus "Menunggu Validasi"</li>
                            <li>Admin akan melakukan review dan validasi</li>
                            <li>Anda akan menerima notifikasi hasil validasi</li>
                        </ul>
                    </div>

                    <div class="alert alert-info">
                        <i class="fas fa-question-circle mr-2"></i>
                        <strong>Butuh Bantuan?</strong>
                        <p class="mb-0 small">Hubungi admin sistem jika mengalami kesulitan dalam pengisian form.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Loading state untuk submit button
        document.querySelector('form').addEventListener('submit', function() {
            const btn = document.getElementById('submitBtn');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Menyimpan...';
            btn.disabled = true;
        });

        // Auto-format nomor dokumen
        document.getElementById('nomor_dokumen').addEventListener('input', function(e) {
            let value = e.target.value.toUpperCase();

            // Auto-add current year if not present
            if (value.includes('DOK-') && !value.includes('/')) {
                if (value.length >= 7) { // DOK-XXX
                    value += '/{{ date("Y") }}';
                    e.target.value = value;
                }
            }
        });

        // File upload preview
        document.getElementById('lampiran').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const fileSize = (file.size / 1024 / 1024).toFixed(2); // MB
                const fileName = file.name;

                // Create preview info
                const preview = document.createElement('div');
                preview.className = 'mt-2 p-2 bg-light border rounded';
                preview.innerHTML = `
                    <small class="text-muted">
                        <i class="fas fa-file mr-1"></i>
                        <strong>${fileName}</strong> (${fileSize} MB)
                    </small>
                `;

                // Remove existing preview
                const existingPreview = e.target.parentNode.querySelector('.mt-2');
                if (existingPreview) {
                    existingPreview.remove();
                }

                // Add new preview
                e.target.parentNode.appendChild(preview);
            }
        });
    </script>
@endsection
