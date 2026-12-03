<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailChainExtraSupply extends Model
{
    protected $table = 'b0902_supply';

    protected $fillable = ['warehouse_name', 'next_delivery', 'preferred', 'min_order', 'contract_until', 'quality_ok'];

    protected $casts = ['next_delivery' => 'date', 'preferred' => 'boolean', 'contract_until' => 'date', 'quality_ok' => 'boolean'];
}
