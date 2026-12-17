<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class StockController extends Controller
{
    public function index(Request $request)
    {
        // admin gudang hanya melihat form pengajuan
        if ($request->user()->role === 'admin_gudang') {
            return view('stok-ajuan', [
                'products' => Product::orderBy('nama')->get(),
            ]);
        }

        return view('stok', [
            'products' => Product::orderBy('nama')->get(),
            'logs' => StockLog::with('product', 'user')->latest()->get(),
            'edit' => StockLog::where('jumlah', '>', 0)->find($request->query('edit')),
        ]);
    }

    // tambah stok
    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|max:255',
        ]);

        DB::transaction(function () use ($data, $request) {
            Product::findOrFail($data['product_id'])->increment('stok', $data['jumlah']);
            StockLog::create($data + ['user_id' => $request->user()->id]);
        });

        return redirect('/stok')->with('status', 'Stok ditambahkan.');
    }

    // ubah jumlah pada catatan penambahan
    public function update(Request $request, StockLog $log)
    {
        $data = $request->validate([
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|max:255',
        ]);

        DB::transaction(function () use ($log, $data) {
            $log = StockLog::lockForUpdate()->findOrFail($log->id);
            $this->sesuaikan($log, $data['jumlah'] - $log->jumlah);
            $log->update($data);
        });

        return redirect('/stok')->with('status', 'Catatan stok diubah.');
    }

    // batalkan penambahan
    public function destroy(StockLog $log)
    {
        DB::transaction(function () use ($log) {
            $log = StockLog::lockForUpdate()->findOrFail($log->id);
            $this->sesuaikan($log, -$log->jumlah);
            $log->delete();
        });

        return redirect('/stok')->with('status', 'Catatan stok dihapus.');
    }

    private function sesuaikan(StockLog $log, int $selisih): void
    {
        // catatan barang rusak/hilang (minus) tidak boleh diubah
        abort_if($log->jumlah < 0, 403);

        $p = Product::withTrashed()->lockForUpdate()->findOrFail($log->product_id);

        if ($p->stok + $selisih < 0) {
            throw ValidationException::withMessages([
                'jumlah' => 'Stok tidak cukup, sebagian barang sudah terpakai.',
            ]);
        }

        $p->increment('stok', $selisih);
    }
}