<!DOCTYPE html>
<html>
<head>
    <title>Struk Pembelian</title>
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
    Jl. Sukaraja<br>
    Majalengka<br>
</div>

<div class="line"></div>

<table>
    <tr>
        <td>Tanggal:</td>
        <td style="text-align:right;">{{ $pembelian->tanggal }}</td>
    </tr>
    <tr>
        <td>No. Pembelian:</td>
        <td style="text-align:right;">{{ $pembelian->kode }}</td>
    </tr>
</table>

@if($pembelian->supplier)
<div class="section-title">Supplier</div>
<table>
    <tr>
        <td>Nama</td>
        <td style="text-align:right;">{{ $pembelian->supplier->nama ?? $pembelian->supplier->name }}</td>
    </tr>
    @if(isset($pembelian->supplier->phone))
    <tr>
        <td>No. Telp</td>
        <td style="text-align:right;">{{ $pembelian->supplier->phone }}</td>
    </tr>
    @endif
</table>
@endif

<div class="section-title">Detail Barang</div>

@foreach($pembelian->items as $i)
    <strong>{{ $i->product->nama ?? $i->product->name }}</strong><br>

    {{ $i->qty }} x {{ number_format($i->harga_beli, 0, ',', '.') }}
    <span style="float:right;">
        Rp {{ number_format($i->subtotal, 0, ',', '.') }}
    </span><br>
@endforeach

<div class="line"></div>

<table>
    <tr>
        <td>Total Item</td>
        <td style="text-align:right;">{{ $pembelian->items->sum('qty') }}</td>
    </tr>

    @if($pembelian->items->sum('diskon') > 0)
    <tr>
        <td>Total Diskon</td>
        <td style="text-align:right;">Rp {{ number_format($pembelian->items->sum('diskon'), 0, ',', '.') }}</td>
    </tr>
    @endif

    <tr>
        <td>Total Harga</td>
        <td style="text-align:right;">Rp {{ number_format($pembelian->total_harga, 0, ',', '.') }}</td>
    </tr>

    @if(isset($pembelian->pembayaran))
    <tr>
        <td>Pembayaran</td>
        <td style="text-align:right;">Rp {{ number_format($pembelian->pembayaran, 0, ',', '.') }}</td>
    </tr>
    <tr>
        <td>Kembalian</td>
        <td style="text-align:right;">Rp {{ number_format($pembelian->kembalian, 0, ',', '.') }}</td>
    </tr>
    @endif
</table>

<div class="line"></div>

<div class="center">Terima Kasih</div>

<script> window.print(); </script>

</body>
</html>