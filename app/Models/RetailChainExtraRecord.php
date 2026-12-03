<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailChainExtraRecord extends Model
{
    protected $table = 'b0902_record';

    protected $fillable = ['job_title', 'booked_for', 'charge_amt', 'opened_on', 'location_name', 'approved_flag'];

    protected $casts = ['booked_for' => 'datetime', 'charge_amt' => 'decimal:2', 'opened_on' => 'date', 'approved_flag' => 'boolean'];
}
