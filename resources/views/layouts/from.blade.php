@extends('layouts.form')

@section('content')

    <!-- FORM -->

    @php $isEdit = isset($penjualanEdit); @endphp

    {{-- FORM Tambah / Edit --}}
    <div class="card mb-5">
        <div class="card-header bg-brown text-white">
            <h4>Form {{ $isEdit ? 'Edit' : 'Input' }} Penjualan</h4>
        </div>
        <div class="card-body">
            <form action="{{ $isEdit
        ? route('penjualan.update', $penjualanEdit->idtransaksi)
        : route('penjualan.store') }}" method="POST">
                @csrf
                @if($isEdit)
                    @method('PUT')
                @endif

                <div class="mb-3">
                    <label for="tanggaltransaksi" class="form-label">Tanggal Penjualan</label>
                    <input type="date" class="form-control" id="tanggaltransaksi" name="tanggaltransaksi"
                        value="{{ old('tanggaltransaksi', $isEdit ? $penjualanEdit->tanggaltransaksi : '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="id_komponen" class="form-label">Komponen</label>
                    <select class="form-select" id="id_komponen" name="id_komponen" required>
                        <option value="" disabled>{{ !$isEdit ? 'Pilih Komponen' : '' }}</option>
                        @foreach($komponen as $item)
                                        <option value="{{ $item->id }}" data-harga="{{ $item->harga }}" {{ old('id_komponen', $isEdit ? $penjualanEdit->id_komponen : '') == $item->id
                            ? 'selected' : '' }}>
                                            {{ $item->nama_komponen }} — Rp{{ number_format($item->harga, 0, ',', '.') }}
                                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="jumlahterjual" class="form-label">Jumlah Terjual</label>
                    <input type="number" class="form-control" id="jumlahterjual" name="jumlahterjual" min="1"
                        value="{{ old('jumlahterjual', $isEdit ? $penjualanEdit->jumlahterjual : '') }}" required>
                </div>

                <div class="mb-3">
                    <label for="totalharga" class="form-label">Total Harga</label>
                    <input type="number" class="form-control" id="totalharga" name="totalharga" readonly
                        value="{{ old('totalharga', $isEdit ? $penjualanEdit->totalharga : '') }}" required>
                </div>

                <button type="submit" class="btn bg-gradient-dark text-white">
                    {{ $isEdit ? 'Update' : 'Simpan' }}
                </button>
            </form>
        </div>
    </div>

    {{-- TABEL DATA PENJUALAN --}}
    <h4>Data Penjualan</h4>
    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Komponen</th>
                <th>Jumlah</th>
                <th>Total Harga</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($penjualanList as $item)
                <tr>
                    <td>{{ $loop->iteration + ($penjualanList->currentPage() - 1) * $penjualanList->perPage() }}</td>
                    <td>{{ $item->tanggaltransaksi }}</td>
                    <td>{{ $item->komponen?->nama_komponen ?? '-' }}</td>
                    <td>{{ $item->jumlahterjual }}</td>
                    <td>Rp{{ number_format($item->totalharga, 0, ',', '.') }}</td>
                    <td>
                        <a href="{{ route('penjualan.edit', $item->idtransaksi) }}" class="btn btn-warning btn-sm">
                            Edit
                        </a>

                        <form action="{{ route('penjualan.destroy', $item->idtransaksi) }}" method="POST"
                            style="display:inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus data ini?')" class="btn btn-danger btn-sm">
                                Hapus
                            </button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center">Belum ada data.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    {{-- Pagination --}}
    <div class="mt-3">{{ $penjualanList->links() }}</div>

    {{-- Script hitung total harga --}}
    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                const sel = document.getElementById('id_komponen'),
                    qty = document.getElementById('jumlahterjual'),
                    tot = document.getElementById('totalharga');

                function calc() {
                    const harga = parseFloat(sel.selectedOptions[0].dataset.harga) || 0,
                        jml = parseInt(qty.value) || 0;
                    tot.value = harga * jml;
                }

                sel.addEventListener('change', calc);
                qty.addEventListener('input', calc);

            });
        </script>
    @endpush

@endsection