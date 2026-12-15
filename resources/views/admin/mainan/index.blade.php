@extends('admin.layouts.app')

@section('title', 'Data Mainan')

@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
<style>
    .dataTables_wrapper, .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter,
    .dataTables_wrapper .dataTables_info, .dataTables_wrapper .dataTables_paginate { color: #A1A1AA !important; font-size: .875rem; }
    .dataTables_wrapper .dataTables_length, .dataTables_wrapper .dataTables_filter { margin-bottom: 1rem; }
    .dataTables_wrapper input, .dataTables_wrapper select { background: #0F0F0F !important; border: 1px solid #2A2A2A !important; border-radius: .5rem; color: #fff !important; }
    .dataTables_wrapper .dataTables_paginate .paginate_button { color: #A1A1AA !important; }
    .dataTables_wrapper .dataTables_paginate .paginate_button.current,
    .dataTables_wrapper .dataTables_paginate .paginate_button.current:hover { background: #FFD500 !important; border-color: #FFD500 !important; color: #000 !important; }
    .dataTables_wrapper .dataTables_paginate .paginate_button:not(.current):not(.disabled):hover { background: #2A2A2A !important; border-color: #2A2A2A !important; color: #fff !important; }
    table.dataTable thead th { border-bottom: 1px solid #2A2A2A !important; }
    table.dataTable tbody tr { background: transparent !important; }
    table.dataTable tbody td { border-top: 1px solid #2A2A2A; }
    table.dataTable.no-footer { border-bottom: 1px solid #2A2A2A !important; }
</style>
@endpush

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4">
    <h1 class="text-3xl font-black">Data Mainan</h1>
    <div class="flex gap-3">
        <a href="{{ route('admin.mainan.export-pdf') }}" class="rounded-full bg-red-600 px-5 py-2.5 text-sm font-bold hover:bg-red-500">Cetak / Simpan PDF</a>
        <a href="{{ route('admin.mainan.create') }}" class="rounded-full bg-lego px-5 py-2.5 text-sm font-bold text-black hover:brightness-110">+ Tambah Mainan</a>
    </div>
</div>

<div class="mt-6 grid gap-4 md:grid-cols-3">
    @foreach ([
        'Total Jenis Mainan' => $statistik['total'],
        'Rata-rata Harga' => 'Rp '.number_format($statistik['rata_harga'], 0, ',', '.'),
        'Kategori Usia Terbanyak' => $statistik['usia_terbanyak'],
    ] as $label => $nilai)
        <div class="rounded-2xl border border-line bg-panel p-5">
            <p class="text-sm text-muted">{{ $label }}</p>
            <p class="mt-1 text-2xl font-extrabold text-lego">{{ $nilai }}</p>
        </div>
    @endforeach
</div>

<div class="mt-6 overflow-x-auto rounded-2xl border border-line bg-panel p-5">
    <table id="tabel-mainan" class="w-full text-left text-sm">
        <thead class="text-muted">
            <tr>
                <th>No / ID Mainan</th><th>Gambar</th><th>Nama Mainan</th><th>Usia Rekomendasi</th><th>Bahan</th><th>Harga</th><th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($mainan as $item)
                <tr>
                    <td data-order="{{ $item->id_mainan }}">{{ $loop->iteration }} / #{{ $item->id_mainan }}</td>
                    <td><img src="{{ $item->gambar_url }}" alt="{{ $item->nama_mainan }}" class="h-12 w-16 rounded-lg object-cover"></td>
                    <td class="font-semibold">{{ $item->nama_mainan }}</td>
                    <td data-order="{{ (int) $item->usia_rekomendasi }}">{{ $item->usia_rekomendasi }}</td>
                    <td>{{ $item->bahan }}</td>
                    <td data-order="{{ $item->harga }}" class="whitespace-nowrap font-bold text-lego">{{ $item->harga_rupiah }}</td>
                    <td>
                        <div class="flex gap-2">
                            <a href="{{ route('admin.mainan.show', $item) }}" class="rounded-md border border-line px-3 py-1 hover:border-white">Detail</a>
                            <a href="{{ route('admin.mainan.edit', $item) }}" class="rounded-md border border-lego px-3 py-1 text-lego hover:bg-lego hover:text-black">Edit</a>
                            <form method="POST" action="{{ route('admin.mainan.destroy', $item) }}" class="form-hapus" data-nama="{{ $item->nama_mainan }}">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md border border-red-600 px-3 py-1 text-red-400 hover:bg-red-600 hover:text-white">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

@push('scripts')
<script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
<script>
    $(function () {
        $('#tabel-mainan').DataTable({
            pageLength: 10,
            order: [[0, 'asc']],
            columnDefs: [{ targets: [1, 6], orderable: false, searchable: false }],
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Tidak ada data',
                infoFiltered: '(disaring dari _MAX_ data)',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada data mainan',
                paginate: { previous: '‹', next: '›' },
            },
        });
    });
</script>
@endpush
