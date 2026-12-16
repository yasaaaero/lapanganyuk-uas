<!DOCTYPE html>
<html>
<head>
    <title>Laporan Data Lapangan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #263b50;
        }

        h2 {
            text-align: center;
            margin-bottom: 5px;
        }

        p {
            text-align: center;
            margin-bottom: 25px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            background-color: #143D60;
            color: white;
            padding: 10px;
        }

        td {
            border: 1px solid #cccccc;
            padding: 9px;
            text-align: center;
        }

        tr:nth-child(even) {
            background-color: #f1f5eb;
        }
    </style>
</head>
<body>

    <h2>LAPORAN DATA LAPANGAN OLAHRAGA</h2>
    <p>LAPANGANYUK</p>

    <table>
        <thead>
            <tr>
                <th>ID Lapangan</th>
                <th>Nama Lapangan</th>
                <th>Jenis</th>
                <th>Lokasi</th>
                <th>Kondisi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($lapangans as $lapangan)
                <tr>
                    <td>{{ $lapangan->id_lapangan }}</td>
                    <td>{{ $lapangan->nama_lapangan }}</td>
                    <td>{{ $lapangan->jenis }}</td>
                    <td>{{ $lapangan->lokasi }}</td>
                    <td>{{ $lapangan->kondisi }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Belum ada data lapangan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>