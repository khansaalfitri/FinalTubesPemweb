<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class KasirController extends Controller
{
    public function index()
    {
        return view('kasir', [
            'products' => Product::where('stok', '>', 0)->orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer',
            'items.*.qty' => 'required|integer|min:1',
            'metode' => 'required|in:tunai,qris,transfer',
            'bayar' => 'required_if:metode,tunai|nullable|integer|min:0',
            'bukti' => 'required_if:metode,qris,transfer|nullable|image|max:8192',
        ]);

        // gabungkan kalau barang yang sama terkirim dua kali
        $qtys = collect($data['items'])
            ->groupBy('product_id')
            ->map(fn ($rows) => $rows->sum('qty'));

        $trx = DB::transaction(function () use ($data, $qtys, $request) {
            $products = Product::whereIn('id', $qtys->keys())
                ->lockForUpdate()->get()->keyBy('id');

            // harga selalu diambil dari database, bukan dari browser
            $total = 0;
            foreach ($qtys as $id => $qty) {
                $p = $products->get($id);

                if (! $p) {
                    throw ValidationException::withMessages(['items' => 'Ada barang yang sudah tidak tersedia.']);
                }
                if ($p->stok < $qty) {
                    throw ValidationException::withMessages([
                        'items' => 'Stok '.$p->nama.' tidak cukup (sisa '.$p->stok.').',
                    ]);
                }
                $total += $p->harga * $qty;
            }

            $bayar = $data['metode'] === 'tunai' ? (int) $data['bayar'] : $total;

            if ($bayar < $total) {
                throw ValidationException::withMessages(['bayar' => 'Uang tunai kurang dari total.']);
            }

            $bukti = $request->hasFile('bukti')
                ? $request->file('bukti')->store('bukti', 'public')
                : null;

            $trx = Transaction::create([
                'user_id' => $request->user()->id,
                'metode' => $data['metode'],
                'total' => $total,
                'bayar' => $bayar,
                'kembalian' => $bayar - $total,
                'bukti' => $bukti,
            ]);

            foreach ($qtys as $id => $qty) {
                $p = $products->get($id);

                // nama dan harga disalin, supaya nota lama tidak berubah kalau harga diubah
                $trx->items()->create([
                    'product_id' => $p->id,
                    'nama' => $p->nama,
                    'harga' => $p->harga,
                    'qty' => $qty,
                ]);

                $p->decrement('stok', $qty);
            }

            return $trx;
        });

        return redirect('/kasir')->with(
            'status',
            'Transaksi #'.$trx->id.' berhasil. Total Rp '.number_format($trx->total, 0, ',', '.')
            .', kembalian Rp '.number_format($trx->kembalian, 0, ',', '.').'.'
        );
    }
}