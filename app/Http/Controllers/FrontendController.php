<?php

namespace App\Http\Controllers;

use App\Models\Mainan;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FrontendController extends Controller
{
    public function home(): View
    {
        $mainan = Mainan::orderBy('id_mainan')->get();

        return view('frontend.index', [
            'contohMainan' => $mainan->take(4),
            'idMainanTerlaris' => $mainan->sortByDesc('harga')->first()?->id_mainan,
            'koleksiUsia' => collect(Mainan::USIA)->map(fn (string $usia): array => [
                'usia' => $usia,
                'produk' => $mainan->firstWhere('usia_rekomendasi', $usia),
                'jumlah' => $mainan->where('usia_rekomendasi', $usia)->count(),
            ]),
        ]);
    }

    public function koleksi(Request $request): View
    {
        $usia = $request->query('usia');
        $cari = $request->query('cari');

        $query = Mainan::query()->orderBy('id_mainan');

        if (is_string($cari) && filled($cari)) {
            $query->where('nama_mainan', 'like', '%'.$cari.'%');
        }

        if (is_string($usia) && in_array($usia, Mainan::USIA, true)) {
            $query->where('usia_rekomendasi', $usia);
        }

        return view('frontend.koleksi', [
            'mainan' => $query->get(),
            'cari' => is_string($cari) ? $cari : '',
            'usiaTerpilih' => is_string($usia) ? $usia : '',
        ]);
    }

    public function detail(Mainan $mainan): View
    {
        return view('frontend.detail', [
            'mainan' => $mainan,
            'detailProduk' => $this->detailProduk($mainan),
        ]);
    }

    /**
     * @return array{deskripsi: string, fitur: list<string>}
     */
    public function detailProduk(Mainan $mainan): array
    {
        $nama = mb_strtolower($mainan->nama_mainan);

        $detailDefault = match (true) {
            str_contains($nama, 'mclaren p1') => [
                'deskripsi' => 'Model hypercar McLaren P1 dari lini LEGO Technic ini dibuat untuk dirakit dan dipajang. Detail mekanisnya menonjolkan karakter mobil performa tinggi.',
                'fitur' => ['Skala model 1:8', 'Mesin V8 dengan piston bergerak', 'Gearbox 7 percepatan', 'Pintu butterfly yang dapat dibuka dan spoiler belakang yang dapat diatur'],
            ],
            str_contains($nama, 'r2-d2') => [
                'deskripsi' => 'Set Star Wars ini menampilkan R2-D2, droid astromech yang dikenal sebagai rekan perjalanan para tokoh dalam saga Star Wars. Cocok untuk dirakit sebagai figur pajangan bertema galaksi.',
                'fitur' => ['Model karakter R2-D2 dari balok LEGO', 'Tema Star Wars', 'Dapat dipajang sebagai bagian koleksi'],
            ],
            str_contains($nama, 'hogwarts') && str_contains($nama, 'east wing') => [
                'deskripsi' => 'Sayap Timur Hogwarts menghadirkan beberapa lokasi dari kisah Harry Potter, termasuk Perpustakaan Restricted Section dan akses rahasia menuju Chamber of Secrets.',
                'fitur' => ['Jembatan dan viaduk yang dapat disambungkan dengan set modular Hogwarts lain', 'Adegan perpustakaan dan Chamber of Secrets', 'Termasuk karakter dan makhluk dari dunia Harry Potter'],
            ],
            str_contains($nama, 'flower bouquet') => [
                'deskripsi' => 'LEGO Icons Flower Bouquet merangkai bunga dan dedaunan dari balok menjadi dekorasi yang dapat dipajang. Bentuk batangnya bisa diatur agar rangkaian sesuai dengan vas dan selera.',
                'fitur' => ['Berisi 15 batang dengan variasi bunga dan daun', 'Menampilkan bunga bergaya mawar, aster, dan daisy', 'Panjang batang dapat disesuaikan untuk penataan'],
            ],
            str_contains($nama, 'porsche 911 gt3 rs') => [
                'deskripsi' => 'Replika LEGO Technic Porsche 911 GT3 RS menonjolkan bentuk mobil sport dan mekanisme yang terinspirasi dari kendaraan aslinya.',
                'fitur' => ['Model skala 1:8', 'Mesin flat-six dengan piston bergerak', 'Gearbox dan kemudi yang berfungsi', 'Kap dan pintu dapat dibuka'],
            ],
            str_contains($nama, 'millennium falcon') => [
                'deskripsi' => 'Millennium Falcon adalah pesawat kargo ikonik dari semesta Star Wars. Set ini mengubah bentuk pesawat tersebut menjadi model balok untuk dirakit dan dipajang.',
                'fitur' => ['Model kapal Millennium Falcon', 'Tema Star Wars', 'Detail eksterior terinspirasi dari pesawat dalam film'],
            ],
            str_contains($nama, 'apollo saturn v') => [
                'deskripsi' => 'Model LEGO NASA Apollo Saturn V merepresentasikan roket yang digunakan dalam program Apollo. Roket dapat dipajang tegak atau mendatar menggunakan dudukan yang disertakan.',
                'fitur' => ['Tiga tahap roket yang dapat dilepas', 'Modul pendarat Bulan berada di bagian tahap ketiga', 'Termasuk tiga figur astronot mikro dan dudukan pajangan'],
            ],
            str_contains($nama, 't-rex rampage') => [
                'deskripsi' => 'Set Jurassic Park ini memadukan gerbang ikonik taman dinosaurus dengan T. rex rakitan yang dapat diposisikan. Beberapa adegan dari film ditampilkan pada bagian dinding gerbang.',
                'fitur' => ['T. rex dengan rahang dan anggota tubuh yang dapat digerakkan', 'Pintu gerbang dapat dibuka dengan mekanisme pemicu', 'Termasuk enam minifigur dan adegan interior bertema film'],
            ],
            str_contains($nama, 'roller coaster') => [
                'deskripsi' => 'Model wahana taman hiburan LEGO Creator Expert ini memiliki lintasan dengan chain lift dan kereta yang melaju mengikuti gravitasi.',
                'fitur' => ['Mekanisme chain lift untuk mengangkat kereta', 'Dua kereta dengan tiga gerbong masing-masing', 'Dilengkapi loket tiket dan area taman hiburan'],
            ],
            str_contains($nama, 'grand piano') => [
                'deskripsi' => 'LEGO Ideas Grand Piano adalah model piano rakitan dengan mekanisme tombol dan palu. Dengan motor dan aplikasi LEGO Powered Up, model dapat memainkan nada secara manual atau otomatis.',
                'fitur' => ['Keyboard 25 tombol yang dapat dilepas', 'Mekanisme hammer action dan pedal bergerak', 'Fungsi main otomatis memerlukan motor, baterai, dan aplikasi LEGO Powered Up'],
            ],
            str_contains($nama, 'starry night') => [
                'deskripsi' => 'Set LEGO Art ini menafsirkan lukisan The Starry Night karya Vincent van Gogh dalam bentuk relief tiga dimensi, dengan susunan balok untuk menggambarkan sapuan dan pusaran langit.',
                'fitur' => ['Terinspirasi dari lukisan tahun 1889', 'Dapat dipajang berdiri atau digantung di dinding', 'Termasuk minifigur Van Gogh pada lengan pajangan'],
            ],
            str_contains($nama, 'colosseum') => [
                'deskripsi' => 'Model LEGO Colosseum merekonstruksi amfiteater Romawi di Roma dalam bentuk oval. Bagian fasad menampilkan lengkungan dan tingkat kolom yang berbeda.',
                'fitur' => ['Dasar oval untuk tampilan dari berbagai sisi', 'Detail fasad dengan tiga tingkat kolom', 'Model koleksi LEGO Icons untuk pajangan'],
            ],
            str_contains($nama, 'statue of liberty') => [
                'deskripsi' => 'Set LEGO Architecture ini menggambarkan Patung Liberty beserta pedestal dan balkon kolomnya, dengan obor, tablet, mahkota tujuh sinar, dan jubah khas.',
                'fitur' => ['Replika landmark di New York Harbor', 'Pedestal dengan detail perisai dan balkon', 'Termasuk plakat nama untuk pajangan'],
            ],
            str_contains($nama, 'taj mahal') => [
                'deskripsi' => 'Model Taj Mahal menampilkan kompleks mausoleum di Agra dengan kubah utama, empat menara, lengkungan, dan ornamen pada bagian dasar.',
                'fitur' => ['Empat fasad dengan lengkungan dan jendela berornamen', 'Kubah utama, chhatri, dan empat minaret', 'Bagian model tersusun modular untuk membantu pemindahan'],
            ],
            str_contains($nama, 'sagrada familia') => [
                'deskripsi' => 'Model LEGO Architecture ini merepresentasikan basilika Sagrada Família di Barcelona, karya arsitek Antoni Gaudí, dengan fasad dan menara yang menjadi ciri bangunannya.',
                'fitur' => ['Terinspirasi dari tiga fasad basilika', 'Menampilkan enam menara dan efek kaca patri', 'Urutan perakitan mengikuti bagian-bagian bangunan'],
            ],
            str_contains($nama, 'big ben') => [
                'deskripsi' => 'Set LEGO Architecture Big Ben merepresentasikan menara jam di kompleks Palace of Westminster, London, dengan siluet tinggi dan detail arsitektur gotiknya.',
                'fitur' => ['Model landmark London', 'Menampilkan menara jam dan bagian bangunan di sekitarnya', 'Termasuk buklet tentang rancangan dan sejarah landmark'],
            ],
            str_contains($nama, 'eiffel tower') => [
                'deskripsi' => 'Model LEGO Architecture ini menampilkan siluet Menara Eiffel di Paris, termasuk rangka kisi besi, lengkungan kaki, dan tingkat platformnya.',
                'fitur' => ['Replika landmark Paris', 'Struktur rangka dan platform bertingkat', 'Termasuk buklet tentang desain, arsitektur, dan sejarah menara'],
            ],
            str_contains($nama, 'empire state building') => [
                'deskripsi' => 'Replika LEGO Architecture Empire State Building menonjolkan fasad simetris dan menara antena bergaya Art Deco dari gedung pencakar langit New York tersebut.',
                'fitur' => ['Dapat dipajang dari seluruh sisi', 'Empat fasad dengan pola curtain wall', 'Dasar model menggambarkan Fifth Avenue dan jalan di sekitarnya'],
            ],
            str_contains($nama, 'flying ford anglia') => [
                'deskripsi' => 'Mobil Ford Anglia terbang milik keluarga Weasley ditampilkan sebagai model LEGO Harry Potter yang dapat dibuka untuk memainkan adegan dari dunia sihir.',
                'fitur' => ['Pintu dapat dibuka dan atap dapat dilepas', 'Tempat duduk untuk dua minifigur', 'Bagasi terbuka untuk menyimpan aksesori kecil'],
            ],
            str_contains($nama, 'privet drive escape') => [
                'deskripsi' => 'Set ini menggambarkan pelarian Hagrid dan Harry dari Privet Drive menggunakan sepeda motor terbang, dengan potongan suasana jalan untuk memainkan adegan.',
                'fitur' => ['Sepeda motor Hagrid dengan sespan untuk Harry', 'Adegan jalan Privet Drive dengan lampu jalan dan pot tanaman', 'Termasuk empat minifigur'],
            ],
            str_contains($nama, 'hogsmeade village') => [
                'deskripsi' => 'Hogsmeade Village – Collectors’ Edition merangkai desa bersalju dari dunia Harry Potter menjadi model pajangan dengan bangunan-bangunan khas dan interior yang dapat dilihat.',
                'fitur' => ['Tujuh bangunan yang disusun dalam tiga bagian', 'Termasuk Zonko’s Joke Shop dan pub Hog’s Head', 'Pintu bangunan dapat dibuka untuk melihat interior'],
            ],
            str_contains($nama, 'hospital wing') => [
                'deskripsi' => 'Bagian Hospital Wing di Hogwarts ini juga memuat ruang kelas Defense Against the Dark Arts dan ruang bersama Ravenclaw dalam bangunan bertingkat.',
                'fitur' => ['Tiga tingkat dengan tiga lokasi berbeda', 'Ruang kelas Defense Against the Dark Arts dapat dilepas', 'Termasuk tujuh minifigur dan Wolf Patronus'],
            ],
            default => [
                'deskripsi' => 'Detail khusus untuk produk ini belum tersedia. Informasi yang sudah tercatat di BrickHub ditampilkan pada bagian spesifikasi.',
                'fitur' => [],
            ],
        };

        $fitur = filled($mainan->fitur)
            ? preg_split('/\r\n|\r|\n/', $mainan->fitur, -1, PREG_SPLIT_NO_EMPTY)
            : $detailDefault['fitur'];

        return [
            'deskripsi' => filled($mainan->deskripsi) ? $mainan->deskripsi : $detailDefault['deskripsi'],
            'fitur' => array_values(array_filter(array_map('trim', $fitur))),
        ];
    }

    public function tentang(): View
    {
        return view('frontend.tentang', [
            'jumlahProduk' => Mainan::count(),
            'jumlahKelompokUsia' => count(Mainan::USIA),
        ]);
    }

    public function kontak(): View
    {
        return view('frontend.kontak');
    }
}
