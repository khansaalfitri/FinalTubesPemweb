<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // tampilkan daftar barang, sekaligus form edit kalau ada ?edit=id
    public function index(Request $request)
    {
        return view('barang', [
            'products' => Product::orderBy('kode')->get(),
            'edit' => Product::find($request->query('edit')),
        ]);
    }

    public function store(Request $request)
    {
        Product::create($this->cek($request) + $request->validate([
            'stok' => 'required|integer|min:0',
        ]));

        return redirect('/barang')->with('status', 'Barang ditambahkan.');
    }

    public function update(Request $request, Product $product)
    {
        // stok tidak diubah di sini, hanya lewat Manajemen Stok
        $product->update($this->cek($request, $product->id));

        return redirect('/barang')->with('status', 'Barang diubah.');
    }

    public function destroy(Product $product)
    {
        $product->delete();

        return redirect('/barang')->with('status', 'Barang dihapus.');
    }

    private function cek(Request $request, $id = null)
    {
        return $request->validate([
            'kode' => 'required|unique:products,kode,'.$id,
            'nama' => 'required|max:255',
            'kategori' => 'required|max:100',
            'harga' => 'required|integer|min:0',
        ]);
    }
}