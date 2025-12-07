<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    protected $table = 'stock_movements';
    protected $fillable = ['source_type','no_ball','source_id','movement_type','qty','note','user_id', 'qty_susut'];

      public function source()
    {
        return $this->morphTo();
    }

}
