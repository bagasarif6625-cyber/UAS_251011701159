@extends('frontend.layouts.app')

@section('title', 'Contact BRICKHUB')

@section('content')
<section class="relative overflow-hidden border-b border-line">
    <div class="absolute -right-24 -top-24 h-96 w-96 rounded-full bg-lego/10 blur-3xl"></div>
    <div class="relative mx-auto grid max-w-[1496px] gap-12 px-6 py-16 sm:py-20 lg:grid-cols-[1fr_.9fr] lg:items-center lg:gap-20">
        <div>
            <p class="inline-flex items-center gap-3 rounded-full border border-line bg-panel px-4 py-2 text-xs font-semibold uppercase tracking-[.16em] text-lego"><span class="h-2 w-2 rounded-full bg-lego"></span>Contact BRICKHUB</p>
            <h1 class="mt-6 max-w-2xl text-4xl font-extrabold leading-[1.05] tracking-tight sm:text-6xl">Ada yang ingin kamu <span class="text-lego">tanyakan?</span></h1>
            <p class="mt-6 max-w-xl text-base leading-7 text-zinc-300 sm:text-lg">Kami siap membantu pertanyaan tentang produk dan rekomendasi set. Sertakan nama produk yang kamu lihat agar kami bisa membantu dengan lebih tepat.</p>
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="mailto:halo@brickhub.test?subject=Pertanyaan%20BRICKHUB" class="inline-flex items-center gap-3 rounded-full bg-lego px-6 py-3 text-sm font-bold text-black transition hover:brightness-110">
                    <svg viewBox="0 0 24 24" class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    Kirim Email
                </a>
                <a href="{{ route('koleksi') }}" class="rounded-full border border-line px-6 py-3 text-sm font-bold transition hover:border-lego hover:text-lego">Lihat Koleksi</a>
            </div>
        </div>

        <div class="rounded-3xl border border-line bg-panel p-6 sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[.18em] text-muted">Informasi Kontak</p>
            <div class="mt-5 divide-y divide-line">
                <article class="flex gap-4 py-5 first:pt-0">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-lego/10 text-lego">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>
                    </span>
                    <div><h2 class="font-bold">Email</h2><a href="mailto:halo@brickhub.test" class="mt-1 inline-block text-sm text-muted transition hover:text-lego">halo@brickhub.test</a></div>
                </article>
                <article class="flex gap-4 py-5">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-lego/10 text-lego">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M20 10c0 5-8 11-8 11S4 15 4 10a8 8 0 1 1 16 0Z"/><circle cx="12" cy="10" r="2.5"/></svg>
                    </span>
                    <div><h2 class="font-bold">Lokasi</h2><p class="mt-1 text-sm text-muted">Bintaro, Tangerang Selatan</p></div>
                </article>
                <article class="flex gap-4 py-5 last:pb-0">
                    <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-lego/10 text-lego">
                        <svg viewBox="0 0 24 24" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                    </span>
                    <div><h2 class="font-bold">Jam Layanan</h2><p class="mt-1 text-sm text-muted">Senin–Sabtu, 09.00–17.00 WIB</p></div>
                </article>
            </div>
        </div>
    </div>
</section>

<section class="mx-auto max-w-[1496px] px-6 py-14 sm:py-16">
    <div class="flex flex-wrap items-end justify-between gap-5">
        <div><p class="text-sm font-semibold uppercase tracking-[.2em] text-lego">Agar kami bisa membantu</p><h2 class="mt-2 text-2xl font-extrabold sm:text-3xl">Ceritakan yang kamu cari.</h2></div>
        <p class="max-w-lg text-sm leading-6 text-muted">Saat mengirim email, kamu bisa menyertakan nama produk, usia pengguna, dan pertanyaanmu. Informasi ini membantu kami memahami kebutuhanmu.</p>
    </div>
    <div class="mt-7 grid gap-4 md:grid-cols-3">
        @foreach ([['01', 'Nama produk', 'Sebutkan set atau mainan yang ingin kamu tanyakan.'], ['02', 'Kebutuhanmu', 'Ceritakan apakah kamu mencari hadiah, koleksi, atau rekomendasi usia.'], ['03', 'Pertanyaan', 'Tuliskan detail yang ingin kamu ketahui tentang produk.']] as [$nomor, $judul, $teks])
            <article class="rounded-2xl border border-line bg-panel p-6"><span class="text-sm font-extrabold text-lego">{{ $nomor }}</span><h3 class="mt-4 font-bold">{{ $judul }}</h3><p class="mt-2 text-sm leading-6 text-muted">{{ $teks }}</p></article>
        @endforeach
    </div>
</section>
@endsection
