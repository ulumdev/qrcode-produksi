<?php

namespace Database\Seeders;

use App\Models\StockBersih;
use App\Models\StockKotor;
use App\Models\StockMovement;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class StockSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         // Ambil id master satuan & grade
        $kg      = DB::table('master_satuan')->where('kode_satuan','kg')->first()->id;
        $filler  = DB::table('master_grade')->where('kode_grade','Filler')->first()->id;
        $binder  = DB::table('master_grade')->where('kode_grade','Binder')->first()->id;
        $wrapper = DB::table('master_grade')->where('kode_grade','Wrapper')->first()->id;
        $bf      = DB::table('master_grade')->where('kode_grade','B/F')->first()->id;

        // Ambil varietas id
        $ct_tr     = DB::table('master_jenis_varietas')->where('kode_jenis_varietas','CT-TR')->first();
        $ct_pdk    = DB::table('master_jenis_varietas')->where('kode_jenis_varietas','CT-PDK')->first();
        $ct_mm1    = DB::table('master_jenis_varietas')->where('kode_jenis_varietas','CT-MM1')->first();
        $ct_ptpnx  = DB::table('master_jenis_varietas')->where('kode_jenis_varietas','CT-PTPNX')->first();

        // Input stok kotor awal
        $kotor = StockKotor::create([
            'jenis_varietas_id' => $ct_tr->id,
            'varietas'    => $ct_tr->jenis_varietas,
            'qty'         => 200,
            'satuan_id'   => $kg,
            'status'      => 'available',
            'created_by'  => 1,
        ]);

        StockMovement::create([
            'source_type'   => 'kotor',
            'source_id'     => $kotor->id,
            'movement_type' => 'IN',
            'qty'           => 200,
            'note'          => 'Pembelian awal',
            'user_id'       => 1,
        ]);

        // Hasil sortir jadi bahan bersih
        $bersihData = [
            ['no_ball' => '294','varietas_id' => $ct_pdk->id,'varietas' => $ct_pdk->jenis_varietas,   'grade_id' => $filler,  'qty' => 40.4],
            ['no_ball' => '343c','varietas_id' => $ct_tr->id,'varietas' => $ct_tr->jenis_varietas,   'grade_id' => $filler,  'qty' => 6],
            ['no_ball' => '343b','varietas_id' => $ct_tr->id,'varietas' => $ct_tr->jenis_varietas,   'grade_id' => $binder,  'qty' => 55],
            ['no_ball' => 'TR-MM1','varietas_id' => $ct_mm1->id,'varietas' => $ct_mm1->jenis_varietas,'grade_id' => $bf,      'qty' => 63.6],
            ['no_ball' => '343a','varietas_id' => $ct_tr->id,'varietas' => $ct_tr->jenis_varietas,   'grade_id' => $wrapper, 'qty' => 10],
            ['no_ball' => '347c','varietas_id' => $ct_ptpnx->id,'varietas' => $ct_ptpnx->jenis_varietas,'grade_id' => $wrapper, 'qty' => 0.8],
        ];

        foreach ($bersihData as $row) {
            $bersih = StockBersih::create([
                'no_ball'      => $row['no_ball'],
                'jenis_varietas_id'  => $row['varietas_id'],
                'varietas'  => $row['varietas'],
                'grade_id'     => $row['grade_id'],
                'qty'          => $row['qty'],
                'satuan_id'    => $kg,
                'barcode'      => uniqid('BBR-'),
                'status'       => 'available',
                'from_kotor_id'=> $kotor->id,
                'created_by'   => 1,
            ]);

            StockMovement::create([
                'source_type'   => 'bersih',
                'source_id'     => $bersih->id,
                'movement_type' => 'SORTIR',
                'qty'           => $row['qty'],
                'note'          => 'Hasil sortir dari stok kotor '.$kotor->id,
                'user_id'       => 1,
            ]);
        }

        // Update stok kotor sisa
        $totalSortir = collect($bersihData)->sum('qty');
        $kotor->qty -= $totalSortir;
        $kotor->save();
    }
}
