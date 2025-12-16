@extends('layout/app')

@section('content')
    <div class="container-fluid">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h1 class="h3 mb-2 text-gray-800 font-weight-bold">
                    <i class="fas fa-edit text-warning mr-2"></i>
                    Edit {{ $title }}
                </h1>
            </div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0 bg-light">
                    <li class="breadcrumb-item">
                        <a href="{{ route('Sertifikasi-komp-fti') }}" class="text-primary">
                            <i class="fas fa-home"></i> Publikasi Karya Mahasiswa
                        </a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">Edit Data Publikasi</li>
                </ol>
            </nav>
        </div>

        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="card shadow-lg border-0">
                    <div class="card-header bg-gradient-primary text-white py-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="mb-0 font-weight-bold">
                                <i class="fas fa-edit mr-2"></i>
                                Form Edit Data Publikasi Karya Mahasiswa
                            </h5>
                            <a href="{{ route('Sertifikasi-komp-fti') }}" class="btn btn-light btn-sm rounded-pill px-3">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="progress mb-4" style="height: 6px;">
                            <div class="progress-bar bg-gradient-primary" role="progressbar" style="width: 0%"
                                id="formProgress"></div>
                        </div>

                        @if ($errors->any())
                            <div class="alert alert-danger border-0 shadow-sm mb-4">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-exclamation-triangle fa-2x text-danger mr-3"></i>
                                    <div>
                                        <h6 class="alert-heading mb-1">Terdapat kesalahan input!</h6>
                                        <ul class="mb-0 small">
                                            @foreach ($errors->all() as $error)
                                                <li>{{ $error }}</li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <form action="{{ route('Sertifikasi-komp-fti.update', $karya->id) }}" method="POST"
                            autocomplete="off" enctype="multipart/form-data" id="karyaForm">
                            @csrf
                            @method('PUT') {{-- Method spoofing untuk update --}}

                            <div class="form-section mb-4">
                                <div class="section-header mb-3">
                                    <h6 class="text-primary font-weight-bold border-bottom border-primary pb-2">
                                        <i class="fas fa-user mr-2"></i>
                                        Data Mahasiswa
                                    </h6>
                                </div>
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nm_mhs" class="form-label font-weight-semi-bold">
                                            <i class="fas fa-user-graduate text-primary mr-1"></i>
                                            Nama Lengkap Mahasiswa
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0">
                                                    <i class="fas fa-user text-muted"></i>
                                                </span>
                                            </div>
                                            <input type="text" name="nm_mhs" id="nm_mhs"
                                                class="form-control border-left-0 @error('nm_mhs') is-invalid @enderror"
                                                value="{{ old('nm_mhs', $karya->nm_mhs) }}"
                                                placeholder="Masukkan nama lengkap mahasiswa" required>
                                            @error('nm_mhs')
                                                <div class="invalid-feedback">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-3">
                                        <label for="nim" class="form-label font-weight-semi-bold">
                                            <i class="fas fa-id-card text-primary mr-1"></i>
                                            NIM Mahasiswa
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0">
                                                    <i class="fas fa-id-badge text-muted"></i>
                                                </span>
                                            </div>
                                            <input type="text" name="nim" id="nim"
                                                class="form-control border-left-0 @error('nim') is-invalid @enderror"
                                                value="{{ old('nim', $karya->nim ?? '') }}"
                                                placeholder="Masukkan NIM mahasiswa" required>
                                            @error('nim')
                                                <div class="invalid-feedback">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="tahun" class="form-label font-weight-semi-bold">
                                            <i class="fas fa-calendar-alt text-primary mr-1"></i>
                                            Tahun Akademik
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0">
                                                    <i class="fas fa-calendar text-muted"></i>
                                                </span>
                                            </div>
                                            <input type="text" name="tahun" id="tahun"
                                                class="form-control border-left-0 @error('tahun') is-invalid @enderror"
                                                value="{{ old('tahun', $karya->tahun) }}" placeholder="Contoh: 2024"
                                                required>
                                            @error('tahun')
                                                <div class="invalid-feedback">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="form-section mb-4">
                                <div class="section-header mb-3">
                                    <h6 class="text-primary font-weight-bold border-bottom border-primary pb-2">
                                        <i class="fas fa-book mr-2"></i>
                                        Informasi Karya/Publikasi
                                    </h6>
                                </div>
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="judul_karya" class="form-label font-weight-semi-bold">
                                            <i class="fas fa-file-alt text-primary mr-1"></i>
                                            Judul Publikasi/Karya
                                            <span class="text-danger">*</span>
                                        </label>
                                        <div class="input-group">
                                            <div class="input-group-prepend">
                                                <span class="input-group-text bg-light border-right-0">
                                                    <i class="fas fa-heading text-muted"></i>
                                                </span>
                                            </div>
                                            <input type="text" name="judul_karya" id="judul_karya"
                                                class="form-control border-left-0 @error('judul_karya') is-invalid @enderror"
                                                value="{{ old('judul_karya', $karya->judul_karya) }}"
                                                placeholder="Masukkan judul lengkap karya/publikasi" required>
                                            @error('judul_karya')
                                                <div class="invalid-feedback">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                                </div>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="form-row">
                                        <div class="form-group col-md-6">
                                            <label for="kegiatan" class="font-weight-bold">Jenis Kegiatan <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" name="kegiatan" id="kegiatan" class="form-control"
                                                value="Sertifikasi Kompetensi Mahasiswa" readonly>
                                            <small class="form-text text-muted">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Kegiatan ini bersifat tetap.
                                            </small>
                                        </div>

                                        <div class="form-group col-md-6">
                                            <label for="tingkatan" class="font-weight-bold">Tingkatan Sertifikasi <span
                                                    class="text-danger">*</span></label>
                                            <select name="tingkatan" id="tingkatan"
                                                class="form-control @error('tingkatan') is-invalid @enderror" required>
                                                <option value="">-- Pilih Tingkatan --</option>
                                                <option value="internasional"
                                                    {{ $karya->tingkatan == 'internasional' ? 'selected' : '' }}>🌍
                                                    Internasional</option>
                                                <option value="nasional"
                                                    {{ $karya->tingkatan == 'nasional' ? 'selected' : '' }}>🇮🇩 Nasional
                                                </option>
                                                <option value="lokal"
                                                    {{ $karya->tingkatan == 'lokal' ? 'selected' : '' }}>🏘️ Lokal</option>
                                            </select>
                                            @error('tingkatan')
                                                <div class="invalid-feedback">{{ $message }}</div>
                                            @enderror
                                            <small class="form-text text-muted">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                Pilih tingkatan sertifikasi yang sesuai
                                            </small>
                                        </div>
                                    </div>


                                    <div class="form-section mb-4">
                                        <div class="section-header mb-3">
                                            <h6 class="text-primary font-weight-bold border-bottom border-primary pb-2">
                                                <i class="fas fa-cloud-upload-alt mr-2"></i>
                                                Upload Dokumen Pendukung
                                            </h6>
                                        </div>
                                        <div
                                            class="upload-area border-2 border-dashed border-primary rounded p-4 text-center bg-light">
                                            <div class="upload-icon mb-3">
                                                <i class="fas fa-cloud-upload-alt fa-3x text-primary"></i>
                                            </div>
                                            <label for="file_upload" class="form-label font-weight-semi-bold mb-2">
                                                <span class="text-primary">Klik untuk upload</span> atau drag & drop file
                                            </label>
                                            <input type="file" name="file_upload" id="file_upload"
                                                class="form-control @error('file_upload') is-invalid @enderror"
                                                style="display: none;" accept=".pdf,.docx,.jpg,.jpeg">
                                            <div class="upload-info">
                                                <p class="text-muted mb-1">
                                                    <i class="fas fa-file-pdf text-danger mr-1"></i>PDF,
                                                    <i class="fas fa-file-word text-primary mr-1"></i>DOCX,
                                                    <i class="fas fa-file-image text-success mr-1"></i>JPG/JPEG
                                                </p>
                                                <small class="text-muted">Maksimal ukuran file: 2MB</small>
                                            </div>
                                            <div id="file-name" class="mt-2 text-success font-weight-bold"
                                                style="display: none;">
                                                <i class="fas fa-check-circle mr-1"></i>
                                                <span id="file-name-text"></span>
                                            </div>
                                            @error('file_upload')
                                                <div class="invalid-feedback d-block">
                                                    <i class="fas fa-exclamation-circle mr-1"></i>{{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        @if ($karya->file_upload)
                                            <div class="mt-3 text-muted">
                                                <i class="fas fa-paperclip mr-1"></i>
                                                <strong>File saat ini:</strong>
                                                <a href="{{ Storage::url($karya->file_upload) }}" target="_blank">
                                                    {{ Str::after($karya->file_upload, 'karya-mahasiswa/') }}
                                                </a>
                                            </div>
                                            <small class="form-text text-muted">Kosongkan bagian upload jika tidak ingin
                                                mengubah file.</small>
                                        @endif
                                    </div>

                                    <div class="form-actions">
                                        <hr class="my-4">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="text-muted small">
                                                <i class="fas fa-info-circle mr-1"></i>
                                                <span class="text-danger">*</span> Wajib diisi
                                            </div>
                                            <div class="btn-group">
                                                <a href="{{ route('Sertifikasi-komp-fti') }}"
                                                    class="btn btn-outline-secondary mr-2">
                                                    <i class="fas fa-times mr-1"></i>
                                                    Batal
                                                </a>
                                                <button type="submit" class="btn btn-primary btn-lg px-4"
                                                    id="submitBtn">
                                                    <i class="fas fa-save mr-2"></i>
                                                    Simpan Perubahan
                                                    <div class="spinner-border spinner-border-sm ml-2" id="loadingSpinner"
                                                        style="display: none;">
                                                    </div>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // File Upload Enhancement
            const fileInput = document.getElementById('file_upload');
            const uploadArea = document.querySelector('.upload-area');
            const fileName = document.getElementById('file-name');
            const fileNameText = document.getElementById('file-name-text');
            const form = document.getElementById('karyaForm');
            const submitBtn = document.getElementById('submitBtn');
            const loadingSpinner = document.getElementById('loadingSpinner');
            const progressBar = document.getElementById('formProgress');

            // Click to upload
            uploadArea.addEventListener('click', function() {
                fileInput.click();
            });

            // Drag & Drop functionality
            uploadArea.addEventListener('dragover', function(e) {
                e.preventDefault();
                uploadArea.classList.add('border-success', 'bg-success');
                uploadArea.classList.remove('border-primary', 'bg-light');
            });

            uploadArea.addEventListener('dragleave', function(e) {
                e.preventDefault();
                uploadArea.classList.remove('border-success', 'bg-success');
                uploadArea.classList.add('border-primary', 'bg-light');
            });

            uploadArea.addEventListener('drop', function(e) {
                e.preventDefault();
                uploadArea.classList.remove('border-success', 'bg-success');
                uploadArea.classList.add('border-primary', 'bg-light');

                const files = e.dataTransfer.files;
                if (files.length > 0) {
                    fileInput.files = files;
                    displayFileName(files[0]);
                }
            });

            // File input change
            fileInput.addEventListener('change', function() {
                if (this.files.length > 0) {
                    displayFileName(this.files[0]);
                }
            });

            function displayFileName(file) {
                const maxSize = 2 * 1024 * 1024; // 2MB
                if (file.size > maxSize) {
                    alert('Ukuran file terlalu besar! Maksimal 2MB.');
                    fileInput.value = '';
                    return;
                }

                fileNameText.textContent = file.name;
                fileName.style.display = 'block';
                updateProgress();
            }

            // Form Progress Update
            function updateProgress() {
                const inputs = form.querySelectorAll('input[required], select[required]');
                let filledInputs = 0;

                inputs.forEach(input => {
                    if (input.value.trim() !== '') {
                        filledInputs++;
                    }
                });

                const progress = (filledInputs / inputs.length) * 100;
                progressBar.style.width = progress + '%';

                if (progress === 100) {
                    progressBar.classList.add('bg-success');
                    progressBar.classList.remove('bg-gradient-primary');
                } else {
                    progressBar.classList.remove('bg-success');
                    progressBar.classList.add('bg-gradient-primary');
                }
            }

            // Real-time progress update
            form.addEventListener('input', updateProgress);
            form.addEventListener('change', updateProgress);

            // Form submission with loading state
            form.addEventListener('submit', function() {
                submitBtn.disabled = true;
                loadingSpinner.style.display = 'inline-block';
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin mr-2"></i>Menyimpan...';
            });

            // Auto-format year input
            document.getElementById('tahun').addEventListener('input', function() {
                this.value = this.value.replace(/\D/g, '');
                if (this.value.length > 4) {
                    this.value = this.value.slice(0, 4);
                }
            });

            // Initialize progress
            updateProgress();
        });
    </script>

    <!-- Enhanced CSS -->
    <style>
        .bg-gradient-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        .form-section {
            background: #f8f9fa;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
        }

        .section-header h6 {
            color: #495057;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 2px solid #e9ecef;
        }

        .upload-area {
            cursor: pointer;
            transition: all 0.3s ease;
            min-height: 120px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
        }

        .upload-area:hover {
            background-color: #e3f2fd !important;
            border-color: #2196f3 !important;
        }

        .upload-area.bg-success {
            background-color: #d4edda !important;
        }

        .form-control:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .input-group-text {
            background-color: #f8f9fa;
            border-color: #dee2e6;
        }

        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
            transition: all 0.3s ease;
        }

        .btn-primary:hover {
            background: linear-gradient(135deg, #5a67d8 0%, #6b46c1 100%);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(102, 126, 234, 0.3);
        }

        .card {
            border-radius: 15px;
            overflow: hidden;
        }

        .progress {
            background-color: #e9ecef;
            border-radius: 10px;
        }

        .progress-bar {
            transition: width 0.6s ease;
        }

        .breadcrumb {
            border-radius: 10px;
        }

        .form-label {
            color: #495057;
            margin-bottom: 8px;
        }

        .font-weight-semi-bold {
            font-weight: 600;
        }

        .invalid-feedback {
            display: block;
        }

        @media (max-width: 768px) {
            .form-section {
                padding: 15px;
            }

            .upload-area {
                min-height: 100px;
            }

            .btn-group {
                flex-direction: column;
                width: 100%;
            }

            .btn-group .btn {
                margin-bottom: 10px;
            }
        }
    </style>
@endsection
