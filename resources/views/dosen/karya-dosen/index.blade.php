@extends('layout/app')

@section('content')
    <!-- Page Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-graduate mr-2"></i>
            {{ $title }}
        </h1>
    </div>

    <!-- Flash Messages -->
    @if (session('message'))
        <div class="alert alert-{{ session('message_type', 'success') }} alert-dismissible fade show" role="alert">
            <i class="fas fa-{{ session('message_type') == 'success' ? 'check-circle' : 'exclamation-circle' }} mr-2"></i>
            {!! session('message') !!}
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Statistik Cards -->
    <div class="row mb-4">
        @php
            $stats = [
                [
                    'label' => 'Total Karya',
                    'jumlah' => $karyaDosens->total() ?? 0,
                    'color' => 'primary',
                    'icon' => 'book-open',
                ],
                [
                    'label' => 'Aplikasi',
                    'jumlah' => App\Models\KaryaDosen::where('jenis_karya', 'Aplikasi')->count(),
                    'color' => 'success',
                    'icon' => 'laptop-code',
                ],
                [
                    'label' => 'Publikasi',
                    'jumlah' => App\Models\KaryaDosen::where('jenis_karya', 'Publikasi')->count(),
                    'color' => 'info',
                    'icon' => 'newspaper',
                ],
                [
                    'label' => 'Buku',
                    'jumlah' => App\Models\KaryaDosen::where('jenis_karya', 'Buku')->count(),
                    'color' => 'warning',
                    'icon' => 'book',
                ],
                [
                    'label' => 'Lainnya',
                    'jumlah' => App\Models\KaryaDosen::where('jenis_karya', 'Lainnya')->count(),
                    'color' => 'secondary',
                    'icon' => 'certificate',
                ],
            ];
        @endphp
        @foreach ($stats as $stat)
            <div class="col-xl-3 col-md-6 mb-4">
                <div class="card border-left-{{ $stat['color'] }} shadow h-100 py-2">
                    <div class="card-body">
                        <div class="row no-gutters align-items-center">
                            <div class="col mr-2">
                                <div class="text-xs font-weight-bold text-{{ $stat['color'] }} text-uppercase mb-1">
                                    {{ $stat['label'] }}
                                </div>
                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stat['jumlah'] }}</div>
                            </div>
                            <div class="col-auto">
                                <i class="fas fa-{{ $stat['icon'] }} fa-2x text-gray-300"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- <!-- Filter & Search -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('karya-dosen.index') }}"> --}}
    {{-- <div class="row"> --}}
    {{-- <div class="col-md-3">
                        <div class="form-group">
                            <label for="jenis_karya">Jenis Karya</label>
                            <select name="jenis_karya" id="jenis_karya" class="form-control">
                                <option value="">-- Semua Jenis --</option>
                                <option value="Aplikasi" {{ request('jenis_karya') == 'Aplikasi' ? 'selected' : '' }}>Aplikasi</option>
                                <option value="Publikasi" {{ request('jenis_karya') == 'Publikasi' ? 'selected' : '' }}>Publikasi</option>
                                <option value="Buku" {{ request('jenis_karya') == 'Buku' ? 'selected' : '' }}>Buku</option>
                                <option value="Lainnya" {{ request('jenis_karya') == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="prodi">Program Studi</label>
                            <select name="prodi" id="prodi" class="form-control">
                                <option value="">-- Semua Prodi --</option>
                                <option value="Teknik Informatika" {{ request('prodi') == 'Teknik Informatika' ? 'selected' : '' }}>Teknik Informatika</option>
                                <option value="Sistem Informasi" {{ request('prodi') == 'Sistem Informasi' ? 'selected' : '' }}>Sistem Informasi</option>
                                <option value="DKV" {{ request('prodi') == 'DKV' ? 'selected' : '' }}>DKV</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label for="search">Pencarian</label>
                            <input type="text" name="search" id="search" class="form-control"
                                   placeholder="Cari nama dosen..." value="{{ request('search') }}">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label>&nbsp;</label>
                            <button type="submit" class="btn btn-primary btn-block">
                                <i class="fas fa-search"></i> Filter
                            </button>
                        </div>
                    </div> --}}
    {{-- </div> --}}
    {{-- </form>
        </div>
    </div> --}}

    <!-- Tombol Aksi -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div class="d-flex gap-3" style="gap: 10px;">
            <a href="{{ route('karya-dosen.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus mr-1"></i> Tambah Data
            </a>
            <a href="#" onclick="location.reload()" class="btn btn-success btn-sm">
                <i class="fas fa-sync-alt mr-1"></i> Sync
            </a>
        </div>

        <div class="btn-group">
            <button type="button" class="btn btn-success btn-sm dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-file-export mr-1"></i> Export
            </button>
            <div class="dropdown-menu">
                <a class="dropdown-item" href="{{ route('karya-dosen.export-excel') }}">
                    <i class="fas fa-file-excel text-success mr-1"></i> Excel
                </a>
                <a class="dropdown-item" href="{{ route('karya-dosen.export-pdf') }}">
                    <i class="fas fa-file-pdf text-danger mr-1"></i> PDF
                </a>
            </div>
        </div>
    </div>

    <!-- Tabel Data -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-table mr-2"></i> Data Karya Dosen
                @if ($karyaDosens->total() > 0)
                    <span class="badge badge-primary ml-2">{{ $karyaDosens->total() }} Data</span>
                @endif
            </h6>
        </div>
        <div class="card-body">
            @if ($karyaDosens->count() > 0)
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="bg-primary text-white">
                            <tr>
                                <th width="5%">No</th>
                                <th width="28%" class="text-center">Judul Publikasi/Karya</th>
                                <th width="17%" class="text-center">Tahun Pembuatan</th>
                                <th width="15%" class="text-center">Jenis Karya</th>
                                <th width="25%" class="text-center">Deskripsi</th>
                                <th width="10%" class="text-center">Lampiran</th>
                                <th width="10%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($karyaDosens as $index => $karya)
                                <tr>
                                    <td class="text-center">{{ $karyaDosens->firstItem() + $index }}</td>
                                    <td>
                                        <strong>{{ $karya->judul_karya }}</strong>
                                        <br><small class="text-muted">oleh: {{ $karya->nama_dosen }}</small>
                                        <br><small class="text-info">{{ $karya->prodi }}
                                        </small>
                                    </td>
                                    <td class="text-center">({{ $karya->tahun_pembuatan }})</td>
                                    <td class="text-center">
                                        @php
                                            $badgeColors = [
                                                'Aplikasi' => 'success',
                                                'Publikasi' => 'primary',
                                                'Buku' => 'warning',
                                                'Lainnya' => 'secondary',
                                            ];
                                            $color = $badgeColors[$karya->jenis_karya] ?? 'secondary';
                                        @endphp
                                        <span class="badge badge-{{ $color }}">{{ $karya->jenis_karya }}</span>
                                    </td>
                                    <td>
                                        @if ($karya->deskripsi)
                                            {{ Str::limit($karya->deskripsi, 100) }}
                                        @else
                                            <small class="text-muted">Tidak ada deskripsi</small>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        @if ($karya->file_karya)
                                            <div class="btn-group-vertical btn-group-sm">
                                                <a href="{{ asset('storage/' . $karya->file_karya) }}" target="_blank"
                                                    class="btn btn-outline-info btn-sm mb-1">
                                                    <i class="fas fa-eye mr-1"></i> Lihat
                                                </a>
                                                {{-- <a href="{{ route('karya-dosen.download', $karya->id) }}"
                                                    class="btn btn-outline-success btn-sm">
                                                    <i class="fas fa-download mr-1"></i> Download
                                                </a> --}}
                                            </div>
                                        @else
                                            <span class="badge badge-light">-</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group">
                                            <a href="{{ route('karya-dosen.edit', $karya->id) }}"
                                                class="btn btn-warning btn-sm" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="{{ route('karya-dosen.destroy', $karya->id) }}"
                                                class="btn btn-danger btn-sm"
                                                onclick="event.preventDefault(); if(confirm('Yakin hapus?')) { document.getElementById('deleteForm').action = this.href; document.getElementById('deleteForm').submit(); }"
                                                title="Hapus">
                                                <i class="fas fa-trash"></i>
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Menampilkan {{ $karyaDosens->firstItem() }} sampai {{ $karyaDosens->lastItem() }}
                        dari {{ $karyaDosens->total() }} data
                    </div>
                    <div>
                        {{ $karyaDosens->appends(request()->query())->links() }}
                    </div>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-folder-open fa-3x text-gray-300 mb-3"></i>
                    <h5 class="text-gray-600">Belum Ada Data Karya Dosen</h5>
                    <p class="text-muted">Silakan tambah data karya dosen dengan mengklik tombol "Tambah Data" di atas.</p>
                    <a href="{{ route('karya-dosen.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus mr-1"></i> Tambah Data Pertama
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Form Hapus -->
    <form id="deleteForm" method="POST" style="display: none;">
        @csrf
        @method('DELETE')
    </form>
    @if (session('saved'))
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Sukses',
                    text: '{{ session('message') }}',
                    confirmButtonColor: '#6c63ff', // ungu seperti di gambar
                    confirmButtonText: 'OK',
                    customClass: {
                        popup: 'swal2-rounded',
                        confirmButton: 'swal2-confirm-custom'
                    }
                });
            });
        </script>
    @endif
@endsection
