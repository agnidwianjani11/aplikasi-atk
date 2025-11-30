<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Laba Rugi</title>

    <style>
        body {
            font-family: sans-serif;
            font-size: 12px;
            color: #222;
        }

        .header {
            text-align: center;
            margin-bottom: 10px;
        }

        .title {
            font-weight: bold;
            font-size: 16px;
        }

        .periode {
            text-align:center;
            margin-bottom: 15px;
            font-size: 11px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }

        th, td {
            padding: 6px;
            border: 1px solid #ccc;
        }

        .col-1 { width: 70%; }
        .col-2 { width: 30%; text-align: right; }

        .section-title {
            background: #f2f2f2;
            font-weight: bold;
        }

        .total-row,
        .final-row {
            background: #fafafa;
            font-weight: bold;
        }
    </style>
</head>

<body>

<div class="header">
    <div class="title">TOKOKU</div>
    <div class="title">Laporan Laba Rugi</div>
    <div class="periode">Periode: {{ $data['periode_text'] }}</div>
</div>

{{-- ===================== SALDO AWAL ===================== --}}
<table>
    <tr class="section-title">
        <td class="col-1">Saldo Awal</td>
        <td class="col-2">Rp {{ number_format($data['saldo_awal'],0,',','.') }}</td>
    </tr>
</table>

{{-- ===================== PENDAPATAN ===================== --}}
<table>
    <tr class="section-title">
        <td class="col-1">Pendapatan</td>
        <td class="col-2"></td>
    </tr>

    <tr class="total-row">
        <td>Total Pendapatan</td>
        <td>Rp {{ number_format($data['pendapatan_total'],0,',','.') }}</td>
    </tr>
</table>

{{-- ===================== HPP ===================== --}}
<table>
    <tr class="section-title">
        <td class="col-1">Harga Pokok Penjualan (HPP)</td>
        <td class="col-2"></td>
    </tr>

    <tr class="total-row">
        <td>Total HPP</td>
        <td>Rp {{ number_format($data['hpp_total'],0,',','.') }}</td>
    </tr>
</table>

{{-- ===================== BEBAN ===================== --}}
<table>
    <tr class="section-title">
        <td class="col-1">Beban / Kas Keluar</td>
        <td class="col-2"></td>
    </tr>

    <tr class="total-row">
        <td>Total Beban</td>
        <td>Rp {{ number_format($data['beban_total'],0,',','.') }}</td>
    </tr>
</table>

{{-- ===================== LABA BERSIH ===================== --}}
<table>
    <tr class="section-title">
        <td class="col-1">Laba Bersih</td>
        <td class="col-2 final-row">Rp {{ number_format($data['laba_bersih'],0,',','.') }}</td>
    </tr>
</table>

{{-- ===================== SALDO AKHIR ===================== --}}
<table>
    <tr class="section-title">
        <td class="col-1">Saldo Akhir</td>
        <td class="col-2 final-row">Rp {{ number_format($data['saldo_akhir'],0,',','.') }}</td>
    </tr>
</table>

</body>
</html>
