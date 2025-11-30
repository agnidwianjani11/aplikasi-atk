<!DOCTYPE html>
<html>
<head>
    <title>Cetak Transaksi</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h2 { margin-bottom: 5px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        table, th, td { border: 1px solid #ddd; }
        th, td { padding: 8px; text-align: left; }
        .header-info { margin-bottom: 15px; }
        .print-btn { 
            padding: 8px 14px; 
            background: #007bff; 
            color: white; 
            border-radius: 5px; 
            border: none;
            cursor: pointer;
            margin-bottom: 20px;
        }
        @media print {
            .print-btn { display: none; }
        }
    </style>
</head>
<body>

<h2>Data Penjualan</h2>

<p>Kode Transaksi: {{ $data->kode_transaksi }}</p>
<p>Tanggal: {{ $data->tanggal_transaksi }}</p>
<p>Pelanggan: {{ $data->pelanggan->name }}</p>
<p>Sales: {{ $data->sales->nama }}</p>
<p>Keterangan: {{ $data->keterangan }}</p>

<table border="1" cellpadding="6" cellspacing="0">
    <thead>
        <tr>
            <th>Produk</th>
            <th>Qty</th>
            <th>Harga</th>
            <th>Total</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data->items as $item)
        <tr>
            <td>{{ $item->product->nama }}</td>
            <td>{{ $item->qty }}</td>
            <td>{{ number_format($item->harga) }}</td>
            <td>{{ number_format($item->total) }}</td>
        </tr>
        @endforeach
    </tbody>
</table>

<script>
    window.print();
</script>