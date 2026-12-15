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
        return filled($this->gambar) && Storage::disk('public')->exists($this->gambar);
    }

    public function getGambarUrlAttribute(): string
    {
        return $this->punyaFoto()
            ? asset('storage/'.$this->gambar)
            : asset('images/placeholder.svg');
    }

    public function getHargaRupiahAttribute(): string
    {
        return 'Rp '.number_format($this->harga, 0, ',', '.');
    }
}
