<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Saldo Kas</title>

    <style>
           /* STYLE DASAR PDF */
        body { 
            font-family: sans-serif; 
            font-size: 12px; 
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }

        th, td { 
            border: 1px solid #000; 
            padding: 6px; 
        }

        th { 
            background: #f2f2f2; 
            text-align: center; 
            font-weight: bold; 
        }

        .text-right { 
            text-align: right; 
        }

        .section-title { 
            font-weight: bold; 
            margin-top: 20px; 
            margin-bottom: 5px; 
        }

        /* Hilangkan border untuk elemen tertentu */
        .no-border td, 
        .no-border th { 
            border: none !important; 
        }
    </style>
</head>

<body>

         <!-- JUDUL LAPORAN -->
    <h3 style="text-align:center; margin:0;">TOKOKU</h3>
    <h4 style="text-align:center; margin:0;">Laporan Saldo Kas</h4>

    <!-- KETERANGAN PERIODE -->
    <div style="text-align:center; font-size:13px;">
        {{ $keterangan }}
    </div>

         <!-- SALDO AWAL -->
    <table style="margin-top:20px;">
        <tr>
            <th>SALDO AWAL</th>

            <!-- Format angka dengan number_format -->
            <td class="text-right">
                {{ number_format($saldoAwal, 0, ',', '.') }}
            </td>
        </tr>
    </table>

         <!-- TABEL MUTASI KAS -->
    <div class="section-title">Mutasi Kas</div>

    <table>
        <thead>
            <tr>
                <th style="width: 18%;">Tanggal</th>
                <th style="width: 35%;">Keterangan</th>
                <th style="width: 15%;">Kas Masuk</th>
                <th style="width: 15%;">Kas Keluar</th>
                <th style="width: 17%;">Saldo</th>
            </tr>
        </thead>

        <tbody>
            {{-- Loop semua data mutasi --}}
            @foreach ($mutasi as $row)
                <tr>
                    <!-- Tanggal -->
                    <td>{{ $row['tanggal'] }}</td>

                    <!-- Keterangan transaksi -->
                    <td>{{ $row['keterangan'] }}</td>

                    <!-- Kas Masuk (jika 0 maka tampil "-") -->
                    <td class="text-right">
                        {{ $row['masuk'] ? number_format($row['masuk'], 0, ',', '.') : '-' }}
                    </td>

                    <!-- Kas Keluar (jika 0 maka tampil "-") -->
                    <td class="text-right">
                        {{ $row['keluar'] ? number_format($row['keluar'], 0, ',', '.') : '-' }}
                    </td>

                    <!-- Saldo berjalan -->
                    <td class="text-right">
                        {{ number_format($row['saldo'], 0, ',', '.') }}
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>


         <!-- RINGKASAN TOTAL -->
    <div class="section-title">Ringkasan</div>

    <table>
        <tr>
            <th>TOTAL KAS MASUK</th>
            <td class="text-right">
                {{ number_format($totalMasuk, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <th>TOTAL KAS KELUAR</th>
            <td class="text-right">
                {{ number_format($totalKeluar, 0, ',', '.') }}
            </td>
        </tr>

        <tr>
            <th>SALDO AKHIR</th>
            <td class="text-right">
                {{ number_format($saldoAkhir, 0, ',', '.') }}
            </td>
        </tr>
    </table>

</body>
</html>