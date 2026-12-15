<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Mainan extends Model
{
    public const USIA = ['6+', '10+', '14+', '18+'];

    public const BAHAN = ['Plastik ABS', 'Kayu', 'Logam Diecast', 'Campuran'];

    protected $table = 'mainan';

    protected $primaryKey = 'id_mainan';

    protected $fillable = ['gambar', 'nama_mainan', 'usia_rekomendasi', 'bahan', 'harga', 'deskripsi', 'fitur'];

    protected function casts(): array
    {
        return ['harga' => 'integer'];
    }

    public function punyaFoto(): bool
    {
        if (blank($this->gambar)) {
            return false;
        }

        return Storage::disk('public')->exists($this->gambar)
            || (str_starts_with($this->gambar, 'images/products/') && is_file(public_path($this->gambar)));
    }

    public function getGambarUrlAttribute(): string
    {
        if (! $this->punyaFoto()) {
            return asset('images/placeholder.svg');
        }

        return str_starts_with($this->gambar, 'images/products/')
            ? asset($this->gambar)
            : asset('storage/'.$this->gambar);
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }
}
