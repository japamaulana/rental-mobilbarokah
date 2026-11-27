<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk admin · {{ $business['name'] }}</title>
    <meta name="robots" content="noindex">
    @vite(['resources/css/app.css', 'resources/js/admin.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-brand-950 p-4">
    <main class="w-full max-w-sm rounded-2xl bg-white p-6 md:p-8">
        <p class="font-display text-2xl font-bold text-brand-950">{{ $business['name'] }}</p>
        <h1 class="mt-1 text-xl">Masuk ke panel admin</h1>

        @if ($errors->any())
            <p class="mt-4 rounded-xl border-2 border-accent-600 bg-accent-50 p-3" role="alert">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('admin.login.submit') }}" method="POST" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="username" class="field-label">Username</label>
                <input type="text" id="username" name="username" required autocomplete="username" autofocus
                    value="{{ old('username') }}" class="field">
            </div>
            <div>
                <label for="password" class="field-label">Password</label>
                <input type="password" id="password" name="password" required autocomplete="current-password" class="field">
            </div>
            <button type="submit" class="btn-brand w-full">Masuk</button>
        </form>

        <a href="{{ route('home') }}" class="btn-quiet mt-4 px-0">
            <i class="bi bi-arrow-left" aria-hidden="true"></i> Kembali ke website
        </a>
    </main>
</body>
</html>
