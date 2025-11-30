<!DOCTYPE html>
<html>
<head>
    <title>Cetak Pembelian</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; }
        @media print { .print-btn { display: none; } }
    </style>
</head>
<body>

<h2>Data Pembelian</h2>

<p>Kode Pembelian: {{ $data->kode }}</p>
<p>Tanggal: {{ $data->tanggal }}</p>
<p>Supplier: {{ $data->supplier->name }}</p>

<!-- Keterangan hanya tampil kalau ada -->
<!-- @if (!empty($data->keterangan))
<p>Keterangan: {{ $data->keterangan }}</p>
@endif -->

<table>
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga Pokok</th>
            <th>Diskon</th>
            <th>Subtotal</th>
        </tr>
    </thead>
    <tbody>
        @foreach($data->items as $item)
        <tr>
            <td>{{ $item->product->nama }}</td>
            <td>{{ $item->qty }}</td>
            <td>{{ number_format($item->harga_pokok) }}</td>
            <td>{{ number_format($item->diskon) }}</td>
            <td>{{ number_format($item->subtotal) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<script>
    window.print();
</script>

</body>
</html>