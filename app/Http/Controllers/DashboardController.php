<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionItem;

class DashboardController extends Controller
{
    // barang dianggap menipis kalau stoknya segini atau kurang
    private const BATAS_MENIPIS = 10;

    public function index()
    {
        $hariIni = Transaction::whereDate('created_at', today());

        // total penjualan per hari, 7 hari terakhir
        $perHari = Transaction::selectRaw('DATE(created_at) as tgl, SUM(total) as total')
            ->where('created_at', '>=', today()->subDays(6))
            ->groupBy('tgl')
            ->pluck('total', 'tgl');

        $tren = collect(range(6, 0))->map(function ($i) use ($perHari) {
            $d = today()->subDays($i);

            return [
                'label' => $d->format('d/m'),
                'total' => (int) ($perHari[$d->toDateString()] ?? 0),
            ];
        });

        // 5 produk terlaris dalam 30 hari terakhir
        $terlaris = TransactionItem::selectRaw('nama, SUM(qty) as terjual')
            ->where('created_at', '>=', today()->subDays(29))
            ->groupBy('nama')
            ->orderByDesc('terjual')
            ->limit(5)
            ->get();

        return view('dashboard', [
            'totalBarang' => Product::count(),
            'menipis' => Product::where('stok', '<=', self::BATAS_MENIPIS)->count(),
            'batas' => self::BATAS_MENIPIS,
            'jumlahHariIni' => (clone $hariIni)->count(),
            'penjualanHariIni' => (int) (clone $hariIni)->sum('total'),
            'terbaru' => Transaction::with('user')->latest()->limit(5)->get(),
            'tren' => $tren,
            'maksTren' => max(1, $tren->max('total')),
            'terlaris' => $terlaris,
            'maksTerlaris' => max(1, (int) $terlaris->max('terjual')),
        ]);
    }
}