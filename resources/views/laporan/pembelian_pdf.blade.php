<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pembelian</title>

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
    <h3 style="text-align:center; margin:0;">LAPORAN PEMBELIAN</h3>
    <div style="text-align:center; font-size:13px;">{{ $keterangan }}</div>

    @php
        $no = 1;
        $totalQty = 0;
        $grandTotal = 0;
    @endphp

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Kode Pembelian</th>
                <th>Supplier</th>
                <th>Produk</th>
                <th>Qty</th>
                <th>Harga Pokok</th>
                <th>Subtotal</th>
            </tr>
        </thead>

        <tbody>

        @forelse ($pembelian as $p)
            @foreach ($p->items as $item)

                @php
                    $subtotal = $item->qty * $item->harga_pokok;
                    $totalQty += $item->qty;
                    $grandTotal += $subtotal;
                @endphp

                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ \Carbon\Carbon::parse($p->tanggal)->format('d/m/Y') }}</td>
                    <td>{{ $p->kode }}</td>
                    <td>{{ $p->supplier->name ?? '-' }}</td>
                    <td>{{ $item->product->nama ?? '-' }}</td>
                    <td class="text-center">{{ $item->qty }}</td>

                    <td class="text-right">
                        Rp {{ number_format($item->harga_pokok, 0, ',', '.') }}
                    </td>

                    <td class="text-right">
                        Rp {{ number_format($subtotal, 0, ',', '.') }}
                    </td>
                </tr>

            @endforeach
        @empty
            <tr>
                <td colspan="8" class="no-data">Tidak ada data pembelian</td>
            </tr>
        @endforelse

        </tbody>

        @if ($grandTotal > 0)
        <tfoot>

            <!-- TOTAL BARIS -->
            <tr style="font-weight:bold; background:#f2f2f2;">

                <!-- TOTAL label -->
                <td colspan="5" class="text-left">TOTAL</td>

                <!-- total qty sejajar kolom qty -->
                <td class="text-center">{{ number_format($totalQty, 0, ',', '.') }}</td>

                <!-- harga pokok kosong -->
                <td></td>

                <!-- grand total sejajar kolom subtotal -->
                <td class="text-right">
                    Rp {{ number_format($grandTotal, 0, ',', '.') }}
                </td>

            </tr>

        </tfoot>
        @endif

    </table>

</body>
</html>
