@extends('layout/app')

@section('content')
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h3 text-gray-800 d-flex align-items-center">
            <i class="fas fa-user text-primary mr-2"></i>
            {{ $title }}
        </h1>
    </div>

    <!-- Filter Form -->
    <div class="card mb-5">
        <div class="card-body">
            <form action="{{ route('RataIpk') }}" method="GET">
                <div class="row">
                    <div class="col-md-6">
                        <label for="tahun_lulus" class="form-label fw-bold">Pilih Tahun Lulus</label>
                        <select name="tahun_lulus" id="tahun_lulus" class="form-control form-control-sm">
                            <option value="">-- Pilih Tahun Lulus --</option>
                            @foreach ($tahunOptions as $tahun)
                                <option value="{{ $tahun }}"
                                    {{ request('tahun_lulus') == $tahun ? 'selected' : '' }}>
                                    {{ $tahun }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label for="prodi" class="form-label fw-bold">Pilih Program Studi</label>
                        <div class="input-group input-group-sm">
                            <select name="prodi" id="prodi" class="form-control">
                                <option value="">-- Pilih Program Studi --</option>
                                @foreach ($prodiOptions as $prodi)
                                    <option value="{{ $prodi }}" {{ request('prodi') == $prodi ? 'selected' : '' }}>
                                        {{ $prodi }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-filter mr-1"></i> Tampilkan
                            </button>
                        </div>
                    </div>
                </div>
                <div class="row mt-3">
                    <div class="col-md-6">
                        <label for="search" class="form-label fw-bold">Pencarian</label>
                        <input type="text" name="search" id="search" class="form-control form-control-sm"
                            placeholder="Cari berdasarkan NIM atau Nama" value="{{ request('search') }}">
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="d-flex justify-content-between mb-3">
        <div class="d-flex" style="gap: 10px;">
            <a href="{{ route('RataIpk.create') }}" class="btn btn-primary btn-sm">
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
                <a class="dropdown-item" href="{{ route('RataIpk.exportExcel') }}"><i class="fas fa-file-excel text-success mr-1"></i> Excel</a>
                <a class="dropdown-item" href="{{ route('RataIpk.exportPDF') }}"><i class="fas fa-file-pdf text-danger mr-1"></i> PDF</a>
            </div>
        </div>
    </div>

    <!-- Alert Notifications -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">&times;</button>
        </div>
    @endif

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Data Rata-Rata IPK</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th>No</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Tahun Lulus</th>
                            <th>Tanggal Lulus</th>
                            <th>IPK</th>
                            <th>Predikat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($rataIpk as $item)
                            <tr>
                                <td class="text-center">
                                    {{ ($rataIpk->currentPage() - 1) * $rataIpk->perPage() + $loop->iteration }}
                                </td>
                                <td class="text-center">{{ $item->nim }}</td>
                                <td>{{ $item->nama }}</td>
                                <td class="text-center">{{ $item->prodi }}</td>
                                <td class="text-center">{{ $item->tahun_lulus }}</td>
                                <td class="text-center">{{ $item->tanggal_lulus->format('d-m-Y') }}</td>
                                <td class="text-center">
                                    @php
                                        $ipkValue = floatval($item->ipk ?? 0);
                                        $badgeClass =
                                            $ipkValue >= 3.5
                                                ? 'success'
                                                : ($ipkValue >= 3.0
                                                    ? 'info'
                                                    : ($ipkValue >= 2.75
                                                        ? 'warning'
                                                        : 'danger'));
                                    @endphp
                                    <span class="badge badge-{{ $badgeClass }}">{{ $item->formatted_ipk }}</span>
                                </td>
                                <td class="text-center">
                                    <span class="badge badge-{{ $badgeClass }}">{{ $item->predikat }}</span>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('RataIpk.show', $item->id) }}" class="btn btn-info btn-sm">
                                        <i class="fas fa-info-circle"></i>
                                    </a>

                                    <a href="{{ route('RataIpk.edit', $item->id) }}" class="btn btn-sm btn-warning">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $item->id }}"
                                        data-name="{{ $item->nama }}" data-toggle="modal" data-target="#deleteModal">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                    <p class="mb-0 text-muted">Data masih kosong.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $rataIpk->appends(request()->query())->links() }}
            </div>

            <!-- Average IPK Card -->
            <div class="d-flex justify-content-end mt-3">
                <div class="card shadow-sm border-0" style="min-width: 280px; background-color: #f8f9fc;">
                    <div class="card-body d-flex align-items-center justify-content-between p-3">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-chart-line fa-lg text-primary mr-2"></i>
                            <span class="text-secondary font-weight-bold">Rata-rata IPK</span>
                        </div>
                        <span class="badge badge-primary p-2 px-3">
                            {{ number_format($averageIpk, 2) }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Cetak Besar -->
            <div class="mt-3">
                <div class="dropdown w-100">
                    <button class="btn btn-warning btn-lg dropdown-toggle w-100 text-center" type="button"
                        data-toggle="dropdown">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                    <div class="dropdown-menu w-100 text-center">
                        <a class="dropdown-item mb-2" href="{{ route('RataIpk.exportExcel') }}"
                            style="font-size: 1.1rem;">
                            <i class="fas fa-file-excel text-success mr-2 fa-lg"></i>
                            <strong>Export Excel</strong>
                        </a>
                        <a class="dropdown-item mb-2" href="{{ route('RataIpk.exportPDF') }}"
                            style="font-size: 1.1rem;">
                            <i class="fas fa-file-pdf text-danger mr-2 fa-lg"></i>
                            <strong>Export PDF</strong>
                        </a>

                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi Hapus -->
    <!-- Modal Konfirmasi Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form id="deleteForm" method="POST">
                @csrf
                @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle text-danger mr-2"></i> Konfirmasi Hapus
                        </h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-center">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                        <p>Apakah Anda yakin ingin menghapus data berikut?</p>
                        <p><strong id="deleteName"></strong></p>
                        <p class="text-muted small">Data yang sudah dihapus tidak dapat dikembalikan.</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">
                            <i class="fas fa-times mr-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-danger">
                            <i class="fas fa-trash mr-1"></i> Hapus Data
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const deleteButtons = document.querySelectorAll('.btn-delete');
        const deleteForm = document.getElementById('deleteForm');
        const deleteName = document.getElementById('deleteName');

        deleteButtons.forEach(button => {
            button.addEventListener('click', function () {
                const id = this.getAttribute('data-id');
                const name = this.getAttribute('data-name');
                deleteName.textContent = name;

                // Set form action ke ID yang diklik
                deleteForm.setAttribute('action', '{{ url('RataIpk') }}/' + id);
            });
        });
    });
</script>
@endpush
