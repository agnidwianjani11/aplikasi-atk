<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Produk</title>

    <style>
        body { font-family: sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #000; padding: 6px; }
        th { background: #f2f2f2; text-align: center; font-weight: bold; }
        .text-right { text-align: right; }
        .text-center { text-align: center; }
        .no-data { text-align: center; font-style: italic; }
        .line { margin: 10px 0; border-top: 1px solid #000; }
        .summary-table { width: 40%; float: right; margin-top: 20px; }
        .summary-table th { width: 50%; }
    </style>
</head>
<body>

    <div class="line"></div>

    <h3 class="text-center" style="margin: 0;">TOKOKU</h3>
    <h3 class="text-center" style="margin: 0;">LAPORAN PRODUK</h3>

    <div class="text-center" style="font-size: 13px; margin-top: 4px;">
        {{ $keterangan }}
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Kode Produk</th>
                <th>Nama Produk</th>
                <th>Stok</th>
                <th>Satuan</th>
                <th>Harga Pokok</th>
                <th>Harga Jual</th>
                <th>Supplier</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($product as $p)
            <tr>
                <td class="text-center">{{ $loop->iteration }}</td>
                <td>{{ $p->kode }}</td>
                <td>{{ $p->nama }}</td>
                <td class="text-center">{{ $p->stok }}</td>
                <td class="text-center">{{ $p->satuan }}</td>

                <td class="text-right">
                    Rp {{ number_format($p->harga_pokok, 0, ',', '.') }}
                </td>

                <td class="text-right">
                    Rp {{ number_format($p->harga_jual, 0, ',', '.') }}
                </td>

                <td>{{ $p->supplier->name ?? '-' }}</td>
            </tr>

            @empty
            <tr>
                <td colspan="8" class="no-data">Tidak ada data produk</td>
            </tr>
            @endforelse
        </tbody>
        </tbody>

        <!-- ROW TOTAL -->
        <tr style="font-weight: bold; background: #f2f2f2;">
            <td colspan="3" class="text-left">TOTAL</td>

            <!-- total stok sejajar kolom stok -->
            <td class="text-center">{{ number_format($total_stok, 0, ',', '.') }}</td>

            <!-- kolom satuan kosong -->
            <td></td>

            <!-- kolom harga beli kosong -->
            <td></td>

            <!-- total harga jual sejajar kolom harga jual -->
            <td class="text-right">Rp {{ number_format($total_harga_jual, 0, ',', '.') }}</td>

            <!-- kolom supplier kosong -->
            <td></td>
        </tr>
    </table>

</body>
</html>
