@extends('layouts.admin')

@section('pageTitle', $pageTitle)

@section('content')
<div class="card">
  <div class="card-header pb-0">
    <h6>Tabel Hasil Analisis Apriori</h6>
  </div>
  <div class="card-body px-0 pt-0 pb-2">
    <div class="table-responsive p-0">
      <table class="table align-items-center mb-0">
        <thead>
          <tr>
            <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Itemset (Kombinasi Komponen)</th>
            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Support</th>
            <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Periode Analisis</th>
          </tr>
        </thead>
        <tbody>
          @forelse ($data_apriori as $item)
          <tr>
            <td>
              <div class="d-flex px-3 py-1">
                {{-- Karena itemset adalah array, kita gabungkan menjadi string --}}
                <p class="text-sm font-weight-bold mb-0">{{ is_array($item->itemset) ? implode(', ', $item->itemset) : $item->itemset }}</p>
              </div>
            </td>
            <td class="align-middle text-center text-sm">
              <span class="badge badge-sm bg-gradient-warning">{{ number_format($item->support, 4) }}</span>
            </td>
            <td class="align-middle text-center">
              <span class="text-secondary text-sm font-weight-bold">{{ $item->periode }}</span>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="3" class="text-center py-4">Data hasil Apriori tidak ditemukan.</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="d-flex justify-content-center mt-4">
        {{ $data_apriori->links() }}
    </div>
  </div>
</div>
@endsection