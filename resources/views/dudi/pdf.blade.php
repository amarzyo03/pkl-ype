<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Data DUDI</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            color: #1e293b;
        }

        h1 {
            margin: 0 0 16px;
            font-size: 18px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            border: 1px solid #94a3b8;
            padding: 6px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e2e8f0;
            font-weight: bold;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }
    </style>
</head>

<body>
    <h1>Data DUDI</h1>
    <table>
        <thead>
            <tr>
                <th>Nama DUDI</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>PIC</th>
                <th>Jurusan</th>
                <th>Guru Pembimbing</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($dudis as $dudi)
                <tr>
                    <td>{{ $dudi->nama }}</td>
                    <td>{{ $dudi->alamat }}</td>
                    <td>{{ $dudi->telp }}</td>
                    <td>{{ $dudi->pic }}</td>
                    <td>{{ $dudi->jurusan?->nama ?? '-' }}</td>
                    <td>{{ $dudi->guru?->nama ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Tidak ada data DUDI.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
