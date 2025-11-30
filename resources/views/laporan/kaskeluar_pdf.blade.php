<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kas Keluar</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 15px; }
        th { background: #f2f2f2; padding: 6px; border: 1px solid #ccc; font-weight: bold; }
        td { padding: 6px; border: 1px solid #ccc; }
        .total { font-weight: bold; background: #fafafa; }
    </style>
</head>

<body>
<div class="header">
    <div class="title">TOKOKU</div>
    <div class="title">Laporan Kas Keluar</div>
    <div class="periode">{{ $keterangan }}</div>
</div>

<table>
    <thead>
        <tr>
            <th>Tanggal</th>
            <th>Penerima</th>
            <th>Keterangan</th>
            <th>Supplier</th>
            <th>Produk</th>
            <th>Jumlah</th>
        </tr>
    </thead>

    <tbody>
        @php $total = 0; @endphp

        @foreach ($kas as $k)
            @php
                $supplier = $k->pembelian->supplier->name ?? '-';
                $produk = '-';

                if ($k->pembelian && $k->pembelian->items->count() > 0) {
                    $produk = $k->pembelian->items->pluck('product.nama')->implode(', ');
                }

                $total += $k->jumlah;
            @endphp

            <tr>
                <td>{{ $k->tanggal }}</td>
                <td>{{ $k->nama_penerima }}</td>
                <td>{{ $k->keterangan }}</td>
                <td>{{ $supplier }}</td>
                <td>{{ $produk }}</td>
                <td>{{ number_format($k->jumlah, 0, ',', '.') }}</td>
            </tr>
        @endforeach

        <tr class="total">
            <td colspan="5" style="text-align:right">TOTAL</td>
            <td>{{ number_format($total, 0, ',', '.') }}</td>
        </tr>
    </tbody>
</table>

</body>
</html>
