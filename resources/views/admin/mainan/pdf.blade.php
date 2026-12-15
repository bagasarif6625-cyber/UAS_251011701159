<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Data Mainan BRICKHUB</title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        body { font-family: "DejaVu Sans", sans-serif; font-size: 10px; color: #111; }
        .kop { border-bottom: 4px solid #FFD500; padding-bottom: 10px; text-align: center; }
        .kop h1 { margin: 0 0 4px; font-size: 16px; }
        .kop p { margin: 2px 0; }
        table { width: 100%; margin-top: 14px; border-collapse: collapse; }
        thead { display: table-header-group; }
        tr { page-break-inside: avoid; }
        th, td { border: 1px solid #999; padding: 6px; vertical-align: middle; }
        th { background: #111; color: #FFD500; text-align: left; }
        td img { width: 60px; }
        .tengah { text-align: center; }
        .kanan { text-align: right; white-space: nowrap; }
        .total td { background: #FFF3B0; font-weight: bold; }
        .aksi { margin-top: 14px; text-align: center; }
        .aksi button { border: 0; border-radius: 999px; background: #FFD500; padding: 10px 18px; font-weight: bold; cursor: pointer; }
        @media print { .aksi { display: none; } }
    </style>
</head>
<body>
    <div class="kop">
        <h1>LAPORAN DATA MAINAN ANAK - BRICKHUB</h1>
        <p>NIM 251011701159 — Program Studi Sistem Informasi S-1, Universitas Pamulang</p>
        <p>Tanggal cetak: {{ $tanggalCetak }}</p>
    </div>
    <div class="aksi">
        <button type="button" onclick="window.print()">Cetak / Simpan sebagai PDF</button>
    </div>

    <table>
        <thead>
            <tr>
                <th>ID Mainan</th><th>Gambar / Status Foto</th><th>Nama Mainan</th><th>Usia Rekomendasi</th><th>Bahan</th><th>Harga</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($mainan as $item)
                <tr>
                    <td class="tengah">{{ $item->id_mainan }}</td>
                    <td class="tengah">
                        @if ($foto[$item->id_mainan])
                            <img src="{{ $foto[$item->id_mainan] }}" alt="">
                        @else
                            {{ $item->punyaFoto() ? 'Foto tersedia' : 'Belum ada foto' }}
                        @endif
                    </td>
                    <td>{{ $item->nama_mainan }}</td>
                    <td class="tengah">{{ $item->usia_rekomendasi }}</td>
                    <td>{{ $item->bahan }}</td>
                    <td class="kanan">{{ $item->harga_rupiah }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="tengah">Belum ada data mainan.</td></tr>
            @endforelse
            <tr class="total">
                <td colspan="5" class="kanan">Total Nilai Aset</td>
                <td class="kanan">Rp {{ number_format($totalAset, 0, ',', '.') }}</td>
            </tr>
        </tbody>
    </table>
</body>
</html>
