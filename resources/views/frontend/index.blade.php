@extends('frontend.layouts.app')

@section('title', 'Beranda')

@section('content')
@php
    $slides = [
        [
            'atas' => 'Build Your', 'bawah' => 'Imagination.',
            'desc' => 'Discover premium LEGO sets and bring your ideas to life.',
            'peta' => ['..................YY', '.......YYYYYY.....YY', '.....YYKKKKKKY....KK', '....YYKKKKKKKYY...KK', '.YYYYYYYYYYYYYYYYYYY', 'WYYYYYYYKKKKYYYYYYYR', 'YYY...YYYYYYYY...YYY', 'KKK.O.KKKKKK.O.KKKKK', '....................'],
        ],
        [
            'atas' => 'Explore New', 'bawah' => 'Galaxies.',
            'desc' => 'Bawa petualangan luar angkasa ke meja belajar dengan set bertema antariksa.',
            'peta' => ['.....R.....', '....RRR....', '....WWW....', '...WWWWW...', '...WKKKW...', '...WKKKW...', '...WWWWW...', '..RWWWWWR..', '.RRWWWWWRR.', '.R..GGG..R.', '....YYY....', '.....Y.....'],
        ],
        [
            'atas' => 'Raise Your', 'bawah' => 'Kingdom.',
            'desc' => 'Bangun kastil abad pertengahan lengkap dengan menara dan gerbangnya.',
            'peta' => ['R............R', 'RR...........RR', 'G.G.G....G.G.G', 'GGGGG....GGGGG', 'GKGKG.GG.GKGKG', 'GGGGGGGGGGGGGG', 'GGGGGGKKGGGGGG', 'GGGGGKKKKGGGGG', 'NNNNNKKKKNNNNN'],
        ],
        [
            'atas' => 'Bloom With', 'bawah' => 'Creativity.',
            'desc' => 'Rangkaian bunga balok yang tidak pernah layu, cocok untuk hadiah dan dekorasi.',
            'peta' => ['.RR...YY...WW.', 'RRRR.YYYY.WWWW', 'RYYR.YRRY.WYYW', '.RR...YY...WW.', '..N...N....N..', '...N..N...N...', '....N.N..N....', '.....NNNN.....', '....YYYYYY....', '.....YYYY.....'],
        ],
    ];
@endphp

