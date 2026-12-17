<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionItem;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    private const BULAN = [
        1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni',
        'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember',
    ];

    public function index(Request $request)
    {
        $r = $this->rentang($request);
        $antara = [$r['mulai'], $r['akhir']];

        $jumlah = Transaction::whereBetween('created_at', $antara)->count();
        $pendapatan = (int) Transaction::whereBetween('created_at', $antara)->sum('total');

        return view('laporan', [
            'r' => $r,
            'bulanList' => self::BULAN,
            'jumlah' => $jumlah,
            'pendapatan' => $pendapatan,
            'rata' => $jumlah ? (int) round($pendapatan / $jumlah) : 0,
            'produkTerjual' => (int) TransactionItem::whereBetween('created_at', $antara)->sum('qty'),
            'perHari' => Transaction::selectRaw('DATE(created_at) as tgl, COUNT(*) as jml, SUM(total) as total')
                ->whereBetween('created_at', $antara)
                ->groupBy('tgl')->orderBy('tgl')->get(),
            'perProduk' => TransactionItem::selectRaw('nama, SUM(qty) as terjual, SUM(harga * qty) as omzet')
                ->whereBetween('created_at', $antara)
                ->groupBy('nama')->orderByDesc('terjual')->get(),
        ]);
    }

    // file CSV yang langsung terbuka di Excel
    public function ekspor(Request $request)
    {
        $r = $this->rentang($request);

        $transaksi = Transaction::with('items', 'user')
            ->whereBetween('created_at', [$r['mulai'], $r['akhir']])
            ->orderBy('id')->get();

        return response()->streamDownload(function () use ($transaksi, $r) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF"); // supaya huruf tidak rusak di Excel

            // argumen terakhir '' wajib di PHP 8.4 ke atas
            $tulis = fn (array $baris) => fputcsv($out, $baris, ';', '"', '');

            $tulis(['Laporan Penjualan Kastok', $r['label']]);
            $tulis(['Total pendapatan', $transaksi->sum('total')]);
            $tulis(['Jumlah transaksi', $transaksi->count()]);
            $tulis([]);
            $tulis(['ID', 'Tanggal', 'Kasir', 'Metode', 'Barang', 'Harga', 'Qty', 'Subtotal']);

            foreach ($transaksi as $t) {
                foreach ($t->items as $i) {
                    $tulis([
                        $t->id,
                        $t->created_at->format('d/m/Y H:i'),
                        $t->user->name,
                        strtoupper($t->metode),
                        $i->nama,
                        $i->harga,
                        $i->qty,
                        $i->harga * $i->qty,
                    ]);
                }
            }

            fclose($out);
        }, 'laporan-penjualan-'.$r['kode'].'.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function rentang(Request $request): array
    {
        $periode = $request->query('periode', '7');
        $bulan = (int) $request->query('bulan', now()->month);
        $tahun = (int) $request->query('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = now()->year;
        }

        if ($periode === 'bulan') {
            $mulai = Carbon::create($tahun, $bulan, 1)->startOfMonth();
            $akhir = (clone $mulai)->endOfMonth();
            $label = self::BULAN[$bulan].' '.$tahun;
            $kode = sprintf('%d-%02d', $tahun, $bulan);
        } elseif ($periode === '30') {
            $mulai = today()->subDays(29);
            $akhir = now()->endOfDay();
            $label = '30 hari terakhir';
            $kode = '30-hari';
        } else {
            $periode = '7';
            $mulai = today()->subDays(6);
            $akhir = now()->endOfDay();
            $label = '7 hari terakhir';
            $kode = '7-hari';
        }

        return compact('periode', 'bulan', 'tahun', 'mulai', 'akhir', 'label', 'kode');
    }
}