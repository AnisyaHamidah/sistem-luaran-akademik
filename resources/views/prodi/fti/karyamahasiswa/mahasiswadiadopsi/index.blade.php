@extends('layout/app')

@section('content')
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-graduate mr-2"></i>
            {{ $title }}
        </h1>
    </div>

    <!-- Alert Messages -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif


    <!-- Statistik Cards -->
    <div class="row mb-4">
    <!-- Card Produk -->
    <div class="col-md-3 mb-3">
        <div class="card shadow border-left-warning">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Karya Produk
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $jumlahProduk }}
                    </div>
                </div>
                <div class="text-gray-300">
                    <i class="fas fa-cogs fa-2x"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Card Jasa -->
    <div class="col-md-3 mb-3">
        <div class="card shadow border-left-warning">
            <div class="card-body d-flex justify-content-between align-items-center">
                <div>
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Karya Jasa
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800">
                        {{ $jumlahJasa }}
                    </div>
                </div>
                <div class="text-gray-300">
                    <i class="fas fa-briefcase fa-2x"></i>
                </div>
            </div>
        </div>
    </div>
</div>



    <!-- Tombol Aksi -->
    <div class="d-flex justify-content-between mb-3">
        <div class="d-flex gap-5" style="gap: 10px;">
            <a href="{{ route('mahasiswa-diadopsi-fti.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Data
            </a>
            <a href="#" onclick="location.reload()" class="btn btn-success btn-sm">
                <i class="fas fa-sync-alt mr-1"></i> Sync
            </a>
        </div>

        <div class="btn-group">
            <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-file-export mr-1"></i> Export
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('mahasiswa-diadopsi-fti.export-excel') }}">
                    <i class="fas fa-file-excel text-success mr-1"></i> Excel
                </a>
                <a class="dropdown-item" href="{{ route('mahasiswa-diadopsi-fti.export-pdf') }}">
                    <i class="fas fa-file-pdf text-danger mr-1"></i> PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-table mr-2"></i> Data Karya Mahasiswa yang diadopsi oleh Masyarakat
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th>No</th>
                            <th>Nama Mahasiswa</th>
                            <th>NIM</th>
                            <th>Tahun</th>
                            <th>Judul Karya</th>
                            <th>Kegiatan</th>
                            <th>Status</th>
                            <th>Deskripsi</th>
                            <th>Lampiran</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($prestasiMahasiswa as $index => $karya)
                            <tr>
                                <td class="text-center">{{ $index + 1 }}</td>
                                <td>{{ $karya->nm_mhs }}</td>
                                <td class="text-center">{{ $karya->nim }}</td>
                                <td class="text-center">{{ $karya->tahun }}</td>
                                <td>{{ $karya->judul_karya }}</td>
                                <td class="text-center">
                                    <span
                                        class="badge badge-{{ $karya->kegiatan == 'Produk' ? 'primary' : ($karya->kegiatan == 'Jasa' ? 'success' : 'info') }}">
                                        {{ $karya->kegiatan }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    @php
                                        echo status_prestasi($karya->status);
                                    @endphp
                                </td>
                                <td class="text-center">{{ $karya->deskripsi ?? '--' }}</td>
                                <td class="text-center">
                                    @if ($karya->file_upload)
                                        <a href="{{ Storage::url($karya->file_upload) }}" target="_blank"
                                            class="btn btn-outline-info btn-sm mb-1">
                                            <i class="fas fa-eye mr-1"></i> Lihat
                                        </a>
                                        {{-- <a href="{{ Storage::url($karya->file_upload) }}" download
                                            class="btn btn-outline-success btn-sm">
                                            <i class="fas fa-download mr-1"></i> Download
                                        </a> --}}
                                    @else
                                        <span class="badge badge-secondary">Tidak ada file</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($karya->status == 'terverifikasi')
                                        <span class="badge badge-success">selesai</span>
                                    @else
                                        <div class="btn-group">
                                            <a href="{{ route('mahasiswa-diadopsi-fti.edit', $karya->id) }}"
                                                class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" class="btn btn-danger btn-sm"
                                                onclick="confirmDelete('{{ route('mahasiswa-diadopsi-fti.destroy', $karya->id) }}', '{{ $karya->nm_mhs }}')"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="11" class="text-center py-5">
                                    <i class="fas fa-folder-open fa-3x mb-3 text-muted"></i><br>
                                    <span class="text-muted">Belum ada data karya mahasiswa</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Form Hapus -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function confirmDelete(deleteUrl, name) {
            Swal.fire({
                title: 'Konfirmasi Hapus',
                html: `<p>Yakin ingin menghapus data karya dari <strong>${name}</strong>?</p>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Hapus',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('deleteForm').action = deleteUrl;
                    document.getElementById('deleteForm').submit();
                }
            });
        }
    </script>
@endpush
