<?php

namespace App\Http\Controllers;

use App\Models\StockBersih;
use App\Models\StockKotor;
use App\Models\StockMovement;
use App\Models\User;
use App\Notifications\StockNotification;
use Exception;
use Illuminate\Http\Request;
use RealRashid\SweetAlert\Facades\Alert;

class ScanController extends Controller
{
    public function index()
    {
        return view('dashboard.scan.index');
    }

     // Cari data berdasarkan kode QR
    public function find(Request $request)
    {
        $stock = StockBersih::with(['master_varietas','grade','satuan','movements'])
            ->where('barcode', $request->barcode)
            ->first();
        if (!$stock) {
            Alert::error('Terjadi Kesalahan', 'Data tidak ditemukan');
            return back()->withErrors(['barcode' => 'Data tidak ditemukan']);
        }

        // cek apakah sudah ada penerimaan
        $hasReceive = $stock->movements()->where('movement_type', 'IN')->exists();

        return view('dashboard.scan.show', compact('stock', 'hasReceive'));
    }

    // Penerimaan bahan baku
    public function receive(Request $request, $id)
    {
        try {


            $stock = StockBersih::findOrFail($id);
            $stock->update([
                'status' => 'received'
            ]);
            StockMovement::create([
                'source_type'   => 'bersih',
                'no_ball'       => $stock->no_ball,
                'source_id'     => $stock->id,
                'movement_type' => 'IN',
                'qty'           => $stock->qty,
                'note'          => 'Penerimaan bahan baku',
                'user_id'       => auth()->id(),
            ]);
            alert()->success('SuccessAlert','Penerimaan dicatat.');
            return redirect()->route('scan.index')->with('success', 'Penerimaan dicatat.');
        } catch (Exception $th) {
            return $th;
        }
    }

    // Penggunaan bahan baku
    public function use(Request $request, $id)
    {
        $request->validate(['qty' => 'required|numeric|min:0.01']);
        $stock = StockBersih::findOrFail($id);
        $stock->update([
            'status' => 'used'
        ]);
        if ($request->qty > $stock->qty) {
            Alert::error('Terjadi Kesalahan', 'Qty melebihi stok tersedia');
            return redirect()->route('scan.index');
        }

        // Kurangi stok
        $stock->qty -= $request->qty;
        $stock->save();

        StockMovement::create([
            'source_type'   => 'bersih',
            'source_id'     => $stock->id,
            'no_ball'       => $stock->no_ball,
            'movement_type' => 'OUT',
            'qty'           => $request->qty,
            'note'          => 'Penggunaan bahan baku',
            'user_id'       => auth()->id(),
        ]);
        alert()->success('SuccessAlert','Penggunaan dicatat.');
        return redirect()->route('laporan-penerimaan.index')->with('success', 'Penggunaan dicatat.');
    }

    // Pengembalian bahan baku
    public function return(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|numeric|min:0.01',
            'grade_id' => 'required|exists:master_grade,id'
        ]);

        $stock = StockBersih::findOrFail($id);

        // Kurangi qty di stock bersih
        if ($request->qty > $stock->qty) {
            Alert::error('Terjadi Kesalahan', 'Qty melebihi stok tersedia');
            return redirect()->route('scan.index');
        }
        $stock->no_ball = $stock->no_ball;
        $stock->qty -= $request->qty;
        $stock->status = $stock->qty > 0 ? 'received' : 'returned';
        $stock->save();

        // Tambahkan qty ke stock kotor sesuai grade
        $kotor = StockKotor::firstOrCreate(
            [
                'no_ball' => $request->no_ball,
                'grade_id' => $request->grade_id,
                'jenis_varietas_id' => $stock->jenis_varietas_id,
                'satuan_id' => $stock->satuan_id,
            ],
            [
                'status' => 'available',
                'created_by' => auth()->id(),
            ]
        );
        $kotor->no_ball = $stock->no_ball;
        $kotor->qty += $request->qty;
        $kotor->save();

        // Catat movement untuk bersih (OUT return)
        StockMovement::create([
            'no_ball'       => $stock->no_ball,
            'source_type'   => 'kotor',
            'source_id'     => $stock->id,
            'movement_type' => 'RETURN_IN',
            'qty'           => $request->qty,
            'note'          => 'Pengembalian bahan baku ke kotor',
            'user_id'       => auth()->id(),
        ]);

         StockMovement::create([
            'no_ball'       => $stock->no_ball,
            'source_type'   => 'bersih',
            'source_id'     => $stock->id,
            'movement_type' => 'RETURN_OUT',
            'qty'           => $request->qty,
            'note'          => 'Pengembalian bahan baku ke bersih',
            'user_id'       => auth()->id(),
        ]);


        // Kirim notifikasi
        $adminGudangUsers = User::role('admin-gudang')->get();

        foreach ($adminGudangUsers as $admin) {
            $admin->notify(
                new StockNotification("Pengembalian bahan baku {$stock->no_ball} sejumlah {$request->qty} dicatat.")
            );
        }
        Alert::success('Berhasil','Pengembalian dicatat.');
        return redirect()->route('scan.index');
    }
}
