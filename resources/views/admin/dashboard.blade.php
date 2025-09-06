<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
  <link rel="icon" type="image/png" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
  <title>
    Dashboard - RC Komputer
  </title>
  <link rel="stylesheet" type="text/css"
    href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
  <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
  <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
  <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
  <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
  <link id="pagestyle" href="{{ asset('assets/css/material-dashboard.css?v=3.0.0') }}" rel="stylesheet" />

  <style>
    /* Warna gradien kustom Merah Marun */
    .bg-gradient-rc-red {
      background-image: linear-gradient(195deg, #A52A2A 0%, #800000 100%);
    }

    /* Mengganti warna background menu aktif di sidebar */
    .sidenav .navbar-nav .nav-item .nav-link.active {
      background-image: linear-gradient(195deg, #A52A2A 0%, #800000 100%);
      box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    /* Mengubah warna teks dan ikon menjadi putih saat menu aktif */
    .sidenav .navbar-nav .nav-item .nav-link.active .text-dark,
    .sidenav .navbar-nav .nav-item .nav-link.active .material-icons {
      color: #fff !important;
    }

    /* Style untuk tabel agar bersih */
    .card .table {
      margin-bottom: 0;
    }

    .card .table th,
    .card .table td {
      border-top: 1px solid #f0f2f5;
    }
  </style>
</head>

<body class="g-sidenav-show bg-gray-200">
  <aside
    class="sidenav navbar navbar-vertical navbar-expand-xs border-0 border-radius-xl my-3 fixed-start ms-3 ps bg-white"
    id="sidenav-main">
    <div class="sidenav-header">
      <i class="fas fa-times p-3 cursor-pointer text-dark opacity-5 position-absolute end-0 top-0 d-none d-xl-none"
        aria-hidden="true" id="iconSidenav"></i>
      <a class="navbar-brand m-0" href="{{ route('admin.dashboard') }}">
        <img src="{{ asset('logincss/images/av-removebg-preview.png') }}" class="navbar-brand-img h-100" alt="logo">
        <span class="ms-1 font-weight-bold text-dark">RC Komputer</span>
      </a>
      {{-- TAMBAHKAN KODE INI --}}

      {{-- AKHIR TAMBAHAN --}}
    </div>
    <hr class="horizontal light mt-0 mb-2">
    <div class="collapse navbar-collapse w-auto max-height-vh-100" id="sidenav-collapse-main">
      <ul class="navbar-nav">
        <li class="nav-item">
          <a class="nav-link {{ Request::is('admin/dashboard') ? 'active' : 'text-dark' }}"
            href="{{ route('admin.dashboard') }}">
            <div class="text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">dashboard</i>
            </div>
            <span class="nav-link-text ms-1">Dashboard</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('komponen.*') ? 'active' : 'text-dark' }}"
            href="{{ route('komponen.index') }}">
            <div class="text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">category</i>
            </div>
            <span class="nav-link-text ms-1">Input Komponen</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('pembelian.*') ? 'active' : 'text-dark' }}"
            href="{{ route('pembelian.input') }}">
            <div class="text-center me-2 d-flex align-items-center justify-content-center">
              <i class="material-icons opacity-10">add_box</i>
            </div>
            <span class="nav-link-text ms-1">Input Pembelian</span>
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::routeIs('penjualan.*') ? 'active' : 'text-dark' }}"
            href="{{ route('penjualan.form') }}">
            <div class="text-center me-2 d-flex align-items-center justify-content-center">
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
          <h6 class="ps-4 ms-2 text-uppercase text-xs text-dark font-weight-bolder opacity-8">Laporan</h6>
        </li>

        <li class="nav-item">
          <a class="nav-link text-dark collapsed" data-bs-toggle="collapse" href="#laporanMenu" role="button"
            aria-expanded="false" aria-controls="laporanMenu">
            <div class="text-center me-2 d-flex align-items-center justify-content-center">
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

  <main class="main-content position-relative max-height-vh-100 h-100 border-radius-lg ">
    <nav class="navbar navbar-main navbar-expand-lg px-0 mx-4 shadow-none border-radius-xl" id="navbarBlur"
      navbar-scroll="true">
      <div class="container-fluid py-1 px-3">
        <nav aria-label="breadcrumb">
          <ol class="breadcrumb bg-transparent mb-0 pb-0 pt-1 px-0 me-sm-6 me-5">
            <li class="breadcrumb-item text-sm"><a class="opacity-5 text-dark" href="javascript:;">Pages</a></li>
            <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Dashboard</li>
          </ol>
          <h6 class="font-weight-bolder mb-0">Dashboard</h6>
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
      <div class="row">
        <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div
                class="icon icon-lg icon-shape bg-gradient-rc-red shadow-dark text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">point_of_sale</i>
              </div>
              <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Transaksi Penjualan</p>
                <h4 class="mb-0">{{ $jumlahPenjualan }}</h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
              <p class="mb-0">Total transaksi penjualan tercatat.</p>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-sm-6 mb-xl-0 mb-4">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div
                class="icon icon-lg icon-shape bg-gradient-rc-red shadow-primary text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">inventory_2</i>
              </div>
              <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Transaksi Pembelian</p>
                <h4 class="mb-0">{{ $jumlahPembelian }}</h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
              <p class="mb-0">Total transaksi pembelian tercatat.</p>
            </div>
          </div>
        </div>
        <div class="col-xl-4 col-sm-6">
          <div class="card">
            <div class="card-header p-3 pt-2">
              <div
                class="icon icon-lg icon-shape bg-gradient-rc-red shadow-success text-center border-radius-xl mt-n4 position-absolute">
                <i class="material-icons opacity-10">widgets</i>
              </div>
              <div class="text-end pt-1">
                <p class="text-sm mb-0 text-capitalize">Jenis Komponen</p>
                <h4 class="mb-0">{{ $jumlahKomponen }}</h4>
              </div>
            </div>
            <hr class="dark horizontal my-0">
            <div class="card-footer p-3">
              <p class="mb-0">Total jenis komponen terdaftar.</p>
            </div>
          </div>
        </div>
      </div>

      <div class="row mt-4">

        <div class="">
          <div class="card">
            <div class="card-header pb-0">
              <h6>Transaksi Penjualan Terbaru</h6>
            </div>
            <div class="card-body px-0 pb-2">
              <div class="table-responsive">
                <table class="table align-items-center mb-0">
                  <thead>
                    <tr>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Komponen</th>
                      <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Jumlah</th>
                      <th class="text-center text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">
                        Tanggal</th>
                    </tr>
                  </thead>
                  <tbody>
                    @forelse($transaksiTerbaru as $transaksi)
            <tr>
              <td>
              <div class="d-flex px-2 py-1">
                <div class="d-flex flex-column justify-content-center">
                <h6 class="mb-0 text-sm">{{ $transaksi->komponen->nama_komponen ?? 'N/A' }}</h6>
                </div>
              </div>
              </td>
              <td>
              <p class="text-xs font-weight-bold mb-0">{{ $transaksi->jumlahterjual }} pcs</p>
              </td>
              <td class="align-middle text-center text-sm">
              <span
                class="text-secondary text-xs font-weight-bold">{{ $transaksi->tanggaltransaksi->format('d M Y') }}</span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="3" class="text-center py-4">Belum ada transaksi.</td>
            </tr>
          @endforelse
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
      </div>

      <footer class="footer py-4  ">
        <div class="container-fluid">
          <div class="row align-items-center justify-content-lg-between">
            <div class="col-lg-6 mb-lg-0 mb-4">
              <div class="copyright text-center text-sm text-muted text-lg-start">
                ©
                <script> document.write(new Date().getFullYear()) </script>,
                RC Komputer Indonesia
              </div>
            </div>
            <div class="col-lg-6">
              <ul class="nav nav-footer justify-content-center justify-content-lg-end">
                <li class="nav-item">
                  <a href="#" class="nav-link text-muted">Dashboard</a>
                </li>
              </ul>
            </div>
          </div>
        </div>
      </footer>
    </div>
  </main>

  <script src="{{ asset('assets/js/core/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/core/bootstrap.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/perfect-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/smooth-scrollbar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/chartjs.min.js') }}"></script>

  <script>
    // Mengambil data dari variabel Blade dan mengubahnya ke format JSON
    var penjualanData = @json($penjualanPerBulan);

    // Memproses data untuk Chart.js
    var labels = penjualanData.map(function (e) {
      return e.month; // Mengambil nama bulan
    });
    var dataCounts = penjualanData.map(function (e) {
      return e.count; // Mengambil jumlah penjualan
    });

    // Skrip untuk Grafik Penjualan (chart-bars)
    var ctx = document.getElementById("chart-bars").getContext("2d");

    new Chart(ctx, {
      type: "bar",
      data: {
        labels: labels, // Label bulan dinamis
        datasets: [{
          label: "Penjualan",
          tension: 0.4,
          borderWidth: 0,
          borderRadius: 4,
          borderSkipped: false,
          backgroundColor: "rgba(255, 255, 255, .8)",
          data: dataCounts, // Data penjualan dinamis
          maxBarThickness: 6
        }],
      },
      options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: {
          legend: {
            display: false,
          }
        },
        interaction: {
          intersect: false,
          mode: 'index',
        },
        scales: {
          y: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5],
              color: 'rgba(255, 255, 255, .2)'
            },
            ticks: {
              suggestedMin: 0,
              suggestedMax: Math.max(...dataCounts) + 5, // Batas atas dinamis
              beginAtZero: true,
              padding: 10,
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
              color: "#fff"
            },
          },
          x: {
            grid: {
              drawBorder: false,
              display: true,
              drawOnChartArea: true,
              drawTicks: false,
              borderDash: [5, 5],
              color: 'rgba(255, 255, 255, .2)'
            },
            ticks: {
              display: true,
              color: '#f8f9fa',
              padding: 10,
              font: {
                size: 14,
                weight: 300,
                family: "Roboto",
                style: 'normal',
                lineHeight: 2
              },
            }
          },
        },
      },
    });
  </script>
  <script>
    var win = navigator.platform.indexOf('Win') > -1;
    if (win && document.querySelector('#sidenav-scrollbar')) {
      var options = {
        damping: '0.5'
      }
      Scrollbar.init(document.querySelector('#sidenav-scrollbar'), options);
    }
  </script>
  <script src="{{ asset('assets/js/material-dashboard.min.js?v=3.0.0') }}"></script>
</body>

</html>