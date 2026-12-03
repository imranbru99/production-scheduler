<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSchedulerCash extends Model
{
    protected $table = 'b0160_cash';

    protected $fillable = ['money_title', 'money_state', 'reference_code', 'currency_code', 'approved_flag', 'money_note'];

    protected $casts = ['approved_flag' => 'boolean'];
}
