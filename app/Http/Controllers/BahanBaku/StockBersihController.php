<?php

namespace App\Http\Controllers\BahanBaku;

use App\Http\Controllers\Controller;
use App\Models\Master\JenisVarietas;
use App\Models\Master\MasterGrade;
use App\Models\Master\MasterSatuan;
use App\Models\StockBersih;
use App\Models\StockKotor;
use App\Models\StockMovement;
use App\Models\User;
use App\Notifications\BarangDikirimNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RealRashid\SweetAlert\Facades\Alert;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StockBersihController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $data = StockBersih::with(['master_varietas.kelompok','grade','satuan'])->where('level','level 2')->where('status','pending')->paginate(20);
        return view('dashboard.stock.bersih.index', compact('data'));
    }

    public function sortasi(Request $request)
    {
       $query = StockBersih::with(['master_varietas.kelompok', 'grade', 'satuan'])
                ->select(
                    'no_ball',
                    DB::raw('SUM(qty) as total_qty'),
                    DB::raw('MAX(id) as id'), // untuk ambil id acak agar model tetap valid
                    DB::raw('MAX(level) as level'),
                    DB::raw('MAX(jenis_varietas_id) as jenis_varietas_id'),
                    DB::raw('MAX(varietas) as varietas'),
                    DB::raw('MAX(grade_id) as grade_id'),
                    DB::raw('MAX(satuan_id) as satuan_id'),
                    DB::raw('MAX(status) as status')
                )
                ->whereIn('level', ['level 1','level 2'])
                ->whereIn('status', ['pending','returned'])
                ->groupBy('no_ball');

            if ($request->filled('search')) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('no_ball', 'like', "%{$search}%")
                        ->orWhereHas('master_varietas', function ($q2) use ($search) {
                            $q2->where('jenis_varietas', 'like', "%{$search}%");
                        });
                });
            }
            $query->where('qty','>',0);

            $data = $query->paginate(20)->appends(['search' => $request->search]);
        return view('dashboard.stock.bersih.sortasi', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $varietas = JenisVarietas::get();
        $grade    = MasterGrade::get();
        $satuan   = MasterSatuan::get();
        $kotor    = StockKotor::where('qty','>',0)->get();

        return view('dashboard.stock.bersih.create', compact('varietas','grade','satuan','kotor'));
    }

    public function createStock()
    {
        $varietas = JenisVarietas::get();
        $grade    = MasterGrade::get();
        $satuan   = MasterSatuan::get();
        $kotor    = StockKotor::where('qty','>',0)->get();

        return view('dashboard.stock.bersih.create-stock', compact('varietas','grade','satuan','kotor'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'no_ball'      => 'required|string',
            'varietas_id'  => 'required|exists:master_jenis_varietas,id',
            'grade_id'     => 'required|exists:master_grade,id',
            'qty'          => 'required|numeric|min:0',
            'satuan_id'    => 'required|exists:master_satuan,id',
            'from_kotor_id'=> 'nullable|exists:stock_kotor,id',
        ]);

        $varietas = JenisVarietas::find($request->varietas_id);
        // cek apakah sudah ada stok bersih dengan no_ball yang sama
        $bersih = StockBersih::where('no_ball', $request->no_ball)->first();
        if ($bersih) {
            // jika sudah ada, tambahkan qty
            $bersih->qty += $request->qty;
            $bersih->save();

             // Catat movement sortir untuk stok kotor
            StockMovement::create([
                'no_ball'       => $bersih->no_ball ?? '-', // bisa disesuaikan
                'source_type'   => 'bersih',
                'source_id'     => $bersih->id,
                'movement_type' => 'SORTIR',
                'qty'           => $bersih->qty,
                'note'          => 'Stok kotor disortir',
                'user_id'       => Auth::id(),
            ]);
        } else {
            // jika belum ada, buat baru
            $Createbersih = StockBersih::create([
                'no_ball'      => $request->no_ball,
                'jenis_varietas_id'  => $request->varietas_id,
                'varietas'     => $varietas->jenis_varietas,
                'grade_id'     => $request->grade_id,
                'qty'          => $request->qty,
                'satuan_id'    => $request->satuan_id,
                'barcode'      => uniqid('BBR-'),
                'level'        => 'level 1',
                'status'       => 'pending',
                'from_kotor_id'=> $request->from_kotor_id,
                'created_by'   => auth()->id(),
            ]);
            StockMovement::create([
                'no_ball'       => $Createbersih->no_ball ?? '-', // bisa disesuaikan
                'source_type'   => 'bersih',
                'source_id'     => $Createbersih->id,
                'movement_type' => 'SORTIR',
                'qty'           => $Createbersih->qty,
                'note'          => 'Stok bersih disortir',
                'user_id'       => Auth::id(),
            ]);
            // // generate QR hanya untuk data baru
            // $fileName = $Createbersih->barcode.'.png';
            // $path = 'qrcodes/'.$fileName;
            // Storage::disk('public')->put(
            //     $path,
            //     QrCode::format('png')->size(250)->generate($Createbersih->barcode)
            // );
        }

        // kurangi stok kotor jika ada sumber
        if ($request->from_kotor_id) {
            $kotor = StockKotor::find($request->from_kotor_id);
            if ($kotor) {
                $kotor->decrement('qty', $request->qty);
            }
        }

        Alert::success('Berhasil', 'Stok bersih telah diperbarui.');
        return redirect()->route('stock-bersih.sortasi');
    }


      public function storeStock(Request $request)
    {
        $request->validate([
            'no_ball'      => 'required|string',
            'varietas_id'  => 'required|exists:master_jenis_varietas,id',
            'grade_id'     => 'required|exists:master_grade,id',
            'qty'          => 'required|numeric|min:0',
            'satuan_id'    => 'required|exists:master_satuan,id',
            'from_kotor_id'=> 'nullable|exists:stock_kotor,id',
        ]);
        $varietas = JenisVarietas::find($request->varietas_id);
        $bersih = StockBersih::create([
            'no_ball'      => $request->no_ball,
            'jenis_varietas_id'  => $request->varietas_id,
            'varietas'     => $varietas->jenis_varietas,
            'grade_id'     => $request->grade_id,
            'qty'          => $request->qty,
            'satuan_id'    => $request->satuan_id,
            'barcode'      => uniqid('BBR-'),
            'level'        => 'level 1',
            'status'       => 'pending',
            'from_kotor_id'=> $request->from_kotor_id,
            'created_by'   => auth()->id(),
        ]);

        StockMovement::create([
            'source_type'   => 'bersih',
            'source_id'     => $bersih->id,
            'movement_type' => 'SORTIR',
            'qty'           => $request->qty,
            'note'          => 'Sortir dari stok kotor',
            'user_id'       => auth()->id(),
        ]);

        // generate QR
        $fileName = $bersih->barcode.'.png';
        $path = 'qrcodes/'.$fileName;
        Storage::disk('public')->put($path, QrCode::format('png')->size(250)->generate($bersih->barcode));
        // kurangi stok kotor
        if ($request->from_kotor_id) {
            $kotor = StockKotor::find($request->from_kotor_id);
            if ($kotor) {
                $kotor->qty -= $request->qty;
                $kotor->save();
            }
        }
        // redirect ke halaman show qr
        Alert::success('Berhasil', 'Stok bersih telah ditambahkan.');
        return redirect()->route('stock-bersih.index');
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
    public function destroy(string $id)
    {

        $stock = StockBersih::findOrFail($id);

        DB::transaction(function () use ($stock) {
            // Catat movement penghapusan
            StockMovement::create([
                'source_type'   => 'kotor',
                'source_id'     => $stock->id,
                'movement_type' => 'DELETE',
                'qty'           => $stock->qty,
                'note'          => 'Hapus stok Bersih',
                'user_id'       => Auth::id(),
            ]);

            $stock->delete();
        });

        Alert::success('Berhasil', 'Stok bersih telah dihapus.');
        return redirect()->back();
    }

    public function qrcode($id)
    {
         $data = StockBersih::with(['master_varietas','grade','satuan'])->findOrFail($id);
        $grades = MasterGrade::all();
        $fileName = $data->barcode.'.png';
        $path = asset('qrcode-produksi/public/storage/qrcodes/'.$fileName);

        return view('dashboard.stock.bersih.qrcode', compact('data','path','grades'));
    }

    public function processDownloadQr(Request $request, $id)
    {
        $request->validate([
            'grade_id' => 'required|exists:master_grade,id',
            'qty'      => 'required|numeric|min:0.01',
        ]);

        $stok = StockBersih::findOrFail($id);

        if ($request->qty > $stok->qty) {
            return back()->withErrors(['qty' => 'Qty tidak boleh melebihi stok tersedia.']);
        }

        DB::transaction(function () use ($request, $stok) {
            // Buat stok baru untuk kiriman
            $newStock = StockBersih::create([
                'no_ball'          => $stok->no_ball,
                'jenis_varietas_id'=> $stok->jenis_varietas_id,
                'varietas'         => $stok->varietas,
                'grade_id'         => $request->grade_id,
                'qty'              => $request->qty,
                'satuan_id'        => $stok->satuan_id,
                'barcode'          => uniqid('BBR-'),
                'level'            => $stok->level,
                'status'           => 'pending',
                'from_bersih_id'   => $stok->id,
                'created_by'       => Auth::id(),
            ]);

            // Generate QR baru
            $fileName = $newStock->barcode.'.png';
            $path = 'qrcodes/'.$fileName;
            Storage::disk('public')->put($path, QrCode::format('png')->size(250)->generate($newStock->barcode));

            // Kurangi qty stok lama
            $stok->decrement('qty', $request->qty);

            // Catat movement
            StockMovement::create([
                'no_ball'       => $stok->no_ball,
                'source_type'   => 'bersih',
                'source_id'     => $stok->id,
                'movement_type' => 'OUT',
                'qty'           => $request->qty,
                'note'          => 'Pengiriman sebagian dari stok bersih ID '.$stok->id,
                'user_id'       => Auth::id(),
            ]);

            // Notifikasi admin produksi
            $adminsProduksi = User::role('admin-produksi')->get();
            foreach ($adminsProduksi as $admin) {
                $admin->notify(new BarangDikirimNotification($newStock->barcode));
            }

            Alert::success('QR Code Berhasil', 'Status stok bersih sudah diupdate menjadi Available.');
            redirect()->route('stock-bersih.qrcode', $newStock->id)->send();
        });
    }

    public function downloadQr($id)
    {
        $data = \App\Models\StockBersih::findOrFail($id);

        $path = storage_path('app/public/qrcodes/'.$data->barcode.'.png');
        if (!file_exists($path)) {
            abort(404, 'QR Code tidak ditemukan');
        }

        // update status
        $data->update(['status' => 'available']);

        // kirim notifikasi ke semua admin-produksi
        $adminsProduksi = User::role('admin-produksi')->get();
        foreach ($adminsProduksi as $admin) {
            $admin->notify(new BarangDikirimNotification($data->barcode));
        }
        // setelah download selesai, arahkan ke route "done"
        return response()->download($path, $data->barcode.'.png', [
            'Content-Type' => 'image/png',
        ])->deleteFileAfterSend(false); // file tetap ada
    }

    public function downloadQrDirect(Request $request, $id)
    {
        $request->validate([
            'grade_id' => 'required|exists:master_grade,id',
            'qty'      => 'required|numeric|min:0.01',
        ]);

        $stok = StockBersih::findOrFail($id);

        if ($request->qty > $stok->qty) {
            return back()->withErrors(['qty' => 'Qty tidak boleh melebihi stok tersedia.']);
        }

        $newStock = DB::transaction(function () use ($request, $stok) {
            // buat stok baru
            $newStock = StockBersih::create([
                'no_ball'          => $stok->no_ball,
                'jenis_varietas_id'=> $stok->jenis_varietas_id,
                'varietas'         => $stok->varietas,
                'grade_id'         => $request->grade_id,
                'qty'              => $request->qty,
                'satuan_id'        => $stok->satuan_id,
                'barcode'          => uniqid('BBR-'),
                'level'            => $stok->level,
                'status'           => 'available',
                'from_bersih_id'   => $stok->id,
                'created_by'       => Auth::id(),
            ]);

            // generate qr baru
            $fileName = $newStock->barcode . '.png';
            $path = 'qrcodes/' . $fileName;
            Storage::disk('public')->put($path, QrCode::format('png')->size(250)->generate($newStock->barcode));

            // kurangi qty stok lama
            $stok->decrement('qty', $request->qty);

            // catat movement
            StockMovement::create([
                'source_type'   => 'bersih',
                'source_id'     => $stok->id,
                'movement_type' => 'KIRIM',
                'qty'           => $request->qty,
                'note'          => 'Pengiriman sebagian dari stok bersih ID ' . $stok->id,
                'user_id'       => Auth::id(),
            ]);

            // notifikasi admin
            $adminsProduksi = User::role('admin-produksi')->get();
            foreach ($adminsProduksi as $admin) {
                $admin->notify(new BarangDikirimNotification($newStock->barcode));
            }

            return $newStock;
        });

        // kirim file langsung ke browser
        $filePath = storage_path('app/public/qrcodes/' . $newStock->barcode . '.png');
        if (!file_exists($filePath)) {
            abort(404, 'QR Code tidak ditemukan.');
        }

        // flash message sukses untuk nanti kalau reload
        Alert::success('QR Code Berhasil', 'QR code berhasil dibuat dan diunduh.');

        return response()->download($filePath, $newStock->barcode . '.png', [
            'Content-Type' => 'image/png',
        ])->deleteFileAfterSend(false);
    }

    public function downloadQrDone($id)
    {
        Alert::success('QR Code Berhasil', 'Status stok bersih sudah diupdate menjadi Available.');
        return redirect()->route('stock-bersih.index');
    }

    public function sortir($id){
        $kotor = StockBersih::findOrFail($id);
        $grades = MasterGrade::all();
        $satuan = DB::table('master_satuan')->get();

        return view('dashboard.stock.bersih.sortir', compact('kotor', 'grades', 'satuan'));
    }

    public function sortirStore(Request $request, $id)
    {
        $request->validate([
            'no_ball'   => 'required|string',
            'grade_id'  => 'required|exists:master_grade,id',
            'qty_bersih'=> 'required|numeric',
            'qty_susut'=> 'required|numeric',
        ]);

        $stokKotor = StockBersih::findOrFail($id);
        if ($request->qty_bersih > $stokKotor->qty) {
            return back()->withErrors(['qty_bersih' => 'Qty bersih tidak boleh melebihi qty awal.']);
        }


        $qtyAwal   = $request->qty_awal;
        $qtyBersih = $request->qty_bersih;
        $qtySusut  = $request->qty_susut ?? 0;
        $fileName  = '';
        $fileName  = DB::transaction(function () use ($request, $stokKotor, $qtyAwal, $qtyBersih, $qtySusut) {
            // Buat stok bersih hasil sortir (level 2)
            $bersih = StockBersih::create([
                'no_ball'           => $request->no_ball,
                'jenis_varietas_id' => $stokKotor->jenis_varietas_id,
                'varietas'          => $stokKotor->varietas,
                'grade_id'          => $request->grade_id,
                'qty'               => $request->qty_bersih,
                'qty_awal'          => $qtyAwal,
                'qty_susut'         => $qtySusut,
                'satuan_id'         => $stokKotor->satuan_id,
                'barcode'           => uniqid('BBR-'),
                'level'             => 'level 2',
                'status'            => 'available',
                'from_kotor_id'     => $stokKotor->from_kotor_id,
                'from_bersih_id'    => $stokKotor->id,
                'created_by'        => Auth::id(),
            ]);

            // Generate QR Code & Simpan
            $fileName = $bersih->barcode . '.png';
            $path = 'app/public/qrcodes/' . $fileName;
            Storage::disk('public')->put(
                $path,
                \SimpleSoftwareIO\QrCode\Facades\QrCode::format('png')->size(250)->generate($bersih->barcode)
            );

            // 🔄 Catat movement SORTIR (hasil sortir masuk)
            StockMovement::create([
                'no_ball'       => $request->no_ball,
                'source_type'   => 'bersih',
                'source_id'     => $bersih->id,
                'movement_type' => 'SORTIR',
                'qty'           => $qtyBersih,
                'qty_susut'     => $qtySusut,
                'note'          => "Sortir dari stok bersih ID {$stokKotor->id} (Susut: {$qtySusut})",
                'user_id'       => Auth::id(),
            ]);

            // ✍️ Catat movement SUSUT jika ada
            if ($qtySusut > 0) {
                StockMovement::create([
                    'no_ball'       => $request->no_ball,
                    'source_type'   => 'bersih',
                    'source_id'     => $bersih->id,
                    'movement_type' => 'SUSUT',
                    'qty'           => $qtySusut,
                    'note'          => "Susut hasil sortir dari stok ID {$stokKotor->id}",
                    'user_id'       => Auth::id(),
                ]);
            }
            // 🔻 Kurangi stok asal (stok kotor)
            $stokKotor->decrement('qty', $qtyBersih);
            // notifikasi admin
            $adminsProduksi = User::role('admin-produksi')->get();
            foreach ($adminsProduksi as $admin) {
                $admin->notify(new BarangDikirimNotification($bersih->barcode));
            }
            return $fileName;
        });
        // Generate link download QR Code
        $filePath = asset('qrcode-produksi/storage/app/public/app/public/qrcodes/' . $fileName);
        // 🟢 Notifikasi sukses + auto-download
        return redirect()->route('stock-bersih.sortir.success', ['id' => $fileName])
            ->with('qrcode', $fileName);
    }

    public function success($id, Request $request)
    {
        $fileName = session('qrcode') ?? $id;

        $filePath = asset('qrcode-produksi/storage/app/public/app/public/qrcodes/' . $fileName);
        $bersih = StockBersih::where('barcode', pathinfo($fileName, PATHINFO_FILENAME))->first();

        return view('dashboard.stock.bersih.sortir-success', compact('filePath', 'bersih'));
    }


     public function tambahForm($id)
    {
        $stockKotor = StockBersih::with(['master_varietas', 'satuan'])->findOrFail($id);
        return view('dashboard.stock.bersih.tambah', compact('stockKotor'));
    }

     public function tambahFormBersih($id)
    {
        $stockKotor = StockBersih::with(['master_varietas', 'satuan'])->findOrFail($id);
        return view('dashboard.stock.bersih.tambah-bersih', compact('stockKotor'));
    }

     public function tambahStoreBersih(Request $request, $id)
    {
        $request->validate([
            'tambah_qty' => 'required|numeric|min:0.01',
            'keterangan' => 'nullable|string|max:255'
        ]);

        $stockKotor = StockBersih::findOrFail($id);

        DB::transaction(function () use ($request, $stockKotor) {
            $qtySebelum = $stockKotor->qty;
            $stockKotor->increment('qty', $request->tambah_qty);

            StockMovement::create([
                'source_type'   => 'bersih',
                'source_id'     => $stockKotor->id,
                'movement_type' => 'IN',
                'qty'           => $request->tambah_qty,
                'note'          => $request->keterangan ?? 'Penambahan stok bersih',
                'user_id'       => Auth::id(),
            ]);
        });

        Alert::success('Success', 'Stok berhasil ditambahkan ke bahan baku bersih.');
        return redirect()->route('stock-bersih.index');
    }

     public function tambahStore(Request $request, $id)
    {
        $request->validate([
            'no_ball' => 'required|string|max:100',
            'tambah_qty' => 'required|numeric|min:0.01',
            'keterangan' => 'nullable|string|max:255',
        ]);
        DB::transaction(function () use ($request, $id) {
            // Cek apakah no_ball sudah ada
            $stockBersih = StockBersih::where('no_ball', $request->no_ball)->first();
            $current_stockBersih = StockBersih::find($id);

            if ($stockBersih) {
                // Jika ada, tambahkan qty
                $qtySebelum = $stockBersih->qty;
                $stockBersih->increment('qty', $request->tambah_qty);

                StockMovement::create([
                    'no_ball'       => $request->no_ball,
                    'source_type'   => 'bersih',
                    'source_id'     => $stockBersih->id,
                    'movement_type' => 'IN',
                    'qty'           => $request->tambah_qty,
                    'note'          => $request->keterangan ?? 'Penambahan stok bersih (no_ball sama)',
                    'user_id'       => Auth::id(),
                ]);
            } else {
                // Jika belum ada, buat stok baru
                $newStock = stockBersih::create([
                    'no_ball'           => $request->no_ball,
                    'jenis_varietas_id' => $current_stockBersih->jenis_varietas_id,
                    'qty'               => $request->tambah_qty,
                    'satuan_id'         => $current_stockBersih->satuan_id,
                    'status'            => 'available',
                    'user_id'           => Auth::id(),
                    'created_by'        => Auth::id(),
                ]);

                StockMovement::create([
                    'no_ball'       => $request->no_ball,
                    'source_type'   => 'bersih',
                    'source_id'     => $newStock->id,
                    'movement_type' => 'IN',
                    'qty'           => $request->tambah_qty,
                    'note'          => $request->keterangan ?? 'Input manual stok bersih baru',
                    'user_id'       => Auth::id(),
                ]);
            }
        });

        Alert::success('Success', 'Stok berhasil ditambahkan ke bahan baku.');
        return redirect()->route('stock-bersih.sortasi');
    }


}
