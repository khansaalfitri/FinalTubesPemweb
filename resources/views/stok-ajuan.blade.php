@extends('layouts.app')

@section('title', 'Manajemen Stok')

@section('content')
    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <section class="panel">
        <h3>Ajukan Penambahan Stok</h3>
        <p class="muted">Stok baru bertambah setelah pemilik menyetujui pengajuan.</p>
        <form method="POST" action="/pengajuan" class="form-grid">
            @csrf
            <input type="hidden" name="jenis" value="tambah">

            <div class="field">Barang
                <select name="product_id" required>
                    <option value="">Pilih barang</option>
                    @foreach ($products as $p)
                        <option value="{{ $p->id }}">{{ $p->nama }} (stok {{ $p->stok }})</option>
                    @endforeach
                </select>
            </div>
            <div class="field">Jumlah
                <input type="number" name="jumlah" min="1" required>
            </div>
            <div class="field full-col">Keterangan
                <input name="alasan" required>
            </div>
            <div class="full-col">
                <button class="btn">Kirim Pengajuan</button>
                <a class="btn btn-light" href="/pengajuan">Lihat Status Pengajuan</a>
            </div>
        </form>
    </section>
@endsection