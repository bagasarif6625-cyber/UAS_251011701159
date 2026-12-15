<?php

namespace Database\Seeders;

use App\Models\Mainan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class MainanSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['mclaren-p1', 'LEGO Technic McLaren P1™', '18+', 'Plastik ABS', 4999000],
            ['r2-d2', 'LEGO Star Wars R2-D2™', '10+', 'Plastik ABS', 1899000],
            ['hogwarts-castle-east-wing', 'LEGO Hogwarts™ Castle: East Wing', '14+', 'Plastik ABS', 2999000],
            ['flower-bouquet', 'LEGO Icons Flower Bouquet', '18+', 'Plastik ABS', 1299000],
            ['porsche-911-gt3-rs', 'LEGO Technic Porsche 911 GT3 RS', '10+', 'Plastik ABS', 3799000],
            ['millennium-falcon', 'LEGO Star Wars Millennium Falcon', '6+', 'Plastik ABS', 1299000],
            ['nasa-apollo-saturn-v', 'LEGO NASA Apollo Saturn V', '14+', 'Plastik ABS', 1999000],
            ['t-rex', 'LEGO Jurassic World T-Rex Rampage', '8+', 'Plastik ABS', 1499000],
            ['roller-coaster', 'LEGO Creator Expert Roller Coaster', '16+', 'Plastik ABS', 3999000],
            ['grand-piano', 'LEGO Ideas Grand Piano', '12+', 'Plastik ABS', 2499000],
            ['starry-night', 'LEGO Art Starry Night', '18+', 'Plastik ABS', 1999000],
            ['colosseum', 'LEGO Creator Expert Colosseum', '18+', 'Plastik ABS', 4999000],
            ['statue-of-liberty', 'LEGO Architecture Statue of Liberty', '12+', 'Plastik ABS', 1499000],
            ['taj-mahal', 'LEGO Architecture Taj Mahal', '16+', 'Plastik ABS', 3999000],
            ['sagrada-familia', 'LEGO Architecture Sagrada Familia', '14+', 'Plastik ABS', 2999000],
            ['big-ben', 'LEGO Architecture Big Ben', '12+', 'Plastik ABS', 1499000],
            ['eiffel-tower', 'LEGO Architecture Eiffel Tower', '10+', 'Plastik ABS', 1299000],
            ['empire-state-building', 'LEGO Architecture Empire State Building', '14+', 'Plastik ABS', 1999000],
        ];

        foreach ($data as [$slug, $nama, $usia, $bahan, $harga]) {
            Mainan::updateOrCreate(
                ['nama_mainan' => $nama],
                [
                    'gambar' => $this->salinFoto($slug),
                    'usia_rekomendasi' => $usia,
                    'bahan' => $bahan,
                    'harga' => $harga,
                ],
            );
        }
    }

    /**
     * Jika ada foto di database/seeders/images/{slug}.jpg|jpeg|png|webp,
     * foto disalin ke storage. Jika tidak ada, tampilan memakai placeholder.
     */
    private function salinFoto(string $slug): string
    {
        $gambarBundel = "images/products/{$slug}.png";

        if (is_file(public_path($gambarBundel))) {
            return $gambarBundel;
        }

        foreach (['jpg', 'jpeg', 'png', 'webp'] as $ext) {
            $sumber = database_path("seeders/images/{$slug}.{$ext}");

            if (is_file($sumber)) {
                $tujuan = "mainan/{$slug}.{$ext}";
                Storage::disk('public')->put($tujuan, file_get_contents($sumber));

                return $tujuan;
            }
        }

        return "mainan/{$slug}.jpg";
    }
}