<section class="relative isolate h-[700px] overflow-hidden sm:h-[660px] lg:h-[640px]">
    @foreach ($slides as $i => $slide)
        @php
            $foto = collect(['png', 'webp', 'jpg', 'jpeg'])
                ->map(fn ($extension) => 'images/hero-'.($i + 1).'.'.$extension)
                ->first(fn ($path) => is_file(public_path($path)));
        @endphp
        <article aria-hidden="{{ $i === 0 ? 'false' : 'true' }}" @if ($i !== 0) inert @endif class="hero-slide absolute inset-0 transition-all duration-700 ease-in-out {{ $i === 0 ? 'z-20 translate-x-0 opacity-100' : 'pointer-events-none z-10 translate-x-6 opacity-0' }}">
            <div class="absolute inset-y-0 right-0 w-full lg:w-[68%] xl:w-[72%]">
                @if ($foto)
                    <img src="{{ asset($foto) }}" alt="{{ $slide['bawah'] }}" class="h-full w-full object-cover object-center">
                @else
                    <div class="absolute inset-0 bg-gradient-to-br from-[#1c1c1c] via-[#111] to-matte"></div>
                    <div class="absolute right-[8%] top-0 h-full w-1/3 bg-gradient-to-b from-lego to-lego/10" style="clip-path: polygon(45% 0, 100% 0, 55% 100%, 0 100%)"></div>
                    <div class="absolute inset-x-0 bottom-[12%] h-[26%] rounded-[50%] bg-gradient-to-b from-[#262626] to-matte"></div>
                    <div class="absolute inset-x-10 bottom-[12%] top-[4%] flex items-center justify-center">@include('partials.brick-art', ['peta' => $slide['peta'], 'label' => 'Ilustrasi balok '.$slide['bawah'], 'class' => 'h-full w-full'])</div>
                @endif
                <div class="absolute inset-0 bg-gradient-to-r from-matte via-matte/35 to-transparent"></div>
                <div class="absolute inset-0 bg-gradient-to-t from-matte/35 via-transparent to-matte/5"></div>
            </div>
            <div class="relative z-10 mx-auto flex h-full max-w-[1496px] items-center px-6 pb-12">
                <div class="w-full lg:w-[47%]">
                    <span class="inline-flex items-center gap-3 rounded-full border border-line bg-panel/90 px-4 py-2 text-xs font-medium"><span class="h-2.5 w-2.5 rounded-full bg-lego"></span>Premium LEGO Store</span>
                    <h1 class="mt-6 text-[clamp(3rem,5vw,5.25rem)] font-extrabold leading-[0.94] tracking-tight">{{ $slide['atas'] }}<br><span class="text-lego">{{ rtrim($slide['bawah'], '.') }}</span><span class="text-muted">.</span></h1>
                    <p class="mt-5 max-w-md text-lg leading-relaxed text-zinc-300">{{ $slide['desc'] }}</p>
                    <a href="{{ route('koleksi') }}" class="mt-7 inline-flex items-center gap-4 rounded-full bg-lego px-7 py-3.5 text-sm font-bold text-black transition hover:brightness-110">Explore Collection <span aria-hidden="true">→</span></a>
                </div>
            </div>
        </article>
    @endforeach

    <div class="absolute inset-x-0 bottom-6 z-30 mx-auto flex max-w-[1496px] items-center gap-3 px-6">
        <div class="flex items-center gap-2" role="group" aria-label="Pilih slide">
            @foreach ($slides as $i => $slide)
                <button type="button" class="slide-dot h-2.5 rounded-full transition-all {{ $i === 0 ? 'w-6 bg-lego' : 'w-2.5 bg-zinc-600 hover:bg-zinc-300' }}" data-slide="{{ $i }}" aria-label="Tampilkan slide {{ $i + 1 }}" aria-pressed="{{ $i === 0 ? 'true' : 'false' }}"></button>
            @endforeach
        </div>
    </div>
</section>

