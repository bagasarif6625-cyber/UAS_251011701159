<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    @include('partials.head')
    <title>@yield('title', 'BRICKHUB') | Premium LEGO Store</title>
</head>
<body class="min-h-screen bg-matte font-sans text-white antialiased">
    <header class="sticky top-0 z-30 border-b border-line bg-[#0F0F0F]/95 backdrop-blur">
        <div class="mx-auto flex min-h-[88px] max-w-[1496px] flex-wrap items-center justify-between gap-5 px-6 py-3">
            <a href="{{ route('home') }}" aria-label="BRICKHUB beranda">@include('partials.logo')</a>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-x-6 gap-y-2 text-sm font-semibold">
                <a href="{{ route('home') }}" class="border-b-2 px-2 py-2 hover:text-lego {{ request()->routeIs('home') ? 'border-lego text-lego' : 'border-transparent' }}">Home</a>
                <div class="group relative">
                    <a href="{{ route('koleksi') }}" class="border-b-2 border-transparent px-2 py-2 hover:border-lego hover:text-lego {{ request()->routeIs('koleksi', 'mainan.detail') ? 'text-lego' : '' }}">Shop <span class="text-[10px]">▼</span></a>
                    <div class="invisible absolute left-0 top-full z-40 w-44 rounded-xl border border-line bg-panel p-2 opacity-0 shadow-xl transition group-focus-within:visible group-focus-within:opacity-100 group-hover:visible group-hover:opacity-100">
                        <a href="{{ route('koleksi') }}" class="block rounded-lg px-3 py-2 hover:bg-line">Semua Koleksi</a>
                        <a href="{{ route('koleksi', ['cari' => 'LEGO']) }}" class="block rounded-lg px-3 py-2 hover:bg-line">LEGO Sets</a>
                    </div>
                </div>
                <a href="{{ route('tentang') }}" class="px-2 py-2 hover:text-lego {{ request()->routeIs('tentang') ? 'text-lego' : '' }}">About</a>
                <a href="{{ route('kontak') }}" class="px-2 py-2 hover:text-lego {{ request()->routeIs('kontak') ? 'text-lego' : '' }}">Contact</a>
            </nav>
            <div class="flex items-center gap-3">
                <form action="{{ route('koleksi') }}" method="GET" class="relative hidden lg:block">
                    <label class="sr-only" for="nav-search">Cari produk</label>
                    <svg viewBox="0 0 24 24" class="pointer-events-none absolute left-4 top-3 h-4 w-4 text-muted" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m20 20-4-4"/></svg>
                    <input id="nav-search" name="cari" type="search" value="{{ request('cari') }}" placeholder="Search LEGO sets..." class="w-52 rounded-full border border-line bg-panel py-2.5 pl-11 pr-4 text-xs text-white placeholder:text-muted focus:border-lego focus:outline-none xl:w-60">
                </form>
                @auth
                    <a href="{{ route('admin.mainan.index') }}" class="rounded-full bg-lego px-4 py-2 text-sm font-bold text-black">Dashboard</a>
                @endauth
            </div>
        </div>
    </header>

    <main>@yield('content')</main>

    <footer class="mt-16 border-t border-line bg-[#0A0A0A]">
        <div class="mx-auto grid max-w-[1496px] gap-8 px-6 py-10 sm:grid-cols-3">
            <div>
                <button id="admin-login-trigger" type="button" class="rounded focus:outline-none focus-visible:ring-2 focus-visible:ring-lego" aria-label="Buka akses admin" title="Buka akses admin">
                    @include('partials.logo')
                </button>
                <p class="mt-3 max-w-xs text-sm text-muted">Pilihan mainan dan set LEGO untuk menumbuhkan kreativitas.</p>
            </div>
            <div>
                <h2 class="font-bold">Jelajahi</h2>
                <ul class="mt-3 space-y-2 text-sm text-muted">
                    <li><a href="{{ route('home') }}" class="hover:text-lego">Beranda</a></li>
                    <li><a href="{{ route('koleksi') }}" class="hover:text-lego">Koleksi</a></li>
                    <li><a href="{{ route('tentang') }}" class="hover:text-lego">Tentang</a></li>
                    <li><a href="{{ route('kontak') }}" class="hover:text-lego">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h2 class="font-bold">Kontak</h2>
                <ul class="mt-3 space-y-2 text-sm text-muted">
                    <li>Bintaro, Tangerang Selatan</li>
                    <li><a href="mailto:halo@brickhub.test" class="hover:text-lego">halo@brickhub.test</a></li>
                    <li>Senin–Sabtu, 09.00–17.00 WIB</li>
                </ul>
            </div>
        </div>
        <p class="border-t border-line px-4 py-5 text-center text-xs text-muted">&copy; {{ date('Y') }} BRICKHUB · Bagas Muhammad Arif · NIM 251011701159 · Sistem Informasi S-1, Universitas Pamulang</p>
        <div class="pb-5 text-center">
            <a id="admin-login-button" href="{{ route('login') }}" class="hidden rounded-full border border-line px-4 py-2 text-xs font-semibold text-muted transition hover:border-lego hover:text-lego">Login Admin</a>
        </div>
    </footer>
    <script>
        const adminLoginTrigger = document.getElementById('admin-login-trigger');
        const adminLoginButton = document.getElementById('admin-login-button');
        let adminTriggerClicks = 0;

        adminLoginTrigger?.addEventListener('click', () => {
            adminTriggerClicks += 1;
            if (adminTriggerClicks >= 5) {
                adminLoginButton?.classList.remove('hidden');
                adminTriggerClicks = 0;
            }
        });
    </script>
    @include('partials.loading')
</body>
</html>
