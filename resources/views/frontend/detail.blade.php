@extends('frontend.layouts.app')

@section('title', $mainan->nama_mainan)

@section('content')
<section class="mx-auto max-w-[1496px] px-6 py-12">
    <a href="{{ route('koleksi') }}" class="text-sm font-semibold text-muted hover:text-lego">← Kembali ke koleksi</a>
    <article class="mt-7 grid overflow-hidden rounded-3xl border border-line bg-panel md:grid-cols-2">
        <div class="flex min-h-80 items-center justify-center bg-gradient-to-br from-[#242424] to-[#111] p-8"><img src="{{ $mainan->gambar_url }}" alt="{{ $mainan->nama_mainan }}" class="max-h-[30rem] w-full object-contain"></div>
        <div class="flex flex-col justify-center p-7 sm:p-10">
            <p class="text-xs font-bold uppercase tracking-[.2em] text-lego">BRICKHUB Collection</p>
            <h1 class="mt-3 text-3xl font-extrabold leading-tight sm:text-4xl">{{ $mainan->nama_mainan }}</h1>
            <p class="mt-4 text-3xl font-extrabold text-lego">{{ $mainan->harga_rupiah }}</p>
            <p class="mt-4 whitespace-pre-line leading-relaxed text-muted">{{ $detailProduk['deskripsi'] }}</p>
            @if ($detailProduk['fitur'] !== [])
                <div class="mt-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-white">Detail produk</h2>
                    <ul class="mt-3 space-y-2 text-sm leading-relaxed text-muted">
                        @foreach ($detailProduk['fitur'] as $fitur)
                            <li class="flex gap-3"><span class="text-lego" aria-hidden="true">•</span><span>{{ $fitur }}</span></li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <dl class="mt-7 divide-y divide-line rounded-xl border border-line px-4">
                <div class="flex justify-between gap-4 py-3 text-sm"><dt class="text-muted">ID Mainan</dt><dd class="font-semibold">#{{ $mainan->id_mainan }}</dd></div>
                <div class="flex justify-between gap-4 py-3 text-sm"><dt class="text-muted">Usia rekomendasi</dt><dd class="font-semibold">{{ $mainan->usia_rekomendasi }}</dd></div>
                <div class="flex justify-between gap-4 py-3 text-sm"><dt class="text-muted">Bahan</dt><dd class="font-semibold">{{ $mainan->bahan }}</dd></div>
            </dl>
            <a href="{{ route('kontak') }}" class="mt-7 inline-flex justify-center rounded-full bg-lego px-6 py-3 font-bold text-black transition hover:brightness-110">Tanyakan Produk</a>
        </div>
    </article>
</section>
@endsection
