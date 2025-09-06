<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Komponen;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    /**
     * Menampilkan form (tambah/edit) sekaligus tabel data.
     */
    public function form(Request $request, $id = null)
    {
        // Data dasar
        $komponen = Komponen::orderBy('nama_komponen')->get();
        $kategoriUnik = Komponen::select('kategori')->distinct()->pluck('kategori')->toArray();
        sort($kategoriUnik);

        // Logika Pencarian
        $search = $request->input('search');
        $query = Penjualan::with('komponen');

        if ($search) {
            $query->whereHas('komponen', function ($q) use ($search) {
                $q->where('nama_komponen', 'like', "%{$search}%");
            });
        }

        $penjualanList = $query->latest('tanggaltransaksi')->paginate(5);

        // Logika untuk mode edit
        $penjualanEdit = null;
        if ($id) {
            $penjualanEdit = Penjualan::findOrFail($id);
        }

        return view('admin.input_penjualan', compact(
            'komponen',
            'kategoriUnik',
            'penjualanList',
            'penjualanEdit',
            'search'
        ));
    }

    /**
     * Mengarahkan permintaan edit ke metode form utama.
     */
    public function edit(Request $request, $id)
    {
        return $this->form($request, $id);
    }

    /**
     * Memfilter komponen untuk dropdown (AJAX).
     */
    public function filterKomponenByCategory(Request $request)
    {
        $filterType = $request->input('kategori');
        Log::info("AJAX Request: Filtering for '{$filterType}'");

        $query = Komponen::query();
        $threshold = 10;

        switch ($filterType) {
            case 'stok_habis':
                $query->where('stok_terkini', '<', $threshold)->where('stok_terkini', '>', 0);
                break;
            case 'stok_aman':
                $query->where('stok_terkini', '>=', $threshold);
                break;
            case '':
                break;
            default:
                $query->where('kategori', $filterType);
                break;
        }

        $komponen = $query->orderBy('nama_komponen')->get();
        return response()->json($komponen);
    }

    /**
     * Menyimpan data penjualan baru.
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'tanggaltransaksi' => 'required|date',
            'id_komponen' => 'required|exists:komponen,id',
            'jumlahterjual' => 'required|integer|min:1',
            'totalharga' => 'required|numeric|min:0',
        ]);

        $komponen = Komponen::findOrFail($request->id_komponen);

        if ($komponen->stok_terkini < $request->jumlahterjual) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Stok tidak mencukupi! Stok terkini hanya ' . $komponen->stok_terkini . '.');
        }

        DB::transaction(function () use ($request, $komponen) {
            Penjualan::create($request->all());
            $komponen->stok_terkini -= $request->jumlahterjual;
            $komponen->save();
        });

        return redirect()->route('penjualan.form')
            ->with('success', 'Data penjualan berhasil disimpan dan stok diperbarui.');
    }

    /**
     * Memperbarui data penjualan.
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'tanggaltransaksi' => 'required|date',
            'id_komponen' => 'required|exists:komponen,id',
            'jumlahterjual' => 'required|integer|min:1',
            'totalharga' => 'required|numeric|min:0',
        ]);

        try {
            DB::transaction(function () use ($request, $id) {
                $penjualan = Penjualan::findOrFail($id);
                $komponenLama = Komponen::find($penjualan->id_komponen);
                $komponenBaru = Komponen::findOrFail($request->id_komponen);

                if ($komponenLama && $komponenLama->id == $komponenBaru->id) {
                    $stokTersedia = $komponenLama->stok_terkini + $penjualan->jumlahterjual;
                    if ($stokTersedia < $request->jumlahterjual) {
                        throw new \Exception('Stok tidak mencukupi! Stok tersedia hanya ' . $stokTersedia);
                    }
                    $komponenLama->stok_terkini = $stokTersedia - $request->jumlahterjual;
                    $komponenLama->save();
                } else {
                    if ($komponenLama) {
                        $komponenLama->stok_terkini += $penjualan->jumlahterjual;
                        $komponenLama->save();
                    }
                    if ($komponenBaru->stok_terkini < $request->jumlahterjual) {
                        throw new \Exception('Stok komponen baru tidak mencukupi!');
                    }
                    $komponenBaru->stok_terkini -= $request->jumlahterjual;
                    $komponenBaru->save();
                }
                $penjualan->update($request->all());
            });
        } catch (\Exception $e) {
            return redirect()->back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('penjualan.form')
            ->with('success', 'Data penjualan berhasil diperbarui.');
    }

    /**
     * Menghapus data dan mengembalikan stok.
     */
    public function destroy($id)
    {
        DB::transaction(function () use ($id) {
            $penjualan = Penjualan::findOrFail($id);
            $komponen = Komponen::find($penjualan->id_komponen);

            if ($komponen) {
                $komponen->stok_terkini += $penjualan->jumlahterjual;
                $komponen->save();
            }
            $penjualan->delete();
        });

        return redirect()->route('penjualan.form')
            ->with('success', 'Data penjualan berhasil dihapus dan stok telah dikembalikan.');
    }
}