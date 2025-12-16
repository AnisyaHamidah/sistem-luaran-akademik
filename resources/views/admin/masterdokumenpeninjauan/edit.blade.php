@extends('layout/app')

@section('content')
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-edit mr-2"></i>
        {{ $title }}
    </h1>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <div class="card shadow">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-file-alt mr-2"></i>
                Form Edit Master Dokumen
            </h6>
        </div>
        <div class="card-body">
            <form action="{{ route('master-dokumen-peninjauan.update', $dokumen->id) }}" method="POST" enctype="multipart/form-data" id="masterDokumenForm">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nomor">Nomor Dokumen <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nomor') is-invalid @enderror"
                                   id="nomor" name="nomor" value="{{ old('nomor', $dokumen->nomor) }}"
                                   placeholder="Contoh: DOK-001"
                                   autocomplete="off">
                            @error('nomor')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="form-group">
                            <label for="nama">Nama Dokumen <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                   id="nama" name="nama" value="{{ old('nama', $dokumen->nama) }}"
                                   placeholder="Masukkan nama dokumen"
                                   autocomplete="off">
                            @error('nama')
                                <div class="invalid-feedback">
                                    {{ $message }}
                                </div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Current File Info -->
                @if($dokumen->file_path)
                    <div class="form-group">
                        <label>File Dokumen Saat Ini</label>
                        <div class="alert alert-info py-2">
                            <i class="fas fa-file mr-2"></i>
                            <strong>{{ basename($dokumen->file_path) }}</strong>
                            <div class="mt-1">
                                <a href="{{ asset($dokumen->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                    <i class="fas fa-eye mr-1"></i>
                                    Lihat File
                                </a>
                                <a href="{{ asset($dokumen->file_path) }}" download class="btn btn-sm btn-outline-success">
                                    <i class="fas fa-download mr-1"></i>
                                    Download
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="form-group">
                    <label for="file">File Dokumen Baru (Opsional)</label>
                    <div class="custom-file">
                        <input type="file" class="custom-file-input @error('file') is-invalid @enderror"
                               id="file" name="file" accept=".pdf,.doc,.docx">
                        <label class="custom-file-label" for="file">Pilih file baru...</label>
                        @error('file')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>
                    <small class="form-text text-muted">
                        <i class="fas fa-info-circle mr-1"></i>
                        Format yang diizinkan: PDF, DOC, DOCX. Maksimal 10MB. Kosongkan jika tidak ingin mengubah file.
                    </small>
                    <div id="file-info" class="mt-2" style="display: none;">
                        <div class="alert alert-warning py-2">
                            <i class="fas fa-file mr-2"></i>
                            <strong>File Baru:</strong> <span id="file-name"></span>
                            <br>
                            <small>
                                <i class="fas fa-weight mr-1"></i>
                                Ukuran: <span id="file-size"></span>
                            </small>
                        </div>
                    </div>
                </div>

                <div class="form-group">
                    <label for="keterangan">Keterangan (Opsional)</label>
                    <textarea class="form-control @error('keterangan') is-invalid @enderror"
                              id="keterangan" name="keterangan" rows="4"
                              placeholder="Masukkan keterangan dokumen (opsional)">{{ old('keterangan', $dokumen->keterangan) }}</textarea>
                    @error('keterangan')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <hr>

                <div class="form-group d-flex justify-content-between">
                    <a href="{{ route('master-dokumen-peninjauan') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-2"></i>
                        Kembali
                    </a>
                    <div>
                        <button type="reset" class="btn btn-warning mr-2" id="resetBtn">
                            <i class="fas fa-redo mr-2"></i>
                            Reset
                        </button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">
                            <i class="fas fa-save mr-2"></i>
                            <span id="submitText">Update</span>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@section('scripts')
