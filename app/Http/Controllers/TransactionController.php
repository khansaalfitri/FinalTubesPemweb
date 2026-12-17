<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));

        $query = Transaction::with('user')->latest();

        // filter berdasarkan ID transaksi atau nama kasir
        if ($q !== '') {
            $query->where(function ($w) use ($q) {
                $w->whereHas('user', function ($u) use ($q) {
                    $u->where('name', 'like', '%'.$q.'%')
                      ->orWhere('username', 'like', '%'.$q.'%');
                });

                if (ctype_digit($q)) {
                    $w->orWhere('id', (int) $q);
                }
            });
        }

        return view('transaksi', [
            'transactions' => $query->limit(100)->get(),
            'q' => $q,
        ]);
    }

    public function show(Transaction $transaction)
    {
        $transaction->load('items', 'user');

        return view('transaksi-detail', ['trx' => $transaction]);
    }
}