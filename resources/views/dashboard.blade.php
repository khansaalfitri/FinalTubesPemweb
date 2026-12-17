@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    @php $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.'); @endphp

    <div class="page-head">
        <div>
            <h1>Selamat datang, {{ auth()->user()->name }}!</h1>
            <p>Ringkasan toko hari ini</p>
        </div>
    </div>

    <div class="stats">
        <div class="stat">
            <span>Total Barang</span>
            <h2>{{ $totalBarang }}</h2>
            <span>jenis barang terdaftar</span>
        </div>
        <div class="stat">
            <span>Stok Menipis</span>
            <h2>{{ $menipis }}</h2>
            <span>stok {{ $batas }} atau kurang</span>
        </div>
        <div class="stat">
            <span>Transaksi Hari Ini</span>
            <h2>{{ $jumlahHariIni }}</h2>
            <span>transaksi</span>
        </div>
        <div class="stat">
            <span>Penjualan Hari Ini</span>
            <h2>{{ $rp($penjualanHariIni) }}</h2>
            <span>pendapatan</span>
        </div>
    </div>

    <div class="grid2">
        <section class="panel">
            <h3>Tren Penjualan 7 Hari Terakhir</h3>
            <div class="chart">
                @foreach ($tren as $t)
                    <div style="height: {{ max(2, round($t['total'] / $maksTren * 100)) }}%"
                         title="{{ $t['label'] }}: {{ $rp($t['total']) }}"></div>
                @endforeach
            </div>
            <div style="display:flex; gap:12px; padding:6px 10px 0">
                @foreach ($tren as $t)
                    <span style="flex:1; text-align:center; font-size:11px; color:#718096">{{ $t['label'] }}</span>
                @endforeach
            </div>
        </section>

        <section class="panel">
            <h3>Produk Terlaris (30 hari)</h3>
            @forelse ($terlaris as $p)
                <div style="margin-bottom:12px">
                    <div class="line" style="border:0; padding:0 0 5px">
                        <span>{{ $p->nama }}</span>
                        <b>{{ $p->terjual }} terjual</b>
                    </div>
                    <div style="height:7px; border-radius:4px; background:#3478b9; width: {{ round($p->terjual / $maksTerlaris * 100) }}%"></div>
                </div>
            @empty
                <p class="empty">Belum ada penjualan.</p>
            @endforelse
        </section>
    </div>

    <section class="panel table-wrap">
        <h3>Transaksi Terbaru</h3>
        <table>
            <thead>
                <tr><th>ID</th><th>Tanggal</th><th>Kasir</th><th>Metode</th><th>Total</th></tr>
            </thead>
            <tbody>
                @forelse ($terbaru as $t)
                    <tr>
                        <td>#{{ $t->id }}</td>
                        <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $t->user->name }}</td>
                        <td>{{ strtoupper($t->metode) }}</td>
                        <td>{{ $rp($t->total) }}</td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="5">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection