<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SaldoAwal;
use App\Models\KasMasuk;
use App\Models\KasKeluar;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SaldoAwalExport;



class LaporanSaldoAwalController extends Controller
{
    // FUNGSI: Filter tanggal laporan
    private function filterDate($query, $filter, $awal = null, $akhir = null)
    {
        switch ($filter) {
            case 'hari_ini':
                $query->whereDate('created_at', Carbon::today());
                break;

            case 'bulan_ini':
                $query->whereMonth('created_at', Carbon::now()->month)
                      ->whereYear('created_at', Carbon::now()->year);
                break;

            case 'tahun_ini':
                $query->whereYear('created_at', Carbon::now()->year);
                break;

            case 'periode':
                if ($awal && $akhir) {
                    $query->whereBetween('created_at', [$awal, $akhir]);
                }
                break;

            case 'keseluruhan':
                // Tidak ada filter khusus
                break;
        }
    }

    // FUNGSI: Menentukan teks keterangan PDF
    private function keterangan($filter, $awal, $akhir)
    {
        return match ($filter) {
            'hari_ini'     => "Per Hari (" . Carbon::today()->format('d/m/Y') . ")",
            'bulan_ini'    => "Per Bulan (" . Carbon::now()->translatedFormat('F Y') . ")",
            'tahun_ini'    => "Per Tahun (" . Carbon::now()->year . ")",
            'periode'      => "Periode (" .
                               Carbon::parse($awal)->format('d/m/Y') . " - " .
                               Carbon::parse($akhir)->format('d/m/Y') . ")",
            'keseluruhan'  => "Keseluruhan Data",
            default        => "Semua Data",
        };
    }

    // EXPORT PDF LAPORAN SALDO AWAL & MUTASI
    public function exportPDF(Request $request)
    {
        // Ambil filter request
        $filter = $request->filter;
        $awal   = $request->start;
        $akhir  = $request->end;

        // AMBIL SALDO AWAL TERBARU
        $saldoAwal = SaldoAwal::orderBy('created_at', 'DESC')->value('jumlah') ?? 0;

        // AMBIL DATA KAS MASUK
        $masukQuery = KasMasuk::query();
        $this->filterDate($masukQuery, $filter, $awal, $akhir);
        $kasMasuk = $masukQuery->get();
        $totalMasuk = $kasMasuk->sum('jumlah');

        // AMBIL DATA KAS KELUAR
        $keluarQuery = KasKeluar::query();
        $this->filterDate($keluarQuery, $filter, $awal, $akhir);
        $kasKeluar = $keluarQuery->get();
        $totalKeluar = $kasKeluar->sum('jumlah');

        // HITUNG SALDO AKHIR
        $saldoAkhir = $saldoAwal - $totalKeluar + $totalMasuk;

        // SUSUN MUTASI KAS (MASUK & KELUAR)
        $mutasi = collect([]);

        // Tambah kas masuk ke mutasi
        foreach ($kasMasuk as $m) {
            $mutasi->push([
                'tanggal'    => $m->created_at->format('d/m/Y'),
                'keterangan' => $m->keterangan_kas ?? 'Kas Masuk',
                'masuk'      => $m->jumlah,
                'keluar'     => null,
            ]);
        }

        // Tambah kas keluar ke mutasi
        foreach ($kasKeluar as $k) {
            $mutasi->push([
                'tanggal'    => $k->created_at->format('d/m/Y'),
                'keterangan' => $k->keterangan ?? 'Kas Keluar',
                'masuk'      => null,
                'keluar'     => $k->jumlah,
            ]);
        }

        // Urutkan mutasi berdasarkan tanggal
        $mutasi = $mutasi->sortBy('tanggal')->values();

        // HITUNG SALDO BERJALAN
        $runningSaldo = $saldoAwal;

        $mutasi = $mutasi->map(function ($row) use (&$runningSaldo) {
            if ($row['masuk']) {
                $runningSaldo += $row['masuk'];
            }
            if ($row['keluar']) {
                $runningSaldo -= $row['keluar'];
            }

            $row['saldo'] = $runningSaldo;
            return $row;
        });

        // BUAT KETERANGAN FILTER (HEADER PDF)
        $keterangan = $this->keterangan($filter, $awal, $akhir);

        // GENERATE PDF DARI BLADE
        $pdf = Pdf::loadView('laporan.saldo_awal_pdf', [
            'saldoAwal'     => $saldoAwal,
            'mutasi'        => $mutasi,
            'totalKeluar'   => $totalKeluar,
            'totalMasuk'    => $totalMasuk,
            'saldoAkhir'    => $saldoAkhir,
            'keterangan'    => $keterangan,
        ]);

       // Tampilkan PDF di browser
        return response($pdf->output(), 200)
        ->header('Content-Type', 'application/pdf')
        ->header('Content-Disposition', 'inline; filename="laporan-saldo-awal.pdf"');
    }
public function exportExcel(Request $request)
{
    return Excel::download(
        new SaldoAwalExport(
            $request->filter,
            $request->start,
            $request->end
        ),
        'laporan-saldo-awal.xlsx'
    );
}

}