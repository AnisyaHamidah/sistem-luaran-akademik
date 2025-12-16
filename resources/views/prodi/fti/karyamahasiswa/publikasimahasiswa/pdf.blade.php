<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $title ?? 'Laporan Publikasi Mahasiswa' }}</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            font-size: 11px;
            color: #333;
            margin: 25px;
        }

        .header {
            text-align: center;
            padding-bottom: 10px;
            margin-bottom: 20px;
            border-bottom: 3px solid #4a90e2;
        }

        .header h1 {
            font-size: 18px;
            color: #4a90e2;
            margin: 0;
        }

        .header p {
            margin: 5px 0;
            font-size: 12px;
            color: #555;
        }

        .info {
            background-color: #f5faff;
            padding: 10px;
            border-left: 4px solid #4a90e2;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .info p {
            margin: 4px 0;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 10.5px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 6px 8px;
            vertical-align: top;
        }

        th {
            background-color: #4a90e2;
            color: #fff;
            text-align: center;
            font-weight: bold;
        }

        td.text-center {
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        .no-data {
            text-align: center;
            color: #888;
            font-style: italic;
            padding: 20px;
        }

        .footer {
            margin-top: 40px;
            text-align: right;
            font-size: 10px;
            color: #777;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>{{ $title ?? 'Laporan Publikasi Mahasiswa' }}</h1>
        <p>Fakultas Teknologi Informasi - Universitas Catur Insan Cendekia</p>
    </div>

    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ $tanggal ?? \Carbon\Carbon::now()->format('d-m-Y') }}</p>
        <p><strong>Total Data:</strong> {{ $publikasiMahasiswa->count() }} Karya</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Mahasiswa</th>
                <th width="15%">NIM</th>
                <th width="10%">Tahun</th>
                <th>Judul Karya</th>
                <th width="15%">Kegiatan</th>
                <th width="15%">Jenis Publikasi</th>
                <th width="15%">Lampiran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($publikasiMahasiswa as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nm_mhs }}</td>
                    <td class="text-center">{{ $item->nim ?? '-' }}</td>
                    <td class="text-center">{{ $item->tahun }}</td>
                    <td>{{ $item->judul_karya }}</td>
                    <td class="text-center">{{ $item->kegiatan }}</td>
                    <td class="text-center">{{ $item->formatted_jenis_publikasi ?? '-' }}</td>
                    <td class="text-center">
                        {{ $item->file_upload ? basename($item->file_upload) : '-' }}
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="no-data">
                        Tidak ada data karya mahasiswa yang tersedia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ \Carbon\Carbon::now()->format('d F Y H:i:s') }}</p>
    </div>

</body>
</html>
