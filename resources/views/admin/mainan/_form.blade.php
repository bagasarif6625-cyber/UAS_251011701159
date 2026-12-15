{{-- Dipakai bersama oleh create.blade.php dan edit.blade.php --}}
@php
    $kelas = fn (string $f) => 'w-full rounded-lg border bg-matte px-4 py-2.5 focus:border-lego focus:outline-none '.($errors->has($f) ? 'border-red-500' : 'border-line');
@endphp
<div class="grid gap-5 md:grid-cols-2">
    <div class="md:col-span-2">
        <label for="nama_mainan" class="mb-1.5 block text-sm font-semibold">Nama Mainan</label>
        <input id="nama_mainan" name="nama_mainan" type="text" maxlength="255" required value="{{ old('nama_mainan', $mainan->nama_mainan) }}" class="{{ $kelas('nama_mainan') }}">
        @error('nama_mainan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="usia_rekomendasi" class="mb-1.5 block text-sm font-semibold">Usia Rekomendasi</label>
        <select id="usia_rekomendasi" name="usia_rekomendasi" required class="{{ $kelas('usia_rekomendasi') }}">
            <option value="">-- Pilih usia --</option>
            @foreach (\App\Models\Mainan::USIA as $usia)
                <option value="{{ $usia }}" @selected(old('usia_rekomendasi', $mainan->usia_rekomendasi) === $usia)>{{ $usia }}</option>
            @endforeach
        </select>
        @error('usia_rekomendasi') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="bahan" class="mb-1.5 block text-sm font-semibold">Bahan</label>
        <select id="bahan" name="bahan" required class="{{ $kelas('bahan') }}">
            <option value="">-- Pilih bahan --</option>
            @foreach (\App\Models\Mainan::BAHAN as $bahan)
                <option value="{{ $bahan }}" @selected(old('bahan', $mainan->bahan) === $bahan)>{{ $bahan }}</option>
            @endforeach
        </select>
        @error('bahan') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label for="harga" class="mb-1.5 block text-sm font-semibold">Harga (Rp)</label>
        <input id="harga" name="harga" type="number" min="0" step="1" required value="{{ old('harga', $mainan->harga) }}" class="{{ $kelas('harga') }}">
        @error('harga') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label for="deskripsi" class="mb-1.5 block text-sm font-semibold">Deskripsi Produk</label>
        <textarea id="deskripsi" name="deskripsi" rows="4" maxlength="5000" class="{{ $kelas('deskripsi') }}">{{ old('deskripsi', $detailProduk['deskripsi'] ?? $mainan->deskripsi) }}</textarea>
        <p class="mt-1 text-xs text-muted">Sesuaikan deskripsi dengan set yang dijual.</p>
        @error('deskripsi') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label for="fitur" class="mb-1.5 block text-sm font-semibold">Detail Fitur</label>
        <textarea id="fitur" name="fitur" rows="5" maxlength="3000" class="{{ $kelas('fitur') }}">{{ old('fitur', $mainan->fitur ?? implode("\n", $detailProduk['fitur'] ?? [])) }}</textarea>
        <p class="mt-1 text-xs text-muted">Tulis satu fitur per baris agar tampil sebagai daftar.</p>
        @error('fitur') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
    </div>
    <div class="md:col-span-2">
        <label for="gambar" class="mb-1.5 block text-sm font-semibold">Gambar</label>
        <input id="gambar" name="gambar" type="file" accept=".jpg,.jpeg,.png,.webp" @required(! $mainan->exists)
               class="{{ $kelas('gambar') }} file:mr-4 file:rounded-full file:border-0 file:bg-lego file:px-4 file:py-1 file:font-bold file:text-black">
        <p class="mt-1 text-xs text-muted">JPG, JPEG, PNG, atau WEBP, maksimal 2 MB.{{ $mainan->exists ? ' Kosongkan jika tidak ingin mengganti foto.' : '' }}</p>
        @error('gambar') <p class="mt-1 text-sm text-red-400">{{ $message }}</p> @enderror
        <img id="preview" alt="Preview gambar" src="{{ $mainan->exists ? $mainan->gambar_url : '' }}"
             class="mt-3 max-h-56 rounded-xl border border-line {{ $mainan->exists ? '' : 'hidden' }}">
    </div>
</div>

@push('scripts')
<script>
    $('#gambar').on('change', function () {
        const file = this.files[0];
        if (!file) return;
        const url = URL.createObjectURL(file);
        $('#preview').attr('src', url).removeClass('hidden').one('load', () => URL.revokeObjectURL(url));
    });
</script>
@endpush
