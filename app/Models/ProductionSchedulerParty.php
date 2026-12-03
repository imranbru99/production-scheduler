<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSchedulerParty extends Model
{
    protected $table = 'b0160_party';

    protected $fillable = ['account_name', 'contact_name', 'city_name', 'credit_ok', 'owner_name', 'balance_due'];

    protected $casts = ['credit_ok' => 'boolean', 'balance_due' => 'decimal:2'];
}
