@extends('layout/app')

@section('content')
    <!-- Page Title -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="mb-0 font-weight-bold">
            <i class="fas fa-folder-open mr-2"></i>{{ $title }}
        </h4>
    </div>

    <!-- Info Cards -->
    <div class="row mb-4">
        <div class="col-md-3 mb-3">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-info font-weight-bold text-uppercase">Total</small>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">1</div>
                    </div>
                    <i class="fas fa-file-alt fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-warning font-weight-bold text-uppercase">Pending</small>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">1</div>
                    </div>
                    <i class="fas fa-clock fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-success font-weight-bold text-uppercase">Approved</small>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                    </div>
                    <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
        <div class="col-md-3 mb-3">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <small class="text-danger font-weight-bold text-uppercase">Rejected</small>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">0</div>
                    </div>
                    <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Toolbar -->
    <div class="mb-3 d-flex justify-content-between align-items-center">
        <div>
            <a href="{{ route ('buku-kurikulumftiCreate') }}" class="btn btn-primary btn-sm"><i class="fas fa-plus mr-1"></i>Tambah Dokumen</a>
            <button class="btn btn-success btn-sm"><i class="fas fa-sync-alt mr-1"></i>Sync</button>
        </div>
        <div>
            <div class="btn-group">
                <button class="btn btn-outline-primary btn-sm active">Semua</button>
                <button class="btn btn-outline-warning btn-sm">Pending (1)</button>
                <button class="btn btn-outline-success btn-sm">Approved</button>
                <button class="btn btn-outline-danger btn-sm">Rejected</button>
            </div>
            <div class="btn-group ml-2">
                <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown">
                    <i class="fas fa-file-export mr-1"></i> Export
                </button>
                <div class="dropdown-menu">
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-file-excel text-success mr-1"></i> Excel
                    </a>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-file-pdf text-danger mr-1"></i> PDF
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Table Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-white">
            <h6 class="m-0 font-weight-bold text-primary">📋 {{ $title }}</h6>
        </div>
        <div class="card-body">
            <!-- Search -->
            <form method="GET" class="mb-3">
                <div class="input-group w-50">
                    <input type="text" class="form-control" placeholder="Cari nomor dokumen atau nama dokumen...">
                    <div class="input-group-append">
                        <button class="btn btn-primary"><i class="fas fa-search"></i></button>
                    </div>
                </div>
            </form>

            <!-- Table -->
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead class="bg-primary text-white">
                        <tr>
                            <th>No</th>
                            <th>Nomor Dokumen</th>
                            <th>Nama Dokumen</th>
                            <th>Di Upload</th>
                            <th>Tanggal Upload</th>
                            <th>Tanggal Pengesahan</th>
                            <th>Status</th>
                            <th>Lampiran</th>
                            <th>Catatan</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>1</td>
                            <td>DOK-011/2025</td>
                            <td class="text-left">STATUTA</td>
                            <td><span class="badge badge-primary">Rektorat</span></td>
                            <td>19/07/2025</td>
                            <td>16/07/2025</td>
                            <td><span class="badge badge-warning">Belum Validasi</span></td>
                            <td>
                                <a href="#" class="btn btn-info btn-sm">
                                    <i class="fas fa-eye mr-1"></i>Lihat Dokumen
                                </a>
                            </td>
                            <td>-</td>
                            <td>
                                <a href="#" class="btn btn-warning btn-sm" title="Edit">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
