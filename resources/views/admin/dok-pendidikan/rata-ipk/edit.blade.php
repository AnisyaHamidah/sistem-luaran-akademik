@extends('layout/app')

@section('content')
    <div class="mb-4">
        <h1 class="h3 text-gray-800 d-flex align-items-center">
            <i class="fas fa-edit text-warning mr-2"></i>
            Edit Data Rata-Rata IPK
        </h1>
    </div>

    <div class="card shadow mb-4">
        <div class="card-body">
            {{-- Tampilkan pesan error validasi --}}
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('RataIpk.update', $rataIpk->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="nim" class="form-label fw-bold">NIM</label>
                        <input type="text" name="nim" id="nim" class="form-control" value="{{ old('nim', $rataIpk->nim) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="nama" class="form-label fw-bold">Nama</label>
                        <input type="text" name="nama" id="nama" class="form-control" value="{{ old('nama', $rataIpk->nama) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="prodi" class="form-label fw-bold">Program Studi</label>
                        <input type="text" name="prodi" id="prodi" class="form-control" value="{{ old('prodi', $rataIpk->prodi) }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label for="tahun_lulus" class="form-label fw-bold">Tahun Lulus</label>
                        <input type="text" name="tahun_lulus" id="tahun_lulus" class="form-control" value="{{ old('tahun_lulus', $rataIpk->tahun_lulus) }}" required>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="tanggal_lulus" class="form-label fw-bold">Tanggal Lulus</label>
                        <input type="date" name="tanggal_lulus" id="tanggal_lulus" class="form-control"
                            value="{{ old('tanggal_lulus', optional($rataIpk->tanggal_lulus)->format('Y-m-d')) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="ipk" class="form-label fw-bold">IPK</label>
                        <input type="number" step="0.01" name="ipk" id="ipk" class="form-control" value="{{ old('ipk', $rataIpk->ipk) }}" required>
                    </div>
                    <div class="col-md-3 mb-3">
                        <label for="predikat" class="form-label fw-bold">Predikat</label>
                        <input type="text" name="predikat" id="predikat" class="form-control" value="{{ old('predikat', $rataIpk->predikat) }}" required>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('RataIpk') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left mr-1"></i> Kembali
                    </a>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save mr-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
