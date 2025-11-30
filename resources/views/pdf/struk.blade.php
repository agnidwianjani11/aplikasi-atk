<!DOCTYPE html>
<html>
<head>
    <title>Struk Transaksi</title>
    <style>
        body {
            font-family: monospace;
            width: 280px;
            margin: auto;
            font-size: 13px;
        }
        .center { text-align: center; }
        .section-title {
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 5px;
            border-bottom: 1px dashed #000;
            padding-bottom: 3px;
        }
        table { width: 100%; }
        td { vertical-align: top; }
        .line { border-top: 1px dashed #000; margin: 8px 0; }
    </style>
</head>
<body>

<div class="center">
    <h3 style="margin:0; padding:0;">TOKO KU</h3>
    Jl. Kibandang Samaran<br>
    Klangenang, Cirebon<br>
</div>

<div class="line"></div>

<table>
    <tr>
        <td>Tanggal:</td>
        <td style="text-align:right;">{{ $transaksi->tanggal_transaksi }}</td>
    </tr>
    <tr>
        <td>No. Transaksi:</td>
        <td style="text-align:right;">{{ $transaksi->kode_transaksi }}</td>
    </tr>
</table>

@if($transaksi->pelanggan)
<div class="section-title">Pelanggan</div>
<table>
    <tr>
        <td>Nama</td>
        <td style="text-align:right;">{{ $transaksi->pelanggan->name }}</td>
    </tr>
    <tr>
        @if($transaksi->pelanggan->phone)

    <td>No. Telp</td>
    <td style="text-align:right;">{{ $transaksi->pelanggan->phone }}</td>
@endif

    </tr>
</table>
@endif

<div class="section-title">Detail Pembelian</div>

@foreach($transaksi->items as $i)
    <strong>{{ $i->product->nama ?? $i->product->name }}</strong><br>

    {{ $i->qty }} x {{ number_format($i->harga, 0, ',', '.') }}
    <span style="float:right;">
        Rp {{ number_format($i->total, 0, ',', '.') }}
    </span><br>

    <!-- DISKON PER ITEM DIHAPUS -->
@endforeach

<div class="line"></div>

<table>
    <tr>
        <td>Total Item</td>
        <td style="text-align:right;">{{ $transaksi->items->sum('qty') }}</td>
    </tr>

    @php
        $totalDiskon = $transaksi->items->sum('disc');
    @endphp

    @if($totalDiskon > 0)
    <tr>
        <td>Total Diskon</td>
        <td style="text-align:right;">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</td>
    </tr>
    @endif

    <tr>
        <td>Total Bayar</td>
        <td style="text-align:right;">Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
    </tr>

    <!-- TAMBAHAN BARU -->
    @if(isset($transaksi->diterima))
    <tr>
        <td>Diterima</td>
        <td style="text-align:right;">Rp {{ number_format($transaksi->diterima, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Kembalian</td>
        <td style="text-align:right;">Rp {{ number_format($transaksi->kembalian, 0, ',', '.') }}</td>
    </tr>
    @endif
</table>


<div class="line"></div>

<div class="center">Terima Kasih</div>

<script> window.print(); </script>

</body>
</html>