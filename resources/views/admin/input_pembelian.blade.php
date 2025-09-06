<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
    <title>Pembelian</title>
    <link rel="stylesheet" type="text/css"
        href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link id="pagestyle" href="{{ asset('assets/css/material-dashboard.css?v=3.0.0') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
</head>

<body class="g-sidenav-show bg-gray-200">
    <aside
        class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 ps bg-white"
        id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer opacity-5 position-absolute end-0 top-0 d-none d-xl-none text-dark"
                aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand m-0" href="#">
                <img src="{{ asset('logincss/images/av-removebg-preview.png') }}" class="navbar-brand-img h-100"
                    alt="logo">
                <span class="ms-1 font-weight-bold text-dark">RC Komputer </span>
            </a>
        </div>
        <hr class="horizontal light mt-0 mb-2">
        <div class="collapse navbar-collapse w-auto max-height-vh-100 ps" id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('admin.dashboard') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark">
                            <i class="material-icons opacity-10">dashboard</i>
                        </div>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('komponen.index') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark">
                            <i class="material-icons opacity-10">category</i>
                        </div>
                        <span class="nav-link-text ms-1">Input Komponen</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" style="background-color: brown;" href="{{ route('pembelian.input') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-white">
                            <i class="material-icons opacity-10">add_box</i>
                        </div>
                        <span class="nav-link-text ms-1 text-white">Input Pembelian</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('penjualan.form') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark">
                            <i class="material-icons opacity-10">shopping_cart</i>
                        </div>
                        <span class="nav-link-text ms-1">Input Penjualan</span>
                    </a>
                </li>
                @if (auth()->user()->role == 'admin')
                    <li class="nav-item">
                        <a class="nav-link {{ Request::routeIs('apriori.*') ? 'active' : 'text-dark' }}"
                            href="{{ route('apriori.index') }}">
                            <div class="text-center me-2 d-flex align-items-center justify-content-center">
                                <i class="material-icons opacity-10">receipt_long</i>
                            </div>
                            <span class="nav-link-text ms-1">Apriori</span>
                        </a>
                    </li>
                @endif
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-8 text-dark">Laporan</h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark collapsed" data-bs-toggle="collapse" href="#laporanMenu" role="button"
                        aria-expanded="false" aria-controls="laporanMenu">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark">
                            <i class="material-icons opacity-10">assignment</i>
                        </div>
                        <span class="nav-link-text ms-1">Laporan</span>
                        <i class="material-icons ms-auto">expand_more</i>
                    </a>
                    <div class="collapse" id="laporanMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item">
                                <a class="nav-link text-dark" href="{{ route('laporanApriori') }}">
                                    <span class="sidenav-normal">Laporan Apriori</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-dark" href="{{ route('laporanPenjualan') }}">
                                    <span class="sidenav-normal">Laporan Penjualan</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-dark" href="{{ route('laporanPembelian') }}">
                                    <span class="sidenav-normal">Laporan Pembelian</span>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link text-dark" href="{{ route('laporanKomponen') }}">
                                    <span class="sidenav-normal">Laporan Komponen</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        @csrf
                    </form>
                    <a class="nav-link text-dark" href="{{ route('logout') }}"
                        onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center">
                            <i class="material-icons opacity-10">logout</i>
                        </div>
                        <span class="nav-link-text ms-1">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>
    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur"
            navbar-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a>
                        </li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Pembelian</li>
                    </ol>
                    <h6 class="font-weight-bolder mb-0">Input Pembelian</h6>
                </nav>
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <div class="ms-md-auto pe-md-3 d-flex align-items-center">
                    </div>
                    <ul class="navbar-nav justify-content-end">
                        @auth
                            <div class="text-center mt-2">
                                <span class="ms-1 font-weight-bold text-sm">{{ auth()->user()->username }}
                                    ({{ auth()->user()->role }})</span>
                            </div>
                        @endauth
                        <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                                <div class="sidenav-toggler-inner">
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                    <i class="sidenav-toggler-line"></i>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container-fluid py-4">
            <div class="card">
                <div class="card-header text-white" style="background-color: brown;">
                    @php $isEdit = isset($editPembelian); @endphp
                    <h4 class="text-white">Form {{ $isEdit ? 'Edit' : 'Input' }} Pembelian</h4>
                </div>
                <div class="card-body">
                    <form
                        action="{{ $isEdit ? route('pembelian.update', $editPembelian->id_pembelian) : route('pembelian.store') }}"
                        method="POST">
                        @csrf
                        @if ($isEdit)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="tanggal_pembelian" class="form-label">Tanggal Pembelian</label>
                            <input type="date" class="form-control border px-2" id="tanggal_pembelian"
                                name="tanggal_pembelian"
                                value="{{ old('tanggal_pembelian', $isEdit ? $editPembelian->tanggal_pembelian : date('Y-m-d')) }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="filter_kategori" class="form-label">Filter Komponen:</label>
                            <select class="form-select border px-2" id="filter_kategori">
                                <option value="">Semua Kategori</option>
                                <optgroup label="Berdasarkan Kategori">
                                    @foreach ($kategoriUnik as $kategori)
                                        <option value="{{ $kategori }}">{{ $kategori }}</option>
                                    @endforeach
                                </optgroup>
                                <optgroup label="Berdasarkan Stok">
                                    <option value="stok_aman">Stok Masih Aman</option>
                                    <option value="stok_habis">Stok Mau Habis</option>
                                </optgroup>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="id_komponen" class="form-label">Komponen</label>
                            <select class="form-select border px-2" id="id_komponen" name="id_komponen" required>
                                <option value="" disabled {{ !$isEdit ? 'selected' : '' }}>Pilih Komponen</option>
                                @foreach ($komponen as $item)
                                    <option value="{{ $item->id }}" data-harga="{{ $item->harga }}" {{ old('id_komponen', $isEdit ? $editPembelian->id_komponen : '') == $item->id ? 'selected' : '' }}>
                                        {{ $item->nama_komponen }} (Stok: {{ $item->stok_terkini }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="jumlah_dibeli" class="form-label">Jumlah Dibeli</label>
                            <input type="number" class="form-control border px-2" id="jumlah_dibeli"
                                name="jumlah_dibeli" min="1"
                                value="{{ old('jumlah_dibeli', $isEdit ? $editPembelian->jumlah_dibeli : '') }}"
                                required>
                        </div>

                        <div class="mb-3">
                            <label for="harga_per_unit" class="form-label">Harga per Unit</label>
                            <input type="number" class="form-control border px-2" id="harga_per_unit"
                                name="harga_per_unit" min="1"
                                value="{{ old('harga_per_unit', $isEdit ? $editPembelian->harga_per_unit : '') }}"
                                required readonly>
                        </div>

                        <button type="submit" class="btn bg-gradient-dark text-white">
                            {{ $isEdit ? 'Update' : 'Simpan' }}
                        </button>
                        <a href="{{ route('pembelian.input') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>

            <div class="card my-5">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div
                        class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                        <h6 class="text-white text-capitalize m-0">Tabel Data Pembelian</h6>
                        <form action="{{ route('pembelian.input') }}" method="GET" class="w-25">
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control text-white" name="search"
                                    value="{{ $search ?? '' }}" placeholder="Cari Nama Komponen...">
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No
                                    </th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Komponen</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Jumlah</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Harga</th>
                                    <th
                                        class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">
                                        Tanggal</th>
                                    <th class="text-secondary opacity-7">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($pembelians as $pembelian)
                                    <tr>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0 px-3">
                                                {{ $loop->iteration + ($pembelians->currentPage() - 1) * $pembelians->perPage() }}
                                            </p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">
                                                {{ $pembelian->komponen->nama_komponen ?? 'N/A' }}
                                            </p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">{{ $pembelian->jumlah_dibeli }} pcs</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">
                                                Rp{{ number_format($pembelian->harga_per_unit, 0, ',', '.') }}</p>
                                        </td>
                                        <td>
                                            <p class="text-xs font-weight-bold mb-0">
                                                {{ \Carbon\Carbon::parse($pembelian->tanggal_pembelian)->format('d-m-Y') }}
                                            </p>
                                        </td>
                                        <td class="align-middle">
                                            <a href="{{ route('pembelian.input', ['id' => $pembelian->id_pembelian]) }}"
                                                class="btn btn-warning btn-sm m-0">Edit</a>
                                            <form action="{{ route('pembelian.destroy', $pembelian->id_pembelian) }}"
                                                method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm m-0"
                                                    onclick="return confirm('Anda yakin ingin menghapus data ini? Stok akan dikurangi.')">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">Data pembelian belum tersedia.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        {{ $pembelians->appends(['search' => $search ?? ''])->links() }}
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
    <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
    <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

    @if (session('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}" });
        </script>
    @endif
    @if (session('error'))
        <script>
            Swal.fire({ icon: 'error', title: 'Gagal!', text: "{{ session('error') }}" });
        </script>
    @endif
    @if($errors->any())
        <script>
            Swal.fire({ icon: 'error', title: 'Gagal!', html: `{!! implode('<br>', $errors->all()) !!}` });
        </script>
    @endif

    <script>
        $(document).ready(function () {
            // Inisialisasi Select2
            $('#id_komponen').select2({
                theme: "bootstrap-5",
            });

            function updateHarga() {
                var selectedHarga = $('#id_komponen').find('option:selected').data('harga');
                $('#harga_per_unit').val(selectedHarga || '');
            }

            $('#id_komponen').on('change', function () {
                updateHarga();
            });

            @if ($isEdit)
                updateHarga();
            @endif


            // Event listener untuk filter (TIDAK BERUBAH, TAPI SEKARANG HANYA JALAN SAAT DIKLIK)
            $('#filter_kategori').on('change', function () {
                var filterValue = $(this).val();
                var komponenSelect = $('#id_komponen');
                var url = '{{ route("komponen.filterByCategory") }}';

                komponenSelect.empty().append('<option selected disabled>Memuat...</option>').trigger('change');
                $('#harga_per_unit').val('');

                $.ajax({
                    url: url,
                    method: 'GET',
                    data: { kategori: filterValue },
                    success: function (response) {
                        komponenSelect.empty().append('<option value="" disabled selected>Pilih Komponen</option>');
                        $.each(response, function (key, komponen) {
                            var optionText = `${komponen.nama_komponen} (Stok: ${komponen.stok_terkini})`;
                            var newOption = new Option(optionText, komponen.id, false, false);
                            $(newOption).attr('data-harga', komponen.harga);
                            komponenSelect.append(newOption);
                        });
                        komponenSelect.trigger('change');
                    },
                    error: function (xhr) {
                        console.error("Error:", xhr.responseText);
                        komponenSelect.empty().append('<option selected disabled>Gagal memuat</option>').trigger('change');
                    }
                });
            });

            // TIDAK ADA LAGI TRIGGER OTOMATIS DI SINI.
            // $('#filter_kategori').trigger('change'); <-- BARIS INI DIHAPUS
        });
    </script>

    <script src="{{ asset('assets/js/material-dashboard.min.js?v=3.0.0') }}"></script>
</body>

</html>