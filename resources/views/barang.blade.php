@extends('layouts.app')

@section('title', 'Data Barang')

@section('content')
    @php $pemilik = auth()->user()->role === 'pemilik'; @endphp

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    @if ($pemilik)
        <section class="panel">
            <h3>{{ $edit ? 'Ubah Barang' : 'Tambah Barang' }}</h3>
            <form method="POST" action="{{ $edit ? '/barang/'.$edit->id : '/barang' }}" class="form-grid">
                @csrf
                @if ($edit) @method('PUT') @endif

                <div class="field">Kode
                    <input name="kode" value="{{ old('kode', $edit?->kode) }}" required>
                </div>
                <div class="field">Nama
                    <input name="nama" value="{{ old('nama', $edit?->nama) }}" required>
                </div>
                <div class="field">Kategori
                    <input name="kategori" value="{{ old('kategori', $edit?->kategori) }}" required>
                </div>
                <div class="field">Harga
                    <input type="number" name="harga" min="0" value="{{ old('harga', $edit?->harga) }}" required>
                </div>
                @unless ($edit)
                    <div class="field">Stok awal
                        <input type="number" name="stok" min="0" value="{{ old('stok', 0) }}" required>
                    </div>
                @endunless

                <div class="full-col">
                    <button class="btn">Simpan</button>
                    @if ($edit) <a class="btn btn-light" href="/barang">Batal</a> @endif
                </div>
            </form>
        </section>
    @endif

    <section class="panel table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th><th>Nama</th><th>Kategori</th><th>Harga</th><th>Stok</th>
                    @if ($pemilik) <th>Aksi</th> @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($products as $p)
                    <tr>
                        <td>{{ $p->kode }}</td>
                        <td>{{ $p->nama }}</td>
                        <td>{{ $p->kategori }}</td>
                        <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                        <td>{{ $p->stok }}</td>
                        @if ($pemilik)
                            <td class="actions">
                                <a class="btn btn-sm btn-light" href="/barang?edit={{ $p->id }}">Ubah</a>
                                <form method="POST" action="/barang/{{ $p->id }}" onsubmit="return confirm('Hapus barang ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td class="empty" colspan="6">Belum ada barang.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection