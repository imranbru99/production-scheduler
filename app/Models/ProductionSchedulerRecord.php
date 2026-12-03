<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSchedulerRecord extends Model
{
    protected $table = 'b0160_record';

    protected $fillable = ['work_order_no', 'batch_code', 'qty_good', 'unit_cost', 'location_name', 'renewal_on'];

    protected $casts = ['unit_cost' => 'decimal:2', 'renewal_on' => 'date'];
}