<script>
$(document).ready(function() {
    // Store original values for reset
    const originalValues = {
        nomor: $('#nomor').val(),
        nama: $('#nama').val(),
        keterangan: $('#keterangan').val()
    };

    // Auto-hide alerts after 5 seconds
    setTimeout(function() {
        $('.alert').fadeOut('slow');
    }, 5000);

    // Custom file input
    $('#file').on('change', function() {
        const fileName = this.files[0]?.name || 'Pilih file baru...';
        const fileSize = this.files[0]?.size || 0;

        $(this).next('.custom-file-label').html(fileName);

        if (this.files[0]) {
            const fileSizeFormatted = formatFileSize(fileSize);
            $('#file-name').text(fileName);
            $('#file-size').text(fileSizeFormatted);
            $('#file-info').show();

            // Validate file size
            if (fileSize > 10 * 1024 * 1024) {
                showAlert('danger', 'Ukuran file tidak boleh lebih dari 10MB!');
                $(this).val('');
                $(this).next('.custom-file-label').html('Pilih file baru...');
                $('#file-info').hide();
            }
        } else {
            $('#file-info').hide();
        }
    });

    // Reset form
    $('#resetBtn').on('click', function() {
        if (confirm('Apakah Anda yakin ingin mereset form ke nilai awal?')) {
            $('#nomor').val(originalValues.nomor);
            $('#nama').val(originalValues.nama);
            $('#keterangan').val(originalValues.keterangan);
            $('#file').val('');
            $('#file-info').hide();
            $('.custom-file-label').html('Pilih file baru...');
            $('.alert').remove();
            $('#char-counter').remove();
        }
    });

    // Form submission
    $('#masterDokumenForm').on('submit', function(e) {
        e.preventDefault();

        const nomor = $('#nomor').val().trim();
        const nama = $('#nama').val().trim();
        const file = $('#file')[0].files[0];

        // Validation
        if (!nomor) {
            showAlert('warning', 'Nomor dokumen wajib diisi!');
            $('#nomor').focus();
            return false;
        }

        if (!nama) {
            showAlert('warning', 'Nama dokumen wajib diisi!');
            $('#nama').focus();
            return false;
        }

        // File validation (only if file is selected)
        if (file) {
            // Validate file size
            if (file.size > 10 * 1024 * 1024) {
                showAlert('danger', 'Ukuran file tidak boleh lebih dari 10MB!');
                return false;
            }

            // Validate file type
            const allowedTypes = ['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];
            if (!allowedTypes.includes(file.type)) {
                showAlert('danger', 'Format file harus PDF, DOC, atau DOCX!');
                return false;
            }
        }

        // Show loading
        $('#submitBtn').prop('disabled', true);
        $('#submitText').text('Memperbarui...');
        $('#submitBtn').prepend('<i class="fas fa-spinner fa-spin mr-2"></i>');

        // Submit form
        this.submit();
    });

    // Helper function to format file size
    function formatFileSize(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }

    // Helper function to show alert
    function showAlert(type, message) {
        const alertHtml = `
            <div class="alert alert-${type} alert-dismissible fade show" role="alert">
                <i class="fas fa-${type === 'danger' ? 'exclamation-triangle' : type === 'warning' ? 'exclamation-triangle' : 'info-circle'} mr-2"></i>
                ${message}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        `;

        // Remove existing alerts
        $('.alert').remove();

        // Add new alert
        $('h1.h3').after(alertHtml);

        // Scroll to top
        $('html, body').animate({
            scrollTop: 0
        }, 500);

        // Auto-hide after 5 seconds
        setTimeout(function() {
            $('.alert').fadeOut('slow');
        }, 5000);
    }

    // Input character counter for keterangan
    $('#keterangan').on('input', function() {
        const maxLength = 1000;
        const currentLength = $(this).val().length;

        if (!$('#char-counter').length) {
            $(this).after('<small id="char-counter" class="form-text text-muted"></small>');
        }

        $('#char-counter').text(`${currentLength}/${maxLength} karakter`);

        if (currentLength > maxLength) {
            $(this).addClass('is-invalid');
            $('#char-counter').addClass('text-danger');
        } else {
            $(this).removeClass('is-invalid');
            $('#char-counter').removeClass('text-danger');
        }
    });

    // Trigger character counter on page load if there's existing content
    if ($('#keterangan').val().length > 0) {
        $('#keterangan').trigger('input');
    }
});
</script>
@endsection
