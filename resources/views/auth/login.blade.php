<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>Login Admin — BRICKHUB</title>
    <style>
        body.login-page {
            background-color: #0F0F0F;
            background-image: url("{{ asset('images/login-background-v2.svg') }}");
            background-position: center;
            background-repeat: no-repeat;
            background-size: cover;
        }
    </style>
</head>
<body class="login-page flex min-h-screen items-center justify-center p-4 font-sans text-white antialiased">
<main class="w-full max-w-sm lg:translate-x-[20vw]">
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
                <div class="relative">
                    <input id="password" name="password" type="password" autocomplete="current-password"
                           class="w-full rounded-lg border bg-matte px-4 py-2.5 pr-12 focus:border-lego focus:outline-none {{ $errors->has('password') ? 'border-red-500' : 'border-line' }}">
                    <button id="toggle-password" type="button" class="absolute inset-y-0 right-3 flex items-center text-muted transition hover:text-lego focus:outline-none focus-visible:text-lego" aria-label="Tampilkan password" aria-controls="password" aria-pressed="false">
                        <svg id="password-eye-open" viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/><circle cx="12" cy="12" r="3"/></svg>
                        <svg id="password-eye-closed" viewBox="0 0 24 24" class="hidden h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M3 3l18 18M10.6 10.6a2 2 0 0 0 2.8 2.8"/><path d="M9.9 5.2A10.8 10.8 0 0 1 12 5c6.4 0 10 7 10 7a15.4 15.4 0 0 1-3.2 3.9M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7c1.4 0 2.6-.3 3.7-.8"/></svg>
                    </button>
                </div>
                @error('password') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
            </div>
            <button type="submit" class="w-full rounded-full bg-lego py-3 font-bold text-black hover:brightness-110">Login</button>
        </form>
    </div>
    <p class="mt-4 text-center text-sm"><a href="{{ route('home') }}" class="text-muted hover:text-lego">← Kembali ke toko</a></p>
</main>
<script>
    const passwordInput = document.getElementById('password');
    const togglePasswordButton = document.getElementById('toggle-password');
    const openPasswordEye = document.getElementById('password-eye-open');
    const closedPasswordEye = document.getElementById('password-eye-closed');

    togglePasswordButton?.addEventListener('click', () => {
        const passwordIsVisible = passwordInput.type === 'password';
        passwordInput.type = passwordIsVisible ? 'text' : 'password';
        togglePasswordButton.setAttribute('aria-pressed', passwordIsVisible ? 'true' : 'false');
        togglePasswordButton.setAttribute('aria-label', passwordIsVisible ? 'Sembunyikan password' : 'Tampilkan password');
        openPasswordEye.classList.toggle('hidden', passwordIsVisible);
        closedPasswordEye.classList.toggle('hidden', !passwordIsVisible);
    });
</script>
@include('partials.loading')
</body>
</html>
