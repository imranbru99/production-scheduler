<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSchedulerSupply extends Model
{
    protected $table = 'b0160_supply';

    protected $fillable = ['item_name', 'sku_code', 'last_cost', 'lead_days', 'next_delivery', 'quality_ok'];

    protected $casts = ['last_cost' => 'decimal:2', 'next_delivery' => 'date', 'quality_ok' => 'boolean'];
}
