<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="apple-touch-icon" sizes="76x76" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
    <link rel="icon" type="image/png" href="{{ asset('logincss/images/av-removebg-preview.png') }}">
    <title>Penjualan</title>
    <link rel="stylesheet" type="text/css" href="https://fonts.googleapis.com/css?family=Roboto:300,400,500,700,900|Roboto+Slab:400,700" />
    <link href="{{ asset('assets/css/nucleo-icons.css') }}" rel="stylesheet" />
    <link href="{{ asset('assets/css/nucleo-svg.css') }}" rel="stylesheet" />
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link id="pagestyle" href="{{ asset('assets/css/material-dashboard.css?v=3.0.0') }}" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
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
                    <a class="nav-link active" style="background-color: brown;" href="{{ route('penjualan.form') }}">
                        <div class="text-center me-2 d-flex align-items-center justify-content-center text-white"><i class="material-icons opacity-10">shopping_cart</i></div>
                        <span class="nav-link-text ms-1 text-white">Input Penjualan</span>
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
                <li class="nav-item mt-3">
                    <h6 class="ps-4 ms-2 text-uppercase text-xs font-weight-bolder opacity-8 text-dark">Laporan</h6>
                </li>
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
                        <li class="breadcrumb-item text-sm text-dark active" aria-current="page">Penjualan</li>
                    </ol>
                    <h6 class="font-weight-bolder mb-0">Input Penjualan</h6>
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
                    @php $isEdit = isset($penjualanEdit) && $penjualanEdit; @endphp
                    <h4 class="text-white">Form {{ $isEdit ? 'Edit' : 'Input' }} Penjualan</h4>
                </div>
                <div class="card-body">
                    <form action="{{ $isEdit ? route('penjualan.update', $penjualanEdit->idtransaksi) : route('penjualan.store') }}" method="POST">
                        @csrf
                        @if($isEdit)
                            @method('PUT')
                        @endif

                        <div class="mb-3">
                            <label for="tanggaltransaksi" class="form-label">Tanggal Penjualan</label>
                            <input type="date" class="form-control border px-2" id="tanggaltransaksi" name="tanggaltransaksi" value="{{ old('tanggaltransaksi', $isEdit ? \Carbon\Carbon::parse($penjualanEdit->tanggaltransaksi)->format('Y-m-d') : date('Y-m-d')) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="filter_kategori" class="form-label">Filter Komponen:</label>
                            <select class="form-select border px-2" id="filter_kategori">
                                <option value="">Semua Kategori</option>
                                <optgroup label="Berdasarkan Kategori">
                                    @foreach($kategoriUnik as $kategori)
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
                                <option value="" disabled>Pilih Komponen</option>
                                @foreach ($komponen as $item)
                                    <option value="{{ $item->id }}" 
                                            data-harga="{{ $item->harga }}" 
                                            data-stok="{{ $item->stok_terkini }}"
                                            {{-- INI ADALAH KODE PERBAIKAN UNTUK EDIT --}}
                                            {{ ($isEdit && $penjualanEdit->id_komponen == $item->id) ? 'selected' : '' }}>
                                        {{ $item->nama_komponen }} (Stok: {{ $item->stok_terkini }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Stok Terkini</label>
                            <input type="text" class="form-control border px-2" id="stok_terkini_display" readonly>
                        </div>

                        <div class="mb-3">
                            <label for="jumlahterjual" class="form-label">Jumlah Terjual</label>
                            <input type="number" class="form-control border px-2" id="jumlahterjual" name="jumlahterjual" min="1" value="{{ old('jumlahterjual', $isEdit ? $penjualanEdit->jumlahterjual : '') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="totalharga" class="form-label">Total Harga</label>
                            <input type="number" class="form-control border px-2" id="totalharga" name="totalharga" readonly value="{{ old('totalharga', $isEdit ? $penjualanEdit->totalharga : '') }}" required>
                        </div>

                        <button type="submit" class="btn bg-gradient-dark text-white">{{ $isEdit ? 'Update' : 'Simpan' }}</button>
                        <a href="{{ route('penjualan.form') }}" class="btn btn-secondary">Batal</a>
                    </form>
                </div>
            </div>

            <div class="card my-5">
                <div class="card-header p-0 position-relative mt-n4 mx-3 z-index-2">
                    <div class="bg-gradient-dark shadow-dark border-radius-lg pt-4 pb-3 d-flex justify-content-between align-items-center px-3">
                        <h6 class="text-white text-capitalize m-0">Tabel Data Penjualan</h6>
                        <form action="{{ route('penjualan.form') }}" method="GET" class="w-25">
                            <div class="input-group input-group-outline">
                                <input type="text" class="form-control text-white" name="search" value="{{ $search ?? '' }}" placeholder="Cari Nama Komponen...">
                            </div>
                        </form>
                    </div>
                </div>
                <div class="card-body px-0 pb-2">
                    <div class="table-responsive p-0">
                        <table class="table align-items-center mb-0">
                            <thead>
                                <tr>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">No</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Tanggal</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Komponen</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Jumlah</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7 ps-2">Total Harga</th>
                                    <th class="text-uppercase text-secondary text-xxs font-weight-bolder opacity-7">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($penjualanList as $item)
                                    <tr>
                                        <td><p class="text-xs font-weight-bold mb-0 px-3">{{ $loop->iteration + ($penjualanList->currentPage() - 1) * $penjualanList->perPage() }}</p></td>
                                        <td><p class="text-xs font-weight-bold mb-0">{{ \Carbon\Carbon::parse($item->tanggaltransaksi)->format('d-m-Y') }}</p></td>
                                        <td><p class="text-xs font-weight-bold mb-0">{{ $item->komponen?->nama_komponen ?? '-' }}</p></td>
                                        <td><p class="text-xs font-weight-bold mb-0">{{ $item->jumlahterjual }}</p></td>
                                        <td><p class="text-xs font-weight-bold mb-0">Rp{{ number_format($item->totalharga, 0, ',', '.') }}</p></td>
                                        <td class="align-middle">
                                            <a href="{{ route('penjualan.form', $item->idtransaksi) }}" class="btn btn-warning btn-sm m-0">Edit</a>
                                            <form action="{{ route('penjualan.destroy', $item->idtransaksi) }}" method="POST" style="display:inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" onclick="return confirm('Anda yakin ingin menghapus data ini? Stok akan dikembalikan.')" class="btn btn-danger btn-sm m-0">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">Belum ada data penjualan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="d-flex justify-content-center mt-4">
                        {{ $penjualanList->appends(['search' => $search ?? ''])->links() }}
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

    <script>
        function tampilkanStok() {
            var selectedKomponen = $('#id_komponen option:selected');
            var stokTerkini = selectedKomponen.data('stok');
            $('#stok_terkini_display').val(stokTerkini !== undefined ? stokTerkini : 'Pilih komponen');
        }

        function updateTotalHarga() {
            var selectedKomponen = $('#id_komponen option:selected');
            var hargaPerUnit = parseFloat(selectedKomponen.data('harga')) || 0;
            var jumlahTerjual = parseInt($('#jumlahterjual').val()) || 0;
            var totalHarga = hargaPerUnit * jumlahTerjual;
            $('#totalharga').val(totalHarga);
        }

        // INI ADALAH BLOK JAVASCRIPT YANG TELAH DIPERBAIKI
        function validateStock() {
            const selectedOption = $('#id_komponen').find('option:selected');
            const stokTersedia = parseInt(selectedOption.data('stok'));
            const jumlahInput = parseInt($('#jumlahterjual').val()); // <-- PERBAIKAN

            if (stokTersedia && jumlahInput) {
                if (jumlahInput > stokTersedia) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Stok Tidak Cukup!',
                        text: `Jumlah yang Anda masukkan (${jumlahInput}) melebihi stok yang tersedia (${stokTersedia}).`,
                    });
                    $('#jumlahterjual').val(''); // <-- PERBAIKAN
                }
            }
        }
        
        $(document).ready(function () {
            $('#id_komponen').select2({
                theme: "bootstrap-5"
            });

            tampilkanStok();
            updateTotalHarga();

            $('#id_komponen, #jumlahterjual').on('change keyup', function () {
                tampilkanStok();
                updateTotalHarga();
            });
            
            $('#jumlahterjual').on('change keyup', function() { // <-- PERBAIKAN
                validateStock();
            }); 
            
            $('#id_komponen').on('change', function() {
                setTimeout(validateStock, 100);
            });

            $('#filter_kategori').on('change', function () {
                var selectedKategori = $(this).val();
                var komponenSelect = $('#id_komponen');
                komponenSelect.empty().append('<option selected disabled>Memuat...</option>').trigger('change');

                $.ajax({
                    url: '{{ route("komponen.filterByCategory") }}',
                    method: 'GET',
                    data: { kategori: selectedKategori },
                    success: function (response) {
                        komponenSelect.empty().append('<option value="" disabled selected>Pilih Komponen</option>');
                        $.each(response, function (key, komponen) {
                            var optionText = `${komponen.nama_komponen} — Stok: ${komponen.stok_terkini} — Rp${new Intl.NumberFormat('id-ID').format(komponen.harga)}`;
                            var newOption = new Option(optionText, komponen.id, false, false);
                            $(newOption).data('harga', komponen.harga);
                            $(newOption).data('stok', komponen.stok_terkini);
                            komponenSelect.append(newOption);
                        });
                        komponenSelect.trigger('change');
                    },
                    error: function (xhr) {
                        komponenSelect.empty().append('<option selected disabled>Gagal memuat</option>').trigger('change');
                    }
                });
            });
        });
    </script>
    <script src="{{ asset('assets/js/material-dashboard.min.js?v=3.0.0') }}"></script>
</body>
</html>