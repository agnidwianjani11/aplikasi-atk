<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pelanggan</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .text-right { text-align: right; }
        .line { margin: 10px 0; border-top: 1px solid #000; }
    </style>
</head>
<body>

    <div class="line"></div>

    <h3 style="text-align:center; margin:0;">TOKOKU</h3>
    <h3 style="text-align:center; margin:0;">LAPORAN PELANGGAN</h3>

    <div style="text-align:center; font-size:13px;">
        {{ $keterangan }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Telepon</th>
                <th>Dibuat</th>
            </tr>
        </thead>

        <tbody>
            @foreach($pelanggan as $p)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->name }}</td>
                <td>{{ $p->address }}</td>
                <td>{{ $p->city }}</td>
                <td>{{ $p->phone }}</td>
                <td>{{ \Carbon\Carbon::parse($p->created_at)->format('d/m/Y') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>