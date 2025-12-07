<?php

namespace App\Models\Master;

use App\Traits\LogActivityTrait;
use Illuminate\Database\Eloquent\Model;

class MasterGrade extends Model
{
    use LogActivityTrait;
    protected $table = 'master_grade';

    protected $fillable = [
        'nama_grade',
        'kode_grade',
        'user_id'
    ];
}
