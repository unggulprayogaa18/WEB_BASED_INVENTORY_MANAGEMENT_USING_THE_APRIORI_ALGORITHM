<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
    <title>Input Komponen</title>
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link id="pagestyle" href="{{ asset('assets/css/material-dashboard.css?v=3.0.0') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
</head>

<body class="g-sidenav-show bg-gray-200">
    <aside class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 ps bg-white" id="sidenav-main">
        <div class="sidenav-header">
            <i class="fas fa-times p-3 cursor-pointer opacity-5 position-absolute end-0 top-0 d-none d-xl-none text-dark" aria-hidden="true" id="iconSidenav"></i>
            <a class="navbar-brand m-0" href="#">
                <img src="{{ asset('logincss/images/av-removebg-preview.png') }}" class="navbar-brand-img h-100" alt="logo">
                <span class="ms-1 font-weight-bold text-dark">RC Komputer </span>
            </a>
        </div>
        <hr class="horizontal light mt-0 mb-2">
        <div class="collapse navbar-collapse w-auto max-height-vh-100 ps" id="sidenav-collapse-main">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('admin.dashboard') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark"><i class="material-icons opacity-10">dashboard</i></div>
                        <span class="nav-link-text ms-1">Dashboard</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link active" style="background-color: brown;" href="{{ route('komponen.index') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-white"><i class="material-icons opacity-10">category</i></div>
                        <span class="nav-link-text ms-1 text-white">Input Komponen</span>
                    </a>
                </li>
                <li class="nav-item">
                  <a class="nav-link  text-dark"  href="{{ route('pembelian.input') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark"><i class="material-icons opacity-10">add_box</i></div>
                        <span class="nav-link-text ms-1">Input Pembelian</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('penjualan.form') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark"><i class="material-icons opacity-10">shopping_cart</i></div>
                        <span class="nav-link-text ms-1">Input Penjualan</span>
                    </a>
                </li>
                @if (auth()->user()->role == 'admin')
                    <li class="nav-item">
                        <a class="nav-link text-dark" href="{{ route('apriori.index') }}">
                            <div class="text-center me-2 d-flex align-items-center justify-content-center"><i class="material-icons opacity-10">receipt_long</i></div>
                            <span class="nav-link-text ms-1">Apriori</span>
                        </a>
                    </li>
                @endif
                <li class="nav-item mt-3"><h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-8 text-dark">Laporan</h6></li>
                <li class="nav-item">
                    <a class="nav-link text-dark collapsed" data-bs-toggle="collapse" href="#laporanMenu" role="button" aria-expanded="false" aria-controls="laporanMenu">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark"><i class="material-icons opacity-10">assignment</i></div>
                        <span class="nav-link-text ms-1">Laporan</span><i class="material-icons ms-auto">expand_more</i>
                    </a>
                    <div class="collapse" id="laporanMenu">
                        <ul class="nav flex-column ms-3">
                            <li class="nav-item"><a class="nav-link text-dark" href="{{ route('laporanApriori') }}"><span class="sidenav-normal">Laporan Apriori</span></a></li>
                            <li class="nav-item"><a class="nav-link text-dark" href="{{ route('laporanPenjualan') }}"><span class="sidenav-normal">Laporan Penjualan</span></a></li>
                            <li class="nav-item"><a class="nav-link text-dark" href="{{ route('laporanPembelian') }}"><span class="sidenav-normal">Laporan Pembelian</span></a></li>
                            <li class="nav-item"><a class="nav-link text-dark" href="{{ route('laporanKomponen') }}"><span class="sidenav-normal">Laporan Komponen</span></a></li>
                        </ul>
                    </div>
                </li>
                <li class="nav-item">
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">@csrf</form>
                    <a class="nav-link text-dark" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center"><i class="material-icons opacity-10">logout</i></div>
                        <span class="nav-link-text ms-1">Logout</span>
                    </a>
                </li>
            </ul>
        </div>
    </aside>

    <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg">
        <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur" navbar-scroll="true">
            <div class="container-fluid py-1 px-3">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
                        <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Komponen</li>
                    </ol>
                    <h6 class="font-weight-bolder mb-0">Input Komponen</h6>
                </nav>
                <div class="collapse navbar-collapse mt-sm-0 mt-2 me-md-0 me-sm-4" id="navbar">
                    <div class="ms-md-auto pe-md-3 d-flex align-items-center"></div>
                    <ul class="navbar-nav justify-content-end">
                        @auth
                        <div class="text-center mt-2">
                            <span class="ms-1 font-weight-bold text-sm">{{ auth()->user()->username }} ({{ auth()->user()->role }})</span>
                        </div>
                        @endauth
                        <li class="nav-item d-xl-none ps-3 d-flex align-items-center">
                            <a href="javascript:;" class="nav-link text-body p-0" id="iconNavbarSidenav">
                                <div class="sidenav-toggler-inner"><i class="sidenav-toggler-line"></i><i class="sidenav-toggler-line"></i><i class="sidenav-toggler-line"></i></div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container-fluid py-4">
            <div class="card">
                <div class="card-header text-white" style="background-color: brown;">
                    @php $isEdit = isset($editKomponen); @endphp
                    <h4 class="text-white">Form {{ $isEdit ? 'Edit' : 'Input' }} Komponen</h4>
                </div>
                <div class="card-body">
                    <form action="{{ $isEdit ? route('komponen.update', $editKomponen->id) : route('komponen.store') }}" method="POST">
                        @csrf
                        @if ($isEdit)
                            @method('PUT')
                        @endif
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="nama_komponen" class="form-label">Nama Komponen</label>
                                <div class="input-group input-group-outline @error('nama_komponen') is-invalid @enderror px-2">
                                    <input type="text" class="form-control" id="nama_komponen" name="nama_komponen" value="{{ old('nama_komponen', $isEdit ? $editKomponen->nama_komponen : '') }}" required>
                                </div>
                                @error('nama_komponen') <div class="text-danger text-sm ps-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="kategori" class="form-label">Kategori</label>
                                <div class="input-group input-group-outline @error('kategori') is-invalid @enderror px-2">
                                    <input type="text" class="form-control" id="kategori" name="kategori" value="{{ old('kategori', $isEdit ? $editKomponen->kategori : '') }}" required>
                                </div>
                                @error('kategori') <div class="text-danger text-sm ps-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <div class="input-group input-group-outline @error('harga') is-invalid @enderror px-2">
                                    <input type="number" class="form-control" id="harga" name="harga" value="{{ old('harga', $isEdit ? $editKomponen->harga : '') }}" required>
                                </div>
                                @error('harga') <div class="text-danger text-sm ps-1">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label for="stok_terkini" class="form-label">Stok Awal</label>
                                <div class="input-group input-group-outline @error('stok_terkini') is-invalid @enderror px-2">
                                    <input type="number" class="form-control" id="stok_terkini" name="stok_terkini" value="{{ old('stok_terkini', $isEdit ? $editKomponen->stok_terkini : '') }}" required>
                                </div>
                                @error('stok_terkini') <div class="text-danger text-sm ps-1">{{ $message }}</div> @enderror
                            </div>
                        </div>
                        <div class="mt-3">
                            <button type="submit" class="btn bg-gradient-dark text-white">{{ $isEdit ? 'Update' : 'Simpan' }}</button>
                            <a href="{{ route('komponen.index') }}" class="btn btn-secondary">Batal</a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="card my-5">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3">
                        <h6 class="text-white text-capitalize ps-3">Tabel Data Komponen</h6>
                        <div class="d-flex justify-content-between align-items-center px-3 mt-3">
                            <form action="{{ route('komponen.index') }}" method="GET" class="w-50 me-2">
                                <div class="input-group input-group-outline">
                                    <input type="text" class="form-control text-white" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama atau kategori...">
                                </div>
                            </form>
                            <form action="{{ route('komponen.index') }}" method="GET" class="w-50 ms-2">
                                <div class="input-group input-group-outline">
                                     <select name="filter_stok" class="form-control text-white" onchange="this.form.submit()">
                                        <option value="" class="text-dark">Semua Stok</option>
                                        <option value="stok_aman" {{ ($filter_stok ?? '') == 'stok_aman' ? 'selected' : '' }} class="text-dark">Stok Aman (>=10)</option>
                                        <option value="stok_habis" {{ ($filter_stok ?? '') == 'stok_habis' ? 'selected' : '' }} class="text-dark">Stok Mau Habis (<10)</option>
                                        <option value="stok_kosong" {{ ($filter_stok ?? '') == 'stok_kosong' ? 'selected' : '' }} class="text-dark">Stok Kosong (0)</option>
                                    </select>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Nama & Kategori</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Harga</th>
                                    <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Stok</th>
                                    <th class="text-secondary opacity-7">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($komponens as $item)
                                <tr>
                                    <td><p class="text-xs font-weight-bold mb-0 px-3">{{ $loop->iteration + ($komponens->currentPage() - 1) * $komponens->perPage() }}</p></td>
                                    <td>
                                        <div class="d-flex flex-column justify-content-center">
                                            <h6 class="mb-0 text-sm">{{ $item->nama_komponen }}</h6>
                                            <p class="text-xs text-secondary mb-0">{{ $item->kategori }}</p>
                                        </div>
                                    </td>
                                    <td><p class="text-xs font-weight-bold mb-0">Rp{{ number_format($item->harga, 0, ',', '.') }}</p></td>
                                    <td class="align-middle text-center text-sm">
                                        @if($item->stok_terkini == 0)
                                            <span class="badge badge-sm bg-gradient-danger">Habis</span>
                                        @elseif($item->stok_terkini < 10)
                                            <span class="badge badge-sm bg-gradient-warning">{{ $item->stok_terkini }}</span>
                                        @else
                                            <span class="badge badge-sm bg-gradient-success">{{ $item->stok_terkini }}</span>
                                        @endif
                                    </td>
                                    <td class="align-middle">
                                       <a href="{{ route('komponen.edit', $item->id) }}" class="btn btn-warning btn-sm m-0">Edit</a>
                                        <form action="{{ route('komponen.destroy', $item->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm m-0" onclick="return confirm('Anda yakin ingin menghapus komponen ini?')">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr><td colspan="5" class="text-center py-4">Data komponen tidak ditemukan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        {{ $komponens->appends(request()->query())->links() }}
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
    
    @if(session('success'))
    <script>
        Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}" });
    </script>
    @endif
    @if(session('error'))
    <script>
        Swal.fire({ icon: 'error', title: 'Gagal!', text: "{{ session('error') }}" });
    </script>
    @endif
     @if($errors->any())
    <script>
        Swal.fire({ icon: 'error', title: 'Gagal!', html: `{!! implode('<br>', $errors->all()) !!}` });
    </script>
    @endif

    <script src="{{ asset('assets/js/material-dashboard.min.js?v=3.0.0') }}"></script>
</body>

</html>