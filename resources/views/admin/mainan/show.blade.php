@extends('admin.layouts.app')

@section('title', $mainan->nama_mainan)

@section('content')
<a href="{{ route('admin.mainan.index') }}" class="text-sm text-muted hover:text-lego">← Kembali ke daftar</a>

<div class="mt-4 grid gap-6 rounded-2xl border border-line bg-panel p-6 lg:grid-cols-2">
    <a href="{{ $mainan->gambar_url }}" target="_blank" rel="noopener" title="Buka resolusi penuh">
        <img src="{{ $mainan->gambar_url }}" alt="{{ $mainan->nama_mainan }}" class="w-full rounded-xl bg-[#222] object-contain">
    </a>
    <div>
        <h1 class="text-3xl font-black">{{ $mainan->nama_mainan }}</h1>
        <p class="mt-2 text-3xl font-extrabold text-lego">{{ $mainan->harga_rupiah }}</p>
        <dl class="mt-6 divide-y divide-line text-sm">
            @foreach ([
                'ID Mainan' => '#'.$mainan->id_mainan,
                'Usia Rekomendasi' => $mainan->usia_rekomendasi,
                'Bahan' => $mainan->bahan,
                'File Gambar' => $mainan->punyaFoto() ? $mainan->gambar : 'Belum ada foto',
                'Dibuat' => $mainan->created_at?->timezone('Asia/Jakarta')->format('d-m-Y H:i').' WIB',
                'Diperbarui' => $mainan->updated_at?->timezone('Asia/Jakarta')->format('d-m-Y H:i').' WIB',
            ] as $label => $nilai)
                <div class="flex justify-between gap-4 py-3"><dt class="text-muted">{{ $label }}</dt><dd class="break-all text-right font-semibold">{{ $nilai }}</dd></div>
            @endforeach
        </dl>
        <section class="mt-6 border-t border-line pt-5">
            <h2 class="font-bold">Deskripsi Produk</h2>
            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-muted">{{ $detailProduk['deskripsi'] }}</p>
            @if ($detailProduk['fitur'] !== [])
                <h3 class="mt-5 font-bold">Detail Fitur</h3>
                <ul class="mt-2 list-inside list-disc space-y-1 text-sm text-muted">
                    @foreach ($detailProduk['fitur'] as $fitur)
                        <li>{{ $fitur }}</li>
                    @endforeach
                </ul>
            @endif
        </section>
        <div class="mt-6 flex gap-3">
            <a href="{{ route('admin.mainan.edit', $mainan) }}" class="rounded-full bg-lego px-6 py-2.5 text-sm font-bold text-black hover:brightness-110">Edit</a>
            <form method="POST" action="{{ route('admin.mainan.destroy', $mainan) }}" class="form-hapus" data-nama="{{ $mainan->nama_mainan }}">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-full border border-red-600 px-6 py-2.5 text-sm font-bold text-red-400 hover:bg-red-600 hover:text-white">Hapus</button>
            </form>
        </div>
    </div>
</div>
@endsection
