@extends('layouts.admin')

@section('pageTitle', $pageTitle)

@section('content')
<div class="card">
    {{-- Card Header dengan Judul, Tombol Export, dan Kolom Pencarian --}}
    <div class="card-header pb-0">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            {{-- Judul --}}
            <h6 class="mb-2">Tabel Stok Komponen</h6>

            {{-- Grup Aksi: Tombol dan Pencarian --}}
            <div class="d-flex flex-wrap gap-2">
                {{-- Tombol Export --}}
                <button id="export-btn" class="btn bg-gradient-success btn-sm mb-0">
                    <i class="material-icons text-sm">download</i>&nbsp;&nbsp;Export Excel
                </button>

                {{-- Kolom Pencarian --}}
                <div class="input-group input-group-outline w-auto">
                    <label class="form-label">Cari...</label>
                    <input type="text" class="form-control" id="searchInput">
                </div>
            </div>
        </div>
    </div>
    
    {{-- Isi Card (Tabel) --}}
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            {{-- Memberi ID pada Tabel dan Body-nya --}}
            <table class="table align-items-center mb-0" id="komponenTable">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Nama Komponen</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Kategori</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Harga Jual</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Stok Terkini</th>
                    </tr>
                </thead>
                <tbody id="komponenTableBody">
                    @forelse ($data_komponen as $item)
                    <tr>
                        <td>
                            <div class="d-flex px-3 py-1">
                                <p class="text-sm font-weight-bold mb-0">{{ $item->nama_komponen }}</p>
                            </div>
                        </td>
                        <td>
                            <p class="text-sm font-weight-bold mb-0">{{ $item->kategori }}</p>
                        </td>
                        <td class="align-middle text-center">
                            <span class="text-secondary text-sm font-weight-bold">Rp {{ number_format($item->harga, 0, ',', '.') }}</span>
                        </td>
                        <td class="align-middle text-center text-sm">
                            <span class="badge badge-sm {{ $item->stok_terkini > 10 ? 'bg-gradient-primary' : 'bg-gradient-danger' }}">{{ $item->stok_terkini }} pcs</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">Data komponen tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        {{-- Paginasi --}}
        <div class="d-flex justify-content-center mt-4">
            {{ $data_komponen->links() }}
        </div>
    </div>
</div>
@endsection

{{-- Library SheetJS untuk membuat file Excel --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    // === LOGIKA UNTUK EXPORT KE EXCEL ===
    const exportButton = document.getElementById('export-btn');
    if (exportButton) {
        exportButton.addEventListener('click', function() {
            const table = document.getElementById("komponenTable");
            const wb = XLSX.utils.table_to_book(table, {sheet: "Stok Komponen"});
            XLSX.writeFile(wb, 'Laporan-Stok-Komponen-{{ date("Y-m-d") }}.xlsx');
        });
    }

    // === LOGIKA UNTUK PENCARIAN (SEARCH) ===
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('komponenTableBody');
    const tableRows = tableBody.getElementsByTagName('tr');

    if (searchInput) {
        searchInput.addEventListener('keyup', function() {
            const filter = searchInput.value.toLowerCase();
            for (let i = 0; i < tableRows.length; i++) {
                let row = tableRows[i];
                let rowText = row.textContent || row.innerText;

                if (rowText.toLowerCase().indexOf(filter) > -1) {
                    row.style.display = "";
                } else {
                    row.style.display = "none";
                }
            }
        });
    }
});
</script>