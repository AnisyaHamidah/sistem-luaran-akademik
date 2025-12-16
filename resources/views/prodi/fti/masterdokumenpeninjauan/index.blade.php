@extends('layout/app') {{-- Ganti dengan layout kamu kalau beda --}}

@section('content')
<div class="container-fluid">
    <h4 class="mb-4">
        <i class="fas fa-folder-open mr-2 text-primary"></i> {{ $title }}
    </h4>

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover text-center">
                    <thead class="text-white" style="background-color: #3c8dbc;">
                        <tr>
                            <th style="width: 5%;">No.</th>
                            <th style="width: 15%;">Nomor</th>
                            <th style="width: 40%;">Nama Dokumen</th>
                            <th style="width: 20%;">File</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($dokumens as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>
                                <span class="badge badge-info p-2">{{ $item->nomor }}</span>
                            </td>
                            <td class="text-left">
                                <i class="fas fa-file-word text-primary mr-2 fa-lg"></i>
                                <strong>{{ $item->nama }}</strong><br>
                                <small class="text-muted">{{ $item->keterangan ?? '-' }}</small>
                            </td>
                            <td>
                                @if ($item->file_path)
                                    <a href="{{ route('master-dokumen-buku.view', $item->id) }}" target="_blank" class="btn btn-outline-info btn-sm mb-1">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                    <a href="{{ route('master-dokumen-buku.download', $item->id) }}" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-download"></i> Download
                                    </a>
                                @else
                                    <span class="text-muted">Tidak ada file</span>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>

                {{-- Opsional: Pagination --}}
                {{-- {{ $dokumens->links() }} --}}
            </div>
        </div>
    </div>
</div>
@endsection
