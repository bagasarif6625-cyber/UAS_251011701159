<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Login Admin — BRICKHUB</title>
</head>
<body class="flex min-h-screen items-center justify-center bg-matte p-4 font-sans text-white antialiased">
<main class="w-full max-w-sm">
    <div class="rounded-2xl border border-line bg-panel p-8">
        <div class="text-center">@include('partials.logo')</div>
        <p class="mt-2 text-center text-sm text-muted">Masuk ke panel admin</p>

        <form method="POST" action="{{ route('login.proses') }}" class="mt-8 space-y-4" novalidate>
            @csrf
            <div>
                <label for="username" class="mb-1.5 block text-sm font-semibold">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" autocomplete="username" autofocus
                       class="w-full rounded-lg border bg-matte px-4 py-2.5 focus:border-lego focus:outline-none {{ $errors->has('username') ? 'border-red-500' : 'border-line' }}">
                @error('username') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="mb-1.5 block text-sm font-semibold">Password</label>
                <input id="password" name="password" type="password" autocomplete="current-password"
                       class="w-full rounded-lg border bg-matte px-4 py-2.5 focus:border-lego focus:outline-none {{ $errors->has('password') ? 'border-red-500' : 'border-line' }}">
                @error('password') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full rounded-full bg-lego py-3 font-bold text-black hover:brightness-110">Login</button>
        </form>
    </div>
    <p class="mt-4 text-center text-sm"><a href="{{ route('home') }}" class="text-muted hover:text-lego">← Kembali ke toko</a></p>
</main>
</body>
</html>
