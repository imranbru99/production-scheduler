<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductionSchedulerCrew extends Model
{
    protected $table = 'b0160_crew';

    protected $fillable = ['role_title', 'shift_name', 'hourly_rate', 'hired_on', 'overtime_ok', 'language_name'];

    protected $casts = ['hourly_rate' => 'decimal:2', 'hired_on' => 'date', 'overtime_ok' => 'boolean'];
}
