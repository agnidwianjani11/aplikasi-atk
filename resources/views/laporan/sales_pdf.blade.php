<!DOCTYPE html> 
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Sales</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .text-right { text-align: right; }
        .header { display: flex; justify-content: space-between; }
        .line { margin: 10px 0; border-top: 1px solid #000; }
        .no-data { text-align: center; font-style: italic; }
    </style>
</head>
<body>

    <div class="line"></div>

    <h3 style="text-align:center; margin:0;">TOKUKU</h3>
    <h3 style="text-align:center; margin:0;">LAPORAN SALES</h3>

    <div style="text-align:center; font-size:13px;">
        {{ $keterangan }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Sales</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Kota</th>
                <th>Provinsi</th>
                <th>Telepon</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($sales as $s)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $s->kode }}</td>
                <td>{{ $s->nama }}</td>
                <td>{{ $s->alamat }}</td>
                <td>{{ $s->kota }}</td>
                <td>{{ $s->provinsi }}</td>
                <td>{{ $s->telepon }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="no-data">Tidak ada data sales</td>
            </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>