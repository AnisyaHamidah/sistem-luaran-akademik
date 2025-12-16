@extends('layout/app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-edit mr-2"></i>
            {{ $title }}
        </h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('cpl-dosen') }}">Target Rekognisi</a></li>
                <li class="breadcrumb-item active" aria-current="page">Edit Data</li>
            </ol>
        </nav>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="card shadow">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Formulir Edit Data Target CPL BPM</h6>
                    <a href="{{ route('cpl-dosen') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-arrow-left mr-1"></i>
                        Kembali
                    </a>
                </div>

                <div class="card-body">
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <strong>Terdapat kesalahan pada input:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('cpl-dosen.update', $cplDosen->id) }}" method="POST"
                        enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <!-- Tahun Akademik -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tahun_akademik" class="form-label fw-bold">Tahun Akademik <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('tahun_akademik') is-invalid @enderror"
                                        id="tahun_akademik" name="tahun_akademik"
                                        value="{{ $cplDosen->masterCpl->tahun_akademik }}" readonly

                                        placeholder="Contoh: 2024/2025" required>
                                    @error('tahun_akademik')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-info-circle mr-1"></i>
                                        Ketik 8 digit tahun, slash (/) akan ditambahkan otomatis
                                    </small>
                                </div>
                            </div>

                            <!-- Program Studi -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="program_studi" class="form-label fw-bold">Program Studi <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('program_studi') is-invalid @enderror"
                                        id="program_studi" name="program_studi"
                                        value="{{ old('program_studi', $cplDosen->program_studi) }}"
                                        placeholder="Masukkan program studi" required>
                                    @error('program_studi')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-graduation-cap mr-1"></i>
                                        Masukkan nama program studi lengkap
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Mata Kuliah -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mata_kuliah" class="form-label fw-bold">Mata Kuliah <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('mata_kuliah') is-invalid @enderror"
                                        id="mata_kuliah" name="mata_kuliah"
                                        value="{{ old('mata_kuliah', $cplDosen->mata_kuliah) }}"
                                        placeholder="Masukkan mata kuliah" required>
                                    @error('mata_kuliah')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-book mr-1"></i>
                                        Masukkan nama mata kuliah lengkap
                                    </small>
                                </div>
                            </div>

                            <!-- Target Pencapaian -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="target_pencapaian" class="form-label fw-bold">Target Pencapaian (%) <span
                                            class="text-danger">*</span></label>
                                    <input type="number"
                                        class="form-control @error('target_pencapaian') is-invalid @enderror"
                                        id="target_pencapaian" name="target_pencapaian"
                                        value="{{ old('target_pencapaian', $cplDosen->target_pencapaian) }}"
                                        placeholder="0-100" min="0" max="100" step="0.1" required>
                                    @error('target_pencapaian')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-target mr-1"></i>
                                        Masukkan persentase target (0-100)
                                    </small>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <!-- Ketercapaian -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="ketercapaian" class="form-label fw-bold">Ketercapaian (%)</label>
                                    <input type="number" class="form-control @error('ketercapaian') is-invalid @enderror"
                                        id="ketercapaian" name="ketercapaian"
                                        value="{{ old('ketercapaian', $cplDosen->ketercapaian) }}" placeholder="0-100"
                                        min="0" max="100" step="0.1">
                                    @error('ketercapaian')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">
                                        <i class="fas fa-chart-line mr-1"></i>
                                        Masukkan persentase ketercapaian aktual (0-100)
                                    </small>
                                </div>
                            </div>

                            <!-- Dokumen Pendukung -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dokumen_pendukung" class="form-label fw-bold">Dokumen Pendukung</label>
                                    <input type="file"
                                        class="form-control @error('dokumen_pendukung') is-invalid @enderror"
                                        id="dokumen_pendukung" name="dokumen_pendukung"
                                        accept=".pdf,.doc,.docx,.xls,.xlsx,.jpg,.jpeg,.png">
                                    <small class="form-text text-muted">
                                        <i class="fas fa-file-upload mr-1"></i>
                                        Format: PDF, DOC, DOCX, JPG, JPEG, PNG. Maks: 5MB
                                    </small>
                                    @error('dokumen_pendukung')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- Link Tautan (YouTube, Drive, dll) -->
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="link" class="form-label fw-bold">Link Tautan</label>
                                <input type="url" class="form-control @error('link') is-invalid @enderror"
                                    id="link" name="link" value="{{ old('link', $cplDosen->link) }}"
                                    placeholder="Contoh: https://xxxxxxx.com/..." pattern="https?://.+">
                                @error('link')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    <i class="fas fa-link mr-1"></i>
                                    Masukkan tautan eksternal.
                                </small>
                            </div>
                        </div>


                        <!-- Keterangan -->
                        <div class="form-group">
                            <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                            <textarea class="form-control @error('keterangan') is-invalid @enderror" id="keterangan" name="keterangan"
                                rows="3" placeholder="Masukkan keterangan (opsional)">{{ old('keterangan', $cplDosen->keterangan) }}</textarea>
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">
                                <i class="fas fa-sticky-note mr-1"></i>
                                Maksimal 500 karakter
                            </small>
                        </div>

                        <!-- Tombol Action -->
                        <div class="form-group mt-4">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save mr-1"></i> Update Data
                            </button>
                            <a href="{{ route('cpl-dosen') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left mr-1"></i> Kembali
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        {{-- Sidebar dengan informasi bantuan --}}
        <div class="col-lg-4">
            <div class="card shadow">
                <div class="card-header py-3 bg-info">
                    <h6 class="m-0 font-weight-bold text-white">
                        <i class="fas fa-info-circle mr-2"></i>
                        Petunjuk Edit
                    </h6>
                </div>
                <div class="card-body">
                    <p class="small text-muted">
                        Silakan ubah data yang diperlukan pada formulir di samping. Pastikan semua kolom yang wajib diisi
                        (<span class="text-danger">*</span>) tidak dikosongkan.
                    </p>
                    <div class="alert alert-light mt-3">
                        <i class="fas fa-lightbulb mr-2 text-warning"></i>
                        <strong>Tips:</strong> Setelah selesai, klik tombol "Update Data" untuk menyimpan perubahan atau
                        "Batal" untuk kembali tanpa menyimpan.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        $(document).ready(function() {
            // Auto-format tahun akademik with slash
            $('#tahun_akademik').on('input', function(e) {
                let value = $(this).val().replace(/[^\d]/g, '');
                if (value.length > 8) {
                    value = value.slice(0, 8);
                }
                if (value.length > 4) {
                    value = value.slice(0, 4) + '/' + value.slice(4);
                }
                $(this).val(value);
            });
        });
    </script>
@endpush

@push('styles')
    {{-- Styling dipertahankan dan tidak diubah --}}
    <style>
        .card {
            border: none;
            border-radius: 10px;
        }

        .form-label {
            color: #5a5c69;
            margin-bottom: 0.5rem;
        }

        .form-control:focus {
            border-color: #4e73df;
            box-shadow: 0 0 0 0.2rem rgba(78, 115, 223, 0.25);
        }

        .btn-primary {
            background: linear-gradient(45deg, #4e73df, #224abe);
            border: none;
            border-radius: 5px;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #224abe, #4e73df);
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .alert {
            border-radius: 8px;
            border: none;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
        }

        .input-group-text {
            background-color: #f8f9fc;
            border-color: #d1d3e2;
        }

        .text-danger {
            color: #e74a3b !important;
        }

        @media (max-width: 768px) {
            .d-sm-flex {
                flex-direction: column !important;
            }

            .breadcrumb {
                margin-top: 1rem;
            }
        }
    </style>
@endpush