<section class="border-t border-line">
    <div class="mx-auto grid max-w-[1496px] gap-6 px-6 py-10 lg:grid-cols-[220px_minmax(0,1fr)]">
        <div class="lg:pt-5">
            <div class="flex items-center gap-4"><span class="h-7 w-[3px] bg-lego"></span><span class="text-lg text-zinc-300">Trending Collection</span></div>
            <h2 class="mt-5 text-[2.75rem] font-extrabold leading-[0.95] tracking-tight">Our Best<br><span class="text-lego">Seller</span></h2>
            <p class="mt-5 max-w-[220px] text-sm leading-relaxed text-muted">The most loved LEGO sets by builders around the world.</p>
            <a href="{{ route('koleksi') }}" class="mt-6 inline-flex rounded-full border border-zinc-600 px-5 py-2.5 text-xs font-semibold transition hover:border-lego hover:text-lego">View All Sets →</a>
        </div>

        @if ($contohMainan->isEmpty())
            <p class="rounded-2xl border border-dashed border-line py-16 text-center text-muted">Produk akan tampil di sini setelah ditambahkan.</p>
        @else
            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($contohMainan as $item)
                    @php
                        $seri = collect(['LEGO Technic', 'LEGO Star Wars', 'LEGO Creator', 'LEGO Icons'])
                            ->first(fn ($namaSeri) => str_starts_with($item->nama_mainan, $namaSeri.' '));
                        $judul = $seri ? substr($item->nama_mainan, strlen($seri) + 1) : $item->nama_mainan;
                    @endphp
                    <article class="group relative flex min-w-0 flex-col overflow-hidden rounded-2xl border border-line bg-gradient-to-b from-[#1f1f1f] to-[#161616] transition hover:border-lego/60">
                        @if ($item->id_mainan === $idMainanTerlaris)
                            <span class="absolute left-4 top-4 z-10 rounded-full bg-lego px-3.5 py-1 text-xs font-bold text-black">Hot</span>
                        @endif
                        <a href="{{ route('mainan.detail', $item) }}" class="mt-5 flex h-40 items-center justify-center px-4">
                            <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_mainan }}" loading="lazy" class="h-full w-full object-contain transition duration-300 group-hover:scale-105">
                        </a>
                        <div class="flex flex-1 flex-col px-4 pb-4 pt-2">
                            <p class="text-sm text-muted">{{ $seri ?? 'BRICKHUB' }}</p>
                            <h3 class="font-bold leading-snug"><a href="{{ route('mainan.detail', $item) }}" class="hover:text-lego">{{ $judul }}</a></h3>
                            <p class="mt-1 flex-1 text-[11px] text-zinc-500">Usia {{ $item->usia_rekomendasi }} · {{ $item->bahan }}</p>
                            <div class="mt-3 flex items-center justify-between gap-2"><span class="whitespace-nowrap text-base font-extrabold text-lego">{{ $item->harga_rupiah }}</span><a href="{{ route('mainan.detail', $item) }}" class="text-xs font-bold text-muted hover:text-lego">Detail →</a></div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="border-t border-line bg-[#151515]">
    <div class="mx-auto max-w-[1496px] px-6 py-14 sm:py-16">
        <div class="text-center">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[.2em] text-lego">Shop by age</p>
                <h2 class="mt-2 text-3xl font-extrabold sm:text-4xl">Koleksi berdasarkan usia</h2>
                <p class="mx-auto mt-3 max-w-xl text-sm leading-6 text-muted">Pilih kelompok usia untuk melihat produk yang sesuai.</p>
            </div>
            <a href="{{ route('koleksi') }}" class="mt-4 inline-block text-sm font-bold text-muted transition hover:text-lego">Lihat semua koleksi <span aria-hidden="true">→</span></a>
        </div>

        <div class="mt-8 grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($koleksiUsia as $kategori)
                <a href="{{ route('koleksi', ['usia' => $kategori['usia']]) }}" class="group overflow-hidden rounded-2xl border border-line bg-panel transition duration-300 hover:-translate-y-1 hover:border-lego/60">
                    <div class="relative h-72 overflow-hidden bg-lego sm:h-80 lg:h-96">
                        <img src="{{ asset('images/kategori-umur-'.str_replace('+', 'plus', $kategori['usia']).'.png') }}" alt="Kategori usia {{ $kategori['usia'] }} tahun ke atas" loading="lazy" class="h-full w-full object-contain transition duration-500 group-hover:scale-105">
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<script>
    const heroSlides = [...document.querySelectorAll('.hero-slide')];
    let activeSlide = 0;
    function showHeroSlide(index) {
        activeSlide = (index + heroSlides.length) % heroSlides.length;
        heroSlides.forEach((slide, slideIndex) => {
            const active = slideIndex === activeSlide;
            slide.classList.toggle('z-20', active);
            slide.classList.toggle('z-10', !active);
            slide.classList.toggle('translate-x-0', active);
            slide.classList.toggle('translate-x-6', !active);
            slide.classList.toggle('opacity-100', active);
            slide.classList.toggle('opacity-0', !active);
            slide.classList.toggle('pointer-events-none', !active);
            slide.setAttribute('aria-hidden', active ? 'false' : 'true');
            slide.inert = !active;
        });
        document.querySelectorAll('.slide-dot').forEach((dot, slideIndex) => {
            const active = slideIndex === activeSlide;
            dot.classList.toggle('w-6', active);
            dot.classList.toggle('w-2.5', !active);
            dot.classList.toggle('bg-lego', active);
            dot.classList.toggle('bg-zinc-600', !active);
            dot.classList.toggle('hover:bg-zinc-300', !active);
            dot.setAttribute('aria-pressed', active ? 'true' : 'false');
        });
    }
    document.querySelectorAll('.slide-dot').forEach((dot) => {
        dot.addEventListener('click', () => showHeroSlide(Number(dot.dataset.slide)));
    });
    window.setInterval(() => showHeroSlide(activeSlide + 1), 5000);
</script>
@endsection
