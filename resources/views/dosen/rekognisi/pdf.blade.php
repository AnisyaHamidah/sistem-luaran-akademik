<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export Rekognisi Dosen</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 10px;
        }

        th, td {
            border: 1px solid #000;
            padding: 6px 8px;
            text-align: center;
        }

        th {
            background-color: #f0f0f0;
        }

        .badge {
            display: inline-block;
            padding: 2px 6px;
            border-radius: 4px;
            font-size: 10px;
            color: #fff;
        }

        .badge-primary {
            background-color: #007bff;
        }

        .badge-success {
            background-color: #28a745;
        }

        .badge-warning {
            background-color: #ffc107;
        }

        .badge-secondary {
            background-color: #6c757d;
        }
    </style>
</head>
<body>
    <h2>Data Rekognisi Dosen</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Dosen</th>
                <th>Prodi</th>
                <th>Jabatan</th>
                <th>Bidang</th>
                <th>Tahun</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($data as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $item->nama_dosen }}</td>
                    <td>{{ $item->prodi }}</td>
                    <td>{{ $item->jabatan }}</td>
                    <td>
                        @php
                            $badgeClass = match($item->bidang_rekognisi) {
                                'Penelitian' => 'badge-primary',
                                'Pengabdian Masyarakat' => 'badge-success',
                                'Penghargaan' => 'badge-warning',
                                default => 'badge-secondary'
                            };
                        @endphp
                        <span class="badge {{ $badgeClass }}">{{ $item->bidang_rekognisi }}</span>
                    </td>
                    <td>{{ $item->tahun_akademik }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
