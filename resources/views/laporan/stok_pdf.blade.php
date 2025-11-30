<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Stok Barang</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; margin-bottom: 10px; }
        .company { font-size: 16px; font-weight: bold; }
        .title { font-size: 14px; font-weight: bold; }
        .periode { margin-top: 4px; font-size: 12px; }

        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #999; padding: 6px; }
        th { background: #f2f2f2; font-weight: bold; }

        .right { text-align: right; }
        .center { text-align: center; }

        .total-row { background: #f7f7f7; font-weight: 700; }
    </style>
</head>
<body>

<div class="header">
    <div class="title">TOKOKU</div>
    <div class="title">Laporan Stok Barang</div>
    <div class="periode">
        Periode: {{ $awal }}@if($akhir) s/d {{ $akhir }}@endif
    </div>
</div>

<table>
    <thead>
        <tr>
            <th>Kode</th>
            <th>Nama Barang</th>
            <th>Satuan</th>
            <th>Harga Pokok</th>
            <th>Harga Jual</th>
            <th>Stok Awal</th>
            <th>Stok Masuk</th>
            <th>Stok Keluar</th>
            <th>Stok Akhir</th>
        </tr>
    </thead>
    <tbody>
        @foreach($produk as $p)
        <tr>
            <td>{{ $p['kode'] }}</td>
            <td>{{ $p['nama'] }}</td>
            <td>{{ $p['satuan'] }}</td>
            <td class="right">Rp {{ number_format($p['harga_pokok'],0,',','.') }}</td>
            <td class="right">Rp {{ number_format($p['harga_jual'],0,',','.') }}</td>
            <td class="center">{{ $p['stok_awal'] }}</td>
            <td class="center">{{ $p['stok_masuk'] }}</td>
            <td class="center">{{ $p['stok_keluar'] }}</td>
            <td class="center">{{ $p['stok_akhir'] }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

</body>
</html>
