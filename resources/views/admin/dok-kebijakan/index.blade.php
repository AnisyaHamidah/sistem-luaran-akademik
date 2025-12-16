@extends('layout/app')

@section('content')
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user mr-2"></i>
            {{ $title }}
        </h1>
    </div>

    <!-- Main Content Card -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <div class="row align-items-center">
                <div class="col-md-6">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-table mr-2"></i>
                        Daftar Validasi Rektorat
                    </h6>
                </div>
                <div class="col-md-6">
                    <div class="btn-group float-right">
                        <button type="button" class="btn btn-success btn-sm mr-2">
                            <i class="fas fa-sync-alt mr-1"></i>
                            Refresh
                        </button>
                        <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown">
                            <i class="fas fa-download mr-1"></i>
                            Export
                        </button>
                        <div class="dropdown-menu">
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-file-excel mr-2"></i>Excel
                            </a>
                            <a class="dropdown-item" href="#">
                                <i class="fas fa-file-pdf mr-2"></i>PDF
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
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
                            <th>Validasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="text-center">1</td>
                            <td class="text-center">01</td>
                            <td class="text-center">STATUTA UCIC</td>
                            <td class="text-center">
                                <span class="badge badge-dark" style="font-size: 0.75rem; padding: 0.5em 1em;">Rektorat</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info badge-pill">17-05-2025</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-info badge-pill">18-05-2025</span>
                            </td>
                            <td class="text-center">
                                <span class="badge badge-danger" style="font-size: 0.73rem; padding: 0.5em 1em;">Belum Di Validasi</span>
                            </td>
                            <td class="text-center">
                                <div class="form-group">
                                    <button type="button" class="btn btn-info btn-sm"
                                        onclick="window.open('{{ asset('path/to/statuta_ucic.pdf') }}', '_blank')">
                                        <i class="fas fa-eye mr-1"></i>
                                        Lihat Dokumen
                                    </button>
                                </div>
                            </td>
                            <td class="text-center">
                                <button class="btn btn-success btn-sm" data-toggle="modal" data-target="#validasiModal1">
                                    <i class="fas fa-check-circle"></i> Validasi
                                </button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Modal Konfirmasi -->
    <div class="modal fade" id="validasiModal1" tabindex="-1" role="dialog" aria-labelledby="validasiModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="validasiModalLabel">Konfirmasi Validasi</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body">
                    Yakin ingin memvalidasi dokumen <strong>STATUTA UCIC</strong>?
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-dismiss="modal">Tidak</button>
                    <a href="{{ route('valid-dokkebijakan') }}" class="btn btn-primary">Ya</a>
                </div>
            </div>
        </div>
    </div>
@endsection
