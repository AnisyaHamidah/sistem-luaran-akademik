<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            margin: 20px;
            font-size: 12px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #1E4F91;
            padding-bottom: 10px;
        }

        .header h1 {
            margin: 0;
            font-size: 20px;
            color: #1E4F91;
        }

        .header p {
            margin: 5px 0;
            font-size: 14px;
        }

        .info {
            background-color: #f5f5f5;
            padding: 10px 15px;
            border-left: 4px solid #1E4F91;
            margin-bottom: 20px;
            border-radius: 4px;
        }

        .info p {
            margin: 4px 0;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        th,
        td {
            border: 1px solid #999;
            padding: 8px;
            vertical-align: top;
        }

        th {
            background-color: #1E4F91;
            color: white;
            font-weight: bold;
            text-align: center;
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
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Fakultas Teknologi Informasi - Universitas Catur Insan Cendekia</p>
    </div>

    <div class="info">
        <p><strong>Tanggal Cetak:</strong> {{ $tanggal ?? now()->format('d-m-Y') }}</p>
        <p><strong>Total Data:</strong> {{ $mahasiswaHki->count() }} Karya</p>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th>Nama Mahasiswa</th>
                <th width="10%">Tahun</th>
                <th>Judul Karya</th>
                <th width="15%">Kegiatan</th>
                <th width="15%">Lampiran</th>
            </tr>
        </thead>
        <tbody>
            @forelse($mahasiswaHki as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nm_mhs }}</td>
                    <td class="text-center">{{ $item->tahun }}</td>
                    <td>{{ $item->judul_karya }}</td>
                    <td class="text-center">{{ $item->kegiatan }}</td>
                    <td class="text-center">
                        @if ($item->lampiran)
                            <a href="{{ asset('storage/lampiran/' . $item->lampiran) }}" target="_blank">Lihat</a>
                        @else
                            -
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="no-data">Tidak ada data karya mahasiswa yang tersedia.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        <p>Dicetak pada: {{ now()->format('d F Y H:i:s') }} WIB</p>
    </div>
</body>

</html>
