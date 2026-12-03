<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailChainExtraCrew extends Model
{
    protected $table = 'b0902_crew';

    protected $fillable = ['station_name', 'overtime_ok', 'emergency_name', 'language_name', 'hired_on', 'active_crew'];

    protected $casts = ['overtime_ok' => 'boolean', 'hired_on' => 'date', 'active_crew' => 'boolean'];
}
