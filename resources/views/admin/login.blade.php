<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Masuk · {{ $site['site_name'] }}</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body>
    <div class="login">
        <form class="card" method="post" action="{{ route('admin.login') }}">
            @csrf
            <div style="display:flex;gap:10px;align-items:center">@include('partials.logo-mark')<h1>Admin {{ $site['site_name'] }}</h1></div>
            <div class="field">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')<div class="error">{{ $message }}</div>@enderror
            </div>
            <div class="field">
                <label for="password">Password</label>
                <input type="password" id="password" name="password" required>
            </div>
            <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
            <button class="btn" style="justify-content:center">Masuk</button>
        </form>
    </div>
</body>
</html>
