<?php

namespace App\Http\Controllers;

use App\Models\Master\JenisVarietas;
use App\Models\Master\Kelompok;
use App\Models\StockBersih;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf as FacadePdf;
use Barryvdh\DomPDF\PDF;
use Illuminate\Http\Request;

class LaporanMovementController extends Controller
{
     public function index(Request $request)
    {
        $varietasList = JenisVarietas::all();
        $kelompokList = Kelompok::all();
        $selectedVarietas = $request->varietas_id;
        $startDate = $request->start_date;
        $kelompokId = $request->kelompok_id;
        $endDate = $request->end_date;

        $data = $this->getStockData($request);


        return view('dashboard.laporan.movement', compact('data', 'varietasList', 'kelompokId', 'selectedVarietas', 'startDate', 'endDate','kelompokList'));
    }

    public function downloadPDF(Request $request)
    {
        $data = $this->getStockData($request);
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        $selectedVarietas = $request->varietas_id;
        $pdf = FacadePdf::loadView('dashboard.laporan.movement-pdf', compact('data', 'startDate', 'endDate'));

        return $pdf->download('laporan-stock-' . date('Y-m-d') . '.pdf');
    }

    private function getStockData(Request $request)
    {
        // Query untuk mendapatkan stock bersih yang dikelompokkan berdasarkan varietas dan grade
        $query = StockBersih::with([
                'master_varietas',
                'grade',
                'movements' => function($q) use ($request) {
                    if ($request->start_date && $request->end_date) {
                        $q->whereBetween('stock_movements.created_at', [
                            $request->start_date . ' 00:00:00',
                            $request->end_date . ' 23:59:59'
                        ]);
                    }
                }
            ])
            ->selectRaw('
                stock_bersih.no_ball,
                stock_bersih.id,
                stock_bersih.jenis_varietas_id,
                stock_bersih.varietas,
                stock_bersih.grade_id,
                master_jenis_varietas.kelompok_id,
                SUM(stock_bersih.qty) as total_stock
            ')
            ->join('master_jenis_varietas', 'master_jenis_varietas.id', '=', 'stock_bersih.jenis_varietas_id')
            ->groupBy(
                'stock_bersih.no_ball',
            );

        // Filter kelompok
        if ($request->kelompok_id) {
            $query->where('master_jenis_varietas.kelompok_id', $request->kelompok_id);
        }
        // Filter varietas
        if ($request->varietas_id) {
            $query->where('jenis_varietas_id', $request->varietas_id);
        }

        // Filter tanggal untuk stock bersih
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('stock_bersih.created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $stockData = $query->get();
        // Hitung movement untuk setiap group
        foreach ($stockData as $stock) {
            $movements = $this->getMovementSummary($stock, $request);
            $stock->no_ball = $stock->no_ball;
            $stock->total =  $stock->total_stock + $movements['out'];
            $stock->in = $movements['in'];
            $stock->out = $movements['out'];
            $stock->susut = $movements['susut'];
            $stock->return_in = $movements['return_in'];
            $stock->return_out = $movements['return_out'];
            $stock->sisa_stock = ($stock->total - $movements['out']) + ($movements['return_in'] - $movements['return_out']);
        }

        return $stockData;
    }

    private function getMovementSummary($stock, Request $request)
    {
        // Dapatkan semua stock bersih dalam group yang sama
        $stockBersihIds = StockBersih::where('jenis_varietas_id', $stock->jenis_varietas_id)
            ->where('varietas', $stock->varietas)
            ->where('grade_id', $stock->grade_id);

        // Filter tanggal untuk mendapatkan ID yang relevan
        if ($request->start_date && $request->end_date) {
            $stockBersihIds->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $stockBersihIds = $stockBersihIds->pluck('id');

        // Query movements berdasarkan kumpulan ID
        $query = StockMovement::whereIn('source_type', ['bersih','kotor'])
            ->where('note','!=','Input manual stok kotor baru')
            ->whereIn('source_id', $stockBersihIds);

        // Filter tanggal untuk movements
        if ($request->start_date && $request->end_date) {
            $query->whereBetween('created_at', [
                $request->start_date . ' 00:00:00',
                $request->end_date . ' 23:59:59'
            ]);
        }

        $movements = $query->get();

        return [
            'in' => $movements->where('movement_type', 'IN')->sum('qty'),
            'out' => $movements->where('movement_type', 'OUT')->sum('qty'),
            'susut' => $movements->where('movement_type', '')->sum('qty'),
            'return_in' => $movements->where('movement_type', 'RETURN_IN')->sum('qty'),
            'return_out' => $movements->where('movement_type', 'RETURN_OUT')->sum('qty'),
        ];
    }
}
