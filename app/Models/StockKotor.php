<?php

namespace App\Models;

use App\Models\Master\JenisVarietas;
use App\Models\Master\MasterSatuan;
use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Model;

class StockKotor extends Model
{
    use LogActivityTrait;

    protected $table = 'stock_kotor';
    protected $fillable = ['grade_id','no_ball','jenis_varietas_id','varietas','qty','satuan_id','satuan','status','created_by'];

    public function master_varietas()
    {
        return $this->belongsTo(JenisVarietas::class, 'jenis_varietas_id');
    }


    public function satuan()
    {
        return $this->belongsTo(MasterSatuan::class, 'satuan_id');
    }

    public function movements()
    {
        return $this->morphMany(StockMovement::class, 'source');
    }

    public function bersih()
    {
        return $this->hasMany(StockBersih::class, 'from_kotor_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class,'user_id');
    }
}
