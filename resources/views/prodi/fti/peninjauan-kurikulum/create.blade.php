@extends('layout/app')

@section('content')
<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">
        <i class="fas fa-plus mr-2"></i>Tambah Dokumen Peninjauan Kurikulum
    </h1>
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route ('peninjauan-ftiCreate') }}">Peninjauan Kurikulum</a></li>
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
                <a href="{{ route ('peninjauan-ftiCreate') }}" class="btn btn-sm btn-outline-secondary">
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

                {{-- Form --}}
                <form method="POST" enctype="multipart/form-data">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="nomor_dokumen" class="font-weight-bold">Nomor Dokumen <span class="text-danger">*</span></label>
                            <input type="text" id="nomor_dokumen" name="nomor_dokumen" class="form-control" placeholder="Contoh: DOK-001/2025" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="nama_dokumen" class="font-weight-bold">Nama Dokumen <span class="text-danger">*</span></label>
                            <select id="nama_dokumen" name="nama_dokumen" class="form-control" required>
                                <option value="">-- Pilih Nama Dokumen --</option>
                                <option value="Pedoman Akademik">Pedoman Akademik</option>
                                <option value="SOP Pengajuan">SOP Pengajuan</option>
                                <option value="Surat Keputusan">Surat Keputusan</option>
                            </select>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="di_upload" class="font-weight-bold">Unit Pengunggah <span class="text-danger">*</span></label>
                            <select id="di_upload" name="di_upload" class="form-control" required>
                                <option value="">-- Pilih Unit --</option>
                                <option value="Rektorat">Rektorat</option>
                                <option value="Fakultas">Fakultas</option>
                                <option value="Prodi">Program Studi</option>
                            </select>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="tanggal_upload" class="font-weight-bold">Tanggal Upload <span class="text-danger">*</span></label>
                            <input type="date" id="tanggal_upload" name="tanggal_upload" class="form-control" required>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="tanggal_pengesahan" class="font-weight-bold">Tanggal Pengesahan</label>
                            <input type="date" id="tanggal_pengesahan" name="tanggal_pengesahan" class="form-control">
                            <small class="form-text text-muted">
                                <i class="fas fa-info-circle mr-1"></i>Opsional - Diisi jika dokumen sudah disahkan
                            </small>
                        </div>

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

                    <div class="mb-4">
                        <label for="lampiran" class="font-weight-bold">
                            <i class="fas fa-paperclip text-primary mr-1"></i>Upload Dokumen
                        </label>
                        <input type="file" id="lampiran" name="lampiran" class="form-control-file" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png">
                        <small class="form-text text-muted">
                            <i class="fas fa-info-circle mr-1"></i>
                            Format: PDF, DOC, DOCX, JPG, JPEG, PNG (Maks 10MB)
                        </small>
                    </div>

                    <div class="form-group text-right">
                        <a href="#" class="btn btn-secondary mr-2">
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
                    <p class="small text-muted">Gunakan format: DOK-XXX/YYYY<br>Contoh: DOK-001/2025</p>
                </div>
                <div class="mb-3">
                    <h6 class="font-weight-bold text-primary">📄 Nama Dokumen</h6>
                    <p class="small text-muted">Pilih dari daftar yang tersedia.</p>
                </div>
                <div class="mb-3">
                    <h6 class="font-weight-bold text-primary">🏢 Unit Pengunggah</h6>
                    <p class="small text-muted">Pilih unit yang bertanggung jawab.</p>
                </div>
                <div class="mb-3">
                    <h6 class="font-weight-bold text-primary">📅 Tanggal</h6>
                    <p class="small text-muted">
                        <strong>Upload:</strong> Tanggal input<br>
                        <strong>Pengesahan:</strong> Jika sudah disahkan
                    </p>
                </div>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle mr-2"></i>
                    <strong>Penting!</strong>
                    <ul class="mb-0 mt-2 small">
                        <li>Dokumen berstatus "Menunggu Validasi"</li>
                        <li>Admin akan memproses dokumen Anda</li>
                    </ul>
                </div>
                <div class="alert alert-info">
                    <i class="fas fa-question-circle mr-2"></i>
                    <strong>Butuh Bantuan?</strong>
                    <p class="mb-0 small">Hubungi admin jika ada kendala pengisian form.</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.querySelector('form').addEventListener('submit', function() {
        const btn = document.getElementById('submitBtn');
        btn.innerHTML = '<i class="fas fa-spinner fa-spin mr-1"></i>Menyimpan...';
        btn.disabled = true;
    });

    document.getElementById('nomor_dokumen').addEventListener('input', function(e) {
        let value = e.target.value.toUpperCase();
        if (value.includes('DOK-') && !value.includes('/')) {
            if (value.length >= 7) {
                const year = new Date().getFullYear();
                value += '/' + year;
                e.target.value = value;
            }
        }
    });

    document.getElementById('lampiran').addEventListener('change', function(e) {
        const file = e.target.files[0];
        if (file) {
            const fileSize = (file.size / 1024 / 1024).toFixed(2);
            const fileName = file.name;
            const preview = document.createElement('div');
            preview.className = 'mt-2 p-2 bg-light border rounded';
            preview.innerHTML = `<small class="text-muted"><i class="fas fa-file mr-1"></i><strong>${fileName}</strong> (${fileSize} MB)</small>`;
            const existingPreview = e.target.parentNode.querySelector('.mt-2');
            if (existingPreview) {
                existingPreview.remove();
            }
            e.target.parentNode.appendChild(preview);
        }
    });
</script>
@endsection
