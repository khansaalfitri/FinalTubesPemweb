<?php

namespace App\Http\Controllers;

use App\Models\ChangeRequest;
use App\Models\Product;
use App\Models\StockLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ChangeRequestController extends Controller
{
    public function index(Request $request)
    {
        $query = ChangeRequest::with('product', 'user')->latest();

        // admin gudang hanya melihat pengajuannya sendiri
        if ($request->user()->role === 'admin_gudang') {
            $query->where('user_id', $request->user()->id);
        }

        return view('pengajuan', [
            'requests' => $query->get(),
            'products' => Product::orderBy('nama')->get(),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|exists:products,id',
            'jenis' => 'required|in:tambah,rusak,hilang',
            'jumlah' => 'required|integer|min:1',
            'alasan' => 'required|max:1000',
            'evidence' => 'nullable|image|max:2048', // opsional
        ]);

        if ($request->hasFile('evidence')) {
            $data['evidence'] = $request->file('evidence')->store('evidence', 'public');
        }

        ChangeRequest::create($data + ['user_id' => $request->user()->id]);

        return redirect('/pengajuan')->with('status', 'Pengajuan dikirim.');
    }

    public function setujui(Request $request, ChangeRequest $pengajuan)
    {
        DB::transaction(function () use ($pengajuan, $request) {
            $r = ChangeRequest::lockForUpdate()->findOrFail($pengajuan->id);

            if ($r->status !== 'menunggu') {
                throw ValidationException::withMessages(['status' => 'Pengajuan ini sudah diproses.']);
            }

            $p = Product::lockForUpdate()->findOrFail($r->product_id);

            // tambah = stok naik, rusak/hilang = stok turun
            $selisih = $r->jenis === 'tambah' ? $r->jumlah : -$r->jumlah;

            if ($p->stok + $selisih < 0) {
                throw ValidationException::withMessages([
                    'jumlah' => 'Stok '.$p->nama.' tidak cukup untuk dikurangi.',
                ]);
            }

            $p->increment('stok', $selisih);

            StockLog::create([
                'product_id' => $p->id,
                'user_id' => $request->user()->id,
                'jumlah' => $selisih,
                'keterangan' => ($r->jenis === 'tambah' ? 'Penambahan (pengajuan): ' : 'Barang '.$r->jenis.': ').$r->alasan,
            ]);

            $r->update(['status' => 'disetujui']);
        });

        return redirect('/pengajuan')->with('status', 'Pengajuan disetujui, stok diperbarui.');
    }

    public function tolak(ChangeRequest $pengajuan)
    {
        abort_unless($pengajuan->status === 'menunggu', 403);

        $pengajuan->update(['status' => 'ditolak']);

        return redirect('/pengajuan')->with('status', 'Pengajuan ditolak.');
    }
}