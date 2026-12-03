<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailChainExtraParty extends Model
{
    protected $table = 'b0902_party';

    protected $fillable = ['account_name', 'phone_no', 'city_name', 'credit_ok', 'account_note', 'approved_flag'];

    protected $casts = ['credit_ok' => 'boolean', 'approved_flag' => 'boolean'];
}
