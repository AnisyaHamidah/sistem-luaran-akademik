@extends('layout/app')

@section('content')
    <!-- Page Header -->
    <div class="mb-4">
        <h1 class="h3 text-gray-800 d-flex align-items-center">
            <i class="fas fa-bullseye text-primary mr-2"></i>
            {{ $title }}
        </h1>
    </div>

    <!-- Filter Form -->
    <div class="card mb-4">
        <div class="card-body">
            <form action="#" method="GET">
                <div class="row align-items-end">
                    <div class="col-md-4">
                        <label class="font-weight-bold">Filter Tahun Akademik</label>
                        <select class="form-control form-control-sm" name="tahun_akademik">
                            <option value="">-- Semua Tahun --</option>
                            <option>2021</option>
                            <option>2022</option>
                            <option>2023</option>
                            <option>2024</option>
                            <option>2025</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="font-weight-bold">Program Studi</label>
                        <select name="unit" id="unit" class="form-control form-control-sm">
                            <option value="">-- Pilih Program Studi --</option>
                            <option value="teknik_informatika">Teknik Informatika</option>
                            <option value="sistem_informasi">Sistem Informasi</option>
                            <option value="dkv">DKV</option>
                            <option value="mnj_informatika">Manajemen Informatika</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="font-weight-bold">Filter Mata Kuliah</label>
                        <div class="input-group">
                            <select class="form-control form-control-sm" name="mata_kuliah">
                                <option value="">-- Pilih Mata Kuliah --</option>
                                <option value="Pemrograman">Algoritma Pemrograman</option>
                                <option value="Aljabar">Aljabar</option>
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary ml-2">
                                <i class="fas fa-filter mr-1"></i> Terapkan
                            </button>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tombol Export dan Tambah Data -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex gap-3" style="gap: 10px;">
            @if ($targets->isNotEmpty())
                <a href="{{ route('cpl-dosen.create', ['master_cpl_id' => $targets->first()->id]) }}"
                    class="btn btn-primary btn-sm">
                    <i class="fas fa-plus mr-1"></i> Tambah Data
                </a>
            @endif
            <a href="#" onclick="location.reload()" class="btn btn-success btn-sm">
                <i class="fas fa-sync-alt mr-1"></i> Sync
            </a>
        </div>

        <div class="btn-group">
            <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-file-export mr-1"></i> Export
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('cpl-dosen.export-excel') }}">
                    <i class="fas fa-file-excel text-success mr-1"></i> Excel
                </a>
                <a class="dropdown-item" href="{{ route('cpl-dosen.export-pdf') }}">
                    <i class="fas fa-file-pdf text-danger mr-1"></i> PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Notifikasi -->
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
            <h6 class="m-0 font-weight-bold text-primary">Data Target CPL BPM</h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" width="100%">
                    <thead class="thead-light text-center">
                        <tr>
                            <th>No</th>
                            <th>Tahun Akademik</th>
                            <th>Program Studi</th>
                            <th>Mata Kuliah</th>
                            <th>Target</th>
                            <th>Ketercapaian</th>
                            <th>Dokumen Pendukung</th>
                            <th>Link</th>
                            <th>Keterangan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($targets as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td>{{ $item->tahun_akademik }}</td>
                                <td>{{ $item->program_studi }}</td>
                                <td>{{ $item->mata_kuliah }}</td>
                                <td class="text-center">
                                    @php
                                        $targetValue = floatval($item->target_pencapaian ?? 0);
                                        $badgeClass =
                                            $targetValue >= 80
                                                ? 'success'
                                                : ($targetValue >= 60
                                                    ? 'warning'
                                                    : 'danger');
                                    @endphp
                                    <span
                                        class="badge badge-{{ $badgeClass }}">{{ number_format($targetValue, 1) }}%</span>
                                </td>
                                <td class="text-center">
                                    @if ($item->cplDosen && $item->cplDosen->ketercapaian)
                                        @php
                                            $ketercapaianValue = floatval($item->cplDosen->ketercapaian);
                                            $ketercapaianClass =
                                                $ketercapaianValue >= 80
                                                    ? 'success'
                                                    : ($ketercapaianValue >= 60
                                                        ? 'warning'
                                                        : 'danger');
                                        @endphp
                                        <span
                                            class="badge badge-{{ $ketercapaianClass }}">{{ number_format($ketercapaianValue, 1) }}%</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if ($item->cplDosen && $item->cplDosen->dokumen_pendukung)
                                        <a href="{{ route('cpl-dosen.view', $item->cplDosen->id) }}"
                                            class="btn btn-outline-info btn-sm mb-1">
                                            <i class="fas fa-eye"></i> Lihat
                                        </a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($item->cplDosen && $item->cplDosen->link)
                                        <a href="{{ $item->cplDosen->link }}" target="_blank">Buka Link</a>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $item->cplDosen->keterangan ?? '-' }}</td>
                                <td class="text-center">
                                    @if ($item->cplDosen)
                                        <a href="{{ route('cpl-dosen.edit', $item->cplDosen->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-danger btn-sm btn-delete"
                                            data-id="{{ $item->cplDosen->id }}" data-name="{{ $item->mata_kuliah }}"
                                            data-toggle="modal" data-target="#deleteModal">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    @else
                                        <a href="{{ route('cpl-dosen.create', ['master_cpl_id' => $item->id]) }}"
                                            class="btn btn-primary btn-sm">
                                            <i class="fas fa-plus"></i> Tambahkan
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center py-5">
                                    <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
                                    <p class="mb-0 text-muted">Data masih kosong.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Total -->
            <div class="row mt-3">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 bg-light">
                        <div class="card-body d-flex justify-content-between p-3">
                            <span class="text-secondary font-weight-bold">Total Target</span>
                            <span
                                class="badge badge-primary px-3">{{ number_format($targets->avg('target_pencapaian') ?? 0, 1) }}%</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 bg-light">
                        <div class="card-body d-flex justify-content-between p-3">
                            <span class="text-secondary font-weight-bold">Total Ketercapaian</span>
                            <span
                                class="badge badge-success px-3">{{ number_format($targets->map(fn($i) => optional($i->cplDosen)->ketercapaian)->filter()->avg() ?? 0, 1) }}%</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Cetak -->
            <div class="mt-3">
                <div class="dropdown w-100">
                    <button class="btn btn-warning btn-lg dropdown-toggle w-100 text-center" type="button"
                        data-toggle="dropdown">
                        <i class="fas fa-print"></i> Cetak
                    </button>
                    <div class="dropdown-menu w-100 text-center">
                        <a class="dropdown-item mb-2" href="{{ route('cpl-dosen.export-pdf') }}">
                            <i class="fas fa-file-pdf text-danger mr-2 fa-lg"></i> <strong>Export PDF</strong>
                        </a>
                        <a class="dropdown-item" href="{{ route('cpl-dosen.export-excel') }}">
                            <i class="fas fa-file-excel text-success mr-2 fa-lg"></i> <strong>Export Excel</strong>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Hapus -->
    <div class="modal fade" id="deleteModal" tabindex="-1" role="dialog">
        <div class="modal-dialog" role="document">
            <form method="POST" id="deleteForm">
                @csrf @method('DELETE')
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title"><i class="fas fa-exclamation-triangle text-danger mr-2"></i>Konfirmasi
                            Hapus</h5>
                        <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body text-center">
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
        $(document).ready(function() {
            $('.btn-delete').on('click', function() {
                const id = $(this).data('id');
                const name = $(this).data('name');
                $('#deleteName').text(name);
                $('#deleteForm').attr('action', '{{ url('cpl-dosen') }}/' + id);
            });
        });
    </script>
@endpush
