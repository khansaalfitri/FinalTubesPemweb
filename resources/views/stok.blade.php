@extends('layouts.app')

@section('title', 'Manajemen Stok')

@section('content')
    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    <section class="panel">
        <h3>{{ $edit ? 'Ubah Catatan Stok' : 'Tambah Stok' }}</h3>
        <form method="POST" action="{{ $edit ? '/stok/'.$edit->id : '/stok' }}" class="form-grid">
            @csrf
            @if ($edit)
                @method('PUT')
                <div class="field">Barang
                    <input value="{{ $edit->product->nama }}" disabled>
                </div>
            @else
                <div class="field">Barang
                    <select name="product_id" required>
                        <option value="">Pilih barang</option>
                        @foreach ($products as $p)
                            <option value="{{ $p->id }}">{{ $p->nama }} (stok {{ $p->stok }})</option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="field">Jumlah
                <input type="number" name="jumlah" min="1" value="{{ old('jumlah', $edit?->jumlah) }}" required>
            </div>
            <div class="field full-col">Keterangan
                <input name="keterangan" value="{{ old('keterangan', $edit?->keterangan) }}">
            </div>

            <div class="full-col">
                <button class="btn">Simpan</button>
                @if ($edit) <a class="btn btn-light" href="/stok">Batal</a> @endif
            </div>
        </form>
    </section>

    <section class="panel table-wrap">
        <h3>Riwayat Stok</h3>
        <table>
            <thead>
                <tr><th>Tanggal</th><th>Barang</th><th>Jumlah</th><th>Keterangan</th><th>Oleh</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($logs as $log)
                    <tr>
                        <td>{{ $log->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $log->product->nama }}</td>
                        <td>{{ $log->jumlah }}</td>
                        <td>{{ $log->keterangan }}</td>
                        <td>{{ $log->user->name }}</td>
                        <td class="actions">
                            @if ($log->jumlah > 0)
                                <a class="btn btn-sm btn-light" href="/stok?edit={{ $log->id }}">Ubah</a>
                                <form method="POST" action="/stok/{{ $log->id }}" onsubmit="return confirm('Hapus catatan ini? Stok akan dikurangi.')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="6">Belum ada riwayat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection