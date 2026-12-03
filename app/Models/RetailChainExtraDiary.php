<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RetailChainExtraDiary extends Model
{
    protected $table = 'b0902_diary';

    protected $fillable = ['witness_name', 'attachment_ref', 'minutes_spent', 'next_step', 'diary_note', 'entry_body'];

    protected $casts = [];
}
