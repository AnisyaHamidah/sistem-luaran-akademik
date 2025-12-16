@extends('layout/app')

@section('content')
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-file-alt mr-2"></i>
            {{ $title }}
        </h1>
    </div>

    {{-- Admin Statistics (Only for Admin) --}}
    @if (auth()->user()->isAdmin() && isset($stats))
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-info shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Total</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['total'] }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-file-alt fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-warning shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Pending</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pending'] }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-clock fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-success shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Approved</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['approved'] }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-check-circle fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-danger shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rejected</div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['rejected'] }}</div>
                            </div>
                            <div class="col-auto"><i class="fas fa-times-circle fa-2x text-gray-300"></i></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="mb-4 d-flex justify-content-between align-items-center" >
            <div>
                <a href="{{ route('dok-rek.create') }}" class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Dokumen
                </a>
                <button class="btn btn-success btn-sm" onclick="location.reload()">
                    <i class="fas fa-sync mr-1"></i> Sycn
                </button>
            </div>
            {{-- Export Buttons --}}
            <div class="btn-group">
                <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown">
                    <i class="fas fa-file-export mr-1"></i> Export
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('dok-rek.exportExcel') }}">
                        <i class="fas fa-file-excel text-success mr-1"></i> Excel
                    </a>
                    <a class="dropdown-item" href="{{ route('dok-rek.exportPdf') }}">
                        <i class="fas fa-file-pdf text-danger mr-1"></i> PDF
                    </a>
                </div>
            </div>
        </div>
    @endif

    {{-- Alerts --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle mr-2"></i>{{ session('success') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fas fa-exclamation-circle mr-2"></i>{{ session('error') }}
            <button type="button" class="close" data-dismiss="alert"><span>&times;</span></button>
        </div>
    @endif

    {{-- Main Card --}}
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-list mr-2"></i>Dokumen Kebijakan
            </h6>

            <div class="d-flex align-items-center">
                {{-- Quick Filters for Admin --}}
                @if (auth()->user()->isAdmin())
                    <div class="btn-group mr-2" role="group">
                        <a href="{{ route('dok-rek') }}"
                            class="btn btn-sm {{ !request('status') ? 'btn-primary' : 'btn-outline-primary' }}">
                            Semua
                        </a>
                        <a href="{{ route('dok-rek', ['status' => 'belum_validasi']) }}"
                            class="btn btn-sm {{ request('status') === 'belum_validasi' ? 'btn-warning' : 'btn-outline-warning' }}">
                            Pending ({{ $stats['pending'] ?? 0 }})
                        </a>
                        <a href="{{ route('dok-rek', ['status' => 'validasi']) }}"
                            class="btn btn-sm {{ request('status') === 'validasi' ? 'btn-success' : 'btn-outline-success' }}">
                            Approved
                        </a>
                        <a href="{{ route('dok-rek', ['status' => 'ditolak']) }}"
                            class="btn btn-sm {{ request('status') === 'ditolak' ? 'btn-danger' : 'btn-outline-danger' }}">
                            Rejected
                        </a>
                    </div>
                @endif
            </div>
        </div>

        <div class="card-body">
            {{-- Search Form --}}
            <form method="GET" class="mb-4">
                <div class="row">
                    <div class="col-md-8">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control"
                                placeholder="🔍 Cari nomor dokumen atau nama dokumen..." value="{{ request('search') }}">
                            <input type="hidden" name="status" value="{{ request('status') }}">
                            <div class="input-group-append">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i>
                                </button>
                                @if (request('search'))
                                    <a href="{{ route('dok-rek', ['status' => request('status')]) }}"
                                        class="btn btn-secondary">
                                        <i class="fas fa-times"></i>
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </form>

            {{-- Table --}}
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th>No</th>
                            <th>Nomor Dokumen</th>
                            <th>Nama Dokumen</th>
                            <th>Di Upload</th>
                            <th>Tanggal Upload</th>
                            <th>Tanggal Pengesahan</th>
                            <th>Status</th>
                            <th>Lampiran</th>
                            <th>Catatan</th>
                            <th><i class="fas fa-cog"></i></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($dokReks as $index => $dokRek)
                            <tr id="row-{{ $dokRek->id }}">
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td class="text-center font-weight-bold">{{ $dokRek->nomor_dokumen }}</td>
                                <td>{{ Str::limit($dokRek->nama_dokumen, 50) }}</td>
                                <td class="text-center">
                                    <span
                                        class="badge badge-{{ $dokRek->di_upload == 'Rektorat' ? 'primary' : ($dokRek->di_upload == 'Fakultas' ? 'success' : 'info') }}">
                                        {{ $dokRek->di_upload }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    {{ \Carbon\Carbon::parse($dokRek->tanggal_upload)->format('d/m/Y') }}
                                </td>
                                <td class="text-center">
                                    {{ $dokRek->tanggal_pengesahan ? \Carbon\Carbon::parse($dokRek->tanggal_pengesahan)->format('d/m/Y') : '-' }}
                                </td>
                                <td class="text-center" id="status-{{ $dokRek->id }}">
                                    {!! $dokRek->status_badge !!}
                                    @if ($dokRek->validated_at)
                                        <br><small class="text-muted">{{ $dokRek->validated_at_formatted }}</small>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($dokRek->file_path)
                                        <button class="btn btn-info btn-sm"
                                            onclick="window.open('{{ asset($dokRek->file_path) }}', '_blank')">
                                            <i class="fas fa-eye mr-1"></i> Lihat Dokumen
                                        </button>
                                    @else
                                        <span class="text-muted">Tidak ada file</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($dokRek->deskripsi && $dokRek->status === 'ditolak')
                                        {{-- Show rejection reason --}}
                                        <div class="text-danger">
                                            <i class="fas fa-exclamation-triangle mr-1"></i>
                                            <small><strong>Alasan Penolakan:</strong></small>
                                            <br>
                                            <small>{{ Str::limit($dokRek->deskripsi, 50) }}</small>
                                            @if (strlen($dokRek->deskripsi) > 50)
                                                <button class="btn btn-link btn-sm p-0 ml-1"
                                                    onclick="showFullReason('{{ $dokRek->nomor_dokumen }}', `{{ $dokRek->deskripsi }}`)"
                                                    title="Lihat selengkapnya">
                                                    <i class="fas fa-eye text-primary"></i>
                                                </button>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if (auth()->user()->isAdmin() && $dokRek->status === 'belum_validasi')
                                        {{-- Admin Quick Actions --}}
                                        <div class="btn-group" role="group">
                                            <button
                                                onclick="quickApprove({{ $dokRek->id }}, '{{ $dokRek->nomor_dokumen }}')"
                                                class="btn btn-success btn-sm" title="Setujui">
                                                <i class="fas fa-check"></i>
                                            </button>
                                            <button
                                                onclick="quickReject({{ $dokRek->id }}, '{{ $dokRek->nomor_dokumen }}')"
                                                class="btn btn-danger btn-sm" title="Tolak">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </div>
                                    @elseif(!auth()->user()->isAdmin() && $dokRek->status === 'belum_validasi')
                                        {{-- Rektorat Actions for Pending Documents --}}
                                        <div class="btn-group">
                                            <a href="{{ route('dok-rek.edit', $dokRek->id) }}"
                                                class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button
                                                onclick="confirmDelete({{ $dokRek->id }}, '{{ $dokRek->nomor_dokumen }}')"
                                                class="btn btn-danger btn-sm" title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    @else
                                        {{-- Documents that are processed --}}
                                        <span class="badge badge-secondary">
                                            <i class="fas fa-lock mr-1"></i>Selesai
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="fas fa-inbox fa-3x mb-3"></i>
                                        <p>Belum ada data dokumen</p>
                                        <a href="{{ route('dok-rek.create') }}" class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus mr-2"></i> Tambah Data Pertama
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Pagination --}}
            @if (method_exists($dokReks, 'links'))
                <div class="d-flex justify-content-center">
                    {{ $dokReks->appends(request()->query())->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- Rejection Modal --}}
    <div class="modal fade" id="rejectModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-times-circle text-danger mr-2"></i>Tolak Dokumen
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form id="rejectForm">
                    @csrf
                    <div class="modal-body">
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Dokumen: <strong id="reject-doc-number"></strong> akan ditolak.
                        </div>
                        <div class="form-group">
                            <label class="font-weight-bold">Alasan Penolakan <span class="text-danger">*</span></label>
                            <textarea name="reason" class="form-control" rows="4" placeholder="Berikan alasan mengapa dokumen ditolak..."
                                required></textarea>
                            <small class="form-text text-muted">
                                Alasan ini akan dilihat oleh unit yang mengupload dokumen.
                            </small>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-danger" id="rejectBtn">
                            <i class="fas fa-times mr-1"></i> Tolak Dokumen
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    {{-- Reason Detail Modal --}}
    <div class="modal fade" id="reasonModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        <i class="fas fa-comment mr-2"></i>Alasan Penolakan
                    </h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <div class="modal-body">
                    <p><strong>Dokumen:</strong> <span id="reason-doc-number"></span></p>
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-triangle mr-2"></i>
                        <strong>Alasan dari Admin:</strong><br>
                        <span id="reason-text"></span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i> Tutup
                    </button>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let currentRejectId = null;

        // Quick approve function
        function quickApprove(id, docNumber) {
            Swal.fire({
                title: 'Setujui Dokumen?',
                html: `Dokumen <strong>${docNumber}</strong> akan disetujui.`,
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#28a745',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-check mr-1"></i> Ya, Setujui',
                cancelButtonText: '<i class="fas fa-times mr-1"></i> Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Memproses...',
                        html: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.post(`/dok-rek/${id}/approve`, {
                        _token: '{{ csrf_token() }}'
                    }).done(function(response) {
                        if (response.success) {
                            // Update status display
                            $(`#status-${id}`).html(response.status_badge);

                            // Update action buttons
                            $(`#row-${id} td:last-child`).html(`
                                <span class="badge badge-secondary">
                                    <i class="fas fa-lock mr-1"></i>Selesai
                                </span>
                            `);

                            Swal.fire({
                                title: 'Berhasil!',
                                text: response.message,
                                icon: 'success',
                                timer: 3000,
                                timerProgressBar: true,
                                showConfirmButton: false
                            });
                        }
                    }).fail(function(xhr) {
                        let message = 'Terjadi kesalahan';
                        if (xhr.responseJSON && xhr.responseJSON.message) {
                            message = xhr.responseJSON.message;
                        }

                        Swal.fire('Error!', message, 'error');
                    });
                }
            });
        }

        // Quick reject function
        function quickReject(id, docNumber) {
            currentRejectId = id;
            $('#reject-doc-number').text(docNumber);
            $('#rejectForm')[0].reset();
            $('#rejectModal').modal('show');
        }

        // Handle reject form submission
        $('#rejectForm').submit(function(e) {
            e.preventDefault();

            if (!currentRejectId) return;

            const reason = $(this).find('[name="reason"]').val();
            const submitBtn = $('#rejectBtn');
            const originalText = submitBtn.html();

            // Disable submit button
            submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Menolak...');

            $.post(`/dok-rek/${currentRejectId}/reject`, {
                _token: '{{ csrf_token() }}',
                reason: reason
            }).done(function(response) {
                if (response.success) {
                    $('#rejectModal').modal('hide');

                    // Reload to show rejection reason
                    setTimeout(() => {
                        location.reload();
                    }, 1000);

                    Swal.fire({
                        title: 'Berhasil!',
                        text: response.message,
                        icon: 'success',
                        timer: 3000,
                        timerProgressBar: true,
                        showConfirmButton: false
                    });
                }
            }).fail(function(xhr) {
                let message = 'Terjadi kesalahan';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    message = xhr.responseJSON.message;
                }

                Swal.fire('Error!', message, 'error');
            }).always(function() {
                // Re-enable submit button
                submitBtn.prop('disabled', false).html(originalText);
            });
        });

        // Show full rejection reason
        function showFullReason(docNumber, reason) {
            $('#reason-doc-number').text(docNumber);
            $('#reason-text').text(reason);
            $('#reasonModal').modal('show');
        }

        // Delete confirmation for Rektorat
        function confirmDelete(id, docNumber) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                html: `
                    <div class="text-center">
                        <i class="fas fa-exclamation-triangle text-danger" style="font-size: 48px;"></i>
                        <p>Apakah Anda yakin ingin menghapus dokumen:</p>
                        <strong class="text-danger">${docNumber}</strong>
                        <p class="text-danger mt-2"><i class="fas fa-warning mr-1"></i> Data yang dihapus tidak dapat dikembalikan!</p>
                    </div>
                `,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-trash mr-2"></i>Ya, Hapus!',
                cancelButtonText: '<i class="fas fa-times mr-2"></i>Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Show loading
                    Swal.fire({
                        title: 'Menghapus Data...',
                        html: 'Mohon tunggu sebentar',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        showConfirmButton: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    // Create and submit delete form
                    const form = $('<form>', {
                        method: 'POST',
                        action: `/dok-rek/${id}`
                    }).append($('<input>', {
                        type: 'hidden',
                        name: '_token',
                        value: '{{ csrf_token() }}'
                    })).append($('<input>', {
                        type: 'hidden',
                        name: '_method',
                        value: 'DELETE'
                    }));

                    $('body').append(form);
                    form.submit();
                }
            });
        }

        // Auto-refresh untuk admin untuk melihat dokumen baru
        @if (auth()->user()->isAdmin())
            setInterval(function() {
                // Check for new documents (optional)
                // Could implement AJAX check here
            }, 60000); // Check every minute
        @endif
    </script>
@endsection
