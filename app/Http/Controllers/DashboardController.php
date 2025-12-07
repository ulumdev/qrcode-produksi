<?php

namespace App\Http\Controllers;

use App\Models\StockBersih;
use App\Models\StockMovement;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $months = collect(range(1, 12))->map(function ($m) {
            return Carbon::now()->startOfYear()->addMonths($m - 1)->format('M');
        });

        $leafMasuk = $this->getMonthlyData(
            StockMovement::select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(qty) as total'))
                ->where('movement_type','IN')
                ->where('source_type','kotor')
                ->groupBy('bulan')
        );

        $sortasi = $this->getMonthlyData(
                        StockBersih::select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(qty) as total'))
                        ->where('level', 'level 1')
                        ->where('status', 'pending')
                        ->groupBy('bulan')
                    );
        $sortasiBySatuan = StockBersih::select('satuan_id', DB::raw('SUM(qty) as total'))
                    ->where('level', 'level 1')
                    ->where('status', 'pending')
                    ->groupBy('satuan_id')
                    ->with('satuan:id,nama_satuan') // ganti 'nama' jika kolom satuan berbeda
                    ->get()
                    ->mapWithKeys(function ($row) {
                        return [$row->satuan->nama_satuan ?? 'Tanpa Satuan' => $row->total];
                    });

        $leafBersih = $this->getMonthlyData(
             StockBersih::select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(qty) as total'))
                        ->where('level','level 2')
                        ->where('status','pending')
                        ->groupBy('bulan')
        );

        $penerimaanProduksi = $this->getMonthlyData(
            StockMovement::select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(qty) as total'))
                ->where('note','Penerimaan bahan baku')
                ->where('movement_type','IN')
                ->groupBy('bulan')
        );

        $penggunaan = $this->getMonthlyData(
            StockMovement::select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(qty) as total'))
                ->where('movement_type','OUT')
                ->where('source_type','bersih')
                ->groupBy('bulan')
        );

        $pengembalian = $this->getMonthlyData(
            StockMovement::select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(qty) as total'))
                ->where('movement_type','RETURN')
                ->groupBy('bulan')
        );

        $outputProduksi = $this->getMonthlyData(
            StockMovement::select(DB::raw('MONTH(created_at) as bulan'), DB::raw('SUM(qty) as total'))
                ->where('movement_type','OUTPUT')
                ->groupBy('bulan')
        );

        return view('dashboard', compact(
            'months','leafMasuk','leafBersih',
            'penerimaanProduksi','penggunaan',
            'pengembalian','outputProduksi','sortasi',
            'sortasiBySatuan'
        ));

    }

   private function getMonthlyData($query)
    {
        $raw = $query->pluck('total','bulan')->toArray();

        $result = [];
        for ($i = 1; $i <= 12; $i++) {
            $result[$i] = isset($raw[$i]) ? (float)$raw[$i] : 0;
        }
        return collect(array_values($result)); // <-- balikin Collection
    }

}
