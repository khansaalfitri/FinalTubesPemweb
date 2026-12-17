@extends('layouts.app')

@section('title', 'Transaksi')

@section('content')
    @php $badge = ['tunai' => 'green', 'qris' => 'orange', 'transfer' => 'orange']; @endphp

    <section class="panel table-wrap">
        <form method="GET" action="/transaksi" class="toolbar">
            <input name="q" value="{{ $q }}" placeholder="Cari ID transaksi atau nama kasir">
            <button class="btn">Cari</button>
            @if ($q !== '') <a class="btn btn-light" href="/transaksi">Reset</a> @endif
        </form>

        <table>
            <thead>
                <tr><th>ID</th><th>Tanggal</th><th>Kasir</th><th>Metode</th><th>Total</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @forelse ($transactions as $t)
                    <tr>
                        <td>#{{ $t->id }}</td>
                        <td>{{ $t->created_at->format('d/m/Y H:i') }}</td>
                        <td>{{ $t->user->name }}</td>
                        <td><span class="badge {{ $badge[$t->metode] }}">{{ strtoupper($t->metode) }}</span></td>
                        <td>Rp {{ number_format($t->total, 0, ',', '.') }}</td>
                        <td><a class="btn btn-sm btn-light" href="/transaksi/{{ $t->id }}">Detail</a></td>
                    </tr>
                @empty
                    <tr><td class="empty" colspan="6">Tidak ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
@endsection