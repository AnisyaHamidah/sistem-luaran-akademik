@extends('layout/app')

@section('content')
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">
        <i class="fas fa-user mr-2"></i>
        {{ $title }}
    </h1>

    <div class="card">
        <div class="card-header d-flex flex-wrap justify-content-center justify-content-xl-between">
            <div class="mb-1 mr-2">
                <a href="{{ route('prodi-plCreate') }}" class="btn btn-sm btn-primary">
                    <i class="fas fa-plus mr-2"></i>
                    Tambah Data
                </a>
                <a href="#" class="btn btn-sm btn-success">
                    <i class="fas fa-sync mr-2"></i>
                    Sync
                </a>
            </div>
            <div class="btn-group">
                <button type="button" class="btn btn-info btn-sm dropdown-toggle" data-toggle="dropdown"
                    aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-file-export mr-1"></i> Export
                </button>
                <div class="dropdown-menu dropdown-menu-right">
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-file-excel text-success mr-2"></i> Excel
                    </a>
                    <a class="dropdown-item" href="#">
                        <i class="fas fa-file-pdf text-danger mr-2"></i> PDF
                    </a>
                </div>
            </div>

        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-primary text-white">
                        <tr class="text-center">
                            <th style="width: 50px;">No</th>
                            <th style="width: 100px;">Kode PL</th>
                            <th style="min-width: 300px;">Profil Lulusan (PL)</th>
                            <th style="width: 150px;">Aspek</th>
                            <th style="width: 150px;">Profesi</th>
                            <th style="width: 150px;">Level KKNI</th>
                            <th style="width: 120px;">
                                <i class="fas fa-cog"></i>
                            </th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($items as $item)
                            <tr>
                                <td class="text-center">{{ $loop->iteration }}</td>
                                <td class="text-center">{{ $item->kode_pl }}</td>
                                <td>{{ $item->profil_lulusan }}</td>
                                <td class="text-center">{{ $item->aspek }}</td>
                                <td class="text-center">{{ $item->profesi }}</td>
                                <td class="text-center">{{ $item->level_kkni }}</td>
                                <td class="text-center">
                                    <a href="{{ route('prodi-plEdit', $item->id) }}" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('prodi-plDestroy', $item->id) }}" method="POST"
                                        class="d-inline" onsubmit="return confirm('Yakin ingin menghapus data ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>

                </table>
            </div>
        </div>
    </div>
@endsection
