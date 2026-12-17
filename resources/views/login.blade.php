<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kastok | Login</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body class="login-page">
    <section class="login-card">
        <div class="brand">
            <div class="brand-mark">K</div>
            <div>
                <h1>Kastok</h1>
                <p>Inventory & Cashier Management</p>
            </div>
        </div>

        <h2>Masuk ke akun</h2>
        <p class="muted">Masuk menggunakan akun sesuai hak akses.</p>

        <form method="POST" action="/login">
            @csrf
            <div class="field">
                <label for="username">Username</label>
                <input id="username" name="username" value="{{ old('username') }}" required>
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input id="password" name="password" type="password" required>
            </div>
            <button class="btn full" type="submit">Login</button>
            <p class="error">{{ $errors->first() }}</p>
        </form>
    </section>
</body>
</html>