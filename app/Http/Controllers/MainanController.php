<?php

namespace App\Http\Controllers;

use App\Models\Mainan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MainanController extends Controller
{
    public function index(): View
    {
        $mainan = Mainan::orderBy('id_mainan')->get();

        $statistik = [
            'total' => $mainan->count(),
            'rata_harga' => (int) round($mainan->avg('harga') ?? 0),
            'usia_terbanyak' => $mainan->countBy('usia_rekomendasi')->sortDesc()->keys()->first() ?? '-',
        ];

        return view('admin.mainan.index', compact('mainan', 'statistik'));
    }

    public function create(): View
    {
        return view('admin.mainan.create', ['mainan' => new Mainan]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request, gambarWajib: true);
        $data['gambar'] = $request->file('gambar')->store('mainan', 'public');

        Mainan::create($data);

        return redirect()->route('admin.mainan.index')->with('success', 'Data mainan berhasil ditambahkan.');
    }

    public function show(Mainan $mainan): View
    {
        return view('admin.mainan.show', [
            'mainan' => $mainan,
            'detailProduk' => app(FrontendController::class)->detailProduk($mainan),
        ]);
    }

    public function edit(Mainan $mainan): View
    {
        return view('admin.mainan.edit', [
            'mainan' => $mainan,
            'detailProduk' => app(FrontendController::class)->detailProduk($mainan),
        ]);
    }

    public function update(Request $request, Mainan $mainan): RedirectResponse
    {
        $data = $this->validasi($request, gambarWajib: false);
        $gambarLama = $mainan->gambar;

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('mainan', 'public');
        } else {
            unset($data['gambar']);
        }

        $mainan->update($data);

        // Foto lama dihapus hanya setelah data baru berhasil disimpan.
        if (isset($data['gambar'])) {
            $this->hapusFoto($gambarLama);
        }

        return redirect()->route('admin.mainan.index')->with('success', 'Data mainan berhasil diperbarui.');
    }

    public function destroy(Mainan $mainan): RedirectResponse
    {
        $gambar = $mainan->gambar;
        $mainan->delete();
        $this->hapusFoto($gambar);

        return redirect()->route('admin.mainan.index')->with('success', 'Data mainan berhasil dihapus.');
    }

    public function exportPdf(): Response
    {
        $mainan = Mainan::orderBy('id_mainan')->get();

        $foto = $mainan->mapWithKeys(fn (Mainan $item) => [$item->id_mainan => $this->thumbnailPdf($item)]);
        return response()->view('admin.mainan.pdf', [
            'mainan' => $mainan,
            'foto' => $foto,
            'totalAset' => $mainan->sum('harga'),
            'tanggalCetak' => now('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i').' WIB',
        ]);
    }

    private function validasi(Request $request, bool $gambarWajib): array
    {
        return $request->validate([
            'nama_mainan' => ['required', 'string', 'max:255'],
            'usia_rekomendasi' => ['required', Rule::in(Mainan::USIA)],
            'bahan' => ['required', Rule::in(Mainan::BAHAN)],
            'harga' => ['required', 'numeric', 'integer', 'min:0', 'max:999999999999'],
            'deskripsi' => ['nullable', 'string', 'max:5000'],
            'fitur' => ['nullable', 'string', 'max:3000'],
            'gambar' => [$gambarWajib ? 'required' : 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'required' => ':attribute wajib diisi.',
            'numeric' => ':attribute harus berupa angka.',
            'integer' => ':attribute harus berupa angka bulat tanpa koma.',
            'harga.min' => 'Harga minimal 0.',
            'harga.max' => 'Harga terlalu besar.',
            'nama_mainan.max' => 'Nama mainan maksimal 255 karakter.',
            'in' => ':attribute yang dipilih tidak valid.',
            'image' => 'File harus berupa gambar.',
            'mimes' => 'Format gambar harus jpg, jpeg, png, atau webp.',
            'gambar.max' => 'Ukuran gambar maksimal 2 MB.',
            'uploaded' => 'Gambar gagal diunggah. Pastikan ukurannya tidak lebih dari 2 MB.',
        ], [
            'nama_mainan' => 'Nama mainan',
            'usia_rekomendasi' => 'Usia rekomendasi',
            'bahan' => 'Bahan',
            'harga' => 'Harga',
            'deskripsi' => 'Deskripsi produk',
            'fitur' => 'Detail fitur',
            'gambar' => 'Gambar',
        ]);
    }

    private function hapusFoto(?string $path): void
    {
        if (filled($path) && str_starts_with($path, 'mainan/')) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Membuat thumbnail kecil (data URI) agar PDF ringan.
     * Mengembalikan null bila foto tidak ada atau ekstensi GD tidak aktif.
     */
    private function thumbnailPdf(Mainan $item): ?string
    {
        if (! $item->punyaFoto() || ! extension_loaded('gd')) {
            return null;
        }

        $sumber = @imagecreatefromstring(Storage::disk('public')->get($item->gambar));

        if ($sumber === false) {
            return null;
        }

        $lebar = 160;
        $tinggi = max(1, (int) round(imagesy($sumber) * $lebar / imagesx($sumber)));
        $kanvas = imagecreatetruecolor($lebar, $tinggi);
        imagefill($kanvas, 0, 0, imagecolorallocate($kanvas, 255, 255, 255));
        imagecopyresampled($kanvas, $sumber, 0, 0, 0, 0, $lebar, $tinggi, imagesx($sumber), imagesy($sumber));

        ob_start();
        imagejpeg($kanvas, null, 80);

        return 'data:image/jpeg;base64,'.base64_encode(ob_get_clean());
    }
}
