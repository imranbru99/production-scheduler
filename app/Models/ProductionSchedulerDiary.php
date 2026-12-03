<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSchedulerDiary extends Model
{
    protected $table = 'b0160_diary';

    protected $fillable = ['location_name', 'witness_name', 'minutes_spent', 'cost_impact', 'happened_on', 'happened_at'];

    protected $casts = ['cost_impact' => 'decimal:2', 'happened_on' => 'date', 'happened_at' => 'datetime'];
}
