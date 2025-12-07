<?php

namespace App\Http\Controllers;

use App\Models\Master\JenisVarietas;
use App\Models\Master\Kelompok;
use App\Models\StockBersih;
use App\Models\StockKotor;
use App\Models\StockMovement;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function kotor(Request $request)
    {
        $selectedVarietas = $request->varietas_id;
        $kelompokId = $request->kelompok_id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;

        $varietasList = JenisVarietas::all();
        $kelompokList = Kelompok::all();

        $data = StockKotor::with(['master_varietas', 'satuan'])
            ->when($selectedVarietas, fn($q) => $q->where('jenis_varietas_id', $selectedVarietas))
            ->when($startDate, fn($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn($q) => $q->whereDate('created_at', '<=', $endDate))
            ->when($kelompokId, function ($q) use ($kelompokId) {
                $q->whereHas('master_varietas.kelompok', fn($query) => $query->where('id', $kelompokId));
            })
            ->orderBy('created_at', 'desc')
            ->get();

        return view('dashboard.laporan.kotor', compact('data', 'varietasList','kelompokList'));
    }

    public function sortir(Request $request)
    {
        $selectedVarietas = $request->varietas_id;
        $startDate = $request->start_date;
        $kelompokId = $request->kelompok_id;
        $endDate = $request->end_date;

        $varietasList = JenisVarietas::all();
        $kelompokList = Kelompok::all();
        $data = StockBersih::with(['master_varietas.kelompok', 'grade', 'satuan'])
                ->where('level', 'level 2')
                ->whereIn('status', ['available','received','used'])
                ->when($selectedVarietas, fn($q) =>
                    $q->where('jenis_varietas_id', $selectedVarietas)
                )
                ->when($startDate, fn($q) =>
                    $q->whereDate('created_at', '>=', $startDate)
                )
                ->when($endDate, fn($q) =>
                    $q->whereDate('created_at', '<=', $endDate)
                )
                ->when($kelompokId, fn($q) =>
                    $q->whereHas('master_varietas.kelompok', fn($sub) =>
                        $sub->where('id', $kelompokId)
                    )
                )
                ->orderBy('created_at', 'desc')
                ->get();
        return view('dashboard.laporan.sortir', compact('data','varietasList','kelompokList'));
    }

    public function sortasi(Request $request)
    {
        $selectedVarietas = $request->varietas_id;
        $startDate = $request->start_date;
        $kelompokId = $request->kelompok_id;
        $endDate = $request->end_date;

        $varietasList = JenisVarietas::all();
        $kelompokList = Kelompok::all();
        $data = StockBersih::with(['master_varietas.kelompok', 'grade', 'satuan'])
                ->where('level', 'level 1')
                ->where('status', 'pending')
                ->when($selectedVarietas, fn($q) =>
                    $q->where('jenis_varietas_id', $selectedVarietas)
                )
                ->when($startDate, fn($q) =>
                    $q->whereDate('created_at', '>=', $startDate)
                )
                ->when($endDate, fn($q) =>
                    $q->whereDate('created_at', '<=', $endDate)
                )
                ->when($kelompokId, fn($q) =>
                    $q->whereHas('master_varietas.kelompok', fn($sub) =>
                        $sub->where('id', $kelompokId)
                    )
                )
                ->get();

        return view('dashboard.laporan.sortasi', compact('data','varietasList','kelompokList'));
    }

    public function penerimaan(Request $request)
    {
        $selectedVarietas = $request->varietas_id;
        $startDate = $request->start_date;
        $kelompokId = $request->kelompok_id;
        $endDate = $request->end_date;

        $varietasList = JenisVarietas::all();
        $kelompokList = Kelompok::all();

        $data = StockMovement::with([
                    'source' => function (MorphTo $morphTo) {
                        $morphTo->morphWith([
                            StockBersih::class => ['master_varietas.kelompok'],
                        ]);
                    },
                ])
                ->where('source_type', 'bersih')
                ->where('movement_type', 'IN')
                ->when($startDate, fn($q) => $q->whereDate('created_at', '>=', $startDate))
                ->when($endDate, fn($q) => $q->whereDate('created_at', '<=', $endDate))
                ->when($selectedVarietas || $kelompokId, function ($q) use ($selectedVarietas, $kelompokId) {
                    $q->whereHasMorph('source', [StockBersih::class], function ($query) use ($selectedVarietas, $kelompokId) {
                        $query->when($selectedVarietas, fn($sub) =>
                            $sub->where('jenis_varietas_id', $selectedVarietas)
                        );
                        $query->when($kelompokId, fn($sub) =>
                            $sub->whereHas('master_varietas.kelompok', fn($k) =>
                                $k->where('id', $kelompokId)
                            )
                        );
                    });
                })
                ->orderByDesc('created_at')
                ->get();


        return view('dashboard.laporan.penerimaan', compact('data','varietasList','kelompokList'));
    }

    public function penggunaan(Request $request)
    {
        $selectedVarietas = $request->varietas_id;
        $startDate = $request->start_date;
        $kelompokId = $request->kelompok_id;
        $endDate = $request->end_date;

        $varietasList = JenisVarietas::all();
        $kelompokList = Kelompok::all();

        $data = StockMovement::with([
                'source' => function (MorphTo $morphTo) {
                    $morphTo->morphWith([
                        StockBersih::class => ['master_varietas.kelompok'],
                    ]);
                },
            ])
            ->where('source_type', 'bersih')
            ->where('movement_type', 'OUT')
            ->when($startDate, fn($q) => $q->whereDate('created_at', '>=', $startDate))
            ->when($endDate, fn($q) => $q->whereDate('created_at', '<=', $endDate))
            ->when($selectedVarietas || $kelompokId, function ($q) use ($selectedVarietas, $kelompokId) {
                $q->whereHasMorph('source', [StockBersih::class], function ($query) use ($selectedVarietas, $kelompokId) {
                    $query->when($selectedVarietas, fn($sub) =>
                        $sub->where('jenis_varietas_id', $selectedVarietas)
                    );
                    $query->when($kelompokId, fn($sub) =>
                        $sub->whereHas('master_varietas.kelompok', fn($k) =>
                            $k->where('id', $kelompokId)
                        )
                    );
                });
            })
            ->orderByDesc('created_at')
            ->get();

        return view('dashboard.laporan.penggunaan', compact('data','varietasList','kelompokList'));
    }

    public function pengembalian(Request $request)
    {
        $selectedVarietas = $request->varietas_id;
        $startDate = $request->start_date;
        $kelompokId = $request->kelompok_id;
        $endDate = $request->end_date;

        $varietasList = JenisVarietas::all();
        $kelompokList = Kelompok::all();
        $data = StockMovement::with([
            'source' => function (MorphTo $morphTo) {
                $morphTo->morphWith([
                    StockBersih::class => ['master_varietas.kelompok'],
                ]);
            },
        ])
        ->whereIn('source_type', ['bersih'])
        ->whereIn('movement_type', ['RETURN_OUT', 'RETURN_IN'])
        ->when($startDate, fn($q) => $q->whereDate('created_at', '>=', $startDate))
        ->when($endDate, fn($q) => $q->whereDate('created_at', '<=', $endDate))
        ->when($selectedVarietas || $kelompokId, function ($q) use ($selectedVarietas, $kelompokId) {
            $q->whereHasMorph('source', [StockBersih::class], function ($query) use ($selectedVarietas, $kelompokId) {
                $query->when($selectedVarietas, fn($sub) =>
                    $sub->where('jenis_varietas_id', $selectedVarietas)
                );
                $query->when($kelompokId, fn($sub) =>
                    $sub->whereHas('master_varietas.kelompok', fn($k) =>
                        $k->where('id', $kelompokId)
                    )
                );
            });
        })
        ->orderByDesc('created_at')
        ->get()
        ->groupBy('no_ball')
        ->map(function ($items) {
            $first = $items->first();
            return [
                'no_ball' => $first->no_ball,
                'created_at' => $first->created_at,
                'total_qty' => $items->sum('qty'),
                'jenis_varietas' => optional($first->source?->master_varietas)->jenis_varietas ?? '-',
                'movements' => $items, // semua detail per no_ball
            ];
        })
        ->values(); // reset index agar berupa array numerik
        return view('dashboard.laporan.pengembalian', compact('data','varietasList','kelompokList'));
    }

    // Download PDF generic
    public function downloadPdf(Request $request, $jenis)
    {
        $views = [
            'kotor'        => 'dashboard.laporan.kotor-pdf',
            'sortir'       => 'dashboard.laporan.sortir-pdf',
            'bersih'       => 'dashboard.laporan.bersih-pdf',
            'penerimaan'   => 'dashboard.laporan.penerimaan-pdf',
            'penggunaan'   => 'dashboard.laporan.penggunaan-pdf',
            'pengembalian' => 'dashboard.laporan.pengembalian-pdf',
        ];

        if (!isset($views[$jenis])) {
            abort(404);
        }
        $selectedVarietas = $request->varietas_id;
        $kelompokId = $request->kelompok_id;
        $startDate = $request->start_date;
        $endDate = $request->end_date;
        // Siapkan data sesuai jenis laporan + filter jika ada
        switch ($jenis) {
            case 'kotor':
                $data = StockKotor::with(['master_varietas', 'satuan'])
                    ->when($request->varietas_id, fn($q) => $q->where('jenis_varietas_id', $request->varietas_id))
                    ->when($request->start_date, fn($q) => $q->whereDate('created_at', '>=', $request->start_date))
                    ->when($request->end_date, fn($q) => $q->whereDate('created_at', '<=', $request->end_date))
                    ->when($kelompokId, function ($q) use ($kelompokId) {
                        $q->whereHas('master_varietas.kelompok', fn($query) => $query->where('id', $kelompokId));
                    })
                    ->orderBy('created_at', 'desc')
                    ->get();
                break;

            case 'sortir':
               $data = StockBersih::with(['master_varietas.kelompok', 'grade', 'satuan'])
                        ->where('level', 'level 1')
                        ->where('status', 'pending')
                        ->when($selectedVarietas, fn($q) =>
                            $q->where('jenis_varietas_id', $selectedVarietas)
                        )
                        ->when($startDate, fn($q) =>
                            $q->whereDate('created_at', '>=', $startDate)
                        )
                        ->when($endDate, fn($q) =>
                            $q->whereDate('created_at', '<=', $endDate)
                        )
                        ->when($kelompokId, fn($q) =>
                            $q->whereHas('master_varietas.kelompok', fn($sub) =>
                                $sub->where('id', $kelompokId)
                            )
                        )
                        // 🔥 Tambahkan ORDER BY
                        ->join('master_jenis_varietas', 'master_jenis_varietas.id', '=', 'stock_bersih.jenis_varietas_id')
                        ->join('master_kelompok_varietas', 'master_kelompok_varietas.id', '=', 'master_jenis_varietas.kelompok_id')
                        ->orderBy('master_kelompok_varietas.nama')
                        ->orderBy('grade_id')        // optional
                        ->orderBy('created_at')      // optional
                        ->select('stock_bersih.*')   // wajib untuk menghindari konflik kolom
                        ->get();
                break;
            case 'bersih':
                $data = StockBersih::with(['master_varietas.kelompok', 'grade', 'satuan'])
                    ->where('level', 'level 2')
                    ->where('status', 'available')
                    ->when($selectedVarietas, fn($q) =>
                        $q->where('jenis_varietas_id', $selectedVarietas)
                    )
                    ->when($startDate, fn($q) =>
                        $q->whereDate('created_at', '>=', $startDate)
                    )
                    ->when($endDate, fn($q) =>
                        $q->whereDate('created_at', '<=', $endDate)
                    )
                    ->when($kelompokId, fn($q) =>
                        $q->whereHas('master_varietas.kelompok', fn($sub) =>
                            $sub->where('id', $kelompokId)
                        )
                    )
                    ->orderBy('created_at', 'desc')
                    ->get();
                break;

            case 'penerimaan':
               $data = StockMovement::with('source','source.master_varietas')
                    ->where('source_type', 'bersih')
                    ->where('movement_type', 'IN')
                    ->when($request->start_date, fn($q) => $q->whereDate('created_at', '>=', $request->start_date))
                    ->when($request->end_date, fn($q) => $q->whereDate('created_at', '<=', $request->end_date))
                    ->when($selectedVarietas || $kelompokId, function ($q) use ($selectedVarietas, $kelompokId) {
                            $q->whereHasMorph('source', [StockBersih::class], function ($query) use ($selectedVarietas, $kelompokId) {
                                $query->when($selectedVarietas, fn($sub) =>
                                    $sub->where('jenis_varietas_id', $selectedVarietas)
                                );
                                $query->when($kelompokId, fn($sub) =>
                                    $sub->whereHas('master_varietas.kelompok', fn($k) =>
                                        $k->where('id', $kelompokId)
                                    )
                                );
                            });
                        })
                    ->orderByDesc('created_at')
                    ->get();
                break;

            case 'penggunaan':
                $data = StockMovement::with('source','source.master_varietas')
                    ->where('source_type', 'bersih')
                    ->where('movement_type', 'OUT')
                    ->orderByDesc('created_at')
                    ->when($request->start_date, fn($q) => $q->whereDate('created_at', '>=', $request->start_date))
                    ->when($request->end_date, fn($q) => $q->whereDate('created_at', '<=', $request->end_date))
                    ->when($selectedVarietas || $kelompokId, function ($q) use ($selectedVarietas, $kelompokId) {
                        $q->whereHasMorph('source', [StockBersih::class], function ($query) use ($selectedVarietas, $kelompokId) {
                            $query->when($selectedVarietas, fn($sub) =>
                                $sub->where('jenis_varietas_id', $selectedVarietas)
                            );
                            $query->when($kelompokId, fn($sub) =>
                                $sub->whereHas('master_varietas.kelompok', fn($k) =>
                                    $k->where('id', $kelompokId)
                                )
                            );
                        });
                    })
                    ->get();
                break;

            case 'pengembalian':
               $data = StockMovement::with('source','source.master_varietas')
                    ->where('source_type', 'bersih')
                    ->whereIn('movement_type', ['RETURN_OUT', 'RETURN_IN'])
                    ->when($request->start_date, fn($q) => $q->whereDate('created_at', '>=', $request->start_date))
                    ->when($request->end_date, fn($q) => $q->whereDate('created_at', '<=', $request->end_date))
                    ->when($selectedVarietas || $kelompokId, function ($q) use ($selectedVarietas, $kelompokId) {
                            $q->whereHasMorph('source', [StockBersih::class], function ($query) use ($selectedVarietas, $kelompokId) {
                                $query->when($selectedVarietas, fn($sub) =>
                                    $sub->where('jenis_varietas_id', $selectedVarietas)
                                );
                                $query->when($kelompokId, fn($sub) =>
                                    $sub->whereHas('master_varietas.kelompok', fn($k) =>
                                        $k->where('id', $kelompokId)
                                    )
                                );
                            });
                        })
                    ->orderByDesc('created_at')
                    ->get();
                break;
        }

        $startDate = $request->start_date;
        $endDate = $request->end_date;
        // Render PDF
        $pdf = Pdf::loadView($views[$jenis], ['data' => $data, 'startDate' => $startDate, 'endDate' => $endDate])
            ->setPaper('a4', 'landscape');
        if ($jenis === 'sortir') {
            // return view('dashboard.laporan.sortir-pdf',['data' => $data, 'startDate' => $startDate, 'endDate' => $endDate]);
            return $pdf->download("laporan-{$jenis}.pdf");
        }
        return $pdf->download("laporan-{$jenis}.pdf");
    }
}
