@extends('frontend.layouts.app')

@section('title', 'About BRICKHUB')

@section('content')
<section class="relative overflow-hidden border-b border-line">
    <div class="mx-auto grid max-w-[1496px] items-center gap-10 px-6 py-16 lg:min-h-[560px] lg:grid-cols-2 lg:py-20">
        <div class="relative z-10">
            <p class="inline-flex items-center gap-3 rounded-full border border-line bg-panel px-4 py-2 text-xs font-semibold uppercase tracking-[.16em] text-lego"><span class="h-2 w-2 rounded-full bg-lego"></span>Tentang BRICKHUB</p>
            <h1 class="mt-6 max-w-2xl text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl">Tempat ide besar dibangun, <span class="text-lego">satu balok demi satu balok.</span></h1>
            <p class="mt-6 max-w-xl text-base leading-7 text-zinc-300 sm:text-lg">BRICKHUB membantu kamu menjelajahi set LEGO dan mainan kreatif dengan lebih mudah. Temukan pilihan produk, lihat detailnya, lalu pilih set yang paling cocok untuk dimainkan, dipelajari, atau dikoleksi.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('koleksi') }}" class="rounded-full bg-lego px-6 py-3 text-sm font-bold text-black transition hover:brightness-110">Jelajahi Koleksi <span aria-hidden="true">→</span></a>
                <a href="{{ route('kontak') }}" class="rounded-full border border-line px-6 py-3 text-sm font-bold transition hover:border-lego hover:text-lego">Hubungi Kami</a>
            </div>
        </div>

        <div class="relative mx-auto w-full max-w-2xl lg:max-w-none">
            <div class="absolute -right-8 -top-8 h-40 w-40 rounded-full bg-lego/10 blur-3xl"></div>
            <div class="relative overflow-hidden rounded-3xl border border-line bg-panel p-3 shadow-2xl shadow-black/30">
                <img src="{{ asset('images/hero-3.jpeg') }}" alt="Kastil LEGO dari koleksi BRICKHUB" class="h-72 w-full rounded-2xl object-cover sm:h-96">
                <div class="absolute inset-x-3 bottom-3 rounded-b-2xl bg-gradient-to-t from-black/90 via-black/55 to-transparent p-6 pt-20">
                    <p class="text-xs font-semibold uppercase tracking-[.2em] text-lego">Build your imagination</p>
                    <p class="mt-2 text-xl font-bold">Ruang untuk berkreasi dan bercerita.</p>
                </div>
            </div>
            <div class="absolute -bottom-5 -left-3 rounded-2xl border border-line bg-[#1A1A1A] px-5 py-4 shadow-xl sm:-left-6">
                <p class="text-2xl font-extrabold text-lego">{{ $jumlahProduk }}+</p>
                <p class="mt-1 text-xs text-muted">pilihan produk</p>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-[1496px] px-6 py-16 sm:py-20">
    <div class="grid gap-10 lg:grid-cols-[.8fr_1.2fr] lg:gap-20">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[.2em] text-lego">Cerita Kami</p>
            <h2 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">Lebih dari sekadar menyusun balok.</h2>
        </div>
        <div class="space-y-5 text-base leading-7 text-muted">
            <p>Setiap set membuka kesempatan untuk mencoba, memecahkan masalah, dan menciptakan sesuatu dengan cara sendiri. BRICKHUB dibuat agar proses menemukan set yang tepat terasa sederhana dan menyenangkan.</p>
            <p>Di sini, informasi penting seperti harga, bahan, dan rekomendasi usia tersedia pada halaman produk. Kamu bisa membandingkan pilihan, melihat detail, lalu menghubungi kami jika ingin bertanya lebih lanjut.</p>
        </div>
    </div>

    <div class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ([
            ['01', 'Pilihan yang mudah dijelajahi', 'Temukan produk dari satu halaman koleksi yang rapi dan mudah dicari.'],
            ['02', 'Informasi produk yang jelas', 'Lihat harga, bahan, dan rekomendasi usia sebelum memilih set.'],
            ['03', 'Inspirasi untuk semua', 'Cari ide untuk waktu bermain, hadiah, proyek kreatif, atau koleksi.'],
        ] as [$nomor, $judul, $teks])
            <article class="rounded-2xl border border-line bg-panel p-6 sm:p-7">
                <span class="text-sm font-extrabold text-lego">{{ $nomor }}</span>
                <h3 class="mt-4 text-lg font-bold">{{ $judul }}</h3>
                <p class="mt-3 text-sm leading-6 text-muted">{{ $teks }}</p>
            </article>
        @endforeach
    </div>
</section>

<section class="border-y border-line bg-[#151515]">
    <div class="mx-auto flex max-w-[1496px] flex-col justify-between gap-6 px-6 py-10 sm:flex-row sm:items-center">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[.2em] text-lego">Mulai menjelajah</p>
            <h2 class="mt-2 text-2xl font-extrabold sm:text-3xl">Temukan set yang cocok buatmu.</h2>
            <p class="mt-2 text-sm text-muted">{{ $jumlahKelompokUsia }} pilihan kelompok usia tersedia di koleksi.</p>
        </div>
        <a href="{{ route('koleksi') }}" class="inline-flex shrink-0 justify-center rounded-full bg-lego px-6 py-3 text-sm font-bold text-black transition hover:brightness-110">Lihat Koleksi <span class="ml-3" aria-hidden="true">→</span></a>
    </div>
</section>
@endsection
