<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penjualan;
use App\Models\Apriori;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class AprioriController extends Controller
{
    public function index()
    {
        $aprioriResults = Apriori::orderBy('created_at', 'desc')->get();
        return view('admin.input_rekomendasi', compact('aprioriResults'));
    }
    
    public function clearData()
    {
        try {
            Apriori::truncate();
            return redirect()->route('apriori.index')->with('success', 'Semua data Apriori berhasil dihapus.');
        } catch (\Exception $e) {
            Log::error('Gagal menghapus data Apriori: ' . $e->getMessage());
            return redirect()->route('apriori.index')->with('error', 'Gagal menghapus data Apriori.');
        }
    }

    public function store(Request $request)
    {
        $request->validate([
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'min_support' => 'required|numeric|min:0.01|max:1',
        ]);

        $startDate = Carbon::parse($request->input('start_date'));
        $endDate = Carbon::parse($request->input('end_date'));
        $minSupport = (float) $request->input('min_support');

        $penjualan = Penjualan::with('komponen')
            ->whereBetween('tanggaltransaksi', [$startDate, $endDate])
            ->get();

        if ($penjualan->isEmpty()) {
            return redirect()->route('apriori.index')
                ->with('error', 'Tidak ada data penjualan ditemukan dalam periode tersebut.');
        }
        
        $baskets = $penjualan->groupBy('idtransaksi')->map(function ($items) {
            return $items->pluck('komponen.nama_komponen')->unique()->values()->all();
        })->values()->all();
        
        $totalTransactions = count($baskets);

        if (empty($baskets)) {
             return redirect()->route('apriori.index')
                ->with('error', 'Tidak ada data item yang valid untuk dianalisis.');
        }

        $frequentItemsets = $this->runApriori($baskets, $minSupport);

        // [PERBAIKAN] Logika notifikasi jika tidak ada hasil
        if (empty($frequentItemsets)) {
            $itemCounts = [];
            foreach ($baskets as $basket) {
                foreach ($basket as $item) {
                    $itemCounts[$item] = ($itemCounts[$item] ?? 0) + 1;
                }
            }
            
            $maxCount = !empty($itemCounts) ? max($itemCounts) : 0;
            $suggestedSupport = $totalTransactions > 0 ? floor(($maxCount / $totalTransactions) * 100) / 100 : 0.1;

            $errorMessage = "Tidak ada itemset yang memenuhi minimum support " . ($minSupport * 100) . "%. Data penjualan dalam periode ini tidak cukup banyak.";
            $suggestionMessage = "Saran: Coba gunakan nilai support yang lebih rendah, misalnya " . ($suggestedSupport * 100) . "% (". $suggestedSupport .") atau kurang untuk mendapatkan hasil.";

            return redirect()->route('apriori.index')
                ->with('error', $errorMessage)
                ->with('suggestion', $suggestionMessage);
        }

        $periode = $startDate->format('Y-m-d') . '_' . $endDate->format('Y-m-d');
        $storedCount = 0;

        // Hapus data lama sebelum memasukkan yang baru
        Apriori::truncate();

        foreach ($frequentItemsets as $itemset => $support) {
            $decodedItemset = json_decode($itemset);
            Apriori::create([
                'itemset' => $decodedItemset,
                'support' => $support,
                'periode' => $periode,
            ]);
            $storedCount++;
        }

        return redirect()->route('apriori.index')
            ->with('success', 'Analisis selesai! ' . $storedCount . ' itemset berhasil disimpan.');
    }

    private function runApriori(array $transactions, float $minSupport)
    {
        $itemCounts = [];
        $totalTransactions = count($transactions);

        if ($totalTransactions === 0) return [];

        // C1 - Hitung frekuensi item tunggal
        foreach ($transactions as $basket) {
            foreach ($basket as $item) {
                $itemCounts[$item] = ($itemCounts[$item] ?? 0) + 1;
            }
        }

        $frequentItemsets = [];
        $currentFrequentItems = [];
        foreach ($itemCounts as $item => $count) {
            $support = $count / $totalTransactions;
            if ($support >= $minSupport) {
                $frequentItemsets[json_encode([$item])] = $support;
                $currentFrequentItems[] = [$item];
            }
        }

        $k = 2;
        while (!empty($currentFrequentItems)) {
            $candidateItemsets = $this->generateCandidates($currentFrequentItems, $k);
            $candidateCounts = [];
            foreach ($transactions as $basket) {
                foreach ($candidateItemsets as $candidate) {
                    if (count(array_intersect($candidate, $basket)) === $k) {
                        $candidateKey = json_encode($candidate);
                        $candidateCounts[$candidateKey] = ($candidateCounts[$candidateKey] ?? 0) + 1;
                    }
                }
            }

            $newFrequentItems = [];
            foreach ($candidateCounts as $itemsetKey => $count) {
                $support = $count / $totalTransactions;
                if ($support >= $minSupport) {
                    $frequentItemsets[$itemsetKey] = $support;
                    $newFrequentItems[] = json_decode($itemsetKey);
                }
            }

            $currentFrequentItems = $newFrequentItems;
            $k++;
        }

        return $frequentItemsets;
    }

    private function generateCandidates(array $frequentItems, int $k)
    {
        $candidates = [];
        $numFrequent = count($frequentItems);

        for ($i = 0; $i < $numFrequent; $i++) {
            for ($j = $i + 1; $j < $numFrequent; $j++) {
                $itemset1 = $frequentItems[$i];
                $itemset2 = $frequentItems[$j];
                sort($itemset1);
                sort($itemset2);

                $prefix1 = array_slice($itemset1, 0, $k - 2);
                $prefix2 = array_slice($itemset2, 0, $k - 2);

                if ($prefix1 === $prefix2) {
                    $candidate = array_unique(array_merge($itemset1, $itemset2));
                    if (count($candidate) === $k) {
                        sort($candidate);
                        $candidates[] = $candidate;
                    }
                }
            }
        }

        return $candidates;
    }
}