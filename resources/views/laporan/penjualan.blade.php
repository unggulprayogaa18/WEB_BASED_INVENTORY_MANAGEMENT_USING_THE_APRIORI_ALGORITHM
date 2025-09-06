@extends('layouts.admin')

@section('pageTitle', $pageTitle)

@section('content')
<div class="card">
    {{-- Card Header dengan Judul, Tombol Export, dan Kolom Pencarian --}}
    <div class="card-header pb-0">
        <div class="d-flex flex-wrap justify-content-between align-items-center">
            <h6 class="mb-2">Tabel Laporan Penjualan</h6>
            <div class="d-flex flex-wrap gap-2">
                {{-- Tombol Export Excel --}}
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
    
    <div class="card-body px-0 pt-0 pb-2">
        <div class="table-responsive p-0">
            {{-- Tambahkan ID pada Tabel dan Body-nya --}}
            <table class="table align-items-center mb-0" id="penjualanTable">
                <thead>
                    <tr>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal</th>
                        <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nama Komponen</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Jumlah Terjual</th>
                        <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Total Harga</th>
                    </tr>
                </thead>
                <tbody id="penjualanTableBody">
                    @forelse ($data_penjualan as $item)
                    <tr>
                        <td>
                            <div class="d-flex px-3 py-1">
                                <div class="d-flex flex-column justify-content-center">
                                    <h6 class="mb-0 text-sm">{{ $item->tanggaltransaksi->format('d M Y') }}</h6>
                                </div>
                            </div>
                        </td>
                        <td>
                            <p class="text-sm font-weight-bold mb-0">{{ $item->komponen->nama_komponen ?? 'Komponen Dihapus' }}</p>
                        </td>
                        <td class="align-middle text-center text-sm">
                            <span class="badge badge-sm bg-gradient-success">{{ $item->jumlahterjual }} pcs</span>
                        </td>
                        <td class="align-middle text-center">
                            <span class="text-secondary text-sm font-weight-bold">Rp {{ number_format($item->totalharga, 0, ',', '.') }}</span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4">Data penjualan tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="d-flex justify-content-center mt-4">
            {{ $data_penjualan->links() }}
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
            const table = document.getElementById("penjualanTable");
            const wb = XLSX.utils.table_to_book(table, {sheet: "Laporan Penjualan"});
            XLSX.writeFile(wb, 'Laporan-Penjualan-{{ date("Y-m-d") }}.xlsx');
        });
    }

    // === LOGIKA UNTUK PENCARIAN (SEARCH) ===
    const searchInput = document.getElementById('searchInput');
    const tableBody = document.getElementById('penjualanTableBody');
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