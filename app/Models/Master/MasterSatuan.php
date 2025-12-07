<?php

namespace App\Models\Master;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Model;

class MasterSatuan extends Model
{
    use LogActivityTrait;
    protected $table = 'master_satuan';

    protected $fillable = [
        'nama_satuan',
        'kode_satuan',
        'user_id',
    ];
}
