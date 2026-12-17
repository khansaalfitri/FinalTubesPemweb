@extends('layouts.app')

@section('title', 'Transaksi Penjualan')

@section('content')
    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <div class="cart-grid">
        <section class="panel table-wrap">
            <h3>Pilih Barang</h3>
            <div class="toolbar">
                <input id="cari" placeholder="Cari kode atau nama barang">
            </div>
            <table>
                <thead>
                    <tr><th>Kode</th><th>Nama</th><th>Harga</th><th>Stok</th><th>Aksi</th></tr>
                </thead>
                <tbody id="daftar">
                    @forelse ($products as $p)
                        <tr data-cari="{{ strtolower($p->kode.' '.$p->nama) }}">
                            <td>{{ $p->kode }}</td>
                            <td>{{ $p->nama }}</td>
                            <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                            <td>{{ $p->stok }}</td>
                            <td><button type="button" class="btn btn-sm" onclick="tambah({{ $p->id }})">Tambah</button></td>
                        </tr>
                    @empty
                        <tr><td class="empty" colspan="5">Belum ada barang yang tersedia.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </section>

        <section class="panel">
            <h3>Keranjang</h3>
            <form method="POST" action="/kasir" enctype="multipart/form-data" id="formKasir">
                @csrf
                <div id="keranjang"></div>

                <div class="line total"><span>Total</span><span id="total">Rp 0</span></div>

                <div class="field">Metode Pembayaran
                    <select name="metode" id="metode">
                        <option value="tunai">Tunai</option>
                        <option value="qris">QRIS</option>
                        <option value="transfer">Transfer</option>
                    </select>
                </div>

                <div class="field" id="boxBayar">Uang Tunai
                    <input type="number" name="bayar" id="bayar" min="0">
                </div>
                <div class="line" id="boxKembalian"><span>Kembalian</span><span id="kembalian">Rp 0</span></div>

                <div class="field hidden" id="boxBukti">Foto Bukti Pembayaran
                    <input type="file" name="bukti" id="bukti" accept="image/*" capture="environment">
                </div>

                <p class="error" id="pesan"></p>
                <button class="btn full">Simpan Transaksi</button>
            </form>
        </section>
    </div>

        @php
        $katalog = $products->keyBy('id')->map(fn ($p) => [
            'nama' => $p->nama,
            'harga' => $p->harga,
            'stok' => $p->stok,
        ]);
    @endphp

    <script>
        const products = @json($katalog);

        const rp = n => 'Rp ' + Number(n).toLocaleString('id-ID');
        const esc = s => s.replace(/[&<>"']/g, c => ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;'}[c]));
        const el = id => document.getElementById(id);
        let cart = {};

        function tambah(id) {
            cart[id] = Math.min((cart[id] || 0) + 1, products[id].stok);
            render();
        }
        function ubah(id, v) {
            cart[id] = Math.max(1, Math.min(parseInt(v) || 1, products[id].stok));
            render();
        }
        function hapus(id) {
            delete cart[id];
            render();
        }
        function hitungTotal() {
            return Object.entries(cart).reduce((t, [id, q]) => t + products[id].harga * q, 0);
        }
        function hitungKembalian() {
            const selisih = Number(el('bayar').value || 0) - hitungTotal();
            el('kembalian').textContent = selisih >= 0 ? rp(selisih) : 'Kurang ' + rp(-selisih);
        }

        function render() {
            const ids = Object.keys(cart);
            el('keranjang').innerHTML = ids.length
                ? ids.map((id, i) => {
                    const p = products[id], q = cart[id];
                    return `<div class="line">
                        <div><b>${esc(p.nama)}</b><br>${rp(p.harga)} x
                            <input type="number" min="1" max="${p.stok}" value="${q}" style="width:70px"
                                   onchange="ubah(${id}, this.value)"></div>
                        <div>${rp(p.harga * q)}<br><a href="#" onclick="hapus(${id}); return false;">Hapus</a></div>
                        <input type="hidden" name="items[${i}][product_id]" value="${id}">
                        <input type="hidden" name="items[${i}][qty]" value="${q}">
                    </div>`;
                }).join('')
                : '<p class="empty">Keranjang masih kosong.</p>';

            el('total').textContent = rp(hitungTotal());
            hitungKembalian();
        }

        function gantiMetode() {
            const tunai = el('metode').value === 'tunai';
            el('boxBayar').classList.toggle('hidden', !tunai);
            el('boxKembalian').classList.toggle('hidden', !tunai);
            el('boxBukti').classList.toggle('hidden', tunai);
            el('bayar').disabled = !tunai;   // input disabled tidak ikut terkirim
            el('bukti').disabled = tunai;
        }

        el('metode').addEventListener('change', gantiMetode);
        el('bayar').addEventListener('input', hitungKembalian);

        el('cari').addEventListener('input', () => {
            const k = el('cari').value.toLowerCase();
            document.querySelectorAll('#daftar tr').forEach(tr =>
                tr.classList.toggle('hidden', !(tr.dataset.cari || '').includes(k)));
        });

        el('formKasir').addEventListener('submit', e => {
            el('pesan').textContent = '';
            if (!Object.keys(cart).length) {
                e.preventDefault();
                el('pesan').textContent = 'Keranjang masih kosong.';
            } else if (el('metode').value === 'tunai' && Number(el('bayar').value || 0) < hitungTotal()) {
                e.preventDefault();
                el('pesan').textContent = 'Uang tunai kurang dari total.';
            }
        });

        gantiMetode();
        render();
    </script>
@endsection