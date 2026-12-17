@extends('layouts.app')

@section('title', 'Detail Transaksi #'.$trx->id)

@section('content')
    <section class="panel">
        <h3>Transaksi #{{ $trx->id }}</h3>
        <div class="line"><span>Tanggal</span><span>{{ $trx->created_at->format('d/m/Y H:i') }}</span></div>
        <div class="line"><span>Kasir</span><span>{{ $trx->user->name }}</span></div>
        <div class="line"><span>Metode</span><span>{{ strtoupper($trx->metode) }}</span></div>
        <div class="line"><span>Total</span><span>Rp {{ number_format($trx->total, 0, ',', '.') }}</span></div>
        <div class="line"><span>Dibayar</span><span>Rp {{ number_format($trx->bayar, 0, ',', '.') }}</span></div>
        <div class="line"><span>Kembalian</span><span>Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</span></div>
        <br>
        <a class="btn btn-light" href="/transaksi">Kembali</a>
    </section>

    <section class="panel table-wrap">
        <h3>Barang</h3>
        <table>
            <thead><tr><th>Nama</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr></thead>
            <tbody>
                @foreach ($trx->items as $i)
                    <tr>
                        <td>{{ $i->nama }}</td>
                        <td>Rp {{ number_format($i->harga, 0, ',', '.') }}</td>
                        <td>{{ $i->qty }}</td>
                        <td>Rp {{ number_format($i->harga * $i->qty, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </section>

    @if ($trx->metode === 'tunai')
        <section class="panel">
            <h3>Struk</h3>
            <div class="receipt" id="struk">
                <h2>Kastok</h2>
                <p>Struk #{{ $trx->id }}<br>{{ $trx->created_at->format('d/m/Y H:i') }}<br>Kasir: {{ $trx->user->name }}</p>
                <hr>
                @foreach ($trx->items as $i)
                    <div class="receipt-row">
                        <span>{{ $i->nama }} x{{ $i->qty }}</span>
                        <span>Rp {{ number_format($i->harga * $i->qty, 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <hr>
                <div class="receipt-row"><b>Total</b><b>Rp {{ number_format($trx->total, 0, ',', '.') }}</b></div>
                <div class="receipt-row"><span>Tunai</span><span>Rp {{ number_format($trx->bayar, 0, ',', '.') }}</span></div>
                <div class="receipt-row"><span>Kembalian</span><span>Rp {{ number_format($trx->kembalian, 0, ',', '.') }}</span></div>
                <hr>
                <p>Terima kasih</p>
            </div>
            <button type="button" class="btn" onclick="cetak()">Cetak Struk</button>
        </section>

        <div id="printArea"></div>
        <script>
            function cetak() {
                // style.css hanya mencetak isi #printArea
                document.getElementById('printArea').innerHTML = document.getElementById('struk').outerHTML;
                window.print();
            }
        </script>
    @else
        <section class="panel">
            <h3>Bukti Pembayaran ({{ strtoupper($trx->metode) }})</h3>
            @if ($trx->bukti)
                <a href="{{ asset('storage/'.$trx->bukti) }}" target="_blank">
                    <img src="{{ asset('storage/'.$trx->bukti) }}" alt="Bukti pembayaran"
                         style="max-width:100%; max-height:480px; border-radius:8px">
                </a>
            @else
                <p class="muted">Tidak ada foto bukti.</p>
            @endif
        </section>
    @endif
@endsection