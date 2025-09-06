<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
    <title>Rekomendasi</title>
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
                    <a class="nav-link text-dark" href="{{ route('komponen.index') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark"><i class="material-icons opacity-10">category</i></div>
                        <span class="nav-link-text ms-1">Input Komponen</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark" href="{{ route('pembelian.input') }}">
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
                    <a style="background: brown" class="nav-link active text-white" href="{{ route('apriori.index') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center"><i class="material-icons opacity-10">receipt_long</i></div>
                        <span class="nav-link-text ms-1">Apriori</span>
                    </a>
                </li>
                @endif
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-8 text-dark">Laporan</h6>
                </li>
                <li class="nav-item">
                    <a class="nav-link text-dark collapsed" data-bs-toggle="collapse" href="#laporanMenu" role="button" aria-expanded="false" aria-controls="laporanMenu">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-dark"><i class="material-icons opacity-10">assignment</i></div>
                        <span class="nav-link-text ms-1">Laporan</span>
                        <i class="material-icons ms-auto">expand_more</i>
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
                    <a class="nav-link text-dark" href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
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
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Apriori</li>
                    </ol>
                    <h6 class="font-weight-bolder mb-0">Rekomendasi</h6>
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
                                <div class="sidenav-toggler-inner">
                                    <i class="sidenav-toggler-line"></i><i class="sidenav-toggler-line"></i><i class="sidenav-toggler-line"></i>
                                </div>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
        <div class="container-fluid px-2 px-md-4">
            <div class="page-header min-height-300 border-radius-xl mt-4" style="background-image: url('/logincss/images/pexels-athena-2582931.jpg'); background-size: cover; background-position: center;">
                <span class="mask bg-gradient-dark opacity-6"></span>
            </div>
            <div class="card card-body mx-3 mx-md-4 mt-n6">
                <div class="row gx-4 mb-2">
                    <div class="col-auto">
                        <div class="avatar avatar-xl position-relative">
                            <img src="{{ asset('logincss/images/av-removebg-preview.png') }}" alt="profile_image" class="w-100 border-radius-lg shadow-sm">
                        </div>
                    </div>
                    <div class="col-auto my-auto">
                        <div class="h-100">
                            <h5 class="mb-1">RC Komputer </h5>
                            <p class="mb-0 font-weight-normal text-sm">Apriori / Rekomendasi</p>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        @if (session('suggestion'))
                            <div class="alert alert-warning text-white my-3" role="alert" style="background-color: #ff9800;">
                                <i class="material-icons opacity-10 me-2">lightbulb</i>
                                <strong>Saran:</strong> {{ session('suggestion') }}
                            </div>
                        @endif

                        <div class="card mb-4">
                            <div class="card-header text-white" style="background-color: brown;">
                                <h4 class="text-white">Form Rekomendasi Apriori</h4>
                            </div>
                            <div class="card-body">
                                <form action="{{ route('apriori.store') }}" method="POST">
                                    @csrf
                                    <div class="mb-3">
                                        <label for="start_date" class="form-label">Start Date:</label>
                                        <input type="date" class="form-control border px-2" id="start_date" name="start_date" required value="{{ old('start_date') }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="end_date" class="form-label">End Date:</label>
                                        <input type="date" class="form-control border px-2" id="end_date" name="end_date" required value="{{ old('end_date', date('Y-m-d')) }}">
                                    </div>
                                    <div class="mb-3">
                                        <label for="min_support" class="form-label">Minimum Support:</label>
                                        <select class="form-select border px-2" id="min_support" name="min_support" required>
                                            <option value="">Pilih Minimum Support</option>
                                            <option value="0.2" {{ old('min_support') == '0.2' ? 'selected' : '' }}>20% (Ketat)</option>
                                            <option value="0.5" {{ old('min_support') == '0.5' ? 'selected' : '' }}>50% (Sangat Ketat)</option>
                                        </select>
                                    </div>
                                    <button type="submit" class="btn btn-dark">Run Apriori</button>
                                </form>
                            </div>
                        </div>

                        <div class="card my-5">
                            <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                                <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                                    <h6 class="text-white text-capitalize m-0">Hasil Analisis Apriori</h6>
                                    <form id="clearAprioriForm" action="{{ route('apriori.clear') }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm mb-0" id="clearAprioriBtn">Clear Data</button>
                                    </form>
                                </div>
                            </div>
                            <div class="card-body px-0 pb-2">
                                <div class="table-responsive p-0">
                                    <table class="table align-items-center mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Itemset</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Support</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Periode</th>
                                                <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Generated At</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse ($aprioriResults as $result)
                                            <tr>
                                                <td><p class="text-xs font-weight-bold mb-0 px-3">{{ implode(', ', $result->itemset) }}</p></td>
                                                <td><p class="text-xs font-weight-bold mb-0">{{ number_format($result->support * 100, 2) }}%</p></td>
                                                <td><p class="text-xs font-weight-bold mb-0">{{ str_replace('_', ' s/d ', $result->periode) }}</p></td>
                                                <td><p class="text-xs font-weight-bold mb-0">{{ $result->created_at->format('d M Y H:i') }}</p></td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4">
                                                    <p class="mb-0">Belum ada hasil analisis. Silakan jalankan form di atas.</p>
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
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

    @if (session('success'))
        <script>
            Swal.fire({ icon: 'success', title: 'Berhasil!', text: "{{ session('success') }}" });
        </script>
    @endif

    @if (session('error'))
        <script>
            let errorMessage = "{{ session('error') }}";
            let suggestionMessage = "{{ session('suggestion') }}";
            if (suggestionMessage) {
                errorMessage += `<br><br><div style='text-align: left; margin-top: 10px; padding: 10px; background-color: #fff3cd; border-left: 5px solid #ffc107; color: #664d03;'><strong>Saran:</strong> ${suggestionMessage}</div>`;
            }
            Swal.fire({
                icon: 'error',
                title: 'Gagal!',
                html: errorMessage,
            });
        </script>
    @endif
    
    <script src="{{ asset('assets/js/material-dashboard.min.js?v=3.0.0') }}"></script>
</body>
</html>