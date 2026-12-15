@extends('frontend.layouts.app')

@section('title', 'Koleksi Mainan')

@section('content')
<section class="w-full px-6 py-12">
    <div class="flex flex-wrap items-end justify-between gap-5">
        <div><p class="text-sm font-semibold uppercase tracking-[.2em] text-lego">Koleksi BRICKHUB</p><h1 class="mt-2 text-4xl font-extrabold sm:text-5xl">Koleksi Mainan</h1><p class="mt-3 max-w-xl text-muted">Pilih set yang sesuai dengan usia dan kreativitasmu.</p></div>
        <label class="w-full sm:w-72"><span class="sr-only">Cari produk</span><input id="cari-produk" type="search" value="{{ $cari }}" placeholder="Cari nama produk..." class="w-full rounded-full border border-line bg-panel px-5 py-3 text-sm text-white placeholder:text-muted focus:border-lego focus:outline-none"></label>
    </div>
    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('koleksi', ['cari' => $cari]) }}" class="rounded-full border px-4 py-2 text-xs font-semibold {{ $usiaTerpilih === '' ? 'border-lego bg-lego text-black' : 'border-line text-muted hover:border-lego hover:text-lego' }}">Semua Usia</a>
        @foreach (\App\Models\Mainan::USIA as $usia)
            <a href="{{ route('koleksi', ['usia' => $usia, 'cari' => $cari]) }}" class="rounded-full border px-4 py-2 text-xs font-semibold {{ $usiaTerpilih === $usia ? 'border-lego bg-lego text-black' : 'border-line text-muted hover:border-lego hover:text-lego' }}">{{ $usia }}</a>
        @endforeach
    </div>

    @if ($mainan->isEmpty())
        <p class="mt-10 rounded-2xl border border-dashed border-line py-16 text-center text-muted">Belum ada produk di koleksi.</p>
    @else
        @php($sisaProdukDesktop = $mainan->count() % 4)
        <div id="produk-grid" class="mt-9 grid gap-6 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
            @foreach ($mainan as $item)
                <article class="produk-card group flex flex-col overflow-hidden rounded-2xl border border-line bg-panel transition hover:border-lego/60 {{ $sisaProdukDesktop === 2 && $loop->index >= $mainan->count() - 2 ? ($loop->last ? 'xl:col-start-3' : 'xl:col-start-2') : '' }}" data-nama="{{ mb_strtolower($item->nama_mainan) }}">
                    <a href="{{ route('mainan.detail', $item) }}" class="flex h-72 items-center justify-center bg-gradient-to-b from-[#222] to-panel p-5 sm:h-80 xl:h-[420px]">
                        <img src="{{ $item->gambar_url }}" alt="{{ $item->nama_mainan }}" loading="lazy" class="h-full w-full object-contain transition duration-300 group-hover:scale-105">
                    </a>
                    <div class="flex flex-1 flex-col p-5">
                        <p class="text-xs font-semibold uppercase tracking-wider text-muted">Usia {{ $item->usia_rekomendasi }}</p>
                        <h2 class="mt-2 flex-1 text-lg font-bold leading-snug"><a href="{{ route('mainan.detail', $item) }}" class="hover:text-lego">{{ $item->nama_mainan }}</a></h2>
                        <p class="mt-2 text-sm text-muted">{{ $item->bahan }}</p>
                        <div class="mt-5 flex items-center justify-between gap-3"><span class="font-extrabold text-lego">{{ $item->harga_rupiah }}</span><a href="{{ route('mainan.detail', $item) }}" class="rounded-full border border-line px-4 py-2 text-xs font-bold hover:border-lego hover:text-lego">Detail</a></div>
                    </div>
                </article>
            @endforeach
        </div>
        <p id="hasil-kosong" class="mt-8 hidden rounded-2xl border border-dashed border-line py-12 text-center text-muted">Produk tidak ditemukan.</p>
    @endif
</section>
<script>
    const searchInput = document.getElementById('cari-produk');
    if (searchInput) {
        searchInput.addEventListener('input', () => {
            const keyword = searchInput.value.trim().toLocaleLowerCase('id');
            let visibleCount = 0;
            document.querySelectorAll('.produk-card').forEach((card) => {
                const visible = card.dataset.nama.includes(keyword);
                card.classList.toggle('hidden', !visible);
                visibleCount += visible ? 1 : 0;
            });
            document.getElementById('hasil-kosong').classList.toggle('hidden', visibleCount > 0);
        });
    }
</script>
@endsection
