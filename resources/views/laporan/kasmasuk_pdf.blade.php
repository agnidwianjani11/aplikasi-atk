<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Kas Masuk</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .no-data { text-align: center; font-style: italic; }
    </style>
</head>
<body>

    <h3 style="text-align:center; margin:0;">TOKOKU</h3>
    <h3 style="text-align:center; margin:0;">LAPORAN KAS MASUK</h3>
    <div style="text-align:center; font-size:13px; margin-bottom: 5px;">
        {{ $keterangan }}
    </div>

    @php 
        $grandTotal = 0; 
        $totalQty = 0;
    @endphp

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Pelanggan</th>
                <th>Produk</th>
                <th>Qty</th>
                <th>Jumlah</th>
                <th>Keterangan</th>
            </tr>
        </thead>

        <tbody>
        @forelse ($kasMasuk as $k)

            @foreach($k->penjualan->items as $item)
                @php 
                    $grandTotal += $k->jumlah; 
                    $totalQty += $item->qty;
                @endphp

                <tr>
                    <td>{{ $loop->parent->iteration }}</td>

                    <td class="text-center">
                        {{ \Carbon\Carbon::parse($k->tanggal)->format('d/m/Y') }}
                    </td>

                    <td>{{ $k->penjualan->pelanggan->name ?? '-' }}</td>

                    <!-- PRODUK (tanpa xQty) -->
                    <td>{{ $item->product->nama }}</td>

                    <!-- QTY dipisah -->
                    <td class="text-center">{{ $item->qty }}</td>

                    <!-- JUMLAH KAS -->
                    <td class="text-right">
                        Rp {{ number_format($k->jumlah, 0, ',', '.') }}
                    </td>

                    <td>{{ $k->keterangan_kas }}</td>
                </tr>
            @endforeach

        @empty
            <tr>
                <td colspan="7" class="no-data">Tidak ada data kas masuk</td>
            </tr>
        @endforelse
        </tbody>

       @if($grandTotal > 0)
<tfoot>
    <tr style="font-weight:bold; background:#f2f2f2;">

        <!-- TOTAL di kiri (kolom 1–4) -->
        <td colspan="4" class="text-left">TOTAL</td>

        <!-- total qty -->
        <td class="text-center">
            {{ number_format($totalQty, 0, ',', '.') }}
        </td>

        <!-- grand total -->
        <td class="text-right">
            Rp {{ number_format($grandTotal, 0, ',', '.') }}
        </td>

        <!-- kolom keterangan kosong -->
        <td></td>

    </tr>
</tfoot>
@endif


    </table>

</body>
</html>
