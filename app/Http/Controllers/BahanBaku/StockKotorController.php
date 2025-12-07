<?php

namespace App\Http\Controllers\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\Master\JenisVarietas;
use App\Models\Master\MasterGrade;
use App\Models\StockBersih;
use App\Models\StockKotor;
use App\Models\StockMovement;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StockKotorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = StockKotor::with(['master_varietas.kelompok','satuan','user'])->paginate(20);
        return view('dashboard.stock.kotor.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $varietas = JenisVarietas::with(['kelompok'])->get();
        $grade = MasterGrade::get();
        $satuan   = DB::table('master_satuan')->get();
        return view('dashboard.stock.kotor.create', compact('varietas','satuan','grade'));
    }


    public function sortir($id)
    {
        $kotor = StockKotor::findOrFail($id);
        $grades = MasterGrade::all();
        $satuan = DB::table('master_satuan')->get();
        $varietas = JenisVarietas::with(['kelompok'])->get();

        return view('dashboard.stock.kotor.sortir', compact('kotor', 'grades', 'satuan','varietas'));
    }
    public function sortirStore(Request $request, $id)
    {
        $request->validate([
            'hasil.*.grade_id' => 'required|exists:master_grade,id',
            'hasil.*.no_ball'  => 'required',
            'hasil.*.varietas_id'  => 'required',
            'hasil.*.satuan_id'  => 'required',
            'hasil.*.qty'      => 'required|numeric|min:0.01',
        ]);

        $kotor = StockKotor::findOrFail($id);

        DB::transaction(function () use ($request, $kotor) {
            $totalSortir = 0;

            foreach ($request->hasil as $row) {
                // Cari stok bersih yang sudah ada berdasarkan no_ball dan sumber kotor yang sama
                $existingBersih = StockBersih::where('no_ball', $row['no_ball'])
                    ->where('from_kotor_id', $kotor->id)
                    ->first();

                if ($existingBersih) {
                    // Jika sudah ada, update qty-nya
                    $existingBersih->increment('qty', $row['qty']);
                } else {
                    // Jika belum ada, buat baru
                    $JenisVarietas = JenisVarietas::find($row['varietas_id']);
                    StockBersih::create([
                        'no_ball'          => $row['no_ball'],
                        'jenis_varietas_id'=> $row['varietas_id'],
                        'varietas'         => $JenisVarietas->jenis_varietas,
                        'grade_id'         => $row['grade_id'],
                        'qty'              => $row['qty'],
                        'satuan_id'        => $row['satuan_id'],
                        'barcode'          => uniqid('BBR-'),
                        'level'            => 'level 1',
                        'status'           => 'pending',
                        'from_kotor_id'    => $kotor->id,
                        'created_by'       => Auth::id(),
                    ]);
                }

                $totalSortir += $row['qty'];
            }

            // Update stok kotor sisa
            $kotor->decrement('qty', $totalSortir);

            // Catat movement sortir untuk stok kotor
            StockMovement::create([
                'no_ball'       => $kotor->no_ball ?? '-', // bisa disesuaikan
                'source_type'   => 'kotor',
                'source_id'     => $kotor->id,
                'movement_type' => 'SORTIR',
                'qty'           => $totalSortir,
                'note'          => 'Stok kotor disortir',
                'user_id'       => Auth::id(),
            ]);
        });

        Alert::success('Sortir berhasil', 'Stok kotor diproses menjadi stok bersih.');
        return redirect()->route('stock-kotor.index');

    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_ball' => 'required',
            'varietas_id' => 'required|exists:master_jenis_varietas,id',
            'qty'         => 'required|numeric|min:0.01',
            'satuan_id'   => 'required|exists:master_satuan,id',
        ]);

        DB::transaction(function () use ($request) {
            // Cek apakah sudah ada data dengan no_ball yang sama
            $existing = StockKotor::where('no_ball', $request->no_ball)->first();

            if ($existing) {
                // Jika ada, update qty (tambah jumlah baru)
                $existing->update([
                    'qty' => $existing->qty + $request->qty,
                    'updated_by' => Auth::id(),
                ]);

                // Simpan movement IN baru untuk catatan riwayat
                StockMovement::create([
                    'no_ball'           => $request->no_ball,
                    'source_type'       => 'kotor',
                    'source_id'         => $existing->id,
                    'movement_type'     => 'IN',
                    'qty'               => $request->qty,
                    'note'              => 'Tambah stok kotor (no_ball sama)',
                    'user_id'           => Auth::id(),
                ]);
            } else {
                // Jika belum ada, buat data baru
                $kotor = StockKotor::create([
                    'no_ball'           => $request->no_ball,
                    'jenis_varietas_id' => $request->varietas_id,
                    'qty'               => $request->qty,
                    'satuan_id'         => $request->satuan_id,
                    'status'            => 'available',
                    'user_id'           => Auth::id(),
                    'created_by'        => Auth::id(),
                ]);

                // Catat movement
                StockMovement::create([
                    'no_ball'           => $request->no_ball,
                    'source_type'       => 'kotor',
                    'source_id'         => $kotor->id,
                    'movement_type'     => 'IN',
                    'qty'               => $request->qty,
                    'note'              => 'Input manual stok kotor baru',
                    'user_id'           => Auth::id(),
                ]);
            }
        });

        Alert::success('Success','Stok kotor berhasil ditambahkan.');
        return redirect()->route('stock-kotor.index');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $stock = StockKotor::findOrFail($id);

        DB::transaction(function () use ($stock) {
            // Catat movement penghapusan
            StockMovement::create([
                'source_type'   => 'kotor',
                'source_id'     => $stock->id,
                'movement_type' => 'DELETE',
                'qty'           => $stock->qty,
                'note'          => 'Hapus stok kotor',
                'user_id'       => Auth::id(),
            ]);

            $stock->delete();
        });

        Alert::success('Berhasil', 'Stok kotor telah dihapus.');
        return redirect()->route('stock-kotor.index');
    }

     public function tambahForm($id)
    {
        $stockKotor = StockKotor::with(['master_varietas', 'satuan'])->findOrFail($id);
        return view('dashboard.stock.kotor.tambah', compact('stockKotor'));
    }

    /**
     * Proses tambah stok ke bahan baku kotor yang sudah ada
     */
    public function tambahStore(Request $request, $id)
    {
        $request->validate([
            'no_ball' => 'required|string|max:100',
            'tambah_qty' => 'required|numeric|min:0.01',
            'keterangan' => 'nullable|string|max:255',
        ]);
        DB::transaction(function () use ($request, $id) {
            // Cek apakah no_ball sudah ada
            $stockKotor = StockKotor::where('no_ball', $request->no_ball)->first();
            $current_stockKotor = StockKotor::find($id);

            if ($stockKotor) {
                // Jika ada, tambahkan qty
                $qtySebelum = $stockKotor->qty;
                $stockKotor->increment('qty', $request->tambah_qty);

                StockMovement::create([
                    'no_ball'       => $request->no_ball,
                    'source_type'   => 'kotor',
                    'source_id'     => $stockKotor->id,
                    'movement_type' => 'IN',
                    'qty'           => $request->tambah_qty,
                    'note'          => $request->keterangan ?? 'Penambahan stok kotor (no_ball sama)',
                    'user_id'       => Auth::id(),
                ]);
            } else {
                // Jika belum ada, buat stok baru
                $newStock = StockKotor::create([
                    'no_ball'           => $request->no_ball,
                    'jenis_varietas_id' => $current_stockKotor->jenis_varietas_id,
                    'qty'               => $request->tambah_qty,
                    'satuan_id'         => $current_stockKotor->satuan_id,
                    'status'            => 'available',
                    'user_id'           => Auth::id(),
                    'created_by'        => Auth::id(),
                ]);

                StockMovement::create([
                    'no_ball'       => $request->no_ball,
                    'source_type'   => 'kotor',
                    'source_id'     => $newStock->id,
                    'movement_type' => 'IN',
                    'qty'           => $request->tambah_qty,
                    'note'          => $request->keterangan ?? 'Input manual stok kotor baru',
                    'user_id'       => Auth::id(),
                ]);
            }
        });

        Alert::success('Success', 'Stok berhasil ditambahkan ke bahan baku kotor.');
        return redirect()->route('stock-kotor.index');
    }
}
