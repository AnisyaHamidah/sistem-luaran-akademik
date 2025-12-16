<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>{{ $title }}</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 11px;
            margin: 0;
            padding: 15px;
            color: #333;
        }

        .header {
            text-align: center;
            margin-bottom: 25px;
            border-bottom: 2px solid #4472C4;
            padding-bottom: 15px;
        }

        .header h1 {
            font-size: 16px;
            margin: 0;
            color: #4472C4;
            font-weight: bold;
            text-transform: uppercase;
        }

        .header p {
            font-size: 11px;
            margin: 5px 0;
            color: #666;
        }

        .summary {
            background-color: #f8f9fa;
            padding: 10px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #4472C4;
        }

        .summary-item {
            display: inline-block;
            margin-right: 20px;
            font-size: 10px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 9px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 6px;
            vertical-align: top;
        }

        th {
            background-color: #4472C4;
            color: white;
            font-weight: bold;
            text-align: center;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        .no-data {
            text-align: center;
            color: #666;
            font-style: italic;
            padding: 20px;
        }

        .footer {
            margin-top: 30px;
            text-align: right;
            font-size: 9px;
            color: #666;
            border-top: 1px solid #ddd;
            padding-top: 10px;
        }
    </style>
</head>

<body>
    <div class="header">
        <h1>{{ $title }}</h1>
        <p>Fakultas Teknologi Informasi - Universitas Catur Insan Cendekia</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::parse($tanggal)->format('d F Y') }}</p>
    </div>

    <div class="summary">
        <div class="summary-item">
            <strong>Total Mahasiswa:</strong> {{ $rataipk->count() }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="12%">NIM</th>
                <th width="20%">Nama</th>
                <th width="15%">Prodi</th>
                <th width="10%">Tahun Lulus</th>
                <th width="13%">Tanggal Lulus</th>
                <th width="10%">IPK</th>
                <th width="15%">Predikat</th>
            </tr>
        </thead>
        <tbody>
            @forelse($rataipk as $index => $item)
                <tr>
                    <td class="text-center">{{ $index + 1 }}</td>
                    <td>{{ $item->nim }}</td>
                    <td>{{ $item->nama }}</td>
                    <td>{{ $item->prodi }}</td>
                    <td class="text-center">{{ $item->tahun_lulus }}</td>
                    <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_lulus)->format('d-m-Y') }}</td>
                    <td class="text-center">{{ $item->ipk }}</td>
                    <td class="text-center">{{ $item->predikat }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="no-data">
                        Data IPK mahasiswa belum tersedia.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada: {{ now()->format('d F Y H:i:s') }} WIB
    </div>
</body>

</html>
