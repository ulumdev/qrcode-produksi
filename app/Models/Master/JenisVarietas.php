<?php

namespace App\Models\Master;

use App\Models\StockBersih;
use App\Models\StockKotor;
use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Model;

class JenisVarietas extends Model
{
    use LogActivityTrait;
    protected $table = 'master_jenis_varietas';
    protected $fillable = [
        'kode_jenis_varietas',
        'jenis_varietas',
        'kelompok_id',
        'user_id'
    ];

      public function kelompok()
    {
        return $this->belongsTo(Kelompok::class, 'kelompok_id');
    }

    public function stockKotor()
    {
        return $this->hasMany(StockKotor::class, 'jenis_varietas_id');
    }

    public function stockBersih()
    {
        return $this->hasMany(StockBersih::class, 'jenis_varietas_id');
    }
}
