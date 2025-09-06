<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Pembelian;
use App\Models\Komponen;
use App\Models\Apriori;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan penjualan.
     */
    public function laporanPenjualan()
    {
        $penjualan = Penjualan::with('komponen')->latest('tanggaltransaksi')->paginate(15); // Paginate untuk data banyak
        
        return view('laporan.penjualan', [
            'data_penjualan' => $penjualan,
            'pageTitle' => 'Laporan Penjualan' 
        ]);
    }

    /**
     * Menampilkan laporan pembelian.
     */
    public function laporanPembelian()
    {
        $pembelian = Pembelian::with('komponen')->latest('tanggal_pembelian')->paginate(15);
        
        return view('laporan.pembelian', [
            'data_pembelian' => $pembelian,
            'pageTitle' => 'Laporan Pembelian'
        ]);
    }

    /**
     * Menampilkan laporan komponen.
     */
    public function laporanKomponen()
    {
        $komponen = Komponen::orderBy('nama_komponen')->paginate(15);
        
        return view('laporan.komponen', [
            'data_komponen' => $komponen,
            'pageTitle' => 'Laporan Stok Komponen'
        ]);
    }

    /**
     * Menampilkan laporan hasil Apriori.
     */
    public function laporanApriori()
    {
        $apriori = Apriori::orderBy('periode', 'desc')->paginate(15);

        return view('laporan.apriori', [
            'data_apriori' => $apriori,
            'pageTitle' => 'Laporan Hasil Apriori'
        ]);
    }
}