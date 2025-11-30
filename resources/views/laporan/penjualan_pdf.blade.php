<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Penjualan</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .text-right { text-align: right; }
        .line { margin: 10px 0; border-top: 1px solid #000; }
        .no-data { text-align: center; font-style: italic; }
    </style>
</head>
<body>
 <h3 style="text-align:center; margin:0;">TOKOKU</h3>
    <h3 style="text-align:center; margin:0;">LAPORAN PENJUALAN</h3>

    <div style="text-align:center; font-size:13px;">
        {{ $keterangan }}
    </div>

    @php 
        $grandTotal = 0;
        $totalQty = 0;
        $no = 1;
    @endphp

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode Transaksi</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Sales</th>
                <th>Jumlah</th>
                <th>Harga Satuan</th>
                <th>Total</th>
            </tr>
        </thead>

        <tbody>

        @forelse ($penjualan as $p)

            @foreach ($p->items as $item)
                @php
                    $grandTotal += $item->total;
                    $totalQty += $item->qty;        
                @endphp

                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal_transaksi)->format('d/m/Y') }}</td>
                    <td>{{ $p->kode_transaksi }}</td>
                    <td>{{ $p->pelanggan->name ?? '-' }}</td>
                    <td>{{ $item->product->nama ?? '-' }}</td>
                    <td>{{ $p->sales->nama ?? '-' }}</td>
                    <td>{{ $item->qty }}</td>

                    <td class="text-right">
                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($item->total, 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach

        @empty
            <tr>
                <td colspan="9" class="no-data">Tidak ada data penjualan</td>
            </tr>
        @endforelse

        </tbody>

        @if($grandTotal > 0)
    <tfoot>
    <!-- ROW TOTAL SUMMARY -->
    <tr style="font-weight:bold; background:#f2f2f2;">

        <!-- "TOTAL" di kiri -->
        <td colspan="6" class="text-left">TOTAL</td>

        <!-- total jumlah sejajar kolom JUMALH -->
        <td class="text-center">{{ number_format($totalQty, 0, ',', '.') }}</td>

        <!-- kolom harga satuan kosong -->
        <td></td>

        <!-- grand total sejajar kolom TOTAL -->
        <td class="text-right">
            Rp {{ number_format($grandTotal, 0, ',', '.') }}
        </td>

    </tr>
</tfoot>


        @endif
    </table>

</body>
</html>
