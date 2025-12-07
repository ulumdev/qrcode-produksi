<?php

namespace App\Models;

use App\Models\Master\JenisVarietas;
use App\Models\Master\MasterGrade;
use App\Models\Master\MasterSatuan;
use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Model;

class StockBersih extends Model
{
    use LogActivityTrait;

    protected $table = 'stock_bersih';
    protected $fillable = ['no_ball','level','jenis_varietas_id','varietas','grade_id','qty','qty_susut','qty_awal','satuan_id','barcode','status','from_kotor_id','from_bersih_id','created_by'];

    public function master_varietas()
    {
        return $this->belongsTo(JenisVarietas::class, 'jenis_varietas_id');
    }

    public function grade()
    {
        return $this->belongsTo(MasterGrade::class, 'grade_id');
    }

    public function satuan()
    {
        return $this->belongsTo(MasterSatuan::class, 'satuan_id');
    }

    public function kotor()
    {
        return $this->belongsTo(StockKotor::class, 'from_kotor_id');
    }

    public function movements()
    {
        return $this->hasMany(StockMovement::class, 'source_id')
            ->where('source_type', 'bersih');
    }
}

