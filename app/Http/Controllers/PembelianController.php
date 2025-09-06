<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\Komponen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log; // Optional: for debugging

class PembelianController extends Controller
{
    /**
     * Display the purchase input form and a list of purchases.
     */
    public function inputPembelian(Request $request, $id = null)
    {
        $search = $request->input('search');

        // Query to get paginated purchases with search functionality
        $pembelians = Pembelian::with('komponen')
            ->when($search, function ($query, $search) {
                return $query->whereHas('komponen', function ($q) use ($search) {
                    $q->where('nama_komponen', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(4);

        $komponen = Komponen::orderBy('nama_komponen', 'asc')->get();
        $kategoriUnik = Komponen::select('kategori')->distinct()->pluck('kategori');

        // Check if an ID is passed for editing
        $editPembelian = $id ? Pembelian::findOrFail($id) : null;

        return view('admin.input_pembelian', compact('komponen', 'pembelians', 'kategoriUnik', 'editPembelian', 'search'));
    }

    /**
     * Handle AJAX request to filter components by category or stock.
     */
    public function filterKomponenByCategory(Request $request)
    {
        $filterValue = $request->input('kategori');

        $query = Komponen::query();

        // Determine if the filter is for stock or category
        if ($filterValue === 'stok_habis') {
            $query->where('stok_terkini', '<=', 10); // Example threshold for low stock
        } elseif ($filterValue === 'stok_aman') {
            $query->where('stok_terkini', '>', 10);
        } elseif ($filterValue) {
            $query->where('kategori', $filterValue);
        }

        $komponen = $query->orderBy('nama_komponen', 'asc')->get();

        return response()->json($komponen);
    }

    /**
     * Store a new purchase record in the database.
     */
    public function store(Request $request)
    {
        try {
            $request->validate([
                'tanggal_pembelian' => 'required|date',
                'id_komponen' => 'required|exists:komponen,id',
                'jumlah_dibeli' => 'required|integer|min:1',
                'harga_per_unit' => 'required|numeric|min:1',
            ]);

            Pembelian::create($request->all());

            // Update component stock
            $komponen = Komponen::findOrFail($request->id_komponen);
            $komponen->stok_terkini += $request->jumlah_dibeli;
            $komponen->save();

            return redirect()->route('pembelian.input')->with('success', 'Data pembelian berhasil disimpan.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Update an existing purchase record.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'tanggal_pembelian' => 'required|date',
            'id_komponen' => 'required|exists:komponen,id',
            'jumlah_dibeli' => 'required|integer|min:1',
            'harga_per_unit' => 'required|numeric|min:1',
        ]);

        try {
            // Find the original purchase record
            $pembelian = Pembelian::findOrFail($id);
            
            // Store original values before they are updated
            $originalKomponenId = $pembelian->id_komponen;
            $originalJumlah = $pembelian->jumlah_dibeli;

            // Get new values from the request
            $newKomponenId = $request->id_komponen;
            $newJumlah = $request->jumlah_dibeli;

            // Scenario 1: The component itself was changed
            if ($originalKomponenId != $newKomponenId) {
                // Step 1: Revert the stock for the OLD component
                $oldKomponen = Komponen::findOrFail($originalKomponenId);
                $oldKomponen->stok_terkini -= $originalJumlah;
                $oldKomponen->save();

                // Step 2: Add the new stock to the NEW component
                $newKomponen = Komponen::findOrFail($newKomponenId);
                $newKomponen->stok_terkini += $newJumlah;
                $newKomponen->save();
            } 
            // Scenario 2: The component is the same, but the quantity might have changed
            else {
                $komponen = Komponen::findOrFail($originalKomponenId);
                // Calculate the difference between the new and old quantity
                $selisih = $newJumlah - $originalJumlah;
                // Adjust the stock by that difference
                $komponen->stok_terkini += $selisih;
                $komponen->save();
            }

            // After adjusting stock, update the purchase record with the new data
            $pembelian->update($request->all());

            return redirect()->route('pembelian.input')->with('success', 'Data pembelian berhasil diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat memperbarui data: ' . $e->getMessage())->withInput();
        }
    }
    
    /**
     * Remove a purchase record from the database.
     */
    public function destroy($id)
    {
        try {
            $pembelian = Pembelian::findOrFail($id);
            $komponen = Komponen::findOrFail($pembelian->id_komponen);

            // Ensure stock does not go negative after deletion
            if ($komponen->stok_terkini < $pembelian->jumlah_dibeli) {
                return redirect()->back()->with('error', 'Gagal menghapus! Stok komponen tidak mencukupi.');
            }

            // Reduce stock based on the deleted purchase amount
            $komponen->stok_terkini -= $pembelian->jumlah_dibeli;
            $komponen->save();

            // Delete the purchase record
            $pembelian->delete();

            return redirect()->route('pembelian.input')->with('success', 'Data pembelian berhasil dihapus dan stok telah diperbarui.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }
}