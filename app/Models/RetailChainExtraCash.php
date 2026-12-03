<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailChainExtraCash extends Model
{
    protected $table = 'b0902_cash';

    protected $fillable = ['reference_code', 'chase_on', 'money_note', 'tax_amount', 'paid_amount', 'method_name'];

    protected $casts = ['chase_on' => 'date', 'tax_amount' => 'decimal:2', 'paid_amount' => 'decimal:2'];
}
