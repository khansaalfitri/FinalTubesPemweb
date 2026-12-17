@extends('layouts.app')

@section('title', 'Pengajuan Perubahan')

@section('content')
    @php
        $role = auth()->user()->role;
        $badge = ['menunggu' => 'orange', 'disetujui' => 'green', 'ditolak' => 'red'];
        $label = ['tambah' => 'Tambah stok', 'rusak' => 'Barang rusak', 'hilang' => 'Barang hilang'];
    @endphp

    @if (session('status'))
        <div class="notice">{{ session('status') }}</div>
    @endif
    @if ($errors->any())
        <p class="error">{{ $errors->first() }}</p>
    @endif

    @if ($role === 'admin_gudang')
        <section class="panel">
            <h3>Buat Pengajuan</h3>
            <form method="POST" action="/pengajuan" enctype="multipart/form-data" class="form-grid">
                @csrf
                <div class="field">Barang
                    <select name="product_id" required>
                        <option value="">Pilih barang</option>
                        @foreach ($products as $p)
                            <option value="{{ $p->id }}" @selected(old('product_id') == $p->id)>
                                {{ $p->nama }} (stok {{ $p->stok }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">Jenis
                    <select name="jenis" required>
                        @foreach ($label as $k => $v)
                            <option value="{{ $k }}" @selected(old('jenis') == $k)>{{ $v }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field">Jumlah
                    <input type="number" name="jumlah" min="1" value="{{ old('jumlah') }}" required>
                </div>
                <div class="field">Evidence (opsional)
                    <input type="file" name="evidence" accept="image/*">
                </div>
                <div class="field full-col">Alasan / keterangan
                    <textarea name="alasan" rows="3" required>{{ old('alasan') }}</textarea>
                </div>
                <div class="full-col">
                    <button class="btn">Kirim Pengajuan</button>
                </div>
            </form>
        </section>
    @endif

    <section class="panel table-wrap">
        <h3>Daftar Pengajuan</h3>
        <table>
            <thead>
                <tr>
                    <th>Tanggal</th><th>Barang</th><th>Jenis</th><th>Jumlah</th>
                    <th>Alasan</th><th>Evidence</th><th>Diajukan oleh</th><th>Status</th>
                    @if ($role === 'pemilik') <th>Aksi</th> @endif
                </tr>
            </thead>
            <tbody>
                @forelse ($requests as $r)
                    <tr>
                        <td>{{ $r->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $r->product->nama }}</td>
                        <td>{{ $label[$r->jenis] }}</td>
                        <td>{{ $r->jumlah }}</td>
                        <td>{{ $r->alasan }}</td>
                        <td>
                            @if ($r->evidence)
                                <a href="{{ asset('storage/'.$r->evidence) }}" target="_blank">Lihat</a>
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $r->user->name }}</td>
                        <td><span class="badge {{ $badge[$r->status] }}">{{ ucfirst($r->status) }}</span></td>
                        @if ($role === 'pemilik')
                            <td class="actions">
                                @if ($r->status === 'menunggu')
                                    <form method="POST" action="/pengajuan/{{ $r->id }}/setujui">
                                        @csrf
                                        <button class="btn btn-sm btn-success">Setujui</button>
                                    </form>
                                    <form method="POST" action="/pengajuan/{{ $r->id }}/tolak">
                                        @csrf
                                        <button class="btn btn-sm btn-danger">Tolak</button>
                                    </form>
                                @endif
                            </td>
                        @endif
                    </tr>
                @empty
                    <tr><td class="empty" colspan="9">Belum ada pengajuan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection