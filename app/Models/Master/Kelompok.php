<?php

namespace App\Models\Master;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Model;

class Kelompok extends Model
{
    use LogActivityTrait;
    protected $table = 'master_kelompok_varietas';
    protected $fillable = [
        'kode',
        'nama',
        'is_active',
        'user_id'
    ];

      public function jenisVarietas()
    {
        return $this->hasMany(JenisVarietas::class, 'kelompok_id');
    }
}
