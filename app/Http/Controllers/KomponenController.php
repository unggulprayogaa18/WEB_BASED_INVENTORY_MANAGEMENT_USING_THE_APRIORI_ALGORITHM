<?php

namespace App\Http\Controllers;

use App\Models\Komponen;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class KomponenController extends Controller
{
    /**
     * Menampilkan daftar komponen, form input baru, pencarian, dan filter.
     */
    public function index(Request $request)
    {
        $query = Komponen::query();
        
        // 1. Filter berdasarkan status stok
        $filter_stok = $request->input('filter_stok');
        $threshold = 10; // Angka untuk "stok mau habis"

        if ($filter_stok === 'stok_aman') {
            $query->where('stok_terkini', '>=', $threshold);
        } elseif ($filter_stok === 'stok_habis') {
            $query->where('stok_terkini', '<', $threshold)->where('stok_terkini', '>', 0);
        } elseif ($filter_stok === 'stok_kosong') {
            $query->where('stok_terkini', '=', 0);
        }

        // 2. Filter berdasarkan pencarian nama atau kategori
        $search = $request->input('search');
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama_komponen', 'like', "%{$search}%")
                  ->orWhere('kategori', 'like', "%{$search}%");
            });
        }

        $komponens = $query->latest()->paginate(10);

        // Kirim view tanpa $editKomponen, karena ini halaman untuk input baru & daftar
        return view('admin.input_komponen', compact(
            'komponens', 
            'search',
            'filter_stok'
        ));
    }

    /**
     * Menampilkan form untuk mengedit komponen yang sudah ada.
     * Ini adalah method baru untuk menangani logic edit.
     */
    public function edit($id)
    {
        // 1. Ambil data komponen yang mau diedit
        $editKomponen = Komponen::findOrFail($id);

        // 2. Ambil semua data komponen untuk ditampilkan di tabel
        $komponens = Komponen::latest()->paginate(10);
        
        $search = null;
        $filter_stok = null;

        // 3. Kirim semua data yang dibutuhkan ke view yang sama
        return view('admin.input_komponen', compact(
            'editKomponen', // Data yang akan diisi ke form
            'komponens',    // Data untuk tabel di bawah
            'search',
            'filter_stok'
        ));
    }

    /**
     * Menyimpan komponen baru.
     */
    public function store(Request $request)
    {
        $request->validate([
            'nama_komponen' => 'required|string|max:255|unique:komponen,nama_komponen',
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok_terkini' => 'required|integer|min:0',
        ]);

        Komponen::create($request->all());

        return redirect()->route('komponen.index')->with('success', 'Komponen berhasil ditambahkan.');
    }

    /**
     * Memperbarui komponen yang sudah ada.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'nama_komponen' => [
                'required',
                'string',
                'max:255',
                Rule::unique('komponen')->ignore($id),
            ],
            'kategori' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok_terkini' => 'required|integer|min:0',
        ]);

        $komponen = Komponen::findOrFail($id);
        $komponen->update($request->all());

        return redirect()->route('komponen.index')->with('success', 'Komponen berhasil diperbarui.');
    }

    /**
     * Menghapus komponen.
     */
    public function destroy($id)
    {
        $komponen = Komponen::withCount(['pembelians', 'penjualans'])->findOrFail($id);

        // Mencegah penghapusan jika komponen sudah pernah ada dalam transaksi
        if ($komponen->pembelians_count > 0 || $komponen->penjualans_count > 0) {
            return redirect()->route('komponen.index')
                ->with('error', 'Gagal menghapus! Komponen ini memiliki riwayat transaksi.');
        }

        $komponen->delete();

        return redirect()->route('komponen.index')->with('success', 'Komponen berhasil dihapus.');
    }
}