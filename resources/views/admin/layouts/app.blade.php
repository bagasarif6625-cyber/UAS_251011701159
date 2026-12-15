<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head')
    <title>@yield('title', 'Admin') — BRICKHUB</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.14.5/dist/sweetalert2.all.min.js"></script>
    <style>
        body.admin-dashboard {
            background-color: #0F0F0F;
            background-image: url("{{ asset('images/dashboard-background.svg') }}");
            background-position: center top;
            background-repeat: no-repeat;
            background-size: cover;
            background-attachment: fixed;
        }
    </style>
    @stack('styles')
</head>
<body class="admin-dashboard flex min-h-screen flex-col bg-matte font-sans text-white antialiased">
<header class="border-b border-line bg-panel">
    <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-3 px-4 py-3">
        <a href="{{ route('admin.mainan.index') }}">@include('partials.logo')</a>
        <div class="flex items-center gap-4 text-sm">
            <a href="{{ route('admin.mainan.index') }}" class="font-semibold hover:text-lego">Data Mainan</a>
            <a href="{{ route('home') }}" class="text-muted hover:text-lego">Lihat Toko</a>
            <span class="hidden text-muted sm:inline">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="rounded-full border border-line px-4 py-1.5 font-semibold hover:border-red-500 hover:text-red-400">Logout</button>
            </form>
        </div>
    </div>
</header>

<main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8">
    @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-700 bg-green-950 px-4 py-3 text-sm text-green-300" role="status">{{ session('success') }}</div>
    @endif
    @yield('content')
</main>

<footer class="border-t border-line py-5 text-center text-xs text-muted">
    BRICKHUB Admin — NIM 251011701159 · Program Studi Sistem Informasi S-1, Universitas Pamulang
</footer>

@if (session('success'))
<script>
    if (window.Swal) {
        Swal.fire({ icon: 'success', title: 'Berhasil', text: @json(session('success')), timer: 2200, showConfirmButton: false, background: '#1A1A1A', color: '#FFFFFF' });
    }
</script>
@endif

<script>
    // Konfirmasi sebelum menghapus (berlaku untuk semua form .form-hapus).
    $(document).on('submit', '.form-hapus', function (e) {
        e.preventDefault();
        const form = this;
        const pesan = 'Hapus "' + $(form).data('nama') + '"? Data dan fotonya akan dihapus permanen.';

        if (!window.Swal) {
            if (confirm(pesan)) form.submit();
            return;
        }

        Swal.fire({
            icon: 'warning', title: 'Yakin?', text: pesan,
            showCancelButton: true, confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626', background: '#1A1A1A', color: '#FFFFFF',
        }).then(hasil => { if (hasil.isConfirmed) form.submit(); });
    });
</script>
@stack('scripts')
@include('partials.loading')
</body>
</html>
