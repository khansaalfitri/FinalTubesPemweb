@extends('layouts.app')

@section('title', 'Laporan Penjualan')

@section('content')
    @php $rp = fn ($n) => 'Rp '.number_format($n, 0, ',', '.'); @endphp

    <section class="panel">
        <form method="GET" action="/laporan" class="toolbar">
            <select name="periode" id="periode" onchange="atur()">
                <option value="7" @selected($r['periode'] === '7')>7 hari terakhir</option>
                <option value="30" @selected($r['periode'] === '30')>30 hari terakhir</option>
                <option value="bulan" @selected($r['periode'] === 'bulan')>Per bulan dan tahun</option>
            </select>

            <span id="pilihBulan" style="display:contents">
                <select name="bulan">
                    @foreach ($bulanList as $no => $nama)
                        <option value="{{ $no }}" @selected($r['bulan'] === $no)>{{ $nama }}</option>
                    @endforeach
                </select>
                <input type="number" name="tahun" value="{{ $r['tahun'] }}" min="2000" max="2100" style="max-width:110px">
            </span>

            <button class="btn">Tampilkan</button>
            <button class="btn btn-success" formaction="/laporan/ekspor">Ekspor Excel</button>
        </form>
        <p class="muted">Periode: <b>{{ $r['label'] }}</b></p>
    </section>

    <div class="stats">
        <div class="stat"><span>Total Pendapatan</span><h2>{{ $rp($pendapatan) }}</h2></div>
        <div class="stat"><span>Jumlah Transaksi</span><h2>{{ $jumlah }}</h2></div>
        <div class="stat"><span>Produk Terjual</span><h2>{{ $produkTerjual }}</h2></div>
        <div class="stat"><span>Rata-rata Transaksi</span><h2>{{ $rp($rata) }}</h2></div>
    </div>

    <div class="grid2">
        <section class="panel table-wrap">
            <h3>Penjualan per Hari</h3>
            <table>
                <thead><tr><th>Tanggal</th><th>Transaksi</th><th>Pendapatan</th></tr></thead>
                <tbody>
                    @forelse ($perHari as $h)
                        <tr>
                            <td>{{ \Carbon\Carbon::parse($h->tgl)->format('d/m/Y') }}</td>
                            <td>{{ $h->jml }}</td>
                            <td>{{ $rp($h->total) }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="3">Tidak ada penjualan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="panel table-wrap">
            <h3>Penjualan per Produk</h3>
            <table>
                <thead><tr><th>Produk</th><th>Terjual</th><th>Pendapatan</th></tr></thead>
                <tbody>
                    @forelse ($perProduk as $p)
                        <tr>
                            <td>{{ $p->nama }}</td>
                            <td>{{ $p->terjual }}</td>
                            <td>{{ $rp($p->omzet) }}</td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="3">Tidak ada penjualan pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </div>

    <script>
        function atur() {
            const bulan = document.getElementById('periode').value === 'bulan';
            document.getElementById('pilihBulan').classList.toggle('hidden', !bulan);
        }
        atur();
    </script>
@endsection