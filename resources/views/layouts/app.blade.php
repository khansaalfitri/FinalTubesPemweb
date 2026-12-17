<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kastok | @yield('title')</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
@php
    $role = auth()->user()->role;
    $menu = [
        ['dashboard', 'Dashboard', ['pemilik', 'kasir', 'admin_gudang']],
        ['barang', 'Data Barang', ['pemilik', 'kasir', 'admin_gudang']],
        ['stok', 'Manajemen Stok', ['pemilik', 'admin_gudang']],
        ['kasir', 'Transaksi Penjualan', ['kasir']],
        ['transaksi', 'Transaksi', ['pemilik', 'kasir']],
        ['laporan', 'Laporan Penjualan', ['pemilik']],
        ['pengajuan', 'Pengajuan Perubahan', ['pemilik', 'admin_gudang']],
    ];
@endphp
<div class="layout">
    <aside class="sidebar">
        <a class="brand side-brand" href="/dashboard">
            <div class="brand-mark">K</div>
            <div><h2>Kastok</h2><p>Inventory Management</p></div>
        </a>
        <nav>
            @foreach ($menu as [$url, $label, $roles])
                @if (in_array($role, $roles))
                    <a href="/{{ $url }}" class="{{ request()->is($url.'*') ? 'active' : '' }}">{{ $label }}</a>
                @endif
            @endforeach
        </nav>
        <div class="side-user">
            <b>{{ auth()->user()->name }}</b>
            <form method="POST" action="/logout">
                @csrf
                <button class="btn btn-ghost full">Logout</button>
            </form>
        </div>
    </aside>
    <main class="main">
        <header class="topbar">
            <div>
                <h3>@yield('title')</h3>
                <p>Sistem Manajemen Inventaris dan Kasir Toko</p>
            </div>
            <div class="user-info"><b>{{ auth()->user()->username }}</b></div>
        </header>
        <section class="content">@yield('content')</section>
    </main>
</div>
</body>
</html>