<?php

namespace App\Http\Controllers;

use App\Models\StockBersih;
use Illuminate\Http\Request;

class LaporanPengirimanLeafController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
          // Ambil hasil agregasi berdasarkan kombinasi unik
        $data = StockBersih::selectRaw('
                MAX(id) as id,
                no_ball,
                jenis_varietas_id,
                grade_id,
                satuan_id,
                SUM(qty) as total_qty,
                MAX(created_at) as created_at
            ')
            ->where('level', 'level 2')
            ->where('status', 'available')
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_ball', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%")
                        ->orWhereHas('master_varietas', function ($q2) use ($search) {
                            $q2->where('jenis_varietas', 'like', "%{$search}%")
                            ->orWhereHas('kelompok', function ($q3) use ($search) {
                                $q3->where('nama', 'like', "%{$search}%");
                            });
                        })
                        ->orWhereHas('grade', function ($q4) use ($search) {
                            $q4->where('kode_grade', 'like', "%{$search}%");
                        })
                        ->orWhereHas('satuan', function ($q5) use ($search) {
                            $q5->where('nama_satuan', 'like', "%{$search}%");
                        });
                });
            })
            ->groupBy('barcode', 'jenis_varietas_id', 'grade_id', 'satuan_id')
            ->orderByDesc('created_at')
            ->paginate(20);

        // Ambil kembali record lengkap berdasarkan ID
        $data->getCollection()->transform(function ($item) {
            $record = StockBersih::with(['master_varietas.kelompok', 'grade', 'satuan'])
                ->find($item->id);

            // Pastikan field agregat tetap ikut
            $record->total_qty = $item->total_qty;
            $record->created_at = $item->created_at;

            return $record;
        });

        return view('dashboard.stock.laporan-pengiriman.index', compact('data'));

    }

    public function penerimaan(Request $request)
    {
        $search = $request->get('search');

        $data = StockBersih::selectRaw('
                MAX(id) as id,
                no_ball,
                jenis_varietas_id,
                grade_id,
                satuan_id,
                barcode,
                SUM(qty) as total_qty,
                updated_at
            ')
            ->where('level', 'level 2')
            ->whereIn('status', ['received', 'used'])
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {
                    $q->where('no_ball', 'like', "%{$search}%")
                        ->orWhere('barcode', 'like', "%{$search}%")
                        ->orWhereHas('master_varietas', function ($q2) use ($search) {
                            $q2->where('jenis_varietas', 'like', "%{$search}%")
                            ->orWhereHas('kelompok', function ($q3) use ($search) {
                                $q3->where('nama', 'like', "%{$search}%");
                            });
                        })
                        ->orWhereHas('grade', function ($q4) use ($search) {
                            $q4->where('kode_grade', 'like', "%{$search}%");
                        })
                        ->orWhereHas('satuan', function ($q5) use ($search) {
                            $q5->where('nama_satuan', 'like', "%{$search}%");
                        });
                });
            })
            ->groupBy('barcode', 'jenis_varietas_id', 'grade_id', 'satuan_id', 'no_ball')
            ->where('qty','>',0)
            ->paginate(20)
            ->appends(['search' => $search]);

        // Ambil record lengkap berdasarkan ID
        $data->getCollection()->transform(function ($item) {
            $record = StockBersih::with(['master_varietas.kelompok', 'grade', 'satuan'])
                ->find($item->id);

            $record->total_qty = $item->total_qty;
            $record->created_at = $item->created_at;

            return $record;
        });

        return view('dashboard.stock.laporan-pengiriman.penerimaan', compact('data', 'search'));
    }
}
